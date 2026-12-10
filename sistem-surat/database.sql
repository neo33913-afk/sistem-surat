CREATE DATABASE IF NOT EXISTS db_surat_sekolah CHARACTER SET utf8mb4;
USE db_surat_sekolah;
CREATE TABLE siswa(id INT AUTO_INCREMENT PRIMARY KEY,nis VARCHAR(30) NOT NULL UNIQUE,nisn VARCHAR(20),nama VARCHAR(100) NOT NULL,jenis_kelamin ENUM('L','P'),tempat_lahir VARCHAR(100),tanggal_lahir DATE,kelas VARCHAR(30),jurusan VARCHAR(100),alamat TEXT,no_hp VARCHAR(20),status ENUM('aktif','lulus','pindah') DEFAULT 'aktif');
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,nama VARCHAR(100) NOT NULL,username VARCHAR(50) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,role ENUM('siswa','tu','pejabat') NOT NULL,siswa_id INT NULL,FOREIGN KEY(siswa_id) REFERENCES siswa(id));
CREATE TABLE pengajuan_surat(id INT AUTO_INCREMENT PRIMARY KEY,kode_registrasi VARCHAR(30) UNIQUE,user_id INT NOT NULL,jenis_surat VARCHAR(100) NOT NULL,keperluan TEXT NOT NULL,lampiran VARCHAR(255),status VARCHAR(40) NOT NULL,catatan_tu TEXT,catatan_pejabat TEXT,tanggal_pengajuan DATETIME NOT NULL,INDEX(status),FOREIGN KEY(user_id) REFERENCES users(id));
CREATE TABLE nomor_surat(id INT AUTO_INCREMENT PRIMARY KEY,tahun YEAR NOT NULL,nomor_urut INT NOT NULL,nomor_lengkap VARCHAR(100) NOT NULL UNIQUE,pengajuan_id INT NOT NULL UNIQUE,UNIQUE(tahun,nomor_urut),FOREIGN KEY(pengajuan_id) REFERENCES pengajuan_surat(id));
CREATE TABLE riwayat_pengajuan(id INT AUTO_INCREMENT PRIMARY KEY,pengajuan_id INT NOT NULL,user_id INT NOT NULL,status_sebelumnya VARCHAR(40),status_baru VARCHAR(40),catatan TEXT,waktu DATETIME NOT NULL,FOREIGN KEY(pengajuan_id) REFERENCES pengajuan_surat(id),FOREIGN KEY(user_id) REFERENCES users(id));
INSERT INTO siswa(nis,nisn,nama,jenis_kelamin,kelas,jurusan) VALUES('1001','0012345601','Ahmad Fauzi','L','XII RPL 2','Rekayasa Perangkat Lunak'),('1002','0012345602','Siti Nurhaliza','P','XII RPL 2','Rekayasa Perangkat Lunak');
-- Semua password akun contoh: password
INSERT INTO users(nama,username,password,role,siswa_id) VALUES
('Ahmad Fauzi','1001','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','siswa',1),
('Siti Nurhaliza','1002','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','siswa',2),
('Staf Tata Usaha','tu','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','tu',NULL),
('Drs. Budi Santoso, M.Pd','kepsek','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','pejabat',NULL);
