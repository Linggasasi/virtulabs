<?php

namespace App\Http\Requests\Student;

use App\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubmitModuleAssessmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::Student;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'string', Rule::in(['pretest', 'posttest'])],
            'answers' => ['required', 'array', 'min:1'],
            'answers.*' => ['required', 'string', Rule::in(['A', 'B', 'C', 'D'])],
        ];
    }
}
