# Fresh Consultant

Tema dan plugin WordPress untuk tes Fullstack Website Developer PT Arena Wisata Mandiri. Demo mencakup katalog pelatihan, halaman detail, pendaftaran tiga langkah, serta pengelolaan permintaan di WP Admin.

## Prasyarat

- PHP 8.3 dengan ekstensi `mysqli`, `mbstring`, dan `intl`.
- MySQL 8.0 atau lebih baru. Lingkungan proyek memakai MySQL 9.6.0 melalui FlyEnv.
- WP-CLI dan Git. Demo diuji dengan WordPress 7.1.5 dan WP-CLI 3.0.1.

## Instalasi lokal

1. Salin repositori dan masuk ke root proyek.

   ```bash
   git clone https://github.com/onicyborg/test-fullstack-pt-arena-wisata-mandiri.git
   cd test-fullstack-pt-arena-wisata-mandiri
   wp core download --version=7.1.5
   ```

2. Jalankan MySQL. Buat database kosong bernama `arena_wisata_wp` dari layar **Databases** di phpMyAdmin atau panel MySQL FlyEnv. Gunakan akun MySQL lokal yang punya akses ke database itu. Sesuaikan nilai variabel di bawah bila penyiapan lokal berbeda. WP-CLI akan meminta kata sandi database dan kata sandi admin WordPress secara terpisah.

   ```bash
   FC_DB_NAME=arena_wisata_wp
   FC_DB_USER=root
   FC_DB_HOST=127.0.0.1:3306
   FC_SITE_URL=http://127.0.0.1:8081

   wp config create --dbname="$FC_DB_NAME" --dbuser="$FC_DB_USER" --dbhost="$FC_DB_HOST" --dbcharset=utf8mb4 --prompt=dbpass --quiet
   wp core install --url="$FC_SITE_URL" --title="Fresh Consultant" --admin_user=onicyborg --admin_email=admin@example.test --skip-email --locale=en_US --prompt=admin_password --quiet
   ```

3. Aktifkan plugin dan tema, atur permalink, lalu buat halaman pendaftaran sekali.

   ```bash
   wp plugin activate fresh-consultant-core
   wp theme activate fresh-consultant
   wp rewrite structure '/%postname%/'
   wp rewrite flush
   wp post create --post_type=page --post_status=publish --post_title=Pendaftaran --post_name=pendaftaran
   ```

4. Isi database dengan 26 pelatihan fiktif, masing-masing 13 entri Sertifikasi dan Non Sertifikasi. Impor foto kategori sebagai **Featured Image** untuk entri demo yang belum memiliki foto. Gunakan nama admin yang dibuat saat instalasi bila berbeda dari contoh.

   ```bash
   wp eval-file fixtures/training-demo.php --user=onicyborg
   wp eval-file fixtures/training-images.php --user=onicyborg
   wp server --host=127.0.0.1 --port=8081
   ```

   Biarkan terminal server terbuka. Jika port 8081 sudah dipakai, pilih port lain untuk `FC_SITE_URL` dan perintah server.

## Alur demo

| Halaman | Cara menguji |
| --- | --- |
| [Katalog](http://127.0.0.1:8081/) | Cari kata kunci, gabungkan metode dan kota, lalu uji paginasi Sertifikasi serta Non Sertifikasi. |
| [Detail Keselamatan Dasar](http://127.0.0.1:8081/pelatihan/demo-keselamatan-dasar/) | Bandingkan ringkasan jadwal dengan kartu katalog. Uji modul, rekomendasi, dan formulir singkat. |
| [Pendaftaran](http://127.0.0.1:8081/pendaftaran/) | Isi judul sendiri atau masuk melalui CTA pelatihan agar judul terisi otomatis. Lanjutkan ke Data Kontak dan Tinjau dan Kirim. |
| [WP Admin](http://127.0.0.1:8081/wp-admin/) | Masuk dengan akun admin yang dibuat saat instalasi. Buka **Pelatihan** untuk mengubah jadwal dan **Permintaan Pelatihan** untuk melihat kiriman. |

Pakai data fiktif saat menguji formulir. Kedua formulir mencatat permintaan di WP Admin. Core WordPress, `wp-config.php`, kredensial, unggahan lokal, dan dump database berada di luar version control.

## Pengerjaan dan bantuan AI

Kandidat menyiapkan database lokal melalui phpMyAdmin, memasang WordPress, mengaktifkan tema dan plugin, serta menerapkan bagian katalog, detail, dan formulir secara manual mengikuti panduan pengerjaan. Codex membantu menyusun breakdown, menulis contoh kode, menerapkan revisi visual dari mockup, memasang halaman pendaftaran tiga langkah, memperbaiki validasi, dan menjalankan verifikasi. ImageGen digunakan untuk merekonstruksi foto hero katalog dari mockup dan membuat tiga foto kategori untuk data demo.

Rincian perubahan, sumber aset, perintah, dan hasil uji ada di [work log](docs/work-log.md). Spesifikasi awal ada di [Project Brief](docs/project-brief.md), [PRD](docs/prd.md), dan [SRS](docs/srs.md).
