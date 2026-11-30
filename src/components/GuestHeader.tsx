"use client";

import Link from "next/link";
import { useSession } from "next-auth/react";
import { useState } from "react";
import { VlLogo } from "./VlLogo";

export function GuestHeader() {
  const { data: session } = useSession();
  const [mobileOpen, setMobileOpen] = useState(false);

  const dashboardHref =
    session?.user?.role === "admin" ? "/admin/dashboard" : "/student/dashboard";

  return (
    <header className="vl-glass-header sticky top-0 z-30">
      <nav
        className="mx-auto flex h-[76px] max-w-[1360px] items-center justify-between px-5 sm:px-9"
        aria-label="Navigasi utama"
      >
        <Link
          href="/"
          className="flex items-center gap-3 text-[#132a2e]"
          aria-label="VirtuLabs, beranda"
        >
          <span className="vl-brand-mark">
            <VlLogo variant="badge" className="size-full" />
          </span>
          <span className="leading-tight">
            <span className="block font-['Newsreader'] text-xl font-semibold tracking-tight text-[#132a2e]">
              VirtuLabs
            </span>
            <span className="block text-[9px] font-bold tracking-[1.8px] text-[#5a7475]">
              INTERACTIVE SCIENCE LAB
            </span>
          </span>
        </Link>

        <div className="hidden items-center gap-2.5 md:flex">
          <span className="vl-online mr-1">
            <span></span> LAB ONLINE
          </span>
          {session?.user ? (
            <Link href={dashboardHref} className="vl-button vl-button-primary">
              Dashboard
            </Link>
          ) : (
            <>
              <Link href="/login" className="vl-button vl-button-outline">
                Masuk
              </Link>
              <Link href="/register" className="vl-button vl-button-primary">
                Mulai belajar
              </Link>
            </>
          )}
        </div>

        <button
          id="mobile-menu-button"
          type="button"
          onClick={() => setMobileOpen((prev) => !prev)}
          className="inline-flex size-10 items-center justify-center rounded-xl border border-[#e5ece9] bg-white text-[#526e68] md:hidden"
          aria-controls="mobile-menu"
          aria-expanded={mobileOpen}
          aria-label="Buka navigasi"
        >
          <i className="vl-icon vl-icon-menu"></i>
        </button>
      </nav>

      {mobileOpen && (
        <div
          id="mobile-menu"
          className="border-t border-[#e5ece9] bg-white px-5 py-4 md:hidden"
        >
          <div className="mx-auto flex max-w-[1360px] flex-col gap-1">
            <Link
              href="/#laboratorium"
              onClick={() => setMobileOpen(false)}
              className="rounded-xl px-3 py-2.5 text-sm font-semibold text-[#294a50] hover:bg-[#f4f7f5]"
            >
              Laboratorium
            </Link>
            <Link
              href="/virtulab"
              onClick={() => setMobileOpen(false)}
              className="rounded-xl px-3 py-2.5 text-sm font-semibold text-[#294a50] hover:bg-[#f4f7f5]"
            >
              Simulasi 3D
            </Link>
            <Link
              href="/#cara-belajar"
              onClick={() => setMobileOpen(false)}
              className="rounded-xl px-3 py-2.5 text-sm font-semibold text-[#294a50] hover:bg-[#f4f7f5]"
            >
              Cara belajar
            </Link>
            <div className="mt-2 grid grid-cols-2 gap-2.5 border-t border-[#edf2ef] pt-3">
              {session?.user ? (
                <Link
                  href={dashboardHref}
                  className="vl-button vl-button-primary col-span-2"
                >
                  Dashboard
                </Link>
              ) : (
                <>
                  <Link href="/login" className="vl-button vl-button-outline">
                    Masuk
                  </Link>
                  <Link href="/register" className="vl-button vl-button-primary">
                    Daftar siswa
                  </Link>
                </>
              )}
            </div>
          </div>
        </div>
      )}
    </header>
  );
}

export function GuestFooter() {
  return (
    <footer className="mt-8 border-t border-white/75 bg-white/55 backdrop-blur-md">
      <div className="mx-auto flex max-w-[1360px] flex-col gap-3 px-5 py-7 text-xs text-[#5a7475] sm:flex-row sm:items-center sm:justify-between sm:px-9">
        <Link
          href="/"
          className="font-['Newsreader'] text-base font-semibold text-[#132a2e]"
        >
          VirtuLabs
        </Link>
        <p>
          Ruang belajar sains digital yang aman, interaktif, dan dapat diakses
          kapan saja.
        </p>
      </div>
    </footer>
  );
}
