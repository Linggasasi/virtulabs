import { notFound } from "next/navigation";
import { AppShell } from "@/components/AppShell";
import { VirtuLabRoomClient } from "@/components/virtulab/VirtuLabRoomClient";
import { prisma } from "@/lib/prisma";
import {
  resolveSimulationMode,
  VIRTULAB_CATALOG,
  type VirtuLabConfig,
} from "@/lib/virtulab-catalog";

interface PageProps {
  params: Promise<{ slug: string }>;
  searchParams: Promise<{ material?: string; mode?: string }>;
}

export default async function VirtuLabRoomPage({
  params,
  searchParams,
}: PageProps) {
  const { slug } = await params;
  const query = await searchParams;

  const baseLab = VIRTULAB_CATALOG[slug];
  if (!baseLab) {
    notFound();
  }

  let lab: VirtuLabConfig = { ...baseLab, sim_mode: baseLab.slug };
  let activeLabSlug: string | undefined;
  let materialQuizId: number | null = null;
  let allLabs: { id: number; name: string; slug: string }[] = [];

  try {
    allLabs = await prisma.laboratory.findMany({
      orderBy: { id: "asc" },
      select: { id: true, name: true, slug: true },
    });

    const materialId = Number(query.material);
    if (Number.isInteger(materialId) && materialId > 0) {
      const material = await prisma.material.findUnique({
        where: { id: materialId },
        include: {
          laboratory: true,
          experiments: { orderBy: { id: "asc" } },
        },
      });

      if (material) {
        const experiment = material.experiments[0];
        activeLabSlug = material.laboratory.slug;

        const quiz = await prisma.quiz.findFirst({
          where: {
            laboratoryId: material.laboratoryId,
            title: `Kuis: ${material.title}`,
          },
          select: { id: true },
        });
        materialQuizId = quiz?.id ?? null;

        const paragraphs = material.content
          .split(/\r?\n\s*\r?\n/)
          .map((p) => p.trim())
          .filter(Boolean);

        const concepts =
          paragraphs.length > 0
            ? paragraphs.slice(0, 3).map((paragraph, index) => {
                const lines = paragraph.split(/\r?\n/);
                const heading = (lines[0] ?? "").trim();
                const title =
                  heading.length <= 64
                    ? heading.replace(/:$/, "")
                    : `Konsep ${String(index + 1).padStart(2, "0")}`;
                const body =
                  lines.length > 1 ? lines.slice(1).join(" ") : paragraph;
                return { title, body };
              })
            : lab.concepts;

        const steps = experiment?.instructions
          ? experiment.instructions
              .split(/\r?\n/)
              .map((line) => line.trim().replace(/^\d+\.\s*/, ""))
              .filter(Boolean)
          : lab.steps;

        lab = {
          ...lab,
          name: material.title,
          short: material.description || lab.short,
          subject: material.laboratory.name,
          eyebrow: `${material.laboratory.slug.toUpperCase()} LABORATORY`,
          theory: material.content,
          objective:
            experiment?.objectives || material.description || lab.objective,
          back_url: `/laboratories/${material.laboratory.slug}`,
          back_label: material.laboratory.name,
          sim_mode: resolveSimulationMode(
            material.title,
            experiment?.simulationType || lab.slug,
          ),
          concepts,
          steps,
        };
      }
    }
  } catch {
    // Fallback gracefully
  }

  return (
    <AppShell
      title={lab.name}
      activeLabSlug={activeLabSlug}
      laboratories={allLabs.length > 0 ? allLabs : undefined}
    >
      <VirtuLabRoomClient
        lab={lab}
        startInPractice={query.mode === "practice"}
        materialQuizId={materialQuizId}
      />
    </AppShell>
  );
}
