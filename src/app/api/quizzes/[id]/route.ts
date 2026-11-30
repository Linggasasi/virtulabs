import { NextResponse } from "next/server";
import { parsePositiveInt } from "@/lib/api-helpers";
import { prisma } from "@/lib/prisma";

interface RouteContext {
  params: Promise<{ id: string }>;
}

export async function GET(_request: Request, context: RouteContext) {
  const { id } = await context.params;
  const quizId = parsePositiveInt(id);
  if (!quizId) {
    return NextResponse.json({ error: "Invalid quiz ID." }, { status: 400 });
  }

  const quiz = await prisma.quiz.findUnique({
    where: { id: quizId },
    include: {
      laboratory: { select: { id: true, name: true, slug: true } },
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
  });

  if (!quiz) {
    return NextResponse.json({ error: "Quiz not found." }, { status: 404 });
  }

  return NextResponse.json({ quiz });
}
