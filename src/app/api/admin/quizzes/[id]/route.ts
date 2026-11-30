import { NextResponse } from "next/server";
import { parseJsonBody, parsePositiveInt, requireAdmin } from "@/lib/api-helpers";
import { prisma } from "@/lib/prisma";
import { quizSchema } from "@/lib/validators/admin";

interface RouteContext {
  params: Promise<{ id: string }>;
}

export async function GET(_request: Request, context: RouteContext) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const { id } = await context.params;
  const quizId = parsePositiveInt(id);
  if (!quizId) {
    return NextResponse.json({ error: "Invalid quiz ID." }, { status: 400 });
  }

  const quiz = await prisma.quiz.findUnique({
    where: { id: quizId },
    include: {
      laboratory: { select: { id: true, name: true, slug: true } },
      questions: { orderBy: { id: "asc" } },
    },
  });
  if (!quiz) {
    return NextResponse.json({ error: "Quiz not found." }, { status: 404 });
  }

  return NextResponse.json({ quiz });
}

export async function PATCH(request: Request, context: RouteContext) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const { id } = await context.params;
  const quizId = parsePositiveInt(id);
  if (!quizId) {
    return NextResponse.json({ error: "Invalid quiz ID." }, { status: 400 });
  }

  const body = await parseJsonBody(request, quizSchema.partial());
  if (body.error) {
    return body.error;
  }

  const existing = await prisma.quiz.findUnique({ where: { id: quizId } });
  if (!existing) {
    return NextResponse.json({ error: "Quiz not found." }, { status: 404 });
  }

  const quiz = await prisma.quiz.update({
    where: { id: quizId },
    data: body.data,
  });

  return NextResponse.json({ quiz });
}

export async function DELETE(_request: Request, context: RouteContext) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const { id } = await context.params;
  const quizId = parsePositiveInt(id);
  if (!quizId) {
    return NextResponse.json({ error: "Invalid quiz ID." }, { status: 400 });
  }

  const existing = await prisma.quiz.findUnique({ where: { id: quizId } });
  if (!existing) {
    return NextResponse.json({ error: "Quiz not found." }, { status: 404 });
  }

  await prisma.quiz.delete({ where: { id: quizId } });
  return NextResponse.json({ deleted: true });
}
