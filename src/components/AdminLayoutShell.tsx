"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import type { ReactNode } from "react";
import { AppShell } from "./AppShell";

interface AdminLayoutShellProps {
  title: string;
  children: ReactNode;
}

export function AdminLayoutShell({ title, children }: AdminLayoutShellProps) {
  const pathname = usePathname();

  const links = [
    { href: "/admin/dashboard", label: "Ringkasan", match: "/admin/dashboard" },
    { href: "/admin/users", label: "Pengguna", match: "/admin/users" },
    { href: "/admin/materials", label: "Materi", match: "/admin/materials" },
    {
      href: "/admin/experiments",
      label: "Eksperimen",
      match: "/admin/experiments",
    },
    { href: "/admin/quizzes", label: "Kuis", match: "/admin/quizzes" },
  ];

  return (
    <AppShell title={title}>
      <div className="grid min-w-0 gap-6 lg:grid-cols-[15rem_minmax(0,1fr)]">
        <aside
          className="h-fit w-full min-w-0 rounded-2xl border border-slate-200 bg-white p-3 lg:sticky lg:top-24"
          aria-label="Navigasi administrator"
        >
          <div className="px-3 py-2">
            <p className="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">
              Administrator
            </p>
            <p className="mt-1 text-xs text-slate-500">Kelola ruang belajar</p>
          </div>
          <nav
            className="mt-2 flex w-full min-w-0 max-w-full gap-1 overflow-x-auto lg:flex-col"
            aria-label="Menu admin"
          >
            {links.map((item) => {
              const active = pathname === item.match || pathname.startsWith(`${item.match}/`);
              return (
                <Link
                  key={item.href}
                  href={item.href}
                  aria-current={active ? "page" : undefined}
                  className={`shrink-0 rounded-xl px-3 py-2.5 text-sm font-semibold transition ${
                    active
                      ? "bg-blue-50 text-blue-800"
                      : "text-slate-600 hover:bg-slate-50 hover:text-slate-900"
                  }`}
                >
                  {item.label}
                </Link>
              );
            })}
          </nav>
        </aside>

        <div className="min-w-0">{children}</div>
      </div>
    </AppShell>
  );
}
