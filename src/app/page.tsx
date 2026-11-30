import Link from "next/link";
import { GuestFooter, GuestHeader } from "@/components/GuestHeader";
import { VlLogo } from "@/components/VlLogo";
import { VlSubjectIcon } from "@/components/VlSubjectIcon";
import { prisma } from "@/lib/prisma";

const FALLBACK_LABS = [
  {
    id: 1,
    name: "Laboratorium Fisika",
    slug: "fisika",
    description:
      "Jelajahi gerak, gaya, energi, listrik, gelombang, dan optik melalui pembelajaran berbasis eksperimen.",
  },
  {
    id: 2,
    name: "Laboratorium Kimia",
    slug: "kimia",
    description:
      "Pelajari atom, ikatan, larutan, asam-basa, dan reaksi melalui kegiatan virtual yang aman.",
  },
  {
    id: 3,
    name: "Laboratorium Biologi",
    slug: "biologi",
    description:
      "Amati sel, jaringan, sistem organ, mikroorganisme, ekosistem, dan genetika.",
  },
];

export default async function HomePage() {
  let laboratories = FALLBACK_LABS;
  try {
    const dbLabs = await prisma.laboratory.findMany({
      orderBy: { id: "asc" },
      select: { id: true, name: true, slug: true, description: true },
    });
    if (dbLabs.length > 0) {
      laboratories = dbLabs.map((l) => ({
        ...l,
        description: l.description ?? "",
      }));
    }
  } catch {
    // Fallback if DB is unavailable
  }

  return (
    <div className="min-h-screen flex flex-col">
      <GuestHeader />

      <main className="mx-auto w-full max-w-[1360px] flex-1 px-5 py-9 sm:px-9 sm:py-12">
        <section className="vl-glass vl-hero-stage p-7 sm:p-11">
          <div className="vl-welcome-row">
            <div className="max-w-2xl">
              <div className="vl-eyebrow">
                <span className="vl-eyebrow-line"></span> VIRTUAL SCIENCE LEARNING
              </div>
              <h1>
                Rasa ingin tahu adalah <span>awal penemuan.</span>
              </h1>
              <p className="vl-lead">
                Pilih bidang sains, pelajari teori dan panduan praktikum, lalu
                lakukan eksperimen virtual 3D secara interaktif dalam satu ruang
                belajar digital.
              </p>
              <div className="mt-7 flex flex-wrap items-center gap-3">
                <Link href="/register" className="vl-button vl-button-primary">
                  Mulai belajar <i className="vl-icon vl-icon-arrow-right"></i>
                </Link>
                <Link href="/virtulab" className="vl-button vl-button-outline">
                  <VlLogo className="size-4" /> Coba Simulasi 3D
                </Link>
                <a href="#laboratorium" className="vl-button vl-button-soft">
                  Jelajahi laboratorium
                </a>
              </div>
            </div>

            <div className="vl-welcome-art hidden sm:grid" aria-hidden="true">
              <div className="vl-orbit orbit-one"></div>
              <div className="vl-orbit orbit-two"></div>
              <div className="vl-art-core">
                <VlSubjectIcon subject="physics" className="size-9" />
              </div>
              <span className="vl-art-dot dot-a"></span>
              <span className="vl-art-dot dot-b"></span>
            </div>
          </div>
        </section>

        <section className="vl-stat-grid" aria-label="Keunggulan VirtuLabs">
          <article className="vl-stat-card">
            <span className="vl-stat-icon mint">
              <VlLogo variant="orbit" className="size-6" />
            </span>
            <div>
              <small>LABORATORIUM</small>
              <strong>
                {String(Math.max(laboratories.length, 3)).padStart(2, "0")}
              </strong>
              <span>Bidang Fisika, Kimia &amp; Biologi</span>
            </div>
          </article>
          <article className="vl-stat-card">
            <span className="vl-stat-icon sand">
              <i className="vl-icon vl-icon-book" aria-hidden="true"></i>
            </span>
            <div>
              <small>ALUR BELAJAR</small>
              <strong>2 Mode</strong>
              <span>Materi teori &amp; praktik interaktif</span>
            </div>
          </article>
          <article className="vl-stat-card">
            <span className="vl-stat-icon blue">
              <i className="vl-icon vl-icon-cube" aria-hidden="true"></i>
            </span>
            <div>
              <small>WORKBENCH 3D</small>
              <strong>Real-time</strong>
              <span>Eksperimen virtual berbasis WebGL</span>
            </div>
          </article>
        </section>

        <section id="laboratorium" className="scroll-mt-24">
          <div className="vl-section-heading">
            <div>
              <div className="vl-eyebrow">PILIH RUANG PRAKTIK</div>
              <h2>Jelajahi laboratorium</h2>
              <p>
                Pilih bidang untuk mempelajari materi, panduan eksperimen, dan
                simulasi interaktif.
              </p>
            </div>
            <span className="vl-section-count">
              {String(laboratories.length).padStart(2, "0")} LABS
            </span>
          </div>

          <div className="vl-lab-grid">
            {laboratories.map((laboratory) => {
              const visualKey =
                laboratory.slug === "fisika"
                  ? "physics"
                  : laboratory.slug === "kimia"
                    ? "chemistry"
                    : laboratory.slug === "biologi"
                      ? "biology"
                      : "electrical";
              const subjectLabel = laboratory.name.replace(
                "Laboratorium ",
                "",
              );

              return (
                <article
                  key={laboratory.slug}
                  className={`vl-lab-card lab-${visualKey}`}
                >
                  <div className="vl-lab-card-top">
                    <span className="vl-subject-pill inline-flex items-center gap-1.5">
                      <VlSubjectIcon
                        subject={laboratory.slug}
                        className="size-3.5"
                      />{" "}
                      {subjectLabel}
                    </span>
                    <span className="vl-card-duration">
                      <i className="vl-icon vl-icon-signal"></i>Interaktif
                    </span>
                  </div>

                  <div
                    className={`vl-lab-illustration illustration-${visualKey}`}
                    aria-hidden="true"
                  >
                    {visualKey === "physics" ? (
                      <>
                        <div className="physics-platform"></div>
                        <div className="physics-launcher"></div>
                        <div className="physics-ball"></div>
                        <div className="physics-target"></div>
                      </>
                    ) : visualKey === "chemistry" ? (
                      <>
                        <div className="chem-bottle bottle-left">
                          <span></span>
                        </div>
                        <div className="chem-beaker">
                          <span></span>
                        </div>
                        <div className="chem-bottle bottle-right">
                          <span></span>
                        </div>
                      </>
                    ) : visualKey === "biology" ? (
                      <div className="bio-cell">
                        <span className="bio-organelle bio-org-a"></span>
                        <div className="bio-nucleus"></div>
                        <span className="bio-organelle bio-org-b"></span>
                      </div>
                    ) : (
                      <div className="circuit-board">
                        <span className="circuit-line"></span>
                        <span className="circuit-resistor r-one"></span>
                        <span className="circuit-resistor r-two"></span>
                        <span className="circuit-bulb"></span>
                      </div>
                    )}
                  </div>

                  <div className="vl-lab-card-body">
                    <div className="vl-card-kicker">
                      {laboratory.slug.toUpperCase()} LABORATORY
                    </div>
                    <h3>{laboratory.name}</h3>
                    <p>{laboratory.description}</p>
                    <div className="vl-card-footer">
                      <span className="vl-level">
                        <i className="vl-icon vl-icon-book"></i>Materi &amp;
                        Praktik
                      </span>
                      <Link
                        href={`/laboratories/${laboratory.slug}`}
                        className="vl-arrow-link"
                      >
                        Lihat lab <i className="vl-icon vl-icon-arrow"></i>
                      </Link>
                    </div>
                  </div>
                </article>
              );
            })}
          </div>
        </section>

        <section id="cara-belajar" className="vl-how-panel scroll-mt-24">
          <div className="vl-how-copy">
            <div className="vl-eyebrow">LEARNING FLOW</div>
            <h2>Belajar dengan cara yang lebih nyata.</h2>
            <p>
              Setiap laboratorium dirancang dengan alur sederhana agar konsep
              yang dipelajari langsung terhubung dengan praktik.
            </p>
          </div>
          <div className="vl-flow-steps">
            <div className="vl-flow-step">
              <span>01</span>
              <strong>Pelajari teori</strong>
              <small>Pahami konsep, rumus, dan tujuan eksperimen.</small>
            </div>
            <i className="vl-icon vl-icon-arrow-right"></i>
            <div className="vl-flow-step">
              <span>02</span>
              <strong>Lakukan praktik</strong>
              <small>Atur alat dan parameter dalam ruang 3D virtual.</small>
            </div>
            <i className="vl-icon vl-icon-arrow-right"></i>
            <div className="vl-flow-step">
              <span>03</span>
              <strong>Amati hasil</strong>
              <small>Bandingkan hasil dan tulis kesimpulan.</small>
            </div>
          </div>
        </section>

        <section className="vl-glass-dark mt-7 overflow-hidden p-8 text-center text-white sm:p-12">
          <div className="mx-auto max-w-2xl">
            <p className="text-[10px] font-extrabold uppercase tracking-[1.8px] text-[#9ac8c0]">
              LABORATORIUM KELAS VIRTUAL
            </p>
            <h2 className="mt-3 font-['Newsreader'] text-3xl font-semibold tracking-tight text-white sm:text-4xl">
              Pertanyaan sainsmu layak untuk dijelajahi.
            </h2>
            <p className="mt-3 text-sm leading-relaxed text-[#cce1dc]">
              Buat akun siswa untuk menyimpan progres praktikum, mencoba
              simulasi 3D, dan mencatat hasil pengamatanmu.
            </p>
            <div className="mt-6 flex flex-wrap items-center justify-center gap-3">
              <Link
                href="/register"
                className="rounded-xl bg-[#bce4d6] px-5 py-3 text-xs font-extrabold text-[#102a31] shadow-sm transition hover:bg-white"
              >
                Daftar gratis
              </Link>
              <Link
                href="/virtulab"
                className="rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-xs font-bold text-[#e5f1ec] backdrop-blur-sm transition hover:bg-white/20"
              >
                Buka katalog 3D
              </Link>
            </div>
          </div>
        </section>
      </main>

      <GuestFooter />
    </div>
  );
}
