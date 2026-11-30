import { NextResponse } from "next/server";
import { parseJsonBody, parsePositiveInt, requireAuth } from "@/lib/api-helpers";
import { prisma } from "@/lib/prisma";
import { experimentResultSchema } from "@/lib/validators/student";

interface RouteContext {
  params: Promise<{ id: string }>;
}

export async function POST(request: Request, context: RouteContext) {
  const guard = await requireAuth();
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
  });
  if (!experiment) {
    return NextResponse.json({ error: "Experiment not found." }, { status: 404 });
  }

  const body = await parseJsonBody(request, experimentResultSchema);
  if (body.error) {
    return body.error;
  }

  const existing = await prisma.experimentResult.findFirst({
    where: { userId: guard.user.id, experimentId },
  });

  const completedAt =
    body.data.status === "completed" ? new Date() : null;

  const result = existing
    ? await prisma.experimentResult.update({
        where: { id: existing.id },
        data: {
          observation: body.data.observation ?? null,
          conclusion: body.data.conclusion ?? null,
          score: body.data.score ?? existing.score,
          status: body.data.status,
          completedAt,
        },
      })
    : await prisma.experimentResult.create({
        data: {
          userId: guard.user.id,
          experimentId,
          observation: body.data.observation ?? null,
          conclusion: body.data.conclusion ?? null,
          score: body.data.score ?? null,
          status: body.data.status,
          completedAt,
        },
      });

  return NextResponse.json({ result }, { status: existing ? 200 : 201 });
}
