export interface VirtuLabConcept {
  title: string;
  body: string;
}

export interface VirtuLabFormula {
  label: string;
  value: string;
}

export interface VirtuLabConfig {
  slug: string;
  sim_mode: string;
  name: string;
  subject: string;
  eyebrow: string;
  short: string;
  duration: string;
  level: string;
  accent: string;
  objective: string;
  theory: string;
  concepts: VirtuLabConcept[];
  formulas: VirtuLabFormula[];
  steps: string[];
  safety: string;
  back_url?: string;
  back_label?: string;
}

export const VIRTULAB_CATALOG: Record<string, VirtuLabConfig> = {
  physics: {
    slug: "physics",
    sim_mode: "physics",
    name: "Gerak Parabola",
    subject: "Fisika",
    eyebrow: "PHYSICS LABORATORY",
    short:
      "Amati bagaimana sudut dan kecepatan awal memengaruhi lintasan proyektil.",
    duration: "15–20 menit",
    level: "Menengah",
    accent: "#4c9d91",
    objective:
      "Memahami hubungan antara kecepatan awal, sudut elevasi, gravitasi, dan lintasan benda yang bergerak secara parabola.",
    theory:
      "Gerak parabola merupakan gabungan gerak lurus beraturan pada sumbu horizontal dan gerak lurus berubah beraturan pada sumbu vertikal. Dalam model ideal, hambatan udara diabaikan sehingga komponen kecepatan horizontal tetap, sedangkan komponen vertikal dipengaruhi gravitasi.",
    concepts: [
      {
        title: "Komponen horizontal",
        body: "Kecepatan horizontal bernilai tetap selama hambatan udara diabaikan.",
      },
      {
        title: "Komponen vertikal",
        body: "Kecepatan vertikal berubah karena percepatan gravitasi yang arahnya ke bawah.",
      },
      {
        title: "Titik tertinggi",
        body: "Pada titik tertinggi, komponen kecepatan vertikal sesaat bernilai nol.",
      },
    ],
    formulas: [
      { label: "Waktu total", value: "t = 2v₀ sin(θ) / g" },
      { label: "Tinggi maksimum", value: "h = v₀² sin²(θ) / 2g" },
      { label: "Jarak horizontal", value: "R = v₀² sin(2θ) / g" },
    ],
    steps: [
      "Atur kecepatan awal pada panel eksperimen.",
      "Tentukan sudut elevasi peluncur.",
      "Pilih nilai gravitasi yang akan digunakan.",
      "Jalankan simulasi dan amati lintasan proyektil.",
      "Bandingkan jarak serta tinggi maksimum pada beberapa percobaan.",
    ],
    safety:
      "Simulasi menggunakan model gerak ideal. Hambatan udara dan bentuk proyektil tidak diperhitungkan.",
  },
  chemistry: {
    slug: "chemistry",
    sim_mode: "chemistry",
    name: "Reaksi Asam–Basa",
    subject: "Kimia",
    eyebrow: "CHEMISTRY LABORATORY",
    short:
      "Pelajari reaksi cuka dan natrium bikarbonat melalui pengamatan pembentukan gas.",
    duration: "10–15 menit",
    level: "Dasar",
    accent: "#6c9da8",
    objective:
      "Mengidentifikasi pereaksi dan produk reaksi asam–basa serta memahami konsep pereaksi pembatas melalui perubahan jumlah bahan.",
    theory:
      "Asam asetat dalam cuka bereaksi dengan natrium bikarbonat (soda kue). Reaksi menghasilkan natrium asetat, air, dan gas karbon dioksida. Gelembung yang terlihat pada percobaan merupakan gas karbon dioksida yang terbentuk selama reaksi.",
    concepts: [
      {
        title: "Reaktan",
        body: "Cuka mengandung asam asetat, sedangkan soda kue mengandung natrium bikarbonat.",
      },
      {
        title: "Produk reaksi",
        body: "Reaksi menghasilkan natrium asetat, air, dan karbon dioksida.",
      },
      {
        title: "Pereaksi pembatas",
        body: "Pereaksi pembatas adalah bahan yang habis lebih dahulu dan membatasi jumlah produk.",
      },
    ],
    formulas: [
      {
        label: "Persamaan reaksi",
        value: "CH₃COOH + NaHCO₃ → CH₃COONa + H₂O + CO₂",
      },
      { label: "Perbandingan mol", value: "1 mol : 1 mol" },
      { label: "Gas terbentuk", value: "n(CO₂) = mol pereaksi pembatas" },
    ],
    steps: [
      "Amati beaker dan bahan yang tersedia.",
      "Atur volume larutan cuka.",
      "Atur massa soda kue yang akan ditambahkan.",
      "Masukkan soda kue ke dalam beaker untuk memulai reaksi.",
      "Amati gelembung dan bandingkan jumlah gas berdasarkan variasi bahan.",
    ],
    safety:
      "Ini adalah simulasi pembelajaran, bukan panduan praktikum keselamatan. Hasil gas menggunakan pendekatan stoikiometri ideal dan kondisi ruang asumsi.",
  },
  electrical: {
    slug: "electrical",
    sim_mode: "electrical",
    name: "Rangkaian Listrik",
    subject: "Fisika",
    eyebrow: "ELECTRICAL LABORATORY",
    short:
      "Susun komponen rangkaian seri dan paralel, lalu amati arus dan tegangan.",
    duration: "15 menit",
    level: "Dasar–Menengah",
    accent: "#c49a61",
    objective:
      "Membandingkan karakteristik rangkaian seri dan paralel serta memahami hubungan tegangan, arus, hambatan, dan daya listrik.",
    theory:
      "Rangkaian seri memiliki satu jalur arus sehingga arus yang melewati setiap komponen sama. Rangkaian paralel memiliki lebih dari satu cabang sehingga tegangan pada setiap cabang sama. Hukum Ohm menjelaskan hubungan tegangan, arus, dan hambatan.",
    concepts: [
      {
        title: "Hukum Ohm",
        body: "Tegangan sama dengan arus dikalikan hambatan (V = I × R).",
      },
      {
        title: "Rangkaian seri",
        body: "Hambatan total merupakan jumlah seluruh hambatan komponen.",
      },
      {
        title: "Rangkaian paralel",
        body: "Kebalikan hambatan total sama dengan jumlah kebalikan hambatan setiap cabang.",
      },
    ],
    formulas: [
      { label: "Hukum Ohm", value: "V = I × R" },
      { label: "Hambatan seri", value: "Rₜ = R₁ + R₂" },
      { label: "Hambatan paralel", value: "1/Rₜ = 1/R₁ + 1/R₂" },
    ],
    steps: [
      "Pilih konfigurasi seri atau paralel.",
      "Atur tegangan sumber dan nilai resistor.",
      "Periksa susunan komponen pada papan rangkaian.",
      "Tutup sakelar untuk mengalirkan arus.",
      "Bandingkan arus, hambatan total, dan daya pada setiap konfigurasi.",
    ],
    safety:
      "Simulasi menggunakan rangkaian DC ideal. Hambatan kabel, suhu komponen, dan toleransi resistor tidak diperhitungkan.",
  },
  biology: {
    slug: "biology",
    sim_mode: "biology",
    name: "Mikroskop & Struktur Sel",
    subject: "Biologi",
    eyebrow: "BIOLOGY LABORATORY",
    short:
      "Amati struktur sel tumbuhan dan sel hewan dengan mikroskop virtual, atur perbesaran, fokus, dan pewarnaan.",
    duration: "15 menit",
    level: "Dasar–Menengah",
    accent: "#3f9678",
    objective:
      "Mengenali organel utama sel eukariotik (nukleus, membran sel, dinding sel, dan kloroplas) serta memahami peran perbesaran dan pewarnaan mikroskop.",
    theory:
      "Sel adalah unit terkecil penyusun makhluk hidup. Sel tumbuhan memiliki dinding sel yang kaku dan kloroplas untuk fotosintesis, sedangkan sel hewan tidak memiliki dinding sel dan berbentuk lebih fleksibel. Untuk mengamati organel yang transparan, mikroskop cahaya memadukan lensa objektif dengan teknik pewarnaan seperti metilen biru.",
    concepts: [
      {
        title: "Sel Tumbuhan vs Hewan",
        body: "Sel tumbuhan memiliki dinding sel dan kloroplas, sedangkan sel hewan tidak memilikinya.",
      },
      {
        title: "Perbesaran Total",
        body: "Perbesaran total adalah hasil kali lensa okuler (10×) dengan lensa objektif yang dipilih.",
      },
      {
        title: "Pewarnaan (Staining)",
        body: "Metilen biru atau iodin meningkatkan kontras nukleus dan dinding sel agar mudah diamati.",
      },
    ],
    formulas: [
      { label: "Perbesaran total", value: "M_total = M_okuler × M_objektif" },
      { label: "Skala mikrometer", value: "1 mm = 1.000 µm" },
      { label: "Diameter sel rata-rata", value: "10 µm – 100 µm" },
    ],
    steps: [
      "Pilih jenis preparat (Sel Tumbuhan atau Sel Hewan).",
      "Tentukan perbesaran lensa objektif.",
      "Atur ketajaman fokus mikrometer.",
      "Aktifkan pewarnaan bila ingin memperjelas nukleus.",
      "Klik Amati Preparat dan catat organel yang terlihat.",
    ],
    safety:
      "Simulasi ini menggunakan model visual edukatif untuk pengamatan struktur sel dasar.",
  },
};

