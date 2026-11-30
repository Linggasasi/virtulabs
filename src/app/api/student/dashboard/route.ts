import { NextResponse } from "next/server";
import { requireAuth } from "@/lib/api-helpers";
import { prisma } from "@/lib/prisma";

export async function GET() {
  const guard = await requireAuth();
  if (guard.error) {
    return guard.error;
  }

  const [laboratories, experimentResults, quizResults] = await Promise.all([
    prisma.laboratory.findMany({
      orderBy: { id: "asc" },
      include: {
        _count: {
          select: { materials: true, experiments: true, quizzes: true },
        },
      },
    }),
    prisma.experimentResult.findMany({
      where: { userId: guard.user.id },
      orderBy: { updatedAt: "desc" },
      take: 10,
      include: {
        experiment: {
          select: {
            id: true,
            title: true,
            simulationType: true,
            laboratory: { select: { name: true, slug: true } },
          },
        },
      },
    }),
    prisma.quizResult.findMany({
      where: { userId: guard.user.id },
      orderBy: { createdAt: "desc" },
      take: 10,
      include: {
        quiz: {
          select: {
            id: true,
            title: true,
            laboratory: { select: { name: true, slug: true } },
          },
        },
      },
    }),
  ]);

  return NextResponse.json({
    laboratories,
    experimentResults,
    quizResults,
  });
}
