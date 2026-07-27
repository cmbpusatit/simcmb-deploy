-- Table untuk attendance log realtime
CREATE TABLE IF NOT EXISTS t_attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cloud_id VARCHAR(100) NOT NULL,
    sn VARCHAR(50),
    pin VARCHAR(20) NOT NULL,
    name VARCHAR(100),
    datetime DATETIME NOT NULL,
    status VARCHAR(10),
    state VARCHAR(10),
    created_at DATETIME NOT NULL,
    UNIQUE KEY unique_att (cloud_id, pin, datetime),
    INDEX idx_cloud_id (cloud_id),
    INDEX idx_pin (pin),
    INDEX idx_datetime (datetime),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Status values (Fingerspot standard):
-- 0 = Check In
-- 1 = Check Out
-- 2 = Break Out
-- 3 = Break In
-- 4 = Overtime In
-- 5 = Overtime Out

-- State values:
-- 0 = Password
-- 1 = Fingerprint
-- 2 = Card/RFID
-- 3 = Face
-- 4 = Vein
