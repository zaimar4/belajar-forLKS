<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class MovieRequest extends FormRequest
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
            'title'        => [...$rule, 'string', 'max:255'],
            'thumbnail'    => ['nullable', 'string', 'max:2048'],
            'synopsis'     => ['nullable', 'string'],
            'director'     => [...$rule, 'string', 'max:255'],
            'casts'        => [...$rule, 'array', 'min:1'],
            'casts.*'      => ['required', 'string', 'max:255'],
            'release_date' => [...$rule, 'date'],
            'budget'       => [...$rule, 'integer', 'min:0'],
            'revenue'      => [...$rule, 'integer', 'min:0'],
            'ratings'      => [...$rule, 'numeric', 'min:0', 'max:10'],
        ];
    }
}
