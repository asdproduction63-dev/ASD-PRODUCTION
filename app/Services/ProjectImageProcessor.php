<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectImage;
use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

/**
 * Proteksi gambar karya (PRD: gambar asli privat, publik hanya versi kecil berwatermark).
 *
 * Alur: gambar asli disimpan di disk privat → dibuat dua turunan JPEG di disk publik:
 *  - versi galeri: sisi terpanjang maks. 1600 px, watermark diagonal berulang + tanda pojok
 *  - thumbnail:    sisi terpanjang maks. 600 px, watermark yang sama
 * Path publik yang dikembalikan relatif terhadap folder public/ (mis. "storage/projects/…"),
 * sesuai cara view memakainya lewat asset().
 */
class ProjectImageProcessor
{
    public const GALLERY_MAX_EDGE = 1600;

    public const THUMBNAIL_MAX_EDGE = 600;

    public const JPEG_QUALITY = 82;

    public const WATERMARK_TEXT = 'ASD PRODUCTION';

    private const ORIGINAL_DIR = 'projects/originals';

    private const GALLERY_DIR = 'projects/watermarked';

    private const THUMBNAIL_DIR = 'projects/thumbnails';

    private readonly string $fontPath;

    public function __construct(?string $fontPath = null)
    {
        $this->fontPath = $fontPath ?? resource_path('fonts/BebasNeue-Regular.ttf');
    }

    /**
     * Simpan unggahan asli ke disk privat, buat versi publiknya, lalu catat sebagai gambar karya.
     */
    public function attach(Project $project, UploadedFile $file, string $altText, ?int $sortOrder = null): ProjectImage
    {
        $originalPath = $this->storeOriginal($file);

        try {
            $public = $this->process($originalPath);
        } catch (\Throwable $e) {
            Storage::disk(ProjectImage::ORIGINAL_DISK)->delete($originalPath);
            throw $e;
        }

        return $project->images()->create([
            'original_private_path' => $originalPath,
            'alt_text' => Str::limit($altText, 180, ''),
            'sort_order' => $sortOrder ?? ((int) $project->images()->max('sort_order') + 1),
            ...$public,
        ]);
    }

    /** Simpan file asli ke disk privat dengan nama acak. Mengembalikan path di disk tersebut. */
    public function storeOriginal(UploadedFile $file): string
    {
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');

        return $file->storeAs(self::ORIGINAL_DIR, Str::uuid().'.'.$extension, ProjectImage::ORIGINAL_DISK);
    }

    /**
     * Buat versi galeri & thumbnail berwatermark dari gambar asli di disk privat.
     *
     * @return array{public_watermark_path: string, thumbnail_path: string}
     */
    public function process(string $originalPath, ?string $name = null): array
    {
        $disk = Storage::disk(ProjectImage::ORIGINAL_DISK);
        if (! $disk->exists($originalPath)) {
            throw new InvalidArgumentException("Gambar asli tidak ditemukan: {$originalPath}");
        }

        $source = @imagecreatefromstring($disk->get($originalPath));
        if (! $source instanceof GdImage) {
            throw new InvalidArgumentException('File bukan gambar yang didukung (JPEG, PNG, WebP, GIF).');
        }

        $source = $this->orient($source, $disk->path($originalPath));
        $name ??= pathinfo($originalPath, PATHINFO_FILENAME);

        $gallery = $this->publish($source, self::GALLERY_MAX_EDGE, self::GALLERY_DIR."/{$name}.jpg");
        $thumbnail = $this->publish($source, self::THUMBNAIL_MAX_EDGE, self::THUMBNAIL_DIR."/{$name}.jpg");

        return ['public_watermark_path' => $gallery, 'thumbnail_path' => $thumbnail];
    }

    /** Hapus file asli dan turunan publik milik satu gambar (dipakai saat gambar dihapus). */
    public function deleteFiles(ProjectImage $image): void
    {
        Storage::disk(ProjectImage::ORIGINAL_DISK)->delete($image->original_private_path);

        foreach ([$image->public_watermark_path, $image->thumbnail_path] as $publicPath) {
            if ($publicPath && str_starts_with($publicPath, 'storage/')) {
                Storage::disk(ProjectImage::PUBLIC_DISK)->delete(Str::after($publicPath, 'storage/'));
            }
        }
    }

