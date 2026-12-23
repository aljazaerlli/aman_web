<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateExpertRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Allow authenticated users (admins) to update experts
        return Auth::check();
    }

    public function rules(): array
    {
        $expertId = $this->route('id') ?? $this->route('expert');

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:experts,email,' . $expertId,
            'specialization' => 'required|string|max:255',
            'education' => 'required|string|max:255',
            'rate' => 'required|numeric|min:0',
            'speaks' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'years_of_experience' => 'required|integer|min:0',
            'password' => 'nullable|string|min:8|confirmed',
        ];
    }
}
