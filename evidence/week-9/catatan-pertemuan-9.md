# Catatan & Bukti Pertemuan 9 — KursusKu

## Test Matrix

| No | Fitur / Skenario Uji | Cara Menguji | Hasil yang Diharapkan | Status |
| :--- | :--- | :--- | :--- | :--- |
| 1 | Beranda & Navbar Bootstrap | Buka halaman utama aplikasi (`kursusku.test` / URL lokal) | Tampil navbar Bootstrap, badge, dan tombol dengan layout baru tanpa error | Pass |
| 2 | Halaman Pendaftaran | Buka halaman pendaftaran kursus | Form pendaftaran tampil rapi dengan pilihan peserta/kursus dan info ketersediaan/kuota | Pass |
| 3 | Interaksi Ajax Pemilihan Kursus | Pilih salah satu kursus pada form pendaftaran | Info ketersediaan/sisa kursi diperbarui secara dinamis tanpa me-reload halaman | Pass |
| 4 | Request Availability & JSON (Network) | Buka Developer tools > tab Network (`Fetch/XHR`), pilih kursus, lalu klik request `.../availability` | Request berstatus `200` dan mengembalikan data JSON (`course` dan `remaining`) | Pass |

## AI Usage Log

* **Topik / Keperluan:** Menyusun daftar evidence Pertemuan 9, memahami tampilan layout & navbar Bootstrap serta alur request `availability` dan respon JSON, serta mencari cara membuka Developer tools di laptop.
* **Cara Penggunaan:** Meminta penjelasan maksud tiap item evidence, contoh test matrix dan AI usage log, serta langkah navigasi menu Developer tools di browser.
* **Verifikasi & Penyesuaian:** Mengecek langsung tampilan halaman dan request di browser pada project `kursusku` sebelum menetapkan hasil pengujian dan menyimpannya ke folder bukti Pertemuan 9.