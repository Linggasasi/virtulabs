import bcrypt from "bcryptjs";
import { NextResponse } from "next/server";
import { parseJsonBody } from "@/lib/api-helpers";
import { prisma } from "@/lib/prisma";
import { registerSchema } from "@/lib/validators/auth";

export async function POST(request: Request) {
  const body = await parseJsonBody(request, registerSchema);
  if (body.error) {
    return body.error;
  }

  const email = body.data.email.toLowerCase();
  const existing = await prisma.user.findUnique({ where: { email } });
  if (existing) {
    return NextResponse.json(
      {
        error: "Validation failed.",
        errors: { email: ["Email sudah terdaftar."] },
      },
      { status: 422 },
    );
  }

  const hashedPassword = await bcrypt.hash(body.data.password, 10);
  const user = await prisma.user.create({
    data: {
      name: body.data.name,
      email,
      password: hashedPassword,
      role: "student",
    },
    select: {
      id: true,
      name: true,
      email: true,
      role: true,
      createdAt: true,
    },
  });

  return NextResponse.json({ user }, { status: 201 });
}
