import { notFound } from "next/navigation";
import { AppShell } from "@/components/AppShell";
import { MaterialDetailClient } from "@/components/materials/MaterialDetailClient";
import { prisma } from "@/lib/prisma";

interface PageProps {
  params: Promise<{ id: string }>;
}

export default async function MaterialDetailPage({ params }: PageProps) {
  const { id } = await params;
  const materialId = Number(id);
  if (!Number.isInteger(materialId) || materialId <= 0) {
    notFound();
  }

  const [material, allLabs] = await Promise.all([
    prisma.material.findUnique({
      where: { id: materialId },
      include: {
        laboratory: true,
        experiments: { orderBy: { id: "asc" } },
      },
    }),
    prisma.laboratory.findMany({
      orderBy: { id: "asc" },
      select: { id: true, name: true, slug: true },
    }),
  ]);

  if (!material) {
    notFound();
  }

  const primaryExp = material.experiments[0];
  const simSlug =
    primaryExp?.simulationType ||
    (material.laboratory.slug === "fisika"
      ? "physics"
      : material.laboratory.slug === "kimia"
        ? "chemistry"
        : material.laboratory.slug === "biologi"
          ? "biology"
          : null);

  return (
    <AppShell
      title={material.title}
      activeLabSlug={material.laboratory.slug}
      laboratories={allLabs}
    >
      <MaterialDetailClient
        materialId={material.id}
        title={material.title}
        description={material.description}
        content={material.content}
        labName={material.laboratory.name}
        labSlug={material.laboratory.slug}
        simSlug={simSlug}
        experiments={material.experiments}
      />
    </AppShell>
  );
}