    private function publish(GdImage $source, int $maxEdge, string $diskPath): string
    {
        $image = $this->resize($source, $maxEdge);
        $this->watermark($image);

        ob_start();
        imagejpeg($image, null, self::JPEG_QUALITY);
        $jpeg = ob_get_clean();

        Storage::disk(ProjectImage::PUBLIC_DISK)->put($diskPath, $jpeg);

        return 'storage/'.$diskPath;
    }

    /** Perkecil (tidak pernah memperbesar) ke kanvas truecolor dengan latar gelap untuk area transparan. */
    private function resize(GdImage $source, int $maxEdge): GdImage
    {
        $width = imagesx($source);
        $height = imagesy($source);
        $scale = min(1, $maxEdge / max($width, $height));
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        $canvas = imagecreatetruecolor($newWidth, $newHeight);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 10, 10, 10)); // warna "ink" brand
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        return $canvas;
    }

    /** Teks diagonal berulang menutupi seluruh gambar + tanda © di pojok kanan bawah. */
    private function watermark(GdImage $image): void
    {
        if (! is_file($this->fontPath)) {
            throw new RuntimeException("Font watermark tidak ditemukan: {$this->fontPath}");
        }

        $width = imagesx($image);
        $height = imagesy($image);
        imagealphablending($image, true);

        // Diagonal berulang: cukup samar agar karya tetap terlihat, cukup rapat agar sulit dipotong.
        $size = max(8, (int) round(min($width, $height) / 13));
        $light = imagecolorallocatealpha($image, 255, 255, 255, 92);
        $dark = imagecolorallocatealpha($image, 0, 0, 0, 108);
        $box = imagettfbbox($size, 0, $this->fontPath, self::WATERMARK_TEXT);
        $textWidth = abs($box[2] - $box[0]);

        // Grid dalam koordinat miring 30°: sepanjang arah teks (along) dan tegak lurus (across),
        // sehingga teks dalam satu baris tidak saling bertabrakan.
        $angle = deg2rad(30);
        [$alongX, $alongY] = [cos($angle), -sin($angle)];
        [$acrossX, $acrossY] = [sin($angle), cos($angle)];
        $step = $textWidth + $size * 1.2;
        $rowGap = $size * 2.4;
        $reach = (int) ceil(hypot($width, $height));
        [$cx, $cy] = [$width / 2, $height / 2];

        for ($r = -$reach; $r <= $reach; $r += $rowGap) {
            $shift = (fmod(abs($r / $rowGap), 2) >= 1) ? $step / 2 : 0; // baris selang-seling bergeser
            for ($a = -$reach - $shift; $a <= $reach; $a += $step) {
                $x = (int) round($cx + $a * $alongX + $r * $acrossX);
                $y = (int) round($cy + $a * $alongY + $r * $acrossY);
                if ($x < -$textWidth || $x > $width + $textWidth || $y < -$textWidth || $y > $height + $textWidth) {
                    continue;
                }
                imagettftext($image, $size, 30, $x + 1, $y + 1, $dark, $this->fontPath, self::WATERMARK_TEXT);
                imagettftext($image, $size, 30, $x, $y, $light, $this->fontPath, self::WATERMARK_TEXT);
            }
        }

        // Tanda hak cipta yang lebih jelas di pojok.
        $markSize = max(9, (int) round($width / 40));
        $mark = '© '.self::WATERMARK_TEXT;
        $markBox = imagettfbbox($markSize, 0, $this->fontPath, $mark);
        $margin = (int) ($markSize * 0.8);
        $markX = $width - abs($markBox[2] - $markBox[0]) - $margin;
        $markY = $height - $margin;
        imagettftext($image, $markSize, 0, $markX + 1, $markY + 1, imagecolorallocatealpha($image, 0, 0, 0, 40), $this->fontPath, $mark);
        imagettftext($image, $markSize, 0, $markX, $markY, imagecolorallocatealpha($image, 255, 255, 255, 30), $this->fontPath, $mark);
    }

    /** Putar foto kamera/HP sesuai tag EXIF Orientation (bila ekstensi exif tersedia). */
    private function orient(GdImage $image, string $absolutePath): GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $orientation = (int) (@exif_read_data($absolutePath)['Orientation'] ?? 1);

        return match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };
    }
}
