import { NextResponse } from "next/server";
import { parseJsonBody, parsePositiveInt, requireAdmin } from "@/lib/api-helpers";
import { prisma } from "@/lib/prisma";
import { materialSchema } from "@/lib/validators/admin";

interface RouteContext {
  params: Promise<{ id: string }>;
}

export async function GET(_request: Request, context: RouteContext) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const { id } = await context.params;
  const materialId = parsePositiveInt(id);
  if (!materialId) {
    return NextResponse.json({ error: "Invalid material ID." }, { status: 400 });
  }

  const material = await prisma.material.findUnique({
    where: { id: materialId },
    include: { laboratory: { select: { id: true, name: true, slug: true } } },
  });
  if (!material) {
    return NextResponse.json({ error: "Material not found." }, { status: 404 });
  }

  return NextResponse.json({ material });
}

export async function PATCH(request: Request, context: RouteContext) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const { id } = await context.params;
  const materialId = parsePositiveInt(id);
  if (!materialId) {
    return NextResponse.json({ error: "Invalid material ID." }, { status: 400 });
  }

  const body = await parseJsonBody(request, materialSchema.partial());
  if (body.error) {
    return body.error;
  }

  const existing = await prisma.material.findUnique({ where: { id: materialId } });
  if (!existing) {
    return NextResponse.json({ error: "Material not found." }, { status: 404 });
  }

  const material = await prisma.material.update({
    where: { id: materialId },
    data: body.data,
  });

  return NextResponse.json({ material });
}

export async function DELETE(_request: Request, context: RouteContext) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const { id } = await context.params;
  const materialId = parsePositiveInt(id);
  if (!materialId) {
    return NextResponse.json({ error: "Invalid material ID." }, { status: 400 });
  }

  const existing = await prisma.material.findUnique({ where: { id: materialId } });
  if (!existing) {
    return NextResponse.json({ error: "Material not found." }, { status: 404 });
  }

  await prisma.material.delete({ where: { id: materialId } });
  return NextResponse.json({ deleted: true });
}
