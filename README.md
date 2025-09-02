# Docclaim v2 - RS Pelita Insani

Aplikasi website untuk manajemen dokumen berbasis PHP Native.

## Alur Sistem

1. **Login**
   - User login menggunakan username dan password.
   - Hak akses: Admin (hapus/edit semua), User (upload, lihat).

2. **Dashboard (index.php)**
   - Menampilkan daftar folder dokumen dalam bentuk card/grid.
   - Search folder dengan input di bagian atas.
   - Tombol "+ Add Folder" untuk membuat folder baru (modal).
   - Klik dua kali folder untuk masuk ke isi folder.

3. **Tambah Folder**
   - Modal input nama folder.
   - Setelah submit, folder dibuat di database dan di server lokal (`/uploads/nama_folder`).

4. **Isi Folder (folder.php)**
   - Menampilkan daftar dokumen/file dalam folder (card/grid).
   - Tombol "+ Add Document" untuk upload file ke folder (modal).
   - File disimpan di `/uploads/nama_folder/`.
   - Search dokumen (opsional, bisa ditambah).

5. **Upload Dokumen**
   - Modal form input metadata (judul, deskripsi, kategori) dan file (PDF, DOCX, XLSX, JPG, PNG, max 10MB).
   - File dan metadata disimpan ke database dan folder fisik.

6. **Detail Dokumen (detail.php)**
   - Menampilkan detail metadata dokumen.
   - Tombol download file.
   - Preview file (PDF/JPG/PNG) langsung di halaman.
   - Tombol edit/hapus (admin).

7. **Edit Dokumen (edit.php)**
   - Form edit metadata dan ganti file (opsional).
   - File lama dihapus jika diganti.

8. **Hapus Dokumen (delete.php)**
   - Soft delete: update `deleted_at` di database.
   - File fisik di server juga dihapus.

## Struktur Database
- Tabel `users`: id, username, password, role
- Tabel `folders`: id, name, created_at, updated_at, deleted_at, created_by
- Tabel `documents`: id, folder_id, title, description, category, file_path, uploaded_by, created_at, updated_at, deleted_at

## Struktur Folder
```
pmkp/
│── index.php
│── folder.php
│── upload.php
│── edit.php
│── delete.php
│── detail.php
│── login.php
│── logout.php
│── /uploads/
│── /config/db.php
│── /assets/style.css
│── README.md
```

## Fitur
- Login/logout user
- Manajemen folder dokumen
- Upload, edit, hapus dokumen
- Preview file PDF/JPG/PNG
- Search folder
- Responsive UI, dark mode

## Cara Menjalankan
1. Import SQL database sesuai struktur di atas.
2. Atur koneksi database di `config/db.php`.
3. Jalankan aplikasi di localhost (XAMPP/Laragon).
4. Login dengan user yang sudah dibuat di database.
5. Mulai kelola dokumen sesuai alur di atas.

---

Untuk penyesuaian fitur/tampilan, silakan edit file PHP dan CSS sesuai kebutuhan.
