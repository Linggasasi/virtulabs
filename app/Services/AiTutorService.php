<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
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

            $response = Http::timeout(20)->post(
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
                return null;
            }

            $text = $response->json('candidates.0.content.parts.0.text');

            return is_string($text) && trim($text) !== '' ? trim($text) : null;
        } catch (Throwable) {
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
        try {
            $model = (string) config('services.openai.model', 'gpt-4o-mini');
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

            $response = Http::withToken($apiKey)
                ->timeout(20)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $model,
                    'messages' => $messages,
                    'temperature' => 0.4,
                    'max_tokens' => 700,
                ]);

            if (! $response->successful()) {
                return null;
            }

            $text = $response->json('choices.0.message.content');

            return is_string($text) && trim($text) !== '' ? trim($text) : null;
        } catch (Throwable) {
            return null;
        }
    }

    private function buildSystemPrompt(string $contextTitle, string $contextContent): string
    {
        $snippet = Str::limit(trim($contextContent), 3500);

        return "Kamu adalah Asisten AI VirtuLabs, tutor sains berbahasa Indonesia yang ramah, ringkas, dan akurat untuk siswa SMP/SMA.\n"
            ."Topik/halaman yang sedang dipelajari siswa: {$contextTitle}.\n"
            .($snippet !== '' ? "Konteks materi di halaman:\n{$snippet}\n" : '')
            .'Jawab dalam bahasa Indonesia yang jelas, gunakan poin-poin rapi jika merangkum, jelaskan rumus secara sederhana, dan hubungkan dengan praktik laboratorium jika relevan.';
    }

    private function generateLocalGroundedReply(string $message, string $contextTitle, string $contextContent): string
    {
        $lower = mb_strtolower($message);
        $combined = mb_strtolower($contextTitle.' '.$contextContent.' '.$message);

        if (Str::contains($lower, ['rangkum', 'ringkas', 'kesimpulan', 'inti', 'poin'])) {
            return $this->summarizeContext($contextTitle, $contextContent);
        }

        if (Str::contains($lower, ['soal', 'latihan', 'kuis', 'uji'])) {
            return $this->buildPracticeQuestions($combined, $contextTitle);
        }

        if (Str::contains($lower, ['rumus', 'persamaan', 'hitung'])) {
            return $this->explainFormulas($combined, $contextTitle);
        }

        if (Str::contains($lower, ['praktik', 'simulasi', 'eksperimen', 'coba'])) {
            return $this->explainPracticeTips($combined, $contextTitle);
        }

        if (Str::contains($combined, ['parabola', 'proyektil', 'elevasi', 'gravitasi', 'fisika'])) {
            return "Dalam **{$contextTitle}** (Fisika - Gerak Parabola):\n"
                ."- Gerak parabola adalah gabungan gerak lurus beraturan (horizontal, sumbu-x) dan gerak lurus berubah beraturan (vertikal, sumbu-y karena gravitasi).\n"
                ."- **Sudut elevasi 45°** menghasilkan jarak tempuh horizontal maksimum pada ketinggian awal dan akhir yang sama.\n"
                ."- Semakin besar **kecepatan awal (v₀)**, jarak dan tinggi maksimum bertambah secara kuadrat.\n\n"
                .'Ingin saya buatkan **rangkuman materi** atau **3 soal latihan** untuk topik ini?';
        }

        if (Str::contains($combined, ['asam', 'basa', 'cuka', 'soda', 'co2', 'kimia'])) {
            return "Dalam **{$contextTitle}** (Kimia - Reaksi Asam–Basa):\n"
                ."- **Cuka** mengandung asam asetat (CH₃COOH) dan **soda kue** mengandung natrium bikarbonat (NaHCO₃).\n"
                ."- Saat keduanya bereaksi, terbentuk natrium asetat, air (H₂O), dan **gas karbon dioksida (CO₂)** yang tampak sebagai gelembung.\n"
                ."- Jumlah gas yang terbentuk dibatasi oleh **pereaksi pembatas** (zat yang lebih dulu habis secara stoikiometri).\n\n"
                .'Anda bisa klik *"Rangkum materi ini"* atau tanyakan bagian reaksi mana yang masih membingungkan.';
        }

        if (Str::contains($combined, ['listrik', 'ohm', 'resistor', 'seri', 'paralel', 'arus', 'tegangan'])) {
            return "Dalam **{$contextTitle}** (Rangkaian Listrik & Hukum Ohm):\n"
                ."- **Hukum Ohm**: `I = V / R` (arus berbanding lurus dengan tegangan, berbanding terbalik dengan hambatan).\n"
                ."- **Rangkaian Seri**: `R_total = R1 + R2` (arus sama di tiap resistor, hambatan total membesar).\n"
                ."- **Rangkaian Paralel**: `1/R_total = 1/R1 + 1/R2` (tegangan sama di tiap cabang, hambatan total lebih kecil sehingga arus total lebih besar dan lampu lebih terang).\n\n"
                .'Mau saya bantu buatkan **contoh hitungan** atau **soal latihan**?';
        }

        if (Str::contains($combined, ['biologi', 'sel', 'organel', 'mikroorganisme', 'ekosistem'])) {
            return "Dalam **{$contextTitle}** (Biologi):\n"
                ."- **Sel** adalah unit struktural dan fungsional terkecil makhluk hidup.\n"
                ."- Bagian utama sel meliputi **membran sel** (pengatur keluar-masuk zat), **sitoplasma** (tempat organel), dan **nukleus** (pusat kendali genetik).\n\n"
                .'Jika ada bagian materi di halaman ini yang ingin dirangkum atau dijelaskan lebih detail, tuliskan saja istilahnya!';
        }

        return $this->summarizeContext($contextTitle, $contextContent)
            ."\n\nJika ada istilah atau bagian tertentu dari **{$contextTitle}** yang ingin diperjelas, ketikkan pertanyaannya di bawah.";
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
}
