-- Remove foreign key constraint and KODE_VENDOR column from master_nasabah_header
ALTER TABLE db_cit.master_nasabah_header DROP FOREIGN KEY master_nasabah_header_master_vendor_FK;
ALTER TABLE db_cit.master_nasabah_header DROP COLUMN KODE_VENDOR;

-- Create junction table for nasabah-vendor many-to-many relationship
CREATE TABLE IF NOT EXISTS db_cit.master_nasabah_vendor (
    ID int(11) NOT NULL AUTO_INCREMENT,
    ID_NASABAH int(11) NOT NULL,
    KODE_VENDOR varchar(100) NOT NULL,
    CREATED_BY varchar(100) DEFAULT NULL,
    CREATED_AT timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (ID),
    UNIQUE KEY unique_nasabah_vendor (ID_NASABAH, KODE_VENDOR),
    FOREIGN KEY (ID_NASABAH) REFERENCES master_nasabah_header(ID) ON DELETE CASCADE,
    FOREIGN KEY (KODE_VENDOR) REFERENCES master_vendor(KODE) ON DELETE CASCADE
);