import { NextResponse } from "next/server";
import { parseJsonBody, requireAdmin } from "@/lib/api-helpers";
import { prisma } from "@/lib/prisma";
import { experimentSchema } from "@/lib/validators/admin";

export async function GET() {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const experiments = await prisma.experiment.findMany({
    orderBy: [{ laboratoryId: "asc" }, { id: "asc" }],
    include: {
      laboratory: { select: { id: true, name: true, slug: true } },
      material: { select: { id: true, title: true } },
    },
  });

  return NextResponse.json({ experiments });
}

export async function POST(request: Request) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const body = await parseJsonBody(request, experimentSchema);
  if (body.error) {
    return body.error;
  }

  const lab = await prisma.laboratory.findUnique({
    where: { id: body.data.laboratoryId },
  });
  if (!lab) {
    return NextResponse.json({ error: "Laboratory not found." }, { status: 404 });
  }

  const experiment = await prisma.experiment.create({
    data: {
      laboratoryId: body.data.laboratoryId,
      materialId: body.data.materialId ?? null,
      title: body.data.title,
      description: body.data.description ?? null,
      objectives: body.data.objectives ?? null,
      instructions: body.data.instructions ?? null,
      simulationType: body.data.simulationType ?? null,
    },
  });

  return NextResponse.json({ experiment }, { status: 201 });
}
