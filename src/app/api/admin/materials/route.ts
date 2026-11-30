import { NextResponse } from "next/server";
import { parseJsonBody, requireAdmin } from "@/lib/api-helpers";
import { prisma } from "@/lib/prisma";
import { materialSchema } from "@/lib/validators/admin";

export async function GET() {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const materials = await prisma.material.findMany({
    orderBy: [{ laboratoryId: "asc" }, { id: "asc" }],
    include: {
      laboratory: { select: { id: true, name: true, slug: true } },
    },
  });

  return NextResponse.json({ materials });
}

export async function POST(request: Request) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const body = await parseJsonBody(request, materialSchema);
  if (body.error) {
    return body.error;
  }

  const lab = await prisma.laboratory.findUnique({
    where: { id: body.data.laboratoryId },
  });
  if (!lab) {
    return NextResponse.json(
      { error: "Laboratory not found." },
      { status: 404 },
    );
  }

  const material = await prisma.material.create({
    data: {
      laboratoryId: body.data.laboratoryId,
      title: body.data.title,
      description: body.data.description ?? null,
      content: body.data.content,
      image: body.data.image ?? null,
    },
  });

  return NextResponse.json({ material }, { status: 201 });
}
