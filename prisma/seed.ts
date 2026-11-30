import "dotenv/config";
import fs from "node:fs";
import path from "node:path";
import bcrypt from "bcryptjs";
import { PrismaPg } from "@prisma/adapter-pg";
import { PrismaClient, UserRole } from "../src/generated/prisma/client";

interface SeedData {
  learningContent: Array<{
    lab_slug: string;
    materials: Array<{
      title: string;
      description: string;
      content: string;
      experiments: Array<{
        title: string;
        description: string;
        objectives: string;
        instructions: string;
        simulation_type: string;
      }>;
    }>;
  }>;
  quizzes: Array<{
    lab_slug: string;
    title: string;
    description: string;
    questions: Array<{
      question: string;
      option_a: string;
      option_b: string;
      option_c: string;
      option_d: string;
      correct_answer: string;
    }>;
  }>;
  materialQuizzes: Array<{
    lab_slug: string;
    title: string;
    description: string;
    questions: Array<[string, string, string, string, string, string]>;
  }>;
}

const seedData = JSON.parse(
  fs.readFileSync(path.join(__dirname, "seed-data.json"), "utf8"),
) as SeedData;

const connectionString = process.env.DATABASE_URL;
if (!connectionString) {
  throw new Error("DATABASE_URL environment variable is required for seeding.");
}

const adapter = new PrismaPg({ connectionString });
const prisma = new PrismaClient({ adapter });

async function seedUsers(): Promise<void> {
  const hashedPassword = await bcrypt.hash("password", 10);
  const now = new Date();

  await prisma.user.upsert({
    where: { email: "admin@virtulabs.test" },
    update: {
      name: "Admin VirtuLabs",
      role: UserRole.admin,
    },
    create: {
      name: "Admin VirtuLabs",
      email: "admin@virtulabs.test",
      password: hashedPassword,
      role: UserRole.admin,
      emailVerifiedAt: now,
    },
  });

  await prisma.user.upsert({
    where: { email: "student@virtulabs.test" },
    update: {
      name: "Student VirtuLabs",
      role: UserRole.student,
    },
    create: {
      name: "Student VirtuLabs",
      email: "student@virtulabs.test",
      password: hashedPassword,
      role: UserRole.student,
      emailVerifiedAt: now,
    },
  });
}

async function seedLaboratories(): Promise<Map<string, number>> {
  const laboratories = [
    {
      name: "Laboratorium Fisika",
      slug: "fisika",
      description:
        "Jelajahi gerak, gaya, energi, listrik, gelombang, dan optik melalui pembelajaran berbasis eksperimen.",
    },
    {
      name: "Laboratorium Kimia",
      slug: "kimia",
      description:
        "Pelajari atom, ikatan, larutan, asam-basa, dan reaksi melalui kegiatan virtual yang aman.",
    },
    {
      name: "Laboratorium Biologi",
      slug: "biologi",
      description:
        "Amati sel, jaringan, sistem organ, mikroorganisme, ekosistem, dan genetika.",
    },
  ];

  const labMap = new Map<string, number>();

  for (const lab of laboratories) {
    const record = await prisma.laboratory.upsert({
      where: { slug: lab.slug },
      update: {
        name: lab.name,
        description: lab.description,
      },
      create: lab,
    });
    labMap.set(record.slug, record.id);
  }

  return labMap;
}

async function seedLearningContent(labMap: Map<string, number>): Promise<void> {
  for (const labGroup of seedData.learningContent) {
    const laboratoryId = labMap.get(labGroup.lab_slug);
    if (!laboratoryId) continue;

    for (const matData of labGroup.materials) {
      let material = await prisma.material.findFirst({
        where: { laboratoryId, title: matData.title },
      });

      if (material) {
        material = await prisma.material.update({
          where: { id: material.id },
          data: {
            description: matData.description,
            content: matData.content,
          },
        });
      } else {
        material = await prisma.material.create({
          data: {
            laboratoryId,
            title: matData.title,
            description: matData.description,
            content: matData.content,
          },
        });
      }

      for (const expData of matData.experiments) {
        const existingExp = await prisma.experiment.findFirst({
          where: { laboratoryId, title: expData.title },
        });

        if (existingExp) {
          await prisma.experiment.update({
            where: { id: existingExp.id },
            data: {
              materialId: material.id,
              description: expData.description,
              objectives: expData.objectives,
              instructions: expData.instructions,
              simulationType: expData.simulation_type,
            },
          });
        } else {
          await prisma.experiment.create({
            data: {
              laboratoryId,
              materialId: material.id,
              title: expData.title,
              description: expData.description,
              objectives: expData.objectives,
              instructions: expData.instructions,
              simulationType: expData.simulation_type,
            },
          });
        }
      }
    }
  }
}

async function seedQuizzes(labMap: Map<string, number>): Promise<void> {
  for (const quizData of seedData.quizzes) {
    const laboratoryId = labMap.get(quizData.lab_slug);
    if (!laboratoryId) continue;

    let quiz = await prisma.quiz.findFirst({
      where: { laboratoryId, title: quizData.title },
    });

    if (!quiz) {
      quiz = await prisma.quiz.create({
        data: {
          laboratoryId,
          title: quizData.title,
          description: quizData.description,
        },
      });
    }

    for (const q of quizData.questions) {
      const existingQ = await prisma.question.findFirst({
        where: { quizId: quiz.id, question: q.question },
      });

      if (!existingQ) {
        await prisma.question.create({
          data: {
            quizId: quiz.id,
            question: q.question,
            optionA: q.option_a,
            optionB: q.option_b,
            optionC: q.option_c,
            optionD: q.option_d,
            correctAnswer: q.correct_answer,
          },
        });
      }
    }
  }

  for (const quizData of seedData.materialQuizzes) {
    const laboratoryId = labMap.get(quizData.lab_slug);
    if (!laboratoryId) continue;

    let quiz = await prisma.quiz.findFirst({
      where: { laboratoryId, title: quizData.title },
    });

    if (quiz) {
      quiz = await prisma.quiz.update({
        where: { id: quiz.id },
        data: { description: quizData.description },
      });
    } else {
      quiz = await prisma.quiz.create({
        data: {
          laboratoryId,
          title: quizData.title,
          description: quizData.description,
        },
      });
    }

    for (const q of quizData.questions) {
      const [questionText, optionA, optionB, optionC, optionD, correctAnswer] = q;
      const existingQ = await prisma.question.findFirst({
        where: { quizId: quiz.id, question: questionText },
      });

      if (!existingQ) {
        await prisma.question.create({
          data: {
            quizId: quiz.id,
            question: questionText,
            optionA,
            optionB,
            optionC,
            optionD,
            correctAnswer,
          },
        });
      }
    }
  }
}

async function main(): Promise<void> {
  await seedUsers();
  const labMap = await seedLaboratories();
  await seedLearningContent(labMap);
  await seedQuizzes(labMap);
  console.log(
    "Seeded default users, 3 laboratories, 24 materials, 24 experiments, and 30 quizzes (300 questions).",
  );
}

main()
  .catch((error) => {
    console.error("Failed to seed database:", error);
    process.exit(1);
  })
  .finally(async () => {
    await prisma.$disconnect();
  });
