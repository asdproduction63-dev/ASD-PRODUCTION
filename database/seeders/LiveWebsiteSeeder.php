<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Karya website asli buatan ASD Production yang sudah tayang, sebagai karya pilihan layanan
 * Pembuatan Website. Dijalankan di produksi juga. Aman diulang: karya dicocokkan lewat slug.
 */
class LiveWebsiteSeeder extends Seeder
{
    public function run(): void
    {
        $this->callSilent(ServiceSeeder::class);
        $this->store($this->websites());
    }

    /** Tambahkan satu karya saja, tanpa menyentuh karya lain (dipakai migrasi untuk server yang sudah berjalan). */
    public function addWebsite(string $slug): void
    {
        $this->store(array_filter($this->websites(), fn (array $row) => $row['slug'] === $slug));
    }

    private function store(array $websites): void
    {
        $serviceId = Service::where('slug', 'pembuatan-website')->value('id');

        foreach ($websites as $row) {
            $screens = $row['screens'] ?? [];
            unset($row['screens']);

            $project = Project::updateOrCreate(
                ['slug' => $row['slug']],
                $row + [
                    'service_id' => $serviceId,
                    'year' => 2026,
                    'is_featured' => true,
                    'status' => Project::STATUS_PUBLISHED,
                ],
            );

            // Tangkapan layar situs untuk galeri. Ini gambar publik (bukan foto asli yang perlu
            // dilindungi), jadi ketiga path menunjuk ke berkas yang sama.
            foreach ($screens as $i => [$path, $alt]) {
                ProjectImage::updateOrCreate(
                    ['project_id' => $project->id, 'public_watermark_path' => $path],
                    ['original_private_path' => $path, 'thumbnail_path' => $path, 'alt_text' => $alt, 'sort_order' => $i],
                );
            }

            // Tangkapan layar lama dari seeder ini yang sudah tidak dipakai ikut dihapus. Hanya path
            // images/projects/..., jadi gambar unggahan admin (di storage) tidak tersentuh.
            if ($screens !== []) {
                $project->images()
                    ->where('public_watermark_path', 'like', 'images/projects/%')
                    ->whereNotIn('public_watermark_path', array_column($screens, 0))
                    ->delete();
            }
        }
    }

