"use client";

import Link from "next/link";
import { useEffect, useState, type FormEvent } from "react";
import { AdminLayoutShell } from "@/components/AdminLayoutShell";

interface LabOption {
  id: number;
  name: string;
  slug: string;
}

interface ExperimentItem {
  id: number;
  laboratoryId: number;
  materialId: number | null;
  title: string;
  description: string | null;
  objectives: string | null;
  instructions: string | null;
  simulationType: "physics" | "chemistry" | "biology" | "electrical" | null;
  laboratory: LabOption;
  material: { id: number; title: string } | null;
}

export default function AdminExperimentsPage() {
  const [experiments, setExperiments] = useState<ExperimentItem[]>([]);
  const [labs, setLabs] = useState<LabOption[]>([]);
  const [showForm, setShowForm] = useState(false);
  const [editingId, setEditingId] = useState<number | null>(null);
  const [laboratoryId, setLaboratoryId] = useState<number>(1);
  const [title, setTitle] = useState("");
  const [description, setDescription] = useState("");
  const [objectives, setObjectives] = useState("");
  const [instructions, setInstructions] = useState("");
  const [simulationType, setSimulationType] = useState<
    "physics" | "chemistry" | "biology" | "electrical"
  >("physics");
  const [message, setMessage] = useState<string | null>(null);

  async function reload() {
    const res = await fetch("/api/admin/experiments");
    if (res.ok) {
      const data = await res.json();
      setExperiments(data.experiments ?? []);
    }
  }

  useEffect(() => {
    let active = true;
    Promise.all([
      fetch("/api/admin/experiments").then((r) =>
        r.json().then((d) => ({ ok: r.ok, d })),
      ),
      fetch("/api/admin/laboratories").then((r) =>
        r.json().then((d) => ({ ok: r.ok, d })),
      ),
    ])
      .then(([expRes, labRes]) => {
        if (!active) return;
        if (expRes.ok) setExperiments(expRes.d.experiments ?? []);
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
    const url = editingId
      ? `/api/admin/experiments/${editingId}`
      : "/api/admin/experiments";
    const method = editingId ? "PATCH" : "POST";

    const res = await fetch(url, {
      method,
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        laboratoryId,
        title,
        description,
        objectives,
        instructions,
        simulationType,
      }),
    });

    if (res.ok) {
      setMessage(
        editingId
          ? "Eksperimen berhasil diperbarui."
          : "Eksperimen baru ditambahkan.",
      );
      setShowForm(false);
      setEditingId(null);
      setTitle("");
      setDescription("");
      setObjectives("");
      setInstructions("");
      await reload();
    }
  }

  return (
    <AdminLayoutShell title="Kelola eksperimen">
      {showForm ? (
        <section className="mx-auto max-w-3xl">
          <button
            type="button"
            onClick={() => {
              setShowForm(false);
              setEditingId(null);
            }}
            className="text-sm font-semibold text-slate-500 hover:text-blue-700"
          >
            ← Kembali ke eksperimen
          </button>
          <div className="mt-5">
            <p className="text-sm font-semibold text-blue-700">
              Konten pembelajaran
            </p>
            <h1 className="mt-2 text-3xl font-semibold tracking-tight text-slate-950">
              {editingId ? "Ubah eksperimen" : "Tambah eksperimen"}
            </h1>
            <p className="mt-2 text-sm text-slate-600">
              Isi tujuan dan panduan yang akan digunakan siswa.
            </p>
          </div>

          <form
            onSubmit={handleSubmit}
            className="mt-6 space-y-5 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7"
          >
            <div>
              <label
                htmlFor="laboratory_id"
                className="mb-2 block text-sm font-semibold text-slate-700"
              >
                Laboratorium
              </label>
              <select
                id="laboratory_id"
                value={laboratoryId}
                onChange={(e) => setLaboratoryId(Number(e.target.value))}
                required
                className="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10"
              >
                {labs.map((lab) => (
                  <option key={lab.id} value={lab.id}>
                    {lab.name}
                  </option>
                ))}
              </select>
            </div>
            <div>
              <label
                htmlFor="title"
                className="mb-2 block text-sm font-semibold text-slate-700"
              >
                Judul eksperimen
              </label>
              <input
                id="title"
                value={title}
                onChange={(e) => setTitle(e.target.value)}
                required
                maxLength={255}
                className="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10"
              />
            </div>
            <div>
              <label
                htmlFor="description"
                className="mb-2 block text-sm font-semibold text-slate-700"
              >
                Deskripsi
              </label>
              <textarea
                id="description"
                rows={3}
                value={description}
                onChange={(e) => setDescription(e.target.value)}
                className="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10"
              />
            </div>
            <div>
              <label
                htmlFor="objectives"
                className="mb-2 block text-sm font-semibold text-slate-700"
              >
                Tujuan eksperimen
              </label>
              <textarea
                id="objectives"
                rows={4}
                value={objectives}
                onChange={(e) => setObjectives(e.target.value)}
                className="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm leading-6 focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10"
              />
            </div>
            <div>
              <label
                htmlFor="instructions"
                className="mb-2 block text-sm font-semibold text-slate-700"
              >
                Panduan / instruksi
              </label>
              <textarea
                id="instructions"
                rows={8}
                value={instructions}
                onChange={(e) => setInstructions(e.target.value)}
                className="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm leading-6 focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10"
              />
            </div>
            <div>
              <label
                htmlFor="simulation_type"
                className="mb-2 block text-sm font-semibold text-slate-700"
              >
                Jenis simulasi
              </label>
              <select
                id="simulation_type"
                value={simulationType}
                onChange={(e) =>
                  setSimulationType(
                    e.target.value as
                      | "physics"
                      | "chemistry"
                      | "biology"
                      | "electrical",
                  )
                }
                className="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10"
              >
                <option value="physics">physics</option>
                <option value="electrical">electrical</option>
                <option value="chemistry">chemistry</option>
                <option value="biology">biology</option>
              </select>
            </div>
            <div className="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
              <button
                type="button"
                onClick={() => {
                  setShowForm(false);
                  setEditingId(null);
                }}
                className="rounded-xl border border-slate-200 px-4 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50"
              >
                Batal
              </button>
              <button
                type="submit"
                className="rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-800"
              >
                {editingId ? "Simpan perubahan" : "Simpan eksperimen"}
              </button>
            </div>
          </form>
        </section>
      ) : (
        <section>
          <div className="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
              <p className="text-sm font-semibold text-blue-700">
                Konten pembelajaran
              </p>
              <h1 className="mt-2 text-3xl font-semibold tracking-tight text-slate-950">
                Eksperimen
              </h1>
              <p className="mt-2 text-sm text-slate-600">
                Kelola panduan eksperimen dan hubungkan dengan materi.
              </p>
            </div>
            <button
              type="button"
              onClick={() => {
                setEditingId(null);
                setTitle("");
                setDescription("");
                setObjectives("");
                setInstructions("");
                setShowForm(true);
              }}
              className="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-800"
            >
              Tambah eksperimen <span aria-hidden="true">+</span>
            </button>
          </div>

          {message && (
            <div className="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
              {message}
            </div>
          )}

          <div className="mt-7 overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div className="flex items-center justify-between border-b border-slate-100 px-5 py-4">
              <div>
                <h2 className="font-semibold text-slate-950">
                  Daftar eksperimen
                </h2>
                <p className="mt-1 text-xs text-slate-500">
                  {experiments.length} eksperimen tersimpan
                </p>
              </div>
              <Link
                href="/admin/materials"
                className="text-sm font-semibold text-blue-700 hover:text-blue-800"
              >
                Lihat materi →
              </Link>
            </div>

            {experiments.length === 0 ? (
              <div className="px-6 py-12 text-center">
                <p className="text-sm font-semibold text-slate-800">
                  Belum ada eksperimen
                </p>
                <p className="mt-1 text-sm text-slate-500">
                  Tambahkan panduan eksperimen agar siswa dapat memulai
                  praktikum.
                </p>
              </div>
            ) : (
              <div className="overflow-x-auto">
                <table className="w-full min-w-[760px] text-left text-sm">
                  <thead className="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                      <th scope="col" className="px-5 py-3">
                        Eksperimen
                      </th>
                      <th scope="col" className="px-5 py-3">
                        Laboratorium
                      </th>
                      <th scope="col" className="px-5 py-3">
                        Materi terkait
                      </th>
                      <th scope="col" className="px-5 py-3 text-right">
                        Tindakan
                      </th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-slate-100">
                    {experiments.map((experiment) => (
                      <tr key={experiment.id}>
                        <td className="px-5 py-4">
                          <p className="font-semibold text-slate-900">
                            {experiment.title}
                          </p>
                          <p className="mt-1 max-w-sm truncate text-xs text-slate-500">
                            {experiment.description}
                          </p>
                        </td>
                        <td className="px-5 py-4 text-slate-600">
                          {experiment.laboratory.name}
                        </td>
                        <td className="px-5 py-4 text-slate-600">
                          {experiment.material?.title ?? "—"}
                        </td>
                        <td className="px-5 py-4 text-right">
                          <button
                            type="button"
                            onClick={() => {
                              setEditingId(experiment.id);
                              setLaboratoryId(experiment.laboratoryId);
                              setTitle(experiment.title);
                              setDescription(experiment.description ?? "");
                              setObjectives(experiment.objectives ?? "");
                              setInstructions(experiment.instructions ?? "");
                              setSimulationType(
                                experiment.simulationType ?? "physics",
                              );
                              setShowForm(true);
                            }}
                            className="font-semibold text-blue-700 hover:text-blue-800"
                          >
                            Ubah
                          </button>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            )}
          </div>
        </section>
      )}
    </AdminLayoutShell>
  );
}
