<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'total_pages' => ['required', 'integer', 'min:1'],
            'pages_read' => ['nullable', 'integer', 'min:0', 'lte:total_pages'],
            'is_active' => ['nullable', 'boolean'],
            'author' => ['required', 'string', 'max:255'],
            'started_when' => ['nullable', 'date'],
        ];
    }
}
