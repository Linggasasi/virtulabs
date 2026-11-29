<?php

namespace App\Http\Requests\Admin;

use App\Services\VirtuLabCatalog;
use App\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ModuleAssessmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::Administrator;
    }

    public function rules(): array
    {
        return [
            'module_slug' => ['required', 'string', Rule::in(VirtuLabCatalog::MODULE_SLUGS)],
            'type' => ['required', 'string', Rule::in(['pretest', 'posttest'])],
            'question_text' => ['required', 'string', 'max:2000'],
            'options' => ['required', 'array:A,B,C,D'],
            'options.A' => ['required', 'string', 'max:500'],
            'options.B' => ['required', 'string', 'max:500'],
            'options.C' => ['required', 'string', 'max:500'],
            'options.D' => ['required', 'string', 'max:500'],
            'correct_option' => ['required', 'string', Rule::in(['A', 'B', 'C', 'D'])],
        ];
    }
}
