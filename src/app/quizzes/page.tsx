import { auth } from "@/auth";
import { AppShell } from "@/components/AppShell";
import { QuizzesIndexClient } from "@/components/quizzes/QuizzesIndexClient";
import { prisma } from "@/lib/prisma";

export default async function QuizzesIndexPage() {
  const session = await auth();
  const userId = session?.user?.id ? Number(session.user.id) : null;

  const [quizzes, allLabs, userBestScores] = await Promise.all([
    prisma.quiz.findMany({
      orderBy: [{ laboratoryId: "asc" }, { id: "asc" }],
      include: {
        laboratory: { select: { id: true, name: true, slug: true } },
        _count: { select: { questions: true } },
      },
    }),
    prisma.laboratory.findMany({
      orderBy: { id: "asc" },
      select: { id: true, name: true, slug: true },
    }),
    userId && Number.isInteger(userId) && userId > 0
      ? prisma.quizResult.groupBy({
          by: ["quizId"],
          where: { userId },
          _max: { score: true },
        })
      : Promise.resolve([]),
  ]);

  const bestMap = new Map<number, number>();
  for (const row of userBestScores) {
    if (row._max.score !== null) {
      bestMap.set(row.quizId, Number(row._max.score));
    }
  }

  const items = quizzes.map((q) => ({
    id: q.id,
    title: q.title,
    description: q.description,
    labName: q.laboratory.name,
    labSlug: q.laboratory.slug,
    questionsCount: q._count.questions,
    bestScore: bestMap.get(q.id) ?? null,
  }));

  return (
    <AppShell title="Kuis & Evaluasi" laboratories={allLabs}>
      <QuizzesIndexClient quizzes={items} />
    </AppShell>
  );
}
