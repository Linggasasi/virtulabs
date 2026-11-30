import { NextResponse } from "next/server";
import { auth } from "@/auth";
import { prisma } from "@/lib/prisma";

export async function GET() {
  const session = await auth();
  const userId = session?.user?.id ? Number(session.user.id) : null;

  const quizzes = await prisma.quiz.findMany({
    orderBy: [{ laboratoryId: "asc" }, { id: "asc" }],
    include: {
      laboratory: { select: { id: true, name: true, slug: true } },
      _count: { select: { questions: true } },
      ...(userId && Number.isInteger(userId) && userId > 0
        ? {
            results: {
              where: { userId },
              orderBy: { createdAt: "desc" },
              take: 1,
              select: { id: true, score: true, createdAt: true },
            },
          }
        : {}),
    },
  });

  return NextResponse.json({ quizzes });
}
