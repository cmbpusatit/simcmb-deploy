-- Create table for other transaction types
CREATE TABLE IF NOT EXISTS data_struk_atm_other_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_proses VARCHAR(20),
    id_rowdata INT,
    cabang VARCHAR(50),
    nama_file VARCHAR(255),
    trace VARCHAR(20) DEFAULT '',
    urut VARCHAR(10) DEFAULT '',
    record VARCHAR(20) DEFAULT '',
    contact_bank VARCHAR(50) DEFAULT '',
    raw_text TEXT,
    created_by VARCHAR(50),
    created_date DATETIME,
    INDEX idx_id_proses (id_proses),
    INDEX idx_cabang (cabang),
    INDEX idx_trace (trace),
    INDEX idx_record (record)
);