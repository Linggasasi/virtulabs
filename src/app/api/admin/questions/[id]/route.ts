import { NextResponse } from "next/server";
import { parseJsonBody, parsePositiveInt, requireAdmin } from "@/lib/api-helpers";
import { prisma } from "@/lib/prisma";
import { updateQuestionSchema } from "@/lib/validators/admin";

interface RouteContext {
  params: Promise<{ id: string }>;
}

export async function PATCH(request: Request, context: RouteContext) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const { id } = await context.params;
  const questionId = parsePositiveInt(id);
  if (!questionId) {
    return NextResponse.json({ error: "Invalid question ID." }, { status: 400 });
  }

  const body = await parseJsonBody(request, updateQuestionSchema.partial());
  if (body.error) {
    return body.error;
  }

  const existing = await prisma.question.findUnique({
    where: { id: questionId },
  });
  if (!existing) {
    return NextResponse.json({ error: "Question not found." }, { status: 404 });
  }

  const question = await prisma.question.update({
    where: { id: questionId },
    data: body.data,
  });

  return NextResponse.json({ question });
}

export async function DELETE(_request: Request, context: RouteContext) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const { id } = await context.params;
  const questionId = parsePositiveInt(id);
  if (!questionId) {
    return NextResponse.json({ error: "Invalid question ID." }, { status: 400 });
  }

  const existing = await prisma.question.findUnique({
    where: { id: questionId },
  });
  if (!existing) {
    return NextResponse.json({ error: "Question not found." }, { status: 404 });
  }

  await prisma.question.delete({ where: { id: questionId } });
  return NextResponse.json({ deleted: true });
}
