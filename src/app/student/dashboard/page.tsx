import Link from "next/link";
import { redirect } from "next/navigation";
import { auth } from "@/auth";
import { AppShell } from "@/components/AppShell";
import { prisma } from "@/lib/prisma";

export default async function StudentDashboardPage() {
  const session = await auth();
  if (!session?.user?.id) {
    redirect("/login");
  }

  const userId = Number(session.user.id);

  const [
    userRecord,
    laboratories,
    materialsCount,
    experimentsAvailable,
    completedDistinct,
    quizzesTaken,
    recentResults,
    recentQuizResults,
  ] = await Promise.all([
    prisma.user.findUnique({
      where: { id: userId },
      select: { name: true, email: true, createdAt: true },
    }),
    prisma.laboratory.findMany({
      orderBy: { name: "asc" },
      include: {
        _count: { select: { materials: true, experiments: true } },
      },
    }),
    prisma.material.count(),
    prisma.experiment.count(),
    prisma.experimentResult.findMany({
      where: { userId, status: "completed" },
      distinct: ["experimentId"],
      select: { experimentId: true },
    }),
    prisma.quizResult.count({ where: { userId } }),
    prisma.experimentResult.findMany({
      where: { userId },
      orderBy: { updatedAt: "desc" },
      take: 5,
      include: {
        experiment: {
          select: {
            id: true,
            title: true,
            laboratory: { select: { name: true } },
          },
        },
      },
    }),
    prisma.quizResult.findMany({
      where: { userId },
      orderBy: { createdAt: "desc" },
      take: 5,
      include: {
        quiz: {
          select: {
            id: true,
            title: true,
            laboratory: { select: { name: true } },
          },
        },
      },
    }),
  ]);

  const experimentsCompleted = completedDistinct.length;
  const progressPercentage =
    experimentsAvailable === 0
      ? 0
      : Math.min(
          100,
          Math.round((experimentsCompleted / experimentsAvailable) * 100),
        );

  const displayName = userRecord?.name ?? session.user.name ?? "Student";
  const displayEmail = userRecord?.email ?? session.user.email ?? "";
  const registeredDate = userRecord?.createdAt
    ? new Intl.DateTimeFormat("id-ID", {
        day: "2-digit",
        month: "short",
        year: "numeric",
      }).format(userRecord.createdAt)
    : "-";

  return (
    <AppShell title="Dashboard siswa" laboratories={laboratories}>
      <section className="vl-welcome-row">
        <div>
          <div className="vl-eyebrow">
            <span className="vl-eyebrow-line"></span> VIRTUAL SCIENCE LEARNING
          </div>
          <h1>
            Halo, <span>{displayName}.</span>
          </h1>
          <p className="vl-lead">
            Ruang praktikum digital untuk memahami sains melalui eksplorasi,
            materi terstruktur, dan simulasi 3D interaktif.
          </p>
          <div className="mt-5 flex flex-wrap gap-3">
            <a
              href="#pilih-laboratorium"
              className="vl-button vl-button-primary"
            >
              Jelajahi laboratorium{" "}
              <i className="vl-icon vl-icon-arrow-right"></i>
            </a>
            <Link href="/virtulab" className="vl-button vl-button-outline">
              <i className="vl-icon vl-icon-lab"></i> Buka Simulasi 3D
            </Link>
          </div>
        </div>
        <div className="vl-welcome-art" aria-hidden="true">
          <div className="vl-orbit orbit-one"></div>
          <div className="vl-orbit orbit-two"></div>
          <div className="vl-art-core">
            <i className="vl-icon vl-icon-atom"></i>
          </div>
          <span className="vl-art-dot dot-a"></span>
          <span className="vl-art-dot dot-b"></span>
        </div>
      </section>

      <section
        className="mt-5 mb-9 grid gap-4 sm:grid-cols-2 xl:grid-cols-4"
        aria-label="Ringkasan pembelajaran"
      >
        <article className="vl-stat-card">
          <span className="vl-stat-icon mint">
            <i className="vl-icon vl-icon-flask"></i>
          </span>
          <div>
            <small>LABORATORIUM</small>
            <strong>{String(laboratories.length).padStart(2, "0")}</strong>
            <span>Bidang untuk dijelajahi</span>
          </div>
        </article>
        <article className="vl-stat-card">
          <span className="vl-stat-icon sand">
            <i className="vl-icon vl-icon-book"></i>
          </span>
          <div>
            <small>MATERI TERSEDIA</small>
            <strong>{String(materialsCount).padStart(2, "0")}</strong>
            <span>Materi di seluruh bidang</span>
          </div>
        </article>
        <article className="vl-stat-card">
          <span className="vl-stat-icon blue">
            <i className="vl-icon vl-icon-lab"></i>
          </span>
          <div>
            <small>EKSPERIMEN TERSEDIA</small>
            <strong>{String(experimentsAvailable).padStart(2, "0")}</strong>
            <span>Panduan yang bisa dimulai</span>
          </div>
        </article>
        <article className="vl-stat-card">
          <span className="vl-stat-icon mint">
            <i className="vl-icon vl-icon-chart"></i>
          </span>
          <div>
            <small>KUIS DIKERJAKAN</small>
            <strong>{String(quizzesTaken).padStart(2, "0")}</strong>
            <span>Evaluasi yang kamu ikuti</span>
          </div>
        </article>
      </section>

      <div className="mb-10 grid gap-4 lg:grid-cols-[0.85fr_1.15fr]">
        <section className="rounded-[19px] border border-[#e7eeea] bg-white p-6">
          <div className="vl-content-kicker">PROFIL SISWA</div>
          <div className="mt-4 flex items-center gap-4">
            <span
              className="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-[#edf5f0] font-bold text-[#347f70]"
              aria-hidden="true"
            >
              {displayName.trim().slice(0, 1).toUpperCase()}
            </span>
            <div className="min-w-0">
              <h2 className="truncate text-base font-bold text-[#18343a]">
                {displayName}
              </h2>
              <p className="mt-0.5 truncate text-xs text-[#7d9294]">
                {displayEmail}
              </p>
            </div>
          </div>
          <p className="mt-4 text-xs text-[#859795]">
            Terdaftar sejak {registeredDate}
          </p>
        </section>

        <section className="rounded-[19px] border border-[#e7eeea] bg-white p-6">
          <div className="flex items-start justify-between gap-4">
            <div>
              <div className="vl-content-kicker uppercase">
                Progres pembelajaran
              </div>
              <h2 className="mt-1.5 text-base font-bold text-[#18343a]">
                Praktikum yang diselesaikan
              </h2>
            </div>
            <span className="text-2xl font-extrabold tabular-nums text-[#347f70]">
              {progressPercentage}%
            </span>
          </div>
          <div
            className="mt-4 h-2.5 overflow-hidden rounded-full bg-[#edf5f0]"
            role="progressbar"
            aria-label="Progres praktikum"
            aria-valuemin={0}
            aria-valuemax={100}
            aria-valuenow={progressPercentage}
          >
            <div
              className="h-full rounded-full bg-[#3d8c7c] transition-all"
              style={{ width: `${progressPercentage}%` }}
            ></div>
          </div>
          <p className="mt-2.5 text-xs text-[#7d9294]">
            {experimentsCompleted} dari {experimentsAvailable} eksperimen
            tersedia selesai
          </p>
        </section>
      </div>

      <section
        className="vl-section-heading scroll-mt-24"
        id="pilih-laboratorium"
      >
        <div>
          <div className="vl-eyebrow">PILIH RUANG PRAKTIK</div>
          <h2>Jelajahi laboratorium</h2>
          <p>
            Pilih topik untuk mempelajari materi dan melakukan eksperimen
            virtual.
          </p>
        </div>
        <span className="vl-section-count">
          {String(laboratories.length).padStart(2, "0")} LABS
        </span>
      </section>

      <section className="vl-lab-grid">
        {laboratories.map((laboratory) => {
          const visualKey =
            laboratory.slug === "fisika"
              ? "physics"
              : laboratory.slug === "kimia"
                ? "chemistry"
                : laboratory.slug === "biologi"
                  ? "biology"
                  : "electrical";
          const subjectLabel = laboratory.name.replace("Laboratorium ", "");

          return (
            <article
              key={laboratory.slug}
              className={`vl-lab-card lab-${visualKey}`}
            >
              <div className="vl-lab-card-top">
                <span className="vl-subject-pill">{subjectLabel}</span>
                <span className="vl-card-duration">
                  <i className="vl-icon vl-icon-book"></i>
                  {laboratory._count.materials} materi ·{" "}
                  {laboratory._count.experiments} eksperimen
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
                  <svg
                    viewBox="0 0 260 120"
                    className="h-full w-full max-w-[240px]"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <circle
                      className="bio-ovum-ring"
                      cx="166"
                      cy="60"
                      r="38"
                      fill="rgba(255,255,255,0.55)"
                      stroke="#5b9c83"
                      strokeWidth="2.5"
                      strokeDasharray="5 3"
                    />
                    <g className="bio-ovum-core">
                      <circle
                        cx="166"
                        cy="60"
                        r="28"
                        fill="rgba(167,224,200,0.65)"
                        stroke="#3f856c"
                        strokeWidth="2.5"
                      />
                      <circle
                        cx="168"
                        cy="58"
                        r="11"
                        fill="#2c6f59"
                        fillOpacity="0.85"
                      />
                      <circle cx="171" cy="55" r="3.5" fill="#bce4d6" />
                    </g>
                    <g className="bio-sperm bio-sperm-a">
                      <path
                        d="M52 44C66 44 74 52 88 52C98 52 104 48 112 49"
                        stroke="#2c6f59"
                        strokeWidth="2.2"
                        strokeLinecap="round"
                      />
                      <ellipse
                        cx="116"
                        cy="49.5"
                        rx="6"
                        ry="3.8"
                        fill="#2c6f59"
                      />
                    </g>
                    <g className="bio-sperm bio-sperm-b">
                      <path
                        d="M40 65C56 65 66 59 82 61C94 62 102 63 114 61"
                        stroke="#3f856c"
                        strokeWidth="2.4"
                        strokeLinecap="round"
                      />
                      <ellipse
                        cx="119"
                        cy="60.5"
                        rx="6.5"
                        ry="4"
                        fill="#3f856c"
                      />
                    </g>
                    <g className="bio-sperm bio-sperm-c">
                      <path
                        d="M58 82C72 82 80 73 94 74C102 74.5 108 73 115 71"
                        stroke="#5b9c83"
                        strokeWidth="2"
                        strokeLinecap="round"
                      />
                      <ellipse
                        cx="119"
                        cy="70.5"
                        rx="5.5"
                        ry="3.5"
                        fill="#5b9c83"
                      />
                    </g>
                    <g className="bio-zygote">
                      <circle
                        cx="226"
                        cy="34"
                        r="10"
                        fill="rgba(255,255,255,0.6)"
                        stroke="#5b9c83"
                        strokeWidth="1.8"
                      />
                      <circle
                        cx="222"
                        cy="34"
                        r="4"
                        fill="#3f856c"
                        fillOpacity="0.75"
                      />
                      <circle
                        cx="230"
                        cy="34"
                        r="4"
                        fill="#3f856c"
                        fillOpacity="0.75"
                      />
                    </g>
                  </svg>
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
                    <i className="vl-icon vl-icon-signal"></i>Interaktif
                  </span>
                  <Link
                    href={`/laboratories/${laboratory.slug}`}
                    className="vl-arrow-link"
                  >
                    Masuk lab <i className="vl-icon vl-icon-arrow"></i>
                  </Link>
                </div>
              </div>
            </article>
          );
        })}
      </section>

      <section className="vl-how-panel">
        <div className="vl-how-copy">
          <div className="vl-eyebrow">LEARNING FLOW</div>
          <h2>Belajar dengan cara yang lebih nyata.</h2>
          <p>
            Setiap laboratorium dirancang dengan alur sederhana agar konsep yang
            dipelajari langsung terhubung dengan praktik.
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

      <div className="mt-8 grid gap-5 xl:grid-cols-2">
        <section className="overflow-hidden rounded-[19px] border border-[#e7eeea] bg-white">
          <div className="flex items-center justify-between border-b border-[#edf2ef] px-6 py-4">
            <div>
              <h2 className="text-sm font-bold text-[#18343a]">
                Aktivitas praktikum terbaru
              </h2>
              <p className="mt-0.5 text-xs text-[#859795]">
                Catatan yang tersimpan di akunmu.
              </p>
            </div>
            <span className="rounded-full bg-[#edf5f0] px-2.5 py-1 text-[11px] font-bold text-[#3d8c7c]">
              {recentResults.length} catatan
            </span>
          </div>
          {recentResults.length === 0 ? (
            <div className="px-6 py-9 text-center">
              <span className="mx-auto flex size-11 items-center justify-center rounded-2xl bg-[#f4f7f5] text-[#7d9294]">
                ∅
              </span>
              <p className="mt-3 text-sm font-semibold text-[#18343a]">
                Belum ada riwayat praktikum
              </p>
              <p className="mt-1 text-xs text-[#859795]">
                Hasil praktikum yang kamu selesaikan akan muncul di sini.
              </p>
            </div>
          ) : (
            recentResults.map((result) => (
              <div
                key={result.id}
                className="flex items-center justify-between gap-4 border-b border-[#f0f3f1] px-6 py-4 last:border-b-0"
              >
                <div>
                  <p className="text-sm font-semibold text-[#18343a]">
                    {result.experiment.title}
                  </p>
                  <p className="mt-1 text-xs text-[#7d9294]">
                    {result.experiment.laboratory.name} · Diperbarui{" "}
                    {new Intl.DateTimeFormat("id-ID", {
                      day: "2-digit",
                      month: "short",
                      year: "numeric",
                    }).format(result.updatedAt)}
                  </p>
                </div>
                <span
                  className={`rounded-full px-2.5 py-1 text-xs font-semibold ${
                    result.status === "completed"
                      ? "bg-[#eaf5ef] text-[#347f70]"
                      : "bg-[#f6eee1] text-[#a7834f]"
                  }`}
                >
                  {result.status === "completed" ? "Selesai" : "Berlangsung"}
                </span>
              </div>
            ))
          )}
        </section>

        <section className="overflow-hidden rounded-[19px] border border-[#e7eeea] bg-white">
          <div className="flex items-center justify-between border-b border-[#edf2ef] px-6 py-4">
            <div>
              <h2 className="text-sm font-bold text-[#18343a]">
                Riwayat evaluasi
              </h2>
              <p className="mt-0.5 text-xs text-[#859795]">
                Kuis yang sudah kamu kerjakan.
              </p>
            </div>
            <span className="rounded-full bg-[#edf5f0] px-2.5 py-1 text-[11px] font-bold text-[#3d8c7c]">
              {recentQuizResults.length} hasil
            </span>
          </div>
          {recentQuizResults.length === 0 ? (
            <div className="px-6 py-9 text-center">
              <p className="text-sm font-semibold text-[#18343a]">
                Belum ada hasil evaluasi
              </p>
              <p className="mt-1 text-xs text-[#859795]">
                Hasil kuis yang kamu kerjakan akan tercatat di sini.
              </p>
            </div>
          ) : (
            recentQuizResults.map((result) => (
              <div
                key={result.id}
                className="flex items-center justify-between gap-4 border-b border-[#f0f3f1] px-6 py-4 last:border-b-0"
              >
                <div className="min-w-0">
                  <p className="truncate text-sm font-semibold text-[#18343a]">
                    {result.quiz.title}
                  </p>
                  <p className="mt-1 text-xs text-[#7d9294]">
                    {result.quiz.laboratory.name} ·{" "}
                    {new Intl.DateTimeFormat("id-ID", {
                      day: "2-digit",
                      month: "short",
                      year: "numeric",
                    }).format(result.createdAt)}
                  </p>
                </div>
                <span className="shrink-0 rounded-full bg-[#e8f0f4] px-2.5 py-1 text-xs font-semibold text-[#395e58]">
                  Nilai {Number(result.score).toFixed(0)}
                </span>
              </div>
            ))
          )}
        </section>
      </div>
    </AppShell>
  );
}
