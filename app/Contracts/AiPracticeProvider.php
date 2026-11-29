<?php

namespace App\Contracts;

interface AiPracticeProvider
{
    /**
     * @param  array<string, mixed>  $context
     * @param  array<int, array{role: string, content: string}>  $history
     */
    public function classify(string $question, array $context, array $history): bool;

    /**
     * @param  array<string, mixed>  $context
     * @param  array<int, array{role: string, content: string}>  $history
     */
    public function verifyAnswer(string $question, string $answer, array $context, array $history): bool;

    /**
     * @param  array<string, mixed>  $context
     * @param  array<int, array{role: string, content: string}>  $history
     * @return array{supported: bool, answer: string}
     */
    public function answer(string $question, array $context, array $history): array;
}
