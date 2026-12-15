<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RoomRequest extends FormRequest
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
        $rule = $this->isMethod('patch') ? ['sometimes', 'required'] : ['required'];

        return [
            'name'     => [...$rule, 'string', 'max:255'],
            'capacity' => [...$rule, 'integer', 'min:1', 'max:65535'],
            'status'   => ['nullable', 'in:available,maintenance,closed'],
        ];
    }
}
