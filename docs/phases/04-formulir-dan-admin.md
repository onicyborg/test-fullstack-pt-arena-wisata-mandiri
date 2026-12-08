# Fase 04 — Formulir dan admin

**Prasyarat.** Fase 03 lulus.

**Cakupan.** Penyelesaian navigasi PR-01, PR-06 sampai PR-08, serta pengelolaan permintaan pada PR-09.

## Pekerjaan

1. Buat formulir singkat di detail dengan Nama Lengkap, Nama Perusahaan, Email, No. HP, Judul Pelatihan, dan Pesan. Ambil judul dari pelatihan aktif di server.
2. Buat `/pendaftaran/` dengan langkah Informasi Pelatihan, Data Kontak, serta Tinjau & Kirim. Pertahankan isian saat maju dan kembali. Hubungkan CTA detail dengan ID pelatihan terbit dan tombol Hubungi Kami dengan jalur umum. Untuk ID yang tidak valid, tampilkan formulir umum dengan judul kosong dan petunjuk pengisian. Sediakan pengiriman satu halaman jika JavaScript dimatikan.
3. Gunakan handler POST untuk tamu dan pengguna yang masuk. Periksa nonce, sumber, tipe input, status pelatihan, kolom wajib, batas panjang, email, telepon, dan jumlah peserta sesuai SRS. Bersihkan input dan escape keluaran.
4. Pertahankan isian yang aman saat ada kesalahan, tampilkan pesan di dekat kolom, dan arahkan fokus ke langkah yang perlu diperbaiki. Setelah penyimpanan, lakukan POST–Redirect–GET. Gunakan token yang sama untuk retry dan kunci MySQL agar pengiriman token yang sama hanya membuat satu entri.
5. Daftarkan tipe konten privat `permintaan`. Simpan referensi pelatihan jika ada, sumber `detail` atau `pendaftaran`, dan isian sebagai JSON. Tampilkan waktu, sumber, dan isi permintaan di WP Admin dengan capability yang sesuai. Gunakan judul entri berbasis ID dan kecualikan data dari REST publik, pencarian, arsip, serta feed.
6. Selesaikan navigasi dan komponen bersama pada ketiga halaman. Pastikan formulir detail mengalir di bawah konten dan panel pendaftaran berada di atas formulir pada ponsel. Lengkapi label, fokus terlihat, navigasi keyboard, dan status yang bisa dibaca pembaca layar.

## Indikator lulus

- [x] U-05 lulus. Kesalahan email ditampilkan tanpa menghilangkan isian yang valid. Kiriman yang diperbaiki muncul di WP Admin. Refresh dan dua kiriman dengan token yang sama menghasilkan satu entri.
- [x] U-06 lulus. CTA mengisi judul dari pelatihan terbit. Jalur umum, input tidak valid, navigasi maju dan kembali, tinjau, dan pengiriman tanpa JavaScript berfungsi sesuai PRD dan SRS.
- [x] U-07 lulus. Markup dirender aman, nonce atau referensi pelatihan privat ditolak sesuai konteks formulir, dan data permintaan tidak dapat diakses dari jalur publik atau akun tanpa akses yang sesuai.
- [x] Admin bisa melihat kedua sumber kiriman beserta waktu dan isi. Data tetap dapat diakses dari WP Admin saat tema diganti dan plugin masih aktif.
- [x] Kedua formulir dan tautan navigasi dapat digunakan dengan keyboard. Data pribadi tidak masuk ke URL dan pesan penerimaan hanya muncul setelah data tersimpan.

**Commit usulan** `feat: add training request flows`

[PRD](../prd.md) · [SRS](../srs.md#pemrosesan-formulir) · [Lanjut ke Fase 05](05-verifikasi-dan-pengiriman.md)
