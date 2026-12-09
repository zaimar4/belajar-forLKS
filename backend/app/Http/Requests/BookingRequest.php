<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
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
            'schedule_id' => [...$rule, 'integer', 'exists:schedules,id'],
            'seat_ids'    => [...$rule, 'array', 'min:1'],
            'seat_ids.*'  => ['integer', 'distinct', 'exists:seats,id'],
            'status'      => ['nullable', 'in:pending,confirmed,cancelled'],
        ];
    }
}
