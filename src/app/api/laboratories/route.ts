import { NextResponse } from "next/server";
import { prisma } from "@/lib/prisma";

export async function GET() {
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
