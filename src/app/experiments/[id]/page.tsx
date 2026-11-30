import Link from "next/link";
import { notFound } from "next/navigation";
import { AppShell } from "@/components/AppShell";
import { prisma } from "@/lib/prisma";

interface PageProps {
  params: Promise<{ id: string }>;
}

export default async function ExperimentDetailPage({ params }: PageProps) {
  const { id } = await params;
  const experimentId = Number(id);
  if (!Number.isInteger(experimentId) || experimentId <= 0) {
    notFound();
  }

  const [experiment, allLabs] = await Promise.all([
    prisma.experiment.findUnique({
      where: { id: experimentId },
      include: {
        laboratory: true,
        material: { select: { id: true, title: true } },
      },
    }),
    prisma.laboratory.findMany({
      orderBy: { id: "asc" },
      select: { id: true, name: true, slug: true },
    }),
  ]);

  if (!experiment) {
    notFound();
  }

  const simSlug =
    experiment.simulationType ||
    (experiment.laboratory.slug === "fisika"
      ? "physics"
      : experiment.laboratory.slug === "kimia"
        ? "chemistry"
        : experiment.laboratory.slug === "biologi"
          ? "biology"
          : null);

  const labHref = simSlug
    ? `/virtulab/lab/${simSlug}?${new URLSearchParams({
        ...(experiment.materialId
          ? { material: String(experiment.materialId) }
          : {}),
        mode: "practice",
      }).toString()}`
    : "/virtulab";

  return (
    <AppShell
      title={experiment.title}
      activeLabSlug={experiment.laboratory.slug}
      laboratories={allLabs}
    >
      <div className="vl-lab-heading">
        <div>
          <Link
            className="vl-back-link"
            href={`/laboratories/${experiment.laboratory.slug}`}
          >
            <i className="vl-icon vl-icon-arrow-left"></i>{" "}
            {experiment.laboratory.name}
          </Link>
          <div className="vl-eyebrow">
            <span className="vl-eyebrow-line"></span>PANDUAN EKSPERIMEN ·{" "}
            {experiment.laboratory.slug.toUpperCase()}
          </div>
          <h1>{experiment.title}</h1>
          {experiment.description && (
            <p className="vl-lead">{experiment.description}</p>
          )}
        </div>
      </div>

      <div className="vl-theory-layout">
        <article className="vl-theory-main">
          <div className="vl-content-kicker">INSTRUKSI PRAKTIKUM</div>
          <h2>Langkah dan instruksi</h2>

          {experiment.objectives && (
            <div className="vl-objective-box">
              <span className="vl-objective-icon">
                <i className="vl-icon vl-icon-target"></i>
              </span>
              <div>
                <strong>Tujuan eksperimen</strong>
                <p className="whitespace-pre-line">{experiment.objectives}</p>
              </div>
            </div>
          )}

          {experiment.instructions ? (
            <div className="vl-theory-intro whitespace-pre-line">
              {experiment.instructions}
            </div>
          ) : (
            <p className="mt-3 text-sm text-[#7d9294]">
              Panduan langkah eksperimen belum ditambahkan.
            </p>
          )}

          {!experiment.objectives && !experiment.instructions && (
            <p
              className="mt-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900"
              role="status"
            >
              Panduan ini masih disiapkan. Kembali ke laboratorium untuk
              memilih materi lain.
            </p>
          )}
        </article>

        <aside className="vl-theory-aside">
          {experiment.material && (
            <div className="vl-formula-card">
              <div className="vl-aside-heading">
                <span className="vl-aside-icon">
                  <i className="vl-icon vl-icon-book"></i>
                </span>
                <span>
                  <strong>Materi pendukung</strong>
                  <small>Referensi teori</small>
                </span>
              </div>
              <div className="vl-formula-row">
                <small>Pelajari konsep sebelum praktik</small>
                <Link
                  href={`/materials/${experiment.material.id}`}
                  className="vl-arrow-link mt-1"
                >
                  Baca materi: {experiment.material.title}{" "}
                  <i className="vl-icon vl-icon-arrow"></i>
                </Link>
              </div>
            </div>
          )}

          <div className="vl-info-card">
            <i className="vl-icon vl-icon-lab"></i>
            <div>
              <strong>Simulasi 3D Interaktif</strong>
              <p>
                Coba langsung ruang praktik virtual 3D untuk mengamati
                eksperimen secara visual.
              </p>
              <Link href={labHref} className="vl-button vl-button-primary vl-full">
                Buka ruang praktik 3D{" "}
                <i className="vl-icon vl-icon-arrow-right"></i>
              </Link>
            </div>
          </div>
        </aside>
      </div>
    </AppShell>
  );
}
