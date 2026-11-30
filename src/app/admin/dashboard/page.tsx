import Link from "next/link";
import { redirect } from "next/navigation";
import { auth } from "@/auth";
import { AdminLayoutShell } from "@/components/AdminLayoutShell";
import { prisma } from "@/lib/prisma";

export default async function AdminDashboardPage() {
  const session = await auth();
  if (!session?.user || session.user.role !== "admin") {
    redirect("/login");
  }

  const [
    studentsCount,
    administratorsCount,
    laboratories,
    materialsCount,
    experimentsCount,
    quizzesCount,
    completedExperimentsCount,
    recentStudents,
    allResults,
  ] = await Promise.all([
    prisma.user.count({ where: { role: "student" } }),
    prisma.user.count({ where: { role: "admin" } }),
    prisma.laboratory.findMany({
      orderBy: { name: "asc" },
      select: { id: true, name: true, slug: true },
    }),
    prisma.material.count(),
    prisma.experiment.count(),
    prisma.quiz.count(),
    prisma.experimentResult.count({ where: { status: "completed" } }),
    prisma.user.findMany({
      where: { role: "student" },
      orderBy: { createdAt: "desc" },
      take: 5,
      select: { id: true, name: true, email: true, createdAt: true },
    }),
    prisma.experimentResult.findMany({
      select: {
        status: true,
        experiment: { select: { laboratoryId: true } },
      },
    }),
  ]);

  const activityByLaboratory = laboratories.map((lab) => {
    const labAttempts = allResults.filter(
      (r) => r.experiment.laboratoryId === lab.id,
    );
    return {
      ...lab,
      attempts: labAttempts.length,
      completed: labAttempts.filter((r) => r.status === "completed").length,
    };
  });

  const statCards = [
    {
      label: "Siswa terdaftar",
      value: studentsCount,
      description: "Akun dengan role siswa",
      classes: "bg-blue-50 text-blue-700",
    },
    {
      label: "Administrator",
      value: administratorsCount,
      description: "Akun pengelola sistem",
      classes: "bg-slate-100 text-slate-700",
    },
    {
      label: "Laboratorium",
      value: laboratories.length,
      description: "Bidang pembelajaran tersedia",
      classes: "bg-emerald-50 text-emerald-700",
    },
    {
      label: "Materi",
      value: materialsCount,
      description: "Materi tersimpan di database",
      classes: "bg-violet-50 text-violet-700",
    },
    {
      label: "Eksperimen",
      value: experimentsCount,
      description: "Praktikum yang tersedia",
      classes: "bg-amber-50 text-amber-700",
    },
    {
      label: "Kuis",
      value: quizzesCount,
      description: "Evaluasi yang tersedia",
      classes: "bg-cyan-50 text-cyan-700",
    },
    {
      label: "Praktikum selesai",
      value: completedExperimentsCount,
      description: "Hasil berstatus selesai",
      classes: "bg-rose-50 text-rose-700",
    },
  ];

  return (
    <AdminLayoutShell title="Dashboard administrator">
      <section className="space-y-8">
        <div className="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
          <div>
            <p className="text-sm font-semibold text-blue-700">
              Ruang administrator
            </p>
            <h1 className="mt-2 text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">
              Ringkasan platform
            </h1>
            <p className="mt-2 text-sm text-slate-600">
              Pantau aktivitas laboratorium dan kelola konten pembelajaran.
            </p>
          </div>
          <Link
            href="/admin/users"
            className="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700"
          >
            Kelola pengguna <span aria-hidden="true">→</span>
          </Link>
        </div>

        <div className="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
          {statCards.map((card) => (
            <article
              key={card.label}
              className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-900/[0.02]"
            >
              <div className="flex items-start justify-between gap-4">
                <div>
                  <p className="text-sm font-medium text-slate-500">
                    {card.label}
                  </p>
                  <p className="mt-3 text-3xl font-semibold tracking-tight text-slate-950">
                    {card.value}
                  </p>
                  <p className="mt-1 text-xs text-slate-500">
                    {card.description}
                  </p>
                </div>
                <span
                  className={`flex size-10 items-center justify-center rounded-xl text-sm font-bold ${card.classes}`}
                >
                  ↗
                </span>
              </div>
            </article>
          ))}
        </div>

        <div className="grid gap-6 xl:grid-cols-2">
          <section className="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div className="border-b border-slate-100 px-5 py-4">
              <h2 className="font-semibold text-slate-950">
                Aktivitas laboratorium
              </h2>
              <p className="mt-1 text-xs text-slate-500">
                Jumlah hasil praktikum tersimpan, termasuk percobaan yang sedang
                berjalan.
              </p>
            </div>
            <div className="overflow-x-auto">
              <table className="w-full min-w-[480px] text-left text-sm">
                <thead className="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                  <tr>
                    <th scope="col" className="px-5 py-3">
                      Laboratorium
                    </th>
                    <th scope="col" className="px-5 py-3 text-right">
                      Aktivitas
                    </th>
                    <th scope="col" className="px-5 py-3 text-right">
                      Selesai
                    </th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100">
                  {activityByLaboratory.length === 0 ? (
                    <tr>
                      <td
                        colSpan={3}
                        className="px-5 py-8 text-center text-sm text-slate-500"
                      >
                        Belum ada data laboratorium.
                      </td>
                    </tr>
                  ) : (
                    activityByLaboratory.map((activity) => (
                      <tr key={activity.id}>
                        <td className="px-5 py-3">
                          <Link
                            href={`/laboratories/${activity.slug}`}
                            className="font-medium text-slate-800 hover:text-blue-700"
                          >
                            {activity.name}
                          </Link>
                        </td>
                        <td className="px-5 py-3 text-right tabular-nums text-slate-600">
                          {activity.attempts}
                        </td>
                        <td className="px-5 py-3 text-right tabular-nums text-emerald-700">
                          {activity.completed}
                        </td>
                      </tr>
                    ))
                  )}
                </tbody>
              </table>
            </div>
          </section>

          <section className="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div className="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-4">
              <div>
                <h2 className="font-semibold text-slate-950">Siswa terbaru</h2>
                <p className="mt-1 text-xs text-slate-500">
                  Akun yang baru terdaftar.
                </p>
              </div>
              <Link
                href="/admin/users"
                className="text-xs font-semibold text-blue-700 hover:text-blue-800"
              >
                Semua pengguna →
              </Link>
            </div>
            {recentStudents.length === 0 ? (
              <p className="px-5 py-8 text-center text-sm text-slate-500">
                Belum ada siswa terdaftar.
              </p>
            ) : (
              recentStudents.map((student) => (
                <div
                  key={student.id}
                  className="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-3 last:border-0"
                >
                  <div className="min-w-0">
                    <p className="truncate text-sm font-semibold text-slate-800">
                      {student.name}
                    </p>
                    <p className="truncate text-xs text-slate-500">
                      {student.email}
                    </p>
                  </div>
                  <time
                    dateTime={student.createdAt.toISOString().slice(0, 10)}
                    className="shrink-0 text-xs text-slate-500"
                  >
                    {new Intl.DateTimeFormat("id-ID", {
                      day: "2-digit",
                      month: "short",
                      year: "numeric",
                    }).format(student.createdAt)}
                  </time>
                </div>
              ))
            )}
          </section>
        </div>

        <section>
          <div className="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
              <h2 className="text-xl font-semibold tracking-tight text-slate-950">
                Kelola konten pembelajaran
              </h2>
              <p className="mt-1 text-sm text-slate-600">
                Kelola materi dan eksperimen yang ditampilkan kepada siswa.
              </p>
            </div>
          </div>
          <div className="mt-4 grid gap-4 sm:grid-cols-2">
            <Link
              href="/admin/materials"
              className="group rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-blue-300 hover:shadow-lg"
            >
              <p className="text-sm font-semibold text-blue-700">
                Materi pembelajaran
              </p>
              <p className="mt-2 text-2xl font-semibold text-slate-950">
                {materialsCount}
              </p>
              <span className="mt-3 inline-flex text-sm font-semibold text-slate-600 group-hover:text-blue-700">
                Buka pengelolaan materi →
              </span>
            </Link>
            <Link
              href="/admin/experiments"
              className="group rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-blue-300 hover:shadow-lg"
            >
              <p className="text-sm font-semibold text-blue-700">
                Panduan eksperimen
              </p>
              <p className="mt-2 text-2xl font-semibold text-slate-950">
                {experimentsCount}
              </p>
              <span className="mt-3 inline-flex text-sm font-semibold text-slate-600 group-hover:text-blue-700">
                Buka pengelolaan eksperimen →
              </span>
            </Link>
          </div>
        </section>
      </section>
    </AdminLayoutShell>
  );
}
