<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderReturnRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Auth sudah dihandle middleware di route
    }

    public function rules(): array
    {
        return [
            'reason' => 'required|string',
            'description' => 'required|string|min:10',
            'solution' => 'required|in:refund,exchange',
            // Gambar mengikuti batas umum; video dibatasi 10MB.
            'evidence' => 'required|file|mimes:jpg,jpeg,png,webp,mp4,mov,avi|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'evidence.required' => 'Bukti foto atau video wajib diunggah.',
            'evidence.mimes' => 'Format bukti harus JPG, PNG, WEBP, MP4, atau MOV.',
            'evidence.max' => 'Ukuran bukti maksimal 10MB.',
            'description.min' => 'Jelaskan kendala Anda minimal 10 karakter.',
        ];
    }
}
