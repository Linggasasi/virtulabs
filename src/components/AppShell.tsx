"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { signOut, useSession } from "next-auth/react";
import { useState, type ReactNode } from "react";
import { JakartaClock } from "./JakartaClock";
import { VlLogo } from "./VlLogo";
import { VlSubjectIcon } from "./VlSubjectIcon";

interface NavLab {
  id: number;
  name: string;
  slug: string;
}

interface AppShellProps {
  title: string;
  activeLabSlug?: string;
  laboratories?: NavLab[];
  children: ReactNode;
}

const DEFAULT_LABS: NavLab[] = [
  { id: 1, name: "Laboratorium Fisika", slug: "fisika" },
  { id: 2, name: "Laboratorium Kimia", slug: "kimia" },
  { id: 3, name: "Laboratorium Biologi", slug: "biologi" },
];

export function AppShell({
  title,
  activeLabSlug,
  laboratories = DEFAULT_LABS,
  children,
}: AppShellProps) {
  const pathname = usePathname();
  const { data: session } = useSession();
  const [sidebarOpen, setSidebarOpen] = useState(false);
  const [toastMsg, setToastMsg] = useState<string | null>(null);

  const user = session?.user;
  const isAdmin = user?.role === "admin";
  const dashboardHref = user
    ? isAdmin
      ? "/admin/dashboard"
      : "/student/dashboard"
    : "/";

  const initials = (user?.name ?? "VL").trim().slice(0, 2).toUpperCase();

  function showHelpToast() {
    setToastMsg(
      "Pilih laboratorium, atur parameter eksperimen di panel kanan, lalu amati hasilnya.",
    );
    setTimeout(() => setToastMsg(null), 2800);
  }

  return (
    <div className="vl-app-shell">
      {sidebarOpen && (
        <div
          className="fixed inset-0 z-20 bg-[#0d2227]/40 backdrop-blur-xs lg:hidden"
          onClick={() => setSidebarOpen(false)}
          aria-hidden="true"
        />
      )}

      <aside
        className={`vl-sidebar ${sidebarOpen ? "is-open" : ""}`}
        id="vlSidebar"
      >
        <Link
          className="vl-brand"
          href="/"
          onClick={() => setSidebarOpen(false)}
        >
          <span className="vl-brand-mark">
            <VlLogo variant="badge" className="size-full" />
          </span>
          <span>
            <strong>VirtuLabs</strong>
            <small>INTERACTIVE SCIENCE LAB</small>
          </span>
        </Link>

        <div className="vl-sidebar-scroll">
          <div className="vl-nav-label">WORKSPACE</div>
          <nav className="vl-nav" aria-label="Navigasi utama">
            <Link
              href={dashboardHref}
              data-nav-fx="default"
              onClick={() => setSidebarOpen(false)}
              className={`vl-nav-link ${
                pathname === "/student/dashboard" ||
                pathname === "/admin/dashboard"
                  ? "is-active"
                  : ""
              }`}
            >
              <i className="vl-icon vl-icon-grid"></i>
              <span>Ringkasan</span>
            </Link>

            {laboratories.map((navLab) => {
              const isCurrentLab =
                activeLabSlug === navLab.slug ||
                pathname === `/laboratories/${navLab.slug}`;
              const fxType =
                navLab.slug === "fisika"
                  ? "physics"
                  : navLab.slug === "kimia"
                    ? "chemistry"
                    : navLab.slug === "biologi"
                      ? "biology"
                      : "default";

              return (
                <Link
                  key={navLab.slug}
                  href={`/laboratories/${navLab.slug}`}
                  data-nav-fx={fxType}
                  onClick={() => setSidebarOpen(false)}
                  className={`vl-nav-link ${isCurrentLab ? "is-active" : ""}`}
                >
                  <VlSubjectIcon
                    subject={navLab.slug}
                    className="size-[18px] shrink-0"
                  />
                  <span>{navLab.name.replace("Laboratorium ", "")}</span>
                </Link>
              );
            })}

            {isAdmin && (
              <Link
                href="/admin/users"
                onClick={() => setSidebarOpen(false)}
                className={`vl-nav-link ${
                  pathname.startsWith("/admin/users") ||
                  pathname.startsWith("/admin/materials") ||
                  pathname.startsWith("/admin/experiments") ||
                  pathname.startsWith("/admin/quizzes")
                    ? "is-active"
                    : ""
                }`}
              >
                <i className="vl-icon vl-icon-sliders"></i>
                <span>Kelola Pengguna</span>
              </Link>
            )}
          </nav>

          <div className="vl-nav-label vl-nav-label-spaced">SIMULASI 3D</div>
          <nav className="vl-nav" aria-label="Simulasi 3D Interaktif">
            <Link
              href="/virtulab"
              data-nav-fx="default"
              onClick={() => setSidebarOpen(false)}
              className={`vl-nav-link ${pathname === "/virtulab" ? "is-active" : ""}`}
            >
              <i className="vl-icon vl-icon-book"></i>
              <span>Katalog Lab 3D</span>
            </Link>
          </nav>

          <div className="vl-nav-label vl-nav-label-spaced">
            EVALUASI &amp; MENTOR
          </div>
          <nav className="vl-nav" aria-label="Evaluasi dan Bimbingan">
            <Link
              href="/quizzes"
              data-nav-fx="default"
              onClick={() => setSidebarOpen(false)}
              className={`vl-nav-link ${pathname.startsWith("/quizzes") ? "is-active" : ""}`}
            >
              <i className="vl-icon vl-icon-book"></i>
              <span>Kuis &amp; Evaluasi</span>
            </Link>
          </nav>
        </div>

        <div className="vl-sidebar-bottom">
          <div className="vl-sidebar-note">
            <span className="vl-note-dot"></span>
            <strong>Ruang belajar digital</strong>
            <p>
              Pelajari konsep sains, lakukan eksperimen virtual 3D, lalu amati
              hasilnya secara langsung.
            </p>
          </div>

          {user ? (
            <div className="vl-user-mini">
              <span className="vl-avatar">{initials}</span>
              <div className="min-w-0 flex-1">
                <strong className="truncate">{user.name}</strong>
                <small>{isAdmin ? "Administrator" : "Student account"}</small>
              </div>
              <button
                type="button"
                title="Keluar"
                onClick={() => signOut({ callbackUrl: "/login" })}
                className="rounded-lg border border-white/15 bg-white/5 px-2.5 py-1.5 text-[11px] font-semibold text-[#c3d8d4] transition hover:bg-white/15 hover:text-white"
              >
                Keluar
              </button>
            </div>
          ) : (
            <div className="mt-5 grid grid-cols-2 gap-2 border-t border-white/15 pt-4">
              <Link
                href="/login"
                className="rounded-xl border border-white/20 px-3 py-2 text-center text-xs font-semibold text-[#d7eee5] transition hover:bg-white/10"
              >
                Masuk
              </Link>
              <Link
                href="/register"
                className="rounded-xl bg-[#bce4d6] px-3 py-2 text-center text-xs font-bold text-[#102a31] transition hover:bg-white"
              >
                Daftar
              </Link>
            </div>
          )}
        </div>
      </aside>

      <main className="vl-main">
        <header className="vl-topbar">
          <button
            className="vl-mobile-menu"
            id="vlMobileMenu"
            type="button"
            onClick={() => setSidebarOpen((prev) => !prev)}
            aria-label="Buka navigasi"
          >
            <i className="vl-icon vl-icon-menu"></i>
          </button>
          <div className="vl-breadcrumb">
            <Link href={dashboardHref}>Workspace</Link>
            <span>›</span>
            <strong>{title}</strong>
          </div>
          <div className="vl-topbar-actions">
            <JakartaClock />
            <span className="vl-online">
              <span></span> LAB ONLINE
            </span>
            <button
              type="button"
              className="vl-help-button"
              onClick={showHelpToast}
              title="Informasi"
            >
              <i className="vl-icon vl-icon-help"></i>
            </button>
          </div>
        </header>

        <div className="vl-content">{children}</div>
      </main>

      <div
        className={`vl-toast ${toastMsg ? "is-visible" : ""}`}
        id="vlToast"
        role="status"
        aria-live="polite"
      >
        {toastMsg}
      </div>
    </div>
  );
}
