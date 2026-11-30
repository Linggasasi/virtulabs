"use client";

import { Play, RotateCcw, Zap } from "lucide-react";
import { useEffect, useMemo, useRef, useState } from "react";

export type SimulationKind = "physics" | "chemistry" | "biology" | "electrical";

interface ScienceSimulationWorkbenchProps {
  simulationType: SimulationKind;
}

export function ScienceSimulationWorkbench({
  simulationType,
}: ScienceSimulationWorkbenchProps) {
  if (simulationType === "chemistry") {
    return <ChemistryBeakerSim />;
  }
  if (simulationType === "biology") {
    return <BiologyMicroscopeSim />;
  }
  if (simulationType === "electrical") {
    return <ElectricalCircuitSim />;
  }
  return <PhysicsProjectileSim />;
}

function PhysicsProjectileSim() {
  const canvasRef = useRef<HTMLCanvasElement | null>(null);
  const [velocity, setVelocity] = useState(18);
  const [angle, setAngle] = useState(45);
  const [gravity, setGravity] = useState(9.81);
  const [playing, setPlaying] = useState(false);
  const [elapsed, setElapsed] = useState(0);

  const metrics = useMemo(() => {
    const rad = (angle * Math.PI) / 180;
    const vx = velocity * Math.cos(rad);
    const vy = velocity * Math.sin(rad);
    const totalTime = (2 * vy) / gravity;
    const maxHeight = (vy * vy) / (2 * gravity);
    const range = vx * totalTime;
    return { vx, vy, totalTime, maxHeight, range };
  }, [velocity, angle, gravity]);

  useEffect(() => {
    if (!playing) {
      return;
    }
    let rafId = 0;
    let last = performance.now();

    const tick = (now: number) => {
      const dt = (now - last) / 1000;
      last = now;
      setElapsed((prev) => {
        const next = prev + dt;
        if (next >= metrics.totalTime) {
          setPlaying(false);
          return metrics.totalTime;
        }
        return next;
      });
      rafId = requestAnimationFrame(tick);
    };

    rafId = requestAnimationFrame(tick);
    return () => cancelAnimationFrame(rafId);
  }, [playing, metrics.totalTime]);

  useEffect(() => {
    const canvas = canvasRef.current;
    if (!canvas) {
      return;
    }
    const ctx = canvas.getContext("2d");
    if (!ctx) {
      return;
    }

    const w = canvas.width;
    const h = canvas.height;
    ctx.clearRect(0, 0, w, h);

    // Background grid
    ctx.fillStyle = "#0f2930";
    ctx.fillRect(0, 0, w, h);
    ctx.strokeStyle = "rgba(188, 228, 214, 0.12)";
    ctx.lineWidth = 1;
    for (let x = 0; x < w; x += 32) {
      ctx.beginPath();
      ctx.moveTo(x, 0);
      ctx.lineTo(x, h);
      ctx.stroke();
    }
    for (let y = 0; y < h; y += 32) {
      ctx.beginPath();
      ctx.moveTo(0, y);
      ctx.lineTo(w, y);
      ctx.stroke();
    }

    const groundY = h - 32;
    ctx.fillStyle = "#1d5d50";
    ctx.fillRect(0, groundY, w, 32);

    const maxScaleX = Math.max(metrics.range * 1.15, 40);
    const maxScaleY = Math.max(metrics.maxHeight * 1.3, 20);
    const scaleX = (w - 60) / maxScaleX;
    const scaleY = (groundY - 30) / maxScaleY;
    const scale = Math.min(scaleX, scaleY);

    // Draw trajectory path
    ctx.strokeStyle = "rgba(188, 228, 214, 0.45)";
    ctx.setLineDash([5, 5]);
    ctx.lineWidth = 2;
    ctx.beginPath();
    const steps = 60;
    for (let i = 0; i <= steps; i++) {
      const t = (i / steps) * metrics.totalTime;
      const px = 30 + metrics.vx * t * scale;
      const py = groundY - (metrics.vy * t - 0.5 * gravity * t * t) * scale;
      if (i === 0) {
        ctx.moveTo(px, py);
      } else {
        ctx.lineTo(px, py);
      }
    }
    ctx.stroke();
    ctx.setLineDash([]);

    // Draw projectile
    const tNow = Math.min(elapsed, metrics.totalTime);
    const bx = 30 + metrics.vx * tNow * scale;
    const by = groundY - Math.max(0, metrics.vy * tNow - 0.5 * gravity * tNow * tNow) * scale;

    ctx.beginPath();
    ctx.arc(bx, by, 9, 0, Math.PI * 2);
    ctx.fillStyle = "#f1e6d3";
    ctx.fill();
    ctx.lineWidth = 2;
    ctx.strokeStyle = "#2c7e6d";
    ctx.stroke();
  }, [elapsed, gravity, metrics]);

  return (
    <div className="grid gap-5 lg:grid-cols-[1.4fr_1fr]">
      <div className="overflow-hidden rounded-2xl border border-white/80 bg-[#0f2930] shadow-inner">
        <canvas ref={canvasRef} width={640} height={320} className="h-auto w-full" />
      </div>

      <div className="space-y-4 rounded-2xl border border-white/85 bg-white/75 p-5">
        <h3 className="font-[var(--vl-font-display)] text-lg font-semibold text-[#132a2e]">
          Parameter Gerak Parabola
        </h3>

        <div>
          <label className="flex justify-between text-xs font-bold text-[#24474d]">
            <span>Kecepatan Awal (v₀)</span>
            <span className="font-mono text-[#2c7e6d]">{velocity} m/s</span>
          </label>
          <input
            type="range"
            min={5}
            max={35}
            value={velocity}
            onChange={(e) => {
              setVelocity(Number(e.target.value));
              setElapsed(0);
              setPlaying(false);
            }}
            className="mt-1.5 w-full accent-[#2c7e6d]"
          />
        </div>

        <div>
          <label className="flex justify-between text-xs font-bold text-[#24474d]">
            <span>Sudut Elevasi (θ)</span>
            <span className="font-mono text-[#2c7e6d]">{angle}°</span>
          </label>
          <input
            type="range"
            min={10}
            max={85}
            value={angle}
            onChange={(e) => {
              setAngle(Number(e.target.value));
              setElapsed(0);
              setPlaying(false);
            }}
            className="mt-1.5 w-full accent-[#2c7e6d]"
          />
        </div>

        <div>
          <label className="mb-1 block text-xs font-bold text-[#24474d]">
            Gravitasi (g)
          </label>
          <select
            value={gravity}
            onChange={(e) => {
              setGravity(Number(e.target.value));
              setElapsed(0);
              setPlaying(false);
            }}
            className="vl-glass-input w-full px-3 py-2 text-xs font-semibold"
          >
            <option value={9.81}>Bumi (9.81 m/s²)</option>
            <option value={1.62}>Bulan (1.62 m/s²)</option>
            <option value={3.71}>Mars (3.71 m/s²)</option>
          </select>
        </div>

        <div className="grid grid-cols-3 gap-2 rounded-xl bg-[#e7f1ed] p-3 text-center">
          <div>
            <small className="block text-[10px] font-bold text-[#5a7475]">TINGGI MAX</small>
            <strong className="font-mono text-sm text-[#132a2e]">
              {metrics.maxHeight.toFixed(2)} m
            </strong>
          </div>
          <div>
            <small className="block text-[10px] font-bold text-[#5a7475]">JANGKAUAN</small>
            <strong className="font-mono text-sm text-[#132a2e]">
              {metrics.range.toFixed(2)} m
            </strong>
          </div>
          <div>
            <small className="block text-[10px] font-bold text-[#5a7475]">WAKTU</small>
            <strong className="font-mono text-sm text-[#132a2e]">
              {metrics.totalTime.toFixed(2)} s
            </strong>
          </div>
        </div>

        <div className="flex gap-2">
          <button
            type="button"
            onClick={() => {
              setElapsed(0);
              setPlaying(true);
            }}
            className="vl-button vl-button-primary flex-1 !py-2.5 !text-xs"
          >
            <Play className="size-3.5" /> Luncurkan
          </button>
          <button
            type="button"
            onClick={() => {
              setPlaying(false);
              setElapsed(0);
            }}
            className="vl-button vl-button-soft !px-3.5 !py-2.5 !text-xs"
          >
            <RotateCcw className="size-3.5" />
          </button>
        </div>
      </div>
    </div>
  );
}