    private function websites(): array
    {
        return [
            [
                'title' => 'System ERP',
                'slug' => 'system-erp',
                'summary' => 'Aplikasi ERP untuk keuangan, pembelian, stok, penjualan, manufaktur, dan SDM dalam satu sistem.',
                'description' => "System ERP dengan nama Nexora menyatukan keuangan, rantai pasok, produksi, dan SDM dalam satu aplikasi web. Tampilannya tersedia dalam bahasa Indonesia dan Inggris, dan satu akun bisa berpindah antarperusahaan.\n\nKeuangan: jurnal, bagan akun, neraca saldo, neraca, laba rugi, dan arus kas. Ada juga piutang dan utang beserta umur tagihannya, rekonsiliasi bank, faktur pajak, bukti potong, aset tetap, penyusutan, dan anggaran.\n\nRantai pasok: permintaan dan pesanan pembelian, penerimaan barang, stok per gudang, lot dan nomor seri, stok opname, penawaran, pesanan penjualan, sampai pengiriman. Laporannya mencakup nilai persediaan, stok lambat bergerak, dan barang kedaluwarsa.\n\nManufaktur: bill of materials, perencanaan kebutuhan material (MRP), jadwal produksi, work order, kartu kerja, dan layar kios untuk lantai produksi. Pemeriksaan mutu, perawatan mesin, biaya produksi, dan OEE dicatat di modul yang sama.\n\nSDM: data karyawan, struktur organisasi, kontrak, absensi, cuti, lembur, rekrutmen, dan penilaian kinerja. Penggajian menghitung slip gaji beserta laporan BPJS dan PPh 21, dan karyawan bisa mengajukan cuti, lembur, atau klaim sendiri.\n\nAnalisis: Decision Center menampilkan hal yang perlu ditindak, seperti tagihan jatuh tempo atau stok kedaluwarsa, lengkap dengan alasan dan buktinya. Nexora Ask menjawab pertanyaan tentang data perusahaan, dan ada prakiraan permintaan, prakiraan arus kas, serta deteksi anomali.\n\nPengaturan: pengguna dan peran, alur persetujuan, penomoran dokumen, impor data, dan log audit. Tangkapan layar di halaman ini memakai data contoh.",
                'live_url' => 'https://erp.aftech.co.id/',
                // Tangkapan layar dari perusahaan demo di dalam aplikasi (bukan data asli).
                'cover_image_path' => 'images/projects/system-erp/sampul.jpg',
                'screens' => [
                    ['images/projects/system-erp/decision-center.jpg', 'Decision Center: daftar rekomendasi, tingkat kepentingan, nilai, dan bukti pendukungnya'],
                    ['images/projects/system-erp/neraca-saldo.jpg', 'Laporan neraca saldo dengan saringan tanggal, cabang, cost center, dan proyek'],
                    ['images/projects/system-erp/stok.jpg', 'Saldo stok per barang dan gudang: jumlah, yang dipesan, yang tersedia, dan nilainya'],
                    ['images/projects/system-erp/manufaktur.jpg', 'Ruang kerja manufaktur: work order terlambat, perawatan mesin, dan menu produksi'],
                    ['images/projects/system-erp/struktur-organisasi.jpg', 'Struktur organisasi: direksi, divisi, dan departemen beserta jumlah karyawannya'],
                    ['images/projects/system-erp/nexora-ask.jpg', 'Nexora Ask: ajukan pertanyaan tentang penjualan, piutang, stok, atau saldo kas'],
                ],
            ],
            [
                'title' => 'TPQ Monitor',
                'slug' => 'tpq-monitor',
                'summary' => 'Pencatatan setoran hafalan dan kegiatan harian santri untuk pengurus TPQ.',
                'description' => "Aplikasi web untuk pengurus dan ustadz TPQ mencatat setoran hafalan serta kegiatan harian santri, per tahun ajaran dan semester.\n\nAkun dibuat oleh administrator TPQ, jadi hanya pengurus yang bisa masuk dan mengubah data.",
                'live_url' => 'https://monitoring-tpq.vercel.app/',
                'client_name' => 'Rumah Belajar Islam Bunayya',
                // Tangkapan layar di dalam aplikasi: nama & NIS santri sudah disamarkan ("Santri 1", "NIS •••••").
                'cover_image_path' => 'images/projects/tpq-monitor/sampul.jpg',
                'screens' => [
                    ['images/projects/tpq-monitor/dashboard.jpg', 'Dashboard TPQ Monitor: ringkasan murid aktif, setoran terbaru, dan murid yang belum setor hari ini'],
                    ['images/projects/tpq-monitor/setoran.jpg', 'Formulir input setoran hafalan: murid, materi, predikat, status, dan catatan'],
                    ['images/projects/tpq-monitor/presensi.jpg', 'Presensi kegiatan: tandai hadir, izin, sakit, atau alpa untuk tiap santri'],
                    ['images/projects/tpq-monitor/laporan.jpg', 'Laporan periode: total setoran, jumlah lulus dan perlu diulang, serta rekap per murid'],
                    ['images/projects/tpq-monitor/masuk.jpg', 'Halaman masuk TPQ Monitor dengan logo Rumah Belajar Islam Bunayya'],
                ],
            ],
            [
                'title' => 'BelajarYuk!! Akademik',
                'slug' => 'belajaryuk-akademik',
                'summary' => 'Kelas online SD, SMP, dan SMA lewat Zoom atau Google Meet, dengan pembayaran langsung di situs.',
                'description' => "Katalog kelas online untuk SD, SMP, dan SMA, ditambah program Agama, Tahsin, dan Tahfidz. Harga kelas tercantum di depan, dan kelas terbuka otomatis setelah pembayaran lewat QRIS, virtual account, atau kartu.\n\nPeserta melihat jadwal, tautan pertemuan, dan rekaman kelas di halaman Kelas Saya.",
                'live_url' => 'https://belajaryukakademik.vercel.app/',
                'cover_image_path' => 'images/projects/belajaryuk-akademik/sampul.jpg',
                'screens' => [
                    ['images/projects/belajaryuk-akademik/beranda.jpg', 'Beranda BelajarYuk!! Akademik: kelas SD, SMP, SMA dengan harga yang jelas dari awal'],
                    ['images/projects/belajaryuk-akademik/alur.jpg', 'Alur belajar: pilih kelas, bayar lewat QRIS, virtual account, atau kartu, lalu kelas terbuka sendiri'],
                    ['images/projects/belajaryuk-akademik/daftar.jpg', 'Halaman buat akun BelajarYuk!! Akademik dengan ikon aplikasi dan formulir pendaftaran'],
                ],
            ],
            [
                'title' => 'Buku Ngaji Digital Belajar Yuk!!',
                'slug' => 'buku-ngaji-digital-belajar-yuk',
                'summary' => 'Guru ngaji mencatat bacaan, hafalan, dan tajwid santri setiap hari, rekapnya tersusun sendiri.',
                'description' => "Guru ngaji mencatat bacaan, hafalan, dan tajwid tiap santri setiap hari, lalu rekap mingguan dan bulanan tersusun sendiri tanpa menghitung manual.\n\nAkun guru terkunci otomatis setelah tiga kali salah kata sandi.",
                'live_url' => 'https://by-digital.asdcorp.id/',
                'cover_image_path' => 'images/projects/buku-ngaji/sampul.jpg',
                'screens' => [
                    // Tampilan di dalam aplikasi: nama & inisial murid sudah disamarkan ("Santri 1").
                    ['images/projects/buku-ngaji/catat-setoran.jpg', 'Halaman Catat Setoran: pilih murid, materi surah, dan nilai bacaan serta hafalan'],
                    ['images/projects/buku-ngaji/rekap-pertemuan.jpg', 'Rekap pertemuan: rata-rata nilai bacaan, hafalan, tajwid, kehadiran, dan grafik perkembangan'],
                    ['images/projects/buku-ngaji/progres-murid.jpg', 'Progres murid: nilai terakhir dan status maju atau perlu perhatian'],
                    ['images/projects/buku-ngaji/al-quran.jpg', 'Daftar 114 surah Al-Qur\'an dengan nama Arab, arti, dan jumlah ayat'],
                    ['images/projects/buku-ngaji/masuk.jpg', 'Halaman masuk Buku Ngaji Digital Belajar Yuk!! untuk guru ngaji'],
                ],
            ],
            [
                'title' => 'Butik Online Yarka Moslem Wear',
                'slug' => 'butik-online-yarka',
                'client_name' => 'Yarka Indonesia',
                'summary' => 'Toko online busana muslimah syar\'i: abaya, khimar, bergo, dan niqab, dengan keranjang dan pesan via WhatsApp.',
                'description' => "Butik online untuk koleksi busana muslimah Yarka: abaya, khimar, bergo, dan niqab. Pengunjung menelusuri koleksi per kategori, melihat pilihan warna, ukuran, dan bahan di halaman produk, lalu memesan lewat keranjang atau langsung via WhatsApp.\n\nDilengkapi koleksi terbaru, galeri arsip koleksi, testimoni pelanggan, dan pendaftaran buletin Klub Sahabat Yarka.",
                'live_url' => 'https://yarka.vercel.app/',
                // Sampul kartu: logo Yarka. Galeri: tampilan halaman situsnya.
                'cover_image_path' => 'images/projects/yarka/sampul.jpg',
                'screens' => [
                    ['images/projects/yarka/beranda.jpg', 'Beranda situs Yarka Moslem Wear dengan logo dan tombol Jelajahi Koleksi'],
                    ['images/projects/yarka/katalog.jpg', 'Halaman katalog Yarka: filter kategori dan kartu produk abaya dengan pilihan warna'],
                    ['images/projects/yarka/produk.jpg', 'Halaman produk Hawa Abaya: foto, harga, pilihan warna dan ukuran, tombol keranjang dan WhatsApp'],
                ],
            ],
        ];
    }
}
