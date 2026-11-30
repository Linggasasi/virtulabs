import Link from "next/link";
import { AppShell } from "@/components/AppShell";
import { VlLogo } from "@/components/VlLogo";
import { prisma } from "@/lib/prisma";
import { VIRTULAB_CATALOG } from "@/lib/virtulab-catalog";

export default async function VirtuLabCatalogPage() {
  let allLabs: { id: number; name: string; slug: string }[] = [];
  try {
    allLabs = await prisma.laboratory.findMany({
      orderBy: { id: "asc" },
      select: { id: true, name: true, slug: true },
    });
  } catch {
    allLabs = [];
  }

  const labs = Object.values(VIRTULAB_CATALOG);

  return (
    <AppShell
      title="Katalog Lab 3D"
      laboratories={allLabs.length > 0 ? allLabs : undefined}
    >
      <section className="vl-welcome-row">
        <div>
          <div className="vl-eyebrow">
            <span className="vl-eyebrow-line"></span> VIRTUAL SCIENCE LEARNING
          </div>
          <h1>
            Selamat datang di <span>VirtuLab.</span>
          </h1>
          <p className="vl-lead">
            Ruang praktikum digital untuk memahami sains melalui eksplorasi dan
            eksperimen.
          </p>
        </div>
        <div className="vl-welcome-art" aria-hidden="true">
          <div className="vl-orbit orbit-one"></div>
          <div className="vl-orbit orbit-two"></div>
          <div className="vl-art-core">
            <i className="vl-icon vl-icon-atom"></i>
          </div>
          <span className="vl-art-dot dot-a"></span>
          <span className="vl-art-dot dot-b"></span>
        </div>
      </section>

      <section className="vl-stat-grid" aria-label="Ringkasan pembelajaran">
        <article className="vl-stat-card">
          <span className="vl-stat-icon mint">
            <VlLogo variant="orbit" className="size-6" />
          </span>
          <div>
            <small>LABORATORIUM</small>
            <strong>{String(labs.length).padStart(2, "0")}</strong>
            <span>Ruang eksperimen tersedia</span>
          </div>
        </article>
        <article className="vl-stat-card">
          <span className="vl-stat-icon sand">
            <i className="vl-icon vl-icon-book" aria-hidden="true"></i>
          </span>
          <div>
            <small>MODUL PEMBELAJARAN</small>
            <strong>03</strong>
            <span>Materi teori dan praktik</span>
          </div>
        </article>
        <article className="vl-stat-card">
          <span className="vl-stat-icon blue">
            <i className="vl-icon vl-icon-cube" aria-hidden="true"></i>
          </span>
          <div>
            <small>MODE BELAJAR</small>
            <strong>2</strong>
            <span>Teori &amp; praktik interaktif</span>
          </div>
        </article>
      </section>

      <section className="vl-section-heading" id="learning-path">
        <div>
          <div className="vl-eyebrow">PILIH RUANG PRAKTIK</div>
          <h2>Jelajahi laboratorium</h2>
          <p>
            Pilih topik untuk mempelajari teori dan melakukan eksperimen
            virtual.
          </p>
        </div>
        <span className="vl-section-count">03 LABS</span>
      </section>

      <section className="vl-lab-grid">
        {labs.map((item) => (
          <article key={item.slug} className={`vl-lab-card lab-${item.slug}`}>
            <div className="vl-lab-card-top">
              <span className="vl-subject-pill">{item.subject}</span>
              <span className="vl-card-duration">
                <i className="vl-icon vl-icon-clock"></i>
                {item.duration}
              </span>
            </div>
            <div
              className={`vl-lab-illustration illustration-${item.slug}`}
              aria-hidden="true"
            >
              {item.slug === "physics" ? (
                <>
                  <div className="physics-platform"></div>
                  <div className="physics-launcher"></div>
                  <div className="physics-ball"></div>
                  <div className="physics-target"></div>
                </>
              ) : item.slug === "chemistry" ? (
                <>
                  <div className="chem-bottle bottle-left">
                    <span></span>
                  </div>
                  <div className="chem-beaker">
                    <span></span>
                  </div>
                  <div className="chem-bottle bottle-right">
                    <span></span>
                  </div>
                </>
              ) : item.slug === "biology" ? (
                <div className="bio-cell">
                  <span className="bio-nucleus"></span>
                  <span className="bio-org-a"></span>
                  <span className="bio-org-b"></span>
                </div>
              ) : (
                <div className="circuit-board">
                  <span className="circuit-line"></span>
                  <span className="circuit-resistor r-one"></span>
                  <span className="circuit-resistor r-two"></span>
                  <span className="circuit-bulb"></span>
                </div>
              )}
            </div>
            <div className="vl-lab-card-body">
              <div className="vl-card-kicker">{item.eyebrow}</div>
              <h3>{item.name}</h3>
              <p>{item.short}</p>
              <div className="vl-card-footer">
                <span className="vl-level">
                  <i className="vl-icon vl-icon-signal"></i>
                  {item.level}
                </span>
                <Link
                  href={`/virtulab/lab/${item.slug}`}
                  className="vl-arrow-link"
                >
                  Masuk lab <i className="vl-icon vl-icon-arrow"></i>
                </Link>
              </div>
            </div>
          </article>
        ))}
      </section>

      <section className="vl-how-panel">
        <div className="vl-how-copy">
          <div className="vl-eyebrow">LEARNING FLOW</div>
          <h2>Belajar dengan cara yang lebih nyata.</h2>
          <p>
            Setiap laboratorium dirancang dengan alur sederhana agar konsep yang
            dipelajari langsung terhubung dengan praktik.
          </p>
        </div>
        <div className="vl-flow-steps">
          <div className="vl-flow-step">
            <span>01</span>
            <strong>Pelajari teori</strong>
            <small>Pahami konsep, rumus, dan tujuan eksperimen.</small>
          </div>
          <i className="vl-icon vl-icon-arrow-right"></i>
          <div className="vl-flow-step">
            <span>02</span>
            <strong>Lakukan praktik</strong>
            <small>Atur alat dan parameter dalam ruang virtual.</small>
          </div>
          <i className="vl-icon vl-icon-arrow-right"></i>
          <div className="vl-flow-step">
            <span>03</span>
            <strong>Amati hasil</strong>
            <small>Bandingkan hasil dan tulis kesimpulan.</small>
          </div>
        </div>
      </section>
    </AppShell>
  );
}
