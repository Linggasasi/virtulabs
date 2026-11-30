import { NextResponse } from "next/server";
import { parseJsonBody, parsePositiveInt, requireAdmin } from "@/lib/api-helpers";
import { prisma } from "@/lib/prisma";
import { laboratorySchema } from "@/lib/validators/admin";

interface RouteContext {
  params: Promise<{ id: string }>;
}

export async function GET(_request: Request, context: RouteContext) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const { id } = await context.params;
  const labId = parsePositiveInt(id);
  if (!labId) {
    return NextResponse.json({ error: "Invalid laboratory ID." }, { status: 400 });
  }

  const laboratory = await prisma.laboratory.findUnique({
    where: { id: labId },
  });
  if (!laboratory) {
    return NextResponse.json({ error: "Laboratory not found." }, { status: 404 });
  }

  return NextResponse.json({ laboratory });
}

export async function PATCH(request: Request, context: RouteContext) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const { id } = await context.params;
  const labId = parsePositiveInt(id);
  if (!labId) {
    return NextResponse.json({ error: "Invalid laboratory ID." }, { status: 400 });
  }

  const body = await parseJsonBody(request, laboratorySchema.partial());
  if (body.error) {
    return body.error;
  }

  const existing = await prisma.laboratory.findUnique({ where: { id: labId } });
  if (!existing) {
    return NextResponse.json({ error: "Laboratory not found." }, { status: 404 });
  }

  if (body.data.slug && body.data.slug !== existing.slug) {
    const slugTaken = await prisma.laboratory.findUnique({
      where: { slug: body.data.slug },
    });
    if (slugTaken) {
      return NextResponse.json(
        {
          error: "Validation failed.",
          errors: { slug: ["Slug laboratorium sudah digunakan."] },
        },
        { status: 422 },
      );
    }
  }

  const laboratory = await prisma.laboratory.update({
    where: { id: labId },
    data: body.data,
  });

  return NextResponse.json({ laboratory });
}

export async function DELETE(_request: Request, context: RouteContext) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const { id } = await context.params;
  const labId = parsePositiveInt(id);
  if (!labId) {
    return NextResponse.json({ error: "Invalid laboratory ID." }, { status: 400 });
  }

  const existing = await prisma.laboratory.findUnique({ where: { id: labId } });
  if (!existing) {
    return NextResponse.json({ error: "Laboratory not found." }, { status: 404 });
  }

  await prisma.laboratory.delete({ where: { id: labId } });
  return NextResponse.json({ deleted: true });
}
