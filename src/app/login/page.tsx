"use client";

import Link from "next/link";
import { useRouter } from "next/navigation";
import { signIn } from "next-auth/react";
import { useState, type FormEvent } from "react";
import { GuestFooter, GuestHeader } from "@/components/GuestHeader";
import { VlSubjectIcon } from "@/components/VlSubjectIcon";

export default function LoginPage() {
  const router = useRouter();
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [remember, setRemember] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const [loading, setLoading] = useState(false);

  async function handleSubmit(e: FormEvent) {
    e.preventDefault();
    setError(null);
    setLoading(true);

    const res = await signIn("credentials", {
      email,
      password,
      redirect: false,
    });

    setLoading(false);

    if (res?.error) {
      setError("Email atau password tidak sesuai.");
      return;
    }

    router.push("/dashboard");
    router.refresh();
  }

  return (
    <div className="min-h-screen flex flex-col">
      <GuestHeader />

      <main className="mx-auto grid min-h-[calc(100vh-10rem)] w-full max-w-6xl flex-1 items-center gap-12 px-5 py-12 sm:px-8 lg:grid-cols-[1fr_0.85fr]">
        <section className="hidden lg:block">
          <p className="vl-online mb-4 inline-flex">
            <span></span>
            Ruang belajar sains
          </p>
          <h1 className="max-w-xl font-['Newsreader'] text-5xl font-semibold leading-[1.08] tracking-tight text-[#132a2e]">
            Lanjutkan rasa ingin tahumu.
          </h1>
          <p className="mt-5 max-w-lg text-lg leading-8 text-[#24474d]">
            Masuk untuk melihat praktikum, mencatat pengamatan, dan melanjutkan
            progres belajarmu.
          </p>
          <div className="mt-10 flex items-center gap-3 text-sm font-semibold text-[#24474d]">
            <span className="vl-stat-icon blue !size-10">
              <VlSubjectIcon subject="physics" className="size-5" />
            </span>
            Fisika
            <span className="mx-1 text-[#8da6a2]">/</span>
            <span className="vl-stat-icon sand !size-10">
              <VlSubjectIcon subject="chemistry" className="size-5" />
            </span>
            Kimia
            <span className="mx-1 text-[#8da6a2]">/</span>
            <span className="vl-stat-icon mint !size-10">
              <VlSubjectIcon subject="biology" className="size-5" />
            </span>
            Biologi
          </div>
        </section>

        <section className="vl-glass mx-auto w-full max-w-md p-7 sm:p-9">
          <div className="mb-8">
            <p className="text-sm font-bold text-[#2c7e6d]">
              Selamat datang kembali
            </p>
            <h2 className="mt-2 font-['Newsreader'] text-3xl font-semibold tracking-tight text-[#132a2e]">
              Masuk ke akun
            </h2>
            <p className="mt-2 text-sm leading-6 text-[#5a7475]">
              Gunakan email dan password yang terdaftar.
            </p>
          </div>

          {error && (
            <div
              className="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"
              role="alert"
            >
              {error}
            </div>
          )}

          <form onSubmit={handleSubmit} className="space-y-5">
            <div>
              <label
                htmlFor="email"
                className="mb-2 block text-sm font-semibold text-[#24474d]"
              >
                Email
              </label>
              <input
                id="email"
                name="email"
                type="email"
                value={email}
                onChange={(e) => setEmail(e.target.value)}
                required
                autoComplete="email"
                autoFocus
                className="vl-glass-input w-full px-4 py-3 text-sm outline-none placeholder:text-[#7c9493]"
                placeholder="nama@email.com"
              />
            </div>

            <div>
              <label
                htmlFor="password"
                className="mb-2 block text-sm font-semibold text-[#24474d]"
              >
                Password
              </label>
              <input
                id="password"
                name="password"
                type="password"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
                required
                autoComplete="current-password"
                className="vl-glass-input w-full px-4 py-3 text-sm outline-none placeholder:text-[#7c9493]"
                placeholder="Masukkan password"
              />
            </div>

            <label
              htmlFor="remember"
              className="flex items-center gap-2 text-sm text-[#5a7475]"
            >
              <input
                id="remember"
                name="remember"
                type="checkbox"
                checked={remember}
                onChange={(e) => setRemember(e.target.checked)}
                className="size-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600"
              />
              Ingat saya di perangkat ini
            </label>

            <button
              type="submit"
              disabled={loading}
              className="vl-button vl-button-primary vl-full !py-3.5 !text-sm disabled:opacity-60"
            >
              {loading ? "Memproses..." : "Masuk"}
              <i className="vl-icon vl-icon-arrow-right" aria-hidden="true"></i>
            </button>
          </form>

          <p className="mt-7 text-center text-sm text-slate-500">
            Belum punya akun?{" "}
            <Link
              href="/register"
              className="font-semibold text-emerald-700 hover:text-emerald-800"
            >
              Daftar sebagai siswa
            </Link>
          </p>
        </section>
      </main>

      <GuestFooter />
    </div>
  );
}
