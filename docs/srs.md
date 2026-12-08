# SRS — Tema WordPress Fresh Consultant

Spesifikasi implementasi untuk [PRD](prd.md). Nama rute, struktur penyimpanan, batas input, dan target ukuran layar di bawah merupakan keputusan teknis usulan untuk MVP.

## Lingkungan dan komponen

- Pasang WordPress di root proyek pada fase setup dan gunakan MySQL FlyEnv. Konfirmasi versi WordPress, PHP, host, port, nama database, serta URL lokal pada fase tersebut berdasarkan lingkungan yang tersedia. WP Admin digunakan untuk pengelolaan konten dan pemeriksaan hasil formulir.
- Gunakan tema klasik dengan PHP, HTML semantik, CSS, serta JavaScript seperlunya. Gunakan template part untuk header, footer, dan kartu pelatihan. [WordPress Template Hierarchy](https://developer.wordpress.org/themes/classic-themes/basics/template-hierarchy/)
- Sertakan satu plugin kecil dalam repositori yang sama untuk mendaftarkan tipe konten, taksonomi, metadata, dan handler formulir. WP Admin tetap dapat mengakses data pelatihan dan permintaan saat tema diganti selama plugin aktif. [WordPress Custom Post Types](https://developer.wordpress.org/plugins/post-types/registering-custom-post-types/)
- Repositori menyimpan kode tema, plugin, skrip atau fixture demo, dan dokumentasi. Setup lokal menyimpan konfigurasi koneksi, kredensial, core WordPress, upload lokal dan dump database di luar pelacakan Git. README menjelaskan instalasi core, aktivasi plugin dan tema, rute, serta pemuatan fixture tanpa menyertakan kredensial lokal.

## Rute dan perilaku

| Rute | Implementasi | Kebutuhan |
| --- | --- | --- |
| `/` | `front-page.php` merender katalog. Bagian Sertifikasi dan Non Sertifikasi memiliki anchor dan paginasi sendiri. | PR-01–PR-04 |
| `/pelatihan/{slug}/` | `single-pelatihan.php` merender pelatihan terbit. Judul, CTA, dan data ringkas berasal dari pelatihan aktif. Rute untuk slug hilang atau pelatihan privat memberi 404 bagi pengunjung. | PR-05–PR-06 |
| `/pendaftaran/` | Halaman WordPress dengan templat khusus. Parameter `pelatihan` opsional memuat ID pelatihan terbit. Untuk ID yang tidak valid, tampilkan formulir umum dengan judul kosong dan beri petunjuk untuk mengisinya. | PR-07–PR-08 |
| `/wp-admin/` | Menu Pelatihan untuk konten dan menu Permintaan Pelatihan untuk entri internal. | PR-09 |

### Katalog dan detail

- Gunakan GET dengan parameter `q`, `kategori`, `metode`, `sertifikasi`, `lokasi`, `urut`, `hal_sertifikasi`, dan `hal_nonsertifikasi`. Terima hanya nilai tunggal. Abaikan filter di luar opsi yang dikenal, batasi panjang kata kunci, dan normalisasi nomor halaman ke rentang yang tersedia.
- Jalankan satu kueri untuk setiap kelompok yang aktif, dengan kondisi gabungan antarfacet dan batas 12 hasil per halaman. Cari kata kunci pada judul serta deskripsi. Filter sertifikasi dengan nilai Sertifikasi atau Non Sertifikasi memilih kelompok yang ditampilkan. Saat satu kelompok aktif tanpa hasil, tampilkan pesan kosong di kelompok itu dan sediakan tautan reset.
- Pilihan urutan ialah tanggal terlama ke terbaru, tanggal terbaru ke terlama, judul A–Z, dan judul Z–A. Urutan bawaan memakai tanggal terlama ke terbaru. Program tanpa jadwal berada di akhir untuk kedua pilihan berbasis tanggal. Judul lalu ID menjadi pemecah seri untuk urutan tanggal, dan ID menjadi pemecah seri untuk urutan judul. Membuka tautan paginasi mempertahankan nilai filter dan nomor halaman kelompok lain. Formulir filter mengirim parameter tanpa kedua nomor halaman.
- Ringkasan detail dan kartu mengambil tanggal dan lokasi dari jadwal utama, yaitu baris jadwal dengan tanggal mulai paling awal. Jika beberapa baris mulai di tanggal yang sama, gunakan baris pertama sesuai urutan penyimpanan. Metode berasal dari taksonomi pelatihan. Tabel menampilkan semua baris secara kronologis. Untuk data tanpa jadwal, tampilkan status “Jadwal belum tersedia”.
- Navigasi bagian memakai anchor. Gunakan `details` dan `summary` untuk kelompok modul. Rekomendasi memuat sampai tiga pelatihan terbit dari kategori yang sama, mengabaikan pelatihan aktif. Bagian rekomendasi disembunyikan jika kosong.

## Data

| Entitas | Penyimpanan dan atribut |
| --- | --- |
| Pelatihan | Custom post type publik `pelatihan`. Judul, slug, deskripsi, gambar unggulan, dan status publikasi memakai field WordPress. Metadata menyimpan informasi sertifikat, kelompok modul, persyaratan, fasilitas, metode pembelajaran, dan jadwal. |
| Klasifikasi | Taksonomi kategori, metode penyelenggaraan, jenis sertifikasi, dan lokasi. Setiap pelatihan memakai satu metode dan satu jenis sertifikasi. Saat admin menyimpan jadwal, sinkronkan istilah lokasi dengan kota yang tercantum pada jadwal. Untuk pelatihan tanpa jadwal, filter memakai kota utama yang diatur admin, jika ada. Jadwal utama menentukan lokasi pada kartu jika program memiliki jadwal. |
| Jadwal | Setiap baris menyimpan tanggal mulai, tanggal selesai, tempat opsional, dan referensi kota. Simpan tanggal dalam format ISO `YYYY-MM-DD`, tampilkan dalam bahasa Indonesia, dan validasi tanggal selesai minimal sama dengan tanggal mulai. Lokasi pada kartu tanpa jadwal memakai kota utama yang diatur admin, jika ada. |
| Permintaan pelatihan | Custom post type privat `permintaan`. Simpan sumber `detail` atau `pendaftaran`, referensi pelatihan jika ada, dan isian formulir sebagai JSON dalam satu entri privat. Gunakan tanggal pembuatan entri sebagai waktu masuk. Judul entri admin memakai ID agar data kontak tetap berada di tampilan yang dibatasi. |
| Fixture demo | Isi kedua kelompok dengan pelatihan berbeda dan variasi metode, lokasi, serta kategori. Sediakan minimal 13 entri pada masing-masing kelompok untuk menguji paginasi keduanya. Jalankan pemuatan ulang tanpa membuat data demo ganda. |

## Pemrosesan formulir

1. Formulir detail mengirim satu POST. Pendaftaran bertahap memvalidasi isian tiap langkah dan baru mengirim untuk penyimpanan pada langkah terakhir. Gunakan JavaScript untuk perpindahan langkah dan pertahankan isian selama halaman terbuka. Jika JavaScript tidak tersedia, tampilkan semua kolom pendaftaran dalam satu formulir yang tetap bisa dikirim.
2. Gunakan handler POST WordPress untuk pengunjung serta pengguna yang sudah masuk. Periksa nonce, sumber formulir, dan tipe setiap input. Jika menerima ID pelatihan, pastikan statusnya terbit dan ambil judul dari server. Jalur detail mewajibkan ID yang valid dan enam field pada PR-06. Jalur pendaftaran umum menerima judul teks. [Handler POST untuk pengunjung](https://developer.wordpress.org/reference/hooks/admin_post_nopriv_action/) · [WordPress Nonces](https://developer.wordpress.org/apis/security/nonces/)
3. Pangkas spasi dan tolak kolom wajib yang kosong. Batasi nama, perusahaan, dan judul masing-masing hingga 150 karakter, email hingga 254 karakter, dan pesan hingga 2.000 karakter. Validasi email dengan `is_email()`. Telepon boleh memiliki awalan `+` serta spasi, tanda kurung, atau tanda hubung sebagai pemisah, dengan 7–15 digit setelah pemisah dibuang. Jumlah peserta wajib berupa bilangan bulat positif pada pendaftaran bertahap.
4. Bersihkan input sesuai tipe dan escape keluaran ketika ditampilkan. Saat validasi atau penyimpanan gagal, tampilkan kembali formulir dan isian yang aman melalui respons server tanpa memasukkan data pribadi ke URL. Pada pendaftaran, fokus diarahkan ke langkah yang perlu diperbaiki. Setelah penyimpanan berhasil, arahkan ke hasil sukses memakai pola POST–Redirect–GET agar memuat ulang konfirmasi tidak mengirim ulang permintaan. Gunakan token formulir yang sama untuk retry dan kunci MySQL saat memeriksa serta menyimpan entri, sehingga dua pengiriman token yang sama berbagi satu record.
5. Batas akses WP Admin diverifikasi dengan capability yang sesuai. Simpan permintaan sebagai data nonpublik dan kecualikan dari REST publik, pencarian, arsip, serta feed. Gunakan data fiktif untuk fixture dan pengujian formulir.

## Tampilan dan aksesibilitas

- Gunakan pola desktop dari mockup. Kartu menjadi dua kolom pada tablet dan satu kolom pada ponsel. Di ponsel, formulir detail berada di bawah konten utama, panel pendaftaran berada di atas formulir, filter boleh membungkus, dan jadwal tetap terbaca tanpa gulir horizontal pada halaman.
- Tujuan uji ialah lebar 360, 768, dan 1440 piksel. Periksa Chrome dan Firefox desktop serta viewport ponsel. Gunakan gambar yang dioptimalkan dengan dimensi yang ditentukan, pemuatan biasa untuk hero, dan lazy loading untuk gambar di bawah lipatan.
- Berikan label input, fokus yang terlihat, nama untuk tombol ikon, serta pesan status yang bisa dibaca pembaca layar. Gunakan warna dengan kontras teks yang cukup dan tampilkan langkah serta kesalahan lewat teks. Untuk transisi opsional, hormati `prefers-reduced-motion`.

## Skenario verifikasi

| Uji | Langkah dan hasil yang diharapkan | PRD |
| --- | --- | --- |
| U-01 | Buka ketiga halaman pada lebar 360, 768, dan 1440 piksel. Verifikasi header, footer, susunan kartu, dan keterbacaan jadwal. Uji menu dan anchor dengan keyboard. | PR-01, PR-02, PR-05 |
| U-02 | Masukkan kata kunci, gabungkan metode dan lokasi, lalu ubah urutan. Hasil memenuhi semua pilihan dan URL menyimpan keadaan filter. Masukkan kombinasi kosong dan uji reset. | PR-03 |
| U-03 | Buka halaman kedua Sertifikasi, lalu buka halaman kedua Non Sertifikasi dan pastikan Sertifikasi tetap di halaman kedua. Ganti filter. Kedua posisi kembali ke awal setelah filter berubah. | PR-04 |
| U-04 | Buka kartu, cek bahwa tanggal, lokasi, dan metode sama pada katalog dan ringkasan detail. Buka kelompok modul, klik navigasi jadwal, lalu buka salah satu rekomendasi. | PR-05 |
| U-05 | Kirim formulir detail dengan email salah, lalu kirim ulang setelah diperbaiki. Isian lain bertahan. Permintaan valid muncul di admin dan refresh konfirmasi tidak menambah entri. | PR-06, PR-08, PR-09 |
| U-06 | Buka CTA detail, uji judul terisi, jumlah peserta kosong atau nol, perpindahan maju dan kembali, serta tinjau sebelum kirim. Ulangi lewat jalur umum dan tanpa JavaScript. Data valid muncul di admin dengan sumber yang sesuai. | PR-07–PR-09 |
| U-07 | Uji input berisi markup, ID pelatihan privat, dan nonce tidak valid. Periksa penolakan input yang tidak sah, tidak ada skrip yang dieksekusi, dan permintaan tidak bisa dibuka melalui rute publik. | PR-06–PR-09 |
| U-08 | Perbarui jadwal pelatihan di WP Admin dan muat ulang katalog serta detail. Verifikasi kedua tampilan memakai data baru yang sama. | PR-02, PR-05, PR-09 |
| U-09 | Jika transisi diterapkan, aktifkan pengurangan gerak dan pastikan menu serta akordeon tetap dapat digunakan dengan keyboard. | PR-10 |
