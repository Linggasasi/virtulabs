import NextAuth from "next-auth";
import { NextResponse } from "next/server";
import { authConfig } from "@/auth.config";

const { auth } = NextAuth(authConfig);

export default auth((req) => {
  const { pathname } = req.nextUrl;
  const session = req.auth;
  const isAuthenticated = Boolean(session?.user);
  const role = session?.user?.role;

  // Redirect authenticated users away from guest-only auth pages
  if ((pathname === "/login" || pathname === "/register") && isAuthenticated) {
    const target = role === "admin" ? "/admin/dashboard" : "/student/dashboard";
    return NextResponse.redirect(new URL(target, req.url));
  }

  // /dashboard automatic role-based redirect
  if (pathname === "/dashboard" || pathname.startsWith("/dashboard/")) {
    if (!isAuthenticated) {
      return NextResponse.redirect(new URL("/login", req.url));
    }
    const target = role === "admin" ? "/admin/dashboard" : "/student/dashboard";
    return NextResponse.redirect(new URL(target, req.url));
  }

  // Protect /admin/* pages
  if (pathname === "/admin" || pathname.startsWith("/admin/")) {
    if (!isAuthenticated) {
      return NextResponse.redirect(new URL("/login", req.url));
    }
    if (role !== "admin") {
      return NextResponse.redirect(new URL("/student/dashboard", req.url));
    }
  }

  // Protect /student/* pages
  if (pathname === "/student" || pathname.startsWith("/student/")) {
    if (!isAuthenticated) {
      return NextResponse.redirect(new URL("/login", req.url));
    }
    if (role !== "student") {
      return NextResponse.redirect(new URL("/admin/dashboard", req.url));
    }
  }

  // Protect /api/admin/* endpoints
  if (pathname.startsWith("/api/admin/")) {
    if (!isAuthenticated) {
      return NextResponse.json({ error: "Unauthenticated." }, { status: 401 });
    }
    if (role !== "admin") {
      return NextResponse.json(
        { error: "Forbidden. Admin access required." },
        { status: 403 },
      );
    }
  }

  return NextResponse.next();
});

export const config = {
  matcher: [
    "/dashboard/:path*",
    "/admin/:path*",
    "/student/:path*",
    "/api/admin/:path*",
    "/login",
    "/register",
  ],
};
