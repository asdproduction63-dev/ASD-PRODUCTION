<?php

namespace App\Http\Requests;

use App\Support\MockCourses;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi formulir pendaftaran kelas online Belajar Yuk!!.
 * Aturan yang sama dicerminkan di browser oleh resources/js/registration-form.js (lihat LIMITS).
 */
class CourseRegistrationRequest extends FormRequest
{
    public const LIMITS = [
        'name' => 120,
        'email' => 190,
        'phone' => 30,
        'notes' => 500,
    ];

    /** Kembali ke formulir pendaftaran di halaman kelas yang sama bila ada kesalahan. */
    protected function getRedirectUrl(): string
    {
        return route('courses.show', $this->route('slug')).'#daftar';
    }

    public function rules(): array
    {
        return [
            'student_name' => ['required', 'string', 'min:2', 'max:'.self::LIMITS['name']],
            'guardian_name' => ['nullable', 'string', 'max:'.self::LIMITS['name']],
            'email' => ['required', 'string', 'email', 'max:'.self::LIMITS['email']],
            'phone' => ['required', 'string', 'max:'.self::LIMITS['phone'], 'regex:'.ContactRequest::PHONE_PATTERN],
            'level' => ['required', Rule::in(MockCourses::LEVELS)],
            'notes' => ['nullable', 'string', 'max:'.self::LIMITS['notes']],
            // Perangkap spam: kolom tersembunyi yang hanya diisi bot.
            'website' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'student_name.required' => 'Nama peserta wajib diisi.',
            'student_name.min' => 'Nama peserta minimal 2 huruf.',
            'student_name.max' => 'Nama maksimal :max karakter.',
            'guardian_name.max' => 'Nama maksimal :max karakter.',
            'email.required' => 'Email wajib diisi, untuk akun peserta setelah terdaftar.',
            'email.email' => 'Format email belum benar, contoh: nama@email.com.',
            'email.max' => 'Email maksimal :max karakter.',
            'phone.required' => 'Nomor WhatsApp wajib diisi untuk konfirmasi jadwal.',
            'phone.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, +, atau -, minimal 8 digit.',
            'phone.max' => 'Nomor WhatsApp maksimal :max karakter.',
            'level.required' => 'Pilih jenjang peserta.',
            'level.in' => 'Pilih jenjang peserta.',
            'notes.max' => 'Catatan maksimal :max karakter.',
            'website.prohibited' => 'Pendaftaran tidak dapat dikirim.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Kelas yang tidak ada → 404, sebelum validasi isian.
        abort_if(MockCourses::find((string) $this->route('slug')) === null, 404);

        $this->merge(array_map(
            fn ($v) => is_string($v) ? trim($v) : $v,
            $this->only(['student_name', 'guardian_name', 'email', 'phone', 'level', 'notes']),
        ));
    }
}
