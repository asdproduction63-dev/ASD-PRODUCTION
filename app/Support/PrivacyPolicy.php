<?php

namespace App\Support;

/**
 * Isi kebijakan privasi dalam dua bahasa. Kedua versi harus selalu sama maknanya.
 *
 * Teks ini menggambarkan perilaku situs saat ini. Perbarui (beserta UPDATED_AT) bila formulir mulai
 * disimpan ke database, atau bila analitik, iklan, pembayaran, atau pihak ketiga baru ditambahkan.
 */
class PrivacyPolicy
{
    public const UPDATED_AT = '2026-12-30';

    /** @return array{title: string, accent: string, description: string, intro: string, updated_label: string, toc_label: string, contact_label: string, sections: list<array{id: string, title: string, paragraphs?: list<string>, items?: list<string>, contact?: bool}>} */
    public static function content(string $locale): array
    {
        return $locale === 'en' ? self::english() : self::indonesian();
    }

    private static function indonesian(): array
    {
        $idle = (int) config('session.lifetime');

        return [
            'title' => 'Kebijakan',
            'accent' => 'Privasi',
            'description' => 'Data pribadi yang diminta website ASD Production dan Belajar Yuk!!, kegunaannya, dan cara meminta data dihapus.',
            'intro' => 'Halaman ini menjelaskan data pribadi yang Anda berikan lewat website ASD Production, termasuk Belajar Yuk!!, dan apa yang saya lakukan dengan data itu. Pengelolanya adalah Alif Septiandy David.',
            'updated_label' => 'Terakhir diperbarui',
            'toc_label' => 'Isi halaman',
            'contact_label' => 'Kontak privasi',
            'sections' => [
                ['id' => 'data', 'title' => 'Data yang diminta', 'items' => [
                    'Formulir kontak: nama, email, layanan yang diminati, isi pesan, dan nomor WhatsApp bila diisi.',
                    'Pendaftaran kelas online: nama peserta, jenjang, email, nomor WhatsApp, serta nama orang tua atau wali dan catatan bila diisi.',
                    'Pengajuan kelas private: nama siswa, jenjang, mata pelajaran, wilayah, alamat rumah, pilihan jadwal, nama pemohon, nomor WhatsApp, serta email dan catatan bila diisi.',
                    'Akun peserta: nama, email, nomor WhatsApp bila ada, password yang disimpan dalam bentuk hash, kelas yang diikuti, masa akses, dan catatan admin.',
                    'Data teknis: alamat IP, jenis browser, dan waktu aktivitas terakhir, untuk menjalankan sesi dan membatasi percobaan masuk atau kiriman yang berlebihan.',
                ]],
                ['id' => 'formulir', 'title' => 'Setelah formulir dikirim', 'paragraphs' => [
                    'Website memeriksa isian formulir, lalu menyusunnya menjadi pesan. Isian itu hanya tersimpan sementara di sesi browser Anda supaya pesannya bisa ditampilkan, dan tidak dimasukkan ke daftar pelanggan atau peserta di website.',
                    'Pesan baru sampai ke saya setelah Anda mengirimnya sendiri lewat WhatsApp atau email. Sejak saat itu pesan tersimpan di percakapan WhatsApp atau kotak masuk email ASD Production.',
                ]],
                ['id' => 'kegunaan', 'title' => 'Kegunaan data', 'items' => [
                    'Menjawab pertanyaan dan menyusun penawaran.',
                    'Mengatur kelas, jadwal, dan kunjungan guru ke rumah.',
                    'Membuka akses peserta ke kelas dan materinya.',
                    'Menjaga website dari spam dan percobaan masuk yang tidak sah.',
                ]],
                ['id' => 'cookie', 'title' => 'Cookie', 'paragraphs' => [
                    "Website memakai cookie sesi dan cookie keamanan formulir. Keduanya berakhir setelah {$idle} menit tanpa aktivitas. Bila Anda memilih \"Ingat saya\" saat masuk, ada satu cookie tambahan supaya Anda tetap masuk di perangkat itu sampai keluar dari akun.",
                    'Browser juga menyimpan penanda bahwa animasi pembuka sudah tampil. Penanda ini hilang saat tab ditutup. Website ini tidak memasang cookie iklan atau alat analitik.',
                ]],
                ['id' => 'pihak-lain', 'title' => 'Pihak yang ikut menerima data', 'paragraphs' => [
                    'Saya tidak menjual data pribadi. Data kelas private, termasuk alamat, dibagikan hanya kepada guru yang akan mengajar. Penyedia hosting memproses data yang diperlukan untuk menjalankan website.',
                    'WhatsApp dan layanan email memproses pesan yang Anda kirim menurut kebijakan mereka sendiri. Sebagian tautan kelas membuka situs Belajar Yuk!! yang terpisah, dan halaman ini tidak mencakup data yang Anda isi di sana.',
                ]],
                ['id' => 'anak', 'title' => 'Data anak', 'paragraphs' => [
                    'Banyak peserta Belajar Yuk!! masih anak-anak. Pendaftaran untuk peserta di bawah 18 tahun harus dilakukan atau disetujui oleh orang tua atau wali. Orang tua atau wali boleh meminta data anaknya dilihat, diperbaiki, atau dihapus.',
                ]],
                ['id' => 'penyimpanan', 'title' => 'Penyimpanan dan keamanan', 'paragraphs' => [
                    'Data disimpan selama masih diperlukan untuk percakapan, pekerjaan, atau kelas yang berjalan, atau selama diwajibkan hukum. Anda boleh meminta penghapusan lebih awal.',
                    'Halaman peserta hanya bisa dibuka setelah masuk, dan file materi memakai tautan yang kedaluwarsa. Tidak ada sistem yang sepenuhnya aman, jadi gunakan password yang berbeda dari akun lain.',
                ]],
                ['id' => 'hak', 'title' => 'Hak Anda', 'paragraphs' => [
                    'Sesuai Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi, Anda boleh meminta salinan data, memperbaikinya, menghapusnya, atau menarik persetujuan. Saya mungkin perlu memastikan identitas Anda dulu supaya data tidak jatuh ke orang lain.',
                    'Kirim permintaan atau pertanyaan lewat kontak berikut.',
                ], 'contact' => true],
                ['id' => 'perubahan', 'title' => 'Perubahan halaman ini', 'paragraphs' => [
                    'Bila cara website memakai data berubah, saya memperbarui halaman ini dan tanggal di bagian atas.',
                ]],
            ],
        ];
    }

