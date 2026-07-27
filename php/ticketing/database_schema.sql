-- Database: Gunakan database yang sama dengan aplikasi ERP
-- Tabel untuk sistem ticketing IT maintenance

CREATE TABLE log_ticket_it (
    id_ticket INT AUTO_INCREMENT PRIMARY KEY,
    id_user VARCHAR(50) NOT NULL COMMENT 'Username Pelapor (dari session)', 
    nama_lengkap VARCHAR(100) NOT NULL,
    no_wa VARCHAR(20), 
    cabang VARCHAR(50),
    divisi_bidang VARCHAR(50),
    jabatan VARCHAR(50), 
    problem_masalah TEXT NOT NULL,
    status_tiket VARCHAR(20) NOT NULL DEFAULT 'OPEN' COMMENT 'OPEN, WAITING_PRIORITY, IN_PROGRESS, RESOLVED, CLOSED',
    level_prioritas VARCHAR(20) NULL,
    nama_it VARCHAR(100) NULL,
    wa_notif_sent TIMESTAMP NULL,
    wa_group_id VARCHAR(50) NULL,
    waktu_buka TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, 
    waktu_tutup TIMESTAMP NULL,
    created_by VARCHAR(50) NOT NULL, 
    updated_by VARCHAR(50) NULL, 
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
);

-- Index untuk performa
CREATE INDEX idx_id_user ON log_ticket_it(id_user);
CREATE INDEX idx_status ON log_ticket_it(status_tiket);
CREATE INDEX idx_waktu_buka ON log_ticket_it(waktu_buka);

-- PENTING: Jalankan SQL ini di database yang sama dengan aplikasi ERP
-- Sesuaikan dengan database yang digunakan oleh mainconfig.php

-- Session variables yang digunakan:
-- $_SESSION['login'] = username
-- $_SESSION['panggilan'] = nama lengkap
-- $_SESSION['unit'] = cabang/unit kerja
-- $_SESSION['role_id'] = role ID untuk cek IT user