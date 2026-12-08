# Log pengerjaan Fresh Consultant

## 8 Desember 2026 — Breakdown fase proyek

Project Brief, PRD, dan SRS dijabarkan menjadi lima fase, dari analisis hingga pengiriman. Setiap fase memiliki daftar pekerjaan, prasyarat jika ada, dan indikator lulus yang bisa diperiksa. Breakdown selesai dan fase setup siap dimulai.

## Pencatatan mulai fase setup

Tambahkan entri bertanggal untuk setiap pekerjaan. Catat langkah yang dilakukan dan alasannya, perintah terminal beserta hasilnya, path file dan diff kode sebelum serta sesudah, urutan menu dan tombol di layar, serta hasil verifikasi. Sertakan tangkapan layar bila tersedia dan hash commit setelah dibuat. Jika ada kegagalan, catat penyebab yang diketahui, langkah perbaikan, dan hasil percobaan ulang. Gunakan placeholder untuk kredensial dan data pribadi.

## 8 Desember 2026 — Rencana manual Fase 02

**Status.** Fase 02 lulus pada 8 Desember 2026. Database dan WordPress disiapkan secara manual oleh pengguna. Hasil pemeriksaan tercatat di akhir entri ini.

### 1. Buat database dari layar phpMyAdmin

1. Pastikan MySQL FlyEnv aktif. Buka [phpMyAdmin](http://phpmyadmin.test:8080/) dan masuk dengan akun MySQL yang sudah kamu gunakan, misalnya `root`. Pakai kata sandi akun tersebut.
2. Klik **Databases**. Pada bagian **Create database**, isi **Database name** dengan `arena_wisata_wp`. Pilih collation `utf8mb4_unicode_ci`, lalu klik **Create**.
3. Buka `arena_wisata_wp` dari sidebar dan pastikan belum ada tabel. Catat nama database, nama pengguna MySQL, host `127.0.0.1`, port `3306`, dan hasil pemeriksaan. Simpan kata sandi secara lokal.
4. Saat mengisi installer WordPress pada langkah 4, gunakan akun MySQL yang sama. Jika akun yang dipakai adalah `root`, batasi pemakaiannya untuk instalasi lokal ini. Untuk deployment, gunakan akun aplikasi dengan hak akses khusus ke database WordPress.

### 2. Siapkan pengecualian Git di root proyek

Buat file `.gitignore` di root dengan aturan berikut. `fixtures/` disiapkan untuk pekerjaan fase katalog.

```gitignore
/*
!/.gitignore
!/README.md
!/docs/
!/source/
!/fixtures/
!/wp-content/

/wp-content/*
!/wp-content/themes/
!/wp-content/plugins/

/wp-content/themes/*
!/wp-content/themes/fresh-consultant/

/wp-content/plugins/*
!/wp-content/plugins/fresh-consultant-core/

.env
.env.*
*.sql
*.sql.*
*.log
```

### 3. Unduh core WordPress dan jalankan server lokal

Dari terminal, jalankan perintah berikut. PHP 8.3 FlyEnv dipilih untuk server pengembangan lokal. Biarkan terminal server terbuka dan pakai terminal kedua untuk perintah selanjutnya.

```bash
cd "/home/geats/Project/PT Arena Wisata Mandiri"
export PATH="$HOME/.config/FlyEnv/app/static-php-8.3.32/bin:$PATH"
php -v
wp cli version
wp core download && wp core version && wp server --host=127.0.0.1 --port=8081
```

**Catatan pengerjaan.** Percobaan dengan `wp core download --locale=id_ID` pada WP-CLI 3.0.1 menghasilkan `Error: The requested locale (id_ID) was not found.` Gunakan `wp core download` untuk mengambil paket default berbahasa Inggris.

WordPress diakses di [127.0.0.1:8081](http://127.0.0.1:8081/). Database tetap memakai MySQL FlyEnv di port 3306. Untuk menjalankan situs lagi, gunakan perintah server yang sama dari root proyek. [Unduh core](https://developer.wordpress.org/cli/commands/core/download/) · [Server lokal WP-CLI](https://developer.wordpress.org/cli/commands/server/)

### 4. Selesaikan instalasi di layar WordPress

1. Buka URL WordPress. Jika layar pemilihan bahasa muncul, pilih **English (United States)** lalu klik **Continue** untuk memulai konfigurasi. [Panduan bahasa WordPress](https://developer.wordpress.org/advanced-administration/before-install/in-your-language/)
2. Isi nama database `arena_wisata_wp`, pengguna MySQL yang dipakai pada langkah 1 (misalnya `root`), kata sandi akun tersebut, host database `127.0.0.1:3306`, dan awalan tabel `wp_`. Klik **Submit** lalu **Run the installation**.
3. Isi judul situs **Fresh Consultant**, nama pengguna admin WordPress `onicyborg`, kata sandi admin yang disimpan secara lokal, dan email lokal yang sesuai. Klik **Install WordPress** dan masuk ke [WP Admin](http://127.0.0.1:8081/wp-admin/).
4. Buka **Settings → Permalinks**, pilih **Post name**, lalu klik **Save Changes**. Buka satu tulisan dari menu **Posts → All Posts → View** untuk memastikan URL berbasis slug tampil dengan benar. Periksa juga bahwa tabel dengan awalan `wp_` telah dibuat di database. [Panduan instalasi WordPress](https://developer.wordpress.org/advanced-administration/before-install/howto-install/)

**Catatan untuk laporan pengumpulan.** Nama pengguna admin WordPress yang dilaporkan pengguna adalah `onicyborg`. Gunakan placeholder `<WP_ADMIN_PASSWORD>` untuk kata sandi.

### 5. Buat dan aktifkan tema serta plugin

Dari root proyek di terminal kedua, siapkan direktori yang akan dilacak.

```bash
cd "/home/geats/Project/PT Arena Wisata Mandiri"
export PATH="$HOME/.config/FlyEnv/app/static-php-8.3.32/bin:$PATH"
mkdir -p wp-content/themes/fresh-consultant wp-content/plugins/fresh-consultant-core fixtures
touch fixtures/.gitkeep
```

Buat `wp-content/themes/fresh-consultant/style.css`.

```css
/*
Theme Name: Fresh Consultant
Version: 0.1.0
Text Domain: fresh-consultant
*/
```

Buat `wp-content/themes/fresh-consultant/index.php`.

```php
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo esc_html( wp_get_document_title() ); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<main>
    <h1><?php bloginfo( 'name' ); ?></h1>
    <?php while ( have_posts() ) : the_post(); ?>
        <article>
            <h2><?php the_title(); ?></h2>
            <?php the_content(); ?>
        </article>
    <?php endwhile; ?>
</main>
<?php wp_footer(); ?>
</body>
</html>
```

Buat `wp-content/plugins/fresh-consultant-core/fresh-consultant-core.php`.

```php
<?php
/**
 * Plugin Name: Fresh Consultant Core
 * Version: 0.1.0
 * Text Domain: fresh-consultant-core
 */

defined( 'ABSPATH' ) || exit;
```

Di WP Admin, buka **Appearance → Themes**, lalu aktifkan **Fresh Consultant**. Buka **Plugins → Installed Plugins**, lalu aktifkan **Fresh Consultant Core**. Muat ulang beranda dan lihat nama situs serta tulisan contoh. [Struktur tema klasik](https://developer.wordpress.org/themes/classic-themes/your-first-theme/) · [Header plugin](https://developer.wordpress.org/plugins/plugin-basics/header-requirements/)

### 6. Verifikasi hasil dan tutup Fase 02

Jalankan dari root proyek di terminal kedua.

```bash
php -l wp-content/themes/fresh-consultant/index.php
php -l wp-content/plugins/fresh-consultant-core/fresh-consultant-core.php
wp core is-installed && wp core version
wp option get siteurl
wp option get permalink_structure
wp theme get fresh-consultant --fields=name,status,version
wp plugin get fresh-consultant-core --fields=name,status,version
git check-ignore wp-config.php wp-admin/index.php wp-includes/version.php wp-content/uploads/example.jpg backup.sql
git status --short --untracked-files=all
```

- [x] Beranda dan WP Admin terbuka, serta instalasi memakai database FlyEnv yang dipilih.
- [x] Tema dan plugin berstatus aktif. Kedua file PHP lulus lint, beranda terbuka tanpa galat, dan URL tulisan berbasis slug berfungsi.
- [x] `git check-ignore` menampilkan seluruh path contoh. `git status` menampilkan kode tema, plugin, dan lokasi fixture, tanpa core, kredensial, unggahan, atau dump.
- [x] Catat hasil aktual, versi PHP, WordPress dan MySQL, URL, langkah di layar, file yang dibuat, dan perubahan dari rencana ini di bawah entri. Beri tanda lulus pada [indikator Fase 02](phases/02-setup-wordpress.md#indikator-lulus) setelah semua pemeriksaan berhasil.
- [x] Setelah meninjau daftar perubahan yang akan masuk Git, buat commit fase dengan pesan `chore: scaffold local WordPress project` dan catat hash-nya.

### Hasil verifikasi 8 Desember 2026

- WordPress 7.1.5 berjalan di `http://127.0.0.1:8081/` dari root proyek dengan PHP 8.3.32 dan locale `en_US`. Database `arena_wisata_wp` bisa diakses melalui MySQL FlyEnv 9.6.0 di `127.0.0.1:3306`.
- Di browser, buka **WP Admin**, isi kredensial admin lokal, lalu klik **Log In**. Dashboard terbuka sebagai `onicyborg`. Beranda menampilkan tema **Fresh Consultant** dan tulisan contoh. **Fresh Consultant Core** terverifikasi aktif melalui WP-CLI.
- Struktur permalink awal kosong. Ubah ke **Post name** melalui WP-CLI dan muat ulang aturan rewrite. Setelah itu, `/hello-world/` membuka tulisan contoh dengan HTTP 200. Perubahan ini tersimpan di database lokal.
- Lint kedua file PHP dan checksum core WordPress lulus. `.gitignore`, dua file tema, satu file plugin, serta `fixtures/.gitkeep` sesuai dengan panduan. Pemeriksaan Git mengecualikan core, `wp-config.php`, `.env`, unggahan, dan dump SQL.

```bash
wp config get DB_NAME
wp config get DB_HOST
wp db query 'SELECT VERSION()' --skip-column-names
wp user list --role=administrator --fields=user_login,roles
wp rewrite structure '/%postname%/'
wp rewrite flush
wp option get permalink_structure
wp eval 'printf("%s\n", get_locale());'
wp core verify-checksums
git check-ignore wp-config.php wp-settings.php wp-admin/index.php wp-includes/version.php wp-content/uploads/example.jpg .env backup.sql backup.sql.gz
```

### Commit Fase 02

Commit setup `36c8503` (`chore: scaffold local WordPress project`) memuat fondasi tema dan plugin, aturan Git, direktori fixture, breakdown fase, dan hasil verifikasi. Pemeriksaan perubahan yang disiapkan untuk commit memastikan konfigurasi lokal dan kredensial tidak ikut tercatat.

```bash
git diff --cached --check
git commit -m "chore: scaffold local WordPress project"
git push origin main
git ls-remote --exit-code origin refs/heads/main
```