    private static function english(): array
    {
        $idle = (int) config('session.lifetime');

        return [
            'title' => 'Privacy',
            'accent' => 'Policy',
            'description' => 'The personal data the ASD Production and Belajar Yuk!! website asks for, how it is used, and how to have it deleted.',
            'intro' => 'This page explains the personal data you give through the ASD Production website, including Belajar Yuk!!, and what I do with it. The website is run by Alif Septiandy David.',
            'updated_label' => 'Last updated',
            'toc_label' => 'On this page',
            'contact_label' => 'Privacy contact',
            'sections' => [
                ['id' => 'data', 'title' => 'Data the website asks for', 'items' => [
                    'Contact form: name, email, the service you are interested in, your message, and a WhatsApp number if you enter one.',
                    'Online class registration: student name, level, email, WhatsApp number, plus a parent or guardian name and notes if you enter them.',
                    'Private class request: student name, level, subject, area, home address, preferred schedule, requester name, WhatsApp number, plus email and notes if you enter them.',
                    'Student account: name, email, WhatsApp number if available, a hashed password, enrolled classes, access period, and admin notes.',
                    'Technical data: IP address, browser type, and time of last activity, used to run sessions and limit excessive logins or submissions.',
                ]],
                ['id' => 'forms', 'title' => 'After you submit a form', 'paragraphs' => [
                    'The website checks your entries and turns them into a message. The entries are held temporarily in your browsing session so the message can be shown to you. They are not added to a customer or student list on the website.',
                    'The message reaches me only after you send it yourself through WhatsApp or email. From then on it is kept in the ASD Production WhatsApp chat or email inbox.',
                ]],
                ['id' => 'use', 'title' => 'How the data is used', 'items' => [
                    'To answer questions and prepare quotes.',
                    'To arrange classes, schedules, and home visits by a teacher.',
                    'To give students access to their classes and materials.',
                    'To protect the website from spam and unauthorized logins.',
                ]],
                ['id' => 'cookies', 'title' => 'Cookies', 'paragraphs' => [
                    "The website uses a session cookie and a form security cookie. Both expire after {$idle} minutes without activity. If you choose \"Ingat saya\" (remember me) when logging in, one more cookie keeps you logged in on that device until you log out.",
                    'Your browser also stores a marker showing that the opening animation has played. It disappears when you close the tab. This website does not set advertising cookies or use analytics tools.',
                ]],
                ['id' => 'sharing', 'title' => 'Who else receives data', 'paragraphs' => [
                    'I do not sell personal data. Private class details, including the address, are shared only with the teacher who will give the lessons. The hosting provider processes the data needed to run the website.',
                    'WhatsApp and email services process the messages you send under their own policies. Some class links open separate Belajar Yuk!! sites, and this page does not cover data you enter there.',
                ]],
                ['id' => 'children', 'title' => 'Children\'s data', 'paragraphs' => [
                    'Many Belajar Yuk!! students are children. A parent or guardian must make or approve the registration of a student under 18. Parents and guardians may ask to see, correct, or delete their child\'s data.',
                ]],
                ['id' => 'storage', 'title' => 'Storage and security', 'paragraphs' => [
                    'Data is kept for as long as it is needed for an ongoing conversation, project, or class, or as long as the law requires. You may ask for it to be deleted sooner.',
                    'Student pages open only after login, and material files use links that expire. No system is completely secure, so use a password that you do not use elsewhere.',
                ]],
                ['id' => 'rights', 'title' => 'Your rights', 'paragraphs' => [
                    'Under Indonesian Law Number 27 of 2022 on Personal Data Protection, you may ask for a copy of your data, correct it, delete it, or withdraw your consent. I may need to confirm your identity first so the data does not go to someone else.',
                    'Send requests or questions through the contacts below.',
                ], 'contact' => true],
                ['id' => 'changes', 'title' => 'Changes to this page', 'paragraphs' => [
                    'If the way the website uses data changes, I update this page and the date at the top.',
                ]],
            ],
        ];
    }
}
