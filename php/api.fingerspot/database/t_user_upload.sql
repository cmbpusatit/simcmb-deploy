-- Table untuk tracking user upload dan statusnya
CREATE TABLE IF NOT EXISTS t_user_upload (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trans_id VARCHAR(50) UNIQUE NOT NULL,
    cloud_id VARCHAR(100) NOT NULL,
    pin VARCHAR(20) NOT NULL,
    name VARCHAR(100) NOT NULL,
    privilege VARCHAR(2),
    password VARCHAR(20),
    rfid VARCHAR(50),
    status VARCHAR(20) DEFAULT 'pending',
    status_code VARCHAR(2),
    error_message TEXT,
    sent_at DATETIME NOT NULL,
    callback_at DATETIME,
    created_by VARCHAR(50),
    INDEX idx_trans_id (trans_id),
    INDEX idx_cloud_id (cloud_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Status values:
-- 'pending' = menunggu callback dari mesin
-- 'success' = berhasil (status_code = 1)
-- 'failed' = gagal (status_code = 2)
-- 'timeout' = tidak ada callback > 5 menit
