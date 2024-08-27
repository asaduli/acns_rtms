ALTER TABLE `absent_record`
	CHANGE COLUMN `platoon_id` `squad_id` INT(11) NOT NULL AFTER `term_id`,
	DROP INDEX `platoon_id`,
	ADD INDEX `platoon_id` (`squad_id`) USING BTREE;


ALTER TABLE `company_inst_obsn_marking_lock`
	CHANGE COLUMN `company_id` `battery_id` INT(11) NOT NULL AFTER `term_id`,
	DROP INDEX `company_id`,
	ADD INDEX `company_id` (`battery_id`) USING BTREE;

ALTER TABLE `company_to_platoon`
	CHANGE COLUMN `company_id` `battery_id` INT(11) NOT NULL AFTER `center_id`,
	CHANGE COLUMN `platoon_id` `squad_id` INT(11) NOT NULL AFTER `battery_id`;

ALTER TABLE `coy_admin_jco_marking`
	CHANGE COLUMN `company_id` `battery_id` INT(11) NULL DEFAULT NULL AFTER `recruit_id`,
	DROP INDEX `coy_role_id`,
	ADD INDEX `coy_role_id` (`battery_id`) USING BTREE;

ALTER TABLE `coy_comd_marking`
	CHANGE COLUMN `company_id` `battery_id` INT(11) NULL DEFAULT NULL AFTER `instr_role_id`,
	DROP INDEX `coy_role_id`,
	ADD INDEX `coy_role_id` (`battery_id`) USING BTREE;

ALTER TABLE `coy_trg_coord_marking`
	CHANGE COLUMN `company_id` `battery_id` INT(11) NULL DEFAULT NULL AFTER `recruit_id`,
	DROP INDEX `coy_role_id`,
	ADD INDEX `coy_role_id` (`battery_id`) USING BTREE;

ALTER TABLE `coy_trg_incrg_marking`
	CHANGE COLUMN `company_id` `battery_id` INT(11) NULL DEFAULT NULL AFTER `recruit_id`,
	DROP INDEX `coy_role_id`,
	ADD INDEX `coy_role_id` (`battery_id`) USING BTREE;

ALTER TABLE `inst_obsn_marking`
	CHANGE COLUMN `company_id` `battery_id` INT(11) NULL DEFAULT NULL AFTER `recruit_id`,
	CHANGE COLUMN `platoon_id` `squad_id` INT(11) NULL DEFAULT NULL AFTER `battery_id`,
	CHANGE COLUMN `company_tier_id` `battery_tier_id` INT(11) NULL DEFAULT NULL AFTER `inst_id`,
	CHANGE COLUMN `platoon_tier_id` `squad_tier_id` INT(11) NULL DEFAULT NULL AFTER `battery_tier_id`,
	DROP INDEX `company_tier_id`,
	ADD INDEX `company_tier_id` (`battery_tier_id`) USING BTREE,
	DROP INDEX `platoon_tier_id`,
	ADD INDEX `platoon_tier_id` (`squad_tier_id`) USING BTREE;

ALTER TABLE `oic_marking`
	CHANGE COLUMN `platoon_id` `squad_id` INT(11) NOT NULL AFTER `center_id`,
	DROP INDEX `platoon_id`,
	ADD INDEX `platoon_id` (`squad_id`) USING BTREE;

ALTER TABLE `oic_marking_lock`
	CHANGE COLUMN `platoon_id` `squad_id` INT(11) NOT NULL AFTER `center_id`,
	DROP INDEX `platoon_id`,
	ADD INDEX `platoon_id` (`squad_id`) USING BTREE;

ALTER TABLE `platoon_inst_obsn_marking_lock`
	CHANGE COLUMN `platoon_id` `squad_id` INT(11) NOT NULL AFTER `term_id`,
	DROP INDEX `platoon_id`,
	ADD INDEX `platoon_id` (`squad_id`) USING BTREE;

ALTER TABLE `platoon_to_batch`
	CHANGE COLUMN `platoon_id` `squad_id` INT(11) NOT NULL AFTER `center_id`,
	DROP INDEX `platoon_id`,
	ADD INDEX `platoon_id` (`squad_id`) USING BTREE;

ALTER TABLE `pl_bmr_instr_marking`
	CHANGE COLUMN `platoon_id` `squad_id` INT(11) NULL DEFAULT NULL AFTER `recruit_id`,
	DROP INDEX `inst_type_id`,
	ADD INDEX `inst_type_id` (`squad_id`) USING BTREE;

ALTER TABLE `pl_cmdr_to_platoon`
	CHANGE COLUMN `platoon_id` `squad_id` INT(11) NOT NULL AFTER `pl_cmdr_id`,
	DROP INDEX `platoon_id`,
	ADD INDEX `platoon_id` (`squad_id`) USING BTREE;

ALTER TABLE `pl_drill_instr_marking`
	CHANGE COLUMN `platoon_id` `squad_id` INT(11) NULL DEFAULT NULL AFTER `recruit_id`,
	DROP INDEX `inst_type_id`,
	ADD INDEX `inst_type_id` (`squad_id`) USING BTREE;

