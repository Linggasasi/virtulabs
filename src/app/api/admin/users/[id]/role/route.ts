import { NextResponse } from "next/server";
import { parseJsonBody, parsePositiveInt, requireAdmin } from "@/lib/api-helpers";
import { prisma } from "@/lib/prisma";
import { updateUserRoleSchema } from "@/lib/validators/admin";

interface RouteContext {
  params: Promise<{ id: string }>;
}

export async function PATCH(request: Request, context: RouteContext) {
  const guard = await requireAdmin();
  if (guard.error) {
    return guard.error;
  }

  const { id } = await context.params;
  const targetUserId = parsePositiveInt(id);
  if (!targetUserId) {
    return NextResponse.json({ error: "Invalid user ID." }, { status: 400 });
  }

  if (targetUserId === guard.user.id) {
    return NextResponse.json(
      { error: "Cannot change your own role." },
      { status: 422 },
    );
  }

  const body = await parseJsonBody(request, updateUserRoleSchema);
  if (body.error) {
    return body.error;
  }

  const existing = await prisma.user.findUnique({ where: { id: targetUserId } });
  if (!existing) {
    return NextResponse.json({ error: "User not found." }, { status: 404 });
  }

  const user = await prisma.user.update({
    where: { id: targetUserId },
    data: { role: body.data.role },
    select: {
      id: true,
      name: true,
      email: true,
      role: true,
      updatedAt: true,
    },
  });

  return NextResponse.json({ user });
}
