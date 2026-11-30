import { NextResponse } from "next/server";
import { parseJsonBody, parsePositiveInt, requireAdmin } from "@/lib/api-helpers";
import { prisma } from "@/lib/prisma";
import { questionSchema } from "@/lib/validators/admin";

export async function GET(request: Request) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const { searchParams } = new URL(request.url);
  const quizIdParam = searchParams.get("quizId");
  const quizId = quizIdParam ? parsePositiveInt(quizIdParam) : undefined;

  const questions = await prisma.question.findMany({
    where: quizId ? { quizId } : undefined,
    orderBy: [{ quizId: "asc" }, { id: "asc" }],
  });

  return NextResponse.json({ questions });
}

export async function POST(request: Request) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const body = await parseJsonBody(request, questionSchema);
  if (body.error) {
    return body.error;
  }

  const quiz = await prisma.quiz.findUnique({
    where: { id: body.data.quizId },
  });
  if (!quiz) {
    return NextResponse.json({ error: "Quiz not found." }, { status: 404 });
  }

  const question = await prisma.question.create({
    data: body.data,
  });

  return NextResponse.json({ question }, { status: 201 });
}
