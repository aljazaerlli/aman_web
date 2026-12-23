<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Only allow authenticated experts to create appointments
        return auth('expert')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $expertId = auth('expert')->id();

        return [
            'date' => [
                'required',
                'date',
                'after_or_equal:today',
                Rule::unique('appointments')->where(function ($query) use ($expertId) {
                    return $query->where('expert_id', $expertId);
                }),
            ],
            'time' => ['required','array','min:1'],
            'time.*' => ['required','date_format:H:i'],
        ];
    }
}
