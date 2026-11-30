"use client";

import { useEffect, useState, type FormEvent } from "react";
import { AdminLayoutShell } from "@/components/AdminLayoutShell";

interface LabOption {
  id: number;
  name: string;
  slug: string;
}

interface QuizItem {
  id: number;
  laboratoryId: number;
  title: string;
  description: string | null;
  laboratory: LabOption;
  _count: { questions: number; results: number };
}

export default function AdminQuizzesPage() {
  const [quizzes, setQuizzes] = useState<QuizItem[]>([]);
  const [labs, setLabs] = useState<LabOption[]>([]);
  const [laboratoryId, setLaboratoryId] = useState<number>(1);
  const [title, setTitle] = useState("");
  const [description, setDescription] = useState("");
  const [message, setMessage] = useState<string | null>(null);

  async function reload() {
    const res = await fetch("/api/admin/quizzes");
    if (res.ok) {
      const data = await res.json();
      setQuizzes(data.quizzes ?? []);
    }
  }

  useEffect(() => {
    let active = true;
    Promise.all([
      fetch("/api/admin/quizzes").then((r) =>
        r.json().then((d) => ({ ok: r.ok, d })),
      ),
      fetch("/api/admin/laboratories").then((r) =>
        r.json().then((d) => ({ ok: r.ok, d })),
      ),
    ])
      .then(([quizRes, labRes]) => {
        if (!active) return;
        if (quizRes.ok) setQuizzes(quizRes.d.quizzes ?? []);
        if (labRes.ok) {
          const list = labRes.d.laboratories ?? [];
          setLabs(list);
          if (list[0]) setLaboratoryId(list[0].id);
        }
      })
      .catch(() => {});
    return () => {
      active = false;
    };
  }, []);

  async function handleSubmit(e: FormEvent) {
    e.preventDefault();
    setMessage(null);
    const res = await fetch("/api/admin/quizzes", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ laboratoryId, title, description }),
    });
    if (res.ok) {
      setMessage("Kuis baru ditambahkan.");
      setTitle("");
      setDescription("");
      await reload();
    }
  }

  async function handleDelete(id: number) {
    const res = await fetch(`/api/admin/quizzes/${id}`, { method: "DELETE" });
    if (res.ok) {
      setMessage("Kuis dihapus.");
      await reload();
    }
  }

  return (
    <AdminLayoutShell title="Kelola kuis">
      <section className="space-y-6">
        <div>
          <p className="text-sm font-semibold text-blue-700">
            Konten pembelajaran
          </p>
          <h1 className="mt-2 text-3xl font-semibold tracking-tight text-slate-950">
            Kuis &amp; Evaluasi
          </h1>
          <p className="mt-2 text-sm text-slate-600">
            Tambah dan kelola daftar kuis untuk tiap laboratorium.
          </p>
        </div>

        {message && (
          <div className="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {message}
          </div>
        )}

        <form
          onSubmit={handleSubmit}
          className="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 sm:p-6"
        >
          <div className="grid gap-4 sm:grid-cols-2">
            <div>
              <label className="mb-1.5 block text-sm font-semibold text-slate-700">
                Laboratorium
              </label>
              <select
                value={laboratoryId}
                onChange={(e) => setLaboratoryId(Number(e.target.value))}
                className="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm"
              >
                {labs.map((lab) => (
                  <option key={lab.id} value={lab.id}>
                    {lab.name}
                  </option>
                ))}
              </select>
            </div>
            <div>
              <label className="mb-1.5 block text-sm font-semibold text-slate-700">
                Judul Kuis
              </label>
              <input
                type="text"
                required
                value={title}
                onChange={(e) => setTitle(e.target.value)}
                className="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"
              />
            </div>
          </div>
          <div>
            <label className="mb-1.5 block text-sm font-semibold text-slate-700">
              Deskripsi
            </label>
            <input
              type="text"
              value={description}
              onChange={(e) => setDescription(e.target.value)}
              className="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"
            />
          </div>
          <div className="flex justify-end">
            <button
              type="submit"
              className="rounded-xl bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-800"
            >
              Tambah kuis +
            </button>
          </div>
        </form>

        <div className="overflow-hidden rounded-2xl border border-slate-200 bg-white">
          <div className="border-b border-slate-100 px-5 py-4">
            <h2 className="font-semibold text-slate-950">
              Daftar kuis ({quizzes.length})
            </h2>
          </div>
          <div className="overflow-x-auto">
            <table className="w-full min-w-[680px] text-left text-sm">
              <thead className="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                  <th className="px-5 py-3">Judul kuis</th>
                  <th className="px-5 py-3">Laboratorium</th>
                  <th className="px-5 py-3 text-right">Soal</th>
                  <th className="px-5 py-3 text-right">Tindakan</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-100">
                {quizzes.map((item) => (
                  <tr key={item.id}>
                    <td className="px-5 py-3.5 font-semibold text-slate-900">
                      {item.title}
                    </td>
                    <td className="px-5 py-3.5 text-slate-600">
                      {item.laboratory.name}
                    </td>
                    <td className="px-5 py-3.5 text-right tabular-nums text-slate-600">
                      {item._count.questions}
                    </td>
                    <td className="px-5 py-3.5 text-right">
                      <button
                        type="button"
                        onClick={() => handleDelete(item.id)}
                        className="font-semibold text-rose-600 hover:text-rose-800"
                      >
                        Hapus
                      </button>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </div>
      </section>
    </AdminLayoutShell>
  );
}
