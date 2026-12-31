<?php

namespace App\Support;

use App\Models\Project;

/**
 * Karya terpilih untuk Beranda dan Tentang. Urutan mengikuti desain; bila karya di daftar itu belum
 * ada atau belum terbit, tempatnya diisi karya pilihan lain dari layanan yang berbeda.
 */
class WorkHighlights
{
    /** Slug → tangkapan layar yang lebih menjelaskan isi karya daripada sampulnya. */
    private const PREFERRED = [
        'system-erp' => 'images/projects/system-erp/decision-center.jpg',
        'tpq-monitor' => 'images/projects/tpq-monitor/dashboard.jpg',
        'butik-online-yarka' => 'images/projects/yarka/katalog.jpg',
        'buku-ngaji-digital-belajar-yuk' => 'images/projects/buku-ngaji/rekap-pertemuan.jpg',
    ];

    /** Contoh gambar wajib diberi keterangan sampai diganti hasil asli (DESIGN.md bagian 9). */
    public const DESIGN_SAMPLE = 'Desain contoh, bukan pesanan klien';

    public const AI_SAMPLE = 'Gambar contoh AI, bukan hasil pemotretan';

    private const NOTICES = [
        'identitas-kedai-kopi-nusantara' => self::DESIGN_SAMPLE,
        'kampanye-ramadan-al-ikhlas' => self::DESIGN_SAMPLE,
        'rebranding-toko-jaya' => self::DESIGN_SAMPLE,
        'undangan-pernikahan-minimalis' => self::DESIGN_SAMPLE,
        'katalog-batik-lestari' => self::AI_SAMPLE,
        'potret-keluarga-sore' => self::AI_SAMPLE,
        'wisuda-angkatan-2025' => self::AI_SAMPLE,
    ];

    public static function notice(string $slug): ?string
    {
        return self::NOTICES[$slug] ?? null;
    }

    /** @return list<array<string, mixed>> data untuk komponen x-work-card */
    public static function pick(int $limit): array
    {
        $projects = Project::publiclyVisible()->featured()->with('service:id,name')
            ->orderByDesc('year')->orderByDesc('id')->get();

        $preferred = collect(array_keys(self::PREFERRED))
            ->map(fn (string $slug) => $projects->firstWhere('slug', $slug))
            ->filter();
        $others = $projects->diff($preferred)->sortByDesc(fn (Project $p) => $p->cover_image_path !== null);

        return $preferred
            ->concat($others->unique('service_id'))
            ->concat($others)
            ->unique('id')
            ->take($limit)
            ->map(fn (Project $p) => self::card($p))
            ->values()->all();
    }

    /** Data satu karya untuk x-work-card: ditambah pemilik/layanan dan keterangan gambar contoh. */
    public static function card(Project $project): array
    {
        $notice = self::notice($project->slug);
        // Karya contoh tidak punya klien sungguhan
        $owner = $notice === null ? ($project->client_name ?: ProjectStory::owner($project->slug)) : null;

        return [
            'cover_image_path' => self::PREFERRED[$project->slug] ?? $project->cover_image_path,
            'notice' => $notice,
            'alt' => $project->title.', karya '.$project->service->name.' oleh ASD Production',
            'service_name' => $project->service->name,
            'owner' => $owner,
        ] + ProjectCard::from($project);
    }
}
