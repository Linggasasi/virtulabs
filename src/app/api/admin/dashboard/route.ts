import { NextResponse } from "next/server";
import { requireAdmin } from "@/lib/api-helpers";
import { prisma } from "@/lib/prisma";

export async function GET() {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const [
    usersCount,
    studentsCount,
    laboratoriesCount,
    materialsCount,
    experimentsCount,
    quizzesCount,
    experimentResultsCount,
    quizResultsCount,
  ] = await Promise.all([
    prisma.user.count(),
    prisma.user.count({ where: { role: "student" } }),
    prisma.laboratory.count(),
    prisma.material.count(),
    prisma.experiment.count(),
    prisma.quiz.count(),
    prisma.experimentResult.count(),
    prisma.quizResult.count(),
  ]);

  return NextResponse.json({
    stats: {
      usersCount,
      studentsCount,
      laboratoriesCount,
      materialsCount,
      experimentsCount,
      quizzesCount,
      experimentResultsCount,
      quizResultsCount,
    },
  });
}