ALTER TABLE `pl_pt_instr_marking`
	CHANGE COLUMN `platoon_id` `squad_id` INT(11) NULL DEFAULT NULL AFTER `recruit_id`,
	DROP INDEX `inst_type_id`,
	ADD INDEX `inst_type_id` (`squad_id`) USING BTREE;

ALTER TABLE `pl_tac_instr_marking`
	CHANGE COLUMN `platoon_id` `squad_id` INT(11) NULL DEFAULT NULL AFTER `recruit_id`,
	DROP INDEX `inst_type_id`,
	ADD INDEX `inst_type_id` (`squad_id`) USING BTREE;

ALTER TABLE `pl_wpn_instr_marking`
	CHANGE COLUMN `platoon_id` `squad_id` INT(11) NULL DEFAULT NULL AFTER `recruit_id`,
	DROP INDEX `inst_type_id`,
	ADD INDEX `inst_type_id` (`squad_id`) USING BTREE;

ALTER TABLE `rct_state`
	CHANGE COLUMN `platoon_id` `squad_id` INT(11) NULL DEFAULT NULL AFTER `center_id`,
	DROP INDEX `platoon_id`,
	ADD INDEX `platoon_id` (`squad_id`) USING BTREE;

ALTER TABLE `recruit_to_platoon`
	CHANGE COLUMN `platoon_id` `squad_id` INT(11) NOT NULL AFTER `term_id`,
	DROP INDEX `platoon_id`,
	ADD INDEX `platoon_id` (`squad_id`) USING BTREE;

RENAME TABLE `recruit_to_platoon` TO `recruit_to_squad`;
RENAME TABLE `platoon_wise_grading_system` TO `squad_wise_grading_system`;
RENAME TABLE `platoon_to_batch` TO `squad_to_batch`;
RENAME TABLE `platoon_inst_obsn_marking_lock` TO `squad_inst_obsn_marking_lock`;
RENAME TABLE `platoon` TO `squad`;
RENAME TABLE `company_to_platoon` TO `battery_to_squad`;
RENAME TABLE `company_inst_obsn_marking_lock` TO `battery_inst_obsn_marking_lock`;
RENAME TABLE `company` TO `battery`;

ALTER TABLE `cell_to_subject`
	CHANGE COLUMN `cell_id` `branch_id` INT(11) NOT NULL AFTER `batch_id`,
	DROP INDEX `cell_id`,
	ADD INDEX `cell_id` (`branch_id`) USING BTREE;

ALTER TABLE `event_marking_lock`
	CHANGE COLUMN `cell_id` `branch_id` INT(11) NOT NULL AFTER `event_id`,
	DROP INDEX `platoon_id`,
	ADD INDEX `platoon_id` (`branch_id`) USING BTREE;

ALTER TABLE `executor_to_cell`
	CHANGE COLUMN `cell_id` `branch_id` INT(11) NOT NULL AFTER `batch_id`,
	CHANGE COLUMN `cell_oic_id` `branch_oic_id` INT(11) NOT NULL AFTER `branch_id`,
	CHANGE COLUMN `cell_clk_id` `branch_clk_id` INT(11) NOT NULL AFTER `branch_oic_id`,
	DROP INDEX `cell_id`,
	ADD INDEX `cell_id` (`branch_id`) USING BTREE,
	DROP INDEX `cell_oic_id`,
	ADD INDEX `cell_oic_id` (`branch_oic_id`) USING BTREE,
	DROP INDEX `cell_clk_id`,
	ADD INDEX `cell_clk_id` (`branch_clk_id`) USING BTREE;

ALTER TABLE `marking`
	CHANGE COLUMN `cell_id` `branch_id` INT(11) NOT NULL AFTER `particular_id`,
	DROP INDEX `platoon_id`,
	ADD INDEX `platoon_id` (`branch_id`) USING BTREE;

ALTER TABLE `particular_marking_lock`
	CHANGE COLUMN `cell_id` `branch_id` INT(11) NOT NULL AFTER `particular_id`,
	DROP INDEX `platoon_id`,
	ADD INDEX `platoon_id` (`branch_id`) USING BTREE;

