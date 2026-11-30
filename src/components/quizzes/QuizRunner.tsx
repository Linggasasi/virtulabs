"use client";

import Link from "next/link";
import { useState, type FormEvent } from "react";

interface QuizQuestionItem {
  id: number;
  question: string;
  optionA: string;
  optionB: string;
  optionC: string;
  optionD: string;
}

interface QuizResultBreakdown {
  questionId: number;
  submitted: string | null;
  correctAnswer: string;
  isCorrect: boolean;
}

interface QuizSubmissionResponse {
  score: number;
  correctCount: number;
  totalQuestions: number;
  saved: boolean;
  breakdown: QuizResultBreakdown[];
}

interface QuizRunnerProps {
  quizId: number;
  questions: QuizQuestionItem[];
}

export function QuizRunner({ quizId, questions }: QuizRunnerProps) {
  const [answers, setAnswers] = useState<
    Record<string, "a" | "b" | "c" | "d">
  >({});
  const [submitting, setSubmitting] = useState(false);
  const [result, setResult] = useState<QuizSubmissionResponse | null>(null);
  const [error, setError] = useState<string | null>(null);

  async function handleSubmit(e: FormEvent) {
    e.preventDefault();
    if (Object.keys(answers).length < questions.length) {
      setError(
        "Pastikan semua pertanyaan sudah dipilih jawabannya sebelum mengirim kuis.",
      );
      return;
    }

    setSubmitting(true);
    setError(null);

    try {
      const response = await fetch(`/api/quizzes/${quizId}/submit`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ answers }),
      });
      const payload = await response.json();
      if (!response.ok) {
        setError(payload.error || "Gagal mengirim jawaban kuis.");
      } else {
        setResult(payload);
      }
    } catch {
      setError("Terjadi kesalahan jaringan saat mengirim jawaban.");
    } finally {
      setSubmitting(false);
    }
  }

  function handleRetry() {
    setAnswers({});
    setResult(null);
    setError(null);
  }

  return (
    <div className="space-y-6">
      {result && (
        <section
          className="vl-glass border-2 border-[#7cc6ae] p-6 sm:p-8"
          role="status"
        >
          <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <div className="vl-eyebrow">
                <span className="vl-eyebrow-line"></span> HASIL EVALUASI
              </div>
              <h2 className="mt-2 font-['Newsreader'] text-2xl font-semibold text-[#132a2e]">
                Skor Anda:{" "}
                <span className="font-mono text-[#2c7e6d]">
                  {result.score.toFixed(0)} / 100
                </span>
              </h2>
              <p className="mt-1 text-xs text-[#5a7475]">
                Menjawab benar <strong>{result.correctCount}</strong> dari{" "}
                <strong>{result.totalQuestions}</strong> soal.{" "}
                {result.saved
                  ? "Skor telah disimpan ke riwayat evaluasi akun Anda."
                  : "Masuk ke akun siswa jika ingin menyimpan riwayat skor ke dashboard."}
              </p>
            </div>
            <div className="flex flex-wrap gap-2.5">
              <button
                type="button"
                onClick={handleRetry}
                className="vl-button vl-button-outline"
              >
                Ulangi Kuis
              </button>
              <Link href="/virtulab" className="vl-button vl-button-primary">
                Lanjut ke Lab 3D
              </Link>
            </div>
          </div>
        </section>
      )}

      {error && (
        <div
          className="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-xs font-semibold text-rose-800"
          role="alert"
        >
          {error}
        </div>
      )}

      <form onSubmit={handleSubmit} className="space-y-5">
        {questions.map((question, index) => {
          const detail = result?.breakdown.find(
            (b) => b.questionId === question.id,
          );
          const options = [
            { key: "a" as const, label: question.optionA },
            { key: "b" as const, label: question.optionB },
            { key: "c" as const, label: question.optionC },
            { key: "d" as const, label: question.optionD },
          ];

          return (
            <article key={question.id} className="vl-glass p-6">
              <div className="flex items-start justify-between gap-3">
                <p className="font-mono text-xs font-bold text-[#2c7e6d]">
                  SOAL {String(index + 1).padStart(2, "0")}
                </p>
                {detail && (
                  <span
                    className={`rounded-full px-2.5 py-0.5 text-[10px] font-extrabold ${
                      detail.isCorrect
                        ? "bg-emerald-100 text-emerald-800"
                        : "bg-rose-100 text-rose-800"
                    }`}
                  >
                    {detail.isCorrect ? "Benar" : "Kurang tepat"}
                  </span>
                )}
              </div>

              <h3 className="mt-2 text-sm font-bold leading-relaxed text-[#132a2e]">
                {question.question}
              </h3>

              <div className="mt-4 grid gap-2.5">
                {options.map((opt) => {
                  const isChosen = detail
                    ? detail.submitted === opt.key
                    : answers[String(question.id)] === opt.key;
                  const isExpected =
                    detail && detail.correctAnswer.toLowerCase() === opt.key;

                  let stateClass =
                    "border-white/90 bg-white/65 hover:bg-white/90";
                  if (detail) {
                    if (isExpected) {
                      stateClass =
                        "border-emerald-400 bg-emerald-50/90 text-emerald-950";
                    } else if (isChosen && !detail.isCorrect) {
                      stateClass =
                        "border-rose-300 bg-rose-50/90 text-rose-900";
                    }
                  }

                  return (
                    <label
                      key={opt.key}
                      className={`flex cursor-pointer items-center gap-3 rounded-xl border px-4 py-3 text-xs transition ${stateClass}`}
                    >
                      <input
                        type="radio"
                        name={`answers[${question.id}]`}
                        value={opt.key}
                        checked={isChosen}
                        disabled={Boolean(result)}
                        onChange={() =>
                          setAnswers((prev) => ({
                            ...prev,
                            [String(question.id)]: opt.key,
                          }))
                        }
                        required
                        className="size-4 accent-[#2c7e6d]"
                      />
                      <span className="font-mono text-[11px] font-bold uppercase text-[#5a7475]">
                        {opt.key}.
                      </span>
                      <span className="flex-1 font-medium text-[#132a2e]">
                        {opt.label}
                      </span>
                    </label>
                  );
                })}
              </div>
            </article>
          );
        })}

        {!result && questions.length > 0 && (
          <div className="flex items-center justify-end gap-3 pt-2">
            <button
              type="submit"
              disabled={submitting}
              className="vl-button vl-button-primary !px-6 !py-3.5 !text-sm disabled:opacity-60"
            >
              {submitting ? "Menilai..." : "Kirim Jawaban & Lihat Skor"}
              <i className="vl-icon vl-icon-arrow-right"></i>
            </button>
          </div>
        )}
      </form>
    </div>
  );
}
