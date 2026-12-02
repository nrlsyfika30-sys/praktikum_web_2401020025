# Backlog GitHub - Modul 13 (Katalog Buku Laboratorium)
Repository: nrlsyfika30-sys/praktikum_web_2401020025
Cara pakai: GitHub > tab Issues > New issue > salin Title dan isi Body di bawah > Submit new issue.
Label (opsional): backlog, modul-14

---

## Issue 1
**Title:** [Backlog 1] Validasi input cari dan kategori_id

**Body:**
### Tujuan
Memastikan input filter pada GET /buku aman sebelum dipakai untuk query.

### Langkah (Modul 14)
- [ ] cari: nullable, string, maksimal 100 karakter
- [ ] kategori_id: nullable, harus ada di tabel kategoris
- [ ] Input salah ditolak, input benar diterima

### Kriteria penerimaan
- KP-07: cari > 100 karakter atau kategori_id tidak ada ditolak validasi.

### Bukti selesai
Input salah ditolak; input benar diterima (tangkapan layar browser).

---

## Issue 2
**Title:** [Backlog 2] Filter data di BukuController@index dengan Eloquent

**Body:**
### Tujuan
Menyaring daftar buku berdasarkan judul dan kategori.

### Langkah (Modul 14)
- [ ] Query Buku dengan relasi kategori
- [ ] Jika cari terisi: filter judul dengan LIKE
- [ ] Jika kategori_id terisi: filter berdasarkan kategori
- [ ] Jika kosong: tampilkan semua buku

### Kriteria penerimaan
- KP-01 / KP-02: GET /buku?cari=Laravel hanya menampilkan BK002.
- KP-03: kategori Pemrograman menampilkan BK001 dan BK002.
- KP-04: input kosong menampilkan semua buku.

### Bukti selesai
BK002 saja pada cari=Laravel.

---

## Issue 3
**Title:** [Backlog 3] Blade daftar: form filter dan pembeda peran

**Body:**
### Tujuan
Menampilkan form cari/filter dan tetap membedakan tampilan admin dan pembaca.

### Langkah (Modul 14)
- [ ] Form GET: kotak cari judul, dropdown kategori, tombol Terapkan
- [ ] Nilai filter tetap terisi setelah submit
- [ ] Kolom Aksi dan tombol Tambah Buku tetap dibungkus @can('kelola-buku')

### Kriteria penerimaan
- KP-01: pembaca tidak melihat kolom Aksi.
- KP-02: admin tetap melihat Aksi dan Tambah Buku.

### Bukti selesai
Admin melihat aksi, pembaca tidak (dua tangkapan layar).

---

## Issue 4
**Title:** [Backlog 4] Uji CRUD admin, larangan pembaca, dan relasi kategori

**Body:**
### Tujuan
Memastikan fitur baru tidak merusak hak akses dari Modul 12.

### Langkah (Modul 14)
- [ ] Admin: tambah, ubah, hapus buku masih berfungsi
- [ ] Pembaca: /buku/create dan POST/PUT/DELETE langsung mendapat 403
- [ ] Relasi kategori tampil benar di daftar
- [ ] Isi matriks uji

### Kriteria penerimaan
- KP-05: pembaca buka /buku/create mendapat 403.
- KP-06: pembaca kirim POST/PUT/DELETE langsung mendapat 403, data tidak berubah.

### Bukti selesai
Matriks uji terisi dan issue ditutup.

---

## Issue 5
**Title:** [Backlog 5] Commit perubahan dan susun laporan Modul 14

**Body:**
### Tujuan
Mendokumentasikan hasil implementasi.

### Langkah (Modul 14)
- [ ] Kerjakan di branch praktik/filter-buku
- [ ] Commit dengan pesan jelas, push ke GitHub
- [ ] Susun laporan sesuai format praktikum
- [ ] Lampirkan tangkapan layar browser asli dan riwayat Git

### Bukti selesai
Riwayat Git dan bukti browser asli.