RENAME TABLE `cell_to_subject` TO `branch_to_subject`;
RENAME TABLE `executor_to_cell` TO `executor_to_branch`;
RENAME TABLE `training_cell` TO `branch`;
DROP TABLE IF EXISTS `absent_record`;
DROP TABLE IF EXISTS `battalion_appointment`;
DROP TABLE IF EXISTS `best_in_cultural_or_religious_competition`;
DROP TABLE IF EXISTS `best_player_in_competition_bonus`;
DROP TABLE IF EXISTS `bn_comd_observation_marking_lock`;
DROP TABLE IF EXISTS `bonus_category`;
DROP TABLE IF EXISTS `bonus_penalty_configuration`;
DROP TABLE IF EXISTS `bonus_penalty_marking`;
DROP TABLE IF EXISTS `bonus_penalty_marking_lock`;
DROP TABLE IF EXISTS `bonus_penalty_wt_distr`;
DROP TABLE IF EXISTS `bonus_wt_distr`;
DROP TABLE IF EXISTS `bru`;
DROP TABLE IF EXISTS `character_warning`;
DROP TABLE IF EXISTS `comdt_observation_marking_lock`;
DROP TABLE IF EXISTS `battery_inst_obsn_marking_lock`;
DROP TABLE IF EXISTS `covid_vaccine_dose`;
DROP TABLE IF EXISTS `coy_admin_jco_marking`;
DROP TABLE IF EXISTS `coy_comd_marking`;
DROP TABLE IF EXISTS `coy_trg_coord_marking`;
DROP TABLE IF EXISTS `coy_trg_incrg_marking`;
DROP TABLE IF EXISTS `dy_comdt_observation_marking_lock`;
DROP TABLE IF EXISTS `extra_drill`;
DROP TABLE IF EXISTS `first_in_test`;
DROP TABLE IF EXISTS `grading_system`;
DROP TABLE IF EXISTS `imprisonment`;
DROP TABLE IF EXISTS `instructors`;
DROP TABLE IF EXISTS `instructor_grade`;
DROP TABLE IF EXISTS `instructor_grade_mks`;
DROP TABLE IF EXISTS `instructor_parameters`;
DROP TABLE IF EXISTS `instructor_parameter_configuration`;
DROP TABLE IF EXISTS `instructor_to_batch`;
DROP TABLE IF EXISTS `instructor_trait`;
DROP TABLE IF EXISTS `instructor_trait_marking_lock`;
DROP TABLE IF EXISTS `instructor_trait_mks`;
DROP TABLE IF EXISTS `instr_trait_assmt_wt_setup`;
DROP TABLE IF EXISTS `outdoor_exercise_and_others_bonus`;
DROP TABLE IF EXISTS `participation_in_competition`;
DROP TABLE IF EXISTS `penalty_category`;
DROP TABLE IF EXISTS `squad_wise_grading_system`;
DROP TABLE IF EXISTS `pl_bmr_instr_marking`;
DROP TABLE IF EXISTS `pl_cmdr_to_squad`;
DROP TABLE IF EXISTS `pl_drill_instr_marking`;
DROP TABLE IF EXISTS `pl_pt_instr_marking`;
DROP TABLE IF EXISTS `pl_tac_instr_marking`;
DROP TABLE IF EXISTS `pl_wpn_instr_marking`;
DROP TABLE IF EXISTS `user_category`;
DROP TABLE IF EXISTS `penalty_wt_distr`;
ALTER TABLE `user_group` DROP COLUMN `category_id`;

DROP TABLE IF EXISTS `mutual_assessment_marking`;
DROP TABLE IF EXISTS`mutual_assessment_marking_lock`;
DROP TABLE IF EXISTS`mutual_assmt_wt_distr`;
DROP TABLE IF EXISTS`inst_obsn_marking`;
DROP TABLE IF EXISTS `center_to_batch`;
DROP TABLE IF EXISTS `user_group`;

CREATE TABLE IF NOT EXISTS `user_group` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `order` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

DELETE FROM `user_group`;
INSERT INTO `user_group` (`id`, `name`, `order`) VALUES
	(1, 'Observer', 1),
	(2, 'Super Administrator', 2),
	(3, 'CI', 3),
	(4, 'SI', 4),
	(5, 'Bty Comd', 5),
	(6, 'Rect OIC', 6),
	(7, 'Br OIC', 7),
	(8, 'Batch NCO/Sick NCO', 8);
ALTER TABLE `batches` ADD COLUMN `planned_rect` INT(11) NOT NULL AFTER `total_wt`;

ALTER TABLE `ci_to_batch`
	CHANGE COLUMN `ci_id` `rect_oic_id` INT(11) NOT NULL AFTER `batch_id`,
	DROP COLUMN `center_id`,
	DROP INDEX `ci_id`,
	ADD INDEX `ci_id` (`rect_oic_id`) USING BTREE;
RENAME TABLE `ci_to_batch` TO `rect_oic_to_batch`;
ALTER TABLE `executor_to_branch`
	DROP COLUMN `branch_clk_id`;
RENAME TABLE `executor_to_branch` TO `branch_to_batch`;

	ALTER TABLE `character_assmt_wt_distr`
	ADD COLUMN `mark` DECIMAL(10,2) NULL AFTER `character_assessment_id`;

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `group_id` int(10) NOT NULL DEFAULT 0,
  `center_id` int(11) DEFAULT NULL,
  `rank_id` int(11) DEFAULT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `personal_no` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `official_name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `photo` text DEFAULT NULL,
  `status` enum('1','2') NOT NULL COMMENT '''1''=''active'' , ''2''= ''inactive''',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `group_id` (`group_id`),
  KEY `center_id` (`center_id`),
  KEY `rank_id` (`rank_id`),
  KEY `appointment_id` (`appointment_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table acns_db.users: 10 rows
