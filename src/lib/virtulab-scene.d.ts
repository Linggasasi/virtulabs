export interface LabSceneCallbacks {
  onSelect?: (name: string) => void;
  onReady?: () => void;
  onError?: (message: string) => void;
  onToast?: (message: string) => void;
}

export interface LabSceneInstance {
  resize: () => void;
  cameraAction: (action: string) => void;
  setPhysics?: (params: { speed: number; angle: number; gravity: number }) => void;
  animateProjectile?: (params: {
    speed: number;
    angle: number;
    gravity: number;
    time: number;
    range: number;
    height: number;
  }) => void;
  resetPhysics?: () => void;
  setChemistryMaterials?: (params: {
    vinegar: boolean;
    soda: boolean;
    volume: number;
    mass: number;
  }) => void;
  runChemistry?: (params: { gasMl: number; vinegar: number; soda: number }) => void;
  resetChemistry?: () => void;
  setCircuit?: (params: {
    on: boolean;
    type?: string;
    voltage?: number;
    r1?: number;
    r2?: number;
  }) => void;
  setBiology?: (params: {
    specimen: string;
    magnification: number;
    focus: number;
    staining: string;
  }) => void;
  runBiology?: (params: {
    specimen: string;
    magnification: number;
    focus: number;
    staining: string;
  }) => void;
  setNewton?: (params: {
    F: number;
    m: number;
    mu: number;
    acc: number;
    friction: number;
    animate: boolean;
  }) => void;
  setThermo?: (params: {
    c: number;
    m: number;
    Q: number;
    dT: number;
    finalT: number;
    heated: boolean;
  }) => void;
  setWaves?: (params: { f: number; lambda: number; amp: number }) => void;
  setPh?: (params: { ph: number; titrant: number; drop: boolean }) => void;
  setAtom?: (params: { z: number; shells: number[] }) => void;
  setOsmosis?: (params: { cellType: string; solution: string }) => void;
  setPhotosynthesis?: (params: {
    light: number;
    co2: number;
    lampColor: string;
    rate: number;
  }) => void;
  setDigestion?: (params: {
    enz: string;
    temp: number;
    ph: number;
    activity: number;
    denatured: boolean;
  }) => void;
  setCirculation?: (params: { bpm: number; o2: number; spo2: number }) => void;
  setMitosis?: (params: { phase: string; divType: string }) => void;
  setGenetics?: (params: { offspring: string[] }) => void;
}

export function createLabScene(
  container: HTMLElement,
  type: string,
  callbacks: LabSceneCallbacks,
): LabSceneInstance;
