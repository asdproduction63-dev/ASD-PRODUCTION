<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Isi tambahan halaman detail karya (DESIGN.md Lampiran A), dengan kunci slug. Disimpan di sini
 * selama tabel projects belum punya kolomnya. Karya yang tidak terdaftar tetap tampil tanpa bagian ini.
 */
class ProjectStory
{
    private const STORIES = [
        'system-erp' => [
            'owner' => 'Nexora',
            'lead' => 'Keuangan, rantai pasok, produksi, dan SDM menyatu dalam satu aplikasi web bernama Nexora.',
            'facts' => ['Nama aplikasi' => 'Nexora', 'Jenis' => 'Aplikasi ERP', 'Bahasa' => 'Indonesia dan Inggris'],
            'background' => [
                'Perusahaan yang mencatat keuangan, stok, dan produksi di tempat terpisah sulit melihat keadaan usahanya secara utuh.',
                'System ERP menyatukan semuanya. Satu akun bisa berpindah antarperusahaan, dan setiap modul memakai data yang sama.',
            ],
            'scope' => ['Keuangan, pajak, dan anggaran', 'Pembelian, stok, dan penjualan', 'Manufaktur dan perawatan mesin', 'SDM dan penggajian', 'Analisis dan prakiraan'],
            'features_title' => 'Dari catatan harian sampai keputusan',
            'features' => [
                ['Decision Center', 'Menampilkan hal yang perlu ditindak, seperti tagihan jatuh tempo atau stok kedaluwarsa, lengkap dengan alasannya.'],
                ['Nexora Ask', 'Menjawab pertanyaan tentang penjualan, piutang, stok, atau saldo kas.'],
                ['Produksi terpantau', 'Work order, kartu kerja, pemeriksaan mutu, dan biaya produksi dalam satu modul.'],
                ['Persetujuan dan audit', 'Pengguna, peran, alur persetujuan, dan catatan perubahan data.'],
            ],
            'captions' => [
                'images/projects/system-erp/decision-center.jpg' => 'Decision Center: rekomendasi, tingkat kepentingan, dan buktinya',
                'images/projects/system-erp/neraca-saldo.jpg' => 'Neraca saldo dengan saringan tanggal, cabang, dan proyek',
                'images/projects/system-erp/stok.jpg' => 'Saldo stok per barang dan gudang',
                'images/projects/system-erp/manufaktur.jpg' => 'Ruang kerja manufaktur',
                'images/projects/system-erp/struktur-organisasi.jpg' => 'Struktur organisasi dan jumlah karyawan',
                'images/projects/system-erp/nexora-ask.jpg' => 'Nexora Ask: tanya jawab tentang data perusahaan',
            ],
            'gallery_note' => 'Tangkapan layar memakai data perusahaan demo.',
        ],
        'tpq-monitor' => [
            'owner' => null,
            'lead' => 'Pencatatan setoran hafalan dan kegiatan harian santri untuk pengurus TPQ.',
            'facts' => ['Klien' => 'Rumah Belajar Islam Bunayya', 'Jenis' => 'Aplikasi pencatatan', 'Pengguna' => 'Pengurus dan ustadz'],
            'background' => [
                'Setoran hafalan dan kehadiran santri berubah setiap hari, sehingga perlu dicatat di satu tempat yang bisa dibuka semua pengurus.',
                'TPQ Monitor menyimpan catatan itu per tahun ajaran dan semester. Akun dibuat oleh administrator, jadi hanya pengurus yang bisa masuk dan mengubah data.',
            ],
            'scope' => ['Input setoran hafalan', 'Presensi kegiatan', 'Data murid', 'Laporan per periode', 'Akun khusus pengurus'],
            'features_title' => 'Yang bisa dilakukan pengurus',
            'features' => [
                ['Mencatat setoran', 'Murid, materi, predikat, status, dan catatan dalam satu formulir.'],
                ['Mengisi presensi', 'Hadir, izin, sakit, atau alpa untuk tiap santri.'],
                ['Melihat yang belum setor', 'Dasbor menunjukkan murid yang belum setor hari ini.'],
                ['Membaca laporan', 'Total setoran, jumlah lulus dan perlu diulang, serta rekap per murid.'],
            ],
            'captions' => [
                'images/projects/tpq-monitor/dashboard.jpg' => 'Dasbor: ringkasan murid dan setoran terbaru',
                'images/projects/tpq-monitor/setoran.jpg' => 'Formulir input setoran hafalan',
                'images/projects/tpq-monitor/presensi.jpg' => 'Presensi kegiatan santri',
                'images/projects/tpq-monitor/laporan.jpg' => 'Laporan periode dan rekap per murid',
            ],
            'gallery_note' => 'Nama dan nomor induk santri sudah disamarkan.',
        ],
        'butik-online-yarka' => [
            'owner' => null,
            'lead' => 'Toko online busana muslimah: abaya, khimar, bergo, dan niqab, dengan keranjang dan pesan via WhatsApp.',
            'facts' => ['Klien' => 'Yarka Indonesia', 'Jenis' => 'Toko online', 'Pemesanan' => 'Keranjang dan WhatsApp'],
            'background' => [
                'Pembeli busana perlu melihat warna, ukuran, dan bahan dengan jelas sebelum memesan.',
                'Di situs Yarka, pengunjung menelusuri koleksi per kategori, membuka halaman produk, lalu memesan lewat keranjang atau langsung via WhatsApp.',
            ],
            'scope' => ['Beranda dan koleksi terbaru', 'Katalog dengan filter kategori', 'Halaman produk', 'Keranjang dan pesan WhatsApp', 'Galeri arsip koleksi', 'Pendaftaran buletin'],
            'features_title' => 'Dari melihat koleksi sampai memesan',
            'features' => [
                ['Katalog yang mudah disaring', 'Abaya, khimar, bergo, dan niqab dipisah per kategori.'],
                ['Produk yang jelas', 'Foto, harga, pilihan warna, ukuran, dan bahan di satu halaman.'],
                ['Pesan lewat WhatsApp', 'Pembeli bisa langsung berbicara dengan butik.'],
                ['Tampilan sesuai brand', 'Warna lembut dan huruf anggun mengikuti logo Yarka.'],
            ],
            'captions' => [
                'images/projects/yarka/beranda.jpg' => 'Beranda dengan logo dan tombol Jelajahi Koleksi',
                'images/projects/yarka/katalog.jpg' => 'Katalog dengan filter kategori dan pilihan warna',
                'images/projects/yarka/produk.jpg' => 'Halaman produk: foto, harga, warna, dan ukuran',
                'images/projects/yarka/sampul.jpg' => 'Logo Yarka Moslem Wear',
            ],
            'gallery_note' => null,
        ],
        'buku-ngaji-digital-belajar-yuk' => [
            'owner' => 'Belajar Yuk!!',
            'lead' => 'Guru ngaji mencatat bacaan, hafalan, dan tajwid santri setiap hari, dan rekapnya tersusun sendiri.',
            'facts' => ['Pemilik' => 'Belajar Yuk!!', 'Jenis' => 'Aplikasi pencatatan', 'Pengguna' => 'Guru ngaji'],
            'background' => [
                'Buku setoran kertas mudah hilang, dan rekapnya harus dihitung satu per satu.',
                'Buku Ngaji Digital mencatat nilai setiap pertemuan, lalu menyusun rekap mingguan dan bulanan tanpa hitungan manual.',
            ],
            'scope' => ['Catat setoran harian', 'Rekap pertemuan', 'Progres tiap murid', 'Daftar 114 surah', 'Penguncian akun setelah tiga kali salah kata sandi'],
            'features_title' => 'Membantu guru mengikuti tiap santri',
            'features' => [
                ['Nilai yang lengkap', 'Bacaan, hafalan, tajwid, dan kehadiran tercatat bersama.'],
                ['Grafik perkembangan', 'Naik turunnya nilai terlihat dari pertemuan ke pertemuan.'],
                ['Tanda perlu perhatian', 'Status menunjukkan murid yang maju atau perlu dibantu.'],
                ['Rujukan surah', 'Nama Arab, arti, dan jumlah ayat tersedia saat mencatat.'],
            ],
            'captions' => [
                'images/projects/buku-ngaji/catat-setoran.jpg' => 'Catat Setoran: murid, surah, dan nilai',
                'images/projects/buku-ngaji/rekap-pertemuan.jpg' => 'Rekap pertemuan dan grafik perkembangan',
                'images/projects/buku-ngaji/progres-murid.jpg' => 'Progres murid dan statusnya',
                'images/projects/buku-ngaji/al-quran.jpg' => 'Daftar 114 surah Al-Qur\'an',
            ],
            'gallery_note' => 'Nama murid sudah disamarkan.',
        ],
        'belajaryuk-akademik' => [
            'owner' => 'Belajar Yuk!!',
            'lead' => 'Katalog kelas online SD, SMP, dan SMA lewat Zoom atau Google Meet.',
            'facts' => ['Pemilik' => 'Belajar Yuk!!', 'Jenis' => 'Platform kelas online', 'Pengguna' => 'Siswa dan orang tua'],
            'background' => [
                'Orang tua ingin tahu jenjang, jadwal, dan harga kelas sebelum bertanya ke admin.',
                'BelajarYuk!! Akademik menampilkan harga dari awal. Setelah terdaftar, peserta melihat jadwal, tautan pertemuan, dan rekaman di halaman Kelas Saya.',
            ],
            'scope' => ['Katalog kelas SD, SMP, SMA', 'Program Agama, Tahsin, dan Tahfidz', 'Akun peserta', 'Halaman Kelas Saya', 'Jadwal, tautan, dan rekaman'],
            'features_title' => 'Dari memilih kelas sampai belajar',
            'features' => [
                ['Pilih jenjang', 'Kelas dikelompokkan untuk SD, SMP, dan SMA.'],
                ['Harga terbuka', 'Biaya tercantum sejak halaman pertama.'],
                ['Satu akun peserta', 'Semua kelas yang diikuti ada di satu tempat.'],
                ['Bisa diulang', 'Rekaman kelas dapat dibuka kembali.'],
            ],
            'captions' => [
                'images/projects/belajaryuk-akademik/beranda.jpg' => 'Beranda dengan pilihan jenjang',
                'images/projects/belajaryuk-akademik/daftar.jpg' => 'Halaman buat akun peserta',
                'images/projects/belajaryuk-akademik/sampul.jpg' => 'Logo BelajarYuk!! Akademik',
            ],
            'gallery_note' => null,
        ],
        'identitas-kedai-kopi-nusantara' => [
            'owner' => null,
            'lead' => 'Logo emblem, palet warna, dan kemasan untuk kedai kopi lokal.',
            'facts' => ['Jenis' => 'Identitas brand', 'Keterangan' => 'Desain contoh, bukan pesanan klien'],
            'background' => [
                'Kedai kopi perlu dikenali dari jauh, di papan nama maupun di cup yang dibawa pulang.',
                'Contoh ini memakai emblem bundar dengan biji kopi di tengah, dan warna cokelat, krem, serta hijau yang dipakai sama di semua media.',
            ],
            'scope' => ['Logo emblem', 'Palet warna', 'Pilihan huruf', 'Cup dan kemasan biji kopi', 'Kartu nama'],
            'features_title' => 'Satu gaya di semua media',
            'features' => [
                ['Emblem bundar', 'Tetap terbaca di cup, stiker, dan papan nama.'],
                ['Tiga warna latar', 'Logo siap dipakai di atas krem, cokelat, dan hijau.'],
                ['Pasangan huruf', 'Playfair Display untuk nama, Montserrat untuk keterangan.'],
            ],
            'captions' => [
                'images/projects/desain-contoh/kopi-1.jpg' => 'Logo emblem dan palet warna',
                'images/projects/desain-contoh/kopi-2.jpg' => 'Cup, kemasan biji kopi, dan kartu nama',
                'images/projects/desain-contoh/kopi-3.jpg' => 'Variasi warna dan huruf',
            ],
            'gallery_note' => 'Desain contoh, bukan pesanan klien.',
        ],
        'kampanye-ramadan-al-ikhlas' => [
            'owner' => null,
            'lead' => 'Poster utama, seri konten Instagram, dan story untuk kegiatan masjid selama Ramadan.',
            'facts' => ['Jenis' => 'Materi kampanye', 'Keterangan' => 'Desain contoh, bukan pesanan klien'],
            'background' => [
                'Kegiatan Ramadan banyak dan berurutan, jadi jamaah perlu langsung mengenali sumber informasinya.',
                'Contoh ini memakai hijau tua, emas, dan lentera yang berulang, sehingga poster dan konten harian terasa satu rangkaian.',
            ],
            'scope' => ['Poster utama', 'Enam konten Instagram', 'Tiga story Instagram', 'Palet dan ornamen'],
            'features_title' => 'Satu tema untuk sebulan penuh',
            'features' => [
                ['Poster utama', 'Membuka rangkaian dengan ucapan Marhaban ya Ramadan.'],
                ['Konten kegiatan', 'Imsakiyah, buka bersama, zakat, dan sepuluh malam terakhir.'],
                ['Format story', 'Ukuran tegak untuk layar ponsel, dengan teks singkat.'],
            ],
            'captions' => [
                'images/projects/desain-contoh/ramadan-1.jpg' => 'Poster utama Marhaban ya Ramadan',
                'images/projects/desain-contoh/ramadan-2.jpg' => 'Seri enam konten Instagram',
                'images/projects/desain-contoh/ramadan-3.jpg' => 'Tiga story pada layar ponsel',
            ],
            'gallery_note' => 'Desain contoh, bukan pesanan klien.',
        ],
        'rebranding-toko-jaya' => [
            'owner' => null,
            'lead' => 'Logo baru, papan nama, seragam, dan kartu nama untuk toko bangunan.',
            'facts' => ['Jenis' => 'Rebranding', 'Keterangan' => 'Desain contoh, bukan pesanan klien'],
            'background' => [
                'Toko bangunan sering dilihat dari jalan, sehingga namanya harus terbaca cepat.',
                'Contoh ini menggabungkan atap rumah dan huruf J menjadi satu tanda oranye yang kuat di atas warna gelap.',
            ],
            'scope' => ['Logo baru', 'Palet warna', 'Papan nama toko', 'Seragam dan topi', 'Kartu nama'],
            'features_title' => 'Mudah dikenali dari jalan',
            'features' => [
                ['Atap dan huruf J', 'Bidang usaha langsung terbaca dari logonya.'],
                ['Oranye dan hitam', 'Kontras tinggi untuk papan nama dan seragam.'],
                ['Dipakai seluruh tim', 'Polo, topi, dan kartu nama tampil senada.'],
            ],
            'captions' => [
                'images/projects/desain-contoh/bangunan-1.jpg' => 'Logo baru dan palet warna',
                'images/projects/desain-contoh/bangunan-2.jpg' => 'Papan nama di fasad toko',
                'images/projects/desain-contoh/bangunan-3.jpg' => 'Seragam polo, topi, dan kartu nama',
            ],
            'gallery_note' => 'Desain contoh, bukan pesanan klien.',
        ],
        'undangan-pernikahan-minimalis' => [
            'owner' => null,
            'lead' => 'Undangan cetak dan digital dengan hiasan daun yang lembut.',
            'facts' => ['Jenis' => 'Undangan cetak dan digital', 'Keterangan' => 'Desain contoh, bukan pesanan klien'],
            'background' => [
                'Undangan menjadi kesan pertama tamu, dan kini sering dibagikan lewat ponsel sekaligus dicetak.',
                'Contoh ini memakai satu gaya untuk keduanya: kertas putih gading, tulisan kaligrafi, dan ranting daun di sudut.',
            ],
            'scope' => ['Undangan cetak', 'Amplop bersegel lilin', 'Kartu kehadiran', 'Undangan digital'],
            'features_title' => 'Senada di kertas dan di layar',
            'features' => [
                ['Tulisan yang anggun', 'Nama mempelai menjadi pusat perhatian.'],
                ['Set lengkap', 'Kartu, amplop, dan kartu kehadiran dalam satu gaya.'],
                ['Versi ponsel', 'Informasi acara tetap mudah dibaca di layar kecil.'],
            ],
            'captions' => [
                'images/projects/desain-contoh/undangan-1.jpg' => 'Undangan cetak',
                'images/projects/desain-contoh/undangan-2.jpg' => 'Kartu, amplop, dan kartu kehadiran',
                'images/projects/desain-contoh/undangan-3.jpg' => 'Undangan digital di ponsel',
            ],
            'gallery_note' => 'Desain contoh, bukan pesanan klien.',
        ],
        'katalog-batik-lestari' => [
            'owner' => null,
            'lead' => 'Foto produk kain dan kemeja batik untuk katalog daring.',
            'facts' => ['Jenis' => 'Foto produk', 'Keterangan' => 'Gambar contoh AI, bukan hasil pemotretan'],
            'background' => [
                'Pembeli kain tidak bisa menyentuh barangnya, jadi foto harus menunjukkan motif, warna, dan teksturnya.',
                'Contoh gaya ini menggabungkan tiga sudut: tumpukan kain, kemeja jadi, dan detail motif dari dekat.',
            ],
            'scope' => ['Foto produk utama', 'Foto produk digantung', 'Foto detail motif'],
            'features_title' => 'Tiga sudut yang dibutuhkan katalog',
            'features' => [
                ['Produk utuh', 'Memperlihatkan bentuk dan pilihan warna.'],
                ['Saat dipakai', 'Kemeja di gantungan memberi gambaran ukuran dan potongan.'],
                ['Detail dekat', 'Benang dan motif terlihat jelas.'],
            ],
            'captions' => [
                'images/projects/fotografi-ai/batik-1.jpg' => 'Tumpukan kain batik terlipat',
                'images/projects/fotografi-ai/batik-2.jpg' => 'Kemeja batik di gantungan kayu',
                'images/projects/fotografi-ai/batik-3.jpg' => 'Detail motif batik',
            ],
            'gallery_note' => 'Gambar contoh AI, bukan hasil pemotretan.',
        ],
        'potret-keluarga-sore' => [
            'owner' => null,
            'lead' => 'Potret keluarga di luar ruangan dengan cahaya alami sore hari.',
            'facts' => ['Jenis' => 'Potret keluarga', 'Keterangan' => 'Gambar contoh AI, bukan hasil pemotretan'],
            'background' => [
                'Potret keluarga terasa hangat ketika semua orang bisa bergerak santai, tidak hanya berdiri menghadap kamera.',
                'Contoh gaya ini memanfaatkan cahaya rendah menjelang matahari terbenam di pantai, taman, dan sawah.',
            ],
            'scope' => ['Potret siluet', 'Potret santai di taman', 'Potret berjalan bersama'],
            'features_title' => 'Suasana yang ingin ditangkap',
            'features' => [
                ['Cahaya sore', 'Warna hangat tanpa lampu tambahan.'],
                ['Gerak alami', 'Berjalan, duduk, dan bergandengan tangan.'],
                ['Tempat bermakna', 'Lokasi dipilih sesuai cerita keluarga.'],
            ],
            'captions' => [
                'images/projects/fotografi-ai/keluarga-1.jpg' => 'Siluet keluarga di pantai',
                'images/projects/fotografi-ai/keluarga-2.jpg' => 'Duduk bersama di taman',
                'images/projects/fotografi-ai/keluarga-3.jpg' => 'Bergandengan di pematang sawah',
            ],
            'gallery_note' => 'Gambar contoh AI, bukan hasil pemotretan.',
        ],
        'wisuda-angkatan-2025' => [
            'owner' => null,
            'lead' => 'Dokumentasi suasana wisuda, dari halaman kampus sampai aula.',
            'facts' => ['Jenis' => 'Dokumentasi acara', 'Keterangan' => 'Gambar contoh AI, bukan hasil pemotretan'],
            'background' => [
                'Acara wisuda berlangsung sekali dan bergerak cepat, jadi momen pentingnya perlu direncanakan sebelum hari acara.',
                'Contoh gaya ini menunjukkan dua sisi acara: kegembiraan di luar ruangan dan kekhidmatan di dalam aula.',
            ],
            'scope' => ['Suasana luar ruangan', 'Suasana aula', 'Momen bersama'],
            'features_title' => 'Dua sisi dari satu hari',
            'features' => [
                ['Momen puncak', 'Toga dilempar bersama di bawah cahaya matahari.'],
                ['Suasana aula', 'Barisan wisudawan dan kemegahan ruangan dalam satu bingkai.'],
            ],
            'captions' => [
                'images/projects/fotografi-ai/wisuda-1.jpg' => 'Wisudawan di halaman kampus',
                'images/projects/fotografi-ai/wisuda-3.jpg' => 'Suasana aula wisuda',
            ],
            'gallery_note' => 'Gambar contoh AI, bukan hasil pemotretan.',
        ],
    ];

    /** @return array<string, mixed>|null */
    public static function for(string $slug): ?array
    {
        return self::STORIES[$slug] ?? null;
    }

    /** Pemilik atau nama aplikasi untuk karya yang tidak punya klien. */
    public static function owner(string $slug): ?string
    {
        return self::STORIES[$slug]['owner'] ?? null;
    }

    /**
     * Baris "Nama modul: uraian" di deskripsi karya, untuk ditampilkan sebagai daftar.
     *
     * @return list<array{0: string, 1: string}>
     */
    public static function modules(?string $description): array
    {
        preg_match_all('/^([^:.\n]{3,30}): (.+)$/mu', (string) $description, $matches, PREG_SET_ORDER);

        return array_map(fn (array $m) => [$m[1], Str::ucfirst(trim($m[2]))], $matches);
    }
}
