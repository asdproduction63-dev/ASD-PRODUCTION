# Deploy ke Railway

Railway mengenali proyek ini sebagai Laravel (builder Railpack): dependensi dan `npm run build`
dijalankan saat build; migrasi, `storage:link`, dan cache Laravel dijalankan setiap kali server mulai.
Tidak perlu Dockerfile, `railway.json`, atau pre-deploy command.

## Langkah

1. Di Railway buat project baru, lalu tambahkan **PostgreSQL**.
2. Tambahkan service dari repo GitHub ini, branch `main`.
3. Di service website, buka **Settings > Networking** dan buat domain publik.
4. Buat kunci aplikasi di komputer: `php artisan key:generate --show`. Simpan baik-baik dan jangan
   diganti setelah website berjalan.
5. Isi **Variables** dari `.env.railway.example`, termasuk `APP_KEY`. Kalau nama service database
   bukan `Postgres`, sesuaikan `DB_URL`.
6. Tambahkan **Volume** ke service website dengan mount path `/app/storage/app`. Unggahan gambar dan
   file materi hilang saat deploy ulang tanpa volume ini.
7. Isi **Healthcheck Path** dengan `/up`, lalu deploy.
8. Setelah deploy pertama berhasil, isi data awal **sekali saja** lewat [Railway CLI](https://docs.railway.com/cli):

   ```sh
   railway link
   railway ssh
   php artisan db:seed --force
   ```

   Di mode produksi perintah ini hanya mengisi layanan, katalog kelas, dan karya website asli.
   Jangan diulang tanpa perlu: data karya website itu akan kembali ke isi bawaan.

## Setelah online

- Buka beranda, `/karya`, dan `/kontak`; pastikan gambar dan tampilan muncul.
- Buka `/admin/belajar-yuk`: harus 404. Kalau terbuka, `APP_ENV` belum `production`.
- Pakai domain sendiri: tambahkan di Networking, lalu ubah `APP_URL`.
- Pasang batas pemakaian di pengaturan workspace. Website berhenti bila batas itu tercapai.

## Batasan

- Data SQLite lokal tidak ikut pindah.
- Service dengan volume berhenti sebentar setiap kali deploy ulang.
- `MAIL_MAILER=log`: email belum benar-benar terkirim.
