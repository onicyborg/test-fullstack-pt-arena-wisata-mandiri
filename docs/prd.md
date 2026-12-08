# PRD — Katalog dan pendaftaran pelatihan

Spesifikasi produk untuk [Project Brief](project-brief.md). ID di bawah dipakai kembali dalam [SRS](srs.md). P0 adalah cakupan demo yang harus lulus. P1 adalah penyempurnaan jika waktu tersedia.

## Pengguna dan alur

| Pengguna | Tujuan | Alur selesai ketika |
| --- | --- | --- |
| Pengunjung | Menemukan pelatihan yang sesuai dan memeriksa jadwalnya. | Pencarian atau filter menghasilkan kartu yang dapat dibuka untuk membaca detail pelatihan. |
| Perwakilan perusahaan | Mengirim kebutuhan pelatihan atau permintaan singkat. | Situs mengonfirmasi penerimaan, lalu data muncul di WP Admin. |
| Admin | Memelihara informasi pelatihan dan menindaklanjuti permintaan. | Perubahan konten terbit terlihat di situs dan permintaan dapat dibaca dari WP Admin. |

## Kebutuhan dan kriteria penerimaan

| ID | Prioritas | Kebutuhan dan kriteria penerimaan |
| --- | --- | --- |
| PR-01 | P0 | **Navigasi.** Header dan footer konsisten pada tiga halaman. Menu Pelatihan mengarah ke katalog, ikon pencarian ke kolom pencarian, dan Hubungi Kami ke pendaftaran. Kontak footer memakai tautan telepon dan email. Tautan halaman umum atau sosial hanya tampil jika tujuannya dikonfigurasi. Pada ponsel, menu dapat dibuka dan digunakan dengan tombol atau keyboard. |
| PR-02 | P0 | **Katalog.** Tampilkan hero dan dua kelompok kartu, Sertifikasi dan Non Sertifikasi. Kartu menampilkan foto, judul, metode, kategori, lokasi, serta tanggal atau status jadwal. Klik kartu membuka detail yang sesuai. Desktop memakai hingga tiga kolom, tablet dua, dan ponsel satu. |
| PR-03 | P0 | **Pencarian dan filter.** Kata kunci mencari judul dan deskripsi. Filter Kategori, Metode, Sertifikasi, dan Lokasi dapat digabung. Urutan tersedia berdasarkan tanggal dan judul. Pengunjung dapat mereset filter. Saat hasil kosong, halaman menampilkan pesan dan menyediakan aksi untuk mereset. |
| PR-04 | P0 | **Paginasi.** Setiap kelompok menampilkan hingga 12 kartu per halaman seperti mockup. Pindah halaman di satu kelompok mempertahankan filter, urutan, dan posisi halaman kelompok lain. Perubahan filter atau urutan memulai hasil dari halaman pertama. Jumlah halaman mengikuti hasil aktual. |
| PR-05 | P0 | **Detail.** Tampilkan judul, foto, CTA, informasi sertifikat jika tersedia, ringkasan jadwal, Overview, Kurikulum, Persyaratan, Fasilitas, Training Method, Jadwal, dan hingga tiga pelatihan terkait. Navigasi bagian mengarah ke konten di halaman yang sama. Kelompok modul dapat dibuka dan ditutup. Pada ponsel, konten dan formulir terbaca dalam satu kolom. |
| PR-06 | P0 | **Permintaan singkat.** Formulir di detail memuat Nama Lengkap, Nama Perusahaan, Email, No. HP, Judul Pelatihan, dan Pesan. Judul berasal dari pelatihan aktif. Kirim permintaan ke WP Admin. Tampilkan status penerimaan atau kesalahan di halaman detail. |
| PR-07 | P0 | **Pendaftaran bertahap.** CTA detail membuka formulir dengan judul pelatihan terisi. Langkah 1 mengisi Informasi Pelatihan, langkah 2 mengisi Data Kontak, dan langkah 3 meninjau serta mengirim. Tombol Kembali mempertahankan data selama alur berlangsung. Pengunjung yang membuka jalur umum dapat memasukkan judul sendiri. |
| PR-08 | P0 | **Umpan balik.** Input yang perlu diperbaiki mendapat pesan di dekat kolom dan isian yang sudah valid tetap tersedia selama pengguna memperbaikinya. Pesan berhasil tampil setelah penyimpanan berhasil. Status berhasil mengonfirmasi penerimaan permintaan. |
| PR-09 | P0 | **WP Admin.** Admin dapat menambah dan memperbarui pelatihan, lampiran gambar, klasifikasi, isi detail, serta jadwal. Admin dapat melihat daftar permintaan beserta waktu, sumber formulir, dan isi permintaan. |
| PR-10 | P1 | **Transisi.** Tambahkan transisi ringan untuk menu atau akordeon apabila tidak mengganggu penggunaan dan hormati preferensi pengurangan gerak. |

## Rancangan pendaftaran

| Langkah | Kolom dan tindakan | Dasar |
| --- | --- | --- |
| 1. Informasi Pelatihan | Judul Pelatihan, Jumlah Peserta, Nama Perusahaan, Selanjutnya. | Tampilan dari Design1.3. Mockup memberi penanda wajib pada Nama Perusahaan. Usulan MVP mewajibkan ketiganya agar permintaan bisa ditindaklanjuti. |
| 2. Data Kontak | Nama Lengkap, Email, No. HP, Pesan opsional, Kembali, Selanjutnya. | Usulan dari data kontak yang tampak pada formulir detail. |
| 3. Tinjau & Kirim | Ringkasan isian, Kembali untuk memperbaiki, Kirim Pendaftaran, serta umpan balik hasil. | Usulan untuk melengkapi indikator tiga langkah. |

## Keputusan untuk implementasi

- Hero detail membuka pendaftaran bertahap. Formulir samping menyimpan permintaan singkat langsung dari detail. Keduanya memakai penyimpanan yang sama dengan penanda sumber berbeda.
- Pendaftaran menerima permintaan tanpa akun pengguna. Admin menindaklanjuti permintaan di luar aplikasi. Pesan sukses menggunakan makna “permintaan diterima”.
- Data demo memakai jadwal, metode, dan lokasi yang selaras antara kartu, ringkasan, dan tabel. Data contoh dapat diberi label demo saat instalasi.
- Gunakan aset terpisah yang tersedia untuk implementasi. Jika aset asli belum tersedia saat pengembangan, gunakan pengganti yang sesuai dan catat sumbernya. Detail ponsel, langkah 2–3, aturan wajib, dan perilaku tombol di atas adalah usulan berdasarkan mockup yang tersedia.
