-- Run these queries to identify the underlying base tables for views
-- Then add indexes to those base tables instead

SHOW CREATE VIEW data_schedule_daily_v_2022;
SHOW CREATE VIEW data_schedule_daily_return_cpc_v;

-- Alternative method to find base tables:
SELECT 
    TABLE_NAME,
    VIEW_DEFINITION 
FROM INFORMATION_SCHEMA.VIEWS 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME IN ('data_schedule_daily_v_2022', 'data_schedule_daily_return_cpc_v');

-- Once you identify the base tables (likely data_schedule_daily), add indexes like:
-- ALTER TABLE data_schedule_daily ADD INDEX idx_realisasi_atm (realisasi_tanggal, id_atm);
-- ALTER TABLE data_schedule_daily_return_cpc ADD INDEX idx_realisasi_atm (realisasi_tanggal, id_atm);