import { NextResponse } from "next/server";
import { auth } from "@/auth";
import { parsePositiveInt } from "@/lib/api-helpers";
import { prisma } from "@/lib/prisma";

interface RouteContext {
  params: Promise<{ id: string }>;
}

export async function GET(_request: Request, context: RouteContext) {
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

  const session = await auth();
  let userResult = null;
  if (session?.user?.id) {
    const userId = Number(session.user.id);
    if (Number.isInteger(userId) && userId > 0) {
      userResult = await prisma.experimentResult.findFirst({
        where: { userId, experimentId },
        orderBy: { updatedAt: "desc" },
      });
    }
  }

  return NextResponse.json({ experiment, userResult });
}
