import { NextResponse } from "next/server";
import type { z } from "zod";
import { auth } from "@/auth";
import type { AppUserRole } from "@/types/next-auth";

export interface AuthenticatedUser {
  id: number;
  role: AppUserRole;
  name?: string | null;
  email?: string | null;
}

export async function requireAuth(): Promise<
  { user: AuthenticatedUser; error?: never } | { user?: never; error: NextResponse }
> {
  const session = await auth();
  if (!session?.user?.id) {
    return {
      error: NextResponse.json({ error: "Unauthenticated." }, { status: 401 }),
    };
  }

  const userId = Number(session.user.id);
  if (!Number.isInteger(userId) || userId <= 0) {
    return {
      error: NextResponse.json({ error: "Invalid user session." }, { status: 401 }),
    };
  }

  return {
    user: {
      id: userId,
      role: session.user.role,
      name: session.user.name,
      email: session.user.email,
    },
  };
}

export async function requireAdmin(): Promise<
  { user: AuthenticatedUser; error?: never } | { user?: never; error: NextResponse }
> {
  const result = await requireAuth();
  if (result.error) {
    return result;
  }

  if (result.user.role !== "admin") {
    return {
      error: NextResponse.json(
        { error: "Forbidden. Admin access required." },
        { status: 403 },
      ),
    };
  }

  return result;
}

export async function parseJsonBody<T>(
  request: Request,
  schema: z.ZodType<T>,
): Promise<{ data: T; error?: never } | { data?: never; error: NextResponse }> {
  let rawBody: unknown;
  try {
    rawBody = await request.json();
  } catch {
    return {
      error: NextResponse.json(
        { error: "Invalid JSON request body." },
        { status: 400 },
      ),
    };
  }

  const parsed = schema.safeParse(rawBody);
  if (!parsed.success) {
    return {
      error: NextResponse.json(
        {
          error: "Validation failed.",
          errors: parsed.error.flatten().fieldErrors,
        },
        { status: 422 },
      ),
    };
  }

  return { data: parsed.data };
}

export function parsePositiveInt(value: string): number | null {
  const num = Number(value);
  if (!Number.isInteger(num) || num <= 0) {
    return null;
  }
  return num;
}
