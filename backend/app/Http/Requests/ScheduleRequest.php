<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ScheduleRequest extends FormRequest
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
            'movie_id'      => [...$rule, 'integer', 'exists:movies,id'],
            'room_id'       => [...$rule, 'integer', 'exists:rooms,id'],
            'schedule_name' => [...$rule, 'string', 'max:255'],
            'price'         => [...$rule, 'integer', 'min:0'],
            'status'        => ['nullable', 'in:coming_soon,ongoing,ended'],
            'start_date'    => [...$rule, 'date'],
            'end_date'      => [...$rule, 'date', 'after:start_date'],
        ];
    }
}
