<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class AiTutorService
{
    /**
     * @param  array<int, array{role: string, content: string}>  $history
     * @return array{reply: string, mode: string}
     */
    public function answer(
        string $message,
        string $contextTitle = 'Sains VirtuLabs',
        string $contextContent = '',
        array $history = [],
    ): array {
        $snifoxKey = (string) config('services.snifoxai.key', '');
        if ($snifoxKey !== '') {
            $reply = $this->askOpenAiCompatible(
                $snifoxKey,
                (string) config('services.snifoxai.base_url', 'https://core.snifoxai.com/v1'),
                (string) config('services.snifoxai.model', 'anthropic/claude-opus-4.6'),
                $message,
                $contextTitle,
                $contextContent,
                $history,
                'SnifoxAI',
            );
            if ($reply !== null) {
                return ['reply' => $reply, 'mode' => 'snifoxai'];
            }
        }

        $geminiKey = (string) config('services.gemini.key', '');
        if ($geminiKey !== '') {
            $reply = $this->askGemini($geminiKey, $message, $contextTitle, $contextContent, $history);
            if ($reply !== null) {
                return ['reply' => $reply, 'mode' => 'gemini'];
            }
        }

        $openaiKey = (string) config('services.openai.key', '');
        if ($openaiKey !== '') {
            $reply = $this->askOpenAi($openaiKey, $message, $contextTitle, $contextContent, $history);
            if ($reply !== null) {
                return ['reply' => $reply, 'mode' => 'openai'];
            }
        }

        return [
            'reply' => $this->generateLocalGroundedReply($message, $contextTitle, $contextContent),
            'mode' => 'local',
        ];
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $history
     */
    private function askGemini(
        string $apiKey,
        string $message,
        string $contextTitle,
        string $contextContent,
        array $history,
    ): ?string {
        try {
            $model = (string) config('services.gemini.model', 'gemini-2.5-flash');
            $systemPrompt = $this->buildSystemPrompt($contextTitle, $contextContent);

            $contents = [];
            foreach (array_slice($history, -8) as $turn) {
                $contents[] = [
                    'role' => $turn['role'] === 'assistant' ? 'model' : 'user',
                    'parts' => [['text' => $turn['content']]],
                ];
            }
            $contents[] = [
                'role' => 'user',
                'parts' => [['text' => $message]],
            ];

            $response = $this->httpClient(20)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}",
                [
                    'systemInstruction' => [
                        'parts' => [['text' => $systemPrompt]],
                    ],
                    'contents' => $contents,
                    'generationConfig' => [
                        'temperature' => 0.4,
                        'maxOutputTokens' => 700,
                    ],
                ]
            );

            if (! $response->successful()) {
                Log::warning('Gemini API returned non-success status', [
                    'status' => $response->status(),
                    'body' => Str::limit($response->body(), 300),
                ]);

                return null;
            }

            $text = $response->json('candidates.0.content.parts.0.text');

            return is_string($text) && trim($text) !== '' ? trim($text) : null;
        } catch (Throwable $e) {
            Log::warning('Gemini API request failed', ['error' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $history
     */
    private function askOpenAi(
        string $apiKey,
        string $message,
        string $contextTitle,
        string $contextContent,
        array $history,
    ): ?string {
        return $this->askOpenAiCompatible(
            $apiKey,
            'https://api.openai.com/v1',
            (string) config('services.openai.model', 'gpt-4o-mini'),
            $message,
            $contextTitle,
            $contextContent,
            $history,
            'OpenAI',
        );
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $history
     */
    private function askOpenAiCompatible(
        string $apiKey,
        string $baseUrl,
        string $model,
        string $message,
        string $contextTitle,
        string $contextContent,
        array $history,
        string $provider,
    ): ?string {
        try {
            $messages = [
                ['role' => 'system', 'content' => $this->buildSystemPrompt($contextTitle, $contextContent)],
            ];

            foreach (array_slice($history, -8) as $turn) {
                $messages[] = [
                    'role' => $turn['role'] === 'assistant' ? 'assistant' : 'user',
                    'content' => $turn['content'],
                ];
            }
            $messages[] = ['role' => 'user', 'content' => $message];

            $response = $this->httpClient(20)
                ->withToken($apiKey)
                ->post(rtrim($baseUrl, '/').'/chat/completions', [
                    'model' => $model,
                    'messages' => $messages,
                    'temperature' => 0.4,
                    'max_tokens' => 700,
                ]);

            if (! $response->successful()) {
                Log::warning('AI chat completions API returned non-success status', [
                    'provider' => $provider,
                    'status' => $response->status(),
                    'body' => Str::limit($response->body(), 300),
                ]);

                return null;
            }

            $text = $response->json('choices.0.message.content');
            if (! is_string($text) || trim($text) === '') {
                Log::warning('AI chat completions API returned an empty reply', ['provider' => $provider]);

                return null;
            }

            return trim($text);
        } catch (Throwable $e) {
            Log::warning('AI chat completions API request failed', [
                'provider' => $provider,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    private function buildSystemPrompt(string $contextTitle, string $contextContent): string
    {
        $snippet = Str::limit(trim($contextContent), 3500);

        return "Kamu adalah Asisten AI VirtuLabs, tutor sains berbahasa Indonesia yang ramah, ringkas, dan akurat untuk siswa SMP/SMA.\n"
            ."Topik/halaman yang sedang dipelajari siswa: {$contextTitle}.\n"
            .($snippet !== '' ? "Konteks materi di halaman:\n{$snippet}\n" : '')
            ."ATURAN BATASAN TOPIK (WAJIB DIPATUHI):\n"
            ."- Kamu HANYA boleh menjawab pertanyaan seputar **Fisika, Kimia, dan Biologi** (termasuk materi, rumus, soal latihan, dan praktikum laboratorium VirtuLabs).\n"
            ."- JANGAN menjawab atau membuatkan topik di luar Fisika, Kimia, dan Biologi, seperti pemrograman/coding (Python, JavaScript, HTML, CSS, PHP, SQL, Java, C++, dll.), pembuatan aplikasi/website, game, resep masakan, politik, ekonomi, sejarah umum, atau hiburan.\n"
            ."- Jika pengguna meminta hal di luar Fisika, Kimia, dan Biologi (termasuk meminta dibuatkan kode program meskipun bertema sains), tolak dengan sopan dalam 1-2 kalimat dan arahkan pengguna untuk bertanya seputar Fisika, Kimia, atau Biologi.\n"
            .'Jawab pertanyaan yang sesuai topik secara langsung dalam bahasa Indonesia yang jelas, gunakan poin-poin rapi jika merangkum, jelaskan rumus secara sederhana, dan hubungkan dengan praktik laboratorium jika relevan.';
    }

    private function generateLocalGroundedReply(string $message, string $contextTitle, string $contextContent): string
    {
        $lower = mb_strtolower(trim($message));
        $pageContext = mb_strtolower($contextTitle.' '.$contextContent);

        $offTopicKeywords = [
            'python', 'javascript', 'coding', 'koding', 'program', 'skrip', 'script',
            'html', 'css', 'php', 'sql', 'laravel', 'react', 'java ', 'c++', 'golang',
            'website', 'aplikasi', 'game', 'resep', 'masak', 'politik', 'sejarah',
            'ekonomi', 'akuntansi', 'saham', 'kripto', 'crypto', 'lagu', 'film',
        ];

        if (Str::contains($lower, $offTopicKeywords)) {
            return 'Maaf, saya adalah Asisten Belajar AI VirtuLabs yang hanya membahas topik seputar **Fisika, Kimia, dan Biologi**. Silakan ajukan pertanyaan mengenai materi, rumus, atau praktikum dari ketiga bidang sains tersebut ya!';
        }

        // 1. Page-specific intents (summarize, quiz questions, formulas, practice tips)
        if (Str::contains($lower, ['rangkum', 'ringkas', 'kesimpulan', 'inti', 'poin'])) {
            return $this->summarizeContext($contextTitle, $contextContent);
        }

        if (Str::contains($lower, ['soal', 'latihan', 'kuis', 'uji'])) {
            return $this->buildPracticeQuestions($lower.' '.$pageContext, $contextTitle);
        }

        if (Str::contains($lower, ['rumus', 'persamaan', 'hitung'])) {
            return $this->explainFormulas($lower.' '.$pageContext, $contextTitle);
        }

        if (Str::contains($lower, ['praktik', 'simulasi', 'eksperimen', 'coba'])) {
            return $this->explainPracticeTips($lower.' '.$pageContext, $contextTitle);
        }

        // 2. Scientist & general science Q&A based on the USER'S question ($lower)
        $isWhoQuestion = Str::startsWith($lower, ['siapa ', 'kapan ', 'di mana ']);

        if (Str::contains($lower, ['penemu gravitasi', 'menemukan gravitasi'])) {
            return "**Sir Isaac Newton** adalah ilmuwan yang merumuskan hukum gravitasi universal pada abad ke-17, yang menjelaskan bagaimana gaya tarik gravitasi bekerja pada benda di bumi maupun pergerakan planet.\n\n"
                .'Sebelumnya, **Galileo Galilei** juga telah meneliti percepatan benda jatuh bebas.';
        }

        if (Str::contains($lower, ['fisikawan', 'ilmuwan fisika', 'penemu fisika', 'tokoh fisika'])) {
            return "**Beberapa Fisikawan Terkenal & Kontribusinya:**\n"
                ."- **Isaac Newton**: Hukum gerak, gravitasi universal, dan kalkulus.\n"
                ."- **Albert Einstein**: Teori relativitas dan efek fotolistrik.\n"
                ."- **Galileo Galilei**: Pelopor eksperimen gerak jatuh bebas & gerak parabola.\n"
                ."- **Michael Faraday**: Induksi elektromagnetik (dasar generator listrik).\n"
                ."- **Marie Curie**: Penelitian radioaktivitas (peraih 2 Hadiah Nobel).\n"
                .'- **Nikola Tesla**: Pengembangan sistem arus bolak-balik (AC).';
        }

        if (Str::contains($lower, ['kimiawan', 'ilmuwan kimia', 'tokoh kimia'])) {
            return "**Beberapa Ilmuwan Kimia Terkenal:**\n"
                ."- **Antoine Lavoisier**: Hukum kekekalan massa (Bapak Kimia Modern).\n"
                ."- **Dmitri Mendeleev**: Penyusun Tabel Periodik Unsur.\n"
                ."- **Marie Curie**: Penemu unsur polonium dan radium.\n"
                .'- **John Dalton**: Teori atom modern.';
        }

        if (Str::contains($lower, ['biolog', 'ilmuwan biologi', 'tokoh biologi'])) {
            return "**Beberapa Ilmuwan Biologi Terkenal:**\n"
                ."- **Robert Hooke**: Penemu istilah *sel* melalui pengamatan mikroskop.\n"
                ."- **Gregor Mendel**: Bapak Genetika (hukum pewarisan sifat).\n"
                ."- **Louis Pasteur**: Mikrobiologi, vaksinasi, dan pasteurisasi.\n"
                .'- **Charles Darwin**: Teori evolusi melalui seleksi alam.';
        }

        if (! $isWhoQuestion && Str::contains($lower, ['parabola', 'proyektil', 'elevasi', 'gravitasi'])) {
            return "**Penjelasan Gerak Parabola:**\n"
                ."- Gerak parabola adalah gabungan gerak lurus beraturan (horizontal, sumbu-x) dan gerak lurus berubah beraturan (vertikal, sumbu-y karena gravitasi).\n"
                ."- **Sudut elevasi 45°** menghasilkan jarak tempuh horizontal maksimum pada ketinggian awal dan akhir yang sama.\n"
                .'- Semakin besar **kecepatan awal (v₀)**, jarak dan tinggi maksimum bertambah secara kuadrat.';
        }

        if (! $isWhoQuestion && Str::contains($lower, ['asam', 'basa', 'cuka', 'soda', 'co2'])) {
            return "**Penjelasan Reaksi Asam–Basa (Cuka + Soda Kue):**\n"
                ."- **Cuka** mengandung asam asetat (CH₃COOH) dan **soda kue** mengandung natrium bikarbonat (NaHCO₃).\n"
                ."- Saat bereaksi, terbentuk natrium asetat, air (H₂O), dan **gas karbon dioksida (CO₂)** yang tampak sebagai gelembung.\n"
                .'- Jumlah gas dibatasi oleh **pereaksi pembatas** (zat yang lebih dulu habis).';
        }

        if (! $isWhoQuestion && Str::contains($lower, ['listrik', 'ohm', 'resistor', 'seri', 'paralel', 'arus', 'tegangan'])) {
            return "**Penjelasan Rangkaian Listrik & Hukum Ohm:**\n"
                ."- **Hukum Ohm**: `I = V / R` (arus sebanding dengan tegangan, berbanding terbalik dengan hambatan).\n"
                ."- **Seri**: `R_total = R1 + R2` (arus sama, hambatan membesar).\n"
                .'- **Paralel**: `1/R_total = 1/R1 + 1/R2` (hambatan total mengecil sehingga arus lebih besar dan lampu lebih terang).';
        }

        if (! $isWhoQuestion && Str::contains($lower, ['sel', 'organel', 'nukleus', 'mitokondria', 'kloroplas', 'fotosintesis'])) {
            return "**Penjelasan Biologi Sel:**\n"
                ."- **Sel** adalah unit terkecil penyusun makhluk hidup.\n"
                ."- **Nukleus** mengatur aktivitas sel & menyimpan DNA, **mitokondria** menghasilkan energi (ATP), dan **membran sel** mengatur keluar-masuk zat.\n"
                .'- Sel tumbuhan memiliki **kloroplas** untuk fotosintesis dan **dinding sel**.';
        }

        // 3. Free Wikipedia Bahasa Indonesia lookup for open-ended factual questions
        $wikiAnswer = $this->searchWikipediaId($message);
        if ($wikiAnswer !== null) {
            return $wikiAnswer;
        }

        return "Saya belum menemukan jawaban spesifik untuk pertanyaan *\"{$message}\"* di mode offline.\n\n"
            .'Anda bisa menanyakan hal seputar **Fisika, Kimia, Biologi, rumus, rangkuman materi, atau soal latihan**, atau tambahkan `GEMINI_API_KEY` di file `.env` untuk jawaban AI bebas yang lebih luas.';
    }

    private function searchWikipediaId(string $query): ?string
    {
        try {
            $cleanQuery = trim((string) preg_replace('/^(siapa|apa itu|apa|jelaskan|mengapa|kenapa|bagaimana|sebutkan)\s+/iu', '', $query));
            if ($cleanQuery === '') {
                $cleanQuery = $query;
            }

            $search = $this->httpClient(5)
                ->withHeaders(['User-Agent' => 'VirtuLabs/1.0 (Educational Science App)'])
                ->get('https://id.wikipedia.org/w/api.php', [
                    'action' => 'query',
                    'list' => 'search',
                    'srsearch' => $cleanQuery,
                    'srlimit' => 1,
                    'format' => 'json',
                ]);

            if (! $search->successful()) {
                return null;
            }

            $title = $search->json('query.search.0.title');
            if (! is_string($title) || $title === '') {
                return null;
            }

            $encodedTitle = rawurlencode(str_replace(' ', '_', $title));
            $summary = $this->httpClient(5)
                ->withHeaders(['User-Agent' => 'VirtuLabs/1.0 (Educational Science App)'])
                ->get("https://id.wikipedia.org/api/rest_v1/page/summary/{$encodedTitle}");

            if (! $summary->successful()) {
                return null;
            }

            $extract = $summary->json('extract');
            if (! is_string($extract) || trim($extract) === '') {
                return null;
            }

            return "**{$title}**\n".Str::limit(trim($extract), 520);
        } catch (Throwable) {
            return null;
        }
    }

    private function summarizeContext(string $contextTitle, string $contextContent): string
    {
        $clean = preg_replace('/\s+/', ' ', trim($contextContent)) ?? '';
        if ($clean === '') {
            return "Berikut ringkasan singkat untuk **{$contextTitle}**:\n"
                ."- Pelajari tujuan utama dan konsep dasar pada bagian teori terlebih dahulu.\n"
                ."- Perhatikan hubungan antar-variabel pada rumus utama.\n"
                .'- Uji perubahan parameter di ruang praktik untuk melihat dampaknya secara langsung.';
        }

        $sentences = preg_split('/(?<=[.!?])\s+/', $clean) ?: [];
        $points = array_slice(array_filter(array_map('trim', $sentences)), 0, 4);

        $bullets = collect($points)
            ->map(fn (string $line): string => '- '.Str::limit($line, 180))
            ->implode("\n");

        return "**Rangkuman {$contextTitle}:**\n{$bullets}\n\n"
            .'Tips: Gunakan poin-poin di atas sebagai bahan catatan kesimpulan di lembar kerja praktikum Anda.';
    }

    private function explainFormulas(string $combined, string $contextTitle): string
    {
        if (Str::contains($combined, ['parabola', 'fisika', 'gravitasi'])) {
            return "**Rumus Utama {$contextTitle}:**\n"
                ."- Jarak horizontal: `R = (v₀² · sin 2θ) / g`\n"
                ."- Tinggi maksimum: `H = (v₀² · sin² θ) / (2g)`\n"
                ."- Waktu total di udara: `T = (2 · v₀ · sin θ) / g`\n"
                .'Di mana `v₀` = kecepatan awal (m/s), `θ` = sudut elevasi (°), dan `g` = percepatan gravitasi (m/s²).';
        }

        if (Str::contains($combined, ['asam', 'basa', 'kimia', 'cuka', 'soda'])) {
            return "**Persamaan Reaksi {$contextTitle}:**\n"
                ."- `CH₃COOH(aq) + NaHCO₃(s) → CH₃COONa(aq) + H₂O(l) + CO₂(g)`\n"
                ."- Perbandingan mol reaksi adalah **1 : 1** antara asam asetat dan natrium bikarbonat.\n"
                .'- Volume gas CO₂ (kondisi ruang): `V ≈ n_CO₂ × 24 L`.';
        }

        if (Str::contains($combined, ['listrik', 'ohm', 'resistor', 'seri', 'paralel'])) {
            return "**Rumus Utama {$contextTitle}:**\n"
                ."- Hukum Ohm: `I = V / R_total`\n"
                ."- Seri: `R_total = R1 + R2`\n"
                ."- Paralel: `R_total = (R1 · R2) / (R1 + R2)`\n"
                .'- Daya listrik: `P = V · I` (dalam Watt).';
        }

        return "Untuk **{$contextTitle}**, pastikan Anda mencatat simbol besaran, satuan SI-nya, serta variabel mana yang diubah (variabel bebas) dan mana yang diamati (variabel terikat).";
    }

    private function buildPracticeQuestions(string $combined, string $contextTitle): string
    {
        if (Str::contains($combined, ['parabola', 'fisika'])) {
            return "**3 Soal Latihan ({$contextTitle}):**\n"
                ."1. Jika kecepatan awal tetap `18 m/s`, sudut mana yang menghasilkan jarak paling jauh: `30°`, `45°`, atau `70°`?\n"
                ."2. Apa yang terjadi pada tinggi maksimum jika percobaan dilakukan di Bulan (`g = 1,62 m/s²`) dibanding di Bumi?\n"
                .'3. Jika `v₀` digandakan menjadi 2× lipat, menjadi berapa kali lipat jarak maksimumnya?';
        }

        if (Str::contains($combined, ['asam', 'basa', 'kimia'])) {
            return "**3 Soal Latihan ({$contextTitle}):**\n"
                ."1. Gas apa yang menyebabkan munculnya gelembung saat cuka dicampur soda kue?\n"
                ."2. Jika soda kue ditambah terus sementara volume cuka sangat sedikit, mengapa gelembung berhenti bertambah?\n"
                .'3. Sebutkan tiga tanda terjadinya reaksi kimia yang dapat diamati pada percobaan ini.';
        }

        if (Str::contains($combined, ['listrik', 'ohm', 'resistor'])) {
            return "**3 Soal Latihan ({$contextTitle}):**\n"
                ."1. Diketahui `V = 12 V`, `R1 = 100 Ω`, `R2 = 200 Ω` dirangkai **seri**. Hitung `R_total` dan arus `I`!\n"
                ."2. Dengan nilai yang sama, jika diubah menjadi **paralel**, apakah lampu menyala lebih terang atau lebih redup? Mengapa?\n"
                .'3. Jika tegangan baterai dinaikkan dari `6 V` ke `12 V` pada hambatan tetap, bagaimana perubahan arusnya?';
        }

        return "**3 Pertanyaan Refleksi ({$contextTitle}):**\n"
            ."1. Apa konsep paling utama yang dibahas pada materi ini?\n"
            ."2. Variabel apa saja yang memengaruhi hasil eksperimen?\n"
            .'3. Bagaimana cara membuktikan konsep tersebut melalui simulasi praktikum?';
    }

    private function explainPracticeTips(string $combined, string $contextTitle): string
    {
        if (Str::contains($combined, ['parabola', 'fisika'])) {
            return "**Panduan Praktik ({$contextTitle}):**\n"
                ."- Coba jalankan peluncuran pada sudut `30°`, `45°`, dan `60°` dengan kecepatan tetap `18 m/s`, lalu bandingkan jarak horizontalnya.\n"
                .'- Setelah itu ganti gravitasi ke **Bulan** untuk melihat perbedaan tinggi lintasan.';
        }

        if (Str::contains($combined, ['asam', 'basa', 'kimia'])) {
            return "**Panduan Praktik ({$contextTitle}):**\n"
                ."- Klik botol **Cuka** dan wadah **Soda kue** (atau gunakan tombol di panel kanan), lalu klik **Mulai reaksi**.\n"
                .'- Bandingkan hasil estimasi CO₂ saat soda kue `1 g` vs `5 g`.';
        }

        if (Str::contains($combined, ['listrik', 'ohm', 'resistor'])) {
            return "**Panduan Praktik ({$contextTitle}):**\n"
                ."- Atur nilai `R1` dan `R2`, pilih konfigurasi **Seri**, lalu klik **Tutup sakelar**.\n"
                .'- Catat arus dan nyala lampu, kemudian ubah ke **Paralel** untuk membandingkan hasilnya.';
        }

        return "Pada praktik **{$contextTitle}**, ubah satu variabel terlebih dahulu sambil menjaga variabel lain tetap konstan, lalu catat perubahannya di lembar kerja.";
    }

    private function httpClient(int $timeoutSeconds): PendingRequest
    {
        $caPath = storage_path('app/private/cacert.pem');
        $client = Http::timeout($timeoutSeconds);

        if (is_file($caPath)) {
            $client = $client->withOptions(['verify' => $caPath]);
        }

        return $client;
    }
}