export function resolveSimulationMode(title: string, fallback: string): string {
  const lower = title.toLowerCase();
  if (lower.includes("newton") || lower.includes("gaya gesek")) return "newton";
  if (lower.includes("suhu") || lower.includes("kalor")) return "thermo";
  if (
    lower.includes("gelombang") ||
    lower.includes("bunyi") ||
    lower.includes("cahaya")
  ) {
    return "waves";
  }
  if (
    lower.includes("elektrolit") ||
    lower.includes("titrasi") ||
    lower.includes("skala ph")
  ) {
    return "ph";
  }
  if (lower.includes("struktur atom") || lower.includes("ikatan kimia")) {
    return "atom";
  }
  if (lower.includes("transpor membran") || lower.includes("osmosis")) {
    return "osmosis";
  }
  if (lower.includes("fotosintesis") || lower.includes("jaringan tumbuhan")) {
    return "photosynthesis";
  }
  if (lower.includes("pencernaan") || lower.includes("enzim")) {
    return "digestion";
  }
  if (lower.includes("peredaran darah") || lower.includes("respirasi")) {
    return "circulation";
  }
  if (lower.includes("pembelahan sel") || lower.includes("mitosis")) {
    return "mitosis";
  }
  if (
    lower.includes("genetika") ||
    lower.includes("mendel") ||
    lower.includes("ekosistem")
  ) {
    return "genetics";
  }
  return fallback;
}
