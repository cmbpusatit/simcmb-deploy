CREATE TABLE `adm_config` (
	`id` INT(11) NOT NULL AUTO_INCREMENT,
	`modul` VARCHAR(100) NULL DEFAULT NULL,
	`tabel` VARCHAR(100) NULL DEFAULT NULL,
	`kolom` VARCHAR(100) NULL DEFAULT NULL,
	`table_combo` VARCHAR(100) NULL DEFAULT NULL,
	`kolom_combo_value` VARCHAR(100) NULL DEFAULT NULL,
	`kolom_combo_view` VARCHAR(100) NULL DEFAULT NULL,
	`kolom_combo_where` VARCHAR(100) NULL DEFAULT NULL,
	`filter` VARCHAR(100) NULL DEFAULT NULL,
	`onchange` VARCHAR(100) NULL DEFAULT NULL,
	`type_file` VARCHAR(100) NULL DEFAULT NULL,
	`remark` VARCHAR(50) NULL DEFAULT NULL,
	`created_by` VARCHAR(50) NULL DEFAULT NULL,
	`created_date` VARCHAR(50) NULL DEFAULT NULL,
	`updated_by` VARCHAR(50) NULL DEFAULT NULL,
	`updated_date` VARCHAR(50) NULL DEFAULT NULL,
	PRIMARY KEY (`id`),
	UNIQUE INDEX `modul_tabel_kolom` (`modul`, `tabel`, `kolom`)
)
COLLATE='latin1_swedish_ci'
ENGINE=MyISAM
AUTO_INCREMENT=43;

