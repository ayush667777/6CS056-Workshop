<?php

namespace App\Http\Requests\Course;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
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
        $required = $this->isMethod('PUT') ? 'required' : 'sometimes';

        return [
            'name' => [$required, 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'duration' => [$required, 'integer', 'min:1', 'max:4294967295'],
            'fee' => [$required, 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'difficulty' => [$required, Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => [$required, 'boolean'],
        ];
    }
}