function ElectricalCircuitSim() {
  const [mode, setMode] = useState<"series" | "parallel">("series");
  const [voltage, setVoltage] = useState(12);
  const [r1, setR1] = useState(100);
  const [r2, setR2] = useState(220);
  const [closed, setClosed] = useState(true);

  const stats = useMemo(() => {
    const rTotal =
      mode === "series" ? r1 + r2 : (r1 * r2) / Math.max(r1 + r2, 1);
    const current = closed ? voltage / rTotal : 0;
    const power = closed ? voltage * current : 0;
    return { rTotal, current, power };
  }, [mode, voltage, r1, r2, closed]);

  const brightness = Math.min(1, stats.power / 3);

  return (
    <div className="grid gap-5 lg:grid-cols-[1.4fr_1fr]">
      <div className="flex flex-col items-center justify-center rounded-2xl border border-white/80 bg-[#0f2930] p-6 text-white">
        <div className="mb-4 flex items-center gap-3">
          <span
            className="flex size-16 items-center justify-center rounded-full border-2 border-[#bce4d6]/40 transition-all"
            style={{
              backgroundColor: closed
                ? `rgba(255, 224, 118, ${0.15 + brightness * 0.75})`
                : "rgba(255,255,255,0.05)",
              boxShadow: closed
                ? `0 0 ${12 + brightness * 36}px rgba(255, 224, 118, ${0.4 + brightness * 0.5})`
                : "none",
            }}
          >
            <Zap
              className={`size-8 ${closed ? "text-[#ffe985]" : "text-white/30"}`}
            />
          </span>
          <div>
            <div className="font-mono text-xs text-[#9ec5bd]">
              KONFIGURASI {mode.toUpperCase()}
            </div>
            <div className="text-lg font-bold">
              {closed ? "Sakelar Tertutup (Mengalir)" : "Sakelar Terbuka (Mati)"}
            </div>
          </div>
        </div>

        <div className="mt-2 grid w-full max-w-md grid-cols-3 gap-3 rounded-xl border border-white/15 bg-white/5 p-4 text-center">
          <div>
            <small className="block text-[10px] text-[#9ec5bd]">R TOTAL</small>
            <strong className="font-mono text-base">
              {stats.rTotal.toFixed(1)} Ω
            </strong>
          </div>
          <div>
            <small className="block text-[10px] text-[#9ec5bd]">ARUS (I)</small>
            <strong className="font-mono text-base text-[#bce4d6]">
              {stats.current.toFixed(3)} A
            </strong>
          </div>
          <div>
            <small className="block text-[10px] text-[#9ec5bd]">DAYA (P)</small>
            <strong className="font-mono text-base text-[#ffe985]">
              {stats.power.toFixed(2)} W
            </strong>
          </div>
        </div>
      </div>

      <div className="space-y-4 rounded-2xl border border-white/85 bg-white/75 p-5">
        <h3 className="font-[var(--vl-font-display)] text-lg font-semibold text-[#132a2e]">
          Kontrol Rangkaian DC
        </h3>

        <div className="grid grid-cols-2 gap-2">
          <button
            type="button"
            onClick={() => setMode("series")}
            className={`vl-button !py-2 !text-xs ${
              mode === "series" ? "vl-button-primary" : "vl-button-soft"
            }`}
          >
            Seri
          </button>
          <button
            type="button"
            onClick={() => setMode("parallel")}
            className={`vl-button !py-2 !text-xs ${
              mode === "parallel" ? "vl-button-primary" : "vl-button-soft"
            }`}
          >
            Paralel
          </button>
        </div>

        <div>
          <label className="flex justify-between text-xs font-bold text-[#24474d]">
            <span>Tegangan Sumber (V)</span>
            <span className="font-mono text-[#2c7e6d]">{voltage} V</span>
          </label>
          <input
            type="range"
            min={3}
            max={24}
            value={voltage}
            onChange={(e) => setVoltage(Number(e.target.value))}
            className="mt-1 w-full accent-[#2c7e6d]"
          />
        </div>

        <div>
          <label className="flex justify-between text-xs font-bold text-[#24474d]">
            <span>Resistor 1 (R₁)</span>
            <span className="font-mono text-[#2c7e6d]">{r1} Ω</span>
          </label>
          <input
            type="range"
            min={50}
            max={500}
            step={10}
            value={r1}
            onChange={(e) => setR1(Number(e.target.value))}
            className="mt-1 w-full accent-[#2c7e6d]"
          />
        </div>

        <div>
          <label className="flex justify-between text-xs font-bold text-[#24474d]">
            <span>Resistor 2 (R₂)</span>
            <span className="font-mono text-[#2c7e6d]">{r2} Ω</span>
          </label>
          <input
            type="range"
            min={50}
            max={500}
            step={10}
            value={r2}
            onChange={(e) => setR2(Number(e.target.value))}
            className="mt-1 w-full accent-[#2c7e6d]"
          />
        </div>

        <button
          type="button"
          onClick={() => setClosed((prev) => !prev)}
          className={`vl-button w-full !py-2.5 !text-xs ${
            closed ? "vl-button-primary" : "vl-button-outline"
          }`}
        >
          {closed ? "Buka Sakelar" : "Tutup Sakelar"}
        </button>
      </div>
    </div>
  );
}

