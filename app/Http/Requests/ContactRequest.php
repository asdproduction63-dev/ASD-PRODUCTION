<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi formulir kontak. Kolom mengikuti tabel contact_messages di PRD.
 * Aturan yang sama dicerminkan di browser oleh komponen x-contact-form (lihat LIMITS).
 */
class ContactRequest extends FormRequest
{
    /** Batas panjang isian, dipakai juga oleh validasi di browser. */
    public const LIMITS = [
        'name' => 120,
        'email' => 190,
        'phone' => 30,
        'message_min' => 10,
        'message_max' => 2000,
    ];

    public const PHONE_PATTERN = '/^\+?[0-9\s\-().]{8,30}$/';

    /** Bawa pengunjung kembali ke formulir (bukan ke atas halaman) bila ada kesalahan. */
    protected function getRedirectUrl(): string
    {
        return self::backToForm();
    }

    /**
     * Halaman asal formulir + #kontak. Hanya halaman di situs ini yang diterima (header Referer
     * bisa berasal dari mana saja); selain itu, dan dari beranda (yang tidak lagi memuat formulir),
     * pengunjung dibawa ke halaman Kontak.
     */
    public static function backToForm(): string
    {
        $previous = url()->previous();
        $sameHost = parse_url($previous, PHP_URL_HOST) === parse_url(url('/'), PHP_URL_HOST);

        $fromHome = trim((string) parse_url($previous, PHP_URL_PATH), '/') === trim((string) parse_url(url('/'), PHP_URL_PATH), '/');

        return strtok($sameHost && ! $fromHome ? $previous : route('contact'), '#').'#kontak';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:'.self::LIMITS['name']],
            'email' => ['required', 'string', 'email', 'max:'.self::LIMITS['email']],
            'phone' => ['nullable', 'string', 'max:'.self::LIMITS['phone'], 'regex:'.self::PHONE_PATTERN],
            'service' => ['nullable', 'string', Rule::exists('services', 'slug')->where('is_active', true)],
            'message' => ['required', 'string', 'min:'.self::LIMITS['message_min'], 'max:'.self::LIMITS['message_max']],
            // Perangkap spam: kolom tersembunyi yang hanya diisi bot.
            'website' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 2 huruf.',
            'name.max' => 'Nama maksimal :max karakter.',
            'email.required' => 'Email wajib diisi supaya saya bisa membalas.',
            'email.email' => 'Format email belum benar, contoh: nama@email.com.',
            'email.max' => 'Email maksimal :max karakter.',
            'phone.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, +, atau -, minimal 8 digit.',
            'phone.max' => 'Nomor WhatsApp maksimal :max karakter.',
            'service.exists' => 'Pilih layanan dari daftar.',
            'message.required' => 'Pesan wajib diisi.',
            'message.min' => 'Ceritakan sedikit lebih banyak, minimal :min karakter.',
            'message.max' => 'Pesan maksimal :max karakter.',
            'website.prohibited' => 'Pesan tidak dapat dikirim.',
        ];
    }

    /** Rapikan spasi sebelum divalidasi. */
    protected function prepareForValidation(): void
    {
        $this->merge(array_map(
            fn ($v) => is_string($v) ? trim($v) : $v,
            $this->only(['name', 'email', 'phone', 'service', 'message']),
        ));
    }
}
