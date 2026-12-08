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

## 8 Desember 2026 — Rencana manual Fase 03

**Status.** Fase 02 lulus. Tema katalog dan detail Fase 03 sudah diterapkan di proyek dan direvisi mengikuti mockup. Blok kode tema di bawah mengikuti isi file saat ini. Verifikasi visual dicatat pada akhir entri. Acuan pengerjaan ada di [Fase 03](phases/03-katalog-dan-detail.md), [PRD](prd.md), dan [SRS](srs.md).

**Uji panduan.** Di salinan WordPress terpisah, PHP lulus lint dan fixture menghasilkan 26 ID yang sama setelah dimuat ulang. Filter, paginasi independen, jadwal, rekomendasi, serta respons 404 diperiksa melalui HTTP. Hook penyimpanan menerima jadwal valid dan mempertahankan jadwal lama saat tanggal ditolak. Di browser, katalog menampilkan 1, 2, dan 3 kolom pada 360, 768, dan 1440 piksel. Menu serta akordeon terbuka dengan Enter dan kedua halaman tidak mengalami gulir horizontal.

Gunakan urutan ini saat mengulang setup dari kerangka Fase 02. Untuk file baru, tempel kode dari baris 1. Untuk file yang sudah ada, cocokkan nomor baris serta teks penandanya sebelum mengedit. Nomor baris mengacu pada kerangka Fase 02 dari commit `36c8503`. Jika isi file di komputermu sudah berubah, gunakan teks penanda untuk menemukan lokasi yang sama.

### 1. Siapkan lingkungan lokal

Pastikan MySQL FlyEnv aktif. Jalankan server dari terminal pertama jika port 8081 belum dipakai oleh WordPress.

```bash

cd "/home/geats/Project/PT Arena Wisata Mandiri"
export PATH="$HOME/.config/FlyEnv/app/static-php-8.3.32/bin:$PATH"
wp server --host=127.0.0.1 --port=8081
```

Buka terminal kedua untuk semua perintah selanjutnya. Periksa situs, tema, plugin, dan ekstensi PHP yang akan dipakai untuk format tanggal serta pencarian.

```bash

cd "/home/geats/Project/PT Arena Wisata Mandiri"
export PATH="$HOME/.config/FlyEnv/app/static-php-8.3.32/bin:$PATH"
git status --short --branch
wp core is-installed
wp option get siteurl
wp theme get fresh-consultant --fields=name,status
wp plugin get fresh-consultant-core --fields=name,status
php -m | rg '^(intl|mbstring)$'
```

