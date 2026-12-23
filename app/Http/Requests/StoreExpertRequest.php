<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreExpertRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Only allow admin users to create experts (adjust as needed)
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:experts,email|max:255',
            'password' => 'required|string|min:8|confirmed',
            'specialization' => 'required|string|max:255',
            'education' => 'required|string|max:255',
            'rate' => 'required|numeric|min:0',
            'speaks' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'years_of_experience' => 'required|integer|min:0',
        ];
    }
}
