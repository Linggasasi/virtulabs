"use client";

import Link from "next/link";
import { useState } from "react";
import { VlSubjectIcon } from "@/components/VlSubjectIcon";

interface QuizCatalogItem {
  id: number;
  title: string;
  description: string | null;
  labName: string;
  labSlug: string;
  questionsCount: number;
  bestScore: number | null;
}

interface QuizzesIndexClientProps {
  quizzes: QuizCatalogItem[];
}

export function QuizzesIndexClient({ quizzes }: QuizzesIndexClientProps) {
  const [filter, setFilter] = useState<string>("all");

  const filtered =
    filter === "all"
      ? quizzes
      : quizzes.filter((q) => q.labSlug === filter);

  return (
    <div className="space-y-6">
      <div className="vl-lab-heading" style={{ marginBottom: "10px" }}>
        <div>
          <div className="vl-eyebrow">
            <span className="vl-eyebrow-line"></span> PRE-TEST &amp; POST-TEST
          </div>
          <h1>
            Kuis &amp; Evaluasi{" "}
            <span className="text-[#2c7e6d]">Pemahaman</span>
          </h1>
          <p className="vl-lead">
            Ukur pemahamanmu sebelum memulai praktikum (Pre-Test) maupun
            setelah selesai belajar (Post-Test).
          </p>
        </div>
        <span className="vl-section-count">
          {String(quizzes.length).padStart(2, "0")} KUIS
        </span>
      </div>

      <div className="flex flex-wrap gap-2" id="quizFilterBar">
        {[
          { key: "all", label: `Semua (${quizzes.length})` },
          { key: "fisika", label: "Fisika" },
          { key: "kimia", label: "Kimia" },
          { key: "biologi", label: "Biologi" },
        ].map((btn) => (
          <button
            key={btn.key}
            type="button"
            onClick={() => setFilter(btn.key)}
            className={`vl-button !px-4 !py-2 !text-xs ${
              filter === btn.key ? "vl-button-primary" : "vl-button-soft"
            }`}
          >
            {btn.label}
          </button>
        ))}
      </div>

      <div className="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        {filtered.length === 0 ? (
          <div className="vl-glass p-8 text-sm text-[#5a7475] md:col-span-3">
            Belum ada kuis tersedia. Jalankan seeder kuis untuk menyiapkan soal
            evaluasi.
          </div>
        ) : (
          filtered.map((quiz) => {
            const isPreTest = quiz.title.toLowerCase().includes("pre-test");
            const isMaterialQuiz = quiz.title.startsWith("Kuis:");

            return (
              <article
                key={quiz.id}
                className="vl-glass flex flex-col justify-between p-6 transition hover:-translate-y-1"
              >
                <div>
                  <div className="flex items-center justify-between gap-2">
                    <span className="vl-subject-pill inline-flex items-center gap-1.5">
                      <VlSubjectIcon
                        subject={quiz.labSlug}
                        className="size-3.5"
                      />
                      {quiz.labName.replace("Laboratorium ", "")}
                    </span>
                    <span
                      className={`rounded-full px-2.5 py-1 text-[10px] font-extrabold ${
                        isPreTest
                          ? "bg-[#f7ebd6] text-[#9c7238]"
                          : isMaterialQuiz
                            ? "bg-[#e3eff8] text-[#285a84]"
                            : "bg-[#dff2ea] text-[#1d5d50]"
                      }`}
                    >
                      {isPreTest
                        ? "SEBELUM BELAJAR"
                        : isMaterialQuiz
                          ? "KUIS MATERI"
                          : "SETELAH BELAJAR"}
                    </span>
                  </div>

                  <h2 className="mt-4 font-['Newsreader'] text-xl font-semibold leading-snug text-[#132a2e]">
                    {quiz.title}
                  </h2>
                  <p className="mt-2 text-xs leading-relaxed text-[#5a7475]">
                    {quiz.description}
                  </p>
                </div>

                <div className="mt-5 border-t border-[#c4dad4]/60 pt-4">
                  <div className="mb-3 flex items-center justify-between text-[11px] font-semibold text-[#5a7475]">
                    <span>{quiz.questionsCount} Soal Pilihan Ganda</span>
                    {quiz.bestScore !== null ? (
                      <span className="font-mono font-bold text-[#2c7e6d]">
                        Skor terbaik: {quiz.bestScore.toFixed(0)}%
                      </span>
                    ) : (
                      <span>Belum dikerjakan</span>
                    )}
                  </div>
                  <Link
                    href={`/quizzes/${quiz.id}`}
                    className="vl-button vl-button-primary vl-full"
                  >
                    {quiz.bestScore !== null
                      ? "Kerjakan Ulang Kuis"
                      : "Mulai Kuis"}
                    <i className="vl-icon vl-icon-arrow-right"></i>
                  </Link>
                </div>
              </article>
            );
          })
        )}
      </div>
    </div>
  );
}