DELETE FROM `users`;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `group_id`, `center_id`, `rank_id`, `appointment_id`, `personal_no`, `full_name`, `official_name`, `username`, `password`, `email`, `phone`, `photo`, `status`, `remember_token`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 2, 1, 8, 34, '8760', 'Shafiur Rahman', 'Maj Shafiur', 'superadmin', '$2y$10$mGBaYk0wSi4ZOJI8s8bMj.gbTJhvrjVN2Z0FQVBEzM7W9dcEPpZ/m', NULL, '01769243448', '65e76c8ce3ae0_1.jpeg', '1', 'vWUwthz91LeJ4l7zVDpYSwQCHGUjEoq0YcL4DCIzYfn3qR9RAF0w5qDN4mgw', '2018-03-29 05:44:05', 3, '2024-04-17 12:16:02', 1),
	(2, 1, 1, 5, 7, '12315', 'Acns Observer', 'Observer', 'observer', '$2y$10$JjMGHrdShfHCKL5wtH7JV.mmIT7MywJhRdEMtdY7lvcaNn6DmarhS', NULL, NULL, '', '1', NULL, '2024-07-28 15:57:56', 1, '2024-07-28 15:57:56', 1),
	(3, 7, 1, 10, 21, '2154564', 'PT Branch OIC', 'PT OIC', 'ptbroic', '$2y$10$etuTR7gsHkwW7i28b4L5VO3OWzYD60kEWTZ2nPX/6.21azxxMbceG', NULL, NULL, '', '1', NULL, '2024-07-30 13:44:01', 1, '2024-07-30 13:44:01', 1),
	(4, 6, 1, 8, 21, '54253453', 'Rect OIC', 'Rect OIC', 'rectoic', '$2y$10$ZIq7c4OV423BqcPESKXXaOyCIwEj/oYUIwJz7YITy.nI.ICAlg6f2', NULL, NULL, '', '1', NULL, '2024-07-30 13:53:24', 1, '2024-07-30 13:53:24', 1),
	(5, 7, 1, 11, 21, '32121521', 'Drill Branch OIC', 'Drill Oic', 'drilloic', '$2y$10$kuGtK0/seM5pG76yz6YanOGr0jvvCAaydvfwaMNrE00yqh6tax6Cq', NULL, NULL, '', '1', NULL, '2024-07-31 13:58:33', 1, '2024-07-31 13:58:33', 1),
	(6, 7, 1, 11, 21, '5444455', 'Firing Branch Oic', 'Frining Oic', 'firingoic', '$2y$10$egRxs2hkRXaXWaSsldcj6u8WNiwSSB9UCd9vnPh8xScSo5HwUGntm', NULL, NULL, '', '1', NULL, '2024-07-31 14:07:52', 1, '2024-07-31 14:07:52', 1),
	(7, 7, 1, 10, 21, '565544584', 'Wpn Trg Branch Oic', 'Wpn Oic', 'wpntrgoic', '$2y$10$Basyo3pOhyFKzMcaOP4TeOzIpD8zjaLnLxwAJVNoFfxhTOyFapuh2', NULL, NULL, '', '1', NULL, '2024-07-31 14:11:20', 1, '2024-07-31 14:11:20', 1),
	(8, 7, 1, 11, 28, '564564564', 'TAC Branch Oic', 'Tac Oic', 'tacoic', '$2y$10$QS0MbRrOZTn/M/haIQ6GruzdkP60s/5uqbR93pxuSgWKtN99Dvgq.', NULL, NULL, '', '1', NULL, '2024-07-31 14:12:38', 1, '2024-07-31 14:12:38', 1),
	(9, 7, 1, 11, 21, '6455', 'GMT Branch Oic', 'GMT Oic', 'gmtoic', '$2y$10$njtOMMj9vA.o1OVVJoskVOpDsEkc5xFuvFcWX07hIjbFyJvH1HfCS', NULL, NULL, '', '1', NULL, '2024-07-31 14:29:00', 1, '2024-07-31 14:29:00', 1),
	(10, 7, 1, 11, 28, '251251', 'Education Branch Oic', 'Education Oic', 'educationoic', '$2y$10$4dltRbQL4lrtTK.AgNOnq.5InQLC5ZamA0MvNn6eaIEqshj6v/edC', NULL, NULL, '', '1', NULL, '2024-07-31 14:35:54', 1, '2024-07-31 14:35:54', 1);

DROP TABLE IF EXISTS `branch`;
CREATE TABLE IF NOT EXISTS `branch` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(100) NOT NULL,
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '"1"=>"Active", "2"=>"Inactive"',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

DELETE FROM `branch`;
INSERT INTO `branch` (`id`, `name`, `code`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'PT Branch', 'PT Br', 1, '1', '2023-10-30 06:09:42', 1, '2024-07-30 10:49:57', 1),
	(2, 'BMR Branch', 'BMR Branch', 6, '1', '2023-10-30 06:10:01', 1, '2024-08-01 14:00:38', 1),
	(3, 'Firing Branch', 'Firing Br', 3, '1', '2023-10-30 06:10:29', 1, '2024-07-30 10:51:27', 1),
	(4, 'Drill Branch', 'Drill Br', 2, '1', '2023-10-30 06:10:49', 1, '2024-07-30 10:50:19', 1),
	(5, 'Wpn Trg Branch', 'Wpn Trg Br', 4, '1', '2023-12-23 12:45:34', 1, '2024-07-30 10:51:45', 1),
	(6, 'Tac Branch', 'Tac Br', 5, '1', '2023-12-23 12:45:48', 1, '2024-07-30 10:57:13', 1),
	(7, 'Education Branch', 'Education Br', 8, '1', '2023-12-23 12:46:19', 1, '2024-07-30 10:58:11', 1),
	(9, 'GMT Branch', 'GMT Br', 7, '1', '2024-03-06 17:36:17', 1, '2024-07-30 10:57:39', 1);
