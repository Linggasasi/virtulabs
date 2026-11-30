"use client";

import Link from "next/link";
import { useState } from "react";

interface ExperimentRef {
  id: number;
  title: string;
  description: string | null;
  objectives: string | null;
  instructions: string | null;
  simulationType: string | null;
}

interface MaterialDetailClientProps {
  materialId: number;
  title: string;
  description: string | null;
  content: string;
  labName: string;
  labSlug: string;
  simSlug: string | null;
  experiments: ExperimentRef[];
}

export function MaterialDetailClient({
  materialId,
  title,
  description,
  content,
  labName,
  labSlug,
  simSlug,
  experiments,
}: MaterialDetailClientProps) {
  const [mode, setMode] = useState<"theory" | "practice">("theory");

  return (
    <>
      <div className="vl-lab-heading">
        <div>
          <Link className="vl-back-link" href={`/laboratories/${labSlug}`}>
            <i className="vl-icon vl-icon-arrow-left"></i> {labName}
          </Link>
          <div className="vl-eyebrow">
            <span className="vl-eyebrow-line"></span>MATERI PEMBELAJARAN ·{" "}
            {labSlug.toUpperCase()}
          </div>
          <h1>{title}</h1>
          {description && <p className="vl-lead">{description}</p>}
        </div>

        <div
          className="vl-mode-tabs"
          role="tablist"
          aria-label="Mode belajar materi"
        >
          <button
            type="button"
            role="tab"
            aria-selected={mode === "theory"}
            onClick={() => setMode("theory")}
            className={`vl-mode-tab ${mode === "theory" ? "is-active" : ""}`}
          >
            <i className="vl-icon vl-icon-book"></i>
            <span>
              <strong>01 · TEORI</strong>
              <small>Isi materi</small>
            </span>
          </button>
          <div className="vl-tab-connector"></div>
          <button
            type="button"
            role="tab"
            aria-selected={mode === "practice"}
            onClick={() => setMode("practice")}
            className={`vl-mode-tab ${mode === "practice" ? "is-active" : ""}`}
          >
            <i className="vl-icon vl-icon-lab"></i>
            <span>
              <strong>02 · PRAKTIK</strong>
              <small>Panduan &amp; 3D</small>
            </span>
          </button>
        </div>
      </div>

      <div className="vl-theory-layout">
        <article className="vl-theory-main" aria-labelledby="isi-materi">
          {mode === "theory" ? (
            <section>
              <div className="vl-content-kicker">PENGANTAR MATERI · TEORI</div>
              <h2 id="isi-materi">Isi materi</h2>
              <div className="vl-theory-intro whitespace-pre-line">{content}</div>

              <div className="mt-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#dce9e1] bg-[#e8f1eb] p-5">
                <div>
                  <strong className="block text-sm text-[#132a2e]">
                    Siap mencoba praktiknya?
                  </strong>
                  <p className="mt-1 text-xs text-[#526e68]">
                    Lihat tujuan, langkah praktikum, dan simulasi 3D interaktif
                    untuk materi ini.
                  </p>
                </div>
                <button
                  type="button"
                  onClick={() => setMode("practice")}
                  className="vl-button vl-button-primary"
                >
                  Lanjut ke Praktik{" "}
                  <i className="vl-icon vl-icon-arrow-right"></i>
                </button>
              </div>
            </section>
          ) : (
            <section>
              <div className="vl-content-kicker">PANDUAN PRAKTIKUM</div>
              <h2>Praktik &amp; Simulasi</h2>

              {experiments.length > 0 ? (
                experiments.map((experiment) => {
                  const expSimSlug = experiment.simulationType || simSlug;
                  return (
                    <div key={experiment.id} className="mt-4 space-y-4">
                      <h3 className="text-base font-bold text-[#132a2e]">
                        {experiment.title}
                      </h3>

                      {experiment.objectives && (
                        <div className="vl-objective-box">
                          <span className="vl-objective-icon">
                            <i className="vl-icon vl-icon-target"></i>
                          </span>
                          <div>
                            <strong>Tujuan eksperimen</strong>
                            <p className="whitespace-pre-line">
                              {experiment.objectives}
                            </p>
                          </div>
                        </div>
                      )}

                      {experiment.instructions && (
                        <div className="vl-theory-intro whitespace-pre-line">
                          {experiment.instructions}
                        </div>
                      )}

                      <div className="flex flex-wrap gap-3 pt-2">
                        <Link
                          href={
                            expSimSlug
                              ? `/virtulab/lab/${expSimSlug}?material=${materialId}&mode=practice`
                              : "/virtulab"
                          }
                          className="vl-button vl-button-primary"
                        >
                          Buka Simulasi 3D Interaktif{" "}
                          <i className="vl-icon vl-icon-arrow-right"></i>
                        </Link>
                        <Link
                          href={`/experiments/${experiment.id}`}
                          className="vl-button vl-button-outline"
                        >
                          Halaman panduan lengkap
                        </Link>
                      </div>
                    </div>
                  );
                })
              ) : (
                <div className="mt-4 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#dce9e1] bg-[#e8f1eb] p-5">
                  <div>
                    <strong className="block text-sm text-[#132a2e]">
                      Praktik melalui Simulasi 3D {labName}
                    </strong>
                    <p className="mt-1 text-xs text-[#526e68]">
                      Gunakan ruang praktik virtual 3D untuk menguji konsep
                      materi ini secara langsung.
                    </p>
                  </div>
                  <Link
                    href={simSlug ? `/virtulab/lab/${simSlug}` : "/virtulab"}
                    className="vl-button vl-button-primary"
                  >
                    Buka Simulasi 3D{" "}
                    <i className="vl-icon vl-icon-arrow-right"></i>
                  </Link>
                </div>
              )}
            </section>
          )}
        </article>

        <aside className="vl-theory-aside">
          <div className="vl-formula-card">
            <div className="vl-aside-heading">
              <span className="vl-aside-icon">
                <i className="vl-icon vl-icon-lab"></i>
              </span>
              <span>
                <strong>Eksperimen terkait</strong>
                <small>Lanjutkan ke praktik</small>
              </span>
            </div>

            {experiments.length > 0 ? (
              experiments.map((experiment) => (
                <div key={experiment.id} className="vl-formula-row">
                  <small>{experiment.description || "Panduan eksperimen"}</small>
                  <Link
                    href={`/experiments/${experiment.id}`}
                    className="vl-arrow-link mt-1"
                  >
                    {experiment.title} <i className="vl-icon vl-icon-arrow"></i>
                  </Link>
                </div>
              ))
            ) : (
              <div className="vl-formula-row">
                <small>
                  Gunakan simulasi 3D {labName} untuk mempraktikkan materi ini.
                </small>
              </div>
            )}

            {simSlug && (
              <div className="pt-3">
                <Link
                  href={`/virtulab/lab/${simSlug}?material=${materialId}`}
                  className="vl-button vl-button-primary vl-full"
                >
                  Mulai Simulasi 3D{" "}
                  <i className="vl-icon vl-icon-arrow-right"></i>
                </Link>
              </div>
            )}
          </div>

          <div className="vl-info-card">
            <i className="vl-icon vl-icon-lightbulb"></i>
            <div>
              <strong>Semua topik</strong>
              <p>
                Kembali ke daftar materi dan eksperimen di {labName}.
              </p>
              <Link
                href={`/laboratories/${labSlug}`}
                className="vl-button vl-button-outline vl-full"
              >
                Lihat laboratorium{" "}
                <i className="vl-icon vl-icon-arrow-right"></i>
              </Link>
            </div>
          </div>
        </aside>
      </div>
    </>
  );
}
