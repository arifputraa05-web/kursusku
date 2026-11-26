# Catatan Pengujian & Kerangka Awal Artikel Ilmiah — Week 13 (KursusKu)

## 1. Catatan Kode Utama (`CourseController@index`)
- Pencarian kata kunci (`q`), filter status (`open`, `closed`, `draft`), pembagian halaman `paginate(10)`, serta `withQueryString()` agar parameter tetap terjaga saat berpindah halaman pagination.
- Tampilan halaman `/courses` menggunakan form `GET`, partial hasil/pagination, dan pesan *empty state* saat tidak ada data yang cocok.

---

## 2. Tabel Hasil Pengujian (*Test Matrix*)
> Isi kolom **Hasil Nyata di Layar** dan **Status** (`Pass` / `Fail`) hanya berdasarkan hasil yang benar-benar sudah kamu uji di browser.

| No | Skenario Uji | Input / Langkah Uji | Ekspektasi | Hasil Nyata di Layar | Status |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | 0 hasil | `q=tidak-ada-xyz-999` | Muncul *empty state* tanpa error | *(isi hasil uji nyatamu)* | *(Pass / Fail)* |
| 2 | 1 hasil | `q=CRS-01` atau `Dasar Laravel` | Tampil tepat 1 baris kursus | *(isi hasil uji nyatamu)* | *(Pass / Fail)* |
| 3 | >10 hasil | Buka `/courses` normal | Maks. 10 data per halaman + tombol pagination | *(isi hasil uji nyatamu)* | *(Pass / Fail)* |
| 4 | Keyword spasi | `q=Kursus Pemrograman` | Kata kunci berspasi terbaca dengan benar | *(isi hasil uji nyatamu)* | *(Pass / Fail)* |
| 5 | Filter + page 2 | Filter/keyword (>10 hasil) lalu klik page 2 | Parameter filter/keyword + `page=2` tetap di URL | *(isi hasil uji nyatamu)* | *(Pass / Fail)* |
| 6 | Tanpa JavaScript | JS dimatikan, *reload* `/courses`, lalu cari/filter | Form `GET` tetap berjalan normal di sisi server | *(isi hasil uji nyatamu)* | *(Pass / Fail)* |

---

## 3. Daftar *Screenshot* (*Evidence*)
- [ ] Halaman `/courses` normal (maksimal 10 data per halaman + pagination)
- [ ] Kondisi 0 hasil (*empty state*)
- [ ] Halaman 2 dengan parameter `q` dan/atau `status` tetap aktif di URL
- [ ] Pengujian saat JavaScript dimatikan

---

## 4. Kerangka Awal Draft Artikel Ilmiah

### Judul Sementara
Penerapan Pencarian, Filter Status, dan Pagination Server-Side pada Halaman Daftar Kursus Aplikasi KursusKu Berbasis Laravel

### *Problem Statement* & *Gap* Sederhana
- **Masalah:** Ketika jumlah data kursus bertambah, daftar kursus menjadi panjang sehingga pengguna kesulitan menelusuri kursus tertentu atau menyaring kursus berdasarkan status.
- **Gap:** Daftar kursus memerlukan penelusuran terstruktur, penyaringan status, dan pagination *server-side* yang mempertahankan parameter URL (`GET`) serta tetap berjalan sebagai *fallback* ketika JavaScript dimatikan.

### Metode
1. Menyiapkan data uji kursus pada aplikasi *KursusKu*.
2. Mengimplementasikan pencarian (`q`), filter status (`open`, `closed`, `draft`), `paginate(10)`, dan `withQueryString()` pada `CourseController@index`, serta menyusun tampilan Blade beserta *empty state*.
3. Melakukan pengujian 5 skenario utama dan pengujian kondisi tanpa JavaScript di browser, lalu mencatat hasilnya.

### Hasil Awal
- Ringkas hasil pengujian nyata yang sudah kamu peroleh pada tabel *test matrix* di atas (cantumkan hanya hasil yang benar-benar sudah teruji).

### Pembahasan Awal
- Penggunaan metode `GET` dan `withQueryString()` memastikan parameter pencarian dan filter tetap tersimpan di URL saat berpindah halaman pagination.
- Pengujian tanpa JavaScript memastikan fungsi pencarian dan filter melalui form `GET` tetap dapat bekerja di sisi server tanpa bergantung penuh pada JavaScript di browser.

### Referensi Awal
- Cantumkan referensi resmi dan dokumen mata kuliah yang benar-benar kamu periksa (misalnya dokumentasi resmi Laravel untuk *Pagination* dan *HTTP Requests*, serta panduan/RPS praktikum).