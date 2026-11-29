<?php

namespace App\Models;

use Database\Factories\ModuleAssessmentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModuleAssessment extends Model
{
    /** @use HasFactory<ModuleAssessmentFactory> */
    use HasFactory;

    protected $fillable = [
        'module_slug',
        'type',
        'question_text',
        'options',
        'correct_option',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
        ];
    }
}
