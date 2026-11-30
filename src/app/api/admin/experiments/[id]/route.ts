import { NextResponse } from "next/server";
import { parseJsonBody, parsePositiveInt, requireAdmin } from "@/lib/api-helpers";
import { prisma } from "@/lib/prisma";
import { experimentSchema } from "@/lib/validators/admin";

interface RouteContext {
  params: Promise<{ id: string }>;
}

export async function GET(_request: Request, context: RouteContext) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const { id } = await context.params;
  const experimentId = parsePositiveInt(id);
  if (!experimentId) {
    return NextResponse.json({ error: "Invalid experiment ID." }, { status: 400 });
  }

  const experiment = await prisma.experiment.findUnique({
    where: { id: experimentId },
    include: {
      laboratory: { select: { id: true, name: true, slug: true } },
      material: { select: { id: true, title: true } },
    },
  });
  if (!experiment) {
    return NextResponse.json({ error: "Experiment not found." }, { status: 404 });
  }

  return NextResponse.json({ experiment });
}

export async function PATCH(request: Request, context: RouteContext) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const { id } = await context.params;
  const experimentId = parsePositiveInt(id);
  if (!experimentId) {
    return NextResponse.json({ error: "Invalid experiment ID." }, { status: 400 });
  }

  const body = await parseJsonBody(request, experimentSchema.partial());
  if (body.error) {
    return body.error;
  }

  const existing = await prisma.experiment.findUnique({
    where: { id: experimentId },
  });
  if (!existing) {
    return NextResponse.json({ error: "Experiment not found." }, { status: 404 });
  }

  const experiment = await prisma.experiment.update({
    where: { id: experimentId },
    data: body.data,
  });

  return NextResponse.json({ experiment });
}

export async function DELETE(_request: Request, context: RouteContext) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const { id } = await context.params;
  const experimentId = parsePositiveInt(id);
  if (!experimentId) {
    return NextResponse.json({ error: "Invalid experiment ID." }, { status: 400 });
  }

  const existing = await prisma.experiment.findUnique({
    where: { id: experimentId },
  });
  if (!existing) {
    return NextResponse.json({ error: "Experiment not found." }, { status: 404 });
  }

  await prisma.experiment.delete({ where: { id: experimentId } });
  return NextResponse.json({ deleted: true });
}
