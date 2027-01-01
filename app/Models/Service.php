<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    /** @use HasFactory<\Database\Factories\ServiceFactory> */
    use HasFactory;

    protected $fillable = [
        'slug', 'name', 'short_description', 'description',
        'icon_path', 'highlights', 'page_content', 'sort_order', 'is_active',
    ];

    /** Kunci konten halaman detail layanan beserta nilai bawaannya. */
    public const PAGE_CONTENT_KEYS = ['tags', 'audience', 'deliverables', 'paths', 'process', 'faqs'];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'page_content' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** Nama ikon bawaan (komponen x-icon) untuk layanan yang belum punya icon_path. */
    public function iconName(): string
    {
        return match ($this->slug) {
            'belajar-yuk' => 'book',
            'desain-grafis' => 'pen',
            'pembuatan-website' => 'code',
            'fotografi' => 'camera',
            default => 'pen',
        };
    }

    /**
     * Konten halaman detail yang selalu lengkap: setiap kunci PAGE_CONTENT_KEYS berupa list,
     * kunci yang kosong/tidak valid diganti bawaan (process memakai alur kerja umum).
     *
     * @return array{tags: list<string>, audience: list<string>, deliverables: list<string>, paths: list<array>, process: list<array{title: string, text: string}>, faqs: list<array{q: string, a: string}>}
     */
    public function pageContent(): array
    {
        $stored = is_array($this->page_content) ? $this->page_content : [];
        $content = [];

        foreach (self::PAGE_CONTENT_KEYS as $key) {
            $value = $stored[$key] ?? null;
            $content[$key] = is_array($value) && array_is_list($value) ? $value : [];
        }

        $content['process'] = $content['process'] ?: self::defaultProcess();

        return $content;
    }

    /** Alur kerja umum untuk layanan yang belum menulis langkahnya sendiri. */
    public static function defaultProcess(): array
    {
        return [
            ['title' => 'Ngobrol dulu', 'text' => 'Ceritakan kebutuhan, tujuan, dan anggaran Anda lewat WhatsApp atau formulir.'],
            ['title' => 'Penawaran & jadwal', 'text' => 'Saya kirim ruang lingkup, estimasi biaya, dan jadwal pengerjaan.'],
            ['title' => 'Pengerjaan', 'text' => 'Anda melihat progres dan memberi masukan di setiap tahap penting.'],
            ['title' => 'Serah terima', 'text' => 'Hasil akhir diserahkan lengkap dan siap dipakai.'],
        ];
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /** Layanan yang tampil ke publik, sesuai urutan tampilan. */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
