# Sistem Pengelolaan Parkir Mobil

Tugas UAS Pemrograman Web 2

## Identitas
- Nama: Anissa
- NIM: 701250032
- Program Studi: Sistem Informasi
- Kelas: 3A

## Deskripsi
Aplikasi web berbasis PHP (OOP) untuk mencatat kendaraan yang parkir,
menghitung biaya parkir, dan menjumlahkan total pendapatan.

## Fitur
- Input plat nomor, jenis parkir, dan lama parkir
- Validasi input dengan if
- Tarif per jam dengan switch: Reguler Rp3.000, VIP Rp5.000, Inap Rp10.000
- Diskon 10% jika parkir lebih dari 5 jam
- Tabel kendaraan dan total pendapatan dengan foreach

## Struktur File
- `Kendaraan.php`: class data kendaraan
- `Parkir.php`: class pengelola parkir dan perhitungan biaya
- `index.php`: proses data dan tampilan

## Cara Menjalankan
1. Pasang XAMPP, lalu salin folder ke `htdocs`
2. Nyalakan Apache di XAMPP
3. Buka `http://localhost/parkir` di browser