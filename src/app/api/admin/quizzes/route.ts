import { NextResponse } from "next/server";
import { parseJsonBody, requireAdmin } from "@/lib/api-helpers";
import { prisma } from "@/lib/prisma";
import { quizSchema } from "@/lib/validators/admin";

export async function GET() {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const quizzes = await prisma.quiz.findMany({
    orderBy: [{ laboratoryId: "asc" }, { id: "asc" }],
    include: {
      laboratory: { select: { id: true, name: true, slug: true } },
      _count: { select: { questions: true, results: true } },
    },
  });

  return NextResponse.json({ quizzes });
}

export async function POST(request: Request) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const body = await parseJsonBody(request, quizSchema);
  if (body.error) {
    return body.error;
  }

  const lab = await prisma.laboratory.findUnique({
    where: { id: body.data.laboratoryId },
  });
  if (!lab) {
    return NextResponse.json({ error: "Laboratory not found." }, { status: 404 });
  }

  const quiz = await prisma.quiz.create({
    data: {
      laboratoryId: body.data.laboratoryId,
      title: body.data.title,
      description: body.data.description ?? null,
    },
  });

  return NextResponse.json({ quiz }, { status: 201 });
}
