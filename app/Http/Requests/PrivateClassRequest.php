<?php

namespace App\Http\Requests;

use App\Support\MockCourses;
use App\Support\PrivateClass;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi pengajuan kelas private ke rumah. Kolom mengikuti tabel private_class_requests di PRD.
 * Aturan yang sama dicerminkan di browser oleh resources/js/private-class-form.js (lihat LIMITS).
 */
class PrivateClassRequest extends FormRequest
{
    public const LIMITS = [
        'name' => 120,
        'email' => 190,
        'whatsapp' => 30,
        'subject' => 120,
        'region' => 120,
        'address_min' => 10,
        'address_max' => 500,
        'notes' => 500,
    ];

    protected function getRedirectUrl(): string
    {
        return route('courses.private').'#ajukan';
    }

    public function rules(): array
    {
        return [
            'subject' => ['required', Rule::in(PrivateClass::subjectValues())],
            'subject_other' => ['nullable', 'required_if:subject,'.PrivateClass::OTHER_SUBJECT, 'string', 'max:'.self::LIMITS['subject']],
            'level' => ['required', Rule::in(MockCourses::LEVELS)],
            'region' => ['required', 'string', 'min:3', 'max:'.self::LIMITS['region']],
            'student_name' => ['required', 'string', 'min:2', 'max:'.self::LIMITS['name']],
            'home_address' => ['required', 'string', 'min:'.self::LIMITS['address_min'], 'max:'.self::LIMITS['address_max']],
            'requester_name' => ['required', 'string', 'min:2', 'max:'.self::LIMITS['name']],
            'whatsapp' => ['required', 'string', 'max:'.self::LIMITS['whatsapp'], 'regex:'.ContactRequest::PHONE_PATTERN],
            'email' => ['nullable', 'string', 'email', 'max:'.self::LIMITS['email']],
            'preferred_days' => ['required', 'array', 'min:1'],
            'preferred_days.*' => [Rule::in(PrivateClass::DAYS)],
            'preferred_time' => ['required', Rule::in(PrivateClass::TIMES)],
            'notes' => ['nullable', 'string', 'max:'.self::LIMITS['notes']],
            'website' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'subject.required' => 'Pilih mata pelajaran.',
            'subject.in' => 'Pilih mata pelajaran dari daftar.',
            'subject_other.required_if' => 'Tuliskan mata pelajaran yang diinginkan.',
            'level.required' => 'Pilih jenjang siswa.',
            'level.in' => 'Pilih jenjang siswa.',
            'region.required' => 'Wilayah wajib diisi, misalnya kecamatan dan kota.',
            'region.min' => 'Tuliskan wilayah lebih lengkap, misalnya kecamatan dan kota.',
            'student_name.required' => 'Nama siswa wajib diisi.',
            'student_name.min' => 'Nama siswa minimal 2 huruf.',
            'home_address.required' => 'Alamat rumah wajib diisi untuk kunjungan guru.',
            'home_address.min' => 'Tuliskan alamat lebih lengkap: jalan, nomor rumah, RT/RW.',
            'requester_name.required' => 'Nama pemohon wajib diisi.',
            'requester_name.min' => 'Nama pemohon minimal 2 huruf.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi untuk tindak lanjut.',
            'whatsapp.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, +, atau -, minimal 8 digit.',
            'email.email' => 'Format email belum benar, contoh: nama@email.com.',
            'preferred_days.required' => 'Pilih minimal satu hari belajar.',
            'preferred_days.min' => 'Pilih minimal satu hari belajar.',
            'preferred_days.*.in' => 'Pilih hari dari daftar.',
            'preferred_time.required' => 'Pilih waktu belajar.',
            'preferred_time.in' => 'Pilih waktu belajar dari daftar.',
            '*.max' => 'Isian ini maksimal :max karakter.',
            'website.prohibited' => 'Pengajuan tidak dapat dikirim.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(array_map(
            fn ($v) => is_string($v) ? trim($v) : $v,
            $this->only(['subject_other', 'region', 'student_name', 'home_address', 'requester_name', 'whatsapp', 'email', 'notes']),
        ));
    }
}
