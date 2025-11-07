<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateHuntingBookingRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'tour_name' => 'required|string|max:255',
            'hunter_name' => 'required|string|max:255',
            'guide_id' => 'required|exists:guides,id',
            'date' => 'required|date|after:today',
            'participants_count' => 'required|integer|min:1|max:10',
        ];
    }

    public function messages(): array
    {
        return [
            'guide_id.exists' => 'The selected guide does not exist.',
            'date.after' => 'The date must be in the future.',
            'participants_count.max' => 'Maximum participants count is 10.',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}