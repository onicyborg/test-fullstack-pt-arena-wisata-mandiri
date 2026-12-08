# Fase 02 — Setup WordPress

**Prasyarat.** Fase 01 lulus.

**Tujuan.** Menjalankan WordPress dari root proyek dengan database MySQL FlyEnv dan menyiapkan fondasi tema serta plugin.

## Pekerjaan

1. Periksa layanan FlyEnv, versi PHP dan WordPress, host serta port MySQL, nama database, dan URL lokal. Buat database dan konfigurasi koneksinya.
2. Pasang dan jalankan WordPress dari root proyek. Selesaikan instalasi melalui layar WordPress dan periksa akses ke situs serta WP Admin. Atur permalink yang mendukung rute pada SRS.
3. Siapkan tema klasik minimum dengan PHP, HTML semantik, CSS, dan JavaScript seperlunya. Siapkan kerangka plugin terpisah untuk tipe konten, taksonomi, metadata, dan pemrosesan formulir pada fase berikutnya.
4. Atur pengecualian Git untuk core WordPress, konfigurasi lokal dan kredensial, unggahan lokal, serta dump database. Pastikan kode tema, plugin, dan lokasi fixture dapat dilacak.

## Indikator lulus

- [x] URL lokal membuka WordPress dari root proyek dan instalasi berhasil menggunakan database FlyEnv.
- [x] WP Admin bisa diakses. Tema dan plugin muncul di menu masing-masing dan bisa diaktifkan, lalu beranda tampil tanpa galat PHP.
- [x] Daftar file yang akan dilacak menunjukkan kode proyek dan mengecualikan core, konfigurasi lokal, kredensial, unggahan lokal, serta dump.
- [x] Versi, URL lokal, detail koneksi yang aman, langkah instalasi di layar, serta hasil cek tercatat di log.

**Commit usulan** `chore: scaffold local WordPress project`

[Project Brief](../project-brief.md) · [SRS](../srs.md#lingkungan-dan-komponen) · [Lanjut ke Fase 03](03-katalog-dan-detail.md)