function ChemistryBeakerSim() {
  const [vinegarMl, setVinegarMl] = useState(40);
  const [sodaGrams, setSodaGrams] = useState(3);
  const [reacting, setReacting] = useState(false);

  // CH3COOH (~0.83 M in household vinegar) + NaHCO3 (Mr = 84 g/mol) -> CO2 (24 L/mol at RTP)
  const stoich = useMemo(() => {
    const molAcid = (vinegarMl / 1000) * 0.83;
    const molBase = sodaGrams / 84;
    const limiting =
      molAcid < molBase
        ? "Asam Asetat (Cuka)"
        : molBase < molAcid
          ? "Natrium Bikarbonat (Soda Kue)"
          : "Setara (Habis Bersamaan)";
    const molCo2 = Math.min(molAcid, molBase);
    const co2Liters = molCo2 * 24;
    return { molAcid, molBase, limiting, co2Liters };
  }, [vinegarMl, sodaGrams]);

  return (
    <div className="grid gap-5 lg:grid-cols-[1.4fr_1fr]">
      <div className="flex flex-col items-center justify-center rounded-2xl border border-white/80 bg-[#0f2930] p-6 text-white">
        <div className="relative flex h-48 w-36 flex-col justify-end overflow-hidden rounded-b-3xl border-2 border-t-0 border-[#bce4d6]/60 bg-white/5">
          <div
            className="w-full bg-gradient-to-t from-[#2c7e6d]/80 to-[#7cd6ad]/50 transition-all duration-500"
            style={{ height: `${Math.min(85, 20 + vinegarMl * 0.6)}%` }}
          />
          {reacting && (
            <div className="pointer-events-none absolute inset-0 flex items-center justify-center">
              <span className="animate-bounce rounded-full bg-[#bce4d6]/90 px-3 py-1 font-mono text-xs font-bold text-[#102c32]">
                CO₂ ↑ {stoich.co2Liters.toFixed(2)} L
              </span>
            </div>
          )}
        </div>
        <p className="mt-4 text-center font-mono text-xs text-[#bce4d6]">
          CH₃COOH(aq) + NaHCO₃(s) → CH₃COONa(aq) + H₂O(l) + CO₂(g)
        </p>
      </div>

      <div className="space-y-4 rounded-2xl border border-white/85 bg-white/75 p-5">
        <h3 className="font-[var(--vl-font-display)] text-lg font-semibold text-[#132a2e]">
          Reaksi Asam–Basa Beaker 3D
        </h3>

        <div>
          <label className="flex justify-between text-xs font-bold text-[#24474d]">
            <span>Volume Cuka (CH₃COOH)</span>
            <span className="font-mono text-[#2c7e6d]">{vinegarMl} mL</span>
          </label>
          <input
            type="range"
            min={10}
            max={100}
            step={5}
            value={vinegarMl}
            onChange={(e) => {
              setVinegarMl(Number(e.target.value));
              setReacting(false);
            }}
            className="mt-1 w-full accent-[#2c7e6d]"
          />
        </div>

        <div>
          <label className="flex justify-between text-xs font-bold text-[#24474d]">
            <span>Massa Soda Kue (NaHCO₃)</span>
            <span className="font-mono text-[#2c7e6d]">{sodaGrams} g</span>
          </label>
          <input
            type="range"
            min={1}
            max={10}
            step={0.5}
            value={sodaGrams}
            onChange={(e) => {
              setSodaGrams(Number(e.target.value));
              setReacting(false);
            }}
            className="mt-1 w-full accent-[#2c7e6d]"
          />
        </div>

        <div className="space-y-1.5 rounded-xl bg-[#e7f1ed] p-3 text-xs">
          <div className="flex justify-between">
            <span className="text-[#5a7475]">Pereaksi Pembatas:</span>
            <strong className="text-[#132a2e]">{stoich.limiting}</strong>
          </div>
          <div className="flex justify-between">
            <span className="text-[#5a7475]">Estimasi Gas CO₂:</span>
            <strong className="font-mono text-[#2c7e6d]">
              {stoich.co2Liters.toFixed(3)} Liter
            </strong>
          </div>
        </div>

        <button
          type="button"
          onClick={() => setReacting((prev) => !prev)}
          className="vl-button vl-button-primary w-full !py-2.5 !text-xs"
        >
          <Play className="size-3.5" />
          {reacting ? "Hentikan Reaksi" : "Mulai Reaksi"}
        </button>
      </div>
    </div>
  );
}

