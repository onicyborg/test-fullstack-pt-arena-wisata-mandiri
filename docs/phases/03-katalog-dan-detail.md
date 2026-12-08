# Fase 03 — Katalog dan detail pelatihan

**Prasyarat.** Fase 02 lulus.

**Cakupan.** PR-01 sampai PR-05 untuk katalog dan detail, serta pengelolaan konten pada PR-09. Navigasi ke pendaftaran dan verifikasi header serta footer di ketiga halaman diselesaikan pada fase berikutnya.

## Pekerjaan

1. Daftarkan tipe konten publik `pelatihan`, empat taksonomi, gambar unggulan, dan metadata detail di plugin. Sediakan layar WP Admin untuk menambah serta mengubah konten, klasifikasi, dan jadwal. Terapkan satu metode dan satu jenis sertifikasi per pelatihan.
2. Simpan jadwal dalam format ISO, validasi tanggal mulai dan selesai, serta sinkronkan kota jadwal dengan taksonomi lokasi. Pakai jadwal dengan tanggal mulai paling awal untuk ringkasan katalog dan detail. Saat tanggal sama, gunakan baris pertama dalam urutan penyimpanan. Untuk pelatihan tanpa jadwal, tampilkan status dan kota utama jika ada. Tampilkan tanggal dalam bahasa Indonesia dan urutkan tabel jadwal secara kronologis.
3. Siapkan fixture fiktif minimal 13 pelatihan per kelompok dengan variasi kategori, metode, lokasi, jadwal, dan rekomendasi. Pastikan pemuatan ulang fixture aman dari duplikasi.
4. Bangun template part header, footer, dan kartu. Buat katalog di `/` dengan hero dan filter GET. Terapkan pencarian judul serta deskripsi, gabungan filter Kategori, Metode, Sertifikasi, dan Lokasi, empat opsi urutan, kondisi kosong, serta reset. Ikuti validasi parameter dan aturan urutan di SRS, termasuk pelatihan tanpa jadwal dan pemecah seri.
5. Buat paginasi independen dengan maksimal 12 kartu per kelompok. Pertahankan filter, urutan, dan halaman kelompok lain saat pindah halaman. Reset kedua halaman saat filter atau urutan berubah.
6. Bangun `/pelatihan/{slug}/` dengan hero, CTA, sertifikat jika tersedia, ringkasan, Overview, Kurikulum, Persyaratan, Fasilitas, Training Method, dan jadwal. Gunakan anchor dan akordeon native. Tampilkan hingga tiga rekomendasi terbit dari kategori yang sama dengan mengecualikan pelatihan aktif. Sembunyikan bagian jika kosong dan kembalikan 404 untuk slug hilang atau pelatihan privat bagi pengunjung.
7. Terapkan layout kartu tiga, dua, dan satu kolom sesuai viewport. Optimalkan aset, tentukan dimensinya, dan gunakan lazy loading untuk gambar di bawah lipatan. Catat sumber aset pengganti yang dipakai.

## Indikator lulus

- [ ] Beranda menampilkan kedua kelompok dan setiap kartu membuka detail yang sesuai. Pemuatan fixture kedua tidak menambah entri ganda.
- [ ] U-02 lulus. Pencarian, filter gabungan, pengurutan, URL, kondisi kosong, dan reset berfungsi. Data tanpa jadwal berada di akhir untuk kedua urutan berdasarkan tanggal.
- [ ] U-03 lulus. Kedua kelompok punya halaman kedua, posisinya independen, dan keduanya kembali ke halaman pertama saat filter atau urutan berubah.
- [ ] U-04 lulus. Katalog dan detail menampilkan tanggal, lokasi, dan metode yang konsisten. Anchor, akordeon, rekomendasi, dan respons 404 berfungsi.
- [ ] U-08 lulus. Admin bisa menambah atau mengubah pelatihan dan jadwal. Perubahan jadwal tercermin di katalog serta detail.
- [ ] Bagian katalog dan detail pada U-01 lulus di 360, 768, dan 1440 piksel. Kartu mengikuti susunan kolom dan jadwal terbaca di ponsel.

**Commit usulan** `feat: build training catalog and detail`

[PRD](../prd.md#kebutuhan-dan-kriteria-penerimaan) · [SRS](../srs.md) · [Lanjut ke Fase 04](04-formulir-dan-admin.md)
