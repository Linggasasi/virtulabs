"use client";

import Link from "next/link";
import { useEffect, useRef, useState } from "react";
import type { VirtuLabConfig } from "@/lib/virtulab-catalog";
import {
  createLabScene,
  type LabSceneInstance,
} from "@/lib/virtulab-scene";

interface ResultCard {
  label: string;
  value: string;
  note: string;
}

interface VirtuLabRoomClientProps {
  lab: VirtuLabConfig;
  startInPractice: boolean;
  materialQuizId: number | null;
}

export function VirtuLabRoomClient({
  lab,
  startInPractice,
  materialQuizId,
}: VirtuLabRoomClientProps) {
  const simMode = lab.sim_mode || lab.slug;
  const [mode, setMode] = useState<"theory" | "practice">(
    startInPractice ? "practice" : "theory",
  );
  const [sceneReady, setSceneReady] = useState(false);
  const [sceneError, setSceneError] = useState<string | null>(null);
  const [selectedObject, setSelectedObject] = useState(
    "Belum ada objek dipilih",
  );
  const [toastMsg, setToastMsg] = useState<string | null>(null);

  const [resultState, setResultState] = useState("Menunggu eksperimen");
  const [results, setResults] = useState<ResultCard[]>([
    {
      label: "STATUS",
      value: "Siap",
      note: "Atur parameter untuk memulai.",
    },
    {
      label: "DATA",
      value: "—",
      note: "Hasil akan muncul di sini.",
    },
    {
      label: "CATATAN",
      value: "0",
      note: "Eksperimen dijalankan.",
    },
  ]);

  // Worksheet state (persisted in localStorage just like virtulab.js)
  const [prediction, setPrediction] = useState("");
  const [conclusion, setConclusion] = useState("");
  const [worksheetStatus, setWorksheetStatus] = useState(
    "Catatan tersimpan lokal di browser.",
  );

  // Simulation parameter states across all 15 modes
  const [physicsSpeed, setPhysicsSpeed] = useState(18);
  const [physicsAngle, setPhysicsAngle] = useState(45);
  const [physicsGravity, setPhysicsGravity] = useState(9.81);

  const [newtonForce, setNewtonForce] = useState(25);
  const [newtonMass, setNewtonMass] = useState(4);
  const [newtonSurface, setNewtonSurface] = useState(0.25);

  const [thermoSubstance, setThermoSubstance] = useState(4184);
  const [thermoMass, setThermoMass] = useState(0.5);
  const [thermoHeat, setThermoHeat] = useState(40);

  const [waveFreq, setWaveFreq] = useState(2.0);
  const [waveLambda, setWaveLambda] = useState(1.5);
  const [waveAmp, setWaveAmp] = useState(0.35);

  const [vinegarVol, setVinegarVol] = useState(30);
  const [bakingSoda, setBakingSoda] = useState(1);
  const [vinegarAdded, setVinegarAdded] = useState(false);
  const [sodaAdded, setSodaAdded] = useState(false);

  const [phSolution, setPhSolution] = useState(3.2);
  const [phTitrant, setPhTitrant] = useState(0);

  const [atomElement, setAtomElement] = useState(6);
  const [atomMode, setAtomMode] = useState<"neutral" | "ion">("neutral");

  const [bioSpecimen, setBioSpecimen] = useState<"plant" | "animal">("plant");
  const [bioMag, setBioMag] = useState<40 | 100 | 400>(100);
  const [bioFocus, setBioFocus] = useState(75);
  const [bioStain, setBioStain] = useState<"natural" | "stained">("natural");

  const [osmosisCell, setOsmosisCell] = useState<"plant" | "animal">("plant");
  const [osmosisSolution, setOsmosisSolution] = useState<
    "hypotonic" | "isotonic" | "hypertonic"
  >("isotonic");

  const [photoLight, setPhotoLight] = useState(75);
  const [photoCo2, setPhotoCo2] = useState(1.0);
  const [photoColor, setPhotoColor] = useState<"white" | "red" | "green">(
    "white",
  );

  const [digestEnzyme, setDigestEnzyme] = useState<
    "amylase" | "pepsin" | "lipase"
  >("amylase");
  const [digestTemp, setDigestTemp] = useState(37);
  const [digestPh, setDigestPh] = useState(7.0);

  const [circBpm, setCircBpm] = useState(72);
  const [circOxygen, setCircOxygen] = useState(21);

  const [mitosisPhase, setMitosisPhase] = useState("prophase");
  const [mitosisType, setMitosisType] = useState<"mitosis" | "meiosis">(
    "mitosis",
  );

  const [genParent1, setGenParent1] = useState("Aa");
  const [genParent2, setGenParent2] = useState("Aa");

  const [circuitVoltage, setCircuitVoltage] = useState(9);
  const [resistorOne, setResistorOne] = useState(100);
  const [resistorTwo, setResistorTwo] = useState(220);
  const [circuitType, setCircuitType] = useState<"series" | "parallel">(
    "series",
  );
  const [circuitOn, setCircuitOn] = useState(false);

  const viewportRef = useRef<HTMLDivElement | null>(null);
  const sceneRef = useRef<LabSceneInstance | null>(null);
  const mitosisTimerRef = useRef<ReturnType<typeof setInterval> | null>(null);

  const showToast = (msg: string) => {
    setToastMsg(msg);
    setTimeout(() => setToastMsg(null), 2800);
  };

  // Load saved worksheet
  useEffect(() => {
    try {
      const saved = JSON.parse(
        localStorage.getItem(`virtulab:worksheet:${simMode}`) || "{}",
      );
      if (saved.prediction) setPrediction(saved.prediction);
      if (saved.conclusion) setConclusion(saved.conclusion);
      if (saved.savedAt) {
        setWorksheetStatus(`Catatan terakhir disimpan ${saved.savedAt}.`);
      }
    } catch {
      // Ignore malformed local data
    }
  }, [simMode]);

  // Initialize Three.js WebGL scene
  useEffect(() => {
    const container = viewportRef.current;
    if (!container) return;

    // Clear previous canvas if any
    container.querySelectorAll("canvas").forEach((c) => c.remove());

    try {
      const instance = createLabScene(container, simMode, {
        onSelect: (name) => setSelectedObject(`Objek dipilih: ${name}`),
        onReady: () => setSceneReady(true),
        onError: (msg) => setSceneError(msg),
        onToast: (msg) => showToast(msg),
      });
      sceneRef.current = instance;
    } catch {
      setSceneError(
        "Browser tidak mendukung WebGL. Coba gunakan Microsoft Edge atau Chrome versi terbaru.",
      );
    }

    return () => {
      if (mitosisTimerRef.current) {
        clearInterval(mitosisTimerRef.current);
      }
      container.querySelectorAll("canvas").forEach((c) => c.remove());
      sceneRef.current = null;
    };
  }, [simMode]);

  // Resize scene when switching to practice mode
  useEffect(() => {
    if (mode === "practice") {
      const timer = setTimeout(() => sceneRef.current?.resize(), 80);
      return () => clearTimeout(timer);
    }
  }, [mode]);

  // Sync scene parameters reactively
  useEffect(() => {
    const s = sceneRef.current;
    if (!s) return;

    if (simMode === "physics") {
      s.setPhysics?.({
        speed: physicsSpeed,
        angle: physicsAngle,
        gravity: physicsGravity,
      });
    } else if (simMode === "chemistry") {
      s.setChemistryMaterials?.({
        vinegar: vinegarAdded,
        soda: sodaAdded,
        volume: vinegarVol,
        mass: bakingSoda,
      });
    } else if (simMode === "electrical") {
      s.setCircuit?.({
        on: circuitOn,
        type: circuitType,
        voltage: circuitVoltage,
        r1: resistorOne,
        r2: resistorTwo,
      });
    } else if (simMode === "biology") {
      s.setBiology?.({
        specimen: bioSpecimen,
        magnification: bioMag,
        focus: bioFocus,
        staining: bioStain,
      });
    } else if (simMode === "newton") {
      const friction = newtonSurface * newtonMass * 9.81;
      const netF = Math.max(0, newtonForce - friction);
      const acc = netF / newtonMass;
      s.setNewton?.({
        F: newtonForce,
        m: newtonMass,
        mu: newtonSurface,
        acc,
        friction,
        animate: false,
      });
    } else if (simMode === "thermo") {
      const Q = thermoHeat * 1000;
      const dT = Q / (thermoMass * thermoSubstance);
      s.setThermo?.({
        c: thermoSubstance,
        m: thermoMass,
        Q,
        dT,
        finalT: 25 + dT,
        heated: false,
      });
    } else if (simMode === "waves") {
      s.setWaves?.({ f: waveFreq, lambda: waveLambda, amp: waveAmp });
    } else if (simMode === "ph") {
      const ph = Math.min(
        13.6,
        Math.max(1.0, phSolution + (phTitrant / 50) * (13.2 - phSolution) * 0.85),
      );
      s.setPh?.({ ph, titrant: phTitrant, drop: phTitrant > 0 });
    } else if (simMode === "atom") {
      const map: Record<number, { shells: number[]; ion: number[] }> = {
        1: { shells: [1], ion: [2] },
        6: { shells: [2, 4], ion: [2, 4] },
        8: { shells: [2, 6], ion: [2, 8] },
        11: { shells: [2, 8, 1], ion: [2, 8] },
        17: { shells: [2, 8, 7], ion: [2, 8, 8] },
      };
      const entry = map[atomElement] || map[6];
      s.setAtom?.({
        z: atomElement,
        shells: atomMode === "ion" ? entry.ion : entry.shells,
      });
    } else if (simMode === "osmosis") {
      s.setOsmosis?.({ cellType: osmosisCell, solution: osmosisSolution });
    } else if (simMode === "photosynthesis") {
      const factor =
        photoColor === "green" ? 0.25 : photoColor === "red" ? 1.15 : 1.0;
      const rate = Math.round((photoLight / 100) * photoCo2 * factor * 42);
      s.setPhotosynthesis?.({
        light: photoLight,
        co2: photoCo2,
        lampColor: photoColor,
        rate,
      });
    } else if (simMode === "digestion") {
      const optPh =
        digestEnzyme === "pepsin" ? 2.0 : digestEnzyme === "lipase" ? 8.0 : 7.0;
      const denatured = digestTemp >= 55;
      const tempScore = denatured
        ? 0
        : Math.max(0.1, 1 - Math.abs(digestTemp - 37) / 35);
      const phScore = Math.max(0.05, 1 - Math.abs(digestPh - optPh) / 4.5);
      const activity = Math.round(tempScore * phScore * 100);
      s.setDigestion?.({
        enz: digestEnzyme,
        temp: digestTemp,
        ph: digestPh,
        activity,
        denatured,
      });
    } else if (simMode === "circulation") {
      const spo2 = Math.min(100, Math.round(78 + (circOxygen / 21) * 20));
      s.setCirculation?.({ bpm: circBpm, o2: circOxygen, spo2 });
    } else if (simMode === "mitosis") {
      s.setMitosis?.({ phase: mitosisPhase, divType: mitosisType });
    } else if (simMode === "genetics") {
      const offspring: string[] = [];
      genParent1.split("").forEach((a1) =>
        genParent2.split("").forEach((a2) => {
          const sorted = [a1, a2].sort().join("");
          offspring.push(sorted === "aA" ? "Aa" : sorted);
        }),
      );
      s.setGenetics?.({ offspring });
    }
  }, [
    sceneReady,
    simMode,
    physicsSpeed,
    physicsAngle,
    physicsGravity,
    vinegarAdded,
    sodaAdded,
    vinegarVol,
    bakingSoda,
    circuitOn,
    circuitType,
    circuitVoltage,
    resistorOne,
    resistorTwo,
    bioSpecimen,
    bioMag,
    bioFocus,
    bioStain,
    newtonForce,
    newtonMass,
    newtonSurface,
    thermoSubstance,
    thermoMass,
    thermoHeat,
    waveFreq,
    waveLambda,
    waveAmp,
    phSolution,
    phTitrant,
    atomElement,
    atomMode,
    osmosisCell,
    osmosisSolution,
    photoLight,
    photoCo2,
    photoColor,
    digestEnzyme,
    digestTemp,
    digestPh,
    circBpm,
    circOxygen,
    mitosisPhase,
    mitosisType,
    genParent1,
    genParent2,
  ]);

  const handleSaveWorksheet = () => {
    const now = new Date().toLocaleString("id-ID", {
      dateStyle: "medium",
      timeStyle: "short",
    });
    localStorage.setItem(
      `virtulab:worksheet:${simMode}`,
      JSON.stringify({ prediction, conclusion, savedAt: now }),
    );
    setWorksheetStatus(`Tersimpan pada ${now}.`);
    showToast("Catatan eksperimen berhasil disimpan di browser ini.");
  };

  return (
    <div className="vl-lab-page" data-lab={simMode} id="virtulabLab">
      <div className="vl-lab-heading">
        <div>
          <Link className="vl-back-link" href={lab.back_url || "/virtulab"}>
            <i className="vl-icon vl-icon-arrow-left"></i>{" "}
            {lab.back_label || "Semua laboratorium"}
          </Link>
          <div className="vl-eyebrow">
            <span className="vl-eyebrow-line"></span>
            {lab.eyebrow}
          </div>
          <h1>{lab.name}</h1>
          <p className="vl-lead">{lab.short}</p>
        </div>
        <div className="vl-lab-meta">
          <span>
            <i className="vl-icon vl-icon-clock"></i>
            {lab.duration}
          </span>
          <span>
            <i className="vl-icon vl-icon-signal"></i>
            {lab.level}
          </span>
        </div>
      </div>

      <div className="vl-mode-tabs" role="tablist" aria-label="Mode pembelajaran">
        <button
          type="button"
          className={`vl-mode-tab ${mode === "theory" ? "is-active" : ""}`}
          onClick={() => setMode("theory")}
          role="tab"
          aria-selected={mode === "theory"}
        >
          <i className="vl-icon vl-icon-book"></i>
          <span>
            <strong>01 · TEORI</strong>
            <small>Pelajari konsep dasar</small>
          </span>
        </button>
        <div className="vl-tab-connector"></div>
        <button
          type="button"
          className={`vl-mode-tab ${mode === "practice" ? "is-active" : ""}`}
          onClick={() => setMode("practice")}
          role="tab"
          aria-selected={mode === "practice"}
        >
          <i className="vl-icon vl-icon-lab"></i>
          <span>
            <strong>02 · PRAKTIK</strong>
            <small>Lakukan eksperimen</small>
          </span>
        </button>
      </div>

      <section
        className={`vl-mode-panel ${mode === "theory" ? "is-active" : ""}`}
        hidden={mode !== "theory"}
        role="tabpanel"
      >
        <div className="vl-theory-layout">
          <article className="vl-theory-main">
            <div className="vl-content-kicker">PENGANTAR MATERI</div>
            <h2>Memahami {lab.name.toLowerCase()}</h2>
            <p className="vl-theory-intro whitespace-pre-line">{lab.theory}</p>
            <div className="vl-objective-box">
              <span className="vl-objective-icon">
                <i className="vl-icon vl-icon-target"></i>
              </span>
              <div>
                <strong>Tujuan pembelajaran</strong>
                <p>{lab.objective}</p>
              </div>
            </div>
            <h3>Konsep penting</h3>
            <div className="vl-concept-list">
              {lab.concepts.map((concept, index) => (
                <div key={index} className="vl-concept-item">
                  <span className="vl-concept-number">
                    0{index + 1}
                  </span>
                  <div>
                    <strong>{concept.title}</strong>
                    <p>{concept.body}</p>
                  </div>
                </div>
              ))}
            </div>
          </article>

          <aside className="vl-theory-aside">
            <div className="vl-formula-card">
              <div className="vl-aside-heading">
                <span className="vl-aside-icon">
                  <i className="vl-icon vl-icon-function"></i>
                </span>
                <span>
                  <strong>Rumus &amp; persamaan</strong>
                  <small>Referensi eksperimen</small>
                </span>
              </div>
              {lab.formulas.map((formula, idx) => (
                <div key={idx} className="vl-formula-row">
                  <small>{formula.label}</small>
                  <strong>{formula.value}</strong>
                </div>
              ))}
            </div>

            <div className="vl-info-card">
              <i className="vl-icon vl-icon-lightbulb"></i>
              <div>
                <strong>Siap untuk praktik?</strong>
                <p>
                  Setelah memahami konsep, lanjutkan ke ruang praktik untuk
                  mencoba eksperimen secara langsung.
                </p>
                <button
                  type="button"
                  onClick={() => setMode("practice")}
                  className="vl-button vl-button-primary vl-full"
                >
                  Masuk ruang praktik{" "}
                  <i className="vl-icon vl-icon-arrow-right"></i>
                </button>
              </div>
            </div>
          </aside>
        </div>
      </section>

      <section
        className={`vl-mode-panel ${mode === "practice" ? "is-active" : ""}`}
        hidden={mode !== "practice"}
        role="tabpanel"
      >
        <div className="vl-practice-intro">
          <div>
            <div className="vl-content-kicker">VIRTUAL EXPERIMENT ROOM</div>
            <h2>Ruang praktik {lab.subject.toLowerCase()}</h2>
            <p>
              Interaksikan peralatan, ubah parameter, lalu jalankan eksperimen
              untuk mengamati hasilnya.
            </p>
          </div>
          <span className="vl-practice-status">
            <i></i> SIMULASI SIAP
          </span>
        </div>

        <div className="vl-practice-layout">
          <section className="vl-scene-card">
            <div className="vl-scene-toolbar">
              <div>
                <span className="vl-scene-live-dot"></span>
                <strong>WORKBENCH · {simMode.toUpperCase()}</strong>
              </div>
              <div className="vl-scene-tools">
                <button
                  type="button"
                  onClick={() => sceneRef.current?.cameraAction("reset")}
                  title="Reset kamera"
                >
                  <i className="vl-icon vl-icon-focus"></i>
                </button>
                <button
                  type="button"
                  onClick={() => sceneRef.current?.cameraAction("zoom-in")}
                  title="Perbesar"
                >
                  <i className="vl-icon vl-icon-plus"></i>
                </button>
                <button
                  type="button"
                  onClick={() => sceneRef.current?.cameraAction("zoom-out")}
                  title="Perkecil"
                >
                  <i className="vl-icon vl-icon-minus"></i>
                </button>
              </div>
            </div>

            <div
              className="vl-scene-viewport"
              ref={viewportRef}
              id="vlSceneViewport"
              data-lab={simMode}
            >
              <div
                className={`vl-scene-loading ${sceneReady && !sceneError ? "is-hidden" : ""}`}
              >
                {sceneError ? (
                  <>
                    <strong>3D tidak dapat dimuat</strong>
                    <small>{sceneError}</small>
                  </>
                ) : (
                  <>
                    <span className="vl-loader"></span>
                    <strong>Menyiapkan ruang praktik</strong>
                    <small>Memuat peralatan laboratorium semi-3D…</small>
                  </>
                )}
              </div>
              <div className="vl-scene-hint">
                <i className="vl-icon vl-icon-mouse"></i> Semi-3D Interaktif ·
                Klik alat atau bahan untuk berinteraksi
              </div>
              <div className="vl-scene-label">
                {lab.subject.toUpperCase()} · SEMI-3D WORKBENCH
              </div>
            </div>

            <div className="vl-scene-caption">
              <span>
                <i className="vl-icon vl-icon-info"></i> Simulasi laboratorium
                realistis interaktif
              </span>
              <span>{selectedObject}</span>
            </div>
          </section>

          <aside className="vl-control-card">
            <div className="vl-control-head">
              <span className="vl-control-icon">
                <i className="vl-icon vl-icon-sliders"></i>
              </span>
              <div>
                <strong>Panel eksperimen</strong>
                <small>Atur variabel percobaan</small>
              </div>
            </div>

            {simMode === "physics" && (
              <>
                <div className="vl-control-group">
                  <label htmlFor="physicsSpeed">
                    Kecepatan awal <output>{physicsSpeed} m/s</output>
                  </label>
                  <input
                    id="physicsSpeed"
                    type="range"
                    min={5}
                    max={30}
                    step={1}
                    value={physicsSpeed}
                    onChange={(e) => setPhysicsSpeed(Number(e.target.value))}
                  />
                  <div className="vl-range-labels">
                    <span>5 m/s</span>
                    <span>30 m/s</span>
                  </div>
                </div>
                <div className="vl-control-group">
                  <label htmlFor="physicsAngle">
                    Sudut elevasi <output>{physicsAngle}°</output>
                  </label>
                  <input
                    id="physicsAngle"
                    type="range"
                    min={10}
                    max={80}
                    step={1}
                    value={physicsAngle}
                    onChange={(e) => setPhysicsAngle(Number(e.target.value))}
                  />
                  <div className="vl-range-labels">
                    <span>10°</span>
                    <span>80°</span>
                  </div>
                </div>
                <div className="vl-control-group">
                  <label htmlFor="physicsGravity">Gravitasi</label>
                  <select
                    id="physicsGravity"
                    value={physicsGravity}
                    onChange={(e) => setPhysicsGravity(Number(e.target.value))}
                  >
                    <option value={9.81}>Bumi · 9,81 m/s²</option>
                    <option value={1.62}>Bulan · 1,62 m/s²</option>
                    <option value={3.71}>Mars · 3,71 m/s²</option>
                  </select>
                </div>
                <div className="vl-equipment-tip">
                  <i className="vl-icon vl-icon-hand"></i>
                  <p>
                    <strong>Interaksi alat</strong>Klik peluncur untuk memilih,
                    lalu atur kecepatan dan sudut melalui panel ini.
                  </p>
                </div>
                <button
                  type="button"
                  className="vl-button vl-button-primary vl-full"
                  onClick={() => {
                    const rad = (physicsAngle * Math.PI) / 180;
                    const time =
                      (2 * physicsSpeed * Math.sin(rad)) / physicsGravity;
                    const range =
                      (physicsSpeed * physicsSpeed * Math.sin(2 * rad)) /
                      physicsGravity;
                    const height =
                      (physicsSpeed * physicsSpeed * Math.sin(rad) ** 2) /
                      (2 * physicsGravity);
                    sceneRef.current?.animateProjectile?.({
                      speed: physicsSpeed,
                      angle: physicsAngle,
                      gravity: physicsGravity,
                      time,
                      range,
                      height,
                    });
                    setResults([
                      {
                        label: "JARAK HORIZONTAL",
                        value: `${range.toFixed(2)} m`,
                        note: "Jarak saat proyektil kembali ke ketinggian awal.",
                      },
                      {
                        label: "TINGGI MAKSIMUM",
                        value: `${height.toFixed(2)} m`,
                        note: "Ketinggian tertinggi dari titik peluncuran.",
                      },
                      {
                        label: "WAKTU TOTAL",
                        value: `${time.toFixed(2)} s`,
                        note: "Waktu hingga proyektil kembali ke ketinggian awal.",
                      },
                    ]);
                    setResultState("Simulasi selesai");
                    showToast("Peluncuran berhasil dijalankan. Amati lintasan 3D.");
                  }}
                >
                  <i className="vl-icon vl-icon-play"></i> Jalankan peluncuran
                </button>
                <button
                  type="button"
                  className="vl-button vl-button-soft vl-full"
                  onClick={() => {
                    setPhysicsSpeed(18);
                    setPhysicsAngle(45);
                    setPhysicsGravity(9.81);
                    sceneRef.current?.resetPhysics?.();
                    setResults([
                      {
                        label: "STATUS",
                        value: "Siap",
                        note: "Parameter dikembalikan ke nilai awal.",
                      },
                      {
                        label: "DATA",
                        value: "—",
                        note: "Hasil akan muncul di sini.",
                      },
                      {
                        label: "CATATAN",
                        value: "0",
                        note: "Eksperimen direset.",
                      },
                    ]);
                    setResultState("Percobaan direset");
                    showToast("Parameter peluncuran dikembalikan ke awal.");
                  }}
                >
                  Reset percobaan
                </button>
              </>
            )}

            {simMode === "chemistry" && (
              <>
                <div className="vl-control-group">
                  <label htmlFor="vinegarVolume">
                    Volume cuka <output>{vinegarVol} mL</output>
                  </label>
                  <input
                    id="vinegarVolume"
                    type="range"
                    min={10}
                    max={100}
                    step={5}
                    value={vinegarVol}
                    onChange={(e) => setVinegarVol(Number(e.target.value))}
                  />
                  <div className="vl-range-labels">
                    <span>10 mL</span>
                    <span>100 mL</span>
                  </div>
                </div>
                <div className="vl-control-group">
                  <label htmlFor="bakingSoda">
                    Massa soda kue <output>{bakingSoda} g</output>
                  </label>
                  <input
                    id="bakingSoda"
                    type="range"
                    min={0.5}
                    max={8}
                    step={0.5}
                    value={bakingSoda}
                    onChange={(e) => setBakingSoda(Number(e.target.value))}
                  />
                  <div className="vl-range-labels">
                    <span>0,5 g</span>
                    <span>8 g</span>
                  </div>
                </div>
                <div className="vl-material-actions">
                  <span className="vl-material-label">TAMBAHKAN BAHAN</span>
                  <div>
                    <button
                      type="button"
                      id="addVinegar"
                      className="vl-material-button"
                      onClick={() => {
                        setVinegarAdded(true);
                        showToast("Larutan cuka ditambahkan ke beaker.");
                      }}
                    >
                      <span className="vl-material-swatch vinegar-swatch"></span>
                      <span>
                        <strong>Cuka</strong>
                        <small>Tuang ke beaker</small>
                      </span>
                      <i className="vl-icon vl-icon-plus"></i>
                    </button>
                    <button
                      type="button"
                      id="addSoda"
                      className="vl-material-button"
                      onClick={() => {
                        setSodaAdded(true);
                        showToast("Soda kue ditambahkan ke beaker.");
                      }}
                    >
                      <span className="vl-material-swatch soda-swatch"></span>
                      <span>
                        <strong>Soda kue</strong>
                        <small>Tambahkan serbuk</small>
                      </span>
                      <i className="vl-icon vl-icon-plus"></i>
                    </button>
                  </div>
                </div>
                <button
                  type="button"
                  className="vl-button vl-button-primary vl-full"
                  onClick={() => {
                    if (!vinegarAdded || !sodaAdded) {
                      showToast("Tambahkan cuka dan soda kue terlebih dahulu.");
                      return;
                    }
                    const acidMoles = 0.83 * (vinegarVol / 1000);
                    const baseMoles = bakingSoda / 84.0066;
                    const co2Moles = Math.min(acidMoles, baseMoles);
                    const gasMl = co2Moles * 24.0 * 1000;
                    sceneRef.current?.runChemistry?.({
                      gasMl,
                      vinegar: vinegarVol,
                      soda: bakingSoda,
                    });
                    setResults([
                      {
                        label: "PEREAKSI PEMBATAS",
                        value:
                          acidMoles < baseMoles
                            ? "Asam asetat"
                            : "Natrium bikarbonat",
                        note: "Berdasarkan pendekatan jumlah mol 1:1.",
                      },
                      {
                        label: "ESTIMASI CO₂",
                        value: `${gasMl.toFixed(0)} mL`,
                        note: "Perkiraan volume gas pada kondisi ruang asumsi.",
                      },
                      {
                        label: "STATUS REAKSI",
                        value: "Berlangsung",
                        note: "Visualisasi gelembung ditampilkan di beaker.",
                      },
                    ]);
                    setResultState("Reaksi disimulasikan");
                    showToast(
                      "Reaksi dimulai. Perhatikan pembentukan gelembung.",
                    );
                  }}
                >
                  <i className="vl-icon vl-icon-flask"></i> Mulai reaksi
                </button>
                <button
                  type="button"
                  className="vl-button vl-button-soft vl-full"
                  onClick={() => {
                    setVinegarAdded(false);
                    setSodaAdded(false);
                    sceneRef.current?.resetChemistry?.();
                    setResults([
                      {
                        label: "STATUS",
                        value: "Siap",
                        note: "Beaker telah dibersihkan.",
                      },
                      {
                        label: "BAHAN",
                        value: "0",
                        note: "Belum ada bahan ditambahkan.",
                      },
                      {
                        label: "PENGAMATAN",
                        value: "—",
                        note: "Mulai eksperimen baru.",
                      },
                    ]);
                    setResultState("Menunggu eksperimen");
                  }}
                >
                  Bersihkan beaker
                </button>
              </>
            )}

            {simMode === "electrical" && (
              <>
                <div className="vl-control-group">
                  <label htmlFor="circuitVoltage">
                    Tegangan sumber <output>{circuitVoltage} V</output>
                  </label>
                  <input
                    id="circuitVoltage"
                    type="range"
                    min={3}
                    max={24}
                    step={1}
                    value={circuitVoltage}
                    onChange={(e) => setCircuitVoltage(Number(e.target.value))}
                  />
                  <div className="vl-range-labels">
                    <span>3 V</span>
                    <span>24 V</span>
                  </div>
                </div>
                <div className="vl-control-group">
                  <label htmlFor="resistorOne">
                    Resistor R1 <output>{resistorOne} Ω</output>
                  </label>
                  <input
                    id="resistorOne"
                    type="range"
                    min={10}
                    max={1000}
                    step={10}
                    value={resistorOne}
                    onChange={(e) => setResistorOne(Number(e.target.value))}
                  />
                </div>
                <div className="vl-control-group">
                  <label htmlFor="resistorTwo">
                    Resistor R2 <output>{resistorTwo} Ω</output>
                  </label>
                  <input
                    id="resistorTwo"
                    type="range"
                    min={10}
                    max={1000}
                    step={10}
                    value={resistorTwo}
                    onChange={(e) => setResistorTwo(Number(e.target.value))}
                  />
                </div>
                <div className="vl-control-group">
                  <label>Konfigurasi rangkaian</label>
                  <div className="vl-segmented">
                    <button
                      type="button"
                      className={circuitType === "series" ? "is-active" : ""}
                      onClick={() => {
                        setCircuitType("series");
                        setCircuitOn(false);
                      }}
                    >
                      Seri
                    </button>
                    <button
                      type="button"
                      className={circuitType === "parallel" ? "is-active" : ""}
                      onClick={() => {
                        setCircuitType("parallel");
                        setCircuitOn(false);
                      }}
                    >
                      Paralel
                    </button>
                  </div>
                </div>
                <div className="vl-equipment-tip">
                  <i className="vl-icon vl-icon-hand"></i>
                  <p>
                    <strong>Interaksi alat</strong>Klik resistor pada papan
                    untuk memilih dan fokus ke slider nilainya.
                  </p>
                </div>
                <button
                  type="button"
                  className="vl-button vl-button-primary vl-full"
                  onClick={() => {
                    const nextOn = !circuitOn;
                    setCircuitOn(nextOn);
                    const total =
                      circuitType === "series"
                        ? resistorOne + resistorTwo
                        : (resistorOne * resistorTwo) /
                          (resistorOne + resistorTwo);
                    const current = circuitVoltage / total;
                    const power = circuitVoltage * current;
                    setResults([
                      {
                        label: "HAMBATAN TOTAL",
                        value: `${total.toFixed(2)} Ω`,
                        note: `Konfigurasi ${circuitType === "series" ? "seri" : "paralel"}.`,
                      },
                      {
                        label: "ARUS TOTAL",
                        value: `${nextOn ? current.toFixed(3) : "0.000"} A`,
                        note: "Arus berdasarkan Hukum Ohm.",
                      },
                      {
                        label: "DAYA TOTAL",
                        value: `${nextOn ? power.toFixed(2) : "0.00"} W`,
                        note: "Daya sumber pada kondisi simulasi.",
                      },
                    ]);
                    setResultState(
                      nextOn
                        ? "Sakelar tertutup · arus mengalir"
                        : "Sakelar terbuka",
                    );
                    showToast(
                      nextOn
                        ? "Sirkuit aktif. Amati aliran elektron dan lampu."
                        : "Sirkuit dimatikan.",
                    );
                  }}
                >
                  <i className="vl-icon vl-icon-power"></i>{" "}
                  {circuitOn ? "Buka sakelar" : "Tutup sakelar"}
                </button>
                <button
                  type="button"
                  className="vl-button vl-button-soft vl-full"
                  onClick={() => {
                    setCircuitOn(false);
                    setCircuitType("series");
                    setCircuitVoltage(9);
                    setResistorOne(100);
                    setResistorTwo(220);
                    setResults([
                      {
                        label: "STATUS",
                        value: "Terbuka",
                        note: "Sakelar belum diaktifkan.",
                      },
                      {
                        label: "ARUS",
                        value: "0 A",
                        note: "Tidak ada arus mengalir.",
                      },
                      {
                        label: "DAYA",
                        value: "0 W",
                        note: "Sumber belum menyalurkan daya.",
                      },
                    ]);
                    setResultState("Rangkaian direset");
                  }}
                >
                  Reset rangkaian
                </button>
              </>
            )}

            {simMode === "biology" && (
              <>
                <div className="vl-control-group">
                  <label htmlFor="bioSpecimen">Preparat mikroskop</label>
                  <select
                    id="bioSpecimen"
                    value={bioSpecimen}
                    onChange={(e) =>
                      setBioSpecimen(e.target.value as "plant" | "animal")
                    }
                  >
                    <option value="plant">Sel Tumbuhan (Elodea)</option>
                    <option value="animal">Sel Hewan (Epitel Pipi)</option>
                  </select>
                </div>
                <div className="vl-control-group">
                  <label>Perbesaran total</label>
                  <div
                    className="vl-segmented"
                    style={{ gridTemplateColumns: "repeat(3, minmax(0, 1fr))" }}
                  >
                    {([40, 100, 400] as const).map((m) => (
                      <button
                        key={m}
                        type="button"
                        className={bioMag === m ? "is-active" : ""}
                        onClick={() => setBioMag(m)}
                      >
                        {m}×
                      </button>
                    ))}
                  </div>
                </div>
                <div className="vl-control-group">
                  <label htmlFor="bioFocus">
                    Fokus mikrometer <output>{bioFocus}%</output>
                  </label>
                  <input
                    id="bioFocus"
                    type="range"
                    min={0}
                    max={100}
                    step={1}
                    value={bioFocus}
                    onChange={(e) => setBioFocus(Number(e.target.value))}
                  />
                  <div className="vl-range-labels">
                    <span>Kabur</span>
                    <span>Tajam (75%)</span>
                    <span>Lewat fokus</span>
                  </div>
                </div>
                <div className="vl-control-group">
                  <label>Pewarnaan preparat</label>
                  <div className="vl-segmented">
                    <button
                      type="button"
                      className={bioStain === "natural" ? "is-active" : ""}
                      onClick={() => setBioStain("natural")}
                    >
                      Alami
                    </button>
                    <button
                      type="button"
                      className={bioStain === "stained" ? "is-active" : ""}
                      onClick={() => setBioStain("stained")}
                    >
                      Metilen Biru
                    </button>
                  </div>
                </div>
                <div className="vl-equipment-tip">
                  <i className="vl-icon vl-icon-hand"></i>
                  <p>
                    <strong>Interaksi alat</strong>Putar lensa objektif atau
                    geser fokus mikrometer untuk melihat organel sel dengan
                    tajam.
                  </p>
                </div>
                <button
                  type="button"
                  className="vl-button vl-button-primary vl-full"
                  onClick={() => {
                    const sharpness = Math.abs(bioFocus - 75);
                    const organelleNote =
                      sharpness > 25
                        ? "Bayangan kabur (atur fokus ke ~75%)"
                        : bioSpecimen === "plant"
                          ? bioMag === 40
                            ? "Dinding sel & jaringan daun"
                            : bioMag === 100
                              ? "Dinding sel, vakuola, kloroplas"
                              : bioStain === "stained"
                                ? "Nukleus (biru), dinding sel, kloroplas, vakuola"
                                : "Dinding sel, kloroplas hijau, vakuola sentral"
                          : bioMag === 40
                            ? "Lapisan sel epitel pipi"
                            : bioMag === 100
                              ? bioStain === "stained"
                                ? "Membran sel, sitoplasma, nukleus jelas"
                                : "Membran sel & sitoplasma pucat"
                              : bioStain === "stained"
                                ? "Nukleus biru tua, membran sel, mitokondria"
                                : "Membran sel, nukleus samar, sitoplasma";
                    setResults([
                      {
                        label: "JENIS PREPARAT",
                        value:
                          bioSpecimen === "plant"
                            ? "Sel Tumbuhan"
                            : "Sel Hewan",
                        note:
                          bioSpecimen === "plant"
                            ? "Memiliki dinding sel kaku & kloroplas."
                            : "Membran sel fleksibel tanpa dinding sel.",
                      },
                      {
                        label: "PERBESARAN TOTAL",
                        value: `${bioMag}×`,
                        note: `Okuler 10× × Objektif ${bioMag / 10}×`,
                      },
                      {
                        label: "ORGANEL TERLIHAT",
                        value:
                          sharpness <= 25
                            ? bioMag >= 400
                              ? "Detail Tinggi"
                              : "Struktur Dasar"
                            : "Kabur",
                        note: organelleNote,
                      },
                    ]);
                    setResultState(
                      sharpness <= 10 ? "Fokus tajam" : "Menyesuaikan fokus",
                    );
                    showToast(
                      `Pengamatan ${bioSpecimen === "plant" ? "Sel Tumbuhan" : "Sel Hewan"} pada perbesaran total ${bioMag}×.`,
                    );
                  }}
                >
                  <i className="vl-icon vl-icon-play"></i> Amati preparat
                </button>
                <button
                  type="button"
                  className="vl-button vl-button-soft vl-full"
                  onClick={() => {
                    setBioSpecimen("plant");
                    setBioMag(100);
                    setBioFocus(75);
                    setBioStain("natural");
                    showToast("Pengamatan mikroskop dikembalikan ke setelan awal.");
                  }}
                >
                  Reset pengamatan
                </button>
              </>
            )}

            {simMode === "newton" && (
              <>
                <div className="vl-control-group">
                  <label>
                    Gaya dorong (F) <output>{newtonForce} N</output>
                  </label>
                  <input
                    type="range"
                    min={5}
                    max={60}
                    step={1}
                    value={newtonForce}
                    onChange={(e) => setNewtonForce(Number(e.target.value))}
                  />
                </div>
                <div className="vl-control-group">
                  <label>
                    Massa balok (m) <output>{newtonMass} kg</output>
                  </label>
                  <input
                    type="range"
                    min={1}
                    max={10}
                    step={0.5}
                    value={newtonMass}
                    onChange={(e) => setNewtonMass(Number(e.target.value))}
                  />
                </div>
                <div className="vl-control-group">
                  <label>Permukaan lintasan (μ)</label>
                  <select
                    value={newtonSurface}
                    onChange={(e) => setNewtonSurface(Number(e.target.value))}
                  >
                    <option value={0.05}>Es Licin · μ = 0,05</option>
                    <option value={0.25}>Kayu Halus · μ = 0,25</option>
                    <option value={0.55}>Karet Kasar · μ = 0,55</option>
                  </select>
                </div>
                <button
                  type="button"
                  className="vl-button vl-button-primary vl-full"
                  onClick={() => {
                    const friction = newtonSurface * newtonMass * 9.81;
                    const netF = Math.max(0, newtonForce - friction);
                    const acc = netF / newtonMass;
                    sceneRef.current?.setNewton?.({
                      F: newtonForce,
                      m: newtonMass,
                      mu: newtonSurface,
                      acc,
                      friction,
                      animate: true,
                    });
                    setResults([
                      {
                        label: "GAYA GESEK (f)",
                        value: `${friction.toFixed(2)} N`,
                        note: `f = μ × m × g (μ = ${newtonSurface}).`,
                      },
                      {
                        label: "RESULTAN GAYA (ΣF)",
                        value: `${netF.toFixed(2)} N`,
                        note:
                          netF > 0
                            ? "Gaya dorong melampaui gesekan."
                            : "Gaya dorong belum cukup.",
                      },
                      {
                        label: "PERCEPATAN (a)",
                        value: `${acc.toFixed(2)} m/s²`,
                        note:
                          acc > 0
                            ? "Balok bergerak dipercepat (GLBB)."
                            : "Balok tetap diam.",
                      },
                    ]);
                    setResultState(
                      acc > 0 ? "Balok meluncur" : "Tertahan gaya gesek",
                    );
                    showToast(
                      acc > 0
                        ? `Balok meluncur dengan percepatan ${acc.toFixed(2)} m/s².`
                        : "Gaya dorong masih lebih kecil dari gaya gesek!",
                    );
                  }}
                >
                  <i className="vl-icon vl-icon-play"></i> Dorong balok
                </button>
              </>
            )}

            {simMode === "thermo" && (
              <>
                <div className="vl-control-group">
                  <label>Jenis zat cair</label>
                  <select
                    value={thermoSubstance}
                    onChange={(e) => setThermoSubstance(Number(e.target.value))}
                  >
                    <option value={4184}>Air (c = 4.184 J/kg°C)</option>
                    <option value={2440}>Etanol (c = 2.440 J/kg°C)</option>
                    <option value={2000}>Minyak (c = 2.000 J/kg°C)</option>
                  </select>
                </div>
                <div className="vl-control-group">
                  <label>
                    Massa zat (m) <output>{thermoMass} kg</output>
                  </label>
                  <input
                    type="range"
                    min={0.2}
                    max={1.0}
                    step={0.1}
                    value={thermoMass}
                    onChange={(e) => setThermoMass(Number(e.target.value))}
                  />
                </div>
                <div className="vl-control-group">
                  <label>
                    Energi kalor (Q) <output>{thermoHeat} kJ</output>
                  </label>
                  <input
                    type="range"
                    min={10}
                    max={120}
                    step={5}
                    value={thermoHeat}
                    onChange={(e) => setThermoHeat(Number(e.target.value))}
                  />
                </div>
                <button
                  type="button"
                  className="vl-button vl-button-primary vl-full"
                  onClick={() => {
                    const Q = thermoHeat * 1000;
                    const dT = Q / (thermoMass * thermoSubstance);
                    const finalT = 25 + dT;
                    sceneRef.current?.setThermo?.({
                      c: thermoSubstance,
                      m: thermoMass,
                      Q,
                      dT,
                      finalT,
                      heated: true,
                    });
                    setResults([
                      {
                        label: "KENAIKAN SUHU (ΔT)",
                        value: `+${dT.toFixed(1)} °C`,
                        note: "ΔT = Q / (m × c).",
                      },
                      {
                        label: "SUHU AKHIR",
                        value: `${finalT.toFixed(1)} °C`,
                        note: "Dari suhu awal ruang 25,0 °C.",
                      },
                      {
                        label: "KALOR JENIS (c)",
                        value: `${thermoSubstance} J/kg°C`,
                        note: "Makin kecil kalor jenis, makin cepat panas.",
                      },
                    ]);
                    setResultState("Pemanasan aktif");
                    showToast(`Suhu zat naik menjadi ${finalT.toFixed(1)} °C.`);
                  }}
                >
                  <i className="vl-icon vl-icon-play"></i> Panaskan zat
                </button>
              </>
            )}

            {simMode === "waves" && (
              <>
                <div className="vl-control-group">
                  <label>
                    Frekuensi (f) <output>{waveFreq.toFixed(1)} Hz</output>
                  </label>
                  <input
                    type="range"
                    min={0.5}
                    max={5.0}
                    step={0.5}
                    value={waveFreq}
                    onChange={(e) => setWaveFreq(Number(e.target.value))}
                  />
                </div>
                <div className="vl-control-group">
                  <label>
                    Panjang gelombang (λ){" "}
                    <output>{waveLambda.toFixed(2)} m</output>
                  </label>
                  <input
                    type="range"
                    min={0.5}
                    max={3.0}
                    step={0.25}
                    value={waveLambda}
                    onChange={(e) => setWaveLambda(Number(e.target.value))}
                  />
                </div>
                <div className="vl-control-group">
                  <label>
                    Amplitudo (A) <output>{waveAmp.toFixed(2)} m</output>
                  </label>
                  <input
                    type="range"
                    min={0.1}
                    max={0.6}
                    step={0.05}
                    value={waveAmp}
                    onChange={(e) => setWaveAmp(Number(e.target.value))}
                  />
                </div>
                <button
                  type="button"
                  className="vl-button vl-button-primary vl-full"
                  onClick={() => {
                    const v = waveFreq * waveLambda;
                    const T = 1 / waveFreq;
                    setResults([
                      {
                        label: "CEPAT RAMBAT (v)",
                        value: `${v.toFixed(2)} m/s`,
                        note: "v = λ × f.",
                      },
                      {
                        label: "PERIODE (T)",
                        value: `${T.toFixed(2)} s`,
                        note: "T = 1 / f.",
                      },
                      {
                        label: "AMPLITUDO (A)",
                        value: `${waveAmp.toFixed(2)} m`,
                        note: "Simpangan maksimum gelombang.",
                      },
                    ]);
                    setResultState("Gelombang aktif");
                    showToast(
                      `Cepat rambat gelombang terukur ${v.toFixed(2)} m/s.`,
                    );
                  }}
                >
                  <i className="vl-icon vl-icon-play"></i> Ukur gelombang
                </button>
              </>
            )}

            {simMode === "ph" && (
              <>
                <div className="vl-control-group">
                  <label>Larutan uji (25 mL)</label>
                  <select
                    value={phSolution}
                    onChange={(e) => setPhSolution(Number(e.target.value))}
                  >
                    <option value={1.5}>HCl 0,03 M (Asam Kuat)</option>
                    <option value={3.2}>CH₃COOH 0,1 M (Asam Lemah)</option>
                    <option value={7.0}>Air Murni (Netral)</option>
                    <option value={10.8}>NH₃ 0,1 M (Basa Lemah)</option>
                    <option value={13.0}>NaOH 0,1 M (Basa Kuat)</option>
                  </select>
                </div>
                <div className="vl-control-group">
                  <label>
                    Tetesan titran NaOH <output>{phTitrant} mL</output>
                  </label>
                  <input
                    type="range"
                    min={0}
                    max={50}
                    step={2}
                    value={phTitrant}
                    onChange={(e) => setPhTitrant(Number(e.target.value))}
                  />
                </div>
                <button
                  type="button"
                  className="vl-button vl-button-primary vl-full"
                  onClick={() => {
                    const ph = Math.min(
                      13.6,
                      Math.max(
                        1.0,
                        phSolution + (phTitrant / 50) * (13.2 - phSolution) * 0.85,
                      ),
                    );
                    const nature =
                      ph < 6.6 ? "Asam" : ph > 7.4 ? "Basa" : "Netral";
                    setResults([
                      {
                        label: "NILAI pH",
                        value: ph.toFixed(2),
                        note: "Indikator universal terukur.",
                      },
                      {
                        label: "SIFAT LARUTAN",
                        value: nature,
                        note: `Larutan bersifat ${nature.toLowerCase()}.`,
                      },
                      {
                        label: "TITRAN NaOH",
                        value: `${phTitrant} mL`,
                        note: "Penambahan basa menaikkan pH.",
                      },
                    ]);
                    setResultState("pH terukur");
                    showToast(`pH larutan terukur ${ph.toFixed(2)} (${nature}).`);
                  }}
                >
                  <i className="vl-icon vl-icon-flask"></i> Ukur pH &amp; warna
                </button>
              </>
            )}

            {simMode === "atom" && (
              <>
                <div className="vl-control-group">
                  <label>Pilih unsur kimia</label>
                  <select
                    value={atomElement}
                    onChange={(e) => setAtomElement(Number(e.target.value))}
                  >
                    <option value={1}>Hidrogen (₁H · 1 e⁻)</option>
                    <option value={6}>Karbon (₆C · 6 e⁻)</option>
                    <option value={8}>Oksigen (₈O · 8 e⁻)</option>
                    <option value={11}>Natrium (₁₁Na · 11 e⁻)</option>
                    <option value={17}>Klorin (₁₇Cl · 17 e⁻)</option>
                  </select>
                </div>
                <div className="vl-control-group">
                  <label>Mode kestabilan</label>
                  <div className="vl-segmented">
                    <button
                      type="button"
                      className={atomMode === "neutral" ? "is-active" : ""}
                      onClick={() => setAtomMode("neutral")}
                    >
                      Atom Netral
                    </button>
                    <button
                      type="button"
                      className={atomMode === "ion" ? "is-active" : ""}
                      onClick={() => setAtomMode("ion")}
                    >
                      Bentuk Ion
                    </button>
                  </div>
                </div>
                <button
                  type="button"
                  className="vl-button vl-button-primary vl-full"
                  onClick={() => {
                    showToast("Konfigurasi elektron atom diperbarui.");
                  }}
                >
                  <i className="vl-icon vl-icon-play"></i> Analisis konfigurasi
                </button>
              </>
            )}

            {simMode === "osmosis" && (
              <>
                <div className="vl-control-group">
                  <label>Jenis sel uji</label>
                  <div className="vl-segmented">
                    <button
                      type="button"
                      className={osmosisCell === "plant" ? "is-active" : ""}
                      onClick={() => setOsmosisCell("plant")}
                    >
                      Sel Tumbuhan
                    </button>
                    <button
                      type="button"
                      className={osmosisCell === "animal" ? "is-active" : ""}
                      onClick={() => setOsmosisCell("animal")}
                    >
                      Sel Hewan
                    </button>
                  </div>
                </div>
                <div className="vl-control-group">
                  <label>Konsentrasi larutan luar</label>
                  <select
                    value={osmosisSolution}
                    onChange={(e) =>
                      setOsmosisSolution(
                        e.target.value as
                          | "hypotonic"
                          | "isotonic"
                          | "hypertonic",
                      )
                    }
                  >
                    <option value="hypotonic">Hipotonik (0,05 M · Encer)</option>
                    <option value="isotonic">Isotonik (0,30 M · Seimbang)</option>
                    <option value="hypertonic">
                      Hipertonik (0,80 M · Pekat)
                    </option>
                  </select>
                </div>
                <button
                  type="button"
                  className="vl-button vl-button-primary vl-full"
                  onClick={() => {
                    const flow =
                      osmosisSolution === "hypotonic"
                        ? "Air masuk ke sel"
                        : osmosisSolution === "hypertonic"
                          ? "Air keluar dari sel"
                          : "Setimbang";
                    const cond =
                      osmosisSolution === "hypotonic"
                        ? osmosisCell === "plant"
                          ? "Turgid (Mengembang)"
                          : "Lisis / Membengkak"
                        : osmosisSolution === "hypertonic"
                          ? osmosisCell === "plant"
                            ? "Plasmolisis (Mengkerut)"
                            : "Krenasi (Mengkerut)"
                          : "Normal (Stabil)";
                    setResults([
                      {
                        label: "ARAH OSMOSIS AIR",
                        value: flow,
                        note: "Air bergerak dari encer ke pekat.",
                      },
                      {
                        label: "KONDISI SEL",
                        value: cond,
                        note:
                          osmosisCell === "plant"
                            ? "Dinding sel mencegah pecah."
                            : "Sel hewan tanpa dinding sel.",
                      },
                      {
                        label: "JENIS TRANSPOR",
                        value: "Transpor Pasif",
                        note: "Tidak memerlukan energi ATP.",
                      },
                    ]);
                    setResultState("Simulasi osmosis");
                    showToast(`${flow} → kondisi sel: ${cond}.`);
                  }}
                >
                  <i className="vl-icon vl-icon-play"></i> Jalankan osmosis
                </button>
              </>
            )}

            {simMode === "photosynthesis" && (
              <>
                <div className="vl-control-group">
                  <label>
                    Intensitas cahaya <output>{photoLight}%</output>
                  </label>
                  <input
                    type="range"
                    min={0}
                    max={100}
                    step={5}
                    value={photoLight}
                    onChange={(e) => setPhotoLight(Number(e.target.value))}
                  />
                </div>
                <div className="vl-control-group">
                  <label>Kadar CO₂ terlarut</label>
                  <select
                    value={photoCo2}
                    onChange={(e) => setPhotoCo2(Number(e.target.value))}
                  >
                    <option value={0.5}>Rendah (Air biasa)</option>
                    <option value={1.0}>Sedang (0,5% NaHCO₃)</option>
                    <option value={1.5}>Tinggi (1,5% NaHCO₃)</option>
                  </select>
                </div>
                <div className="vl-control-group">
                  <label>Spektrum lampu</label>
                  <div
                    className="vl-segmented"
                    style={{ gridTemplateColumns: "repeat(3, minmax(0, 1fr))" }}
                  >
                    {(["white", "red", "green"] as const).map((c) => (
                      <button
                        key={c}
                        type="button"
                        className={photoColor === c ? "is-active" : ""}
                        onClick={() => setPhotoColor(c)}
                      >
                        {c === "white"
                          ? "Putih"
                          : c === "red"
                            ? "Merah"
                            : "Hijau"}
                      </button>
                    ))}
                  </div>
                </div>
                <button
                  type="button"
                  className="vl-button vl-button-primary vl-full"
                  onClick={() => {
                    const factor =
                      photoColor === "green"
                        ? 0.25
                        : photoColor === "red"
                          ? 1.15
                          : 1.0;
                    const rate = Math.round(
                      (photoLight / 100) * photoCo2 * factor * 42,
                    );
                    setResults([
                      {
                        label: "LAJU FOTOSINTESIS",
                        value: `${rate} gelembung/mnt`,
                        note: "Sebanding dengan cahaya & CO₂.",
                      },
                      {
                        label: "PRODUKSI GAS O₂",
                        value:
                          rate > 25 ? "Tinggi" : rate > 5 ? "Sedang" : "Rendah",
                        note: "Oksigen dari fotolisis air.",
                      },
                      {
                        label: "FAKTOR PENENTU",
                        value: `Cahaya ${photoLight}%`,
                        note: `Spektrum ${photoColor}.`,
                      },
                    ]);
                    setResultState("Fotosintesis berlangsung");
                    showToast(
                      `Laju fotosintesis terukur ${rate} gelembung O₂ per menit.`,
                    );
                  }}
                >
                  <i className="vl-icon vl-icon-play"></i> Hitung gelembung O₂
                </button>
              </>
            )}

            {simMode === "digestion" && (
              <>
                <div className="vl-control-group">
                  <label>Enzim &amp; substrat uji</label>
                  <select
                    value={digestEnzyme}
                    onChange={(e) =>
                      setDigestEnzyme(
                        e.target.value as "amylase" | "pepsin" | "lipase",
                      )
                    }
                  >
                    <option value="amylase">
                      Amilase + Amilum (Mulut · pH 7)
                    </option>
                    <option value="pepsin">
                      Pepsin + Protein (Lambung · pH 2)
                    </option>
                    <option value="lipase">
                      Lipase + Lemak (Usus · pH 8)
                    </option>
                  </select>
                </div>
                <div className="vl-control-group">
                  <label>
                    Suhu penangas air <output>{digestTemp} °C</output>
                  </label>
                  <input
                    type="range"
                    min={15}
                    max={70}
                    step={1}
                    value={digestTemp}
                    onChange={(e) => setDigestTemp(Number(e.target.value))}
                  />
                </div>
                <div className="vl-control-group">
                  <label>
                    pH larutan <output>{digestPh.toFixed(1)}</output>
                  </label>
                  <input
                    type="range"
                    min={1.5}
                    max={9.0}
                    step={0.5}
                    value={digestPh}
                    onChange={(e) => setDigestPh(Number(e.target.value))}
                  />
                </div>
                <button
                  type="button"
                  className="vl-button vl-button-primary vl-full"
                  onClick={() => {
                    const denatured = digestTemp >= 55;
                    showToast(
                      denatured
                        ? "Suhu terlalu tinggi! Enzim mengalami denaturasi."
                        : "Uji aktivitas enzim dijalankan.",
                    );
                  }}
                >
                  <i className="vl-icon vl-icon-flask"></i> Jalankan uji enzim
                </button>
              </>
            )}

            {simMode === "circulation" && (
              <>
                <div className="vl-control-group">
                  <label>Kondisi aktivitas tubuh</label>
                  <div
                    className="vl-segmented"
                    style={{ gridTemplateColumns: "repeat(3, minmax(0, 1fr))" }}
                  >
                    {[
                      { label: "Istirahat", bpm: 72 },
                      { label: "Jalan", bpm: 105 },
                      { label: "Lari", bpm: 155 },
                    ].map((opt) => (
                      <button
                        key={opt.bpm}
                        type="button"
                        className={circBpm === opt.bpm ? "is-active" : ""}
                        onClick={() => setCircBpm(opt.bpm)}
                      >
                        {opt.label}
                      </button>
                    ))}
                  </div>
                </div>
                <div className="vl-control-group">
                  <label>
                    Kadar oksigen inspirasi <output>{circOxygen}%</output>
                  </label>
                  <input
                    type="range"
                    min={12}
                    max={30}
                    step={1}
                    value={circOxygen}
                    onChange={(e) => setCircOxygen(Number(e.target.value))}
                  />
                </div>
                <button
                  type="button"
                  className="vl-button vl-button-primary vl-full"
                  onClick={() => {
                    const co = (circBpm * 70) / 1000;
                    const spo2 = Math.min(
                      100,
                      Math.round(78 + (circOxygen / 21) * 20),
                    );
                    setResults([
                      {
                        label: "DETAK JANTUNG",
                        value: `${circBpm} BPM`,
                        note: "Frekuensi denyut jantung.",
                      },
                      {
                        label: "CURAH JANTUNG",
                        value: `${co.toFixed(2)} L/mnt`,
                        note: "Volume darah per menit.",
                      },
                      {
                        label: "SATURASI O₂ (SpO₂)",
                        value: `${spo2}%`,
                        note: "Pertukaran gas di alveolus.",
                      },
                    ]);
                    setResultState("Sirkulasi aktif");
                    showToast(
                      `Detak jantung ${circBpm} BPM · Curah jantung ${co.toFixed(2)} L/menit.`,
                    );
                  }}
                >
                  <i className="vl-icon vl-icon-play"></i> Ukur curah jantung
                </button>
              </>
            )}

            {simMode === "mitosis" && (
              <>
                <div className="vl-control-group">
                  <label>Fase pembelahan sel</label>
                  <select
                    value={mitosisPhase}
                    onChange={(e) => setMitosisPhase(e.target.value)}
                  >
                    <option value="prophase">
                      1. Profase (Kromosom memadat)
                    </option>
                    <option value="metaphase">
                      2. Metafase (Sejajar di ekuator)
                    </option>
                    <option value="anaphase">
                      3. Anafase (Kromatid ke kutub)
                    </option>
                    <option value="telophase">
                      4. Telofase (2 Sel anakan)
                    </option>
                  </select>
                </div>
                <div className="vl-control-group">
                  <label>Jenis pembelahan</label>
                  <div className="vl-segmented">
                    <button
                      type="button"
                      className={mitosisType === "mitosis" ? "is-active" : ""}
                      onClick={() => setMitosisType("mitosis")}
                    >
                      Mitosis (2n)
                    </button>
                    <button
                      type="button"
                      className={mitosisType === "meiosis" ? "is-active" : ""}
                      onClick={() => setMitosisType("meiosis")}
                    >
                      Meiosis (n)
                    </button>
                  </div>
                </div>
                <button
                  type="button"
                  className="vl-button vl-button-primary vl-full"
                  onClick={() => {
                    if (mitosisTimerRef.current) {
                      clearInterval(mitosisTimerRef.current);
                    }
                    const phases = [
                      "prophase",
                      "metaphase",
                      "anaphase",
                      "telophase",
                    ];
                    let idx = 0;
                    setMitosisPhase(phases[0]);
                    mitosisTimerRef.current = setInterval(() => {
                      idx = (idx + 1) % phases.length;
                      setMitosisPhase(phases[idx]);
                    }, 2200);
                    showToast("Memutar fase pembelahan sel secara otomatis.");
                  }}
                >
                  <i className="vl-icon vl-icon-play"></i> Putar fase otomatis
                </button>
              </>
            )}

            {simMode === "genetics" && (
              <>
                <div className="vl-control-group">
                  <label>Genotipe Induk 1 (P₁)</label>
                  <select
                    value={genParent1}
                    onChange={(e) => setGenParent1(e.target.value)}
                  >
                    <option value="AA">AA (Homozigot Dominan)</option>
                    <option value="Aa">Aa (Heterozigot)</option>
                    <option value="aa">aa (Homozigot Resesif)</option>
                  </select>
                </div>
                <div className="vl-control-group">
                  <label>Genotipe Induk 2 (P₂)</label>
                  <select
                    value={genParent2}
                    onChange={(e) => setGenParent2(e.target.value)}
                  >
                    <option value="AA">AA (Homozigot Dominan)</option>
                    <option value="Aa">Aa (Heterozigot)</option>
                    <option value="aa">aa (Homozigot Resesif)</option>
                  </select>
                </div>
                <button
                  type="button"
                  className="vl-button vl-button-primary vl-full"
                  onClick={() => {
                    const offspring: string[] = [];
                    genParent1.split("").forEach((a1) =>
                      genParent2.split("").forEach((a2) => {
                        const sorted = [a1, a2].sort().join("");
                        offspring.push(sorted === "aA" ? "Aa" : sorted);
                      }),
                    );
                    const domCount = offspring.filter((g) =>
                      g.includes("A"),
                    ).length;
                    const resCount = 4 - domCount;
                    setResults([
                      {
                        label: "KOMBINASI GENOTIPE",
                        value: offspring.join(" · "),
                        note: `Persilangan ${genParent1} × ${genParent2}.`,
                      },
                      {
                        label: "RASIO FENOTIPE",
                        value: `${domCount} Dominan : ${resCount} Resesif`,
                        note: "A_ = dominan (ungu), aa = resesif (kuning).",
                      },
                      {
                        label: "HUKUM MENDEL",
                        value: "Segregasi Bebas",
                        note: "Setiap alel berpisah bebas ke gamet.",
                      },
                    ]);
                    setResultState("Persilangan dihitung");
                    showToast(
                      `Hasil persilangan ${genParent1} × ${genParent2}: ${domCount} Dominan : ${resCount} Resesif.`,
                    );
                  }}
                >
                  <i className="vl-icon vl-icon-play"></i> Silangkan induk
                </button>
              </>
            )}

            <div className="vl-control-foot">
              <i className="vl-icon vl-icon-shield"></i> Simulasi edukatif ·
              Bukan pengganti praktikum fisik
            </div>

            <Link
              href={materialQuizId ? `/quizzes/${materialQuizId}` : "/quizzes"}
              className="vl-button vl-button-soft vl-full"
            >
              <i className="vl-icon vl-icon-book"></i>{" "}
              {materialQuizId ? "Kuis Materi Ini" : "Uji Pemahaman (Kuis)"}
            </Link>
          </aside>
        </div>

        <section className="vl-results-section">
          <div className="vl-results-heading">
            <div>
              <div className="vl-content-kicker">LIVE OBSERVATION</div>
              <h3>Hasil pengamatan</h3>
            </div>
            <span className="vl-results-updated">{resultState}</span>
          </div>
          <div className="vl-result-grid">
            {results.map((card, idx) => (
              <div key={idx} className="vl-result-card">
                <small>{card.label}</small>
                <strong>{card.value}</strong>
                <span>{card.note}</span>
              </div>
            ))}
          </div>
        </section>

        <section className="vl-worksheet">
          <div className="vl-worksheet-heading">
            <span className="vl-worksheet-icon">
              <i className="vl-icon vl-icon-notebook"></i>
            </span>
            <div>
              <h3>Lembar kerja eksperimen</h3>
              <p>
                Catat prediksi dan kesimpulan berdasarkan hasil pengamatan.
              </p>
            </div>
          </div>
          <div className="vl-worksheet-fields">
            <label>
              Prediksi awal
              <textarea
                rows={3}
                value={prediction}
                onChange={(e) => setPrediction(e.target.value)}
                placeholder="Apa yang kamu perkirakan akan terjadi jika variabel diubah?"
              />
            </label>
            <label>
              Kesimpulan
              <textarea
                rows={3}
                value={conclusion}
                onChange={(e) => setConclusion(e.target.value)}
                placeholder="Tuliskan hasil pengamatan dan kesimpulanmu setelah eksperimen."
              />
            </label>
          </div>
          <div className="vl-worksheet-actions">
            <span className="vl-save-status">{worksheetStatus}</span>
            <button
              type="button"
              onClick={handleSaveWorksheet}
              className="vl-button vl-button-outline"
            >
              <i className="vl-icon vl-icon-save"></i> Simpan catatan
            </button>
          </div>
        </section>

        <p className="vl-safety-note">
          <i className="vl-icon vl-icon-info"></i>
          {lab.safety}
        </p>
      </section>

      <div
        className={`vl-toast ${toastMsg ? "is-visible" : ""}`}
        role="status"
        aria-live="polite"
      >
        {toastMsg}
      </div>
    </div>
  );
}