function BiologyMicroscopeSim() {
  const [specimen, setSpecimen] = useState<"elodea" | "cheek">("elodea");
  const [magnification, setMagnification] = useState<40 | 100 | 400>(100);
  const [stain, setStain] = useState<"natural" | "methylene" | "iodine">("natural");
  const [focus, setFocus] = useState(75);

  const blurPx = Math.abs(75 - focus) * 0.14;
  const scale = magnification === 40 ? 0.8 : magnification === 100 ? 1.15 : 1.55;

  const tintColor =
    stain === "methylene"
      ? "rgba(44, 102, 180, 0.35)"
      : stain === "iodine"
        ? "rgba(176, 118, 28, 0.32)"
        : "transparent";

  return (
    <div className="grid gap-5 lg:grid-cols-[1.4fr_1fr]">
      <div className="flex flex-col items-center justify-center rounded-2xl border border-white/80 bg-[#0f2930] p-6">
        <div
          className="relative flex size-56 items-center justify-center overflow-hidden rounded-full border-4 border-[#bce4d6]/50 bg-[#e7f1ed] shadow-inner transition-all"
          style={{ filter: `blur(${blurPx.toFixed(1)}px)` }}
        >
          <div
            className="absolute inset-0 pointer-events-none"
            style={{ backgroundColor: tintColor }}
          />
          <div
            className="flex flex-wrap items-center justify-center gap-2 p-4 transition-transform duration-300"
            style={{ transform: `scale(${scale})` }}
          >
            {specimen === "elodea" ? (
              Array.from({ length: 4 }).map((_, idx) => (
                <div
                  key={idx}
                  className="relative h-14 w-20 rounded-md border-2 border-[#1d5d50] bg-[#bce4d6]/60 p-1.5"
                >
                  <span className="absolute top-1.5 left-2 size-2.5 rounded-full bg-[#2c7e6d]" />
                  <span className="absolute right-2 bottom-1.5 size-2.5 rounded-full bg-[#2c7e6d]" />
                  <span className="absolute top-4 right-4 size-3.5 rounded-full bg-[#24474d]/75" />
                </div>
              ))
            ) : (
              <div className="relative flex size-28 items-center justify-center rounded-[44%_56%_52%_48%] border-2 border-[#5a7475] bg-[#f1e6d3]/75">
                <div
                  className="size-7 rounded-full transition-colors"
                  style={{
                    backgroundColor:
                      stain === "methylene" ? "#1d4e89" : "#5a7475",
                  }}
                />
              </div>
            )}
          </div>
        </div>
        <div className="mt-3 font-mono text-xs text-[#bce4d6]">
          {specimen === "elodea" ? "Sel Tumbuhan (Elodea)" : "Sel Hewan (Epitel Pipi)"} ·{" "}
          {magnification}×
        </div>
      </div>

      <div className="space-y-4 rounded-2xl border border-white/85 bg-white/75 p-5">
        <h3 className="font-[var(--vl-font-display)] text-lg font-semibold text-[#132a2e]">
          Kontrol Mikroskop Optik
        </h3>

        <div>
          <label className="mb-1 block text-xs font-bold text-[#24474d]">
            Preparat Biologis
          </label>
          <select
            value={specimen}
            onChange={(e) => setSpecimen(e.target.value as "elodea" | "cheek")}
            className="vl-glass-input w-full px-3 py-2 text-xs font-semibold"
          >
            <option value="elodea">Sel Tumbuhan (Daun Elodea)</option>
            <option value="cheek">Sel Hewan (Epitel Pipi)</option>
          </select>
        </div>

        <div>
          <label className="mb-1 block text-xs font-bold text-[#24474d]">
            Perbesaran Total
          </label>
          <div className="grid grid-cols-3 gap-2">
            {([40, 100, 400] as const).map((mag) => (
              <button
                key={mag}
                type="button"
                onClick={() => setMagnification(mag)}
                className={`vl-button !py-1.5 !text-xs ${
                  magnification === mag ? "vl-button-primary" : "vl-button-soft"
                }`}
              >
                {mag}×
              </button>
            ))}
          </div>
        </div>

        <div>
          <label className="mb-1 block text-xs font-bold text-[#24474d]">
            Pewarnaan Preparat
          </label>
          <select
            value={stain}
            onChange={(e) =>
              setStain(e.target.value as "natural" | "methylene" | "iodine")
            }
            className="vl-glass-input w-full px-3 py-2 text-xs font-semibold"
          >
            <option value="natural">Alami (Tanpa Pewarna)</option>
            <option value="methylene">Metilen Biru (Kontras Nukleus)</option>
            <option value="iodine">Iodin / Lugol</option>
          </select>
        </div>

        <div>
          <label className="flex justify-between text-xs font-bold text-[#24474d]">
            <span>Fokus Mikrometer</span>
            <span className="font-mono text-[#2c7e6d]">{focus}%</span>
          </label>
          <input
            type="range"
            min={0}
            max={100}
            value={focus}
            onChange={(e) => setFocus(Number(e.target.value))}
            className="mt-1 w-full accent-[#2c7e6d]"
          />
        </div>
      </div>
    </div>
  );
}