**Cek sebelum lanjut.** [Beranda](http://127.0.0.1:8081/) dan [WP Admin](http://127.0.0.1:8081/wp-admin/) terbuka, tema dan plugin aktif, serta terminal menampilkan `intl` dan `mbstring`.

### 2. Daftarkan pelatihan dan klasifikasinya

Kode ini menambahkan menu **Pelatihan** dengan editor klasik. Tipe konten menyimpan judul, deskripsi, dan gambar unggulan. Metode, sertifikasi, serta lokasi akan dikelola lewat editor khusus pada langkah 3.

```bash
mkdir -p wp-content/plugins/fresh-consultant-core/includes
```

#### `wp-content/plugins/fresh-consultant-core/includes/training.php`

File yang sudah kamu buat masih kosong saat panduan diperbarui. Tempel kode berikut mulai baris 1.

```php
<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', 'fc_register_training' );

function fc_register_training() {
    register_post_type( 'pelatihan', array(
        'labels' => array(
            'name'          => 'Pelatihan',
            'singular_name' => 'Pelatihan',
            'add_new_item'  => 'Add Training',
            'edit_item'     => 'Edit Training',
        ),
        'public'        => true,
        'has_archive'   => false,
        'rewrite'       => array( 'slug' => 'pelatihan', 'with_front' => false ),
        'supports'      => array( 'title', 'editor', 'thumbnail' ),
        'menu_icon'     => 'dashicons-welcome-learn-more',
    ) );

    $taxonomies = array(
        'kategori_pelatihan' => array( 'Kategori Pelatihan', true ),
        'metode_pelatihan'   => array( 'Metode Pelatihan', false ),
        'jenis_sertifikasi'  => array( 'Jenis Sertifikasi', false ),
        'lokasi_pelatihan'   => array( 'Lokasi Pelatihan', false ),
    );
    foreach ( $taxonomies as $key => list( $label, $native_box ) ) {
        register_taxonomy( $key, 'pelatihan', array(
            'label'             => $label,
            'public'            => false,
            'show_ui'           => true,
            'show_admin_column' => true,
            'hierarchical'      => true,
            'meta_box_cb'       => $native_box ? null : false,
            'show_in_quick_edit'=> $native_box,
            'rewrite'           => false,
        ) );
    }
}

function fc_training_fields() {
    return array(
        'certificate'   => 'Certificate information',
        'curriculum'    => 'Curriculum (one module per line: title | description)',
        'requirements'  => 'Requirements',
        'facilities'    => 'Facilities',
        'training_method' => 'Training method description',
    );
}

function fc_training_terms( $post_id, $taxonomy ) {
    $terms = get_the_terms( $post_id, $taxonomy );
    return is_array( $terms ) ? $terms : array();
}

function fc_training_schedule( $post_id ) {
    $rows = get_post_meta( $post_id, '_fc_schedule', true );
    $rows = is_array( $rows ) ? $rows : array();
    usort( $rows, static function ( $left, $right ) {
        return strcmp( $left['start'], $right['start'] );
    } );
    return $rows;
}

function fc_training_summary( $post_id ) {
    $schedule = fc_training_schedule( $post_id );
    $primary  = $schedule[0] ?? null;
    $city_id  = $primary['city'] ?? get_post_meta( $post_id, '_fc_main_city', true );
    $city     = $city_id ? get_term( (int) $city_id, 'lokasi_pelatihan' ) : null;
    $methods  = fc_training_terms( $post_id, 'metode_pelatihan' );
    return array(
        'date'   => $primary ? fc_training_date( $primary['start'], $primary['end'] ) : 'Jadwal belum tersedia',
        'method' => $methods[0]->name ?? '',
        'city'   => $city instanceof WP_Term ? $city->name : '',
    );
}

function fc_training_date( $start, $end ) {
    $formatter = new IntlDateFormatter( 'id_ID', IntlDateFormatter::LONG, IntlDateFormatter::NONE, 'UTC', null, 'd MMMM yyyy' );
    $format = static function ( $date ) use ( $formatter ) {
        return $formatter->format( new DateTimeImmutable( $date, new DateTimeZone( 'UTC' ) ) );
    };
    return $start === $end ? $format( $start ) : $format( $start ) . ' – ' . $format( $end );
}
```

#### `wp-content/plugins/fresh-consultant-core/fresh-consultant-core.php`

Tambahkan baris berikut tepat setelah `defined( 'ABSPATH' ) || exit;` di baris 8. Baris kosong menjadi baris 9 dan `require_once` menjadi baris 10. File ini sudah diawali tag PHP.

```php
require_once __DIR__ . '/includes/training.php';
```

Periksa registrasi dan muat ulang aturan rute sekali. Buat term awal berikut agar pilihan editor tersedia. Lewati perintah yang term-nya sudah dibuat dengan slug yang sama.

```bash

php -l wp-content/plugins/fresh-consultant-core/includes/training.php
wp post-type get pelatihan --fields=name,public
wp taxonomy list --object_type=pelatihan --fields=name,label
wp rewrite flush
wp rewrite list --match=pelatihan/contoh-pelatihan/
wp term create kategori_pelatihan "Keselamatan Kerja" --slug=keselamatan
wp term create metode_pelatihan "Online" --slug=online
wp term create jenis_sertifikasi "Sertifikasi" --slug=sertifikasi
wp term create jenis_sertifikasi "Non Sertifikasi" --slug=non-sertifikasi
wp term create lokasi_pelatihan "Jakarta" --slug=jakarta
wp term create lokasi_pelatihan "Bandung" --slug=bandung
```

**Cek sebelum lanjut.** Di WP Admin, buka **Pelatihan → Add Training**, isi judul dan deskripsi uji, lalu klik **Save Draft**. Empat taksonomi muncul pada hasil WP-CLI. Panel jadwal ditambahkan di langkah berikutnya.

### 3. Buat editor detail dan jadwal

Kode di bawah menampilkan dua baris jadwal kosong di bawah baris yang sudah tersimpan. Isi dua baris tambahan itu, lalu simpan jika perlu membuka baris kosong berikutnya. Saat menghapus jadwal, kosongkan seluruh input pada baris tersebut agar kota dari baris itu ikut dilepas.

#### `wp-content/plugins/fresh-consultant-core/includes/training-fields.php`

Buat file ini dan tempel kode mulai baris 1.

```php
<?php
defined( 'ABSPATH' ) || exit;

add_action( 'add_meta_boxes_pelatihan', static function () {
    add_meta_box( 'fc-training-details', 'Training details and schedule', 'fc_training_box', 'pelatihan' );
} );

add_action( 'admin_notices', static function () {
    $post_id = absint( $_GET['post'] ?? 0 );
    if ( ! $post_id || get_post_type( $post_id ) !== 'pelatihan' || ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    $key = 'fc_training_error_' . get_current_user_id() . '_' . $post_id;
    $message = get_transient( $key );
    if ( $message ) {
        delete_transient( $key );
        echo '<div class="notice notice-error"><p>' . esc_html( $message ) . '</p></div>';
    }
} );

function fc_training_box( $post ) {
    wp_nonce_field( 'fc_save_training', 'fc_training_nonce' );
    foreach ( fc_training_fields() as $key => $label ) {
        printf(
            '<p><label for="fc_%1$s"><strong>%2$s</strong></label><br><textarea class="widefat" rows="3" id="fc_%1$s" name="fc_training[%1$s]">%3$s</textarea></p>',
            esc_attr( $key ),
            esc_html( $label ),
            esc_textarea( get_post_meta( $post->ID, '_fc_' . $key, true ) )
        );
    }

    foreach ( array( 'method' => array( 'Method', 'metode_pelatihan' ), 'certification' => array( 'Certification', 'jenis_sertifikasi' ) ) as $key => list( $label, $taxonomy ) ) {
        $terms = fc_training_terms( $post->ID, $taxonomy );
        printf( '<p><label for="fc_%1$s"><strong>%2$s</strong></label> ', esc_attr( $key ), esc_html( $label ) );
        echo fc_training_term_dropdown( $taxonomy, 'fc_training[' . $key . ']', 'fc_' . $key, $terms[0]->term_id ?? 0 );
        echo '</p>';
    }
    echo '<p><label for="fc_main_city"><strong>Primary city when no dates are set</strong></label> ';
    echo fc_training_term_dropdown( 'lokasi_pelatihan', 'fc_training[main_city]', 'fc_main_city',
        (int) get_post_meta( $post->ID, '_fc_main_city', true )
    );
    echo '</p><h3>Schedule</h3><p>Leave a row empty to remove it. Save to add more empty rows.</p>';

    $saved_rows = get_post_meta( $post->ID, '_fc_schedule', true );
    $rows = array_merge( is_array( $saved_rows ) ? $saved_rows : array(), array( array(), array() ) );
    foreach ( $rows as $index => $row ) {
        echo '<fieldset style="margin: 0 0 1rem"><legend>Schedule ' . esc_html( $index + 1 ) . '</legend>';
        foreach ( array( 'start' => 'Start', 'end' => 'End', 'place' => 'Venue' ) as $key => $label ) {
            printf( '<label>%1$s <input type="%2$s" name="fc_training[schedule][%3$d][%4$s]" value="%5$s"></label> ',
                esc_html( $label ), $key === 'place' ? 'text' : 'date', $index, esc_attr( $key ), esc_attr( $row[ $key ] ?? '' )
            );
        }
        echo '<label>City ';
        echo fc_training_term_dropdown( 'lokasi_pelatihan', "fc_training[schedule][$index][city]", 'fc_city_' . $index, $row['city'] ?? 0 );
        echo '</label></fieldset>';
    }
}

function fc_training_term_dropdown( $taxonomy, $name, $id, $selected ) {
    return wp_dropdown_categories( array(
        'taxonomy'          => $taxonomy,
        'hide_empty'        => false,
        'show_option_none'  => 'Select',
        'option_none_value' => '0',
        'name'              => $name,
        'id'                => $id,
        'selected'          => $selected,
        'echo'              => false,
    ) );
}

function fc_training_term_id( $value, $taxonomy ) {
    if ( ! is_scalar( $value ) || ! ctype_digit( (string) $value ) ) {
        return 0;
    }
    $term = get_term( (int) $value, $taxonomy );
    return $term instanceof WP_Term ? $term->term_id : 0;
}

function fc_iso_date( $value ) {
    if ( ! is_string( $value ) || ! preg_match( '/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D', $value, $parts ) ) {
        return false;
    }
    return checkdate( (int) $parts[2], (int) $parts[3], (int) $parts[1] );
}

function fc_store_training( $post_id, array $data ) {
    $method = fc_training_term_id( $data['method'] ?? 0, 'metode_pelatihan' );
    $certification = fc_training_term_id( $data['certification'] ?? 0, 'jenis_sertifikasi' );
    $main_city = fc_training_term_id( $data['main_city'] ?? 0, 'lokasi_pelatihan' );
    $cert_term = $certification ? get_term( $certification, 'jenis_sertifikasi' ) : null;
    if ( ! $method || ! $cert_term instanceof WP_Term || ! in_array( $cert_term->slug, array( 'sertifikasi', 'non-sertifikasi' ), true ) ) {
        return new WP_Error( 'fc_classification', 'Select a method and a valid certification type.' );
    }
    if ( ! empty( $data['main_city'] ) && ! $main_city ) {
        return new WP_Error( 'fc_city', 'Select a valid primary city.' );
    }

    $rows = $data['schedule'] ?? array();
    if ( ! is_array( $rows ) ) {
        return new WP_Error( 'fc_schedule', 'The schedule format is invalid.' );
    }
    $schedule = array();
    foreach ( $rows as $row ) {
        if ( ! is_array( $row ) ) {
            return new WP_Error( 'fc_schedule', 'The schedule format is invalid.' );
        }
        $start = $row['start'] ?? '';
        $end = $row['end'] ?? '';
        $place = $row['place'] ?? '';
        $city = $row['city'] ?? 0;
        if ( $start === '' && $end === '' && $place === '' && empty( $city ) ) {
            continue;
        }
        $city = fc_training_term_id( $city, 'lokasi_pelatihan' );
        if ( ! fc_iso_date( $start ) || ! fc_iso_date( $end ) || $end < $start || ! $city || ! is_string( $place ) ) {
            return new WP_Error( 'fc_schedule', 'Each schedule needs a valid city and an end date on or after the start date.' );
        }
        $schedule[] = array( 'start' => $start, 'end' => $end, 'city' => $city, 'place' => sanitize_text_field( $place ) );
    }

    $sort = $schedule;
    usort( $sort, static function ( $left, $right ) {
        return strcmp( $left['start'], $right['start'] );
    } );
    $locations = $schedule ? array_values( array_unique( array_column( $schedule, 'city' ) ) ) : ( $main_city ? array( $main_city ) : array() );

    foreach ( array( 'metode_pelatihan' => array( $method ), 'jenis_sertifikasi' => array( $certification ), 'lokasi_pelatihan' => $locations ) as $taxonomy => $terms ) {
        $result = wp_set_object_terms( $post_id, $terms, $taxonomy );
        if ( is_wp_error( $result ) ) {
            return $result;
        }
    }
    foreach ( fc_training_fields() as $key => $label ) {
        $value = $data[ $key ] ?? '';
        update_post_meta( $post_id, '_fc_' . $key, wp_slash( sanitize_textarea_field( is_string( $value ) ? $value : '' ) ) );
    }
    update_post_meta( $post_id, '_fc_main_city', $main_city );
    update_post_meta( $post_id, '_fc_schedule', wp_slash( $schedule ) );
    update_post_meta( $post_id, '_fc_has_schedule', $schedule ? 1 : 0 );
    update_post_meta( $post_id, '_fc_primary_date', $sort[0]['start'] ?? '' );
    return true;
}

add_action( 'save_post_pelatihan', 'fc_save_training', 10, 2 );
function fc_save_training( $post_id, $post ) {
    $nonce = $_POST['fc_training_nonce'] ?? '';
    if ( ! is_string( $nonce ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $nonce ) ), 'fc_save_training' )
        || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id )
        || ! isset( $_POST['fc_training'] ) || ! is_array( $_POST['fc_training'] ) ) {
        return;
    }

    $result = fc_store_training( $post_id, wp_unslash( $_POST['fc_training'] ) );
    if ( ! is_wp_error( $result ) ) {
        return;
    }

    set_transient( 'fc_training_error_' . get_current_user_id() . '_' . $post_id, $result->get_error_message(), MINUTE_IN_SECONDS );
    if ( $post->post_status === 'publish' && ! metadata_exists( 'post', $post_id, '_fc_has_schedule' ) ) {
        remove_action( 'save_post_pelatihan', 'fc_save_training', 10 );
        wp_update_post( array( 'ID' => $post_id, 'post_status' => 'draft' ) );
        add_action( 'save_post_pelatihan', 'fc_save_training', 10, 2 );
    }
}
```

#### `wp-content/plugins/fresh-consultant-core/fresh-consultant-core.php`

Tepat setelah pemanggilan `includes/training.php` di baris 10, tambahkan baris 11 berikut.

```php
require_once __DIR__ . '/includes/training-fields.php';
```

```bash

php -l wp-content/plugins/fresh-consultant-core/fresh-consultant-core.php
php -l wp-content/plugins/fresh-consultant-core/includes/training-fields.php
wp post list --post_type=pelatihan --post_status=draft --fields=ID,post_title
```

Buka draft di **Pelatihan → Edit** dan isi panel **Training details and schedule**. Pilih **Online** dan **Sertifikasi**. Isi dua jadwal secara terbalik, misalnya 15 Juni 2030 di Bandung lalu 12 Mei 2030 di Jakarta, dengan tanggal selesai masing-masing sama dengan tanggal mulai. Isi kurikulum dalam format `Judul modul | Deskripsi`. Simpan lalu muat ulang. Ubah tanggal selesai menjadi lebih awal, simpan, lalu pastikan pesan validasi muncul dan jadwal yang tersimpan tetap memakai nilai sebelumnya.

Di terminal, ganti `ID_DRAFT` dengan angka dari hasil perintah sebelumnya untuk memeriksa data tersimpan.

```bash

wp post meta get ID_DRAFT _fc_schedule --format=json
wp post meta get ID_DRAFT _fc_primary_date
wp post term list ID_DRAFT lokasi_pelatihan --fields=name,slug
```

**Cek sebelum lanjut.** Tanggal utama adalah `2030-05-12`, kedua kota tercatat, dan percobaan tanggal tidak valid tidak mengganti jadwal terakhir. Gambar unggulan akan tampil di editor setelah dukungan tema pada langkah 5 ditambahkan.

### 4. Buat fixture dan muat 26 pelatihan demo

Fixture membuat 13 pelatihan terbit per kelompok, data tanpa jadwal, dan beberapa jadwal dengan tanggal sama. Penanda `_fc_demo_id` membuat eksekusi berikutnya memakai ID yang sama. Jalankan pada instalasi lokal. Foto dapat ditambahkan pada langkah 6.

#### `fixtures/training-demo.php`

Buat file ini dan tempel kode mulai baris 1.

```php
<?php
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
    exit;
}
if ( ! function_exists( 'fc_store_training' ) || ! post_type_exists( 'pelatihan' ) ) {
    WP_CLI::error( 'Activate Fresh Consultant Core and complete steps 2 and 3.' );
}

function fc_demo_term( $taxonomy, $slug, $name ) {
    $term = term_exists( $slug, $taxonomy );
    if ( ! $term ) {
        $term = wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
    }
    if ( is_wp_error( $term ) ) {
        WP_CLI::error( $term->get_error_message() );
    }
    return (int) $term['term_id'];
}

$categories = array(
    fc_demo_term( 'kategori_pelatihan', 'keselamatan', 'Keselamatan Kerja' ),
    fc_demo_term( 'kategori_pelatihan', 'operasional', 'Operasional' ),
    fc_demo_term( 'kategori_pelatihan', 'manajemen', 'Manajemen' ),
);
$methods = array(
    fc_demo_term( 'metode_pelatihan', 'online', 'Online' ),
    fc_demo_term( 'metode_pelatihan', 'tatap-muka', 'Tatap Muka' ),
);
$cities = array(
    fc_demo_term( 'lokasi_pelatihan', 'jakarta', 'Jakarta' ),
    fc_demo_term( 'lokasi_pelatihan', 'bandung', 'Bandung' ),
    fc_demo_term( 'lokasi_pelatihan', 'surabaya', 'Surabaya' ),
);
$programs = array(
    'sertifikasi' => array(
        'Keselamatan Dasar', 'Keselamatan Listrik', 'Penanganan Bahan Berbahaya',
        'Operator Gudang', 'Audit Mutu Operasional', 'Pengawasan Proses',
        'Manajemen Risiko', 'Audit Internal', 'Manajemen Keselamatan',
        'Pemeriksaan Alat Kerja', 'Tanggap Darurat', 'Komunikasi Tim', 'Pertolongan Pertama',
    ),
    'non-sertifikasi' => array(
        'Orientasi K3', 'Ergonomi Kantor', 'Pengenalan Alat Pelindung',
        'Administrasi Gudang', 'Dasar Pengelolaan Stok', 'Pengantar Mutu',
        'Perencanaan Tim', 'Dasar Supervisi', 'Pengelolaan Proyek',
        'Pencegahan Insiden', 'Simulasi Evakuasi', 'Rapat Operasional', 'Budaya Keselamatan',
    ),
);

foreach ( $programs as $group => $titles ) {
    $label = $group === 'sertifikasi' ? 'Sertifikasi' : 'Non Sertifikasi';
    $certification = fc_demo_term( 'jenis_sertifikasi', $group, $label );
    foreach ( $titles as $index => $title ) {
        $key = $group . '-' . ( $index + 1 );
        $slug = 'demo-' . sanitize_title( $title );
        $matches = get_posts( array(
            'post_type'      => 'pelatihan',
            'post_status'    => array( 'publish', 'draft', 'private', 'pending', 'future', 'trash' ),
            'posts_per_page' => 2,
            'fields'         => 'ids',
            'meta_key'       => '_fc_demo_id',
            'meta_value'     => $key,
        ) );
        if ( count( $matches ) > 1 || ( $matches && get_post_status( $matches[0] ) === 'trash' ) ) {
            WP_CLI::error( "Review the existing demo record for $key before running the fixture again." );
        }
        $post = array(
            'post_type'    => 'pelatihan',
            'post_title'   => $title,
            'post_name'    => $slug,
            'post_excerpt' => 'Data demo',
            'post_content' => 'Data demo untuk menguji katalog pelatihan. Simulasi ini menggunakan contoh kasus dan latihan yang berkaitan dengan ' . $title . '.',
        );
        if ( $matches ) {
            $post['ID'] = $matches[0];
            $post_id = wp_update_post( wp_slash( $post ), true );
        } else {
            $post['post_status'] = 'draft';
            $post['meta_input'] = array( '_fc_demo_id' => $key );
            $post_id = wp_insert_post( wp_slash( $post ), true );
        }
        if ( is_wp_error( $post_id ) ) {
            WP_CLI::error( $post_id->get_error_message() );
        }
        $city = $cities[ $index % count( $cities ) ];
        $start = new DateTimeImmutable( '2030-05-12', new DateTimeZone( 'UTC' ) );
        $start = $start->modify( '+' . intdiv( $index, 2 ) . ' days' );
        $schedule = array();
        if ( $index < 12 ) {
            $schedule[] = array(
                'start' => $start->format( 'Y-m-d' ),
                'end'   => $start->modify( '+1 day' )->format( 'Y-m-d' ),
                'city'  => $city,
                'place' => '',
            );
        }
        if ( $index === 0 ) {
            array_unshift( $schedule, array(
                'start' => '2030-06-15', 'end' => '2030-06-16', 'city' => $cities[1], 'place' => '',
            ) );
            $schedule[] = array(
                'start' => '2030-05-12', 'end' => '2030-05-12', 'city' => $cities[2], 'place' => '',
            );
        }

        $stored = fc_store_training( $post_id, array(
            'method'          => $methods[ $index % count( $methods ) ],
            'certification'   => $certification,
            'main_city'       => $city,
            'schedule'        => $schedule,
            'certificate'     => $group === 'sertifikasi' ? 'Contoh informasi sertifikat untuk data demo.' : '',
            'curriculum'      => "Pengantar | Kenali konsep utama.\nLatihan | Bahas satu studi kasus.",
            'requirements'    => 'Belum ada persyaratan khusus untuk data demo ini.',
            'facilities'      => 'Contoh materi latihan.',
            'training_method' => 'Pembahasan konsep dan latihan berbasis kasus.',
        ) );
        $assigned = wp_set_object_terms( $post_id, array( $categories[ intdiv( $index, 3 ) % count( $categories ) ] ), 'kategori_pelatihan' );
        if ( is_wp_error( $stored ) || is_wp_error( $assigned ) ) {
            WP_CLI::error( ( is_wp_error( $stored ) ? $stored : $assigned )->get_error_message() );
        }
        $published = wp_update_post( array( 'ID' => $post_id, 'post_status' => 'publish' ), true );
        if ( is_wp_error( $published ) ) {
            WP_CLI::error( $published->get_error_message() );
        }
        WP_CLI::log( "$label | $post_id | $title" );
    }
}
WP_CLI::success( '26 demo records processed.' );
```

```bash

php -l fixtures/training-demo.php
wp eval-file fixtures/training-demo.php --user=onicyborg
wp post list --post_type=pelatihan --post_status=publish --meta_key=_fc_demo_id --fields=ID,post_title --format=table
wp eval-file fixtures/training-demo.php --user=onicyborg
wp post list --post_type=pelatihan --post_status=publish --meta_key=_fc_demo_id --fields=ID,post_title --format=table
```

**Cek sebelum lanjut.** Skrip mencetak 13 baris per kelompok. Jalankan dua kali dan bandingkan ID di keluaran. Draft uji tetap terpisah. [Perintah wp eval-file](https://developer.wordpress.org/cli/commands/eval-file/)

#### Daftar data dummy pelatihan

Daftar ini memakai nama, klasifikasi, dan tanggal utama dari fixture Fase 03. Deskripsi di bawah bisa ditempel ke editor **Overview** di WP Admin. Kelompok **Sertifikasi** hanya menandai klasifikasi data demo. Nama lembaga, nomor sertifikat, dan klaim akreditasi tidak dicantumkan. Untuk pelatihan **Online**, kota menunjukkan lokasi penyelenggara dalam data demo. Tanggal 2030 dipakai agar fixture tetap konsisten saat dijalankan ulang.

##### Sertifikasi

| Pelatihan | Kategori | Metode | Kota | Jadwal utama | Overview |
| --- | --- | --- | --- | --- | --- |
| Keselamatan Dasar | Keselamatan Kerja | Online | Jakarta | 12–13 Mei 2030 | Mengenali bahaya sebelum bekerja, menyusun daftar periksa, dan melaporkan kondisi tidak aman. |
| Keselamatan Listrik | Keselamatan Kerja | Tatap Muka | Bandung | 12–13 Mei 2030 | Mengenali sumber energi listrik dan menilai kelengkapan prosedur isolasi lewat studi kasus. |
| Penanganan Bahan Berbahaya | Keselamatan Kerja | Online | Surabaya | 13–14 Mei 2030 | Membaca label dan lembar data keselamatan serta menilai kelayakan penyimpanan bahan. |
| Operator Gudang | Operasional | Tatap Muka | Jakarta | 13–14 Mei 2030 | Mempraktikkan alur penerimaan, pemeriksaan, penyimpanan, dan serah terima barang. |
| Audit Mutu Operasional | Operasional | Online | Bandung | 14–15 Mei 2030 | Menyusun daftar periksa audit, mendokumentasikan bukti, dan merumuskan tindakan korektif. |
| Pengawasan Proses | Operasional | Tatap Muka | Surabaya | 14–15 Mei 2030 | Meninjau catatan produksi, mengenali penyimpangan, dan menyusun alur eskalasi per shift. |
| Manajemen Risiko | Manajemen | Online | Jakarta | 15–16 Mei 2030 | Menyusun daftar risiko kerja dan menentukan prioritas berdasarkan kemungkinan dan dampaknya. |
| Audit Internal | Manajemen | Tatap Muka | Bandung | 15–16 Mei 2030 | Menyusun rencana audit, melakukan wawancara simulasi, dan menulis temuan berbasis bukti. |
| Manajemen Keselamatan | Manajemen | Online | Surabaya | 16–17 Mei 2030 | Menetapkan tanggung jawab keselamatan dan menyusun jadwal peninjauan temuan lapangan. |
| Pemeriksaan Alat Kerja | Keselamatan Kerja | Tatap Muka | Jakarta | 16–17 Mei 2030 | Mengisi checklist pemeriksaan pra-pakai dan menentukan kapan temuan harus dilaporkan. |
| Tanggap Darurat | Keselamatan Kerja | Online | Bandung | 17–18 Mei 2030 | Menguji pembagian peran dan jalur komunikasi lewat simulasi keadaan darurat. |
| Komunikasi Tim | Keselamatan Kerja | Tatap Muka | Surabaya | 17–18 Mei 2030 | Menyampaikan briefing keselamatan, melakukan serah terima shift, dan mengonfirmasi instruksi. |
| Pertolongan Pertama | Operasional | Online | Jakarta | Jadwal belum tersedia | Melatih pelaporan kejadian dan koordinasi dengan petugas pertolongan pertama dalam skenario kerja. |

##### Non Sertifikasi

| Pelatihan | Kategori | Metode | Kota | Jadwal utama | Overview |
| --- | --- | --- | --- | --- | --- |
| Orientasi K3 | Keselamatan Kerja | Online | Jakarta | 12–13 Mei 2030 | Mengenalkan aturan keselamatan, area terbatas, dan cara melapor kepada karyawan baru. |
| Ergonomi Kantor | Keselamatan Kerja | Tatap Muka | Bandung | 12–13 Mei 2030 | Menilai posisi duduk, ketinggian monitor, dan tata letak perangkat pada meja kerja. |
| Pengenalan Alat Pelindung | Keselamatan Kerja | Online | Surabaya | 13–14 Mei 2030 | Menghubungkan risiko pekerjaan dengan pilihan alat pelindung dan cara memeriksa kondisinya. |
| Administrasi Gudang | Operasional | Tatap Muka | Jakarta | 13–14 Mei 2030 | Mencocokkan dokumen penerimaan dan pengeluaran barang serta mencatat selisih. |
| Dasar Pengelolaan Stok | Operasional | Online | Bandung | 14–15 Mei 2030 | Menghitung stok, membandingkan catatan dengan jumlah fisik, dan mengenali barang bergerak lambat. |
| Pengantar Mutu | Operasional | Tatap Muka | Surabaya | 14–15 Mei 2030 | Membedakan cacat produk dan penyimpangan proses, lalu mencatat temuan pada formulir sederhana. |
| Perencanaan Tim | Manajemen | Online | Jakarta | 15–16 Mei 2030 | Membagi tugas mingguan, menetapkan tenggat, dan menyesuaikan pekerjaan dengan kapasitas tim. |
| Dasar Supervisi | Manajemen | Tatap Muka | Bandung | 15–16 Mei 2030 | Melatih pemberian umpan balik berdasarkan observasi dan menyusun tindak lanjut yang dapat diperiksa. |
| Pengelolaan Proyek | Manajemen | Online | Surabaya | 16–17 Mei 2030 | Membuat ruang lingkup sederhana, membagi tugas, dan memantau hambatan melalui papan kerja. |
| Pencegahan Insiden | Keselamatan Kerja | Tatap Muka | Jakarta | 16–17 Mei 2030 | Meninjau contoh nyaris celaka dan memilih tindakan pencegahan untuk masalah yang berulang. |
| Simulasi Evakuasi | Keselamatan Kerja | Online | Bandung | 17–18 Mei 2030 | Melakukan simulasi jalur keluar, titik kumpul, dan pengecekan jumlah peserta. |
| Rapat Operasional | Keselamatan Kerja | Tatap Muka | Surabaya | 17–18 Mei 2030 | Menyusun agenda rapat shift yang mencakup temuan keselamatan, penanggung jawab, dan tenggat. |
| Budaya Keselamatan | Operasional | Online | Jakarta | Jadwal belum tersedia | Membangun kebiasaan melaporkan risiko saat briefing shift dan menindaklanjuti temuan di area kerja. |

##### Contoh pengisian detail

| Kolom WP Admin | Keselamatan Dasar | Administrasi Gudang |
| --- | --- | --- |
| Certificate information | Contoh sertifikat pelatihan untuk data demo. | Kosong. |
| Curriculum | 1. Pengenalan bahaya. 2. Pemeriksaan sebelum bekerja. 3. Pelaporan kondisi tidak aman. | 1. Dokumen penerimaan. 2. Pencatatan pengeluaran. 3. Rekonsiliasi selisih. |
| Requirements | Cocok untuk pekerja baru dan pengawas shift. | Bawa contoh formulir stok yang sudah dianonimkan atau gunakan formulir demo. |
| Facilities | Lembar identifikasi bahaya dan formulir pelaporan contoh. | Formulir penerimaan, kartu stok, dan daftar periksa rekonsiliasi. |
| Training method description | Pembahasan daring dan latihan mengisi daftar periksa. | Latihan tatap muka dengan simulasi penerimaan dan pengeluaran barang. |

Pada kolom **Curriculum**, tulis satu modul per baris dengan format `Judul | Deskripsi`. Untuk contoh **Keselamatan Dasar** dan **Orientasi K3**, fixture juga menyimpan jadwal 15–16 Juni 2030 di Bandung dan 12 Mei 2030 di Surabaya. Jadwal Jakarta tetap menjadi yang utama karena barisnya disimpan lebih dulu ketika tanggal mulai sama. **Pertolongan Pertama** dan **Budaya Keselamatan** memakai Jakarta sebagai kota utama tanpa baris jadwal.

**Catatan pengerjaan.** Daftar dan deskripsi ditambahkan ke work log. Deskripsi per pelatihan belum dimasukkan ke fixture PHP atau ke database.

### 5. Buat tema bersama dan katalog

Gunakan [mockup katalog](../source/Design1.1.png) sebagai acuan visual. Buat folder template dan kueri. Tempel file-file di bawah dalam urutan yang ditampilkan. File kueri dibuat lebih dulu karena `functions.php` langsung memuatnya.

```bash
mkdir -p wp-content/themes/fresh-consultant/inc wp-content/themes/fresh-consultant/template-parts
```

#### `wp-content/themes/fresh-consultant/inc/catalog-query.php`

Buat file ini dan tempel kode mulai baris 1.

```php
<?php
defined( 'ABSPATH' ) || exit;

function fc_catalog_filters() {
    return array(
        'kategori' => array( 'Kategori', 'kategori_pelatihan' ),
        'metode' => array( 'Metode', 'metode_pelatihan' ),
        'sertifikasi' => array( 'Sertifikasi', 'jenis_sertifikasi' ),
        'lokasi' => array( 'Lokasi', 'lokasi_pelatihan' ),
    );
}

function fc_catalog_orders() {
    return array(
        'tanggal-naik' => 'Tanggal terlama',
        'tanggal-turun' => 'Tanggal terbaru',
        'judul-naik' => 'Judul A–Z',
        'judul-turun' => 'Judul Z–A',
    );
}

function fc_catalog_groups() {
    return array(
        'sertifikasi' => array( 'Sertifikasi', 'hal_sertifikasi' ),
        'non-sertifikasi' => array( 'Non Sertifikasi', 'hal_nonsertifikasi' ),
    );
}

function fc_catalog_input( $key ) {
    $value = $_GET[ $key ] ?? '';
    return is_string( $value ) ? sanitize_text_field( wp_unslash( $value ) ) : '';
}

function fc_catalog_state() {
    $state = array( 'q' => mb_substr( fc_catalog_input( 'q' ), 0, 120 ) );
    $order = fc_catalog_input( 'urut' );
    $state['urut'] = isset( fc_catalog_orders()[ $order ] ) ? $order : 'tanggal-naik';

    foreach ( fc_catalog_filters() as $key => list( $label, $taxonomy ) ) {
        $slug = fc_catalog_input( $key );
        $valid_group = $key !== 'sertifikasi' || isset( fc_catalog_groups()[ $slug ] );
        $state[ $key ] = $slug !== '' && $valid_group && get_term_by( 'slug', $slug, $taxonomy ) ? $slug : '';
    }
    foreach ( fc_catalog_groups() as list( $label, $key ) ) {
        $page = fc_catalog_input( $key );
        $state[ $key ] = ctype_digit( $page ) ? max( 1, (int) min( 100000, (float) $page ) ) : 1;
    }
    return $state;
}

function fc_catalog_query( $group, array $state ) {
    $tax_query = array(
        'relation' => 'AND',
        array( 'taxonomy' => 'jenis_sertifikasi', 'field' => 'slug', 'terms' => $group, 'include_children' => false ),
    );
    foreach ( fc_catalog_filters() as $key => list( $label, $taxonomy ) ) {
        if ( $key !== 'sertifikasi' && $state[ $key ] !== '' ) {
            $tax_query[] = array( 'taxonomy' => $taxonomy, 'field' => 'slug', 'terms' => $state[ $key ], 'include_children' => false );
        }
    }
    $page_key = fc_catalog_groups()[ $group ][1];
    $page = $state[ $page_key ];
    $args = array(
        'post_type'           => 'pelatihan',
        'post_status'         => 'publish',
        'posts_per_page'      => 12,
        'paged'               => $page,
        'ignore_sticky_posts' => true,
        's'                   => $state['q'],
        'search_columns'      => array( 'post_title', 'post_content' ),
        'tax_query'           => $tax_query,
    );
    if ( str_starts_with( $state['urut'], 'tanggal-' ) ) {
        $args['meta_query'] = array(
            'has_date'  => array( 'key' => '_fc_has_schedule', 'compare' => 'EXISTS', 'type' => 'NUMERIC' ),
            'date_sort' => array( 'key' => '_fc_primary_date', 'compare' => 'EXISTS' ),
        );
        $args['orderby'] = array(
            'has_date' => 'DESC', 'date_sort' => $state['urut'] === 'tanggal-naik' ? 'ASC' : 'DESC',
            'title' => 'ASC', 'ID' => 'ASC',
        );
    } else {
        $args['orderby'] = array( 'title' => $state['urut'] === 'judul-naik' ? 'ASC' : 'DESC', 'ID' => 'ASC' );
    }

    $query = new WP_Query( $args );
    if ( $page > 1 && ! $query->have_posts() ) {
        // WordPress can omit the total when an out-of-range offset returns no rows.
        $args['paged'] = 1;
        $query = new WP_Query( $args );
        $page = max( 1, $query->max_num_pages );
        if ( $page > 1 ) {
            $args['paged'] = $page;
            $query = new WP_Query( $args );
        }
    }
    return array( $query, $page );
}

function fc_catalog_page_url( array $state, $page_key, $page, $group ) {
    $state[ $page_key ] = $page;
    $parameters = array_filter( $state, static function ( $value ) {
        return $value !== '' && $value !== 1;
    } );
    return add_query_arg( $parameters, home_url( '/' ) ) . '#' . $group;
}
```

#### `wp-content/themes/fresh-consultant/inc/presentation.php`

Buat file ini mulai baris 1 sebelum memperbarui `functions.php`. File ini menyiapkan aset, ikon, navigasi, dan referensi kontak tema.

```php
<?php
defined( 'ABSPATH' ) || exit;

function fc_theme_asset( $file ) {
    return get_theme_file_uri( 'assets/' . $file );
}

function fc_theme_icon( $name ) {
    $paths = array(
        'search' => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/>',
        'down' => '<path d="m6 9 6 6 6-6"/>',
        'next' => '<path d="m9 6 6 6-6 6"/>',
        'previous' => '<path d="m15 6-6 6 6 6"/>',
        'calendar' => '<rect x="4" y="6" width="16" height="14" rx="2"/><path d="M8 3v5m8-5v5M4 11h16"/>',
        'screen' => '<rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8m-4-4v4"/>',
        'pin' => '<path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2.5"/>',
        'check' => '<path d="M21 11v1a9 9 0 1 1-5.4-8.25M8 11.5l4 4L21 6.5"/>',
        'phone' => '<path d="M7 3H4a1 1 0 0 0-1 1 17 17 0 0 0 17 17 1 1 0 0 0 1-1v-3l-5-2-1.6 2a13 13 0 0 1-7.4-7.4L9 8 7 3Zm6 0a8 8 0 0 1 8 8m-8-4a4 4 0 0 1 4 4"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>',
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
    );
    if ( isset( $paths[ $name ] ) ) {
        echo '<svg class="fc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[ $name ] . '</svg>';
    }
}

function fc_theme_navigation() {
    $home = home_url( '/' );
    $items = array(
        'Beranda' => $home,
        'Tentang Kami' => $home . '#tentang-kami',
        'Pelatihan' => $home . '#daftar-pelatihan',
    );
    foreach ( array( 'artikel' => 'Artikel', 'aktivitas' => 'Aktivitas' ) as $slug => $label ) {
        $page = get_page_by_path( $slug );
        if ( $page && $page->post_status === 'publish' ) {
            $items[ $label ] = get_permalink( $page );
        }
    }
    $items['Kontak'] = $home . '#kontak';
    return $items;
}

function fc_theme_contact() {
    return array(
        'company' => (string) get_theme_mod( 'fc_company', 'PT FRESH GALANG MANDIRI' ),
        'address' => (string) get_theme_mod( 'fc_address', 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162' ),
        'email'   => (string) get_theme_mod( 'fc_email', 'fresh_consultant@yahoo.com' ),
        'phone'   => (string) get_theme_mod( 'fc_phone', '(0274) 422-1986' ),
    );
}

function fc_theme_picture( $post_id, $hero = false ) {
    $attributes = $hero
        ? array( 'class' => 'fc-detail-photo', 'loading' => 'eager', 'fetchpriority' => 'high' )
        : array( 'class' => 'fc-card-photo', 'loading' => 'lazy', 'alt' => '' );
    $photo = get_the_post_thumbnail( $post_id, $hero ? 'large' : 'medium', $attributes );
    if ( $photo ) {
        echo $photo;
        return;
    }

    printf(
        '<img class="%1$s" src="%2$s" width="972" height="709" alt="" loading="%3$s"%4$s>',
        esc_attr( $attributes['class'] ),
        esc_url( fc_theme_asset( 'training-reference.webp' ) ),
        esc_attr( $attributes['loading'] ),
        $hero ? ' fetchpriority="high"' : ''
    );
}
```

#### `wp-content/themes/fresh-consultant/functions.php`

Buat file ini dan tempel kode mulai baris 1.

```php
<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', static function () {
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'custom-header', array(
        'width' => 1600, 'height' => 620, 'flex-width' => true, 'flex-height' => true,
    ) );
} );

add_action( 'wp_enqueue_scripts', static function () {
    wp_enqueue_style( 'fresh-consultant', get_stylesheet_uri(), array(), (string) filemtime( get_stylesheet_directory() . '/style.css' ) );
} );

add_action( 'customize_register', static function ( $customizer ) {
    $customizer->add_section( 'fc_contact', array( 'title' => 'Kontak' ) );
    $fields = array(
        'fc_company' => array( 'Nama perusahaan', 'text', 'sanitize_text_field' ),
        'fc_address' => array( 'Alamat', 'textarea', 'sanitize_textarea_field' ),
        'fc_email' => array( 'Email', 'email', 'sanitize_email' ),
        'fc_phone' => array( 'Nomor telepon', 'text', 'sanitize_text_field' ),
    );
    $defaults = fc_theme_contact();
    foreach ( $fields as $id => list( $label, $type, $sanitize ) ) {
        $customizer->add_setting( $id, array( 'sanitize_callback' => $sanitize, 'default' => $defaults[ substr( $id, 3 ) ] ) );
        $customizer->add_control( $id, array( 'label' => $label, 'section' => 'fc_contact', 'type' => $type ) );
    }
} );

require_once get_template_directory() . '/inc/catalog-query.php';
require_once get_template_directory() . '/inc/presentation.php';
```

#### `wp-content/themes/fresh-consultant/header.php`

Buat file ini dan tempel kode mulai baris 1.

```php
<?php $links = fc_theme_navigation(); ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class( is_front_page() ? 'fc-catalog-page' : '' ); ?>>
<?php wp_body_open(); ?>
<a class="fc-skip" href="#konten">Lewati ke konten</a>
<header class="fc-header">
    <div class="fc-shell fc-header-inner">
        <div class="fc-brand">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Fresh Consultant">
                    <img class="fc-logo-fallback" src="<?php echo esc_url( fc_theme_asset( 'fresh-consultant-mark.png' ) ); ?>" alt="" width="262" height="139">
                </a>
            <?php endif; ?>
        </div>
        <nav class="fc-desktop-nav" aria-label="Navigasi utama">
            <?php foreach ( $links as $label => $url ) : ?>
                <?php if ( $label === 'Pelatihan' ) : ?>
                    <details class="fc-training-nav">
                        <summary>Pelatihan <?php fc_theme_icon( 'down' ); ?></summary>
                        <div>
                            <a href="<?php echo esc_url( $url ); ?>">Semua Pelatihan</a>
                            <a href="<?php echo esc_url( home_url( '/' ) . '#sertifikasi' ); ?>">Sertifikasi</a>
                            <a href="<?php echo esc_url( home_url( '/' ) . '#non-sertifikasi' ); ?>">Non Sertifikasi</a>
                        </div>
                    </details>
                <?php else : ?>
                    <a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
        <div class="fc-header-actions">
            <a class="fc-search-link" href="<?php echo esc_url( home_url( '/' ) . '#pencarian' ); ?>" aria-label="Cari pelatihan">
                <?php fc_theme_icon( 'search' ); ?>
            </a>
            <a class="fc-button fc-contact-link" href="<?php echo esc_url( home_url( '/' ) . '#kontak' ); ?>">Hubungi Kami</a>
        </div>
        <details class="fc-nav">
            <summary><?php fc_theme_icon( 'menu' ); ?> Menu</summary>
            <nav aria-label="Navigasi utama">
                <?php foreach ( $links as $label => $url ) : ?>
                    <a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
                <?php endforeach; ?>
            </nav>
        </details>
    </div>
</header>
```

#### `wp-content/themes/fresh-consultant/footer.php`

Buat file ini dan tempel kode mulai baris 1.

```php
<?php
$contact = fc_theme_contact();
$dial = preg_replace( '/[^+0-9]/', '', $contact['phone'] );
?>
<footer class="fc-footer" id="kontak">
    <div class="fc-shell">
        <a class="fc-footer-mark" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Fresh Consultant">
            <img src="<?php echo esc_url( fc_theme_asset( 'fresh-consultant-mark.png' ) ); ?>" alt="" width="262" height="139" loading="lazy">
        </a>
        <div class="fc-footer-inner">
            <div class="fc-footer-identity" id="tentang-kami">
                <strong><?php echo esc_html( $contact['company'] ); ?></strong>
                <?php if ( $contact['address'] !== '' ) : ?>
                    <address><?php echo esc_html( $contact['address'] ); ?></address>
                <?php endif; ?>
                <div class="fc-footer-badges">
                    <div>
                        <p>Terdaftar di</p>
                        <img src="<?php echo esc_url( fc_theme_asset( 'alpk3.webp' ) ); ?>" width="143" height="51" alt="ALPK3 Indonesia" loading="lazy">
                    </div>
                    <div>
                        <p>Tersertifikasi</p>
                        <div class="fc-iso-badges">
                            <img src="<?php echo esc_url( fc_theme_asset( 'iso-9001.webp' ) ); ?>" width="53" height="51" alt="ISO 9001:2015" loading="lazy">
                            <img src="<?php echo esc_url( fc_theme_asset( 'iso-45001.webp' ) ); ?>" width="52" height="51" alt="ISO 45001:2018" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <h2>Navigasi</h2>
                <nav aria-label="Navigasi kaki halaman">
                    <?php foreach ( fc_theme_navigation() as $label => $url ) : ?>
                        <?php if ( $label !== 'Pelatihan' ) : ?>
                            <a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </nav>
            </div>
            <div class="fc-footer-contact">
                <h2>Butuh bantuan?</h2>
                <?php if ( preg_match( '/^\+?[0-9]+$/D', $dial ) ) : ?>
                    <a href="<?php echo esc_url( 'tel:' . $dial ); ?>">
                        <span class="fc-contact-icon"><?php fc_theme_icon( 'phone' ); ?></span>
                        <span>Kontak <small><?php echo esc_html( $contact['phone'] ); ?></small></span>
                    </a>
                <?php endif; ?>
                <?php if ( is_email( $contact['email'] ) ) : ?>
                    <a href="<?php echo esc_url( 'mailto:' . $contact['email'] ); ?>">
                        <span class="fc-contact-icon"><?php fc_theme_icon( 'mail' ); ?></span>
                        <span>Email <small><?php echo esc_html( $contact['email'] ); ?></small></span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <p class="fc-copyright">Copyright <?php echo esc_html( wp_date( 'Y' ) ); ?>. <?php echo esc_html( $contact['company'] ); ?></p>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
```

#### `wp-content/themes/fresh-consultant/index.php`

Ganti seluruh baris 1–22. Pada kerangka Fase 02, file lama dimulai dengan `<!doctype html>` dan berakhir dengan `</html>`. Versi di bawah memakai header dan footer bersama serta menampilkan pesan 404.

```php
<?php get_header(); ?>
<main class="fc-shell fc-section" id="konten">
    <?php if ( is_404() || ! have_posts() ) : ?>
        <h1>Halaman tidak ditemukan</h1>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Kembali ke katalog</a>
    <?php else : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article>
                <h1><?php the_title(); ?></h1>
                <?php the_content(); ?>
            </article>
        <?php endwhile; ?>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
```

#### `wp-content/themes/fresh-consultant/template-parts/training-card.php`

Buat file ini dan tempel kode mulai baris 1.

```php
<?php
$post_id = (int) $args['post_id'];
$summary = fc_training_summary( $post_id );
$categories = wp_list_pluck( fc_training_terms( $post_id, 'kategori_pelatihan' ), 'name' );
$meta = array_filter( array( implode( ', ', $categories ), $summary['city'] ) );
?>
<article class="fc-card">
    <div class="fc-card-media">
        <?php fc_theme_picture( $post_id ); ?>
        <?php if ( $summary['method'] !== '' ) : ?>
            <span class="fc-card-method"><?php echo esc_html( $summary['method'] ); ?></span>
        <?php endif; ?>
    </div>
    <div class="fc-card-body">
        <h3><a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"><?php echo esc_html( get_the_title( $post_id ) ); ?></a></h3>
        <?php if ( $meta ) : ?>
            <p class="fc-card-meta"><?php echo esc_html( implode( ' | ', $meta ) ); ?></p>
        <?php endif; ?>
        <p class="fc-card-date"><?php fc_theme_icon( 'calendar' ); ?> <?php echo esc_html( $summary['date'] ); ?></p>
    </div>
</article>
```

#### `wp-content/themes/fresh-consultant/front-page.php`

Buat file ini dan tempel kode mulai baris 1.

```php
<?php
get_header();

$ready = function_exists( 'fc_training_summary' );
$state = $ready ? fc_catalog_state() : array();
$groups = fc_catalog_groups();
$results = array();
if ( $ready ) {
    foreach ( $groups as $group => list( $label, $page_key ) ) {
        if ( $state['sertifikasi'] !== '' && $state['sertifikasi'] !== $group ) {
            $state[ $page_key ] = 1;
            continue;
        }
        list( $query, $state[ $page_key ] ) = fc_catalog_query( $group, $state );
        $results[ $group ] = $query;
    }
}
?>
<main id="konten" class="fc-catalog">
    <section class="fc-hero" aria-labelledby="fc-catalog-title">
        <?php if ( has_header_image() ) : ?>
            <?php $image = get_custom_header(); ?>
            <img class="fc-hero-image fc-hero-custom" src="<?php echo esc_url( get_header_image() ); ?>" width="<?php echo esc_attr( $image->width ); ?>" height="<?php echo esc_attr( $image->height ); ?>" alt="" fetchpriority="high">
        <?php else : ?>
            <img class="fc-hero-image" src="<?php echo esc_url( fc_theme_asset( 'catalog-hero.webp' ) ); ?>" width="1600" height="723" alt="" fetchpriority="high">
        <?php endif; ?>
        <div class="fc-shell fc-hero-content">
            <p>Program Pelatihan</p>
            <h1 id="fc-catalog-title">Kembangkan Kompetensi, Siapkan<br class="fc-desktop-break"> Diri untuk Tantangan Profesional</h1>
        </div>
    </section>

    <div class="fc-shell fc-search-wrap" id="pencarian">
        <?php if ( $ready ) : ?>
            <form class="fc-search" action="<?php echo esc_url( home_url( '/' ) . '#daftar-pelatihan' ); ?>" method="get" role="search" aria-label="Cari dan filter pelatihan">
                <div class="fc-search-row">
                    <label class="fc-search-field">
                        <span class="fc-visually-hidden">Cari pelatihan atau kompetensi</span>
                        <?php fc_theme_icon( 'search' ); ?>
                        <input id="fc-q" name="q" type="search" maxlength="120" placeholder="Cari pelatihan atau kompetensi..." value="<?php echo esc_attr( $state['q'] ); ?>">
                    </label>
                    <button class="fc-button" type="submit">Cari Pelatihan</button>
                </div>
                <div class="fc-filters">
                    <?php foreach ( fc_catalog_filters() as $key => list( $label, $taxonomy ) ) : ?>
                        <?php $terms = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => true ) ); ?>
                        <label class="fc-filter">
                            <span class="fc-visually-hidden"><?php echo esc_html( $label ); ?></span>
                            <select name="<?php echo esc_attr( $key ); ?>">
                                <option value=""><?php echo esc_html( $label ); ?></option>
                                <?php foreach ( is_array( $terms ) ? $terms : array() as $term ) : ?>
                                    <?php if ( $key === 'sertifikasi' && ! isset( $groups[ $term->slug ] ) ) { continue; } ?>
                                    <option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $state[ $key ], $term->slug ); ?>><?php echo esc_html( $term->name ); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php fc_theme_icon( 'down' ); ?>
                        </label>
                    <?php endforeach; ?>
                    <label class="fc-filter">
                        <span class="fc-visually-hidden">Urutkan</span>
                        <select name="urut">
                            <?php foreach ( fc_catalog_orders() as $key => $label ) : ?>
                                <option value="<?php echo esc_attr( $key ); ?>" <?php selected( $state['urut'], $key ); ?>><?php echo esc_html( $key === 'tanggal-naik' ? 'Urutkan' : $label ); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php fc_theme_icon( 'down' ); ?>
                    </label>
                    <?php if ( $state['q'] !== '' || $state['urut'] !== 'tanggal-naik' || array_filter( array_intersect_key( $state, fc_catalog_filters() ) ) ) : ?>
                        <a class="fc-reset" href="<?php echo esc_url( home_url( '/' ) . '#pencarian' ); ?>">Reset filter</a>
                    <?php endif; ?>
                </div>
            </form>
        <?php else : ?>
            <p>Katalog belum tersedia.</p>
        <?php endif; ?>
    </div>

    <div id="daftar-pelatihan">
        <?php foreach ( $results as $group => $query ) : ?>
            <?php
            list( $label, $page_key ) = $groups[ $group ];
            $current_page = $state[ $page_key ];
            ?>
            <section class="fc-catalog-group <?php echo $group === 'non-sertifikasi' ? 'fc-catalog-group-tinted' : ''; ?>" id="<?php echo esc_attr( $group ); ?>">
                <div class="fc-shell">
                    <h2><?php echo esc_html( $label ); ?></h2>
                    <?php if ( $query->have_posts() ) : ?>
                        <div class="fc-grid">
                            <?php while ( $query->have_posts() ) : $query->the_post(); ?>
                                <?php get_template_part( 'template-parts/training-card', null, array( 'post_id' => get_the_ID() ) ); ?>
                            <?php endwhile; ?>
                        </div>
                        <?php if ( $query->max_num_pages > 1 ) : ?>
                            <nav class="fc-pagination" aria-label="<?php echo esc_attr( 'Halaman ' . $label ); ?>">
                                <?php
                                $last = (int) $query->max_num_pages;
                                $pages = array_unique( array_merge( array( 1 ), range( max( 1, $current_page - 2 ), min( $last, $current_page + 2 ) ), array( $last ) ) );
                                $previous = 0;
                                ?>
                                <?php if ( $current_page > 1 ) : ?>
                                    <a class="fc-page-arrow" href="<?php echo esc_url( fc_catalog_page_url( $state, $page_key, $current_page - 1, $group ) ); ?>" aria-label="Halaman sebelumnya"><?php fc_theme_icon( 'previous' ); ?></a>
                                <?php else : ?>
                                    <span class="fc-page-arrow" aria-hidden="true"><?php fc_theme_icon( 'previous' ); ?></span>
                                <?php endif; ?>
                                <?php
                                foreach ( $pages as $number ) :
                                    ?>
                                    <?php if ( $number > $previous + 1 ) : ?><span aria-hidden="true">…</span><?php endif; ?>
                                    <?php if ( $number === $current_page ) : ?>
                                        <span aria-current="page"><?php echo esc_html( $number ); ?></span>
                                    <?php else : ?>
                                        <a href="<?php echo esc_url( fc_catalog_page_url( $state, $page_key, $number, $group ) ); ?>" aria-label="<?php echo esc_attr( 'Halaman ' . $number ); ?>"><?php echo esc_html( $number ); ?></a>
                                    <?php endif; ?>
                                    <?php $previous = $number; ?>
                                <?php endforeach; ?>
                                <?php if ( $current_page < $last ) : ?>
                                    <a class="fc-page-arrow" href="<?php echo esc_url( fc_catalog_page_url( $state, $page_key, $current_page + 1, $group ) ); ?>" aria-label="Halaman berikutnya"><?php fc_theme_icon( 'next' ); ?></a>
                                <?php else : ?>
                                    <span class="fc-page-arrow" aria-hidden="true"><?php fc_theme_icon( 'next' ); ?></span>
                                <?php endif; ?>
                            </nav>
                        <?php endif; ?>
                    <?php else : ?>
                        <p>Tidak ada pelatihan yang cocok. <a href="<?php echo esc_url( home_url( '/' ) . '#pencarian' ); ?>">Reset filter</a></p>
                    <?php endif; ?>
                    <?php wp_reset_postdata(); ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>
</main>
<?php get_footer(); ?>
```

Buka beranda. Cari kata **Simulasi**, gabungkan metode dan lokasi, lalu klik **Cari Pelatihan** untuk menerapkan pilihan. Ganti urutan dan gunakan **Reset filter** untuk kembali ke katalog awal. Dari hasil tanpa filter, buka halaman 2 untuk Sertifikasi lalu halaman 2 untuk Non Sertifikasi. Keduanya harus tetap di halaman 2. Coba juga URL dengan `hal_sertifikasi=999` dan pastikan halaman terakhir aktif. Untuk permintaan normal, setiap kelompok menjalankan satu kueri. Kode melakukan kueri tambahan jika nomor halaman yang diminta tidak memiliki hasil.

**Cek sebelum lanjut.** Kartu berisi data dari pelatihan dan kedua kelompok bisa dipaginasi sendiri. Tampilan visual diselesaikan pada langkah 6. [Parameter WP_Query](https://developer.wordpress.org/reference/classes/wp_query/)

### 6. Buat detail dan tambahkan CSS responsif

Gunakan [mockup detail](../source/Design1.2.png) sebagai acuan saat mengecek susunan hero, ringkasan, dan bagian jadwal.

#### `wp-content/themes/fresh-consultant/single-pelatihan.php`

Buat file ini dan tempel kode mulai baris 1.

```php
<?php get_header(); ?>
<main id="konten" class="fc-detail">
    <?php while ( have_posts() ) : the_post(); ?>
        <?php
        $post_id = get_the_ID();
        $summary = fc_training_summary( $post_id );
        $schedule = fc_training_schedule( $post_id );
        $certificate = get_post_meta( $post_id, '_fc_certificate', true );
        $sections = array(
            'overview' => 'Overview', 'kurikulum' => 'Kurikulum', 'persyaratan' => 'Persyaratan',
            'fasilitas' => 'Fasilitas', 'training-method' => 'Training Method', 'jadwal' => 'Jadwal',
        );
        $details = array(
            'persyaratan' => array( 'requirements', 'Persyaratan Peserta' ),
            'fasilitas' => array( 'facilities', 'Fasilitas' ),
            'training-method' => array( 'training_method', 'Training Method' ),
        );
        $category_ids = wp_list_pluck( fc_training_terms( $post_id, 'kategori_pelatihan' ), 'term_id' );
        $related = $category_ids ? get_posts( array(
            'post_type' => 'pelatihan', 'post_status' => 'publish', 'posts_per_page' => 3,
            'post__not_in' => array( $post_id ), 'orderby' => array( 'title' => 'ASC', 'ID' => 'ASC' ),
            'tax_query' => array(
                array( 'taxonomy' => 'kategori_pelatihan', 'field' => 'term_id', 'terms' => $category_ids, 'include_children' => false ),
            ),
        ) ) : array();
        ?>
        <section class="fc-detail-hero">
            <div class="fc-shell fc-detail-hero-inner">
                <div>
                    <h1><?php the_title(); ?></h1>
                    <?php if ( $certificate !== '' ) : ?>
                        <p class="fc-certificate"><?php fc_theme_icon( 'check' ); ?> <?php echo esc_html( $certificate ); ?></p>
                    <?php endif; ?>
                    <a class="fc-button" href="#jadwal">Lihat Jadwal Pelatihan</a>
                </div>
                <?php fc_theme_picture( $post_id, true ); ?>
            </div>
        </section>
        <div class="fc-detail-facts">
            <ul class="fc-shell" aria-label="Ringkasan pelatihan">
                <?php foreach ( array( 'date' => array( 'Jadwal', 'calendar' ), 'method' => array( 'Metode', 'screen' ), 'city' => array( 'Lokasi', 'pin' ) ) as $key => list( $label, $icon ) ) : ?>
                    <?php if ( $summary[ $key ] !== '' ) : ?>
                        <li>
                            <?php fc_theme_icon( $icon ); ?>
                            <span class="fc-visually-hidden"><?php echo esc_html( $label ); ?> </span>
                            <?php echo esc_html( $summary[ $key ] ); ?>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="fc-section-nav">
            <nav class="fc-shell" aria-label="Bagian pelatihan">
                <?php foreach ( $sections as $anchor => $label ) : ?>
                    <a href="#<?php echo esc_attr( $anchor ); ?>"><?php echo esc_html( $label ); ?></a>
                <?php endforeach; ?>
            </nav>
        </div>
        <div class="fc-shell fc-detail-content">
            <article class="fc-detail-body">
                <section id="overview"><h2>Tentang Pelatihan</h2><?php the_content(); ?></section>
                <section id="kurikulum">
                    <h2>Modul yang Dipelajari</h2>
                    <?php $modules = preg_split( '/\R/u', trim( get_post_meta( $post_id, '_fc_curriculum', true ) ), -1, PREG_SPLIT_NO_EMPTY ); ?>
                    <?php if ( ! $modules ) : ?><p>Kurikulum belum tersedia.</p><?php endif; ?>
                    <?php foreach ( $modules ?: array() as $module ) : ?>
                        <?php list( $title, $description ) = array_pad( array_map( 'trim', explode( '|', $module, 2 ) ), 2, '' ); ?>
                        <?php if ( $title === '' ) { continue; } ?>
                        <details open>
                            <summary><?php echo esc_html( $title ); ?><?php fc_theme_icon( 'down' ); ?></summary>
                            <?php if ( $description !== '' ) : ?>
                                <p><?php fc_theme_icon( 'check' ); ?> <?php echo esc_html( $description ); ?></p>
                            <?php endif; ?>
                        </details>
                    <?php endforeach; ?>
                </section>
                <?php foreach ( $details as $anchor => list( $key, $title ) ) : ?>
                    <?php $lines = preg_split( '/\R/u', trim( get_post_meta( $post_id, '_fc_' . $key, true ) ), -1, PREG_SPLIT_NO_EMPTY ); ?>
                    <section id="<?php echo esc_attr( $anchor ); ?>">
                        <h2><?php echo esc_html( $title ); ?></h2>
                        <?php if ( $lines ) : ?>
                            <ul class="fc-check-list">
                                <?php foreach ( $lines as $line ) : ?>
                                    <li><?php fc_theme_icon( 'check' ); ?> <?php echo esc_html( $line ); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else : ?>
                            <p>Informasi belum tersedia.</p>
                        <?php endif; ?>
                    </section>
                <?php endforeach; ?>
                <section id="jadwal">
                    <h2>Jadwal Pelatihan Tersedia</h2>
                    <?php if ( $schedule ) : ?>
                        <table class="fc-table">
                            <thead><tr><th scope="col">Tanggal</th><th scope="col">Tempat</th><th scope="col">Kota</th></tr></thead>
                            <tbody>
                            <?php foreach ( $schedule as $row ) : ?>
                                <?php $city = get_term( $row['city'], 'lokasi_pelatihan' ); ?>
                                <tr>
                                    <td><?php echo esc_html( fc_training_date( $row['start'], $row['end'] ) ); ?></td>
                                    <td><?php echo esc_html( $row['place'] !== '' ? $row['place'] : 'Belum tersedia' ); ?></td>
                                    <td><?php echo esc_html( $city instanceof WP_Term ? $city->name : 'Belum tersedia' ); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else : ?>
                        <p>Jadwal belum tersedia.</p>
                    <?php endif; ?>
                </section>
            </article>
            <aside class="fc-detail-aside" aria-labelledby="fc-aside-title">
                <h2 id="fc-aside-title">Tanya tentang pelatihan ini</h2>
                <dl>
                    <dt>Judul Pelatihan</dt>
                    <dd><?php echo esc_html( get_the_title( $post_id ) ); ?></dd>
                    <dt>Jadwal</dt>
                    <dd><?php echo esc_html( $summary['date'] ); ?></dd>
                </dl>
                <a class="fc-button" href="#kontak">Hubungi Kami</a>
            </aside>
        </div>
        <?php if ( $related ) : ?>
            <section class="fc-related" aria-labelledby="fc-related-title">
                <div class="fc-shell">
                    <h2 id="fc-related-title">Pelatihan yang Mungkin Anda Butuhkan</h2>
                    <div class="fc-grid">
                        <?php foreach ( $related as $training ) : ?>
                            <?php get_template_part( 'template-parts/training-card', null, array( 'post_id' => $training->ID ) ); ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
```

#### `wp-content/themes/fresh-consultant/style.css`

Pertahankan header tema di baris 1–5 yang diakhiri `*/`. Tempel blok berikut sesudah header, mulai baris 6. CTA **Lihat jadwal** membuka bagian jadwal pada Fase 03. CTA pendaftaran akan disambungkan pada Fase 04.

```css
@font-face {
    font-family: Montserrat;
    src: url("assets/montserrat-latin.woff2") format("woff2");
    font-weight: 400 800;
    font-display: swap;
}

:root {
    --fc-ink: #141c33;
    --fc-text: #131518;
    --fc-muted: #555e6b;
    --fc-white: #fff;
    --fc-blue: #1d4a9d;
    --fc-navy: #000d27;
    --fc-line: #e2e5e8;
    --fc-tint: #e8eef8;
    --fc-panel: #f6f8fa;
    --fc-font: Montserrat, system-ui, sans-serif;
}

*, *::before, *::after { box-sizing: border-box; }
body { margin: 0; background: var(--fc-white); color: var(--fc-text); font: .9375rem/1.6 system-ui, sans-serif; }
img { display: block; max-width: 100%; height: auto; }
a { color: var(--fc-blue); }
a:hover { text-decoration: underline; }
:focus-visible { outline: 3px solid #3278d9; outline-offset: 4px; }
h1, h2, h3, .fc-button { font-family: var(--fc-font); line-height: 1.2; }
h1 { color: var(--fc-ink); font-size: clamp(1.8rem, 3.2vw, 2.25rem); font-weight: 700; }
h2 { color: #121418; font-size: clamp(1.6rem, 2.6vw, 2rem); font-weight: 650; }
h3 { font-size: 1.0625rem; font-weight: 550; }
.fc-shell { width: min(80rem, calc(100% - clamp(2rem, 11.111vw, 10rem))); margin-inline: auto; }
.fc-section { padding-block: clamp(1.75rem, 5vw, 3.5rem); }
.fc-icon { display: inline-block; width: 1.15em; height: 1.15em; flex: 0 0 auto; vertical-align: -.18em; }
.fc-visually-hidden, .fc-skip:not(:focus) { position: absolute; width: 1px; height: 1px; margin: -1px; padding: 0; border: 0; clip-path: inset(50%); overflow: hidden; white-space: nowrap; }
.fc-skip:focus { position: fixed; top: 1rem; left: 1rem; z-index: 20; background: white; padding: .65rem 1rem; }
.fc-button { display: inline-flex; align-items: center; justify-content: center; min-height: 3rem; border: 1px solid transparent; border-radius: 100vmax; padding: .75rem 1.1rem; background: var(--fc-blue); color: white; font-size: .875rem; font-weight: 700; text-align: center; text-decoration: none; cursor: pointer; }
.fc-button:hover { background: #163e86; color: white; text-decoration: none; }

.fc-header { position: relative; z-index: 3; background: white; }
.fc-catalog-page .fc-header { position: absolute; inset: 0 0 auto; background: transparent; color: white; }
.fc-catalog-page.admin-bar .fc-header { top: var(--wp-admin--admin-bar--height, 32px); }
.fc-header-inner { display: flex; align-items: center; gap: clamp(.8rem, 4vw, 3.75rem); min-height: 5.5rem; }
.fc-brand img, .fc-footer-mark img { width: clamp(6.6rem, 9vw, 8rem); max-height: 4.4rem; object-fit: contain; }
.fc-catalog-page .fc-brand .fc-logo-fallback, .fc-footer-mark img { filter: brightness(0) invert(1); }
.fc-desktop-nav { display: none; align-items: center; gap: clamp(.95rem, 2.8vw, 2.55rem); }
.fc-desktop-nav a, .fc-search-link, .fc-nav nav a { color: inherit; font-weight: 500; text-decoration: none; }
.fc-desktop-nav a:hover { text-decoration: underline; text-underline-offset: .25rem; }
.fc-training-nav { position: relative; }
.fc-training-nav summary { display: flex; align-items: center; gap: .5rem; min-height: 2.75rem; list-style: none; cursor: pointer; }
.fc-training-nav summary::-webkit-details-marker { display: none; }
.fc-training-nav summary .fc-icon { width: .95rem; height: .95rem; }
.fc-training-nav > div { position: absolute; inset: 100% auto auto -.75rem; padding: .35rem .7rem; min-width: 11rem; border: 1px solid var(--fc-line); border-radius: .5rem; color: var(--fc-text); background: white; box-shadow: 0 10px 24px #000d2726; }
.fc-training-nav a { display: flex; align-items: center; min-height: 2.75rem; padding-inline: .35rem; }
.fc-header-actions { display: flex; align-items: center; gap: clamp(.5rem, 2.1vw, 1.9rem); margin-inline-start: auto; }
.fc-search-link { display: grid; place-items: center; width: 2.75rem; height: 2.75rem; border-radius: 50%; position: relative; }
.fc-search-link::before { content: ""; position: absolute; inset: .35rem; border: 1px solid currentColor; border-radius: 50%; opacity: .45; }
.fc-contact-link { min-height: 2.75rem; }
.fc-nav { position: relative; }
.fc-nav summary { display: flex; align-items: center; gap: .35rem; min-height: 2.75rem; padding: .45rem .25rem; cursor: pointer; list-style: none; }
.fc-nav summary::-webkit-details-marker { display: none; }
.fc-nav nav { position: absolute; inset-inline-end: 0; min-width: 10.5rem; padding: .35rem .65rem; color: var(--fc-text); background: white; border: 1px solid var(--fc-line); border-radius: .5rem; box-shadow: 0 10px 24px #000d2726; }
.fc-nav nav a { display: flex; align-items: center; min-height: 2.75rem; padding-inline: .45rem; }
.fc-nav nav a:hover { text-decoration: underline; }

.fc-hero { position: relative; isolation: isolate; min-height: clamp(27rem, 45.14vw, 40.625rem); background: #152236; color: white; }
.fc-hero-image { position: absolute; inset: 0; z-index: -2; width: 100%; height: 100%; object-fit: cover; object-position: center; }
.fc-hero::before { content: ""; position: absolute; inset: 0; z-index: -1; background: linear-gradient(90deg, #0b172c38, transparent 76%); }
.fc-hero:has(.fc-hero-custom)::before { background: #0b172c99; }
.fc-hero-content { padding-block: clamp(12.5rem, 22.5vw, 20.25rem) 3.5rem; }
.fc-hero-content p { font: 650 clamp(1rem, 1.35vw, 1.2rem)/1.25 var(--fc-font); margin: 0 0 .85rem; }
.fc-hero-content h1 { position: relative; color: white; font-size: clamp(1.85rem, 3.4vw, 2.25rem); max-width: 50rem; margin: 0; padding-inline-start: 2.05rem; }
.fc-hero-content h1::before { content: ""; position: absolute; inset: .12em auto .12em 0; width: .72rem; border-radius: 1rem; background: var(--fc-blue); }
.fc-desktop-break { display: none; }
.fc-search-wrap { padding-block: clamp(2.4rem, 7.65vw, 6.9rem) clamp(3.4rem, 9vw, 8.1rem); scroll-margin-top: 1.5rem; }
.fc-search-row { display: grid; grid-template-columns: minmax(0, 1fr) auto; align-items: stretch; gap: 1rem; }
.fc-search-field { display: flex; align-items: center; min-width: 0; gap: .85rem; border: 1px solid var(--fc-line); border-radius: 100vmax; padding-inline: 1.1rem; color: var(--fc-muted); }
.fc-search-field .fc-icon { width: 1.2rem; height: 1.2rem; }
.fc-search input { width: 100%; min-width: 0; min-height: 2.9rem; padding: 0; border: 0; border-radius: .3rem; background: none; color: var(--fc-text); font: inherit; }
.fc-search input::placeholder { color: var(--fc-muted); }
.fc-filters { display: flex; align-items: center; flex-wrap: wrap; gap: .72rem; margin-top: 1rem; }
.fc-filter { position: relative; display: flex; }
.fc-filter select { appearance: none; field-sizing: content; min-height: 2.75rem; max-width: min(100%, 17rem); border: 1px solid var(--fc-line); border-radius: 100vmax; padding: .45rem 2.05rem .45rem .95rem; background: var(--fc-white); color: var(--fc-text); font: .875rem system-ui, sans-serif; cursor: pointer; }
.fc-filter .fc-icon { position: absolute; inset-inline-end: .7rem; top: 50%; width: .95rem; height: .95rem; transform: translateY(-50%); pointer-events: none; }
.fc-reset { padding: .65rem .25rem; font-size: .875rem; }

.fc-catalog-group { position: relative; padding-block-end: clamp(3.5rem, 8vw, 7.2rem); }
.fc-catalog-group h2, .fc-related h2 { margin: 0 0 clamp(1.5rem, 3vw, 2.65rem); }
.fc-catalog-group-tinted { isolation: isolate; overflow: clip; background: var(--fc-tint); padding-block-start: clamp(3.6rem, 8.15vw, 7.3rem); padding-block-end: clamp(3.1rem, 7vw, 6.3rem); }
.fc-catalog-group-tinted .fc-pagination { margin-top: clamp(1.75rem, 2.7vw, 2.4rem); }
.fc-catalog-group-tinted::before, .fc-catalog-group-tinted::after { content: ""; position: absolute; bottom: -13rem; right: -7.5rem; width: 29rem; height: 22rem; border: 1.2rem solid #dce5f4; border-radius: 50%; transform: rotate(-35deg); pointer-events: none; z-index: -1; }
.fc-catalog-group-tinted::after { bottom: -10rem; right: -13rem; transform: rotate(-58deg); }
.fc-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: clamp(1.05rem, 2.1vw, 1.875rem); }
.fc-card { display: grid; grid-template-columns: clamp(4.6rem, 8vw, 6.25rem) minmax(0, 1fr); gap: clamp(.65rem, 1.1vw, 1rem); align-items: center; min-width: 0; min-height: 7.75rem; padding: .75rem; background: white; border-radius: 1.25rem; box-shadow: 0 5px 28px #17263b12; }
.fc-card-media { position: relative; align-self: center; aspect-ratio: 1; }
.fc-card-photo { width: 100%; height: 100%; object-fit: cover; object-position: 55% center; border-radius: .75rem; }
.fc-card-method { position: absolute; inset: 0 auto auto 0; max-width: calc(100% + .25rem); padding: .26rem .7rem; border-radius: 100vmax; background: var(--fc-blue); color: white; font-size: .8rem; line-height: 1.3; }
.fc-card-body { min-width: 0; overflow-wrap: anywhere; }
.fc-card h3 { margin: 0 0 .55rem; }
.fc-card h3 a { display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; overflow: hidden; color: var(--fc-text); text-decoration: none; }
.fc-card h3 a:hover { color: var(--fc-blue); text-decoration: underline; }
.fc-card-meta, .fc-card-date { margin: 0; color: var(--fc-muted); font-size: .875rem; line-height: 1.5; }
.fc-card-date { display: flex; align-items: flex-start; gap: .4rem; }
.fc-card-date .fc-icon { margin-top: .17rem; }
.fc-pagination { display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: .45rem; margin-top: clamp(2.3rem, 6vw, 5.25rem); }
.fc-pagination a, .fc-pagination span[aria-current], .fc-pagination .fc-page-arrow { display: grid; place-items: center; width: 2.75rem; height: 2.75rem; border-radius: 50%; border: 1px solid var(--fc-line); color: var(--fc-text); font-size: .875rem; text-decoration: none; }
.fc-pagination span[aria-current], .fc-pagination a.fc-page-arrow { background: var(--fc-blue); border-color: var(--fc-blue); color: white; }
.fc-pagination span.fc-page-arrow { color: var(--fc-muted); }

.fc-detail-hero-inner { display: grid; align-items: center; gap: 1.4rem; padding-block: clamp(2.1rem, 7.2vw, 6.5rem) 1.5rem; }
.fc-detail-hero h1 { max-width: 46.25rem; margin: 0 0 1.35rem; overflow-wrap: anywhere; }
.fc-detail-photo { width: 100%; aspect-ratio: 1.367; object-fit: cover; border-radius: 1.05rem; box-shadow: 0 8px 25px #17263b0d; }
.fc-certificate { display: flex; align-items: flex-start; gap: .75rem; margin: 0 0 1.5rem; padding: .7rem .8rem; border-radius: .5rem; background: var(--fc-tint); color: var(--fc-blue); font-family: var(--fc-font); font-weight: 650; }
.fc-certificate .fc-icon { width: 1.28rem; height: 1.28rem; margin-top: .1rem; }
.fc-detail-facts { background: #f8faf8; border-block: 1px solid var(--fc-line); color: var(--fc-ink); }
.fc-detail-facts ul { display: flex; flex-wrap: wrap; gap: clamp(1rem, 3vw, 2.2rem); list-style: none; margin-block: 0; padding-block: 1.82rem; padding-inline: 0; }
.fc-detail-facts li { display: flex; flex-direction: column; align-items: center; gap: .25rem; min-width: min(7.5rem, 42vw); text-align: center; }
.fc-detail-facts .fc-icon { width: 1.22rem; height: 1.22rem; }
.fc-section-nav { border-bottom: 1px solid var(--fc-line); }
.fc-section-nav nav { display: flex; flex-wrap: wrap; gap: .2rem clamp(.7rem, 2.2vw, 1.75rem); }
.fc-section-nav a { display: inline-flex; align-items: center; min-height: 3.15rem; border-bottom: 3px solid transparent; color: var(--fc-text); font: 650 .875rem/1.25 var(--fc-font); text-decoration: none; }
.fc-section-nav a:hover, .fc-section-nav a:focus-visible, .fc-detail:not(:has(section:target)) .fc-section-nav a[href="#overview"] { border-color: var(--fc-blue); color: var(--fc-blue); }
.fc-detail:has(#overview:target) a[href="#overview"], .fc-detail:has(#kurikulum:target) a[href="#kurikulum"], .fc-detail:has(#persyaratan:target) a[href="#persyaratan"], .fc-detail:has(#fasilitas:target) a[href="#fasilitas"], .fc-detail:has(#training-method:target) a[href="#training-method"], .fc-detail:has(#jadwal:target) .fc-section-nav a[href="#jadwal"] { border-color: var(--fc-blue); color: var(--fc-blue); }
.fc-detail-content { display: grid; gap: clamp(1.75rem, 3vw, 2rem); align-items: start; padding-block: clamp(2rem, 4.8vw, 4.3rem); }
.fc-detail-body { min-width: 0; overflow-wrap: anywhere; }
.fc-detail-body section { padding-bottom: clamp(1.6rem, 4vw, 3rem); scroll-margin-top: 1rem; }
.fc-detail-body section:last-child { padding-bottom: 0; }
.fc-detail-body h2, .fc-related h2 { margin: 0 0 1.65rem; }
.fc-detail-body p { margin: 0 0 1rem; color: var(--fc-muted); }
.fc-detail-body details, .fc-check-list { border-radius: .55rem; background: var(--fc-panel); margin: 0 0 1rem; }
.fc-detail-body summary { display: flex; align-items: center; justify-content: space-between; min-height: 3rem; padding: .72rem 1.15rem; border-radius: .55rem; background: #eef2f7; color: var(--fc-ink); font: 650 .95rem/1.3 var(--fc-font); cursor: pointer; list-style: none; }
.fc-detail-body summary::-webkit-details-marker { display: none; }
.fc-detail-body details[open] summary .fc-icon { transform: rotate(180deg); }
.fc-detail-body details p, .fc-check-list li { display: flex; align-items: flex-start; gap: .8rem; padding: .9rem 1.1rem; margin: 0; color: var(--fc-ink); }
.fc-detail-body details p .fc-icon, .fc-check-list .fc-icon { margin-top: .2rem; }
.fc-check-list { list-style: none; padding: .2rem 1.1rem; }
.fc-check-list li { padding-inline: 0; }
.fc-check-list li + li { border-top: 1px solid var(--fc-line); }
.fc-detail-aside { padding: 1.65rem 1.8rem; border: 1px solid #d5d9dd; border-radius: .9rem; }
.fc-detail-aside h2 { font-size: 1.2rem; margin: 0 0 1.25rem; }
.fc-detail-aside dt { font-weight: 650; }
.fc-detail-aside dd { padding: .5rem .85rem; margin: .25rem 0 1rem; border: 1px solid var(--fc-line); border-radius: 1rem; color: var(--fc-muted); overflow-wrap: anywhere; }
.fc-detail-aside .fc-button { width: 100%; }
.fc-table { width: 100%; table-layout: fixed; border-spacing: 0; border: 1px solid var(--fc-line); border-radius: .5rem; background: white; font-size: .875rem; }
.fc-table th, .fc-table td { padding: .85rem; text-align: left; vertical-align: top; overflow-wrap: anywhere; }
.fc-table th { background: var(--fc-ink); color: white; }
.fc-table th:first-child { width: 42%; border-radius: .45rem 0 0; }
.fc-table th:last-child { border-radius: 0 .45rem 0 0; }
.fc-table td:first-child { font-weight: 650; }
.fc-table tbody tr + tr td { border-top: 1px solid var(--fc-line); }
.fc-related { padding-block: clamp(3rem, 8vw, 7rem); background: var(--fc-panel); }

.fc-footer { padding-block: clamp(2.75rem, 6vw, 5rem) clamp(2.25rem, 5vw, 4.25rem); background: var(--fc-navy); color: #e6edf7; }
.fc-footer-mark { display: inline-block; margin-bottom: 1.65rem; }
.fc-footer-inner { display: grid; gap: 2rem; }
.fc-footer-identity strong { color: white; font: 700 1rem/1.45 var(--fc-font); }
.fc-footer-identity address { margin-top: .9rem; padding-block: .9rem; border-block: 1px solid #64728c88; font-style: normal; }
.fc-footer-badges, .fc-iso-badges { display: flex; flex-wrap: wrap; gap: .55rem; }
.fc-footer-badges { gap: 1rem 2.1rem; }
.fc-footer-badges p { margin: .75rem 0 .65rem; }
.fc-footer h2 { margin: 0 0 1.35rem; color: #91b2e3; font-size: 1.1rem; font-weight: 550; }
.fc-footer nav, .fc-footer-contact { display: grid; align-content: start; }
.fc-footer a { color: inherit; overflow-wrap: anywhere; text-decoration: none; }
.fc-footer a:hover { text-decoration: underline; }
.fc-footer nav a { display: flex; align-items: center; min-height: 2.75rem; }
.fc-footer-contact a { display: flex; align-items: center; gap: .65rem; min-height: 2.75rem; margin-bottom: 1.25rem; }
.fc-footer-contact small { display: block; font-size: .9rem; }
.fc-contact-icon { display: grid; place-items: center; width: 2.35rem; height: 2.35rem; flex: 0 0 auto; background: var(--fc-blue); color: white; border-radius: 50%; }
.fc-contact-icon .fc-icon { width: 1.2rem; height: 1.2rem; }
.fc-copyright { margin: clamp(2rem, 7vw, 6.1rem) 0 0; padding-top: clamp(1.3rem, 3vw, 2.85rem); border-top: 1px solid #64728c88; font-size: .875rem; }

@media (max-width: 29.99rem) {
    .fc-contact-link { display: none; }
    .fc-header-inner { gap: .5rem; }
    .fc-hero-content h1 { padding-inline-start: 1.15rem; }
    .fc-hero-content h1::before { width: .45rem; }
    .fc-search-row { grid-template-columns: minmax(0, 1fr); gap: .6rem; }
    .fc-search-row button { justify-self: start; }
    .fc-detail-aside { padding: 1.1rem; }
    .fc-table th, .fc-table td { padding: .5rem; }
}

@media (min-width: 40rem) {
    .fc-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .fc-footer-inner { grid-template-columns: 1.3fr .7fr; }
    .fc-footer-identity { grid-row: span 2; }
}

@media (min-width: 64rem) {
    .fc-desktop-nav { display: flex; }
    .fc-nav { display: none; }
    .fc-desktop-break { display: initial; }
    .fc-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .fc-detail-hero-inner { grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr); gap: 3rem; }
    .fc-detail-content { grid-template-columns: minmax(0, 2.06fr) minmax(0, 1fr); }
    .fc-footer-inner { grid-template-columns: minmax(0, 3.2fr) minmax(8rem, .72fr) minmax(14rem, 1.08fr); gap: 2rem; }
    .fc-footer-identity { grid-row: auto; max-width: 38.3rem; }
}
```

Aset di folder tema **assets** membuat foto dan logo dari referensi tampil pada instalasi baru. Untuk menggantinya, buka **Appearance → Customize**, lalu gunakan **Site Identity** untuk logo, **Header Image** untuk foto hero, atau **Kontak** untuk identitas dan kontak footer. Foto yang dipilih melalui **Pelatihan → Edit → Featured Image** menggantikan foto referensi untuk pelatihan tersebut.

**Cek sebelum lanjut.** Dari kartu **Keselamatan Dasar**, buka detail dan bandingkan tanggal, lokasi, dan metode. Jadwal utama demo ini adalah 12 Mei 2030 di Jakarta. Baris dengan tanggal yang sama mempertahankan urutan awal. Uji **Lihat jadwal**, kurikulum dengan tombol Enter, dan salah satu rekomendasi. Gunakan tampilan responsif browser pada 360, 768, dan 1440 piksel.

### 7. Verifikasi dan tutup Fase 03

Jalankan perintah dari terminal kedua.

```bash

find wp-content/themes/fresh-consultant wp-content/plugins/fresh-consultant-core fixtures -name '*.php' -type f -print0 | xargs -0 -r -n1 php -l
curl --noproxy '*' -sS -o /dev/null -w '%{http_code}\n' 'http://127.0.0.1:8081/'
curl --noproxy '*' -sS -o /dev/null -w '%{http_code}\n' 'http://127.0.0.1:8081/pelatihan/demo-keselamatan-dasar/'
curl --noproxy '*' -sS -o /dev/null -w '%{http_code}\n' 'http://127.0.0.1:8081/pelatihan/slug-yang-tidak-ada/'
git diff --check
git status --short --untracked-files=all
```

| Uji | Langkah manual | Hasil yang harus terlihat |
| --- | --- | --- |
| U-01 sebagian | Buka katalog dan detail pada 360, 768, dan 1440 piksel. Tekan Tab untuk menguji menu dan anchor. | Grid menampilkan 1, 2, dan maksimal 3 kolom. Fokus terlihat dan tabel jadwal tidak membuat halaman bergulir horizontal. |
| U-02 | Cari kata dari judul dan deskripsi, gabungkan metode dengan lokasi, ganti urutan, lalu uji pencarian kosong dan reset. | URL mempertahankan filter. Data tanpa jadwal berada di akhir pada kedua urutan tanggal. |
| U-03 | Buka halaman 2 Sertifikasi lalu halaman 2 Non Sertifikasi. Ubah filter dan coba URL dengan nomor halaman 999. | Kedua posisi halaman independen. Filter baru mereset keduanya. Nomor di luar rentang menampilkan halaman terakhir. |
| U-04 | Buka detail dari kartu, buka modul dan rekomendasi, lalu bandingkan nilai kartu serta detail. Buat atau ubah draft uji menjadi **Private**, lalu buka URL-nya di jendela privat. | Kartu dan detail konsisten. Slug hilang dan pelatihan privat memberi HTTP 404 kepada pengunjung. |
| U-08 | Di WP Admin, ubah jadwal utama dan kota salah satu pelatihan, klik **Update**, lalu ulangi pencarian berdasarkan kota dan buka detail. | Perubahan terlihat di kartu, ringkasan, tabel jadwal, serta hasil filter kota. |

Isi [indikator lulus](phases/03-katalog-dan-detail.md#indikator-lulus) sesudah hasil terlihat pada instalasi proyek. Catat tindakan di layar, perintah yang benar-benar dijalankan, serta perubahan aktual. Setelah file ditinjau, commit yang direncanakan memakai pesan `feat: build training catalog and detail`.

```markdown

### Hasil pengerjaan

- **Tanggal dan nomor langkah** …
- **File, baris, dan diff** …
- **Tindakan di layar** …
- **Perintah dan hasil** …
- **Verifikasi dan kendala** …
```


### Revisi visual Fase 03

**Referensi.** [Design1.1](../source/Design1.1.png) menjadi acuan katalog dan [Design1.2](../source/Design1.2.png) menjadi acuan detail. Mockup 2880 px dibaca sebagai viewport desktop 1440 CSS px. [Design1.3](../source/Design1.3.png) adalah referensi pendaftaran Fase 04.

- **Katalog.** Header transparan ditempatkan di atas hero foto. Pencarian dan filter pindah ke bawah hero. Kartu dibuat horizontal dengan gambar, label metode, metadata, dan tanggal. Kelompok kedua memakai area biru muda. Paginasi tetap independen dan jumlah halaman mengikuti data.
- **Detail.** Header putih, hero dua kolom, strip ringkasan, navigasi anchor, akordeon, jadwal, dan area rekomendasi mengikuti hierarki mockup. Kolom kanan menampilkan ringkasan pelatihan dan tautan kontak sampai formulir Fase 04 tersedia.
- **Footer.** Warna, identitas, alamat, lencana, dan kontak mengikuti aset dan teks di mockup. Menu Artikel dan Aktivitas tampil jika halaman WordPress terkait sudah terbit. Tautan sosial memerlukan URL profil.
- **Aset.** `assets/fresh-consultant-mark.png` dan `assets/training-reference.webp` diambil dari area logo dan foto pada Design1.2. `assets/alpk3.webp`, `assets/iso-9001.webp`, dan `assets/iso-45001.webp` diambil dari footer Design1.1. `assets/catalog-hero.webp` adalah rekonstruksi foto hero Design1.1 dengan ImageGen bawaan. Instruksi edit meminta penghapusan logo, navigasi, tombol, judul, dan aksen grafis sambil mempertahankan dua pekerja, komposisi, serta nuansa navy. Font Montserrat disimpan lokal bersama [lisensi OFL](../wp-content/themes/fresh-consultant/assets/montserrat-OFL.txt). Foto pelatihan yang diunggah melalui WP Admin mendapat prioritas atas foto referensi.

#### Pemeriksaan revisi

Perbandingan dilakukan pada katalog dan **Keselamatan Dasar** di WordPress lokal. Pada 1440 px, hero katalog berakhir di y=650, bar pencarian dimulai di y=760, kartu pertama di y=1079, dan kelompok kedua di y=1908. Posisi ini mengikuti skala mockup. Detail menempatkan foto di y=192 dan artikel di y=800. Scrollbar browser, foto hero hasil rekonstruksi, konten demo yang dinamis, dan formulir yang dijadwalkan untuk Fase 04 masih menghasilkan perbedaan visual.

- Grid, foto, dan tabel jadwal diperiksa pada 360, 768, dan 1440 px, serta pada lebar ekuivalen desktop zoom 110% dan 90%. Tidak ditemukan overflow horizontal.
- Menu desktop dan ponsel, filter metode dan kota, reset nomor halaman, paginasi independen, akordeon dengan keyboard, dan tautan jadwal berhasil diuji di browser. Detail tetap menampilkan tiga jadwal dan tiga rekomendasi pada entri uji.
- PHP lulus lint dan `git diff --check` tidak menemukan masalah whitespace. Pemeriksaan visual tidak memakai skor pixel-diff otomatis.

```bash
find wp-content/themes/fresh-consultant -type f -name '*.php' -print0 | xargs -0 -r -n1 php -l
git diff --check
git status --short --untracked-files=all
```

### Pemeriksaan sebelum commit Fase 03

Pada 8 Desember 2026, lint lulus untuk 13 file PHP pada tema, plugin, dan fixture. WP-CLI menampilkan 26 pelatihan terbit. Beranda dan detail Keselamatan Dasar merespons HTTP 200, sedangkan slug yang tidak ada merespons HTTP 404. Commit `feat: build training catalog and detail` mencakup implementasi, aset, fixture, serta bagian Fase 03 dari work log.

```bash
find wp-content/themes/fresh-consultant wp-content/plugins/fresh-consultant-core fixtures -type f -name '*.php' -print0 | xargs -0 -r -n1 php -l
wp post list --post_type=pelatihan --post_status=publish --format=count
git diff --cached --check
git commit -m "feat: build training catalog and detail"
```

## 8 Desember 2026 — Rencana manual Fase 04

**Status.** Panduan dan kode siap diterapkan manual. Kode contoh diuji di salinan WordPress terpisah. Tema, plugin, database, dan status kelulusan pada instalasi proyek belum diubah untuk Fase 04. Periksa [indikator Fase 03](phases/03-katalog-dan-detail.md#indikator-lulus) sebelum memulai. Acuan fase ini ada di [Fase 04](phases/04-formulir-dan-admin.md), [PRD](prd.md), dan [SRS](srs.md#pemrosesan-formulir).

Nomor baris mengacu pada file setelah revisi visual Fase 03. Jika sebelumnya sudah ada edit tambahan, cari potongan kode yang disebutkan sebagai penanda. Buat file baru sebelum menambahkan baris `require_once` yang memuatnya.

### 1. Siapkan lingkungan dan cek halaman detail

Dari root proyek, pastikan instalasi dan plugin tersedia, serta cek rute detail dari fixture. Jalankan server dari terminal terpisah jika port 8081 belum aktif.

```bash
cd "/home/geats/Project/PT Arena Wisata Mandiri"
export PATH="$HOME/.config/FlyEnv/app/static-php-8.3.32/bin:$PATH"
wp core is-installed
wp plugin get fresh-consultant-core --fields=name,status
wp option get permalink_structure
wp post list --post_type=pelatihan --post_status=publish --fields=ID,post_name --format=table
git status --short --branch
```

Jika server belum aktif, jalankan perintah ini di terminal terpisah dari root proyek.

```bash
wp server --host=127.0.0.1 --port=8081
```

**Cek.** Buka [detail Keselamatan Dasar](http://127.0.0.1:8081/pelatihan/demo-keselamatan-dasar/) dan salin ID pelatihan terbit dari keluaran WP-CLI. Contoh berikut menyebutnya `ID_PELATIHAN`. Saat mengetik URL uji, ganti nama tersebut dengan angka yang kamu dapat.

### 2. Buat penyimpanan permintaan dan handler POST

Plugin mendaftarkan tipe konten privat `permintaan`. WP Admin menampilkan daftar dan isi entri untuk pengguna dengan capability `manage_options`. Setiap entri menyimpan sumber, referensi pelatihan, dan isian yang telah divalidasi. Nama serta kontak berada di isi entri privat. Kunci MySQL mencegah dua pengiriman dengan token yang sama membuat dua entri.

Ketika ada kesalahan yang bisa diperbaiki, handler mengembalikan pengunjung ke formulir dengan HTTP 303. Cookie berisi penanda acak. Isian yang aman serta pesan kesalahan disimpan sementara di server selama paling lama lima menit tanpa masuk ke URL. Setelah berhasil, pesan konfirmasi ditampilkan berdasarkan hasil penyimpanan. [Handler POST WordPress](https://developer.wordpress.org/reference/hooks/admin_post_nopriv_action/) · [Nonce WordPress](https://developer.wordpress.org/apis/security/nonces/) · [Kunci MySQL](https://dev.mysql.com/doc/refman/9.7/en/locking-functions.html)

#### `wp-content/plugins/fresh-consultant-core/includes/requests.php`

Buat file ini dan salin seluruh blok mulai baris 1.

```php
<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', static function () {
    register_post_type( 'permintaan', array(
        'labels' => array(
            'name' => 'Permintaan Pelatihan',
            'singular_name' => 'Permintaan Pelatihan',
            'edit_item' => 'Detail Permintaan',
        ),
        'public' => false, 'publicly_queryable' => false, 'show_ui' => true,
        'show_in_rest' => false, 'show_in_nav_menus' => false, 'exclude_from_search' => true,
        'has_archive' => false, 'rewrite' => false, 'query_var' => false,
        'supports' => false, 'map_meta_cap' => false, 'menu_icon' => 'dashicons-feedback',
        'capabilities' => array(
            'edit_post' => 'manage_options', 'read_post' => 'manage_options',
            'edit_posts' => 'manage_options', 'edit_others_posts' => 'manage_options',
            'edit_private_posts' => 'manage_options', 'edit_published_posts' => 'manage_options',
            'read_private_posts' => 'manage_options', 'publish_posts' => 'manage_options',
            'create_posts' => 'do_not_allow', 'delete_post' => 'do_not_allow',
            'delete_posts' => 'do_not_allow', 'delete_private_posts' => 'do_not_allow',
            'delete_others_posts' => 'do_not_allow',
        ),
    ) );
} );

function fc_request_payload( WP_Post $post ): array {
    $data = json_decode( $post->post_content, true );
    return is_array( $data ) ? $data : array();
}

add_filter( 'the_title', static function ( $title, $id ) {
    return is_admin() && $id && get_post_type( $id ) === 'permintaan'
        ? sprintf( 'Permintaan #%d', $id )
        : $title;
}, 10, 2 );

add_filter( 'manage_permintaan_posts_columns', static function () {
    return array( 'title' => 'Permintaan', 'fc_source' => 'Sumber', 'date' => 'Waktu Masuk' );
} );

add_action( 'manage_permintaan_posts_custom_column', static function ( $column, $id ) {
    if ( $column === 'fc_source' && current_user_can( 'manage_options' ) ) {
        $data = fc_request_payload( get_post( $id ) );
        echo esc_html( $data['source'] ?? '' );
    }
}, 10, 2 );

add_action( 'add_meta_boxes_permintaan', static function () {
    remove_meta_box( 'submitdiv', 'permintaan', 'side' );
    add_meta_box( 'fc_request_data', 'Isi Permintaan', static function ( WP_Post $post ) {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        $data = fc_request_payload( $post );
        $fields = array(
            'source' => 'Sumber', 'training_id' => 'ID Pelatihan', 'title' => 'Judul Pelatihan',
            'participants' => 'Jumlah Peserta', 'company' => 'Nama Perusahaan',
            'name' => 'Nama Lengkap', 'email' => 'Email', 'phone' => 'No. HP', 'message' => 'Pesan',
        );
        echo '<dl>';
        printf( '<dt><strong>Waktu Masuk</strong></dt><dd>%s</dd>', esc_html( get_the_date( 'Y-m-d H:i', $post ) ) );
        foreach ( $fields as $key => $label ) {
            if ( isset( $data[ $key ] ) && $data[ $key ] !== '' && $data[ $key ] !== 0 ) {
                printf( '<dt><strong>%s</strong></dt><dd>%s</dd>', esc_html( $label ), nl2br( esc_html( (string) $data[ $key ] ) ) );
            }
        }
        echo '</dl>';
    }, 'permintaan', 'normal', 'high' );
} );

function fc_request_training( int $id ): ?WP_Post {
    if ( $id < 1 ) {
        return null;
    }
    $post = get_post( $id );
    return $post instanceof WP_Post && $post->post_type === 'pelatihan'
        && $post->post_status === 'publish' && $post->post_password === '' ? $post : null;
}

function fc_registration_url( int $training_id = 0 ): string {
    $page = get_page_by_path( 'pendaftaran' );
    $url = $page && $page->post_status === 'publish' ? get_permalink( $page ) : home_url( '/pendaftaran/' );
    return $training_id ? add_query_arg( 'pelatihan', $training_id, $url ) : $url;
}

function fc_request_text( array $input, string $key ): string {
    return isset( $input[ $key ] ) && is_string( $input[ $key ] )
        ? trim( wp_unslash( $input[ $key ] ) ) : '';
}

function fc_request_action( string $source, int $id, string $token ): string {
    return sprintf( 'fc_request:%s:%d:%s', $source, $id, $token );
}

function fc_request_validate( array $input, string $source, ?WP_Post $training ): array {
    $errors = array();
    $data = array( 'source' => $source, 'training_id' => $training ? $training->ID : 0 );
    foreach ( array( 'title' => 150, 'company' => 150, 'name' => 150, 'email' => 254, 'phone' => 40, 'message' => 2000 ) as $key => $max ) {
        $raw = $key === 'title' && $training ? get_the_title( $training ) : fc_request_text( $input, $key );
        $required = $key !== 'message' || $source === 'detail';
        $value = $key === 'message' ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
        $data[ $key ] = mb_substr( $value, 0, $max );
        if ( array_key_exists( $key, $input ) && ! is_string( $input[ $key ] ) && ! ( $key === 'title' && $training ) ) {
            $errors[ $key ] = 'Masukkan satu nilai untuk kolom ini.';
        } elseif ( mb_strlen( $raw ) > $max && ! ( $key === 'title' && $training ) ) {
            $errors[ $key ] = sprintf( 'Maksimal %d karakter.', $max );
        } elseif ( $required && $value === '' ) {
            $errors[ $key ] = 'Kolom ini wajib diisi.';
        } elseif ( $key === 'email' && ! is_email( $raw ) ) {
            $errors[ $key ] = 'Masukkan alamat email yang valid.';
        } elseif ( $key === 'phone' ) {
            $digits = preg_replace( '/[^0-9]/', '', $raw );
            if ( ! preg_match( '/^\+?[0-9 ()-]+$/D', $raw ) || strlen( $digits ) < 7 || strlen( $digits ) > 15 ) {
                $errors[ $key ] = 'Masukkan nomor telepon dengan 7–15 digit.';
            }
        }
    }
    if ( $source === 'pendaftaran' ) {
        $raw = fc_request_text( $input, 'participants' );
        $count = filter_var( $raw, FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) );
        $data['participants'] = $count !== false ? $count : mb_substr( sanitize_text_field( $raw ), 0, 20 );
        if ( $count === false ) {
            $errors['participants'] = 'Masukkan jumlah peserta minimal 1.';
        }
    }
    return array( $data, $errors );
}

function fc_request_store( array $data, string $token ) {
    global $wpdb;
    $key = hash( 'sha256', $token );
    $lock = 'fc_' . substr( hash( 'sha256', DB_NAME . ':' . $wpdb->posts . ':' . $key ), 0, 55 );
    $acquired = $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 5)', $lock ) );
    if ( '1' !== (string) $acquired ) {
        return new WP_Error( 'fc_request_busy', 'Permintaan belum tersimpan. Coba kirim lagi.' );
    }
    try {
        // Gunakan pembacaan langsung agar dua proses melihat entri terbaru setelah memperoleh kunci.
        $existing = $wpdb->get_var( $wpdb->prepare(
            "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s AND post_status = %s AND post_name = %s LIMIT 1",
            'permintaan', 'private', $key
        ) );
        if ( $existing ) {
            return (int) $existing;
        }
        $json = wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
        if ( $json === false ) {
            return new WP_Error( 'fc_request_json', 'Permintaan belum tersimpan. Periksa isian dan coba lagi.' );
        }
        return wp_insert_post( wp_slash( array(
            'post_type' => 'permintaan', 'post_status' => 'private', 'post_name' => $key,
            'post_title' => 'Permintaan Pelatihan', 'post_content' => $json,
            'comment_status' => 'closed', 'ping_status' => 'closed',
        ) ), true );
    } finally {
        $wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
    }
}

function fc_request_flash( array $data ): bool {
    $key = bin2hex( random_bytes( 24 ) );
    if ( ! set_transient( 'fc_request_' . $key, $data, 5 * MINUTE_IN_SECONDS ) ) {
        return false;
    }
    $saved = setcookie( 'fc_request_feedback', $key, array(
        'expires' => time() + 5 * MINUTE_IN_SECONDS, 'path' => '/',
        'secure' => is_ssl(), 'httponly' => true, 'samesite' => 'Lax',
    ) );
    if ( ! $saved ) {
        delete_transient( 'fc_request_' . $key );
    }
    return $saved;
}

function fc_request_feedback( string $source, int $id ): array {
    $key = fc_request_text( $_COOKIE, 'fc_request_feedback' );
    if ( ! preg_match( '/^[a-f0-9]{48}$/D', $key ) ) {
        return array();
    }
    $state = get_transient( 'fc_request_' . $key );
    if ( ! is_array( $state ) || $state['source'] !== $source || $state['id'] !== $id ) {
        return array();
    }
    if ( ! $state['success'] ) {
        delete_transient( 'fc_request_' . $key );
    }
    return $state;
}

add_action( 'template_redirect', static function () {
    if ( is_singular( 'pelatihan' ) || is_page( 'pendaftaran' ) ) {
        nocache_headers();
    }
} );

add_action( 'admin_post_fc_training_request', 'fc_request_handle' );
add_action( 'admin_post_nopriv_fc_training_request', 'fc_request_handle' );
function fc_request_handle() {
    if ( ( $_SERVER['REQUEST_METHOD'] ?? '' ) !== 'POST' ) {
        wp_die( 'Gunakan formulir pelatihan untuk membuat permintaan.', '', array( 'response' => 405 ) );
    }
    nocache_headers();
    $source = fc_request_text( $_POST, 'source' );
    $token = fc_request_text( $_POST, 'request_token' );
    $nonce = fc_request_text( $_POST, 'fc_request_nonce' );
    $id = filter_var( fc_request_text( $_POST, 'training_id' ), FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 0 ) ) );
    if ( ! in_array( $source, array( 'detail', 'pendaftaran' ), true ) || $id === false
        || ! preg_match( '/^[a-f0-9]{32}$/D', $token )
        || ! wp_verify_nonce( $nonce, fc_request_action( $source, $id, $token ) ) ) {
        wp_die( 'Formulir kedaluwarsa atau tidak valid. Buka kembali halaman pelatihan.', '', array( 'response' => 403 ) );
    }

    $training = fc_request_training( $id );
    if ( ( $id > 0 || $source === 'detail' ) && ! $training ) {
        wp_die( 'Pelatihan ini tidak tersedia.', '', array( 'response' => 400 ) );
    }

    list( $values, $errors ) = fc_request_validate( $_POST, $source, $training );
    $state = array( 'source' => $source, 'id' => $id, 'success' => false, 'errors' => $errors, 'values' => $values, 'token' => $token );
    if ( ! $errors ) {
        $saved = fc_request_store( $values, $token );
        if ( is_wp_error( $saved ) || ! $saved ) {
            $state['errors']['form'] = is_wp_error( $saved ) && $saved->get_error_code() === 'fc_request_busy'
                ? $saved->get_error_message() : 'Permintaan belum tersimpan. Coba kirim lagi.';
        } else {
            $state = array( 'source' => $source, 'id' => $id, 'success' => true );
        }
    }
    if ( ! fc_request_flash( $state ) ) {
        wp_die( $state['success'] ? 'Permintaan diterima.' : 'Formulir tidak dapat ditampilkan ulang. Buka kembali halaman pelatihan.', '',
            array( 'response' => $state['success'] ? 200 : 503 ) );
    }
    $return = $source === 'detail' ? get_permalink( $training ) : fc_registration_url( $id );
    wp_safe_redirect( $return . '#permintaan', 303 );
    exit;
}
```

#### `wp-content/plugins/fresh-consultant-core/fresh-consultant-core.php`

Tambahkan di baris 12 setelah `require_once __DIR__ . '/includes/training-fields.php';`.

```php
require_once __DIR__ . '/includes/requests.php';
```

#### `wp-content/plugins/fresh-consultant-core/includes/training.php`

Di dalam `register_post_type( 'pelatihan', ... )`, tambahkan opsi berikut tepat setelah `'has_archive' => false` dan sebelum `'rewrite'`, di sekitar baris 16. Ini mencegah WordPress membaca `?pelatihan=ID` sebagai query bawaan tipe konten. Detail tetap memakai rute `/pelatihan/slug/`.

```php
'query_var'     => false,
```

```bash
php -l wp-content/plugins/fresh-consultant-core/includes/requests.php
php -l wp-content/plugins/fresh-consultant-core/includes/training.php
php -l wp-content/plugins/fresh-consultant-core/fresh-consultant-core.php
wp rewrite flush
wp post-type get permintaan --fields=name,public,publicly_queryable,show_in_rest
```

**Cek.** Menu **Permintaan Pelatihan** muncul di WP Admin dan detail pelatihan lama masih terbuka. Jalankan `wp rewrite flush` sekali setelah opsi rute berubah.

### 3. Pasang formulir singkat pada detail

Formulir memakai enam kolom dari mockup detail. Judul ditampilkan dari pelatihan aktif dan dibaca kembali oleh server saat dikirim. Pastikan langkah 2 selesai sebelum mengganti sidebar.

#### `wp-content/themes/fresh-consultant/inc/request-view.php`

Buat file ini dan salin seluruh blok mulai baris 1.

```php
<?php
defined( 'ABSPATH' ) || exit;

function fc_form_feedback( array $state ): void {
    if ( ! empty( $state['success'] ) ) {
        echo '<p class="fc-feedback fc-feedback-ok" role="status">Permintaan pelatihan diterima.</p>';
        return;
    }
    if ( ! empty( $state['errors'] ) ) {
        printf( '<p id="fc-form-error" class="fc-feedback fc-feedback-error" role="alert" tabindex="-1">%s</p>',
            esc_html( $state['errors']['form'] ?? 'Periksa kolom yang ditandai, lalu kirim kembali.' )
        );
    }
}

function fc_form_hidden( string $source, int $id, array $state ): void {
    $token = $state['token'] ?? bin2hex( random_bytes( 16 ) );
    foreach ( array( 'action' => 'fc_training_request', 'source' => $source, 'training_id' => $id, 'request_token' => $token ) as $key => $value ) {
        printf( '<input type="hidden" name="%s" value="%s">', esc_attr( $key ), esc_attr( (string) $value ) );
    }
    wp_nonce_field( fc_request_action( $source, $id, $token ), 'fc_request_nonce', false );
}

function fc_form_field( string $key, array $state, ?string $fixed = null, bool $required = true ): void {
    $fields = array(
        'title' => array( 'Judul Pelatihan', 'text', 150, '' ),
        'participants' => array( 'Jumlah Peserta', 'number', 0, '' ),
        'company' => array( 'Nama Perusahaan', 'text', 150, 'organization' ),
        'name' => array( 'Nama Lengkap', 'text', 150, 'name' ),
        'email' => array( 'Email', 'email', 254, 'email' ),
        'phone' => array( 'No. HP', 'tel', 40, 'tel' ),
        'message' => array( 'Pesan', 'textarea', 2000, '' ),
    );
    list( $label, $type, $max, $autocomplete ) = $fields[ $key ];
    $id = 'fc-field-' . $key;
    $value = $fixed ?? ( $state['values'][ $key ] ?? '' );
    $error = $state['errors'][ $key ] ?? '';
    $attributes = sprintf( 'id="%s" name="%s"', esc_attr( $id ), esc_attr( $key ) );
    if ( $required && $fixed === null ) {
        $attributes .= ' required';
    }
    if ( $fixed !== null ) {
        $attributes .= ' readonly';
    }
    if ( $max > 0 ) {
        $attributes .= ' maxlength="' . esc_attr( $max ) . '"';
    }
    if ( $type === 'number' ) {
        $attributes .= ' min="1" step="1"';
    }
    if ( $autocomplete !== '' ) {
        $attributes .= ' autocomplete="' . esc_attr( $autocomplete ) . '"';
    }
    if ( $error !== '' ) {
        $attributes .= ' aria-invalid="true" aria-describedby="' . esc_attr( $id . '-error' ) . '"';
    }

    echo '<div class="fc-form-field">';
    printf( '<label for="%s">%s%s</label>', esc_attr( $id ), esc_html( $label ),
        $required && $fixed === null ? ' <span class="fc-required" aria-hidden="true">*</span>' : ''
    );
    if ( $type === 'textarea' ) {
        printf( '<textarea %s rows="4">%s</textarea>', $attributes, esc_textarea( (string) $value ) );
    } else {
        printf( '<input type="%s" %s value="%s">', esc_attr( $type ), $attributes, esc_attr( (string) $value ) );
    }
    if ( $error !== '' ) {
        printf( '<p id="%s" class="fc-field-error">%s</p>', esc_attr( $id . '-error' ), esc_html( $error ) );
    }
    echo '</div>';
}

function fc_registration_first_step( array $state ): int {
    $errors = $state['errors'] ?? array();
    if ( array_intersect( array_keys( $errors ), array( 'title', 'participants', 'company' ) ) ) {
        return 0;
    }
    if ( array_intersect( array_keys( $errors ), array( 'name', 'email', 'phone', 'message' ) ) ) {
        return 1;
    }
    return isset( $errors['form'] ) ? 2 : 0;
}
```

#### `wp-content/themes/fresh-consultant/functions.php`

Tambahkan setelah `require_once get_template_directory() . '/inc/presentation.php';` di baris 33.

```php
require_once get_template_directory() . '/inc/request-view.php';
```

#### `wp-content/themes/fresh-consultant/template-parts/request-detail.php`

Buat file ini dan salin seluruh blok mulai baris 1.

```php
<?php
$training = fc_request_training( (int) ( $args['post_id'] ?? 0 ) );
if ( ! $training ) {
    return;
}
$state = fc_request_feedback( 'detail', $training->ID );
?>
<aside class="fc-detail-aside" id="permintaan" aria-labelledby="fc-aside-title">
    <h2 class="fc-visually-hidden" id="fc-aside-title">Permintaan Pelatihan</h2>
    <?php fc_form_feedback( $state ); ?>
    <form class="fc-request-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
        <?php fc_form_hidden( 'detail', $training->ID, $state ); ?>
        <?php foreach ( array( 'name', 'company', 'email', 'phone', 'title', 'message' ) as $key ) : ?>
            <?php fc_form_field( $key, $state, $key === 'title' ? get_the_title( $training ) : null ); ?>
        <?php endforeach; ?>
        <button type="submit" class="fc-button">Daftar Pelatihan Sekarang</button>
    </form>
</aside>
```

#### `wp-content/themes/fresh-consultant/single-pelatihan.php`

Ganti elemen `<aside class="fc-detail-aside" ...>` lama beserta isinya, dari baris 113 sampai `</aside>` di baris 122, dengan satu baris berikut. Bagian ini berada tepat setelah `</article>` dan sebelum penutup pembungkus dua kolom.

```php
<?php get_template_part( 'template-parts/request-detail', null, array( 'post_id' => $post_id ) ); ?>
```

**Cek.** Buka detail pelatihan dan pastikan judul pada sidebar terbaca serta keenam kolom muncul. Kirim dengan data fiktif, lalu periksa sumber `detail` di **WP Admin → Permintaan Pelatihan**.

### 4. Buat halaman pendaftaran dan navigasi tiga langkah

Gunakan [Design1.3](../source/Design1.3.png) sebagai referensi panel kiri, indikator langkah, dan formulir. JavaScript menampilkan satu kelompok pada satu waktu, mempertahankan nilai di halaman, dan menampilkan ringkasan sebelum kirim. Jika JavaScript dimatikan, Informasi Pelatihan serta Data Kontak tetap tampil dan formulir bisa dikirim langsung.

Ambil potongan foto panel dari mockup yang sudah disediakan. Perintah berikut memakai Python dengan Pillow dan menyimpan hasil dalam folder tema.

```bash
python3 - <<'PY_ASSET'
from PIL import Image
from pathlib import Path

assets = Path('wp-content/themes/fresh-consultant/assets')
assets.mkdir(exist_ok=True)
with Image.open('source/Design1.3.png') as image:
    image.convert('RGB').crop((162, 730, 914, 1455)).save(
        assets / 'registration-panel.webp',
        quality=88,
        method=6,
    )
PY_ASSET
```

#### `wp-content/themes/fresh-consultant/page-pendaftaran.php`

Buat file ini dan salin seluruh blok mulai baris 1.

```php
<?php
get_header();

$ready = function_exists( 'fc_request_training' );
$parameter = $ready ? fc_request_text( $_GET, 'pelatihan' ) : '';
$id = filter_var( $parameter, FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) );
$training = $ready && $id ? fc_request_training( (int) $id ) : null;
$training_id = $training ? $training->ID : 0;
$state = $ready ? fc_request_feedback( 'pendaftaran', $training_id ) : array();
?>
<main id="konten" class="fc-registration">
    <div class="fc-shell fc-registration-layout">
        <div class="fc-registration-panel">
            <h1>Pendaftaran Pelatihan</h1>
            <p>Lengkapi data secara bertahap</p>
            <img src="<?php echo esc_url( fc_theme_asset( 'registration-panel.webp' ) ); ?>" width="752" height="725" alt="">
        </div>
        <section class="fc-registration-content" id="permintaan" aria-labelledby="fc-registration-title">
            <h2 id="fc-registration-title">Daftarkan kebutuhan pelatihan Anda</h2>
            <?php if ( ! $ready ) : ?>
                <p>Formulir pendaftaran belum tersedia.</p>
            <?php else : ?>
                <?php if ( isset( $_GET['pelatihan'] ) && ! $training ) : ?>
                    <p class="fc-feedback" role="status">Pelatihan dari tautan ini tidak tersedia. Isi judul pelatihan yang kamu perlukan.</p>
                <?php endif; ?>
                <?php fc_form_feedback( $state ); ?>
                <form class="fc-request-form" data-registration data-start="<?php echo esc_attr( fc_registration_first_step( $state ) ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                    <?php fc_form_hidden( 'pendaftaran', $training_id, $state ); ?>
                    <div class="fc-step-progress" data-progress hidden>
                        <div class="fc-step-bars" aria-hidden="true"><span></span><span></span><span></span></div>
                        <p data-progress-label aria-live="polite"></p>
                    </div>
                    <fieldset data-step="Informasi Pelatihan">
                        <legend>Informasi Pelatihan</legend>
                        <div class="fc-form-grid">
                            <?php fc_form_field( 'title', $state, $training ? get_the_title( $training ) : null ); ?>
                            <?php fc_form_field( 'participants', $state ); ?>
                        </div>
                        <?php fc_form_field( 'company', $state ); ?>
                    </fieldset>
                    <fieldset data-step="Data Kontak">
                        <legend>Data Kontak</legend>
                        <div class="fc-form-grid">
                            <?php fc_form_field( 'name', $state ); ?>
                            <?php fc_form_field( 'email', $state ); ?>
                        </div>
                        <?php fc_form_field( 'phone', $state ); ?>
                        <?php fc_form_field( 'message', $state, null, false ); ?>
                    </fieldset>
                    <fieldset data-step="Tinjau dan Kirim" hidden>
                        <legend>Tinjau dan Kirim</legend>
                        <dl class="fc-request-review" data-review></dl>
                    </fieldset>
                    <div class="fc-request-actions">
                        <button type="button" class="fc-button fc-button-back" data-back hidden>Kembali</button>
                        <button type="button" class="fc-button" data-next hidden>Selanjutnya <?php fc_theme_icon( 'next' ); ?></button>
                        <button type="submit" class="fc-button" data-submit>Kirim Pendaftaran</button>
                    </div>
                </form>
            <?php endif; ?>
        </section>
    </div>
</main>
<?php get_footer(); ?>
```

#### `wp-content/themes/fresh-consultant/assets/registration.js`

Buat file ini dan salin seluruh blok mulai baris 1.

```javascript
(() => {
    const form = document.querySelector('[data-registration]');
    if (!form) return;

    const steps = [...form.querySelectorAll('[data-step]')];
    const progress = form.querySelector('[data-progress]');
    const label = form.querySelector('[data-progress-label]');
    const bars = [...progress.querySelectorAll('.fc-step-bars span')];
    const back = form.querySelector('[data-back]');
    const next = form.querySelector('[data-next]');
    const submit = form.querySelector('[data-submit]');
    const review = form.querySelector('[data-review]');
    let current = Number(form.dataset.start) || 0;

    function renderReview() {
        const entries = [];
        steps.slice(0, 2).forEach(step => {
            step.querySelectorAll('input, textarea').forEach(field => {
                const term = document.createElement('dt');
                const description = document.createElement('dd');
                term.textContent = field.labels[0].textContent.replace(/\s*\*\s*$/, '').trim();
                description.textContent = field.value.trim() || 'Tidak diisi';
                entries.push(term, description);
            });
        });
        review.replaceChildren(...entries);
    }

    function show(step, moveFocus = false) {
        current = step;
        steps.forEach((panel, index) => { panel.hidden = index !== step; });
        bars.forEach((bar, index) => bar.classList.toggle('fc-step-current', index <= step));
        label.textContent = `Langkah ${step + 1} dari ${steps.length}. ${steps[step].dataset.step}`;
        back.hidden = step === 0;
        next.hidden = step === steps.length - 1;
        submit.hidden = !next.hidden;
        if (next.hidden) renderReview();
        if (moveFocus) {
            const legend = steps[step].querySelector('legend');
            legend.tabIndex = -1;
            legend.focus();
        }
    }

    function firstInvalid(step) {
        return [...steps[step].querySelectorAll('input, textarea')].find(field => {
            const value = field.value.trim();
            let message = '';

            if (field.required && !value) {
                message = 'Kolom ini wajib diisi.';
            } else if (field.name === 'phone' && value) {
                const count = value.replace(/[^0-9]/g, '').length;
                if (!/^\+?[0-9 ()-]+$/.test(value) || count < 7 || count > 15) {
                    message = 'Masukkan nomor telepon dengan 7–15 digit.';
                }
            } else if (field.name === 'participants' && value && !/^[1-9][0-9]*$/.test(value)) {
                message = 'Masukkan jumlah peserta minimal 1.';
            }

            field.setCustomValidity(message);
            return !field.validity.valid;
        });
    }

    function advance() {
        const invalid = firstInvalid(current);
        if (invalid) {
            invalid.reportValidity();
            return;
        }
        show(current + 1, true);
    }

    back.addEventListener('click', () => show(current - 1, true));
    next.addEventListener('click', advance);
    form.addEventListener('submit', event => {
        if (current < steps.length - 1) {
            event.preventDefault();
            advance();
            return;
        }
        for (let index = 0; index < steps.length - 1; index += 1) {
            const invalid = firstInvalid(index);
            if (invalid) {
                event.preventDefault();
                show(index);
                invalid.reportValidity();
                return;
            }
        }
    });

    form.noValidate = true;
    progress.hidden = false;
    show(current);
    const invalid = steps[current].querySelector('[aria-invalid="true"]');
    if (invalid) {
        invalid.focus();
    } else if (current > 0) {
        document.querySelector('#fc-form-error')?.focus();
    }
})();
```

#### `wp-content/themes/fresh-consultant/functions.php`

Setelah baris `require_once ... /inc/request-view.php` dari langkah 3, yang menjadi baris 34 pada kerangka Fase 03, tambahkan hook berikut.

```php
add_action( 'wp_enqueue_scripts', static function () {
    if ( is_page( 'pendaftaran' ) ) {
        $file = '/assets/registration.js';
        wp_enqueue_script( 'fresh-consultant-registration', get_theme_file_uri( $file ), array(),
            (string) filemtime( get_theme_file_path( $file ) ), true );
    }
} );
```

Di WP Admin, buka **Pages → Add New Page**, isi judul **Pendaftaran**, pastikan slug `pendaftaran`, lalu klik **Publish**. Isi editor boleh kosong karena WordPress memilih `page-pendaftaran.php` berdasarkan slug. Jika halaman dengan slug tersebut sudah ada, buka dan pastikan statusnya **Published**.

```bash
php -l wp-content/themes/fresh-consultant/page-pendaftaran.php
node --check wp-content/themes/fresh-consultant/assets/registration.js
wp post list --post_type=page --name=pendaftaran --fields=ID,post_name,post_status
```

**Cek.** Buka [pendaftaran umum](http://127.0.0.1:8081/pendaftaran/) dan cek judul kosong bisa diisi. Tambahkan `?pelatihan=ID_PELATIHAN` dengan ID terbit untuk memastikan judul otomatis terisi. ID tidak valid menampilkan formulir umum beserta petunjuk pengisian.

#### Hasil eksekusi langkah 4 — 8 Desember 2026

- Tambahkan `page-pendaftaran.php`, `assets/registration.js`, dan `assets/registration-panel.webp` dalam tema. Potong foto panel dari `Design1.3.png` menggunakan blok Pillow di atas.
- Muat `inc/request-view.php` setelah `inc/presentation.php` di `functions.php`; file helper dari langkah 3 sebelumnya ada di disk, tetapi belum termuat sehingga detail mengembalikan HTTP 500. Tambahkan hook pemuatan JavaScript sesuai blok langkah 4. Detail kembali merespons HTTP 200.
- Terapkan blok CSS formulir dari langkah 5 pada akhir `style.css` agar tampilan dan status tersembunyi tiap langkah berfungsi saat halaman dibuat. Sambungan CTA detail dan header masih dijadwalkan pada langkah 5.
- Halaman WordPress `pendaftaran` dibuat dan terbit dengan ID `40`. URL umum, URL dengan ID terbit `12`, dan URL dengan ID tidak valid semuanya merespons HTTP 200.
- Pemeriksaan browser mengonfirmasi judul **Keselamatan Dasar** terisi dan terkunci untuk ID valid. Jalur umum dan ID tidak valid memberi kolom judul kosong yang bisa diedit. Jumlah peserta 0 tertahan pada langkah pertama. Tombol **Selanjutnya** dan **Kembali** mempertahankan isian sampai tinjauan. Foto panel termuat dan layout tidak mengalami overflow pada 360, 768, serta 1440 px. Uji ini berhenti pada layar tinjauan sebelum menyimpan permintaan ke database proyek.

```bash
php -l wp-content/themes/fresh-consultant/functions.php
php -l wp-content/themes/fresh-consultant/page-pendaftaran.php
node --check wp-content/themes/fresh-consultant/assets/registration.js
wp rewrite flush
wp post create --post_type=page --post_status=publish --post_title=Pendaftaran --post_name=pendaftaran --porcelain
wp post list --post_type=page --name=pendaftaran --post_status=publish --fields=ID,post_name,post_status
git diff --check
```

### 5. Sambungkan CTA, header, dan CSS

Ubah tautan pada detail dan header setelah halaman pendaftaran terbit. Tautan detail membawa ID pelatihan. Tombol header membuka pendaftaran umum. Tautan menu **Kontak** tetap menuju informasi telepon dan email pada footer.

#### `wp-content/themes/fresh-consultant/single-pelatihan.php`

Ganti baris 34 yang memuat `href="#jadwal"` dan teks **Lihat Jadwal Pelatihan** di hero dengan blok ini.

```php
<?php if ( fc_request_training( $post_id ) ) : ?>
    <a class="fc-button" href="<?php echo esc_url( fc_registration_url( $post_id ) ); ?>">Daftar Pelatihan Sekarang</a>
<?php else : ?>
    <a class="fc-button" href="#jadwal">Lihat Jadwal Pelatihan</a>
<?php endif; ?>
```

#### `wp-content/themes/fresh-consultant/header.php`

Ganti baris pertama `<?php $links = fc_theme_navigation(); ?>` dengan blok berikut.

```php
<?php
$links = fc_theme_navigation();
$contact_url = function_exists( 'fc_registration_url' ) ? fc_registration_url() : home_url( '/' ) . '#kontak';
?>
```

Ganti elemen tautan berkelas `fc-contact-link` di baris 43 lama dengan tautan berikut.

```php
<a class="fc-button fc-contact-link" href="<?php echo esc_url( $contact_url ); ?>">Hubungi Kami</a>
```

Di menu ponsel `<details class="fc-nav">`, tambahkan tautan berikut setelah `endforeach` dan sebelum `</nav>` pada baris 51 lama.

```php
<a href="<?php echo esc_url( $contact_url ); ?>">Hubungi Kami</a>
```

#### `wp-content/themes/fresh-consultant/style.css`

Blok CSS di bawah sudah diterapkan saat langkah 4. Gunakan blok ini jika mengulang instalasi dari Fase 03 dan file belum memuat penanda `/* Formulir pelatihan */`. Tempatkan di akhir file setelah aturan media query terakhir. Grid Fase 03 menempatkan sidebar setelah artikel pada ponsel.

```css
/* Formulir pelatihan */
.fc-request-form [hidden] { display: none !important; }
.fc-request-form input, .fc-request-form textarea {
    width: 100%;
    min-width: 0;
    min-height: 2.95rem;
    border: 1px solid #aab6c5;
    border-radius: 1.45rem;
    padding: .64rem 1rem;
    background: white;
    color: var(--fc-ink);
    font: inherit;
}
.fc-request-form textarea { border-radius: 1.1rem; resize: vertical; }
.fc-request-form input[readonly] { background: var(--fc-panel); }
.fc-request-form [aria-invalid="true"] { border-color: #ad1733; }
.fc-request-form fieldset { min-width: 0; margin: 0; padding: 0; border: 0; }
.fc-request-form fieldset + fieldset { margin-top: 1.4rem; }
.fc-request-form legend {
    width: 100%;
    margin-bottom: 1rem;
    padding: 0 0 .55rem;
    border-bottom: 1px solid var(--fc-line);
    color: var(--fc-blue);
    font: 650 1.1rem/1.3 var(--fc-font);
}
.fc-form-field { min-width: 0; margin-bottom: 1rem; }
.fc-form-field label { display: block; margin-bottom: .25rem; font-weight: 650; }
.fc-required, .fc-field-error { color: #ad1733; }
.fc-field-error { margin: .25rem 0 0; font-size: .875rem; }
.fc-feedback { padding: .75rem 1rem; border-radius: .55rem; background: var(--fc-panel); color: var(--fc-ink); }
.fc-feedback-error { border-inline-start: .22rem solid #ad1733; }
.fc-feedback-ok { border-inline-start: .22rem solid #168346; }
.fc-request-actions { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: .6rem; margin-top: .7rem; }
.fc-button-back { border-color: var(--fc-blue); background: white; color: var(--fc-blue); }
.fc-button-back:hover { background: var(--fc-tint); color: var(--fc-blue); }
.fc-registration { padding-block: clamp(2.1rem, 7.65vw, 7rem) clamp(3.25rem, 9.5vw, 8.6rem); background: var(--fc-panel); }
.fc-registration-layout { display: grid; background: white; border-radius: .7rem; overflow: hidden; }
.fc-registration-panel { display: grid; align-content: space-between; padding: clamp(1.25rem, 2vw, 1.65rem) clamp(1.25rem, 2vw, 1.6rem) 0; background: linear-gradient(#000d27, #1c4896); color: white; }
.fc-registration-panel h1 { margin: 0 0 .75rem; color: white; font-size: clamp(1.8rem, 2.9vw, 2.2rem); overflow-wrap: anywhere; }
.fc-registration-panel p { margin: 0 0 1rem; }
.fc-registration-panel img { width: calc(100% + 2 * clamp(1.25rem, 2vw, 1.6rem)); max-width: none; margin-inline: calc(-1 * clamp(1.25rem, 2vw, 1.6rem)); align-self: end; }
.fc-registration-content { min-width: 0; padding: clamp(1.2rem, 3.4vw, 3.05rem) clamp(1rem, 2vw, 1.55rem); }
.fc-registration-content h2 { margin: 0 0 .8rem; font-size: clamp(1.35rem, 2vw, 1.65rem); }
.fc-step-progress { margin-bottom: 2rem; }
.fc-step-progress p { margin: .4rem 0 0; color: var(--fc-muted); font-size: .875rem; }
.fc-step-bars { display: grid; grid-template-columns: repeat(3, 1fr); gap: .75rem; }
.fc-step-bars span { display: block; height: .32rem; border-radius: 1rem; background: #d5dbe2; }
.fc-step-bars .fc-step-current { background: #168346; }
.fc-request-review { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.5fr); gap: .55rem 1rem; margin: .1rem 0 1rem; overflow-wrap: anywhere; }
.fc-request-review dt { font-weight: 650; }
.fc-request-review dd { margin: 0; white-space: pre-wrap; }

@media (min-width: 40rem) {
    .fc-form-grid { display: grid; grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr); gap: 1rem; }
}

@media (min-width: 56rem) {
    .fc-registration-layout { grid-template-columns: minmax(0, 27.5%) minmax(0, 1fr); min-height: 33rem; }
}

@media (max-width: 55.99rem) {
    .fc-registration-panel img { display: none; }
    .fc-registration-panel { padding-bottom: .7rem; }
}
```

**Cek.** CTA di detail membuka `/pendaftaran/?pelatihan=ID`. Tautan **Hubungi Kami** di layar desktop dan menu ponsel membuka `/pendaftaran/`. Di lebar 360 px, panel judul pendaftaran berada sebelum formulir dan sidebar detail berada setelah artikel.

### 6. Verifikasi dan tutup Fase 04

Gunakan isian fiktif seperti `PT Demo`, `uji@example.test`, dan `+62 812 3456 7890`. Catat hasil dengan data fiktif dan gunakan placeholder untuk kata sandi, nonce, token, dan cookie.

| Uji | Langkah manual | Hasil yang harus terlihat |
| --- | --- | --- |
| U-05 validasi | Dari tab **Network**, ulangi POST formulir detail dengan email tidak valid. Setelah pesan muncul, perbaiki email di formulir. | Pesan muncul dekat email, isian lain bertahan, dan URL bersih dari isian pribadi. Admin menerima satu entri dengan sumber `detail`. |
| U-05 duplikasi | Ulangi POST `admin-post.php` dengan payload dan token yang sama memakai **Edit and Resend** di Firefox, atau **Copy as cURL** lalu jalankan perintah dua kali untuk data fiktif. Muat ulang halaman setelah redirect. | Jumlah entri baru bertambah tepat satu. Setelah refresh, browser tetap pada permintaan GET. |
| U-06 | Buka CTA detail, coba jumlah peserta 0 dan nama perusahaan berisi spasi saja, lalu perbaiki data, maju, kembali, dan tinjau. Ulangi dari **Hubungi Kami** dan sekali lagi dengan JavaScript dimatikan. | Judul terisi dari detail, judul bisa diketik pada jalur umum, data bertahan saat kembali, dan mode satu halaman tanpa JavaScript juga menyimpan sumber `pendaftaran`. |
| U-07 | Kirim pesan fiktif berisi markup. Ulangi POST lokal setelah mengganti nilai nonce. Coba buka pendaftaran dengan ID privat. Akses URL publik entri dan coba halaman admin dengan akun Subscriber uji. | Markup dirender aman, nonce salah memberi HTTP 403, ID privat membuka formulir umum, dan admin yang berwenang bisa membaca entri privat. |
| Admin dan tema | Buka **Permintaan Pelatihan** dan klik entri kedua sumber. Di instalasi uji, aktifkan tema WordPress standar sementara, periksa entri, lalu aktifkan kembali **Fresh Consultant**. | Daftar menampilkan ID, sumber, dan waktu. Isi lengkap tetap terbaca selama plugin aktif. |
| Layout dan keyboard | Periksa pendaftaran dan detail pada 360, 768, dan 1440 px. Gunakan Tab dan Enter untuk pindah kolom dan menjalankan tombol. | Tidak ada overflow horizontal, fokus terbaca, pesan validasi dekat dengan kolom, dan indikator langkah mengikuti formulir. |

```bash
find wp-content/themes/fresh-consultant wp-content/plugins/fresh-consultant-core -type f -name '*.php' -print0 | xargs -0 -r -n1 php -l
node --check wp-content/themes/fresh-consultant/assets/registration.js
wp post list --post_type=permintaan --post_status=private --fields=ID,post_date --format=table
curl --noproxy '*' -sS -o /dev/null -w '%{http_code}\n' 'http://127.0.0.1:8081/wp-json/wp/v2/permintaan'
git diff --check
git status --short --untracked-files=all
```

Validasi HTML bawaan mungkin mencegah email salah terkirim dari layar. Untuk memeriksa respons server U-05 dan U-07, ubah data fiktif dari permintaan yang sudah tertangkap di tab **Network**. Perintah daftar entri hanya menampilkan ID dan waktu agar keluaran bisa dicatat tanpa menyalin data kontak.

**Hasil uji panduan.** Di salinan terpisah, kedua jalur POST tersimpan, dua POST serentak dengan token yang sama menghasilkan satu entri, dan refresh tidak menambah entri. Email tidak valid memulihkan isian dan token. Nonce salah ditolak. Judul hasil simpan berasal dari pelatihan aktif, ID privat membawa pengunjung ke formulir umum, dan jalur REST serta URL publik entri memberi 404. Pemeriksaan capability membedakan admin dari Subscriber uji. Uji browser juga mencakup peserta nol, maju dengan Enter, kembali, tinjauan, dan konfirmasi. Formulir pendaftaran diperiksa pada 360, 768, dan 1440 px. Pemeriksaan pada instalasi proyek, pergantian tema, dan verifikasi Firefox dilakukan ketika fase dikerjakan.

Setelah semua hasil lokal tercatat, centang [indikator Fase 04](phases/04-formulir-dan-admin.md#indikator-lulus). Pesan commit yang direncanakan adalah `feat: add training request flows`.

```markdown
### Hasil pengerjaan Fase 04

- **Tanggal dan langkah** …
- **File, baris, dan diff** …
- **Tindakan di WP Admin** …
- **Perintah dan hasil** …
- **Skenario uji, hasil, dan perbaikan** …
```

### Perbaikan hasil review Fase 04 — 8 Desember 2026

- Di `assets/registration.js` dalam tema, `firstInvalid()` memeriksa nilai yang sudah dipangkas di tepinya. Kolom wajib yang hanya berisi spasi menampilkan pesan **Kolom ini wajib diisi** dan fokus tetap pada kolom tersebut. Validasi angka dan telepon tetap berjalan, serta pesan sebelumnya dibersihkan saat isian diperiksa lagi.
- Di `style.css`, hapus salinan kedua blok `/* Formulir pelatihan */`. Isi blok CSS yang dipertahankan identik dengan blok pertama sebelum perbaikan.
- Uji browser lokal sebelum menyimpan data. Judul pelatihan umum, nama perusahaan, dan nama lengkap berisi spasi tertahan. Jumlah peserta nol dan nomor telepon terlalu pendek juga tertahan. Setelah isian diperbaiki, tombol **Kembali** mempertahankan data dan tinjauan menampilkan nilai yang benar. Tidak ada overflow horizontal pada 360, 768, dan 1440 px.

```bash
node --check wp-content/themes/fresh-consultant/assets/registration.js
git diff --check
git diff --cached --check
git commit -m "fix: tighten registration step validation"
```

## 8 Desember 2026 — Verifikasi dan pengiriman Fase 05

### Instalasi bersih

1. Salin file yang dilacak Git dengan `git archive HEAD | tar -x -C "$FC_RELEASE_SITE"` ke direktori sementara. Jalankan MySQL 9.6.0 dengan direktori data dan port loopback terpisah. Buat database kosong `arena_wisata_wp` dan akun khusus uji. Gunakan port web sementara pada `FC_SITE_URL` dan perintah `wp server`. Pengujian memakai data fiktif di instalasi sementara.
2. Dari direktori salinan, gunakan PHP FlyEnv 8.3.32 dan WP-CLI 3.0.1. Unduh WordPress 7.1.5, buat konfigurasi koneksi, pasang WordPress dalam bahasa Inggris, aktifkan tema dan plugin, atur permalink, lalu buat halaman **Pendaftaran**. Rangkaian command berikut dicatat tanpa nilai kredensial. Variabel `FC_DB_NAME`, `FC_DB_USER`, `FC_DB_HOST`, `FC_SITE_URL`, dan `FC_SITE_PORT` mengacu ke instalasi uji.

   ```bash
   export PATH="$HOME/.config/FlyEnv/app/static-php-8.3.32/bin:$PATH"
   wp core download --version=7.1.5
   wp config create --dbname="$FC_DB_NAME" --dbuser="$FC_DB_USER" --dbhost="$FC_DB_HOST" --dbcharset=utf8mb4 --prompt=dbpass --quiet
   wp core install --url="$FC_SITE_URL" --title="Fresh Consultant" --admin_user=onicyborg --admin_email=admin@example.test --skip-email --locale=en_US --prompt=admin_password --quiet
   wp plugin activate fresh-consultant-core
   wp theme activate fresh-consultant
   wp rewrite structure '/%postname%/'
   wp rewrite flush
   wp post create --post_type=page --post_status=publish --post_title=Pendaftaran --post_name=pendaftaran
   wp eval-file fixtures/training-demo.php --user=onicyborg
   wp core verify-checksums
   wp server --host=127.0.0.1 --port="$FC_SITE_PORT"
   ```

3. Jalankan kembali perintah fixture. Kedua eksekusi melaporkan 26 pelatihan yang sama dan tidak membuat duplikat. Checksum core WordPress lulus. Tulis panduan instalasi, rute demo, serta kontribusi kandidat dan AI di [README](../README.md). Uji opsi `--quiet` pada prompt konfigurasi karena WP-CLI dapat menampilkan ulang argumen dari prompt saat opsi tersebut absen.

### Perbaikan selama verifikasi

Di `wp-content/themes/fresh-consultant/header.php` baris 4, tambahkan target pencarian berdasarkan status plugin. Pada tautan `.fc-search-link` di baris 46, ganti fragmen tetap `#pencarian` dengan `$search_anchor`. Sebelumnya Enter pada ikon pencarian menggulir ke bagian pencarian dan fokus tetap pada dokumen. Pengujian ulang memastikan fokus pindah ke kolom `fc-q`.

```php
$search_anchor = function_exists('fc_training_summary') ? '#fc-q' : '#pencarian';
```

```php
<a class="fc-search-link" href="<?php echo esc_url(home_url('/') . $search_anchor); ?>" aria-label="Cari pelatihan">
```

Di `wp-content/plugins/fresh-consultant-core/includes/requests.php` baris 28, ganti akses langsung ke `$post->post_content` pada `fc_request_payload()`. Layar edit WP Admin memberikan konten yang sudah difilter, sehingga `json_decode()` gagal dan panel hanya menampilkan waktu masuk. Ambil konten mentah berdasarkan ID agar panel bisa membaca JSON yang sudah tersimpan.

```php
$data = json_decode( get_post_field( 'post_content', $post->ID, 'raw' ), true );
```

### Hasil uji rilis

| Skenario | Hasil |
| --- | --- |
| U-01 | Lulus. Katalog, detail, dan pendaftaran diuji di Chromium pada 360, 768, dan 1440 px serta diperiksa di Firefox ESR desktop pada 1440 px. Tidak ada overflow halaman di Chromium. Katalog memakai 1, 2, dan 3 kolom sesuai lebar. Jadwal terbaca dan panel pendaftaran berada di atas formulir pada viewport kecil. Menu desktop dan ponsel serta fokus kolom pencarian berfungsi dengan keyboard. |
| U-02 | Lulus. Kata kunci, metode, kota, dan urutan tanggal menghasilkan daftar yang sesuai. Keadaan filter ada di URL. Kombinasi kosong menampilkan pesan dan tautan reset mengembalikan katalog. |
| U-03 | Lulus. Paginasi Sertifikasi dan Non Sertifikasi masing-masing memiliki 12 kartu pada halaman pertama dan 1 kartu pada halaman kedua. Perpindahan halaman kedua grup independen, dan perubahan filter serta reset memulai kembali dari halaman pertama. |
| U-04 | Lulus. Tanggal, lokasi, dan metode konsisten pada kartu dan detail. Akordeon dapat dibuka dan ditutup dengan Enter, tautan Jadwal menuju tabel, dan kartu rekomendasi mengarah ke pelatihan lain. |
| U-05 | Lulus. Email salah menampilkan pesan dan mempertahankan isian lain. Dua POST bersamaan dengan token yang sama hanya menyimpan satu entri. Refresh konfirmasi tidak menambah kiriman. Formulir detail juga dikirim lewat keyboard pada browser. |
| U-06 | Lulus. CTA mengisi judul pelatihan, peserta nol tertahan, tombol Kembali mempertahankan isian, dan ringkasan tampil sebelum kirim. Formulir umum dibuka lewat **Hubungi Kami** dengan judul yang dapat diisi. POST pendaftaran tanpa JavaScript berhasil. URL konfirmasi tidak membawa data kontak. |
| U-07 | Lulus. Markup dibersihkan, nonce tidak valid ditolak, dan pelatihan yang diprivatkan setelah formulir dibuka ditolak saat POST. REST publik dan tautan publik ke entri privat mengembalikan 404. Akses daftar dan detail WP Admin dari Subscriber mengembalikan 403. |
| U-08 | Lulus. Di **WP Admin → Pelatihan**, ubah tanggal, kota, dan tempat demo lalu klik **Update**. Katalog dan detail menampilkan tanggal serta kota baru. Di **Permintaan Pelatihan**, Administrator dapat membuka entri dari kedua sumber dan membaca isinya setelah perbaikan. Entri tetap dapat dibuka saat tema diganti sementara. |

PR-10 bersifat opsional dan transisi tambahan tidak diterapkan pada rilis ini. U-09 tidak diperlukan.

### Pemeriksaan sebelum commit

Jalankan lint PHP dan JavaScript, periksa whitespace, status Git, dan aturan pengabaian untuk konfigurasi lokal, core, unggahan, `.env`, serta dump. Checklist Fase 04 ditutup setelah alur formulir dan WP Admin lulus. Bukti commit GitHub dicatat setelah push berhasil.

```bash
find wp-content/plugins/fresh-consultant-core wp-content/themes/fresh-consultant fixtures -name '*.php' -print0 | xargs -0 -n1 php -l
node --check wp-content/themes/fresh-consultant/assets/registration.js
git diff --check
git check-ignore wp-config.php wp-admin/index.php wp-includes/version.php wp-content/uploads/2026/demo.jpg .env database.sql
git status --short --branch
```

### Commit dan pengiriman

Commit rilis `f6eace0` (`chore: verify Fresh Consultant release`) sudah di-push ke `main`. Pemeriksaan `git ls-remote` mengembalikan hash yang sama dengan commit lokal. Core, konfigurasi lokal, kredensial, unggahan, dan dump tidak termasuk dalam commit. Server PHP dan instance MySQL sementara dihentikan setelah pengujian.

```bash
git commit -m "chore: verify Fresh Consultant release"
git push origin main
git ls-remote --exit-code origin refs/heads/main
```

Rilis siap dikirim melalui formulir tes. Pengiriman URL repositori oleh kandidat belum tercatat.

## 8 Desember 2026 — Foto kategori pelatihan demo

### Aset dan pemetaan

Buat tiga ilustrasi fotografis fiktif dengan ImageGen bawaan. Semua gambar memakai komposisi lanskap 3:2 dan subjek di tengah agar aktivitasnya tetap terlihat pada potongan kartu yang lebih sempit. Ekspor ke WebP 1200 × 800 dengan Pillow, resampling Lanczos dan `quality=82, method=6`.

| Kategori | Adegan | File sumber | Sertifikasi | Non Sertifikasi |
| --- | --- | --- | ---: | ---: |
| Keselamatan Kerja | Pemeriksaan perlengkapan keselamatan oleh instruktur dan peserta | `fixtures/images/pelatihan-keselamatan.webp` | 6 | 6 |
| Operasional | Pemeriksaan stok dengan pemindai di gudang | `fixtures/images/pelatihan-operasional.webp` | 3 | 4 |
| Manajemen | Diskusi perencanaan tim dalam sesi pelatihan | `fixtures/images/pelatihan-manajemen.webp` | 4 | 3 |

Prompt dasar yang dikirim ke ImageGen untuk ketiga aset.

```text
Photorealistic editorial website photograph for an Indonesian professional training catalogue. Landscape 3:2, medium-wide scene, main people and action centered for a 2:1 card crop. Authentic candid gesture, realistic hands and equipment, restrained corporate blues with balanced natural daylight and real texture, no logos, no writing, no watermark.
```

- **Keselamatan Kerja.** Two Indonesian workers wearing hard hats, clear safety glasses and high-visibility vests in a tidy industrial training bay. One instructor demonstrates a pre-use inspection of a safety harness on a clean bench; the trainee looks at the buckles. Calm professional occupational safety workshop.
- **Operasional.** An Indonesian warehouse instructor and participant in a clean logistics aisle practicing stock control: barcode scanner held near an unmarked small cardboard carton, organized pallet racks and boxes softly out of focus, contemporary industrial workplace, practical operations training.
- **Manajemen.** A small group of Indonesian adult professionals in business-casual clothes collaboratively planning a project in a daylight training room. One presenter and two participants review a sheet with abstract colored blocks spread across a meeting table. Warm engaged expressions and varied ages, composed like a real leadership workshop.

### Fixture dan pembaruan data lokal

1. Pada [`fixtures/training-demo.php`](../fixtures/training-demo.php), tambahkan `$category_overrides` untuk Komunikasi Tim → Manajemen, Pertolongan Pertama → Keselamatan Kerja, Rapat Operasional → Operasional, dan Budaya Keselamatan → Keselamatan Kerja. Saat membuat data demo, pilih kategori dari pemetaan judul sebelum memakai urutan awal.

   ```php
   $category = $category_overrides[ $title ] ?? $category_order[ intdiv( $index, 3 ) % count( $categories ) ];
   $assigned = wp_set_object_terms( $post_id, $categories[ $category ], 'kategori_pelatihan' );
   ```

2. Tambahkan [`fixtures/training-images.php`](../fixtures/training-images.php). Skrip memilih entri `pelatihan` terbit yang bertanda `_fc_demo_id` dan belum memiliki Featured Image. WordPress mengimpor satu media per kategori beserta teks alternatif, mencatat nama sumber di `_fc_demo_photo`, lalu memasangnya dengan `set_post_thumbnail()`. Pada impor berikutnya, skrip dapat memakai kembali media tersebut. Tema memakai Featured Image yang sama di kartu dan detail.
3. Perbarui empat kategori pada data demo lokal dengan ID yang telah diperiksa. Jalankan impor foto secara terpisah agar isi dan jadwal pelatihan yang sudah ada tetap terjaga. Tambahkan command impor pada langkah fixture di [README](../README.md).

   ```bash
   export PATH="$HOME/.config/FlyEnv/app/static-php-8.3.32/bin:$PATH"
   wp post term set 23 kategori_pelatihan manajemen --by=slug
   wp post term set 24 kategori_pelatihan keselamatan --by=slug
   wp post term set 36 kategori_pelatihan operasional --by=slug
   wp post term set 37 kategori_pelatihan keselamatan --by=slug
   wp eval-file fixtures/training-images.php --user=onicyborg
   ```

### Verifikasi

- Impor pertama memasang 26 Featured Image. Impor ulang melaporkan 0 pembaruan. Pemeriksaan melalui `wp eval` menemukan tepat tiga lampiran demo, 26 pelatihan dengan lampiran yang sesuai kategori, dan teks alternatif pada setiap lampiran.
- Katalog pada 360 dan 1440 px menampilkan tiga foto yang berbeda di kedua kelompok tanpa overflow horizontal. Pada detail **Operator Gudang**, foto Operasional dimuat dengan teks alternatif yang benar. Potongan kartu juga diperiksa secara visual pada 1200 px.
- `php -l fixtures/training-demo.php`, `php -l fixtures/training-images.php`, dan `git diff --check` lulus. Git melacak sumber WebP di `fixtures/images/`. Salinan dalam `wp-content/uploads/` diabaikan dan dibentuk kembali saat impor.

Commit `5e4dad6` (`feat: add category photos to training demos`) sudah di-push ke `main`. `git ls-remote --exit-code origin refs/heads/main` mengonfirmasi hash rilis sama dengan commit lokal setelah push.

## 8 Desember 2026 — Animasi, validasi, dan notifikasi formulir

### Perubahan pada tema

1. Di `wp-content/themes/fresh-consultant/style.css`, tambahkan `fc-rise-in` untuk judul katalog, detail, dan pendaftaran serta kartu, panel langkah, menu, dan akordeon. Kartu memakai jendela animasi 240 ms dengan perpindahan 0,45 rem dan tetap terbaca sebelum skrip berjalan. `assets/motion.js` menambahkan kelas animasi saat minimal 15% kartu masuk viewport, lalu berhenti mengamati kartu tersebut. Toast memakai gerak masuk 200 ms dengan latar solid. Semua animasi baru berada di dalam `@media (prefers-reduced-motion: no-preference)`.

   ```js
   if (!isIntersecting) return;
   target.classList.add('fc-card-enter');
   observer.unobserve(target);
   ```

2. Di `functions.php`, muat `assets/motion.js` hanya pada katalog dan detail. Ganti `assets/registration.js` dengan `assets/request.js` yang dimuat pada detail dan pendaftaran. `setupRegistration()` mempertahankan alur tiga langkah dan ringkasan. `validationMessage()` dan `updateField()` dipakai kedua formulir untuk memeriksa kolom wajib, spasi kosong, format email, nomor telepon 7–15 digit, jumlah peserta, dan batas panjang. Saat gagal, tampilkan pesan di bawah kolom dan fokuskan kolom pertama yang perlu diperbaiki.

   ```js
   field.setAttribute('aria-invalid', 'true');
   field.setAttribute('aria-describedby', error.id);
   ```

3. Di `inc/request-view.php`, buat elemen pesan per kolom dengan ID tetap dan markup toast dengan tombol **Tutup notifikasi**. Di `assets/request.js`, status berhasil berasal dari konfirmasi server dan diumumkan melalui `role="status"`. Kesalahan validasi dan penyimpanan ditampilkan serta diumumkan melalui `role="alert"`. Toast berada di kanan bawah, menerima tombol tutup dan Escape, serta mempertahankan pesan sampai ditutup atau isian diperbaiki. Tombol submit menampilkan **Mengirim…** saat menunggu redirect. Tanpa JavaScript, alur POST dan pesan bawaan WordPress tetap bisa dipakai.
4. Pada uji penolakan penyimpanan, redirect ke `#permintaan` menggeser fokus awal kembali ke dokumen. Pindahkan fokus ke kolom salah atau ringkasan error setelah `pageshow`, bila pengguna belum memindahkan fokus. Toast diuji ulang dengan latar solid agar konten di belakang tetap tertutup selama animasi.

### Verifikasi

- Jalankan instalasi WordPress dan MySQL sementara dari verifikasi rilis, lalu salin perubahan tema ke sana. Gunakan data fiktif untuk semua POST.
- Di katalog, buka bagian Sertifikasi pada 1440 px dan periksa judul serta kartu yang masuk viewport. Di detail, kirim formulir kosong lewat Enter, cek fokus pada Nama Lengkap, lengkapi kolom, lalu cek toast **Berhasil dikirim** setelah redirect.
- Di pendaftaran pada 360 px, uji judul berisi spasi, peserta nol, email tanpa domain yang valid, dan telepon terlalu pendek. Kesalahan muncul di kolom, fokus pindah ke kesalahan pertama, serta tombol tutup dan Escape bekerja. Pindah ke langkah kontak, kembali, buka tinjauan, lalu kirim. Isian tetap terbawa dan toast sukses tampil setelah server mengonfirmasi.
- Di instalasi sementara, pakai filter `wp_insert_post_empty_content` untuk membuat satu skenario penyimpanan gagal. Pastikan toast **Pengiriman gagal** menampilkan pesan server, ringkasan isian masih tersedia, dan fokus kembali ke `#fc-form-error` setelah toast ditutup. Filter hanya dibuat di salinan uji.
- U-09 lulus. Emulasi `prefers-reduced-motion: reduce` pada 768 px menghasilkan `animation-name: none` untuk judul, kartu, menu, akordeon, dan toast. Menu serta akordeon tetap dapat dibuka. Pemeriksaan visual dan ukuran viewport tidak menemukan overflow horizontal pada alur yang diuji. Kontras judul toast terhadap putih adalah 7,13:1 untuk gagal dan 6,49:1 untuk sukses.
- Uji regresi katalog serta POST tanpa JavaScript lulus di instalasi sementara, termasuk validasi server, penyimpanan satu entri per token, dan konfirmasi setelah redirect.

```bash
php -l wp-content/themes/fresh-consultant/functions.php
php -l wp-content/themes/fresh-consultant/inc/request-view.php
node --check wp-content/themes/fresh-consultant/assets/motion.js
node --check wp-content/themes/fresh-consultant/assets/request.js
git diff --check
```

Commit `4bd876f` (`feat: add page motion and form feedback`) sudah di-push ke `main` dan diverifikasi dengan `git ls-remote --exit-code origin refs/heads/main`. Filter uji dihapus dan layanan sementara dihentikan setelah verifikasi.

### 8 Desember 2026 — Efek hover pada kartu pelatihan

Di `wp-content/themes/fresh-consultant/style.css`, tambahkan bayangan yang lebih tegas pada `.fc-card:hover` untuk pointer presisi. Jika pengurangan gerak tidak aktif, kartu membesar 2% dengan transisi 180 ms. Kedua kelompok katalog dan rekomendasi di halaman detail memakai `.fc-card` yang sama.

```css
@media (hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference) {
  .fc-card {
    transition: scale 180ms ease-out, box-shadow 180ms ease-out;
  }
  .fc-card:hover {
    scale: 1.02;
  }
}
```

Uji browser mengonfirmasi skala 1,02 pada kartu Sertifikasi, Non Sertifikasi, dan rekomendasi detail. Kartu kembali ke ukuran awal saat pointer berpindah. Emulasi sentuh 360 px dan pengurangan gerak tidak menjalankan pembesaran. Tidak ada overflow horizontal pada ukuran yang diperiksa. `git diff --check` lulus.
