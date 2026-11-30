import { z } from "zod";

export const laboratorySchema = z.object({
  name: z.string().trim().min(2, "Nama laboratorium wajib diisi.").max(150),
  slug: z
    .string()
    .trim()
    .min(2, "Slug wajib diisi.")
    .max(100)
    .regex(/^[a-z0-9-]+$/, "Slug hanya boleh huruf kecil, angka, dan tanda hubung."),
  description: z.string().trim().max(2000).nullable().optional(),
  image: z.string().trim().max(500).nullable().optional(),
});

export const materialSchema = z.object({
  laboratoryId: z.coerce.number().int().positive("Laboratorium wajib dipilih."),
  title: z.string().trim().min(2, "Judul materi wajib diisi.").max(200),
  description: z.string().trim().max(2000).nullable().optional(),
  content: z.string().trim().min(1, "Konten materi wajib diisi."),
  image: z.string().trim().max(500).nullable().optional(),
});

export const experimentSchema = z.object({
  laboratoryId: z.coerce.number().int().positive("Laboratorium wajib dipilih."),
  materialId: z.coerce.number().int().positive().nullable().optional(),
  title: z.string().trim().min(2, "Judul eksperimen wajib diisi.").max(200),
  description: z.string().trim().max(2000).nullable().optional(),
  objectives: z.string().trim().nullable().optional(),
  instructions: z.string().trim().nullable().optional(),
  simulationType: z
    .enum(["physics", "chemistry", "biology", "electrical"])
    .nullable()
    .optional(),
});

export const quizSchema = z.object({
  laboratoryId: z.coerce.number().int().positive("Laboratorium wajib dipilih."),
  title: z.string().trim().min(2, "Judul kuis wajib diisi.").max(200),
  description: z.string().trim().max(2000).nullable().optional(),
});

export const questionSchema = z.object({
  quizId: z.coerce.number().int().positive("Kuis wajib dipilih."),
  question: z.string().trim().min(2, "Pertanyaan wajib diisi."),
  optionA: z.string().trim().min(1, "Opsi A wajib diisi."),
  optionB: z.string().trim().min(1, "Opsi B wajib diisi."),
  optionC: z.string().trim().min(1, "Opsi C wajib diisi."),
  optionD: z.string().trim().min(1, "Opsi D wajib diisi."),
  correctAnswer: z.enum(["a", "b", "c", "d"], {
    message: "Jawaban benar harus a, b, c, atau d.",
  }),
});

export const updateQuestionSchema = questionSchema.omit({ quizId: true });

export const updateUserRoleSchema = z.object({
  role: z.enum(["admin", "student"], {
    message: "Role harus admin atau student.",
  }),
});
