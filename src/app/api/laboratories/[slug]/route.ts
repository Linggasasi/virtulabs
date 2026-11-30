import { NextResponse } from "next/server";
import { prisma } from "@/lib/prisma";

interface RouteContext {
  params: Promise<{ slug: string }>;
}

export async function GET(_request: Request, context: RouteContext) {
  const { slug } = await context.params;

  const laboratory = await prisma.laboratory.findUnique({
    where: { slug },
    include: {
      materials: {
        orderBy: { id: "asc" },
        select: { id: true, title: true, description: true, image: true },
      },
      experiments: {
        orderBy: { id: "asc" },
        select: {
          id: true,
          materialId: true,
          title: true,
          description: true,
          simulationType: true,
        },
      },
      quizzes: {
        orderBy: { id: "asc" },
        include: {
          _count: { select: { questions: true } },
        },
      },
    },
  });

  if (!laboratory) {
    return NextResponse.json({ error: "Laboratory not found." }, { status: 404 });
  }

  return NextResponse.json({ laboratory });
}
