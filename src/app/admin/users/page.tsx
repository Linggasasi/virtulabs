"use client";

import Link from "next/link";
import { useSession } from "next-auth/react";
import { useEffect, useState } from "react";
import { AdminLayoutShell } from "@/components/AdminLayoutShell";

interface AdminUserItem {
  id: number;
  name: string;
  email: string;
  role: "admin" | "student";
  createdAt: string;
}

export default function AdminUsersPage() {
  const { data: session } = useSession();
  const currentUserId = session?.user?.id ? Number(session.user.id) : null;
  const [users, setUsers] = useState<AdminUserItem[]>([]);
  const [roleDrafts, setRoleDrafts] = useState<
    Record<number, "admin" | "student">
  >({});
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [message, setMessage] = useState<string | null>(null);

  useEffect(() => {
    let active = true;
    fetch("/api/admin/users")
      .then((res) => res.json().then((data) => ({ ok: res.ok, data })))
      .then(({ ok, data }) => {
        if (!active) return;
        if (ok) {
          const list: AdminUserItem[] = data.users ?? [];
          setUsers(list);
          const drafts: Record<number, "admin" | "student"> = {};
          list.forEach((u) => {
            drafts[u.id] = u.role;
          });
          setRoleDrafts(drafts);
        }
        setLoading(false);
      })
      .catch(() => {
        if (active) setLoading(false);
      });
    return () => {
      active = false;
    };
  }, []);

  async function handleSaveRole(userId: number) {
    setError(null);
    setMessage(null);
    const nextRole = roleDrafts[userId];
    const res = await fetch(`/api/admin/users/${userId}/role`, {
      method: "PATCH",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ role: nextRole }),
    });
    const data = await res.json();
    if (!res.ok) {
      setError(data.error || "Gagal memperbarui role pengguna.");
      return;
    }
    setUsers((prev) =>
      prev.map((u) => (u.id === userId ? { ...u, role: data.user.role } : u)),
    );
    setMessage(`Role ${data.user.name} diperbarui.`);
  }

  return (
    <AdminLayoutShell title="Kelola pengguna">
      <section>
        <div className="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
          <div>
            <p className="text-sm font-semibold text-emerald-700">
              Administrator
            </p>
            <h1 className="mt-2 text-3xl font-semibold tracking-tight text-slate-950">
              Kelola pengguna
            </h1>
            <p className="mt-2 text-sm text-slate-600">
              Periksa akun terdaftar dan atur role sesuai tanggung jawabnya.
            </p>
          </div>
          <Link
            href="/admin/dashboard"
            className="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-emerald-700"
          >
            <span aria-hidden="true">←</span> Kembali ke ringkasan
          </Link>
        </div>

        {error && (
          <div
            className="mt-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"
            role="alert"
          >
            {error}
          </div>
        )}
        {message && (
          <div
            className="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"
            role="status"
          >
            {message}
          </div>
        )}

        <div className="mt-7 overflow-hidden rounded-2xl border border-slate-200 bg-white">
          <div className="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-4 sm:px-6">
            <div>
              <h2 className="font-semibold text-slate-950">Akun pengguna</h2>
              <p className="mt-1 text-xs text-slate-500">
                Data pengguna aktual · {users.length} akun
              </p>
            </div>
          </div>

          {loading ? (
            <div className="px-6 py-12 text-center text-sm text-slate-500">
              Memuat daftar pengguna...
            </div>
          ) : users.length === 0 ? (
            <div className="px-6 py-12 text-center">
              <p className="text-sm font-semibold text-slate-800">
                Belum ada akun terdaftar
              </p>
              <p className="mt-1 text-sm text-slate-500">
                Akun siswa akan muncul di sini setelah mereka mendaftar.
              </p>
            </div>
          ) : (
            <div className="overflow-x-auto">
              <table className="w-full min-w-[720px] text-left text-sm">
                <thead className="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                  <tr>
                    <th scope="col" className="px-6 py-3">
                      Pengguna
                    </th>
                    <th scope="col" className="px-6 py-3">
                      Terdaftar
                    </th>
                    <th scope="col" className="px-6 py-3">
                      Role
                    </th>
                    <th scope="col" className="px-6 py-3 text-right">
                      Tindakan
                    </th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100">
                  {users.map((user) => (
                    <tr key={user.id}>
                      <td className="px-6 py-4">
                        <p className="font-semibold text-slate-900">
                          {user.name}
                        </p>
                        <p className="mt-1 text-xs text-slate-500">
                          {user.email}
                        </p>
                      </td>
                      <td className="px-6 py-4 text-slate-600">
                        {new Intl.DateTimeFormat("id-ID", {
                          day: "2-digit",
                          month: "short",
                          year: "numeric",
                        }).format(new Date(user.createdAt))}
                      </td>
                      <td className="px-6 py-4">
                        <span
                          className={`rounded-full px-2.5 py-1 text-xs font-semibold ${
                            user.role === "admin"
                              ? "bg-violet-50 text-violet-700"
                              : "bg-emerald-50 text-emerald-700"
                          }`}
                        >
                          {user.role === "admin" ? "Administrator" : "Siswa"}
                        </span>
                      </td>
                      <td className="px-6 py-4">
                        {currentUserId === user.id ? (
                          <span className="block text-right text-xs font-medium text-slate-400">
                            Akun aktif
                          </span>
                        ) : (
                          <div className="flex justify-end gap-2">
                            <select
                              aria-label={`Role ${user.name}`}
                              value={roleDrafts[user.id] ?? user.role}
                              onChange={(e) =>
                                setRoleDrafts((prev) => ({
                                  ...prev,
                                  [user.id]: e.target.value as
                                    | "admin"
                                    | "student",
                                }))
                              }
                              className="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-medium text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                            >
                              <option value="student">Siswa</option>
                              <option value="admin">Administrator</option>
                            </select>
                            <button
                              type="button"
                              onClick={() => handleSaveRole(user.id)}
                              className="rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700"
                            >
                              Simpan
                            </button>
                          </div>
                        )}
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          )}
        </div>
        <p className="mt-4 text-xs leading-5 text-slate-500">
          Akun yang sedang digunakan tidak dapat mengubah rolenya sendiri, dan
          administrator terakhir tidak dapat diturunkan rolenya.
        </p>
      </section>
    </AdminLayoutShell>
  );
}
