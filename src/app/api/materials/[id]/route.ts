import { NextResponse } from "next/server";
import { parsePositiveInt } from "@/lib/api-helpers";
import { prisma } from "@/lib/prisma";

interface RouteContext {
  params: Promise<{ id: string }>;
}

export async function GET(_request: Request, context: RouteContext) {
  const { id } = await context.params;
  const materialId = parsePositiveInt(id);
  if (!materialId) {
    return NextResponse.json({ error: "Invalid material ID." }, { status: 400 });
  }

  const material = await prisma.material.findUnique({
    where: { id: materialId },
    include: {
      laboratory: { select: { id: true, name: true, slug: true } },
      experiments: {
        orderBy: { id: "asc" },
        select: {
          id: true,
          title: true,
          description: true,
          simulationType: true,
        },
      },
    },
  });

  if (!material) {
    return NextResponse.json({ error: "Material not found." }, { status: 404 });
  }

  return NextResponse.json({ material });
}
