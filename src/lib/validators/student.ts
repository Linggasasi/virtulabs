import { z } from "zod";

export const experimentResultSchema = z.object({
  observation: z.string().trim().max(10000).nullable().optional(),
  conclusion: z.string().trim().max(10000).nullable().optional(),
  score: z.coerce.number().min(0).max(100).nullable().optional(),
  status: z.enum(["in_progress", "completed"]).default("completed"),
});

export const quizSubmissionSchema = z.object({
  answers: z.record(
    z.string(),
    z.enum(["a", "b", "c", "d"]),
  ),
});
