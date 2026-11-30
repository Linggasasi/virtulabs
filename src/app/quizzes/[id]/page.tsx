import Link from "next/link";
import { notFound } from "next/navigation";
import { AppShell } from "@/components/AppShell";
import { QuizRunner } from "@/components/quizzes/QuizRunner";
import { VlSubjectIcon } from "@/components/VlSubjectIcon";
import { prisma } from "@/lib/prisma";

interface PageProps {
  params: Promise<{ id: string }>;
}

export default async function QuizDetailPage({ params }: PageProps) {
  const { id } = await params;
  const quizId = Number(id);
  if (!Number.isInteger(quizId) || quizId <= 0) {
    notFound();
  }

  const [quiz, allLabs] = await Promise.all([
    prisma.quiz.findUnique({
      where: { id: quizId },
      include: {
        laboratory: true,
        questions: {
          orderBy: { id: "asc" },
          select: {
            id: true,
            question: true,
            optionA: true,
            optionB: true,
            optionC: true,
            optionD: true,
          },
        },
      },
    }),
    prisma.laboratory.findMany({
      orderBy: { id: "asc" },
      select: { id: true, name: true, slug: true },
    }),
  ]);

  if (!quiz) {
    notFound();
  }

  const labSlug = quiz.laboratory.slug;
  const isPreTest = quiz.title.toLowerCase().includes("pre-test");

  return (
    <AppShell
      title={quiz.title}
      activeLabSlug={labSlug}
      laboratories={allLabs}
    >
      <div className="mx-auto max-w-4xl space-y-6">
        <div>
          <Link className="vl-back-link" href="/quizzes">
            <i className="vl-icon vl-icon-arrow-left"></i> Semua kuis
          </Link>

          <div className="vl-glass p-6 sm:p-8">
            <div className="flex flex-wrap items-center gap-2.5">
              <span className="vl-subject-pill inline-flex items-center gap-1.5">
                <VlSubjectIcon subject={labSlug} className="size-3.5" />
                {quiz.laboratory.name}
              </span>
              <span
                className={`rounded-full px-3 py-1 text-[10px] font-extrabold ${
                  isPreTest
                    ? "bg-[#f7ebd6] text-[#9c7238]"
                    : "bg-[#dff2ea] text-[#1d5d50]"
                }`}
              >
                {isPreTest
                  ? "PRE-TEST · SEBELUM BELAJAR"
                  : "POST-TEST · SETELAH BELAJAR"}
              </span>
            </div>
            <h1 className="mt-3 font-['Newsreader'] text-3xl font-semibold tracking-tight text-[#132a2e]">
              {quiz.title}
            </h1>
            {quiz.description && (
              <p className="mt-2 text-sm leading-relaxed text-[#5a7475]">
                {quiz.description}
              </p>
            )}
          </div>
        </div>

        <QuizRunner quizId={quiz.id} questions={quiz.questions} />
      </div>
    </AppShell>
  );
}
