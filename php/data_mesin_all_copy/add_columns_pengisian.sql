-- Add new columns for trace, urut, and contact_bank to pengisian table
ALTER TABLE data_struk_atm_pengisian 
ADD COLUMN trace VARCHAR(20) DEFAULT '' AFTER record,
ADD COLUMN urut VARCHAR(10) DEFAULT '' AFTER trace,
ADD COLUMN contact_bank VARCHAR(50) DEFAULT '' AFTER urut;