DROP TABLE IF EXISTS `branch_to_batch`;
CREATE TABLE IF NOT EXISTS `branch_to_batch` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `branch_oic_id` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `cell_id` (`branch_id`) USING BTREE,
  KEY `cell_oic_id` (`branch_oic_id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Dumping data for table acns_db.branch_to_batch: ~6 rows (approximately)
DELETE FROM `branch_to_batch`;
INSERT INTO `branch_to_batch` (`id`, `batch_id`, `branch_id`, `branch_oic_id`, `updated_at`, `updated_by`) VALUES
	(44, 2, 1, 3, '2024-08-01 16:53:20', 1),
	(45, 2, 4, 5, '2024-08-01 16:53:20', 1),
	(46, 2, 3, 6, '2024-08-01 16:53:20', 1),
	(47, 2, 5, 7, '2024-08-01 16:53:20', 1),
	(48, 2, 6, 8, '2024-08-01 16:53:20', 1),
	(49, 2, 2, 9, '2024-08-01 16:53:20', 1);

-- Dumping structure for table acns_db.branch_to_subject
DROP TABLE IF EXISTS `branch_to_subject`;
CREATE TABLE IF NOT EXISTS `branch_to_subject` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `subject_id` (`subject_id`),
  KEY `cell_id` (`branch_id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Dumping data for table acns_db.branch_to_subject: ~12 rows (approximately)
DELETE FROM `branch_to_subject`;
INSERT INTO `branch_to_subject` (`id`, `batch_id`, `branch_id`, `subject_id`, `updated_at`, `updated_by`) VALUES
	(2, 1, 1, 1, '2024-03-07 18:41:21', 1),
	(3, 1, 2, 6, '2024-03-07 18:41:21', 1),
	(4, 1, 3, 3, '2024-03-07 18:41:21', 1),
	(5, 1, 4, 2, '2024-03-07 18:41:21', 1),
	(6, 1, 5, 4, '2024-03-07 18:41:21', 1),
	(7, 1, 6, 5, '2024-03-07 18:41:21', 1),
	(8, 1, 7, 7, '2024-03-07 18:41:21', 1),
	(9, 1, 8, 9, '2024-03-07 18:41:21', 1),
	(10, 1, 9, 8, '2024-03-07 18:41:21', 1),
	(12, 2, 1, 1, '2024-08-06 17:00:42', 1),
	(13, 2, 4, 2, '2024-08-06 17:00:42', 1),
	(14, 2, 3, 3, '2024-08-06 17:00:42', 1);

-- Dumping structure for table acns_db.character_assessment
DROP TABLE IF EXISTS `character_assessment`;
CREATE TABLE IF NOT EXISTS `character_assessment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `order` int(11) NOT NULL,
  `module_wise_obsn` enum('0','1') NOT NULL COMMENT '''1''=>No, ''2''=>''Yes''',
  `status` enum('1','2') NOT NULL COMMENT '''1''=>''Active'', ''2''=>''Inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Dumping data for table acns_db.character_assessment: ~10 rows (approximately)
DELETE FROM `character_assessment`;
INSERT INTO `character_assessment` (`id`, `name`, `order`, `module_wise_obsn`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(4, 'Mutual Assessment', 9, '0', '1', '2023-11-12 06:12:40', 1, '2024-07-30 10:03:09', 1),
	(5, 'Squad PT Instructor', 4, '1', '1', '2024-07-29 15:25:09', 1, '2024-07-30 09:57:24', 1),
	(6, 'Bty Comd', 1, '0', '1', '2024-07-30 09:55:32', 1, '2024-08-08 11:56:53', 1),
	(7, 'Bty Instructor JCO', 2, '0', '1', '2024-07-30 09:56:34', 1, '2024-08-08 11:57:00', 1),
	(8, 'Squad Comd', 3, '0', '1', '2024-07-30 09:57:12', 1, '2024-08-08 11:57:08', 1),
	(9, 'Squad Drill Instructor', 5, '1', '1', '2024-07-30 10:00:57', 1, '2024-07-30 10:00:57', 1),
	(10, 'Squad BMR Instructor', 6, '1', '1', '2024-07-30 10:01:29', 1, '2024-07-30 10:01:29', 1),
	(11, 'Squad Wpn Instructor', 7, '1', '1', '2024-07-30 10:02:16', 1, '2024-07-30 10:02:17', 1),
	(12, 'Squad TAC Instructor', 8, '1', '1', '2024-07-30 10:02:59', 1, '2024-07-30 10:03:09', 1),
	(13, 'Boxing', 10, '0', '1', '2024-07-30 10:07:02', 1, '2024-07-30 10:07:02', 1);

-- Dumping structure for table acns_db.character_assessment_to_br_oic
DROP TABLE IF EXISTS `character_assessment_to_br_oic`;
CREATE TABLE IF NOT EXISTS `character_assessment_to_br_oic` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `instr_role_id` int(11) NOT NULL,
  `branch_oic_id` int(11) NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `instr_role_id` (`instr_role_id`),
  KEY `br_oic_id` (`branch_oic_id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Dumping data for table acns_db.character_assessment_to_br_oic: ~2 rows (approximately)
DELETE FROM `character_assessment_to_br_oic`;
INSERT INTO `character_assessment_to_br_oic` (`id`, `batch_id`, `instr_role_id`, `branch_oic_id`, `updated_at`, `updated_by`) VALUES
	(3, 2, 11, 7, '2024-08-08 17:49:05', 1),
	(4, 2, 12, 8, '2024-08-08 17:49:05', 1);

-- Dumping structure for table acns_db.character_assmt_wt_distr
DROP TABLE IF EXISTS `character_assmt_wt_distr`;
CREATE TABLE IF NOT EXISTS `character_assmt_wt_distr` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `character_assessment_id` int(11) NOT NULL,
  `mark` decimal(10,2) DEFAULT NULL,
  `weight` decimal(10,6) DEFAULT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `character_assessment_d` (`character_assessment_id`),
  KEY `module_id` (`module_id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Dumping data for table acns_db.character_assmt_wt_distr: ~12 rows (approximately)
DELETE FROM `character_assmt_wt_distr`;
INSERT INTO `character_assmt_wt_distr` (`id`, `batch_id`, `module_id`, `character_assessment_id`, `mark`, `weight`, `updated_at`, `updated_by`) VALUES
	(1, 1, 14, 1, NULL, 8.000000, '2024-03-12 15:52:08', 1),
	(2, 1, 14, 4, NULL, 2.000000, '2024-03-12 15:52:08', 1),
	(3, 2, 14, 6, 100.00, 1.000000, '2024-08-13 11:03:06', 1),
	(4, 2, 14, 7, 100.00, 1.000000, '2024-08-13 11:03:06', 1),
	(5, 2, 14, 8, 100.00, 1.000000, '2024-08-13 11:03:06', 1),
	(6, 2, 14, 5, 100.00, 1.000000, '2024-08-13 11:03:06', 1),
	(7, 2, 14, 9, 100.00, 1.000000, '2024-08-13 11:03:06', 1),
	(8, 2, 14, 10, 100.00, 1.000000, '2024-08-13 11:03:06', 1),
	(9, 2, 14, 11, 100.00, 1.000000, '2024-08-13 11:03:06', 1),
	(10, 2, 14, 12, 100.00, 1.000000, '2024-08-13 11:03:06', 1),
	(11, 2, 14, 4, 100.00, 2.000000, '2024-08-13 11:03:06', 1),
	(12, 2, 14, 13, 100.00, 5.000000, '2024-08-13 11:03:06', 1);

-- Dumping structure for table acns_db.observation_marking
DROP TABLE IF EXISTS `observation_marking`;
CREATE TABLE IF NOT EXISTS `observation_marking` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `center_id` int(11) NOT NULL,
  `recruit_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `achieved_weight` decimal(10,6) DEFAULT NULL,
  `bn_comd_weight` decimal(10,6) DEFAULT NULL,
  `bn_comd_total_weight` decimal(10,6) DEFAULT NULL,
  `dy_comdt_weight` decimal(10,6) DEFAULT NULL,
  `dy_comdt_total_weight` decimal(10,6) DEFAULT NULL,
  `comdt_weight` decimal(10,6) DEFAULT NULL,
  `comdt_total_weight` decimal(10,6) DEFAULT NULL,
  `total_weight` decimal(10,6) DEFAULT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `center_id` (`center_id`),
  KEY `recruit_id` (`recruit_id`),
  KEY `term_id` (`term_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Dumping data for table acns_db.observation_marking: ~0 rows (approximately)
DELETE FROM `observation_marking`;

-- Dumping structure for table acns_db.observation_marking_pre
DROP TABLE IF EXISTS `observation_marking_pre`;
CREATE TABLE IF NOT EXISTS `observation_marking_pre` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `center_id` int(11) NOT NULL,
  `recruit_id` int(11) NOT NULL,
  `achieved_mark` decimal(10,6) DEFAULT NULL,
  `achieved_wt` decimal(10,6) DEFAULT NULL,
  `oic_sign` varchar(2) DEFAULT NULL,
  `oic_mark` decimal(10,6) DEFAULT NULL,
  `oic_weight` decimal(10,6) DEFAULT NULL,
  `oic_total_mark` decimal(10,6) DEFAULT NULL,
  `oic_total_weight` decimal(10,6) DEFAULT NULL,
  `ci_sign` varchar(2) DEFAULT NULL,
  `ci_mark` decimal(10,6) DEFAULT NULL,
  `ci_weight` decimal(10,6) DEFAULT NULL,
  `ci_total_mark` decimal(10,6) DEFAULT NULL,
  `ci_total_weight` decimal(10,6) DEFAULT NULL,
  `total_mark` decimal(10,6) DEFAULT NULL,
  `total_weight` decimal(10,6) DEFAULT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `center_id` (`center_id`),
  KEY `recruit_id` (`recruit_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=COMPACT;

-- Dumping data for table acns_db.observation_marking_pre: ~0 rows (approximately)
DELETE FROM `observation_marking_pre`;

-- Dumping structure for table acns_db.observation_wt_distr
DROP TABLE IF EXISTS `observation_wt_distr`;
CREATE TABLE IF NOT EXISTS `observation_wt_distr` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `observer_id` int(11) NOT NULL,
  `mark` decimal(10,6) DEFAULT NULL,
  `weight` decimal(10,6) DEFAULT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `module_id` (`module_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=COMPACT;

-- Dumping data for table acns_db.observation_wt_distr: ~3 rows (approximately)
DELETE FROM `observation_wt_distr`;
INSERT INTO `observation_wt_distr` (`id`, `batch_id`, `module_id`, `observer_id`, `mark`, `weight`, `updated_at`, `updated_by`) VALUES
	(1, 2, 16, 1, 100.000000, 1.000000, '2024-08-11 11:31:48', 1),
	(2, 2, 16, 2, 100.000000, 1.000000, '2024-08-11 11:31:48', 1),
	(3, 2, 16, 3, 100.000000, 1.000000, '2024-08-11 11:31:48', 1);

-- Dumping structure for table acns_db.observer
DROP TABLE IF EXISTS `observer`;
CREATE TABLE IF NOT EXISTS `observer` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(15) NOT NULL,
  `order` int(11) NOT NULL,
  `status` enum('0','1') NOT NULL COMMENT '''0''=>''Inactive'', ''1''=>''Active'',',
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Dumping data for table acns_db.observer: ~2 rows (approximately)
DELETE FROM `observer`;
INSERT INTO `observer` (`id`, `name`, `order`, `status`, `updated_at`, `updated_by`) VALUES
	(1, 'Rect Oic ', 1, '1', '2024-08-10 11:32:46', 1),
	(2, 'SI ', 2, '1', '2024-08-10 11:33:08', 1),
	(3, 'CI ', 3, '1', '2024-08-10 11:33:22', 1);

-- Dumping structure for table acns_db.rect_oic_to_batch
DROP TABLE IF EXISTS `rect_oic_to_batch`;
CREATE TABLE IF NOT EXISTS `rect_oic_to_batch` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `rect_oic_id` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `ci_id` (`rect_oic_id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=COMPACT;

-- Dumping data for table acns_db.rect_oic_to_batch: ~0 rows (approximately)
DELETE FROM `rect_oic_to_batch`;
INSERT INTO `rect_oic_to_batch` (`id`, `batch_id`, `rect_oic_id`, `updated_at`, `updated_by`) VALUES
	(1, 2, 4, '2024-07-30 15:44:08', 1);



DROP TABLE IF EXISTS `parade_state`;
DROP TABLE IF EXISTS `parade_state_parameters`;
CREATE TABLE IF NOT EXISTS `parade_state_parameters` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(100) NOT NULL,
  `type` enum('1','2') NOT NULL COMMENT '"1"=>"present", "2" => "absent"',
  `order` int(11) NOT NULL,
  `status` enum('0','1') NOT NULL COMMENT '"1"=>"Active", "0"=>"Inactive"',
  `created_at` datetime NOT NULL,
  `created_by` int(11) unsigned NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

DELETE FROM `parade_state_parameters`;
INSERT INTO `parade_state_parameters` (`id`, `name`, `code`, `type`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'On Parade', 'OP', '1', 1, '1', '2024-07-28 12:51:55', 1, '2024-07-28 13:00:10', 1),
	(2, 'PPGF', 'PPGF', '2', 2, '1', '2024-07-28 12:52:10', 1, '2024-07-28 13:08:05', 1),
	(3, 'CMH', 'CMH', '2', 3, '1', '2024-07-28 12:52:22', 1, '2024-07-28 12:52:22', 1),
	(4, 'AWOL/OSL', 'AWOL/OSL', '2', 4, '1', '2024-07-28 12:52:37', 1, '2024-07-28 12:52:37', 1),
	(5, 'COMD', 'COMD', '2', 5, '1', '2024-07-28 12:52:49', 1, '2024-07-28 12:52:49', 1),
	(6, 'LEAVE', 'LEAVE', '2', 6, '1', '2024-07-28 12:52:58', 1, '2024-07-28 12:52:58', 1),
	(7, 'TMC', 'TMC', '2', 7, '1', '2024-07-28 12:53:05', 1, '2024-07-28 12:53:05', 1),
	(8, 'ATTN B', 'ATTN B', '2', 8, '1', '2024-07-28 12:53:19', 1, '2024-07-28 12:53:19', 1),
	(9, 'ATTN C/LINE SICK', 'ATTN C/LINE SICK', '2', 9, '1', '2024-07-28 12:53:53', 1, '2024-07-28 13:00:19', 1);


RENAME TABLE `recruit_batch` TO `batches`;

DROP TABLE IF EXISTS `parade_state_parameter_to_batch`;
CREATE TABLE IF NOT EXISTS `parade_state_parameter_to_batch` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) unsigned NOT NULL,
  `parade_state_parameter_id` int(11) unsigned NOT NULL,
  `absent_period_count` int(11) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) unsigned NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

DELETE FROM `parade_state_parameter_to_batch`;
INSERT INTO `parade_state_parameter_to_batch` (`id`, `batch_id`, `parade_state_parameter_id`, `absent_period_count`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 1, 1, NULL, '2024-08-10 16:24:43', 1, '2024-08-10 17:16:04', 1),
	(2, 1, 2, 6, '2024-08-10 16:24:43', 1, '2024-08-10 17:16:04', 1),
	(3, 1, 3, 15, '2024-08-10 16:24:43', 1, '2024-08-10 17:16:04', 1),
	(4, 1, 4, 15, '2024-08-10 16:24:43', 1, '2024-08-10 17:16:04', 1),
	(5, 1, 5, 15, '2024-08-10 16:24:43', 1, '2024-08-10 17:16:04', 1),
	(6, 1, 6, 15, '2024-08-10 16:24:43', 1, '2024-08-10 17:16:04', 1),
	(10, 1, 8, 15, '2024-08-10 17:16:04', 1, '2024-08-10 17:16:04', 1),
	(11, 1, 9, 15, '2024-08-10 17:16:04', 1, '2024-08-10 17:16:04', 1);

ALTER TABLE `batches`
	ADD COLUMN `daily_period` INT(11) UNSIGNED NOT NULL AFTER `total_wt`;

UPDATE batches SET daily_period = 10;

DROP TABLE IF EXISTS `punishments`;
CREATE TABLE IF NOT EXISTS `punishments` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `order` int(11) unsigned NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '1' COMMENT ' ''0'' => ''inactive'', ''1'' => ''active''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) unsigned NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

DELETE FROM `punishments`;
INSERT INTO `punishments` (`id`, `name`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'Absent in Class (Per Day)', 1, '1', '2024-04-01 12:43:30', 1, '2024-04-01 12:43:32', 1),
	(2, 'Imprisonment (Per Day)', 2, '1', '2024-04-01 12:46:49', 1, '2024-04-01 12:46:50', 1),
	(3, 'Character Warning (Per Incident)', 3, '1', '2024-04-01 12:48:57', 1, '2024-04-01 12:48:58', 1),
	(4, 'Extra Drill (Per Day)', 4, '1', '2024-04-01 12:49:32', 1, '2024-08-11 16:54:48', 1);

DROP TABLE IF EXISTS `recruit_to_punishment`;
CREATE TABLE IF NOT EXISTS `recruit_to_punishment` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `recruit_id` int(11) unsigned NOT NULL,
  `date` date NOT NULL,
  `punishment_id` int(11) unsigned NOT NULL,
  `remarks` varchar(255) NOT NULL,
  `created_by` int(11) unsigned NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_by` int(11) unsigned NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `recruit_id` (`recruit_id`),
  KEY `punishment_id` (`punishment_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  CONSTRAINT `FK_recruit_to_punishment_punishments` FOREIGN KEY (`punishment_id`) REFERENCES `punishments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_recruit_to_punishment_recruit` FOREIGN KEY (`recruit_id`) REFERENCES `recruit` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

DELETE FROM `recruit_to_punishment`;
INSERT INTO `recruit_to_punishment` (`id`, `recruit_id`, `date`, `punishment_id`, `remarks`, `created_by`, `created_at`, `updated_by`, `updated_at`) VALUES
	(1, 1, '2024-08-15', 1, 'ok', 0, '0000-00-00 00:00:00', 0, '0000-00-00 00:00:00'),
	(2, 3, '2024-08-15', 1, 'ok', 0, '0000-00-00 00:00:00', 0, '0000-00-00 00:00:00'),
	(3, 3, '2024-08-14', 1, 'ok', 0, '0000-00-00 00:00:00', 0, '0000-00-00 00:00:00');


-- --------------------------------------------------------
-- Host:
-- Server version:               10.4.28-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             12.5.0.6677
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table observation_marking
DROP TABLE IF EXISTS `observation_marking`;
CREATE TABLE IF NOT EXISTS `observation_marking` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `recruit_id` int(11) NOT NULL,
  `observer_id` int(11) NOT NULL,
  `mark` decimal(10,6) DEFAULT NULL,
  `weight` decimal(10,6) DEFAULT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `recruit_id` (`recruit_id`),
  KEY `observer_id` (`observer_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4369 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table observation_marking_lock
DROP TABLE IF EXISTS `observation_marking_lock`;
CREATE TABLE IF NOT EXISTS `observation_marking_lock` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `observer_id` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL DEFAULT '1' COMMENT '1 = lock, 2 = unlock request',
  `unlock_message` text DEFAULT NULL,
  `locked_at` datetime NOT NULL,
  `locked_by` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `batch_id` (`batch_id`) USING BTREE,
  KEY `platoon_id` (`observer_id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=COMPACT;

-- Data exporting was unselected.

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
