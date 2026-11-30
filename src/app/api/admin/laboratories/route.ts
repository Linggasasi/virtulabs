import { NextResponse } from "next/server";
import { parseJsonBody, requireAdmin } from "@/lib/api-helpers";
import { prisma } from "@/lib/prisma";
import { laboratorySchema } from "@/lib/validators/admin";

export async function GET() {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const laboratories = await prisma.laboratory.findMany({
    orderBy: { id: "asc" },
    include: {
      _count: {
        select: { materials: true, experiments: true, quizzes: true },
      },
    },
  });

  return NextResponse.json({ laboratories });
}

export async function POST(request: Request) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const body = await parseJsonBody(request, laboratorySchema);
  if (body.error) {
    return body.error;
  }

  const existing = await prisma.laboratory.findUnique({
    where: { slug: body.data.slug },
  });
  if (existing) {
    return NextResponse.json(
      {
        error: "Validation failed.",
        errors: { slug: ["Slug laboratorium sudah digunakan."] },
      },
      { status: 422 },
    );
  }

  const laboratory = await prisma.laboratory.create({
    data: {
      name: body.data.name,
      slug: body.data.slug,
      description: body.data.description ?? null,
      image: body.data.image ?? null,
    },
  });

  return NextResponse.json({ laboratory }, { status: 201 });
}
