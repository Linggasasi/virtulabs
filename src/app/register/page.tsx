"use client";

import Link from "next/link";
import { useRouter } from "next/navigation";
import { signIn } from "next-auth/react";
import { useState, type FormEvent } from "react";
import { GuestFooter, GuestHeader } from "@/components/GuestHeader";
import { VlSubjectIcon } from "@/components/VlSubjectIcon";

export default function RegisterPage() {
  const router = useRouter();
  const [name, setName] = useState("");
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [passwordConfirmation, setPasswordConfirmation] = useState("");
  const [error, setError] = useState<string | null>(null);
  const [loading, setLoading] = useState(false);

  async function handleSubmit(e: FormEvent) {
    e.preventDefault();
    setError(null);

    if (password !== passwordConfirmation) {
      setError("Konfirmasi password tidak sesuai.");
      return;
    }

    setLoading(true);
    try {
      const response = await fetch("/api/auth/register", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ name, email, password }),
      });

      const payload = await response.json();
      if (!response.ok) {
        const firstFieldError = payload.errors
          ? Object.values(payload.errors).flat()[0]
          : null;
        setError(
          (firstFieldError as string) ||
            payload.error ||
            "Registrasi gagal. Periksa kembali data Anda.",
        );
        setLoading(false);
        return;
      }

      const signInRes = await signIn("credentials", {
        email,
        password,
        redirect: false,
      });

      setLoading(false);
      if (signInRes?.error) {
        router.push("/login");
        return;
      }

      router.push("/student/dashboard");
      router.refresh();
    } catch {
      setError("Terjadi kesalahan jaringan. Coba lagi.");
      setLoading(false);
    }
  }

  return (
    <div className="min-h-screen flex flex-col">
      <GuestHeader />

      <main className="mx-auto grid min-h-[calc(100vh-10rem)] w-full max-w-6xl flex-1 items-center gap-12 px-5 py-12 sm:px-8 lg:grid-cols-[1fr_0.85fr]">
        <section className="hidden lg:block">
          <p className="vl-online mb-4 inline-flex">
            <span></span>
            Mulai eksplorasi
          </p>
          <h1 className="max-w-xl font-['Newsreader'] text-5xl font-semibold leading-[1.08] tracking-tight text-[#132a2e]">
            Sains lebih seru saat kamu ikut mencoba.
          </h1>
          <p className="mt-5 max-w-lg text-lg leading-8 text-[#24474d]">
            Buat akun siswa untuk menjelajahi laboratorium, menyimpan hasil
            praktikum, dan memantau perjalanan belajarmu.
          </p>
          <div className="mt-9 grid max-w-md grid-cols-3 gap-3.5">
            <div className="vl-glass p-4">
              <span className="inline-flex text-[#3d6f85]">
                <VlSubjectIcon subject="physics" className="size-5" />
              </span>
              <p className="mt-2 text-sm font-bold text-[#132a2e]">Fisika</p>
            </div>
            <div className="vl-glass p-4">
              <span className="inline-flex text-[#9c7238]">
                <VlSubjectIcon subject="chemistry" className="size-5" />
              </span>
              <p className="mt-2 text-sm font-bold text-[#132a2e]">Kimia</p>
            </div>
            <div className="vl-glass p-4">
              <span className="inline-flex text-[#2c7e6d]">
                <VlSubjectIcon subject="biology" className="size-5" />
              </span>
              <p className="mt-2 text-sm font-bold text-[#132a2e]">Biologi</p>
            </div>
          </div>
        </section>

        <section className="vl-glass mx-auto w-full max-w-md p-7 sm:p-9">
          <div className="mb-7">
            <p className="text-sm font-bold text-[#2c7e6d]">
              Akun belajar baru
            </p>
            <h2 className="mt-2 font-['Newsreader'] text-3xl font-semibold tracking-tight text-[#132a2e]">
              Daftar siswa
            </h2>
            <p className="mt-2 text-sm leading-6 text-[#5a7475]">
              Isi data berikut untuk memulai. Akun baru otomatis mendapat akses
              siswa.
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

          <form onSubmit={handleSubmit} className="space-y-4">
            <div>
              <label
                htmlFor="name"
                className="mb-2 block text-sm font-semibold text-[#24474d]"
              >
                Nama lengkap
              </label>
              <input
                id="name"
                name="name"
                type="text"
                value={name}
                onChange={(e) => setName(e.target.value)}
                required
                autoComplete="name"
                className="vl-glass-input w-full px-4 py-3 text-sm outline-none placeholder:text-[#7c9493]"
                placeholder="Nama kamu"
              />
            </div>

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
                minLength={8}
                autoComplete="new-password"
                className="vl-glass-input w-full px-4 py-3 text-sm outline-none placeholder:text-[#7c9493]"
                placeholder="Minimal 8 karakter"
              />
            </div>

            <div>
              <label
                htmlFor="password_confirmation"
                className="mb-2 block text-sm font-semibold text-[#24474d]"
              >
                Konfirmasi password
              </label>
              <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                value={passwordConfirmation}
                onChange={(e) => setPasswordConfirmation(e.target.value)}
                required
                minLength={8}
                autoComplete="new-password"
                className="vl-glass-input w-full px-4 py-3 text-sm outline-none placeholder:text-[#7c9493]"
                placeholder="Ulangi password"
              />
            </div>

            <button
              type="submit"
              disabled={loading}
              className="vl-button vl-button-primary vl-full mt-2 !py-3.5 !text-sm disabled:opacity-60"
            >
              {loading ? "Mendaftarkan..." : "Buat akun siswa"}
              <i className="vl-icon vl-icon-arrow-right" aria-hidden="true"></i>
            </button>
          </form>

          <p className="mt-6 text-center text-sm text-slate-500">
            Sudah punya akun?{" "}
            <Link
              href="/login"
              className="font-semibold text-emerald-700 hover:text-emerald-800"
            >
              Masuk
            </Link>
          </p>
        </section>
      </main>

      <GuestFooter />
    </div>
  );
}
