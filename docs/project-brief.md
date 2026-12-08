# Project Brief — Tema WordPress Fresh Consultant

Dokumen kerja untuk tes Fullstack Website Developer PT Arena Wisata Mandiri. Per 8 Desember 2026, proyek berada pada tahap analisis desain dan spesifikasi. Lihat [PRD](prd.md) untuk perilaku produk dan [SRS](srs.md) untuk rancangan teknis serta verifikasi.

## Tujuan

Bangun tema WordPress responsif yang menerjemahkan tiga mockup Fresh Consultant menjadi alur pelatihan yang bisa didemokan. Pengunjung mencari pelatihan, membaca detailnya, dan mengirim permintaan. Admin mengelola konten pelatihan dan membaca permintaan dari WP Admin.

Brief tes menetapkan tenggat tiga hari sejak tes diberikan dengan estimasi pengerjaan 4–6 jam. Nilai tambah yang disebutkan meliputi animasi, transisi, validasi, dan notifikasi. Versi awal memprioritaskan alur lengkap dan umpan balik formulir. Transisi ringan dapat ditambahkan setelah alur utama lulus pengujian.

## Analisis desain

| Referensi desktop | Komponen yang terlihat | Implikasi untuk pengembangan |
| --- | --- | --- |
| [Design1.1.png](../source/Design1.1.png) | Header transparan di atas hero foto dengan lapisan gelap, pencarian, filter Kategori, Metode, Sertifikasi, Lokasi dan Urutkan. Bagian Sertifikasi dan Non Sertifikasi masing-masing menampilkan kartu dalam tiga kolom serta paginasi. | Gunakan satu komponen kartu untuk kedua kelompok. Kata kunci dan filter berlaku untuk katalog, sementara tiap kelompok memiliki posisi halaman sendiri. |
| [Design1.2.png](../source/Design1.2.png) | Hero detail berisi judul, informasi sertifikat, CTA, dan foto. Ada ringkasan tanggal, metode dan lokasi, navigasi bagian, kurikulum berbentuk akordeon, jadwal, formulir samping, serta kartu rekomendasi. | Gunakan satu templat detail untuk semua pelatihan. Ambil informasi katalog dan detail dari data yang sama. Pertahankan CTA utama dan formulir samping sebagai dua jalur yang dijelaskan di PRD. |
| [Design1.3.png](../source/Design1.3.png) | Panel ilustrasi, indikator langkah 1 dari 3, kolom Judul Pelatihan, Jumlah Peserta, dan Nama Perusahaan, serta tombol Selanjutnya. | Bangun langkah pertama sesuai referensi. Usulkan Data Kontak dan Tinjau & Kirim sebagai dua langkah lanjutan. |
| Ketiga desain | Logo Fresh Consultant, navigasi dan CTA Hubungi Kami, footer biru tua berisi identitas, kontak, navigasi, dan ikon sosial. | Gunakan header dan footer bersama. Header memakai latar terang pada detail dan pendaftaran. Menu kecil dan tata letak ponsel perlu dirancang dari pola desktop. |

Kartu TKBT pada katalog contoh memakai label Online dan tanggal 12 September 2026. Header detail memakai Tatap Muka (Offline) dan 2–4 September 2026, sedangkan tabelnya menampilkan 12–16 Agustus 2026. Data demo akan memakai jadwal yang konsisten. Ketiga gambar lokal berupa mockup utuh tanpa aset foto, logo, atau font terpisah. Kata sandi dan konfigurasi lingkungan tetap disimpan secara lokal.

## Cakupan rilis tes

- Tema WordPress dengan katalog, detail, pendaftaran, dan komponen global bersama.
- Data demo yang mengisi kedua kelompok dan memperlihatkan pencarian, filter, paginasi, jadwal, serta rekomendasi.
- Formulir pendaftaran bertahap dan formulir permintaan singkat. Admin bisa membaca permintaan dari kedua alur di WP Admin.
- README pengiriman yang menjelaskan instalasi, data demo, bantuan AI, dan perubahan yang benar-benar dikerjakan kandidat.
- Repositori GitHub dengan commit per fase. Pembayaran, akun peserta, kuota kursi, serta integrasi email atau CRM berada di luar cakupan rilis tes.

## Fase pengerjaan

| Fase | Hasil yang dicek sebelum commit | Pesan commit usulan |
| --- | --- | --- |
| Analisis | Brief, PRD, dan SRS mengacu pada tiga mockup dan menandai asumsi. | `docs: add project brief and requirements` |
| Setup | WordPress berjalan dari root proyek, terhubung ke MySQL FlyEnv, dan tema dapat diaktifkan dari WP Admin. | `chore: scaffold local WordPress project` |
| Katalog dan detail | Data demo tampil, filter dan paginasi dapat diuji, dan kartu menuju detail terkait. | `feat: build training catalog and detail` |
| Formulir dan admin | Kedua jalur menyimpan permintaan valid dan WP Admin menampilkan hasilnya. | `feat: add training request flows` |
| Verifikasi dan pengiriman | Alur diuji di desktop, tablet, dan ponsel. Instalasi dari README diperiksa. Bantuan AI dan revisi kandidat dicatat sesuai riwayat sebenarnya. | `docs: document installation and AI assistance` |

Repositori tujuan sudah disiapkan oleh kandidat. Setelah rilis siap, kandidat mengirim URL repositori melalui formulir tes. [Repositori GitHub](https://github.com/onicyborg/test-fullstack-pt-arena-wisata-mandiri) · [Formulir pengiriman](https://forms.gle/admGgS1kui56nuQNA)
