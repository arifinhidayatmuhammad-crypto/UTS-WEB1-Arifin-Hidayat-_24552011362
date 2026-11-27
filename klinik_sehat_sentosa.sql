CREATE DATABASE IF NOT EXISTS klinik_sehat_sentosa
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE klinik_sehat_sentosa;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  category VARCHAR(80) NOT NULL,
  icon VARCHAR(20) NOT NULL DEFAULT '✚',
  short_description VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  schedule VARCHAR(120) NOT NULL
);

CREATE TABLE IF NOT EXISTS doctors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  specialty VARCHAR(100) NOT NULL,
  schedule VARCHAR(150) NOT NULL,
  room VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  patient_name VARCHAR(120) NOT NULL,
  doctor_id INT NOT NULL,
  service VARCHAR(120) NOT NULL,
  appointment_date DATE NOT NULL,
  appointment_time TIME NOT NULL,
  status VARCHAR(40) NOT NULL DEFAULT 'Menunggu',
  CONSTRAINT fk_appointments_doctor FOREIGN KEY (doctor_id)
    REFERENCES doctors(id) ON UPDATE CASCADE ON DELETE RESTRICT
);

INSERT INTO users (name, username, password)
VALUES ('Arifin Hidayat', 'arifin', '$2y$12$9wYza7/ptsZluOEyA98Kau1TRkeGWJppD0ZglNwmTQu4Dklw3p7ki')
ON DUPLICATE KEY UPDATE name=VALUES(name);

INSERT INTO services (id,title,category,icon,short_description,description,schedule) VALUES
(1,'Konsultasi Umum','Layanan Medis','✚','Informasi layanan konsultasi kesehatan umum.','Layanan konsultasi umum ditampilkan sebagai informasi contoh mengenai alur layanan klinik. Konten ini bukan diagnosis atau petunjuk pengobatan.','Senin–Sabtu, 08.00–14.00'),
(2,'Kesehatan Ibu & Anak','Layanan Keluarga','♡','Informasi layanan kesehatan keluarga.','Informasi umum layanan keluarga untuk demonstrasi website. Jadwal dan ketersediaan aktual perlu dikonfirmasi kepada fasilitas kesehatan.','Senin–Jumat, 09.00–13.00'),
(3,'Pemeriksaan Gigi','Layanan Gigi','☼','Informasi layanan pemeriksaan gigi.','Kategori layanan pemeriksaan gigi untuk contoh detail halaman. Konten ini tidak menggantikan pemeriksaan dokter gigi.','Selasa–Sabtu, 10.00–16.00'),
(4,'Laboratorium','Layanan Penunjang','⚗','Informasi layanan laboratorium klinik.','Informasi laboratorium hanya data dummy. Jenis pemeriksaan dan persiapan harus dikonfirmasi kepada petugas.','Senin–Sabtu, 08.00–12.00'),
(5,'Konsultasi Gizi','Layanan Keluarga','❋','Informasi konsultasi edukasi gizi.','Contoh informasi konsultasi gizi. Saran nutrisi personal harus diperoleh dari tenaga kesehatan yang kompeten.','Senin, Rabu, Jumat 09.00–12.00'),
(6,'Imunisasi','Layanan Keluarga','＋','Informasi program imunisasi klinik.','Kategori imunisasi untuk demonstrasi. Jadwal dan ketersediaan harus dikonfirmasi ke fasilitas kesehatan.','Kamis–Sabtu, 08.00–11.00')
ON DUPLICATE KEY UPDATE title=VALUES(title);

INSERT INTO doctors (id,name,specialty,schedule,room) VALUES
(1,'dr. Aditya Pratama','Dokter Umum','Senin–Jumat, 08.00–12.00','Ruang 1'),
(2,'dr. Maya Lestari','Kesehatan Ibu & Anak','Senin–Kamis, 09.00–13.00','Ruang 2'),
(3,'drg. Nabila Putri','Dokter Gigi','Selasa–Sabtu, 10.00–14.00','Ruang 3')
ON DUPLICATE KEY UPDATE name=VALUES(name);

INSERT INTO appointments (id,patient_name,doctor_id,service,appointment_date,appointment_time,status) VALUES
(1,'Pasien Demo A',1,'Konsultasi Umum','2026-12-01','09:00:00','Menunggu'),
(2,'Pasien Demo B',2,'Kesehatan Ibu & Anak','2026-12-02','10:00:00','Dikonfirmasi')
ON DUPLICATE KEY UPDATE patient_name=VALUES(patient_name);
