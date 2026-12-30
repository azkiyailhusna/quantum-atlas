<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateQuantumTopicRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'slug' => [
                'required',
                'string',
                'max:160',
                'alpha_dash',
                Rule::unique('quantum_topics', 'slug')->ignore($this->route('quantum_topic')),
            ],
            'category' => ['required', 'in:Fundamental,Algorithm,Hardware,Mathematics'],
            'difficulty' => ['required', 'in:Dasar,Menengah,Lanjutan,Ahli'],
            'summary' => ['required', 'string', 'max:220'],
            'prerequisites' => ['nullable', 'string', 'max:255'],
            'learning_outcomes' => ['nullable', 'string', 'max:3000'],
            'description' => ['required', 'string', 'max:10000'],
            'equation' => ['nullable', 'string', 'max:1000'],
            'code_example' => ['nullable', 'string', 'max:10000'],
            'estimated_minutes' => ['required', 'integer', 'min:5', 'max:480'],
            'published' => ['sometimes', 'boolean'],
        ];
    }
}
