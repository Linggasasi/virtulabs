"use client";

import { CheckCircle2, Save } from "lucide-react";
import { useSession } from "next-auth/react";
import { useState, type FormEvent } from "react";
import {
  ScienceSimulationWorkbench,
  type SimulationKind,
} from "@/components/simulations/ScienceSimulationWorkbench";

interface ExperimentWorkspaceProps {
  experimentId: number;
  simulationType: SimulationKind;
  initialObservation: string;
  initialConclusion: string;
  initialStatus: string | null;
}

export function ExperimentWorkspace({
  experimentId,
  simulationType,
  initialObservation,
  initialConclusion,
  initialStatus,
}: ExperimentWorkspaceProps) {
  const { data: session } = useSession();
  const [observation, setObservation] = useState(initialObservation);
  const [conclusion, setConclusion] = useState(initialConclusion);
  const [saving, setSaving] = useState(false);
  const [message, setMessage] = useState<string | null>(null);
  const [error, setError] = useState<string | null>(null);
  const [savedStatus, setSavedStatus] = useState(initialStatus);

  async function handleSave(e: FormEvent) {
    e.preventDefault();
    setSaving(true);
    setMessage(null);
    setError(null);

    try {
      const response = await fetch(`/api/experiments/${experimentId}/result`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          observation,
          conclusion,
          status: "completed",
        }),
      });
      const payload = await response.json();
      if (!response.ok) {
        setError(payload.error || "Gagal menyimpan hasil eksperimen.");
      } else {
        setSavedStatus("completed");
        setMessage("Hasil pengamatan dan kesimpulan berhasil disimpan!");
      }
    } catch {
      setError("Terjadi kesalahan jaringan saat menyimpan.");
    } finally {
      setSaving(false);
    }
  }

  return (
    <div className="space-y-6">
      <div className="vl-glass p-5 sm:p-7">
        <ScienceSimulationWorkbench simulationType={simulationType} />
      </div>

      <section className="vl-glass p-6 sm:p-8">
        <div className="flex flex-wrap items-center justify-between gap-3">
          <div>
            <div className="vl-eyebrow">LEMBAR KERJA PRAKTIKUM</div>
            <h2 className="mt-1 font-[var(--vl-font-display)] text-2xl font-semibold text-[#132a2e]">
              Catat Hasil Pengamatan
            </h2>
          </div>
          {savedStatus === "completed" && (
            <span className="inline-flex items-center gap-1.5 rounded-full bg-[#e2f6ed] px-3.5 py-1.5 text-xs font-bold text-[#1f6a58]">
              <CheckCircle2 className="size-4" /> Selesai Dicatat
            </span>
          )}
        </div>

        {!session?.user ? (
          <p className="mt-4 rounded-xl border border-amber-200 bg-amber-50/90 px-4 py-3 text-xs font-semibold text-amber-800">
            Masuk terlebih dahulu untuk menyimpan laporan praktikum ke akun Anda.
          </p>
        ) : (
          <form onSubmit={handleSave} className="mt-5 space-y-4">
            {message && (
              <div className="rounded-xl border border-emerald-200 bg-emerald-50/90 px-4 py-3 text-xs font-semibold text-emerald-800">
                {message}
              </div>
            )}
            {error && (
              <div className="rounded-xl border border-red-200 bg-red-50/90 px-4 py-3 text-xs font-semibold text-red-700">
                {error}
              </div>
            )}

            <div>
              <label
                htmlFor="observation"
                className="mb-1.5 block text-xs font-bold text-[#24474d]"
              >
                Data &amp; Hasil Pengamatan
              </label>
              <textarea
                id="observation"
                rows={4}
                value={observation}
                onChange={(e) => setObservation(e.target.value)}
                placeholder="Tuliskan data pengukuran atau fenomena yang Anda amati dari simulasi..."
                className="vl-glass-input w-full p-3 text-sm"
              />
            </div>

            <div>
              <label
                htmlFor="conclusion"
                className="mb-1.5 block text-xs font-bold text-[#24474d]"
              >
                Kesimpulan Praktikum
              </label>
              <textarea
                id="conclusion"
                rows={3}
                value={conclusion}
                onChange={(e) => setConclusion(e.target.value)}
                placeholder="Tuliskan kesimpulan berdasarkan tujuan eksperimen..."
                className="vl-glass-input w-full p-3 text-sm"
              />
            </div>

            <button
              type="submit"
              disabled={saving}
              className="vl-button vl-button-primary disabled:opacity-60"
            >
              <Save className="size-4" />
              {saving ? "Menyimpan..." : "Simpan Laporan Praktikum"}
            </button>
          </form>
        )}
      </section>
    </div>
  );
}
