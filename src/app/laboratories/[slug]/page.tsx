import Link from "next/link";
import { notFound } from "next/navigation";
import { auth } from "@/auth";
import { AppShell } from "@/components/AppShell";
import { prisma } from "@/lib/prisma";

interface PageProps {
  params: Promise<{ slug: string }>;
}

export default async function LaboratoryDetailPage({ params }: PageProps) {
  const { slug } = await params;

  const [laboratory, allLabs, session] = await Promise.all([
    prisma.laboratory.findUnique({
      where: { slug },
      include: {
        materials: {
          orderBy: { id: "asc" },
          include: {
            experiments: {
              select: { simulationType: true },
              take: 1,
            },
          },
        },
        experiments: {
          orderBy: { id: "asc" },
          include: {
            material: { select: { id: true, title: true } },
          },
        },
        _count: {
          select: { materials: true, experiments: true, quizzes: true },
        },
      },
    }),
    prisma.laboratory.findMany({
      orderBy: { id: "asc" },
      select: { id: true, name: true, slug: true },
    }),
    auth(),
  ]);

  if (!laboratory) {
    notFound();
  }

  const simLinks =
    laboratory.slug === "fisika"
      ? [
          { slug: "physics", label: "Simulasi 3D Gerak Parabola" },
          { slug: "electrical", label: "Simulasi 3D Rangkaian Listrik" },
        ]
      : laboratory.slug === "kimia"
        ? [{ slug: "chemistry", label: "Simulasi 3D Reaksi Asam–Basa" }]
        : laboratory.slug === "biologi"
          ? [{ slug: "biology", label: "Simulasi 3D Mikroskop & Sel" }]
          : [];

  const defaultSim =
    laboratory.slug === "fisika"
      ? "physics"
      : laboratory.slug === "kimia"
        ? "chemistry"
        : laboratory.slug === "biologi"
          ? "biology"
          : null;

  const backHref = session?.user
    ? session.user.role === "admin"
      ? "/admin/dashboard"
      : "/student/dashboard"
    : "/";

  return (
    <AppShell
      title={laboratory.name}
      activeLabSlug={laboratory.slug}
      laboratories={allLabs}
    >
      <div className="vl-lab-heading">
        <div>
          <Link className="vl-back-link" href={backHref}>
            <i className="vl-icon vl-icon-arrow-left"></i>{" "}
            {session?.user ? "Kembali ke ringkasan" : "Kembali ke beranda"}
          </Link>
          <div className="vl-eyebrow">
            <span className="vl-eyebrow-line"></span>
            {laboratory.slug.toUpperCase()} LABORATORY
          </div>
          <h1>{laboratory.name}</h1>
          <p className="vl-lead">{laboratory.description}</p>
        </div>
        <div className="vl-lab-meta">
          <span>
            <i className="vl-icon vl-icon-book"></i>
            {laboratory._count.materials} materi
          </span>
          <span>
            <i className="vl-icon vl-icon-lab"></i>
            {laboratory._count.experiments} eksperimen
          </span>
          <span>
            <i className="vl-icon vl-icon-chart"></i>
            {laboratory._count.quizzes} kuis
          </span>
        </div>
      </div>

      {simLinks.length > 0 && (
        <div className="mb-7 rounded-[19px] border border-[#dce9e1] bg-[#e8f1eb] p-5 sm:flex sm:items-center sm:justify-between sm:gap-6">
          <div>
            <div className="vl-eyebrow">VIRTUAL EXPERIMENT ROOM</div>
            <h2 className="mt-1.5 text-lg font-bold text-[#18343a]">
              Ruang Praktik 3D Interaktif
            </h2>
            <p className="mt-1 text-xs leading-relaxed text-[#526e68]">
              Buka ruang simulasi 3D untuk mengatur parameter alat dan mengamati
              hasil reaksi atau gerak secara langsung.
            </p>
          </div>
          <div className="mt-4 flex flex-wrap gap-2.5 sm:mt-0 sm:shrink-0">
            {simLinks.map((sim) => (
              <Link
                key={sim.slug}
                href={`/virtulab/lab/${sim.slug}`}
                className="vl-button vl-button-primary"
              >
                <i className="vl-icon vl-icon-lab"></i> {sim.label}
              </Link>
            ))}
          </div>
        </div>
      )}

      <div className="vl-theory-layout">
        <div className="space-y-6">
          <section id="materi" className="vl-theory-main scroll-mt-24">
            <div className="flex items-end justify-between gap-4 border-b border-[#f0f3f1] pb-4">
              <div>
                <div className="vl-content-kicker">MATERI PEMBELAJARAN</div>
                <h2 className="mt-1 text-xl font-bold text-[#18343a]">
                  Topik &amp; modul
                </h2>
              </div>
              <span className="text-xs font-semibold text-[#7d9294]">
                {laboratory._count.materials} materi
              </span>
            </div>

            {laboratory.materials.length === 0 ? (
              <div className="mt-5 rounded-2xl border border-dashed border-[#ccdad3] bg-[#fafcfb] px-5 py-10 text-center">
                <span className="mx-auto flex size-11 items-center justify-center rounded-2xl bg-white text-[#7d9294] shadow-sm">
                  ∅
                </span>
                <p className="mt-3 text-sm font-semibold text-[#18343a]">
                  Materi belum tersedia
                </p>
                <p className="mt-1 text-xs text-[#859795]">
                  Materi resmi akan tampil di sini setelah ditambahkan
                  administrator.
                </p>
              </div>
            ) : (
              <div className="mt-4 space-y-3">
                {laboratory.materials.map((material, index) => {
                  const materialSimSlug =
                    material.experiments[0]?.simulationType || defaultSim;
                  const materialUrl = materialSimSlug
                    ? `/virtulab/lab/${materialSimSlug}?material=${material.id}`
                    : `/materials/${material.id}`;

                  return (
                    <Link
                      key={material.id}
                      href={materialUrl}
                      className="group flex items-center justify-between gap-4 rounded-2xl border border-[#e3ece8] bg-white/85 p-4 shadow-xs transition duration-150 hover:-translate-y-0.5 hover:border-[#9ec8ba] hover:bg-[#f4faf7] hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#2c7e6d]/25"
                    >
                      <div className="flex min-w-0 items-start gap-3.5">
                        <span className="vl-concept-number mt-0.5">
                          {String(index + 1).padStart(2, "0")}
                        </span>
                        <div className="min-w-0">
                          <h3 className="font-bold text-[#18343a] transition-colors group-hover:text-[#1d5d50]">
                            {material.title}
                          </h3>
                          <p className="mt-1 text-xs leading-relaxed text-[#7d9294]">
                            {material.description ||
                              "Pelajari konsep dan istilah penting pada topik ini."}
                          </p>
                        </div>
                      </div>
                      <span
                        className="flex size-8 shrink-0 items-center justify-center rounded-xl bg-[#edf7f3] text-[#2c7e6d] transition duration-150 group-hover:translate-x-0.5 group-hover:bg-[#2c7e6d] group-hover:text-white"
                        aria-hidden="true"
                      >
                        <i className="vl-icon vl-icon-arrow"></i>
                      </span>
                    </Link>
                  );
                })}
              </div>
            )}
          </section>

          <section className="vl-theory-main">
            <div className="flex items-end justify-between gap-4 border-b border-[#f0f3f1] pb-4">
              <div>
                <div className="vl-content-kicker">PANDUAN EKSPERIMEN</div>
                <h2 className="mt-1 text-xl font-bold text-[#18343a]">
                  Daftar praktikum
                </h2>
              </div>
              <span className="text-xs font-semibold text-[#7d9294]">
                {laboratory._count.experiments} eksperimen
              </span>
            </div>

            {laboratory.experiments.length === 0 ? (
              <div className="mt-5 rounded-2xl border border-dashed border-[#ccdad3] bg-[#fafcfb] px-5 py-10 text-center">
                <p className="text-sm font-semibold text-[#18343a]">
                  Eksperimen belum tersedia
                </p>
                <p className="mt-1 text-xs text-[#859795]">
                  Panduan praktikum akan tampil di sini setelah ditambahkan
                  administrator.
                </p>
              </div>
            ) : (
              <div className="mt-4 divide-y divide-[#f0f3f1]">
                {laboratory.experiments.map((experiment) => (
                  <article
                    key={experiment.id}
                    className="flex flex-col gap-4 py-4 sm:flex-row sm:items-center sm:justify-between"
                  >
                    <div className="min-w-0">
                      <h3 className="font-bold text-[#18343a]">
                        {experiment.title}
                      </h3>
                      <p className="mt-1 text-xs leading-relaxed text-[#7d9294]">
                        {experiment.description || "Panduan eksperimen virtual"}
                      </p>
                      {experiment.material && (
                        <p className="mt-1 text-[11px] font-medium text-[#5c9b88]">
                          Materi: {experiment.material.title}
                        </p>
                      )}
                    </div>
                    <Link
                      href={`/experiments/${experiment.id}`}
                      className="vl-button vl-button-primary shrink-0"
                    >
                      Mulai eksperimen{" "}
                      <i className="vl-icon vl-icon-arrow-right"></i>
                    </Link>
                  </article>
                ))}
              </div>
            )}
          </section>
        </div>

        <aside className="vl-theory-aside">
          <div className="vl-formula-card">
            <div className="vl-aside-heading">
              <span className="vl-aside-icon">
                <i className="vl-icon vl-icon-chart"></i>
              </span>
              <span>
                <strong>Ringkasan bidang</strong>
                <small>Statistik dari database</small>
              </span>
            </div>
            <div className="vl-formula-row">
              <small>Materi tersedia</small>
              <strong>{laboratory._count.materials} modul</strong>
            </div>
            <div className="vl-formula-row">
              <small>Panduan eksperimen</small>
              <strong>{laboratory._count.experiments} percobaan</strong>
            </div>
            <div className="vl-formula-row">
              <small>Evaluasi kuis</small>
              <strong>{laboratory._count.quizzes} kuis</strong>
            </div>
          </div>

          <div className="vl-info-card">
            <i className="vl-icon vl-icon-lightbulb"></i>
            <div>
              <strong>Eksplorasi 3D Interaktif</strong>
              <p>
                Ingin langsung belajar teori &amp; mencoba simulasi praktikum 3D
                interaktif untuk {laboratory.name}?
              </p>
              <Link
                href={defaultSim ? `/virtulab/lab/${defaultSim}` : "/virtulab"}
                className="vl-button vl-button-primary vl-full"
              >
                {defaultSim ? "Mulai Teori & Praktik 3D" : "Buka katalog 3D"}{" "}
                <i className="vl-icon vl-icon-arrow-right"></i>
              </Link>
            </div>
          </div>
        </aside>
      </div>
    </AppShell>
  );
}
