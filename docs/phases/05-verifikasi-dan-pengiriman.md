# Fase 05 — Verifikasi dan pengiriman

**Prasyarat.** Fase 04 lulus.

**Tujuan.** Memastikan demo bisa diinstal dari README, semua kebutuhan P0 lulus, dan repositori siap dikirim.

## Pekerjaan

1. Jalankan U-01 sampai U-08 pada versi yang akan dikirim. Cek tiga halaman di 360, 768, dan 1440 piksel, Chrome dan Firefox desktop, serta viewport ponsel. Periksa keterbacaan jadwal, menu, fokus keyboard, label, status formulir, dan alur pengguna hingga data tampil di WP Admin.
2. Catat hasil pengujian, perbaiki temuan yang memengaruhi P0, dan jalankan kembali skenario terkait. Gunakan data fiktif untuk fixture dan pengujian formulir.
3. Jika ada waktu setelah P0 lulus, pertimbangkan transisi ringan untuk menu atau akordeon (PR-10). Jalankan U-09 jika diterapkan dan pastikan preferensi pengurangan gerak dihormati.
4. Lengkapi README dengan instalasi core dan database lokal, aktivasi tema serta plugin, rute, pemuatan fixture, dan cara menjalankan demo. Catat bantuan AI dan perubahan kandidat sesuai riwayat. Ulangi instalasi dan pemuatan fixture berdasarkan README di lingkungan uji.
5. Periksa isi repo dan commit per fase, lalu pastikan repositori GitHub memuat commit yang sudah diverifikasi. Kandidat mengirim URL repositori lewat formulir tes setelah rilis siap.

## Indikator siap dikirim

- [x] U-01 sampai U-08 lulus pada versi rilis. Seluruh PR-01 sampai PR-09 terpenuhi. Jika PR-10 diterapkan, U-09 lulus.
- [x] Instalasi dari README berhasil sampai demo bisa dijalankan dengan fixture. README memuat bantuan AI dan pekerjaan kandidat yang benar-benar dilakukan.
- [x] Commit rilis tersedia di GitHub. Isi repo telah diperiksa untuk memastikan konfigurasi lokal, kredensial, unggahan lokal, dan dump tidak ikut terkirim.

PR-10 ditambahkan setelah verifikasi awal. U-09 lulus dengan preferensi pengurangan gerak aktif. Rincian uji ada di [work log](../work-log.md#8-desember-2026--animasi-validasi-dan-notifikasi-formulir).

## Indikator proyek selesai

- [ ] Kandidat sudah mengirim URL repositori lewat formulir tes dan hasil pengiriman dicatat di log.

**Commit usulan** `docs: document installation and AI assistance`

[Project Brief](../project-brief.md#fase-pengerjaan) · [SRS](../srs.md#skenario-verifikasi)
