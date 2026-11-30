import { NextResponse } from "next/server";
import { auth } from "@/auth";
import { parseJsonBody, parsePositiveInt } from "@/lib/api-helpers";
import { prisma } from "@/lib/prisma";
import { quizSubmissionSchema } from "@/lib/validators/student";

interface RouteContext {
  params: Promise<{ id: string }>;
}

export async function POST(request: Request, context: RouteContext) {
  const { id } = await context.params;
  const quizId = parsePositiveInt(id);
  if (!quizId) {
    return NextResponse.json({ error: "Invalid quiz ID." }, { status: 400 });
  }

  const quiz = await prisma.quiz.findUnique({
    where: { id: quizId },
    include: {
      questions: {
        orderBy: { id: "asc" },
        select: { id: true, correctAnswer: true },
      },
    },
  });

  if (!quiz) {
    return NextResponse.json({ error: "Quiz not found." }, { status: 404 });
  }

  const body = await parseJsonBody(request, quizSubmissionSchema);
  if (body.error) {
    return body.error;
  }

  const totalQuestions = quiz.questions.length;
  let correctCount = 0;

  const breakdown = quiz.questions.map((q) => {
    const submitted = body.data.answers[String(q.id)] ?? null;
    const isCorrect =
      submitted !== null &&
      submitted.toLowerCase() === q.correctAnswer.toLowerCase();
    if (isCorrect) {
      correctCount += 1;
    }
    return {
      questionId: q.id,
      submitted,
      correctAnswer: q.correctAnswer,
      isCorrect,
    };
  });

  const score =
    totalQuestions > 0
      ? Number(((correctCount / totalQuestions) * 100).toFixed(2))
      : 0;

  const session = await auth();
  let savedResult = null;

  if (session?.user?.id) {
    const userId = Number(session.user.id);
    if (Number.isInteger(userId) && userId > 0) {
      savedResult = await prisma.quizResult.create({
        data: {
          userId,
          quizId,
          score,
        },
      });
    }
  }

  return NextResponse.json({
    score,
    correctCount,
    totalQuestions,
    saved: savedResult !== null,
    resultId: savedResult?.id ?? null,
    breakdown,
  });
}
