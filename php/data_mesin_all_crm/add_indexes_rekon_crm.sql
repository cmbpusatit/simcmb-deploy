-- ============================================================
-- Index untuk data_struk_atm_spv_report_cetak_rekon_crm_new.php
-- data_schedule_daily_v_2022 dan data_schedule_daily_return_cpc_v adalah VIEW
-- dari data_schedule_daily -> index dipasang di tabel aslinya.
-- ============================================================

-- cmb_bandung: belum ada composite (realisasi_tanggal, id_atm)
ALTER TABLE `cmb_bandung`.`data_schedule_daily`
    ADD INDEX IF NOT EXISTS `idx_realisasi_atm` (`realisasi_tanggal`, `id_atm`);

-- cmb_jaksel: belum ada composite (realisasi_tanggal, id_atm)
ALTER TABLE `cmb_jaksel`.`data_schedule_daily`
    ADD INDEX IF NOT EXISTS `idx_realisasi_atm` (`realisasi_tanggal`, `id_atm`);

-- cmb_jatinegara: sudah ada idx_realisasi_atm -> IF NOT EXISTS akan skip otomatis
ALTER TABLE `cmb_jatinegara`.`data_schedule_daily`
    ADD INDEX IF NOT EXISTS `idx_realisasi_atm` (`realisasi_tanggal`, `id_atm`);

-- cmb_medan: belum ada composite
ALTER TABLE `cmb_medan`.`data_schedule_daily`
    ADD INDEX IF NOT EXISTS `idx_realisasi_atm` (`realisasi_tanggal`, `id_atm`);

-- cmb_semarang: belum ada composite
ALTER TABLE `cmb_semarang`.`data_schedule_daily`
    ADD INDEX IF NOT EXISTS `idx_realisasi_atm` (`realisasi_tanggal`, `id_atm`);

-- cmb_surabaya: belum ada composite
ALTER TABLE `cmb_surabaya`.`data_schedule_daily`
    ADD INDEX IF NOT EXISTS `idx_realisasi_atm` (`realisasi_tanggal`, `id_atm`);

-- cmb_yogyakarta: belum ada composite
ALTER TABLE `cmb_yogyakarta`.`data_schedule_daily`
    ADD INDEX IF NOT EXISTS `idx_realisasi_atm` (`realisasi_tanggal`, `id_atm`);

-- ============================================================
-- cmb_admin2: semua sudah ada (idx_tanggal_atm, idx_id_proses,
-- idx_vendor_type_hdr, idx_tanggal_mesin) -> tidak perlu tambah
-- ============================================================
