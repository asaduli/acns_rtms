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

DROP TABLE IF EXISTS `bru`;
CREATE TABLE IF NOT EXISTS `bru` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

DELETE FROM `bru`;
INSERT INTO `bru` (`id`, `name`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'Rangpur', 1, '1', '2024-03-12 15:10:38', 11, '2024-03-12 15:10:39', 11),
	(2, 'Bogura', 2, '1', '2024-03-12 15:10:58', 11, '2024-03-12 15:10:59', 11),
	(3, 'Rajshahi', 3, '1', '2024-03-12 15:12:46', 11, '2024-03-12 15:12:47', 11),
	(4, 'Ghatail', 4, '1', '2024-03-12 15:13:18', 11, '2024-03-12 15:13:18', 11),
	(5, 'Jashore', 5, '1', '2024-03-12 15:13:36', 11, '2024-03-12 15:13:36', 11),
	(6, 'Khulna', 6, '1', '2024-03-12 15:14:03', 11, '2024-03-12 15:14:04', 11),
	(7, 'Cumilla', 7, '1', '2024-03-12 15:14:36', 11, '2024-03-12 15:14:37', 11),
	(8, 'Chattogram', 8, '1', '2024-03-12 15:15:02', 11, '2024-03-12 15:15:03', 11),
	(9, 'Dhaka', 9, '1', '2024-03-12 15:15:19', 11, '2024-03-12 15:15:19', 11);

DROP TABLE IF EXISTS `rec_skill`;
CREATE TABLE IF NOT EXISTS `rec_skill` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `order` int(11) NOT NULL,
  `type` enum('1','2') NOT NULL COMMENT '''1'' = sports, ''2'' = cultural/others',
  `status` enum('1','2') NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;

DELETE FROM `rec_skill`;

INSERT INTO `rec_skill` (`id`, `name`, `order`, `type`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'Squash', 10, '1', '1', '2019-07-21 15:29:04', 1, '2019-10-27 16:30:56', 1),
	(2, 'Wushu', 20, '1', '1', '2019-07-21 15:38:10', 1, '2019-10-27 16:30:56', 1),
	(4, 'Karate', 11, '1', '1', '2019-07-21 15:38:26', 1, '2019-10-27 16:30:56', 1),
	(5, 'Computer', 1, '2', '1', '2019-07-21 15:38:34', 1, '2023-03-10 15:11:34', 1),
	(6, 'Fanching', 12, '1', '1', '2019-07-21 15:38:41', 1, '2019-10-27 16:30:56', 1),
	(7, 'Resling', 13, '1', '1', '2019-07-21 15:38:50', 1, '2019-10-27 16:30:56', 1),
	(8, 'Swimmer', 14, '1', '1', '2019-07-21 15:39:00', 1, '2019-10-27 16:30:56', 1),
	(9, 'Wight Lifting', 15, '1', '1', '2019-07-21 15:39:11', 1, '2019-10-27 16:30:56', 1),
	(10, 'Cayclaing', 16, '1', '1', '2019-07-21 15:39:21', 1, '2019-10-27 16:30:56', 1),
	(11, 'Dance', 17, '2', '1', '0000-00-00 00:00:00', 0, '2019-10-27 16:30:56', 1),
	(12, 'Song', 18, '2', '1', '0000-00-00 00:00:00', 0, '2019-10-27 16:30:56', 1),
	(13, 'Badmenton', 19, '1', '1', '0000-00-00 00:00:00', 0, '2019-10-27 16:30:56', 0),
	(14, 'Driving', 2, '1', '1', '2019-10-27 16:25:39', 1, '2023-03-10 15:11:34', 1),
	(15, 'Technical/Diploma', 3, '1', '1', '2019-10-27 16:27:05', 1, '2019-10-27 16:27:24', 1),
	(16, 'Debate', 4, '2', '1', '2019-10-27 16:27:47', 1, '2019-10-27 16:27:59', 1),
	(17, 'Singer', 5, '2', '1', '2019-10-27 16:28:23', 1, '2019-10-27 16:28:23', 1),
	(18, 'Acting', 6, '2', '1', '2019-10-27 16:28:39', 1, '2019-10-27 16:28:39', 1),
	(19, 'Football', 7, '1', '1', '2019-10-27 16:30:00', 1, '2019-10-27 16:30:00', 1),
	(20, 'Volleyball', 8, '1', '1', '2019-10-27 16:30:32', 1, '2019-10-27 16:31:34', 1),
	(21, 'Basketball', 9, '1', '1', '2019-10-27 16:30:56', 1, '2019-10-27 16:30:56', 1),
	(22, 'Athlatic', 21, '1', '1', '2020-01-27 18:59:17', 1, '2020-01-27 18:59:17', 1),
	(23, 'Boxing', 22, '1', '1', '2020-01-27 19:23:23', 3, '2020-01-27 19:23:23', 3),
	(24, 'Taekwondo', 23, '1', '1', '2020-01-27 19:43:19', 3, '2020-01-27 19:43:19', 3);

DROP TABLE IF EXISTS `rec_special_skill`;
CREATE TABLE IF NOT EXISTS `rec_special_skill` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `recruit_id` int(11) NOT NULL,
  `rec_skill_id` int(11) NOT NULL,
  `award_inst` text DEFAULT NULL,
  `achievement` text DEFAULT NULL,
  `level` enum('1','2','3') DEFAULT NULL COMMENT '''1'' => district, ''2'' => division, ''3'' => national',
  `remarks` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

DELETE FROM `rec_special_skill`;

INSERT INTO `rec_special_skill` (`id`, `recruit_id`, `rec_skill_id`, `award_inst`, `achievement`, `level`, `remarks`, `created_at`, `updated_at`, `created_by`, `updated_by`) VALUES
	(1, 18, 5, NULL, NULL, NULL, NULL, '2024-03-07 02:43:34', '2024-03-07 02:43:34', 67, 67),
	(2, 18, 14, NULL, NULL, NULL, NULL, '2024-03-07 02:43:52', '2024-03-07 02:43:52', 67, 67),
	(3, 2, 5, NULL, NULL, NULL, NULL, '2024-03-07 02:44:54', '2024-03-07 02:44:54', 69, 69),
	(4, 18, 20, NULL, NULL, NULL, NULL, '2024-03-07 02:45:11', '2024-03-07 02:45:11', 67, 67),
	(5, 18, 19, NULL, NULL, NULL, NULL, '2024-03-07 02:45:22', '2024-03-07 02:45:22', 67, 67),
	(6, 35, 19, NULL, NULL, NULL, NULL, '2024-03-07 02:51:27', '2024-03-07 02:51:27', 70, 70),
	(7, 1, 13, NULL, NULL, NULL, NULL, '2024-03-07 02:56:02', '2024-03-07 02:56:02', 71, 71),
	(8, 23, 20, NULL, NULL, NULL, NULL, '2024-03-07 03:32:21', '2024-03-07 03:32:21', 67, 67),
	(9, 5, 19, NULL, NULL, NULL, NULL, '2024-03-11 14:42:55', '2024-03-11 14:42:55', 71, 71),
	(10, 38, 5, NULL, NULL, NULL, NULL, '2024-03-11 23:06:32', '2024-03-11 23:06:32', 1, 1),
	(11, 39, 5, NULL, NULL, NULL, NULL, '2024-03-12 03:24:18', '2024-03-12 03:24:18', 71, 71),
	(12, 40, 22, NULL, NULL, NULL, NULL, '2024-03-12 15:36:13', '2024-03-12 15:36:13', 67, 67),
	(13, 40, 19, NULL, NULL, NULL, NULL, '2024-03-12 15:36:38', '2024-03-12 15:36:38', 67, 67),
	(14, 40, 20, NULL, NULL, NULL, NULL, '2024-03-12 15:36:46', '2024-03-12 15:36:46', 67, 67),
	(15, 40, 17, NULL, NULL, NULL, NULL, '2024-03-12 15:37:05', '2024-03-12 15:37:05', 67, 67),
	(16, 43, 14, NULL, NULL, NULL, NULL, '2024-03-12 16:05:34', '2024-03-12 16:05:34', 66, 66),
	(17, 44, 19, NULL, NULL, NULL, NULL, '2024-03-12 16:09:20', '2024-03-12 16:09:20', 71, 71),
	(18, 3, 5, NULL, NULL, NULL, NULL, '2024-03-12 16:28:56', '2024-03-12 16:28:56', 66, 66),
	(20, 55, 19, NULL, NULL, NULL, NULL, '2024-03-12 17:20:14', '2024-03-12 17:20:14', 71, 71),
	(21, 58, 19, NULL, NULL, NULL, NULL, '2024-03-12 17:31:46', '2024-03-12 17:31:46', 70, 70),
	(22, 63, 5, NULL, NULL, NULL, NULL, '2024-03-12 17:58:04', '2024-03-12 17:58:04', 71, 71),
	(23, 65, 19, NULL, NULL, NULL, NULL, '2024-03-12 18:04:53', '2024-03-18 22:32:42', 70, 70),
	(24, 67, 14, NULL, NULL, NULL, NULL, '2024-03-12 18:09:01', '2024-03-12 18:09:01', 66, 66),
	(25, 67, 5, NULL, NULL, NULL, NULL, '2024-03-12 18:09:09', '2024-03-12 18:09:09', 66, 66),
	(26, 78, 20, NULL, NULL, NULL, NULL, '2024-03-12 18:48:32', '2024-03-12 18:48:32', 70, 70),
	(27, 78, 21, NULL, NULL, NULL, NULL, '2024-03-12 18:48:42', '2024-03-12 18:48:42', 70, 70),
	(28, 78, 13, NULL, NULL, NULL, NULL, '2024-03-12 18:48:59', '2024-03-12 18:48:59', 70, 70),
	(29, 83, 19, NULL, NULL, NULL, NULL, '2024-03-12 19:36:49', '2024-03-12 19:36:49', 69, 69),
	(30, 83, 20, NULL, NULL, NULL, NULL, '2024-03-12 19:37:00', '2024-03-12 19:37:00', 69, 69),
	(31, 84, 5, NULL, NULL, NULL, NULL, '2024-03-12 19:44:40', '2024-03-12 19:44:40', 66, 66),
	(32, 86, 19, NULL, NULL, NULL, NULL, '2024-03-12 19:48:01', '2024-03-12 19:48:01', 70, 70),
	(33, 88, 5, NULL, NULL, NULL, NULL, '2024-03-12 19:58:36', '2024-03-12 19:58:36', 66, 66),
	(34, 90, 5, NULL, NULL, NULL, NULL, '2024-03-12 20:02:26', '2024-03-12 20:02:26', 67, 67),
	(35, 89, 5, NULL, NULL, NULL, NULL, '2024-03-12 20:02:44', '2024-03-12 20:02:44', 69, 69),
	(36, 89, 19, NULL, NULL, NULL, NULL, '2024-03-12 20:03:04', '2024-03-12 20:03:04', 69, 69),
	(37, 91, 19, NULL, NULL, NULL, NULL, '2024-03-12 20:06:59', '2024-03-12 20:06:59', 70, 70),
	(38, 91, 20, NULL, NULL, NULL, NULL, '2024-03-12 20:07:09', '2024-03-12 20:07:09', 70, 70),
	(39, 91, 8, NULL, NULL, NULL, NULL, '2024-03-12 20:07:43', '2024-03-12 20:07:43', 70, 70),
	(40, 91, 13, NULL, NULL, NULL, NULL, '2024-03-12 20:07:57', '2024-03-12 20:07:57', 70, 70),
	(42, 95, 18, NULL, NULL, NULL, NULL, '2024-03-12 20:22:35', '2024-03-12 20:22:35', 70, 70),
	(43, 99, 19, NULL, NULL, NULL, NULL, '2024-03-12 20:38:32', '2024-03-12 20:38:32', 67, 67),
	(44, 99, 20, NULL, NULL, NULL, NULL, '2024-03-12 20:38:44', '2024-03-12 20:38:44', 67, 67),
	(46, 105, 20, NULL, NULL, NULL, NULL, '2024-03-12 21:07:24', '2024-03-12 21:07:24', 67, 67),
	(47, 107, 24, NULL, NULL, NULL, NULL, '2024-03-12 21:10:24', '2024-03-12 21:10:24', 70, 70),
	(48, 107, 23, NULL, NULL, NULL, NULL, '2024-03-12 21:10:34', '2024-03-12 21:10:34', 70, 70),
	(49, 110, 20, NULL, NULL, NULL, NULL, '2024-03-12 21:26:52', '2024-03-12 21:26:52', 70, 70),
	(50, 111, 19, NULL, NULL, NULL, NULL, '2024-03-13 02:03:15', '2024-03-13 02:03:15', 71, 71),
	(52, 117, 19, NULL, NULL, NULL, NULL, '2024-03-13 03:18:43', '2024-03-13 03:18:43', 71, 71),
	(53, 119, 20, NULL, NULL, NULL, NULL, '2024-03-13 14:52:33', '2024-03-13 14:52:33', 71, 71),
	(54, 120, 19, NULL, NULL, NULL, NULL, '2024-03-13 15:07:42', '2024-03-13 15:07:42', 71, 71),
	(55, 123, 19, NULL, NULL, NULL, NULL, '2024-03-13 15:16:41', '2024-03-13 15:16:41', 71, 71),
	(56, 137, 20, NULL, NULL, NULL, NULL, '2024-03-13 16:09:25', '2024-03-13 16:09:25', 69, 69),
	(57, 143, 5, NULL, NULL, NULL, NULL, '2024-03-13 16:24:16', '2024-03-13 16:24:16', 67, 67),
	(58, 143, 20, NULL, NULL, NULL, NULL, '2024-03-13 16:34:25', '2024-03-13 16:34:25', 67, 67),
	(59, 143, 8, NULL, NULL, NULL, NULL, '2024-03-13 16:34:37', '2024-03-13 16:34:37', 67, 67),
	(60, 147, 20, NULL, NULL, NULL, NULL, '2024-03-13 16:43:51', '2024-03-13 16:43:51', 69, 69),
	(61, 152, 5, NULL, NULL, NULL, NULL, '2024-03-13 16:58:32', '2024-03-13 16:58:32', 69, 69),
	(62, 153, 20, NULL, NULL, NULL, NULL, '2024-03-13 17:00:15', '2024-03-13 17:00:15', 70, 70),
	(63, 155, 19, NULL, NULL, NULL, NULL, '2024-03-13 17:07:49', '2024-03-13 17:07:49', 71, 71),
	(64, 158, 19, NULL, NULL, NULL, NULL, '2024-03-13 17:15:55', '2024-03-13 17:15:55', 70, 70),
	(65, 159, 19, NULL, NULL, NULL, NULL, '2024-03-13 17:16:05', '2024-03-13 17:16:05', 69, 69),
	(67, 166, 5, NULL, NULL, NULL, NULL, '2024-03-13 17:35:38', '2024-03-13 17:35:38', 66, 66),
	(68, 170, 5, NULL, NULL, NULL, NULL, '2024-03-13 17:53:02', '2024-03-13 17:53:02', 67, 67),
	(72, 174, 14, NULL, NULL, NULL, NULL, '2024-03-13 18:07:14', '2024-03-13 18:07:14', 70, 70),
	(73, 174, 20, NULL, NULL, NULL, NULL, '2024-03-13 18:07:24', '2024-03-13 18:07:24', 70, 70),
	(74, 176, 5, NULL, NULL, NULL, NULL, '2024-03-13 18:15:17', '2024-03-13 18:15:17', 69, 69),
	(75, 178, 5, NULL, NULL, NULL, NULL, '2024-03-13 18:19:34', '2024-03-13 18:19:34', 67, 67),
	(76, 179, 5, NULL, NULL, NULL, NULL, '2024-03-13 18:19:37', '2024-03-13 18:19:37', 66, 66),
	(79, 185, 5, NULL, NULL, NULL, NULL, '2024-03-13 18:36:21', '2024-03-13 18:36:21', 70, 70),
	(80, 190, 5, NULL, NULL, NULL, NULL, '2024-03-13 18:43:34', '2024-03-13 18:43:34', 71, 71),
	(81, 195, 14, NULL, NULL, NULL, NULL, '2024-03-14 09:42:04', '2024-03-14 09:42:04', 66, 66),
	(82, 198, 19, NULL, NULL, NULL, NULL, '2024-03-14 09:56:34', '2024-03-14 09:56:34', 66, 66),
	(83, 199, 19, NULL, NULL, NULL, NULL, '2024-03-14 09:59:00', '2024-03-14 09:59:00', 69, 69),
	(85, 214, 19, NULL, NULL, NULL, NULL, '2024-03-14 10:49:13', '2024-03-14 10:49:13', 70, 70),
	(86, 216, 14, NULL, NULL, NULL, NULL, '2024-03-14 10:53:16', '2024-03-14 10:53:16', 67, 67),
	(87, 216, 19, NULL, NULL, NULL, NULL, '2024-03-14 10:53:23', '2024-03-14 10:53:23', 67, 67),
	(88, 218, 8, NULL, NULL, NULL, NULL, '2024-03-14 10:54:39', '2024-03-14 10:54:39', 66, 66),
	(89, 222, 15, NULL, NULL, NULL, NULL, '2024-03-14 11:07:13', '2024-03-14 11:07:13', 67, 67),
	(90, 225, 19, NULL, NULL, NULL, NULL, '2024-03-14 11:21:40', '2024-03-14 11:21:40', 69, 69),
	(91, 229, 19, NULL, NULL, NULL, NULL, '2024-03-14 11:28:54', '2024-03-14 11:28:54', 70, 70),
	(92, 231, 20, NULL, NULL, NULL, NULL, '2024-03-14 11:34:10', '2024-03-14 11:34:10', 66, 66),
	(93, 233, 8, NULL, NULL, NULL, NULL, '2024-03-14 11:35:56', '2024-03-14 11:35:56', 69, 69),
	(94, 234, 19, NULL, NULL, NULL, NULL, '2024-03-14 11:39:56', '2024-03-14 11:39:56', 71, 71),
	(95, 235, 8, NULL, NULL, NULL, NULL, '2024-03-14 11:42:30', '2024-03-14 11:42:30', 70, 70),
	(96, 243, 20, NULL, NULL, NULL, NULL, '2024-03-14 12:02:46', '2024-03-14 12:02:46', 66, 66),
	(97, 244, 19, NULL, NULL, NULL, NULL, '2024-03-14 12:05:34', '2024-03-14 12:05:34', 70, 70),
	(98, 244, 20, NULL, NULL, NULL, NULL, '2024-03-14 12:05:42', '2024-03-14 12:05:42', 70, 70),
	(99, 245, 19, NULL, NULL, NULL, NULL, '2024-03-14 12:07:57', '2024-03-14 12:07:57', 71, 71),
	(101, 255, 19, NULL, NULL, NULL, NULL, '2024-03-14 12:30:00', '2024-03-14 12:30:00', 70, 70),
	(102, 257, 19, NULL, NULL, NULL, NULL, '2024-03-14 12:35:20', '2024-03-14 12:35:20', 67, 67),
	(103, 257, 20, NULL, NULL, NULL, NULL, '2024-03-14 12:35:29', '2024-03-14 12:35:29', 67, 67),
	(104, 265, 19, NULL, NULL, NULL, NULL, '2024-03-14 12:53:01', '2024-03-14 12:53:01', 67, 67),
	(105, 265, 20, NULL, NULL, NULL, NULL, '2024-03-14 12:53:09', '2024-03-14 12:53:09', 67, 67),
	(106, 265, 8, NULL, NULL, NULL, NULL, '2024-03-14 12:53:27', '2024-03-14 12:53:27', 67, 67),
	(107, 266, 19, NULL, NULL, NULL, NULL, '2024-03-14 12:54:05', '2024-03-14 12:54:05', 70, 70),
	(108, 269, 20, NULL, NULL, NULL, NULL, '2024-03-14 13:05:45', '2024-03-14 13:05:45', 70, 70),
	(109, 270, 19, NULL, NULL, NULL, NULL, '2024-03-14 13:07:31', '2024-03-14 13:07:31', 67, 67),
	(110, 270, 8, NULL, NULL, NULL, NULL, '2024-03-14 13:07:40', '2024-03-14 13:07:40', 67, 67),
	(111, 275, 19, NULL, NULL, NULL, NULL, '2024-03-14 13:26:19', '2024-03-14 13:26:19', 70, 70),
	(112, 280, 19, NULL, NULL, NULL, NULL, '2024-03-14 13:37:04', '2024-03-14 13:37:04', 70, 70),
	(113, 281, 5, NULL, NULL, NULL, NULL, '2024-03-14 13:37:29', '2024-03-14 13:37:29', 67, 67),
	(114, 281, 19, NULL, NULL, NULL, NULL, '2024-03-14 13:37:40', '2024-03-14 13:37:40', 67, 67),
	(115, 281, 8, NULL, NULL, NULL, NULL, '2024-03-14 13:37:54', '2024-03-14 13:37:54', 67, 67),
	(116, 286, 21, NULL, NULL, NULL, NULL, '2024-03-14 13:47:56', '2024-03-14 13:47:56', 70, 70),
	(117, 289, 8, NULL, NULL, NULL, NULL, '2024-03-14 13:57:10', '2024-03-14 13:57:10', 67, 67),
	(118, 290, 5, NULL, NULL, NULL, NULL, '2024-03-14 14:00:11', '2024-03-14 14:00:11', 69, 69),
	(119, 290, 8, NULL, NULL, NULL, NULL, '2024-03-14 14:00:20', '2024-03-14 14:00:20', 69, 69),
	(120, 292, 19, NULL, NULL, NULL, NULL, '2024-03-14 14:00:29', '2024-03-14 14:00:29', 70, 70),
	(121, 295, 8, NULL, NULL, NULL, NULL, '2024-03-14 14:08:07', '2024-03-14 14:08:07', 67, 67),
	(123, 299, 14, NULL, NULL, NULL, NULL, '2024-03-14 20:30:08', '2024-03-14 20:30:08', 69, 69),
	(124, 299, 22, NULL, NULL, NULL, NULL, '2024-03-14 20:30:21', '2024-03-14 20:30:21', 69, 69),
	(126, 307, 20, NULL, NULL, NULL, NULL, '2024-03-14 20:50:57', '2024-03-14 20:50:57', 70, 70),
	(127, 308, 20, NULL, NULL, NULL, NULL, '2024-03-14 20:52:25', '2024-03-14 20:52:25', 67, 67),
	(128, 308, 8, NULL, NULL, NULL, NULL, '2024-03-14 20:52:42', '2024-03-14 20:52:42', 67, 67),
	(129, 309, 19, NULL, NULL, NULL, NULL, '2024-03-14 20:59:36', '2024-03-14 20:59:36', 67, 67),
	(130, 311, 19, NULL, NULL, NULL, NULL, '2024-03-14 21:01:41', '2024-03-14 21:01:41', 70, 70),
	(131, 311, 20, NULL, NULL, NULL, NULL, '2024-03-14 21:01:48', '2024-03-14 21:01:48', 70, 70),
	(132, 29, 19, NULL, NULL, NULL, NULL, '2024-03-14 21:12:01', '2024-03-14 21:12:01', 69, 69),
	(133, 29, 8, NULL, NULL, NULL, NULL, '2024-03-14 21:12:10', '2024-03-14 21:12:10', 69, 69),
	(134, 314, 19, NULL, NULL, NULL, NULL, '2024-03-14 21:15:42', '2024-03-14 21:15:42', 67, 67),
	(135, 315, 8, NULL, NULL, NULL, NULL, '2024-03-14 21:17:46', '2024-03-14 21:17:46', 67, 67),
	(136, 316, 20, NULL, NULL, NULL, NULL, '2024-03-14 21:18:48', '2024-03-14 21:18:48', 70, 70),
	(137, 317, 19, NULL, NULL, NULL, NULL, '2024-03-14 21:28:06', '2024-03-14 21:28:06', 69, 69),
	(138, 318, 19, NULL, NULL, NULL, NULL, '2024-03-14 21:28:29', '2024-03-14 21:28:29', 70, 70),
	(139, 319, 19, NULL, NULL, NULL, NULL, '2024-03-15 14:57:45', '2024-03-15 14:57:45', 67, 67),
	(140, 319, 17, NULL, NULL, NULL, NULL, '2024-03-15 14:57:57', '2024-03-15 14:57:57', 67, 67),
	(141, 322, 19, NULL, NULL, NULL, NULL, '2024-03-15 15:17:58', '2024-03-15 15:17:58', 71, 71),
	(142, 323, 19, NULL, NULL, NULL, NULL, '2024-03-15 15:20:08', '2024-03-15 15:20:08', 67, 67),
	(143, 326, 19, NULL, NULL, NULL, NULL, '2024-03-15 15:50:34', '2024-03-15 15:50:34', 67, 67),
	(144, 328, 19, NULL, NULL, NULL, NULL, '2024-03-15 15:57:39', '2024-03-15 15:57:39', 68, 68),
	(145, 331, 17, NULL, NULL, NULL, NULL, '2024-03-15 16:02:57', '2024-03-15 16:02:57', 67, 67),
	(146, 331, 11, NULL, NULL, NULL, NULL, '2024-03-15 16:03:05', '2024-03-15 16:03:05', 67, 67),
	(147, 8, 20, NULL, NULL, NULL, NULL, '2024-03-15 16:03:46', '2024-03-15 16:03:46', 70, 70),
	(148, 335, 20, NULL, NULL, NULL, NULL, '2024-03-15 16:14:19', '2024-03-15 16:14:19', 70, 70),
	(149, 339, 14, NULL, NULL, NULL, NULL, '2024-03-15 16:21:03', '2024-03-15 16:21:03', 67, 67),
	(150, 339, 19, NULL, NULL, NULL, NULL, '2024-03-15 16:21:16', '2024-03-15 16:21:16', 67, 67),
	(151, 339, 20, NULL, NULL, NULL, NULL, '2024-03-15 16:21:23', '2024-03-15 16:21:23', 67, 67),
	(152, 339, 8, NULL, NULL, NULL, NULL, '2024-03-15 16:21:32', '2024-03-15 16:21:32', 67, 67),
	(153, 340, 19, NULL, NULL, NULL, NULL, '2024-03-15 16:24:18', '2024-03-15 16:24:18', 70, 70),
	(154, 344, 17, NULL, NULL, NULL, NULL, '2024-03-15 16:32:48', '2024-03-15 16:32:48', 67, 67),
	(155, 344, 20, NULL, NULL, NULL, NULL, '2024-03-15 16:32:57', '2024-03-15 16:32:57', 67, 67),
	(156, 345, 19, NULL, NULL, NULL, NULL, '2024-03-15 16:33:17', '2024-03-15 16:33:17', 70, 70),
	(157, 345, 8, NULL, NULL, NULL, NULL, '2024-03-15 16:33:26', '2024-03-15 16:33:26', 70, 70),
	(158, 350, 19, NULL, NULL, NULL, NULL, '2024-03-15 16:43:31', '2024-03-15 16:43:31', 70, 70),
	(159, 351, 5, NULL, NULL, NULL, NULL, '2024-03-15 16:49:34', '2024-03-15 16:49:34', 66, 66),
	(160, 355, 15, NULL, NULL, NULL, NULL, '2024-03-15 16:54:06', '2024-03-15 16:54:06', 69, 69),
	(161, 355, 19, NULL, NULL, NULL, NULL, '2024-03-15 16:54:23', '2024-03-15 16:54:23', 69, 69),
	(162, 355, 13, NULL, NULL, NULL, NULL, '2024-03-15 16:54:38', '2024-03-15 16:54:38', 69, 69),
	(163, 362, 19, NULL, NULL, NULL, NULL, '2024-03-15 17:07:56', '2024-03-15 17:07:56', 70, 70),
	(164, 362, 20, NULL, NULL, NULL, NULL, '2024-03-15 17:08:03', '2024-03-15 17:08:03', 70, 70),
	(165, 364, 19, NULL, NULL, NULL, NULL, '2024-03-15 17:10:11', '2024-03-15 17:10:11', 67, 67),
	(166, 365, 20, NULL, NULL, NULL, NULL, '2024-03-15 17:13:23', '2024-03-15 17:13:23', 71, 71),
	(167, 369, 19, NULL, NULL, NULL, NULL, '2024-03-15 17:23:12', '2024-03-15 17:23:12', 67, 67),
	(168, 376, 19, NULL, NULL, NULL, NULL, '2024-03-15 17:37:22', '2024-03-15 17:37:22', 68, 68),
	(169, 381, 5, NULL, NULL, NULL, NULL, '2024-03-15 17:52:07', '2024-03-15 17:52:07', 67, 67),
	(170, 381, 14, NULL, NULL, NULL, NULL, '2024-03-15 17:52:17', '2024-03-15 17:52:17', 67, 67),
	(171, 381, 13, NULL, NULL, NULL, NULL, '2024-03-15 17:53:02', '2024-03-15 17:53:02', 67, 67),
	(172, 381, 19, NULL, NULL, NULL, NULL, '2024-03-15 17:53:13', '2024-03-15 17:53:13', 67, 67),
	(173, 384, 15, NULL, NULL, NULL, NULL, '2024-03-15 17:55:48', '2024-03-15 17:55:48', 67, 67),
	(174, 389, 5, NULL, NULL, NULL, NULL, '2024-03-15 18:11:57', '2024-03-15 18:11:57', 69, 69),
	(175, 392, 19, NULL, NULL, NULL, NULL, '2024-03-15 18:23:21', '2024-03-15 18:23:21', 69, 69),
	(176, 392, 22, NULL, NULL, NULL, NULL, '2024-03-15 18:23:36', '2024-03-15 18:23:36', 69, 69),
	(177, 393, 18, NULL, NULL, NULL, NULL, '2024-03-15 18:26:34', '2024-03-15 18:26:34', 70, 70),
	(178, 394, 20, NULL, NULL, NULL, NULL, '2024-03-15 18:46:57', '2024-03-15 18:46:57', 70, 70),
	(179, 396, 19, NULL, NULL, NULL, NULL, '2024-03-15 19:59:43', '2024-03-15 19:59:43', 70, 70),
	(180, 397, 20, NULL, NULL, NULL, NULL, '2024-03-15 20:09:19', '2024-03-15 20:09:19', 70, 70),
	(181, 398, 20, NULL, NULL, NULL, NULL, '2024-03-15 20:17:49', '2024-03-15 20:17:49', 70, 70),
	(182, 400, 19, NULL, NULL, NULL, NULL, '2024-03-15 20:36:12', '2024-03-15 20:36:12', 69, 69),
	(183, 402, 19, NULL, NULL, NULL, NULL, '2024-03-15 20:49:35', '2024-03-15 20:49:35', 69, 69),
	(184, 403, 19, NULL, NULL, NULL, NULL, '2024-03-15 20:53:18', '2024-03-15 20:53:18', 70, 70),
	(185, 404, 19, NULL, NULL, NULL, NULL, '2024-03-15 21:00:30', '2024-03-15 21:00:30', 69, 69),
	(186, 408, 12, NULL, NULL, NULL, NULL, '2024-03-15 21:25:44', '2024-03-15 21:25:44', 69, 69),
	(187, 410, 8, NULL, NULL, NULL, NULL, '2024-03-15 21:35:13', '2024-03-15 21:35:13', 70, 70),
	(188, 411, 19, NULL, NULL, NULL, NULL, '2024-03-15 21:35:52', '2024-03-15 21:35:52', 69, 69),
	(189, 412, 5, NULL, NULL, NULL, NULL, '2024-03-15 21:46:34', '2024-03-15 21:46:34', 69, 69),
	(190, 413, 14, NULL, NULL, NULL, NULL, '2024-03-15 21:58:51', '2024-03-15 21:58:51', 69, 69),
	(191, 413, 19, NULL, NULL, NULL, NULL, '2024-03-15 21:58:57', '2024-03-15 21:58:57', 69, 69),
	(192, 413, 8, NULL, NULL, NULL, NULL, '2024-03-15 21:59:04', '2024-03-15 21:59:04', 69, 69),
	(193, 415, 14, NULL, NULL, NULL, NULL, '2024-03-16 14:21:48', '2024-03-16 14:21:48', 68, 68),
	(194, 418, 13, NULL, NULL, NULL, NULL, '2024-03-16 14:35:26', '2024-03-16 14:35:26', 69, 69),
	(195, 422, 19, NULL, NULL, NULL, NULL, '2024-03-16 14:50:39', '2024-03-16 14:50:39', 70, 70),
	(196, 422, 20, NULL, NULL, NULL, NULL, '2024-03-16 14:50:46', '2024-03-16 14:50:46', 70, 70),
	(197, 423, 19, NULL, NULL, NULL, NULL, '2024-03-16 14:51:20', '2024-03-16 14:51:20', 67, 67),
	(198, 426, 8, NULL, NULL, NULL, NULL, '2024-03-16 14:56:18', '2024-03-16 14:56:18', 71, 71),
	(199, 431, 19, NULL, NULL, NULL, NULL, '2024-03-16 15:26:18', '2024-03-16 15:26:18', 70, 70),
	(200, 443, 14, NULL, NULL, NULL, NULL, '2024-03-16 15:36:21', '2024-03-16 15:36:21', 69, 69),
	(201, 447, 20, NULL, NULL, NULL, NULL, '2024-03-16 15:48:05', '2024-03-16 15:48:05', 67, 67),
	(202, 449, 19, NULL, NULL, NULL, NULL, '2024-03-16 15:50:50', '2024-03-16 15:50:50', 70, 70),
	(203, 448, 19, NULL, NULL, NULL, NULL, '2024-03-16 15:50:54', '2024-03-16 15:50:54', 69, 69),
	(204, 449, 13, NULL, NULL, NULL, NULL, '2024-03-16 15:51:08', '2024-03-16 15:51:08', 70, 70),
	(205, 454, 20, NULL, NULL, NULL, NULL, '2024-03-16 16:00:34', '2024-03-16 16:00:34', 69, 69),
	(206, 454, 8, NULL, NULL, NULL, NULL, '2024-03-16 16:00:41', '2024-03-16 16:00:41', 69, 69),
	(207, 454, 19, NULL, NULL, NULL, NULL, '2024-03-16 16:00:54', '2024-03-16 16:00:54', 69, 69),
	(208, 454, 22, NULL, NULL, NULL, NULL, '2024-03-16 16:01:06', '2024-03-16 16:01:06', 69, 69),
	(209, 457, 19, NULL, NULL, NULL, NULL, '2024-03-16 16:08:56', '2024-03-16 16:08:56', 67, 67),
	(210, 459, 15, NULL, NULL, NULL, NULL, '2024-03-16 16:11:29', '2024-03-16 16:11:29', 69, 69),
	(211, 453, 19, 'FOOTBALL', 'BANGLADESH CHAMPIONS LEAGUE (BCL)', NULL, NULL, '2024-03-16 16:17:59', '2024-03-16 16:18:53', 68, 68),
	(212, 461, 19, NULL, NULL, NULL, NULL, '2024-03-16 16:19:08', '2024-03-16 16:19:08', 67, 67),
	(213, 463, 19, NULL, NULL, NULL, NULL, '2024-03-16 16:21:31', '2024-03-16 16:21:31', 68, 68),
	(215, 477, 15, NULL, NULL, NULL, NULL, '2024-03-16 16:56:19', '2024-03-16 16:56:19', 69, 69),
	(216, 479, 5, NULL, NULL, NULL, NULL, '2024-03-16 17:02:23', '2024-03-16 17:02:23', 68, 68),
	(217, 482, 15, NULL, NULL, NULL, NULL, '2024-03-16 17:14:09', '2024-03-16 17:14:09', 69, 69),
	(218, 482, 18, NULL, NULL, NULL, NULL, '2024-03-16 17:14:19', '2024-03-16 17:14:19', 69, 69),
	(219, 482, 20, NULL, NULL, NULL, NULL, '2024-03-16 17:14:28', '2024-03-16 17:14:28', 69, 69),
	(220, 484, 20, NULL, NULL, NULL, NULL, '2024-03-16 17:15:37', '2024-03-16 17:15:37', 67, 67),
	(221, 485, 5, NULL, NULL, NULL, NULL, '2024-03-16 17:17:39', '2024-03-16 17:17:39', 70, 70),
	(222, 485, 19, NULL, NULL, NULL, NULL, '2024-03-16 17:17:49', '2024-03-16 17:17:49', 70, 70),
	(223, 490, 20, NULL, NULL, NULL, NULL, '2024-03-16 17:29:06', '2024-03-16 17:29:06', 69, 69),
	(224, 491, 20, NULL, NULL, NULL, NULL, '2024-03-16 17:30:48', '2024-03-16 17:30:48', 67, 67),
	(225, 493, 5, NULL, NULL, NULL, NULL, '2024-03-16 17:41:11', '2024-03-16 17:41:11', 71, 71),
	(226, 493, 13, NULL, NULL, NULL, NULL, '2024-03-16 17:42:06', '2024-03-16 17:42:06', 71, 71),
	(227, 495, 19, NULL, NULL, NULL, NULL, '2024-03-16 17:44:42', '2024-03-16 17:44:42', 69, 69),
	(228, 495, 8, NULL, NULL, NULL, NULL, '2024-03-16 17:44:51', '2024-03-16 17:44:51', 69, 69),
	(229, 497, 5, NULL, NULL, NULL, NULL, '2024-03-16 17:47:38', '2024-03-16 17:47:38', 66, 66),
	(230, 499, 19, NULL, NULL, NULL, NULL, '2024-03-16 17:55:09', '2024-03-16 17:55:09', 69, 69),
	(231, 499, 22, NULL, NULL, NULL, NULL, '2024-03-16 17:55:19', '2024-03-16 17:55:19', 69, 69),
	(232, 500, 5, NULL, NULL, NULL, NULL, '2024-03-16 17:56:25', '2024-03-16 17:56:25', 68, 68),
	(233, 507, 20, NULL, NULL, NULL, NULL, '2024-03-16 18:09:03', '2024-03-16 18:09:03', 69, 69),
	(235, 508, 19, NULL, NULL, NULL, NULL, '2024-03-16 18:09:47', '2024-03-16 18:09:47', 67, 67),
	(236, 510, 5, NULL, NULL, NULL, NULL, '2024-03-16 18:12:34', '2024-03-16 18:12:34', 66, 66),
	(237, 513, 14, NULL, NULL, NULL, NULL, '2024-03-16 18:20:57', '2024-03-16 18:20:57', 69, 69),
	(238, 514, 19, NULL, NULL, NULL, NULL, '2024-03-16 18:21:48', '2024-03-16 18:21:48', 71, 71),
	(239, 515, 5, NULL, NULL, NULL, NULL, '2024-03-16 18:23:10', '2024-03-16 18:23:10', 66, 66),
	(240, 517, 20, NULL, NULL, NULL, NULL, '2024-03-16 18:27:49', '2024-03-16 18:27:49', 70, 70),
	(241, 524, 19, NULL, NULL, NULL, NULL, '2024-03-16 18:42:13', '2024-03-16 18:42:13', 69, 69),
	(242, 524, 8, NULL, NULL, NULL, NULL, '2024-03-16 18:42:22', '2024-03-16 18:42:22', 69, 69),
	(243, 524, 22, NULL, NULL, NULL, NULL, '2024-03-16 18:42:30', '2024-03-16 18:42:30', 69, 69),
	(244, 526, 5, NULL, NULL, NULL, NULL, '2024-03-16 18:47:37', '2024-03-16 18:47:37', 71, 71),
	(245, 528, 20, NULL, NULL, NULL, NULL, '2024-03-16 18:53:53', '2024-03-16 18:53:53', 70, 70),
	(246, 531, 14, NULL, NULL, NULL, NULL, '2024-03-16 18:59:50', '2024-03-16 18:59:50', 68, 68),
	(247, 534, 5, NULL, NULL, NULL, NULL, '2024-03-16 19:07:46', '2024-03-16 19:07:46', 67, 67),
	(248, 534, 15, NULL, NULL, NULL, NULL, '2024-03-16 19:07:54', '2024-03-16 19:07:54', 67, 67),
	(249, 547, 5, NULL, NULL, NULL, NULL, '2024-03-16 19:37:52', '2024-03-16 19:37:52', 67, 67),
	(250, 547, 19, NULL, NULL, NULL, NULL, '2024-03-16 19:38:00', '2024-03-16 19:38:00', 67, 67),
	(251, 548, 19, NULL, NULL, NULL, NULL, '2024-03-16 19:38:27', '2024-03-16 19:38:27', 69, 69),
	(252, 551, 19, NULL, NULL, NULL, NULL, '2024-03-16 19:47:53', '2024-03-16 19:47:53', 69, 69),
	(253, 553, 8, NULL, NULL, NULL, NULL, '2024-03-16 19:52:59', '2024-03-16 19:52:59', 70, 70),
	(254, 554, 20, NULL, NULL, NULL, NULL, '2024-03-16 19:55:47', '2024-04-16 15:48:16', 71, 71),
	(255, 555, 5, NULL, NULL, NULL, NULL, '2024-03-16 19:57:00', '2024-03-16 19:57:00', 67, 67),
	(256, 555, 11, NULL, NULL, NULL, NULL, '2024-03-16 19:57:12', '2024-03-16 19:57:12', 67, 67),
	(257, 557, 5, NULL, NULL, NULL, NULL, '2024-03-16 20:03:56', '2024-03-16 20:03:56', 69, 69),
	(258, 559, 5, NULL, NULL, NULL, NULL, '2024-03-16 20:08:29', '2024-03-16 20:08:29', 67, 67),
	(259, 560, 5, NULL, NULL, NULL, NULL, '2024-03-16 20:09:08', '2024-03-16 20:09:08', 66, 66),
	(262, 568, 18, NULL, NULL, NULL, NULL, '2024-03-16 20:31:41', '2024-03-16 20:31:41', 69, 69),
	(264, 568, 8, NULL, NULL, NULL, NULL, '2024-03-16 20:31:58', '2024-03-16 20:31:58', 69, 69),
	(265, 562, 11, NULL, NULL, NULL, NULL, '2024-03-16 20:38:46', '2024-03-16 20:38:46', 69, 69),
	(266, 562, 8, NULL, NULL, NULL, NULL, '2024-03-16 20:39:09', '2024-03-16 20:39:09', 69, 69),
	(267, 562, 13, NULL, NULL, NULL, NULL, '2024-03-16 20:39:19', '2024-03-16 20:39:19', 69, 69),
	(268, 573, 20, NULL, NULL, NULL, NULL, '2024-03-16 20:44:22', '2024-03-16 20:44:22', 67, 67),
	(269, 36, 19, NULL, NULL, NULL, NULL, '2024-03-16 20:50:33', '2024-03-16 20:50:33', 70, 70),
	(270, 576, 19, NULL, NULL, NULL, NULL, '2024-03-16 20:56:40', '2024-03-16 20:56:40', 67, 67),
	(271, 576, 18, NULL, NULL, NULL, NULL, '2024-03-16 20:56:54', '2024-03-16 20:56:54', 67, 67),
	(272, 575, 18, NULL, NULL, NULL, NULL, '2024-03-16 20:57:16', '2024-03-16 20:57:16', 69, 69),
	(273, 577, 19, NULL, NULL, NULL, NULL, '2024-03-16 20:59:23', '2024-03-16 20:59:23', 70, 70),
	(275, 580, 13, NULL, NULL, NULL, NULL, '2024-03-16 21:15:18', '2024-03-16 21:15:18', 69, 69),
	(276, 582, 19, NULL, NULL, NULL, NULL, '2024-03-16 21:25:02', '2024-03-16 21:25:02', 69, 69),
	(278, 585, 5, NULL, NULL, NULL, NULL, '2024-03-16 21:37:15', '2024-03-16 21:37:15', 69, 69),
	(280, 588, 13, NULL, NULL, NULL, NULL, '2024-03-16 21:55:58', '2024-03-16 21:55:58', 69, 69),
	(282, 592, 14, NULL, NULL, NULL, NULL, '2024-03-16 22:07:20', '2024-03-16 22:07:20', 69, 69),
	(283, 592, 5, NULL, NULL, NULL, NULL, '2024-03-16 22:07:25', '2024-03-16 22:07:25', 69, 69),
	(284, 592, 19, NULL, NULL, NULL, NULL, '2024-03-16 22:07:31', '2024-03-16 22:07:31', 69, 69),
	(285, 592, 13, NULL, NULL, NULL, NULL, '2024-03-16 22:07:42', '2024-03-16 22:07:42', 69, 69),
	(286, 595, 20, NULL, NULL, NULL, NULL, '2024-03-16 22:18:35', '2024-03-16 22:18:35', 69, 69),
	(287, 597, 8, NULL, NULL, NULL, NULL, '2024-03-16 22:35:04', '2024-03-16 22:35:04', 70, 70),
	(288, 598, 19, NULL, NULL, NULL, NULL, '2024-03-16 22:47:03', '2024-03-16 22:47:03', 70, 70),
	(289, 607, 19, NULL, NULL, NULL, NULL, '2024-03-17 02:17:31', '2024-03-17 02:17:31', 71, 71),
	(290, 609, 19, NULL, NULL, NULL, NULL, '2024-03-17 02:32:21', '2024-03-17 02:32:21', 71, 71),
	(291, 612, 23, NULL, NULL, NULL, NULL, '2024-03-17 02:55:03', '2024-03-17 02:55:03', 71, 71),
	(292, 12, 19, NULL, NULL, NULL, NULL, '2024-03-17 03:05:07', '2024-03-17 03:05:07', 71, 71),
	(293, 622, 19, NULL, NULL, NULL, NULL, '2024-03-17 15:30:23', '2024-03-17 15:30:23', 70, 70),
	(294, 626, 19, NULL, NULL, NULL, NULL, '2024-03-17 15:42:58', '2024-03-17 15:42:58', 69, 69),
	(295, 626, 8, NULL, NULL, NULL, NULL, '2024-03-17 15:43:06', '2024-03-17 15:43:06', 69, 69),
	(296, 632, 19, NULL, NULL, NULL, NULL, '2024-03-17 15:56:33', '2024-03-17 15:56:33', 70, 70),
	(297, 634, 14, NULL, NULL, NULL, NULL, '2024-03-17 16:03:48', '2024-03-17 16:03:48', 69, 69),
	(298, 634, 19, NULL, NULL, NULL, NULL, '2024-03-17 16:03:54', '2024-03-17 16:03:54', 69, 69),
	(299, 634, 21, NULL, NULL, NULL, NULL, '2024-03-17 16:04:01', '2024-03-17 16:04:01', 69, 69),
	(300, 635, 19, NULL, NULL, NULL, NULL, '2024-03-17 16:05:39', '2024-03-17 16:05:39', 70, 70),
	(302, 640, 20, NULL, NULL, NULL, NULL, '2024-03-17 16:16:31', '2024-03-17 16:16:31', 70, 70),
	(303, 646, 19, NULL, NULL, NULL, NULL, '2024-03-17 16:34:21', '2024-03-17 16:34:21', 69, 69),
	(304, 646, 20, NULL, NULL, NULL, NULL, '2024-03-17 16:34:29', '2024-03-17 16:34:29', 69, 69),
	(305, 648, 19, NULL, NULL, NULL, NULL, '2024-03-17 16:37:56', '2024-03-17 16:37:56', 70, 70),
	(306, 648, 8, NULL, NULL, NULL, NULL, '2024-03-17 16:38:06', '2024-03-17 16:38:06', 70, 70),
	(307, 652, 19, NULL, NULL, NULL, NULL, '2024-03-17 16:49:38', '2024-03-17 16:49:38', 70, 70),
	(308, 652, 8, NULL, NULL, NULL, NULL, '2024-03-17 16:49:46', '2024-03-17 16:49:46', 70, 70),
	(309, 653, 5, NULL, NULL, NULL, NULL, '2024-03-17 16:50:12', '2024-03-17 16:50:12', 68, 68),
	(310, 654, 12, NULL, NULL, NULL, NULL, '2024-03-17 16:53:56', '2024-03-17 16:53:56', 69, 69),
	(311, 654, 19, NULL, NULL, NULL, NULL, '2024-03-17 16:54:06', '2024-03-17 16:54:06', 69, 69),
	(313, 656, 20, NULL, NULL, NULL, NULL, '2024-03-17 16:58:59', '2024-03-17 16:58:59', 70, 70),
	(314, 656, 8, NULL, NULL, NULL, NULL, '2024-03-17 16:59:07', '2024-03-17 16:59:07', 70, 70),
	(315, 660, 5, NULL, NULL, NULL, NULL, '2024-03-17 17:06:09', '2024-03-17 17:06:09', 70, 70),
	(316, 663, 5, NULL, NULL, NULL, NULL, '2024-03-17 17:14:05', '2024-03-17 17:14:05', 69, 69),
	(317, 663, 19, NULL, NULL, NULL, NULL, '2024-03-17 17:14:12', '2024-03-17 17:14:12', 69, 69),
	(318, 666, 19, NULL, NULL, NULL, NULL, '2024-03-17 17:20:50', '2024-03-17 17:20:50', 71, 71),
	(319, 668, 19, NULL, NULL, NULL, NULL, '2024-03-17 17:25:11', '2024-03-17 17:25:11', 69, 69),
	(320, 668, 20, NULL, NULL, NULL, NULL, '2024-03-17 17:25:17', '2024-03-17 17:25:17', 69, 69),
	(321, 668, 13, NULL, NULL, NULL, NULL, '2024-03-17 17:25:25', '2024-03-17 17:25:25', 69, 69),
	(322, 673, 20, NULL, NULL, NULL, NULL, '2024-03-17 17:35:37', '2024-03-17 17:35:37', 70, 70),
	(323, 675, 15, NULL, NULL, NULL, NULL, '2024-03-17 17:37:27', '2024-03-17 17:37:27', 69, 69),
	(324, 675, 19, NULL, NULL, NULL, NULL, '2024-03-17 17:37:40', '2024-03-17 17:37:40', 69, 69),
	(325, 678, 20, NULL, NULL, NULL, NULL, '2024-03-17 17:43:48', '2024-03-17 17:43:48', 70, 70),
	(326, 685, 5, NULL, NULL, NULL, NULL, '2024-03-17 17:57:34', '2024-03-17 17:57:34', 69, 69),
	(327, 686, 19, NULL, NULL, NULL, NULL, '2024-03-17 18:00:50', '2024-03-17 18:00:50', 70, 70),
	(328, 687, 5, NULL, NULL, NULL, NULL, '2024-03-17 18:04:00', '2024-03-17 18:04:00', 66, 66),
	(329, 689, 5, NULL, NULL, NULL, NULL, '2024-03-17 18:05:13', '2024-03-17 18:05:13', 67, 67),
	(330, 689, 19, NULL, NULL, NULL, NULL, '2024-03-17 18:05:21', '2024-03-17 18:05:21', 67, 67),
	(331, 690, 14, NULL, NULL, NULL, NULL, '2024-03-17 18:06:32', '2024-03-17 18:06:32', 68, 68),
	(332, 691, 19, NULL, NULL, NULL, NULL, '2024-03-17 18:10:18', '2024-03-17 18:10:18', 70, 70),
	(334, 695, 8, NULL, NULL, NULL, NULL, '2024-03-17 18:19:43', '2024-03-17 18:19:43', 70, 70),
	(335, 696, 15, NULL, NULL, NULL, NULL, '2024-03-17 18:20:20', '2024-03-17 18:20:20', 69, 69),
	(336, 696, 19, NULL, NULL, NULL, NULL, '2024-03-17 18:20:29', '2024-03-17 18:20:29', 69, 69),
	(337, 696, 8, NULL, NULL, NULL, NULL, '2024-03-17 18:20:35', '2024-03-17 18:20:35', 69, 69),
	(338, 697, 5, NULL, NULL, NULL, NULL, '2024-03-17 18:20:50', '2024-03-17 18:20:50', 68, 68),
	(339, 701, 14, NULL, NULL, NULL, NULL, '2024-03-17 18:30:25', '2024-03-17 18:30:25', 68, 68),
	(340, 703, 19, NULL, NULL, NULL, NULL, '2024-03-17 18:31:50', '2024-03-17 18:31:50', 69, 69),
	(341, 707, 19, NULL, NULL, NULL, NULL, '2024-03-17 18:38:52', '2024-03-17 18:38:52', 70, 70),
	(342, 713, 20, NULL, NULL, NULL, NULL, '2024-03-17 18:47:01', '2024-03-17 18:47:01', 67, 67),
	(343, 712, 5, NULL, NULL, NULL, NULL, '2024-03-17 18:56:06', '2024-03-17 18:56:06', 71, 71),
	(344, 715, 19, NULL, NULL, NULL, NULL, '2024-03-17 19:09:59', '2024-03-17 19:09:59', 71, 71),
	(345, 717, 19, NULL, NULL, NULL, NULL, '2024-03-17 19:32:07', '2024-03-17 19:32:07', 69, 69),
	(346, 719, 19, NULL, NULL, NULL, NULL, '2024-03-17 19:35:34', '2024-03-17 19:35:34', 67, 67),
	(347, 722, 5, NULL, NULL, NULL, NULL, '2024-03-17 19:44:02', '2024-03-17 19:44:02', 69, 69),
	(348, 722, 19, NULL, NULL, NULL, NULL, '2024-03-17 19:44:08', '2024-03-17 19:44:08', 69, 69),
	(349, 724, 5, NULL, NULL, NULL, NULL, '2024-03-17 19:48:25', '2024-03-17 19:48:25', 68, 68),
	(350, 724, 14, NULL, NULL, NULL, NULL, '2024-03-17 19:48:34', '2024-03-17 19:48:34', 68, 68),
	(351, 726, 5, NULL, NULL, NULL, NULL, '2024-03-17 19:49:35', '2024-03-17 19:49:35', 66, 66),
	(352, 728, 5, NULL, NULL, NULL, NULL, '2024-03-17 19:53:46', '2024-03-17 19:53:46', 67, 67),
	(353, 728, 16, NULL, NULL, NULL, NULL, '2024-03-17 19:53:52', '2024-03-17 19:53:52', 67, 67),
	(354, 728, 19, NULL, NULL, NULL, NULL, '2024-03-17 19:54:04', '2024-03-17 19:54:04', 67, 67),
	(355, 727, 5, NULL, NULL, NULL, NULL, '2024-03-17 19:54:26', '2024-03-17 19:54:26', 69, 69),
	(356, 727, 19, NULL, NULL, NULL, NULL, '2024-03-17 19:54:32', '2024-03-17 19:54:32', 69, 69),
	(357, 731, 14, NULL, NULL, NULL, NULL, '2024-03-17 19:59:33', '2024-03-17 19:59:33', 68, 68),
	(358, 732, 22, NULL, NULL, NULL, NULL, '2024-03-17 20:03:44', '2024-03-17 20:03:44', 69, 69),
	(359, 732, 13, NULL, NULL, NULL, NULL, '2024-03-17 20:03:53', '2024-03-17 20:03:53', 69, 69),
	(360, 733, 21, NULL, NULL, NULL, NULL, '2024-03-17 20:05:14', '2024-03-17 20:05:14', 67, 67),
	(361, 739, 20, NULL, NULL, NULL, NULL, '2024-03-17 20:17:27', '2024-03-17 20:17:27', 67, 67),
	(362, 740, 12, NULL, NULL, NULL, NULL, '2024-03-17 20:17:30', '2024-03-17 20:17:30', 69, 69),
	(363, 739, 8, NULL, NULL, NULL, NULL, '2024-03-17 20:17:35', '2024-03-17 20:17:35', 67, 67),
	(364, 740, 20, NULL, NULL, NULL, NULL, '2024-03-17 20:17:45', '2024-03-17 20:17:45', 69, 69),
	(365, 740, 13, NULL, NULL, NULL, NULL, '2024-03-17 20:17:53', '2024-03-17 20:17:53', 69, 69),
	(366, 741, 14, NULL, NULL, NULL, NULL, '2024-03-17 20:18:25', '2024-03-17 20:18:25', 68, 68),
	(367, 744, 19, NULL, NULL, NULL, NULL, '2024-03-17 20:27:17', '2024-03-17 20:27:17', 69, 69),
	(368, 744, 13, NULL, NULL, NULL, NULL, '2024-03-17 20:27:27', '2024-03-17 20:27:27', 69, 69),
	(369, 748, 19, NULL, NULL, NULL, NULL, '2024-03-17 20:39:01', '2024-03-17 20:39:01', 67, 67),
	(370, 752, 12, NULL, NULL, NULL, NULL, '2024-03-17 20:48:08', '2024-03-17 20:48:08', 69, 69),
	(371, 752, 20, NULL, NULL, NULL, NULL, '2024-03-17 20:48:16', '2024-03-17 20:48:16', 69, 69),
	(372, 755, 19, NULL, NULL, NULL, NULL, '2024-03-17 20:53:16', '2024-03-17 20:53:16', 67, 67),
	(373, 757, 19, NULL, NULL, NULL, NULL, '2024-03-17 20:57:19', '2024-03-17 20:57:19', 69, 69),
	(374, 759, 5, NULL, NULL, NULL, NULL, '2024-03-17 21:06:15', '2024-03-17 21:06:15', 69, 69),
	(375, 759, 19, NULL, NULL, NULL, NULL, '2024-03-17 21:06:38', '2024-03-17 21:06:38', 69, 69),
	(376, 759, 20, NULL, NULL, NULL, NULL, '2024-03-17 21:06:45', '2024-03-17 21:06:45', 69, 69),
	(377, 760, 5, NULL, NULL, NULL, NULL, '2024-03-17 21:07:00', '2024-03-17 21:07:00', 68, 68),
	(378, 762, 20, NULL, NULL, NULL, NULL, '2024-03-17 21:24:28', '2024-03-17 21:24:28', 67, 67),
	(379, 763, 17, NULL, NULL, NULL, NULL, '2024-03-17 21:28:44', '2024-03-17 21:28:44', 67, 67),
	(380, 31, 19, NULL, NULL, NULL, NULL, '2024-03-17 21:32:02', '2024-03-17 21:32:02', 69, 69),
	(381, 31, 20, NULL, NULL, NULL, NULL, '2024-03-17 21:32:08', '2024-03-17 21:32:08', 69, 69),
	(382, 765, 19, NULL, NULL, NULL, NULL, '2024-03-17 21:42:13', '2024-03-17 21:42:13', 67, 67),
	(383, 765, 20, NULL, NULL, NULL, NULL, '2024-03-17 21:42:21', '2024-03-17 21:42:21', 67, 67),
	(384, 764, 11, NULL, NULL, NULL, NULL, '2024-03-17 21:48:45', '2024-03-17 21:48:45', 67, 67),
	(385, 764, 20, NULL, NULL, NULL, NULL, '2024-03-17 21:48:58', '2024-03-17 21:48:58', 67, 67),
	(386, 768, 19, NULL, NULL, NULL, NULL, '2024-03-17 22:01:47', '2024-03-17 22:01:47', 69, 69),
	(387, 769, 13, NULL, NULL, NULL, NULL, '2024-03-17 22:10:35', '2024-03-17 22:10:35', 69, 69),
	(388, 772, 5, NULL, NULL, NULL, NULL, '2024-03-18 01:43:31', '2024-03-18 01:43:31', 71, 71),
	(389, 774, 20, NULL, NULL, NULL, NULL, '2024-03-18 02:17:38', '2024-03-18 02:17:38', 71, 71),
	(390, 782, 5, NULL, NULL, NULL, NULL, '2024-03-18 15:10:17', '2024-03-18 15:10:17', 66, 66),
	(391, 14, 5, NULL, NULL, NULL, NULL, '2024-03-18 15:12:39', '2024-03-18 15:12:39', 68, 68),
	(393, 795, 20, NULL, NULL, NULL, NULL, '2024-03-18 15:40:31', '2024-03-18 15:40:31', 70, 70),
	(394, 797, 20, NULL, NULL, NULL, NULL, '2024-03-18 15:43:07', '2024-03-18 15:43:07', 67, 67),
	(395, 799, 19, NULL, NULL, NULL, NULL, '2024-03-18 15:47:34', '2024-03-18 15:47:34', 68, 68),
	(396, 800, 20, NULL, NULL, NULL, NULL, '2024-03-18 15:50:07', '2024-03-18 15:50:07', 70, 70),
	(397, 803, 5, NULL, NULL, NULL, NULL, '2024-03-18 15:52:35', '2024-03-18 15:52:35', 67, 67),
	(398, 803, 19, NULL, NULL, NULL, NULL, '2024-03-18 15:52:42', '2024-03-18 15:52:42', 67, 67),
	(399, 802, 5, NULL, NULL, NULL, NULL, '2024-03-18 15:56:48', '2024-03-18 15:56:48', 69, 69),
	(401, 817, 19, NULL, NULL, NULL, NULL, '2024-03-18 16:36:04', '2024-03-18 16:36:04', 68, 68),
	(402, 820, 19, NULL, NULL, NULL, NULL, '2024-03-18 16:41:30', '2024-03-18 16:41:30', 71, 71),
	(403, 822, 19, NULL, NULL, NULL, NULL, '2024-03-18 16:43:54', '2024-03-18 16:43:54', 67, 67),
	(404, 827, 20, NULL, NULL, NULL, NULL, '2024-03-18 16:53:15', '2024-03-18 16:53:15', 70, 70),
	(406, 830, 5, NULL, NULL, NULL, NULL, '2024-03-18 16:57:50', '2024-03-18 16:57:50', 69, 69),
	(407, 830, 19, NULL, NULL, NULL, NULL, '2024-03-18 16:58:23', '2024-03-18 16:58:23', 69, 69),
	(408, 830, 8, NULL, NULL, NULL, NULL, '2024-03-18 16:58:32', '2024-03-18 16:58:32', 69, 69),
	(409, 832, 19, NULL, NULL, NULL, NULL, '2024-03-18 17:01:50', '2024-03-18 17:01:50', 67, 67),
	(410, 834, 19, NULL, NULL, NULL, NULL, '2024-03-18 17:05:34', '2024-03-18 17:05:34', 67, 67),
	(411, 834, 8, NULL, NULL, NULL, NULL, '2024-03-18 17:05:41', '2024-03-18 17:05:41', 67, 67),
	(412, 835, 14, NULL, NULL, NULL, NULL, '2024-03-18 17:07:14', '2024-03-18 17:07:14', 68, 68),
	(413, 840, 5, NULL, NULL, NULL, NULL, '2024-03-18 17:13:40', '2024-03-18 17:13:40', 69, 69),
	(414, 840, 20, NULL, NULL, NULL, NULL, '2024-03-18 17:13:58', '2024-03-18 17:13:58', 69, 69),
	(415, 841, 20, NULL, NULL, NULL, NULL, '2024-03-18 17:15:24', '2024-03-18 17:15:24', 67, 67),
	(416, 845, 22, NULL, NULL, NULL, NULL, '2024-03-18 17:18:45', '2024-04-15 15:11:13', 67, 67),
	(418, 848, 19, NULL, NULL, NULL, NULL, '2024-03-18 17:29:19', '2024-03-18 17:29:19', 67, 67),
	(419, 848, 21, NULL, NULL, NULL, NULL, '2024-03-18 17:29:30', '2024-03-18 17:29:30', 67, 67),
	(420, 850, 19, NULL, NULL, NULL, NULL, '2024-03-18 17:35:01', '2024-03-18 17:35:01', 69, 69),
	(421, 855, 19, NULL, NULL, NULL, NULL, '2024-03-18 17:39:56', '2024-03-18 17:39:56', 67, 67),
	(422, 855, 18, NULL, NULL, NULL, NULL, '2024-03-18 17:40:03', '2024-03-18 17:40:03', 67, 67),
	(423, 857, 20, NULL, NULL, NULL, NULL, '2024-03-18 17:42:18', '2024-03-18 17:42:18', 70, 70),
	(424, 858, 5, NULL, NULL, NULL, NULL, '2024-03-18 17:42:38', '2024-03-18 17:42:38', 68, 68),
	(425, 866, 19, NULL, NULL, NULL, NULL, '2024-03-18 17:58:15', '2024-03-18 17:58:15', 69, 69),
	(426, 867, 19, NULL, NULL, NULL, NULL, '2024-03-18 18:00:15', '2024-03-18 18:00:15', 68, 68),
	(427, 869, 14, NULL, NULL, NULL, NULL, '2024-03-18 18:01:05', '2024-03-18 18:01:05', 68, 68),
	(428, 876, 19, NULL, NULL, NULL, NULL, '2024-03-18 18:12:19', '2024-03-18 18:12:19', 67, 67),
	(430, 877, 15, NULL, NULL, NULL, NULL, '2024-03-18 18:12:36', '2024-03-18 18:12:36', 69, 69),
	(432, 32, 19, NULL, NULL, NULL, NULL, '2024-03-18 18:12:44', '2024-03-18 18:12:44', 67, 67),
	(433, 877, 19, NULL, NULL, NULL, NULL, '2024-03-18 18:12:52', '2024-03-18 18:12:52', 69, 69),
	(434, 877, 20, NULL, NULL, NULL, NULL, '2024-03-18 18:13:01', '2024-03-18 18:13:01', 69, 69),
	(435, 879, 19, NULL, NULL, NULL, NULL, '2024-03-18 18:23:40', '2024-03-18 18:23:40', 68, 68),
	(436, 880, 19, NULL, NULL, NULL, NULL, '2024-03-18 18:25:41', '2024-03-18 18:25:41', 70, 70),
	(437, 882, 5, NULL, NULL, NULL, NULL, '2024-03-18 18:28:10', '2024-03-18 18:28:10', 69, 69),
	(438, 882, 19, NULL, NULL, NULL, NULL, '2024-03-18 18:28:18', '2024-03-18 18:28:18', 69, 69),
	(439, 887, 14, NULL, NULL, NULL, NULL, '2024-03-18 18:34:11', '2024-03-18 18:34:11', 67, 67),
	(440, 886, 5, NULL, NULL, NULL, NULL, '2024-03-18 18:34:14', '2024-03-18 18:34:14', 67, 67),
	(441, 887, 19, NULL, NULL, NULL, NULL, '2024-03-18 18:34:18', '2024-03-18 18:34:18', 67, 67),
	(442, 888, 20, NULL, NULL, NULL, NULL, '2024-03-18 18:36:22', '2024-03-18 18:36:22', 68, 68),
	(443, 891, 5, NULL, NULL, NULL, NULL, '2024-03-18 18:39:08', '2024-03-18 18:39:08', 69, 69),
	(444, 889, 19, NULL, NULL, NULL, NULL, '2024-03-18 18:39:12', '2024-03-18 18:39:12', 70, 70),
	(446, 896, 19, NULL, NULL, NULL, NULL, '2024-03-18 18:47:31', '2024-03-18 18:47:31', 69, 69),
	(447, 897, 19, NULL, NULL, NULL, NULL, '2024-03-18 18:47:34', '2024-03-18 18:47:34', 68, 68),
	(448, 899, 5, NULL, NULL, NULL, NULL, '2024-03-18 18:50:20', '2024-03-18 18:50:20', 67, 67),
	(449, 900, 5, NULL, NULL, NULL, NULL, '2024-03-18 18:51:11', '2024-03-18 18:51:11', 71, 71),
	(450, 901, 20, NULL, NULL, NULL, NULL, '2024-03-18 18:53:09', '2024-03-18 18:53:09', 70, 70),
	(451, 902, 20, NULL, NULL, NULL, NULL, '2024-03-18 18:53:56', '2024-03-18 18:53:56', 67, 67),
	(452, 908, 5, NULL, NULL, NULL, NULL, '2024-03-18 19:03:11', '2024-03-18 19:03:11', 67, 67),
	(453, 911, 5, NULL, NULL, NULL, NULL, '2024-03-18 19:06:43', '2024-03-18 19:06:43', 68, 68),
	(454, 914, 14, NULL, NULL, NULL, NULL, '2024-03-18 19:12:27', '2024-03-18 19:12:27', 71, 71),
	(455, 918, 14, NULL, NULL, NULL, NULL, '2024-03-18 19:17:27', '2024-03-18 19:17:27', 67, 67),
	(456, 928, 5, NULL, NULL, NULL, NULL, '2024-03-18 19:32:42', '2024-03-18 19:32:42', 69, 69),
	(457, 928, 20, NULL, NULL, NULL, NULL, '2024-03-18 19:32:48', '2024-03-18 19:32:48', 69, 69),
	(458, 930, 19, NULL, NULL, NULL, NULL, '2024-03-18 19:34:50', '2024-03-18 19:34:50', 70, 70),
	(459, 931, 5, NULL, NULL, NULL, NULL, '2024-03-18 19:36:15', '2024-03-18 19:36:15', 67, 67),
	(460, 932, 8, 'national', NULL, NULL, NULL, '2024-03-18 19:36:45', '2024-03-18 19:36:45', 68, 68),
	(461, 936, 20, NULL, NULL, NULL, NULL, '2024-03-18 19:44:32', '2024-03-18 19:44:32', 69, 69),
	(462, 941, 19, NULL, NULL, NULL, NULL, '2024-03-18 19:51:52', '2024-03-18 19:51:52', 70, 70),
	(463, 941, 20, NULL, NULL, NULL, NULL, '2024-03-18 19:51:59', '2024-03-18 19:51:59', 70, 70),
	(464, 941, 8, NULL, NULL, NULL, NULL, '2024-03-18 19:52:09', '2024-03-18 19:52:09', 70, 70),
	(465, 942, 5, NULL, NULL, NULL, NULL, '2024-03-18 19:54:10', '2024-03-18 19:54:10', 71, 71),
	(466, 943, 19, NULL, NULL, NULL, NULL, '2024-03-18 19:54:36', '2024-03-18 19:54:36', 69, 69),
	(467, 945, 20, NULL, NULL, NULL, NULL, '2024-03-18 19:58:11', '2024-03-18 19:58:11', 68, 68),
	(468, 947, 8, NULL, NULL, NULL, NULL, '2024-03-18 19:59:38', '2024-03-18 19:59:38', 70, 70),
	(469, 17, 19, NULL, NULL, NULL, NULL, '2024-03-18 20:00:19', '2024-03-18 20:00:19', 68, 68),
	(470, 17, 8, NULL, NULL, NULL, NULL, '2024-03-18 20:00:30', '2024-03-18 20:00:30', 68, 68),
	(471, 948, 19, NULL, NULL, NULL, NULL, '2024-03-18 20:02:09', '2024-03-18 20:02:09', 67, 67),
	(472, 948, 8, NULL, NULL, NULL, NULL, '2024-03-18 20:02:18', '2024-03-18 20:02:18', 67, 67),
	(473, 950, 5, NULL, NULL, NULL, NULL, '2024-03-18 20:02:41', '2024-03-18 20:02:41', 71, 71),
	(474, 949, 20, NULL, NULL, NULL, NULL, '2024-03-18 20:02:41', '2024-03-18 20:02:41', 69, 69),
	(475, 953, 20, NULL, NULL, NULL, NULL, '2024-03-18 20:09:12', '2024-03-18 20:09:12', 70, 70),
	(476, 952, 19, NULL, NULL, NULL, NULL, '2024-03-18 20:09:21', '2024-03-18 20:09:21', 67, 67),
	(479, 955, 19, NULL, NULL, NULL, NULL, '2024-03-18 20:11:42', '2024-03-18 20:11:42', 69, 69),
	(480, 960, 19, NULL, NULL, NULL, NULL, '2024-03-18 20:20:02', '2024-03-18 20:20:02', 68, 68),
	(481, 961, 18, NULL, NULL, NULL, NULL, '2024-03-18 20:20:03', '2024-03-18 20:20:03', 69, 69),
	(482, 961, 11, NULL, NULL, NULL, NULL, '2024-03-18 20:20:10', '2024-03-18 20:20:10', 69, 69),
	(483, 961, 19, NULL, NULL, NULL, NULL, '2024-03-18 20:20:17', '2024-03-18 20:20:17', 69, 69),
	(484, 961, 20, NULL, NULL, NULL, NULL, '2024-03-18 20:20:22', '2024-03-18 20:20:22', 69, 69),
	(485, 964, 19, NULL, NULL, NULL, NULL, '2024-03-18 21:17:58', '2024-03-18 21:17:58', 67, 67),
	(486, 968, 22, NULL, NULL, NULL, NULL, '2024-03-18 21:20:27', '2024-03-18 21:20:27', 68, 68),
	(487, 969, 20, NULL, NULL, NULL, NULL, '2024-03-18 21:21:48', '2024-03-18 21:21:48', 69, 69),
	(488, 970, 19, NULL, NULL, NULL, NULL, '2024-03-18 21:22:39', '2024-03-18 21:22:39', 70, 70),
	(489, 972, 19, NULL, NULL, NULL, NULL, '2024-03-18 21:25:32', '2024-03-18 21:25:32', 67, 67),
	(490, 972, 21, NULL, NULL, NULL, NULL, '2024-03-18 21:25:41', '2024-03-18 21:25:41', 67, 67),
	(492, 977, 19, NULL, NULL, NULL, NULL, '2024-03-18 21:29:25', '2024-03-18 21:29:25', 70, 70),
	(493, 978, 5, NULL, NULL, NULL, NULL, '2024-03-18 21:31:57', '2024-03-18 21:31:57', 71, 71),
	(494, 979, 19, NULL, NULL, NULL, NULL, '2024-03-18 21:33:11', '2024-03-18 21:33:11', 68, 68),
	(495, 980, 22, NULL, NULL, NULL, NULL, '2024-03-18 21:33:25', '2024-03-18 21:33:25', 66, 66),
	(496, 981, 20, NULL, NULL, NULL, NULL, '2024-03-18 21:34:13', '2024-03-18 21:34:13', 69, 69),
	(497, 982, 5, NULL, NULL, NULL, NULL, '2024-03-18 21:34:18', '2024-03-18 21:34:18', 68, 68),
	(498, 983, 5, NULL, NULL, NULL, NULL, '2024-03-18 21:35:48', '2024-03-18 21:35:48', 67, 67),
	(499, 984, 18, NULL, NULL, NULL, NULL, '2024-03-18 21:35:52', '2024-03-18 21:35:52', 67, 67),
	(501, 984, 8, NULL, NULL, NULL, NULL, '2024-03-18 21:35:59', '2024-03-18 21:35:59', 67, 67),
	(502, 986, 19, NULL, NULL, NULL, NULL, '2024-03-18 21:37:50', '2024-03-18 21:37:50', 70, 70),
	(503, 986, 20, NULL, NULL, NULL, NULL, '2024-03-18 21:37:59', '2024-03-18 21:37:59', 70, 70),
	(504, 986, 8, NULL, NULL, NULL, NULL, '2024-03-18 21:38:09', '2024-03-18 21:38:09', 70, 70),
	(505, 989, 5, NULL, NULL, NULL, NULL, '2024-03-18 21:42:18', '2024-03-18 21:42:18', 71, 71),
	(506, 988, 23, NULL, NULL, NULL, NULL, '2024-03-18 21:43:17', '2024-04-15 16:55:41', 70, 68),
	(507, 992, 8, NULL, NULL, NULL, NULL, '2024-03-18 21:45:02', '2024-03-18 21:45:02', 69, 69),
	(508, 994, 8, NULL, NULL, NULL, NULL, '2024-03-18 21:47:02', '2024-03-18 21:47:02', 67, 67),
	(509, 995, 17, NULL, NULL, NULL, NULL, '2024-03-18 21:47:03', '2024-03-18 21:47:03', 67, 67),
	(510, 993, 5, NULL, NULL, NULL, NULL, '2024-03-18 21:49:03', '2024-03-18 21:49:03', 68, 68),
	(511, 998, 20, NULL, NULL, NULL, NULL, '2024-03-18 21:54:01', '2024-03-18 21:54:01', 70, 70),
	(512, 999, 5, NULL, NULL, NULL, NULL, '2024-03-18 21:54:08', '2024-03-18 21:54:08', 66, 66),
	(513, 1000, 19, NULL, NULL, NULL, NULL, '2024-03-18 21:54:44', '2024-03-18 21:54:44', 68, 68),
	(514, 1001, 19, NULL, NULL, NULL, NULL, '2024-03-18 21:55:13', '2024-03-18 21:55:13', 69, 69),
	(515, 1001, 20, NULL, NULL, NULL, NULL, '2024-03-18 21:55:20', '2024-03-18 21:55:20', 69, 69),
	(516, 1001, 8, NULL, NULL, NULL, NULL, '2024-03-18 21:55:27', '2024-03-18 21:55:27', 69, 69),
	(517, 1001, 17, NULL, NULL, NULL, NULL, '2024-03-18 21:55:35', '2024-03-18 21:55:35', 69, 69),
	(518, 1001, 11, NULL, NULL, NULL, NULL, '2024-03-18 21:55:42', '2024-03-18 21:55:42', 69, 69),
	(519, 1003, 20, NULL, NULL, NULL, NULL, '2024-03-18 22:01:37', '2024-03-18 22:01:37', 67, 67),
	(520, 1003, 8, NULL, NULL, NULL, NULL, '2024-03-18 22:01:46', '2024-03-18 22:01:46', 67, 67),
	(521, 1006, 5, NULL, NULL, NULL, NULL, '2024-03-18 22:02:40', '2024-03-18 22:02:40', 68, 68),
	(522, 1010, 19, NULL, NULL, NULL, NULL, '2024-03-18 22:06:29', '2024-03-18 22:06:29', 69, 69),
	(523, 1009, 20, NULL, NULL, NULL, NULL, '2024-03-18 22:07:07', '2024-03-18 22:07:07', 68, 68),
	(524, 49, 19, NULL, NULL, NULL, NULL, '2024-03-18 22:14:48', '2024-03-18 22:14:48', 70, 70),
	(525, 1016, 18, NULL, NULL, NULL, NULL, '2024-03-18 22:21:45', '2024-03-18 22:21:45', 69, 69),
	(527, 1016, 8, NULL, NULL, NULL, NULL, '2024-03-18 22:22:00', '2024-03-18 22:22:00', 69, 69),
	(528, 1018, 19, NULL, NULL, NULL, NULL, '2024-03-18 22:23:29', '2024-03-18 22:23:29', 68, 68),
	(530, 71, 19, NULL, NULL, NULL, NULL, '2024-03-18 22:37:34', '2024-03-18 22:37:34', 70, 70),
	(531, 188, 19, NULL, NULL, NULL, NULL, '2024-03-18 22:44:30', '2024-03-18 22:44:30', 67, 67),
	(532, 170, 19, NULL, NULL, NULL, NULL, '2024-03-18 23:02:51', '2024-03-18 23:02:51', 67, 67),
	(534, 74, 19, NULL, NULL, NULL, NULL, '2024-03-18 23:05:52', '2024-03-18 23:05:52', 67, 67),
	(535, 209, 5, NULL, NULL, NULL, NULL, '2024-03-18 23:15:38', '2024-03-18 23:15:38', 67, 67),
	(536, 1026, 19, NULL, NULL, NULL, NULL, '2024-03-23 15:17:50', '2024-03-23 15:17:50', 68, 68),
	(537, 1035, 19, NULL, NULL, NULL, NULL, '2024-03-23 15:44:53', '2024-03-23 15:44:53', 68, 68),
	(538, 1038, 5, NULL, NULL, NULL, NULL, '2024-03-23 15:50:24', '2024-03-23 15:50:24', 69, 69),
	(539, 1038, 18, NULL, NULL, NULL, NULL, '2024-03-23 15:50:31', '2024-03-23 15:50:31', 69, 69),
	(540, 1039, 15, NULL, NULL, NULL, NULL, '2024-03-23 15:51:27', '2024-03-23 15:51:27', 68, 68),
	(541, 1041, 19, NULL, NULL, NULL, NULL, '2024-03-23 15:59:02', '2024-03-23 15:59:02', 69, 69),
	(542, 1041, 20, NULL, NULL, NULL, NULL, '2024-03-23 15:59:09', '2024-03-23 15:59:09', 69, 69),
	(543, 1042, 19, NULL, NULL, NULL, NULL, '2024-03-23 15:59:50', '2024-03-23 15:59:50', 68, 68),
	(544, 21, 19, NULL, NULL, NULL, NULL, '2024-03-23 16:01:31', '2024-03-23 16:01:31', 70, 70),
	(545, 1050, 19, NULL, NULL, NULL, NULL, '2024-03-23 16:10:35', '2024-03-23 16:10:35', 69, 69),
	(546, 1053, 19, NULL, NULL, NULL, NULL, '2024-03-23 16:16:25', '2024-03-23 16:16:25', 68, 68),
	(547, 1054, 5, NULL, NULL, NULL, NULL, '2024-03-23 16:16:50', '2024-03-23 16:16:50', 68, 68),
	(548, 1057, 19, NULL, NULL, NULL, NULL, '2024-03-23 16:21:29', '2024-03-23 16:21:29', 69, 69),
	(549, 1061, 5, NULL, NULL, NULL, NULL, '2024-03-23 16:28:40', '2024-03-23 16:28:40', 68, 68),
	(550, 1062, 8, NULL, NULL, NULL, NULL, '2024-03-23 16:28:55', '2024-03-23 16:28:55', 69, 69),
	(551, 1064, 19, NULL, NULL, NULL, NULL, '2024-03-23 16:37:49', '2024-03-23 16:37:49', 69, 69),
	(552, 1065, 19, NULL, NULL, NULL, NULL, '2024-03-23 16:38:37', '2024-03-23 16:38:37', 68, 68),
	(553, 1065, 20, NULL, NULL, NULL, NULL, '2024-03-23 16:38:48', '2024-03-23 16:38:48', 68, 68),
	(554, 1068, 19, NULL, NULL, NULL, NULL, '2024-03-23 16:39:58', '2024-03-23 16:39:58', 70, 70),
	(555, 1071, 5, NULL, NULL, NULL, NULL, '2024-03-23 16:47:05', '2024-03-23 16:47:05', 68, 68),
	(556, 1072, 5, NULL, NULL, NULL, NULL, '2024-03-23 16:47:11', '2024-03-23 16:47:11', 66, 66),
	(557, 1073, 14, NULL, NULL, NULL, NULL, '2024-03-23 16:48:33', '2024-03-23 16:48:33', 69, 69),
	(558, 1073, 20, NULL, NULL, NULL, NULL, '2024-03-23 16:48:40', '2024-03-23 16:48:40', 69, 69),
	(559, 1070, 19, NULL, NULL, NULL, NULL, '2024-03-23 16:49:34', '2024-03-23 16:49:34', 68, 68),
	(560, 1074, 19, NULL, NULL, NULL, NULL, '2024-03-23 16:50:22', '2024-03-23 16:50:22', 70, 70),
	(563, 1076, 19, NULL, NULL, NULL, NULL, '2024-03-23 16:52:06', '2024-03-23 16:52:06', 70, 70),
	(564, 1078, 5, NULL, NULL, NULL, NULL, '2024-03-23 16:55:40', '2024-03-23 16:55:40', 71, 71),
	(565, 1078, 17, NULL, NULL, NULL, NULL, '2024-03-23 16:56:03', '2024-03-23 16:56:03', 71, 71),
	(566, 1078, 18, NULL, NULL, NULL, NULL, '2024-03-23 16:56:14', '2024-03-23 16:56:14', 71, 71),
	(567, 1079, 20, NULL, NULL, NULL, NULL, '2024-03-23 16:57:31', '2024-03-23 16:57:31', 69, 69),
	(568, 1079, 8, NULL, NULL, NULL, NULL, '2024-03-23 16:57:39', '2024-03-23 16:57:39', 69, 69),
	(569, 1079, 15, NULL, NULL, NULL, NULL, '2024-03-23 16:57:44', '2024-03-23 16:57:44', 69, 69),
	(570, 1084, 14, NULL, NULL, NULL, NULL, '2024-03-23 17:01:09', '2024-03-23 17:01:09', 68, 68),
	(571, 1085, 19, NULL, NULL, NULL, NULL, '2024-03-23 17:02:02', '2024-03-23 17:02:02', 70, 70),
	(572, 1088, 8, NULL, NULL, NULL, NULL, '2024-03-23 17:07:10', '2024-03-23 17:07:10', 69, 69),
	(573, 1088, 19, NULL, NULL, NULL, NULL, '2024-03-23 17:07:18', '2024-03-23 17:07:18', 69, 69),
	(574, 1089, 15, NULL, NULL, NULL, NULL, '2024-03-23 17:07:55', '2024-03-23 17:07:55', 71, 71),
	(575, 1090, 19, NULL, NULL, NULL, NULL, '2024-03-23 17:09:43', '2024-03-23 17:09:43', 68, 68),
	(577, 1092, 19, NULL, NULL, NULL, NULL, '2024-03-23 17:10:23', '2024-03-23 17:10:23', 70, 70),
	(578, 1095, 20, NULL, NULL, NULL, NULL, '2024-03-23 17:14:37', '2024-03-23 17:14:37', 69, 69),
	(579, 1094, 19, NULL, NULL, NULL, NULL, '2024-03-23 17:14:53', '2024-03-23 17:14:53', 70, 70),
	(580, 1097, 5, NULL, NULL, NULL, NULL, '2024-03-23 17:18:19', '2024-03-23 17:18:19', 68, 68),
	(581, 1101, 19, NULL, NULL, NULL, NULL, '2024-03-23 17:22:47', '2024-03-23 17:22:47', 69, 69),
	(582, 1098, 5, NULL, NULL, NULL, NULL, '2024-03-23 17:26:26', '2024-03-23 17:26:26', 68, 68),
	(583, 1103, 19, NULL, NULL, NULL, NULL, '2024-03-23 17:26:31', '2024-03-23 17:26:31', 70, 70),
	(584, 1108, 15, NULL, NULL, NULL, NULL, '2024-03-23 17:31:16', '2024-03-23 17:31:16', 68, 68),
	(585, 1111, 20, NULL, NULL, NULL, NULL, '2024-03-23 17:37:44', '2024-03-23 17:37:44', 70, 70),
	(586, 1113, 5, NULL, NULL, NULL, NULL, '2024-03-23 17:39:45', '2024-03-23 17:39:45', 68, 68),
	(587, 1114, 8, NULL, NULL, NULL, NULL, '2024-03-23 17:41:04', '2024-03-23 17:41:04', 68, 68),
	(588, 1117, 15, NULL, NULL, NULL, NULL, '2024-03-23 17:44:00', '2024-03-23 17:44:00', 67, 67),
	(589, 1118, 5, NULL, NULL, NULL, NULL, '2024-03-23 17:44:53', '2024-03-23 17:44:53', 71, 71),
	(590, 1123, 20, NULL, NULL, NULL, NULL, '2024-03-23 17:52:27', '2024-03-23 17:52:27', 67, 67),
	(592, 1123, 21, NULL, NULL, NULL, NULL, '2024-03-23 17:52:43', '2024-03-23 17:52:43', 67, 67),
	(594, 1127, 5, NULL, NULL, NULL, NULL, '2024-03-23 17:54:33', '2024-03-23 17:54:33', 68, 68),
	(595, 1126, 20, NULL, NULL, NULL, NULL, '2024-03-23 17:54:45', '2024-03-23 17:54:45', 70, 70),
	(596, 1128, 19, NULL, NULL, NULL, NULL, '2024-03-23 17:55:43', '2024-03-23 17:55:43', 71, 71),
	(597, 1131, 5, NULL, NULL, NULL, NULL, '2024-03-23 18:00:23', '2024-03-23 18:00:23', 67, 67),
	(598, 1131, 19, NULL, NULL, NULL, NULL, '2024-03-23 18:00:32', '2024-03-23 18:00:32', 67, 67),
	(599, 1134, 5, NULL, NULL, NULL, NULL, '2024-03-23 18:06:06', '2024-03-23 18:06:06', 68, 68),
	(600, 1136, 19, NULL, NULL, NULL, NULL, '2024-03-23 18:09:18', '2024-03-23 18:09:18', 70, 70),
	(601, 1136, 20, NULL, NULL, NULL, NULL, '2024-03-23 18:09:27', '2024-03-23 18:09:27', 70, 70),
	(602, 1136, 8, NULL, NULL, NULL, NULL, '2024-03-23 18:09:38', '2024-03-23 18:09:38', 70, 70),
	(604, 1140, 5, NULL, NULL, NULL, NULL, '2024-03-23 18:13:46', '2024-03-23 18:13:46', 69, 69),
	(605, 1138, 5, NULL, NULL, NULL, NULL, '2024-03-23 18:13:58', '2024-03-23 18:13:58', 68, 68),
	(606, 1142, 5, NULL, NULL, NULL, NULL, '2024-03-23 18:19:12', '2024-03-23 18:19:12', 66, 66),
	(607, 1138, 19, NULL, NULL, NULL, NULL, '2024-03-23 18:19:57', '2024-03-23 18:19:57', 68, 68),
	(608, 1143, 19, NULL, NULL, NULL, NULL, '2024-03-23 18:21:18', '2024-03-23 18:21:18', 67, 67),
	(609, 1145, 5, NULL, NULL, NULL, NULL, '2024-03-23 18:22:33', '2024-03-23 18:22:33', 68, 68),
	(610, 1145, 19, NULL, NULL, NULL, NULL, '2024-03-23 18:22:43', '2024-03-23 18:22:43', 68, 68),
	(611, 1147, 5, NULL, NULL, NULL, NULL, '2024-03-23 18:24:02', '2024-03-23 18:24:02', 68, 68),
	(612, 20, 19, NULL, NULL, NULL, NULL, '2024-03-23 18:29:34', '2024-03-23 18:29:34', 71, 71),
	(613, 1149, 5, NULL, NULL, NULL, NULL, '2024-03-23 18:33:50', '2024-03-23 18:33:50', 70, 70),
	(614, 1152, 19, NULL, NULL, NULL, NULL, '2024-03-23 18:37:43', '2024-03-23 18:37:43', 69, 69),
	(615, 1153, 17, NULL, NULL, NULL, NULL, '2024-03-23 18:39:05', '2024-03-23 18:39:05', 71, 71),
	(616, 1153, 19, NULL, NULL, NULL, NULL, '2024-03-23 18:39:19', '2024-03-23 18:39:19', 71, 71),
	(617, 1153, 20, NULL, NULL, NULL, NULL, '2024-03-23 18:39:29', '2024-03-23 18:39:29', 71, 71),
	(618, 1154, 19, NULL, NULL, NULL, NULL, '2024-03-23 18:43:38', '2024-03-23 18:43:38', 70, 70),
	(619, 1156, 5, NULL, NULL, NULL, NULL, '2024-03-23 18:45:59', '2024-03-23 18:45:59', 66, 66),
	(620, 1157, 5, NULL, NULL, NULL, NULL, '2024-03-23 18:50:25', '2024-03-23 18:50:25', 71, 71),
	(621, 1157, 8, NULL, NULL, NULL, NULL, '2024-03-23 18:50:41', '2024-03-23 18:50:41', 71, 71),
	(622, 1158, 5, NULL, NULL, NULL, NULL, '2024-03-23 18:54:11', '2024-03-23 18:54:11', 70, 70),
	(623, 1161, 5, NULL, NULL, NULL, NULL, '2024-03-23 19:03:32', '2024-03-23 19:03:32', 66, 66),
	(624, 1162, 8, NULL, NULL, NULL, NULL, '2024-03-23 19:10:12', '2024-03-23 19:10:12', 71, 71),
	(625, 1168, 5, NULL, NULL, NULL, NULL, '2024-03-23 19:34:57', '2024-03-23 19:34:57', 68, 68),
	(626, 1170, 22, NULL, NULL, NULL, NULL, '2024-03-23 19:40:25', '2024-03-23 19:40:25', 71, 71),
	(628, 1170, 18, NULL, NULL, NULL, NULL, '2024-03-23 19:40:55', '2024-03-23 19:40:55', 71, 71),
	(629, 1171, 19, NULL, NULL, NULL, NULL, '2024-03-23 19:47:18', '2024-03-23 19:47:18', 69, 69),
	(630, 1174, 19, NULL, NULL, NULL, NULL, '2024-03-23 19:55:03', '2024-03-23 19:55:03', 69, 69),
	(631, 1176, 19, NULL, NULL, NULL, NULL, '2024-03-23 20:02:59', '2024-03-23 20:02:59', 71, 71),
	(632, 1178, 5, NULL, NULL, NULL, NULL, '2024-03-23 20:06:33', '2024-03-23 20:06:33', 68, 68),
	(633, 1179, 19, NULL, NULL, NULL, NULL, '2024-03-23 20:07:51', '2024-03-23 20:07:51', 69, 69),
	(634, 1180, 19, NULL, NULL, NULL, NULL, '2024-03-23 20:15:51', '2024-03-23 20:15:51', 69, 69),
	(635, 1182, 19, NULL, NULL, NULL, NULL, '2024-03-23 20:18:44', '2024-03-23 20:18:44', 71, 71),
	(636, 1182, 20, NULL, NULL, NULL, NULL, '2024-03-23 20:19:09', '2024-03-23 20:19:09', 71, 71),
	(637, 1182, 17, NULL, NULL, NULL, NULL, '2024-03-23 20:19:38', '2024-03-23 20:19:38', 71, 71),
	(638, 1182, 21, NULL, NULL, NULL, NULL, '2024-03-23 20:20:08', '2024-03-23 20:20:08', 71, 71),
	(639, 1183, 15, NULL, NULL, NULL, NULL, '2024-03-23 20:27:08', '2024-03-23 20:27:08', 69, 69),
	(640, 1184, 8, NULL, NULL, NULL, NULL, '2024-03-23 20:32:45', '2024-03-23 20:32:45', 71, 71),
	(641, 1187, 5, NULL, NULL, NULL, NULL, '2024-03-23 20:45:12', '2024-03-23 20:45:12', 69, 69),
	(642, 1188, 19, NULL, NULL, NULL, NULL, '2024-03-23 20:56:21', '2024-03-23 20:56:21', 69, 69),
	(643, 1189, 14, NULL, NULL, NULL, NULL, '2024-03-23 21:04:22', '2024-03-23 21:04:22', 69, 69),
	(644, 1190, 19, NULL, NULL, NULL, NULL, '2024-03-23 21:17:51', '2024-03-23 21:17:51', 69, 69),
	(645, 1190, 20, NULL, NULL, NULL, NULL, '2024-03-23 21:17:58', '2024-03-23 21:17:58', 69, 69),
	(646, 1191, 19, NULL, NULL, NULL, NULL, '2024-03-23 21:24:32', '2024-03-23 21:24:32', 69, 69),
	(647, 575, 19, NULL, NULL, NULL, NULL, '2024-03-23 21:37:57', '2024-03-23 21:37:57', 69, 69),
	(648, 1193, 19, NULL, NULL, NULL, NULL, '2024-03-23 21:39:29', '2024-03-23 21:39:29', 69, 69),
	(649, 1194, 20, NULL, NULL, NULL, NULL, '2024-03-23 21:46:01', '2024-03-23 21:46:01', 69, 69),
	(650, 1195, 20, NULL, NULL, NULL, NULL, '2024-03-23 21:52:21', '2024-03-23 21:52:21', 69, 69),
	(651, 568, 5, NULL, NULL, NULL, NULL, '2024-04-15 12:58:25', '2024-04-15 12:58:25', 69, 69),
	(652, 483, 19, NULL, NULL, NULL, NULL, '2024-04-15 13:05:16', '2024-04-15 13:05:16', 66, 66),
	(653, 346, 20, NULL, NULL, NULL, NULL, '2024-04-15 13:17:30', '2024-04-15 13:17:30', 66, 66),
	(654, 236, 5, NULL, NULL, NULL, NULL, '2024-04-15 13:24:03', '2024-04-15 13:24:03', 66, 66),
	(655, 952, 20, NULL, NULL, NULL, NULL, '2024-04-15 14:24:04', '2024-04-15 14:24:04', 67, 67),
	(656, 126, 19, NULL, NULL, NULL, NULL, '2024-04-15 15:18:44', '2024-04-15 15:18:44', 71, 71),
	(657, 139, 5, NULL, NULL, NULL, NULL, '2024-04-15 15:26:23', '2024-04-15 15:26:23', 71, 71),
	(658, 683, 19, NULL, NULL, NULL, NULL, '2024-04-15 16:02:00', '2024-04-15 16:02:00', 66, 66),
	(659, 683, 20, NULL, NULL, NULL, NULL, '2024-04-15 16:02:11', '2024-04-15 16:02:11', 66, 66),
	(660, 202, 19, NULL, NULL, NULL, NULL, '2024-04-15 16:06:07', '2024-04-15 16:06:07', 71, 71),
	(661, 687, 14, NULL, NULL, NULL, NULL, '2024-04-15 16:07:38', '2024-04-15 16:07:38', 66, 66),
	(662, 212, 19, NULL, NULL, NULL, NULL, '2024-04-15 16:12:09', '2024-04-15 16:12:09', 71, 71),
	(663, 212, 20, NULL, NULL, NULL, NULL, '2024-04-15 16:12:24', '2024-04-15 16:12:24', 71, 71),
	(664, 714, 8, NULL, NULL, NULL, NULL, '2024-04-15 16:17:08', '2024-04-15 16:17:08', 66, 66),
	(665, 1205, 19, NULL, NULL, NULL, NULL, '2024-04-15 16:19:53', '2024-04-15 16:19:53', 67, 67),
	(666, 1205, 20, NULL, NULL, NULL, NULL, '2024-04-15 16:20:01', '2024-04-15 16:20:01', 67, 67),
	(667, 227, 20, NULL, NULL, NULL, NULL, '2024-04-15 16:22:22', '2024-04-15 16:22:22', 71, 71),
	(668, 600, 5, NULL, NULL, NULL, NULL, '2024-04-15 16:24:49', '2024-04-15 16:24:49', 67, 67),
	(669, 234, 21, NULL, NULL, NULL, NULL, '2024-04-15 16:26:54', '2024-04-15 16:26:54', 71, 71),
	(670, 256, 21, NULL, NULL, NULL, NULL, '2024-04-15 16:38:21', '2024-04-15 16:38:21', 71, 71),
	(671, 268, 5, NULL, NULL, NULL, NULL, '2024-04-15 16:47:58', '2024-04-15 16:47:58', 71, 71),
	(672, 268, 19, NULL, NULL, NULL, NULL, '2024-04-15 16:48:07', '2024-04-15 16:48:07', 71, 71),
	(673, 1211, 19, NULL, NULL, NULL, NULL, '2024-04-15 16:53:17', '2024-04-15 16:53:17', 69, 69),
	(674, 293, 17, NULL, NULL, NULL, NULL, '2024-04-15 17:06:15', '2024-04-15 17:06:15', 71, 71),
	(675, 818, 19, NULL, NULL, NULL, NULL, '2024-04-15 17:09:27', '2024-04-15 17:09:27', 67, 67),
	(676, 827, 19, NULL, NULL, NULL, NULL, '2024-04-15 17:14:08', '2024-04-15 17:14:08', 67, 67),
	(677, 827, 5, NULL, NULL, NULL, NULL, '2024-04-15 17:14:14', '2024-04-15 17:14:14', 67, 67),
	(678, 330, 19, NULL, NULL, NULL, NULL, '2024-04-15 17:29:16', '2024-04-15 17:29:16', 71, 71),
	(679, 338, 8, NULL, NULL, NULL, NULL, '2024-04-15 17:36:22', '2024-04-15 17:36:22', 71, 71),
	(681, 365, 5, NULL, NULL, NULL, NULL, '2024-04-15 17:52:10', '2024-04-15 17:52:10', 71, 71),
	(683, 1214, 19, NULL, NULL, NULL, NULL, '2024-04-15 19:17:00', '2024-04-15 19:17:00', 71, 71),
	(685, 1218, 19, NULL, NULL, NULL, NULL, '2024-04-15 19:36:55', '2024-04-15 19:36:55', 71, 71),
	(686, 1219, 19, NULL, NULL, NULL, NULL, '2024-04-15 19:46:17', '2024-04-15 19:46:17', 69, 69),
	(687, 1219, 11, NULL, NULL, NULL, NULL, '2024-04-15 19:46:24', '2024-04-15 19:46:24', 69, 69),
	(688, 1219, 5, NULL, NULL, NULL, NULL, '2024-04-15 19:46:33', '2024-04-15 19:46:33', 69, 69),
	(689, 1219, 18, NULL, NULL, NULL, NULL, '2024-04-15 19:46:58', '2024-04-15 19:46:58', 69, 69),
	(690, 1220, 19, NULL, NULL, NULL, NULL, '2024-04-15 19:57:51', '2024-04-15 19:57:51', 69, 69),
	(691, 1222, 19, NULL, NULL, NULL, NULL, '2024-04-15 20:09:37', '2024-04-15 20:09:37', 71, 71),
	(692, 1223, 5, NULL, NULL, NULL, NULL, '2024-04-15 20:23:11', '2024-04-15 20:23:11', 71, 71),
	(693, 1223, 19, NULL, NULL, NULL, NULL, '2024-04-15 20:23:29', '2024-04-15 20:23:29', 71, 71),
	(694, 1226, 5, NULL, NULL, NULL, NULL, '2024-04-15 20:53:42', '2024-04-15 20:53:42', 69, 69),
	(695, 1228, 5, NULL, NULL, NULL, NULL, '2024-04-15 21:07:38', '2024-04-15 21:07:38', 69, 69),
	(696, 1228, 19, NULL, NULL, NULL, NULL, '2024-04-15 21:07:45', '2024-04-15 21:07:45', 69, 69),
	(697, 1230, 19, NULL, NULL, NULL, NULL, '2024-04-15 21:15:00', '2024-04-15 21:15:00', 69, 69),
	(698, 1230, 12, NULL, NULL, NULL, NULL, '2024-04-15 21:15:11', '2024-04-15 21:15:11', 69, 69),
	(699, 1232, 19, NULL, NULL, NULL, NULL, '2024-04-15 21:23:15', '2024-04-15 21:23:15', 69, 69),
	(700, 1233, 19, 'Saf Under-19', NULL, NULL, NULL, '2024-04-15 21:28:51', '2024-04-15 21:29:04', 71, 71),
	(701, 1234, 20, NULL, NULL, NULL, NULL, '2024-04-15 21:31:28', '2024-04-15 21:31:28', 69, 69),
	(702, 1235, 19, NULL, NULL, NULL, NULL, '2024-04-16 05:59:20', '2024-04-16 05:59:20', 69, 69),
	(705, 1236, 19, NULL, NULL, NULL, NULL, '2024-04-16 06:07:22', '2024-04-16 06:07:22', 69, 69),
	(706, 1237, 20, NULL, NULL, NULL, NULL, '2024-04-16 06:19:16', '2024-04-16 06:19:16', 69, 69),
	(708, 1239, 15, NULL, NULL, NULL, NULL, '2024-04-16 06:26:28', '2024-04-16 06:26:28', 69, 69),
	(709, 1241, 15, NULL, NULL, NULL, NULL, '2024-04-16 06:36:21', '2024-04-16 06:36:21', 69, 69),
	(710, 1241, 14, NULL, NULL, NULL, NULL, '2024-04-16 06:36:31', '2024-04-16 06:36:31', 69, 69),
	(711, 1241, 20, NULL, NULL, NULL, NULL, '2024-04-16 06:36:51', '2024-04-16 06:36:51', 69, 69),
	(712, 1242, 13, NULL, NULL, NULL, NULL, '2024-04-16 06:45:44', '2024-04-16 06:45:44', 69, 69),
	(713, 1244, 14, NULL, NULL, NULL, NULL, '2024-04-16 06:52:53', '2024-04-16 06:52:53', 69, 69),
	(714, 1244, 19, NULL, NULL, NULL, NULL, '2024-04-16 06:53:00', '2024-04-16 06:53:00', 69, 69),
	(715, 1249, 5, NULL, NULL, NULL, NULL, '2024-04-16 07:10:47', '2024-04-16 07:10:47', 69, 69),
	(718, 1251, 19, NULL, NULL, NULL, NULL, '2024-04-16 07:19:29', '2024-04-16 07:19:29', 69, 69),
	(719, 1253, 19, NULL, NULL, NULL, NULL, '2024-04-16 07:27:09', '2024-04-16 07:27:09', 69, 69),
	(720, 1253, 20, NULL, NULL, NULL, NULL, '2024-04-16 07:27:16', '2024-04-16 07:27:16', 69, 69),
	(723, 1257, 20, NULL, NULL, NULL, NULL, '2024-04-16 07:45:18', '2024-04-16 07:45:18', 69, 69),
	(724, 1257, 8, NULL, NULL, NULL, NULL, '2024-04-16 07:45:26', '2024-04-16 07:45:26', 69, 69),
	(725, 1261, 17, NULL, NULL, NULL, NULL, '2024-04-16 08:08:14', '2024-04-16 08:08:14', 69, 69),
	(726, 1261, 11, NULL, NULL, NULL, NULL, '2024-04-16 08:08:21', '2024-04-16 08:08:21', 69, 69),
	(727, 1261, 20, NULL, NULL, NULL, NULL, '2024-04-16 08:08:28', '2024-04-16 08:08:28', 69, 69),
	(728, 1261, 19, NULL, NULL, NULL, NULL, '2024-04-16 08:08:34', '2024-04-16 08:08:34', 69, 69),
	(729, 1262, 19, NULL, NULL, NULL, NULL, '2024-04-16 08:16:17', '2024-04-16 08:16:17', 69, 69),
	(730, 1263, 5, NULL, NULL, NULL, NULL, '2024-04-16 08:28:09', '2024-04-16 08:28:09', 69, 69),
	(731, 1263, 8, NULL, NULL, NULL, NULL, '2024-04-16 08:28:16', '2024-04-16 08:28:16', 69, 69),
	(732, 1263, 20, NULL, NULL, NULL, NULL, '2024-04-16 08:28:30', '2024-04-16 08:28:30', 69, 69),
	(733, 1263, 19, NULL, NULL, NULL, NULL, '2024-04-16 08:28:39', '2024-04-16 08:28:39', 69, 69),
	(734, 1265, 8, NULL, NULL, NULL, NULL, '2024-04-16 08:41:56', '2024-04-16 08:41:56', 69, 69),
	(735, 1267, 20, NULL, NULL, NULL, NULL, '2024-04-16 08:51:25', '2024-04-16 08:51:25', 69, 69),
	(736, 1271, 21, NULL, NULL, NULL, NULL, '2024-04-16 09:03:03', '2024-04-16 16:33:23', 69, 69),
	(737, 1273, 5, NULL, NULL, NULL, NULL, '2024-04-16 09:11:42', '2024-04-16 09:11:42', 69, 69),
	(738, 1273, 15, NULL, NULL, NULL, NULL, '2024-04-16 09:11:47', '2024-04-16 09:11:47', 69, 69),
	(739, 1273, 20, NULL, NULL, NULL, NULL, '2024-04-16 09:11:55', '2024-04-16 09:11:55', 69, 69),
	(740, 1280, 19, NULL, NULL, NULL, NULL, '2024-04-16 09:25:19', '2024-04-16 09:25:19', 66, 66),
	(741, 1280, 8, NULL, NULL, NULL, NULL, '2024-04-16 09:25:26', '2024-04-16 09:25:26', 66, 66),
	(742, 1282, 20, NULL, NULL, NULL, NULL, '2024-04-16 09:30:00', '2024-04-16 09:30:00', 69, 69),
	(743, 1285, 5, NULL, NULL, NULL, NULL, '2024-04-16 09:40:27', '2024-04-16 09:40:27', 66, 66),
	(744, 1285, 18, NULL, NULL, NULL, NULL, '2024-04-16 09:40:35', '2024-04-16 09:40:35', 66, 66),
	(747, 1294, 5, NULL, NULL, NULL, NULL, '2024-04-16 10:13:21', '2024-04-16 10:13:21', 66, 66),
	(748, 1296, 19, NULL, NULL, NULL, NULL, '2024-04-16 10:26:16', '2024-04-16 10:26:16', 66, 66),
	(749, 1299, 20, NULL, NULL, NULL, NULL, '2024-04-16 10:34:31', '2024-04-16 10:34:31', 69, 69),
	(750, 1304, 19, NULL, NULL, NULL, NULL, '2024-04-16 10:42:02', '2024-04-16 10:42:02', 71, 71),
	(751, 1307, 5, NULL, NULL, NULL, NULL, '2024-04-16 10:49:18', '2024-04-16 10:49:18', 66, 66),
	(753, 1308, 19, NULL, NULL, NULL, NULL, '2024-04-16 10:49:32', '2024-04-16 10:49:32', 69, 69),
	(754, 1309, 5, NULL, NULL, NULL, NULL, '2024-04-16 10:50:16', '2024-04-16 10:50:16', 71, 71),
	(756, 1311, 18, NULL, NULL, NULL, NULL, '2024-04-16 10:57:03', '2024-04-16 10:57:03', 69, 69),
	(757, 1311, 20, NULL, NULL, NULL, NULL, '2024-04-16 10:57:12', '2024-04-16 10:57:12', 69, 69),
	(758, 1316, 18, NULL, NULL, NULL, NULL, '2024-04-16 11:07:31', '2024-04-16 11:07:31', 69, 69),
	(759, 1316, 19, NULL, NULL, NULL, NULL, '2024-04-16 11:07:37', '2024-04-16 11:07:37', 69, 69),
	(760, 1316, 20, NULL, NULL, NULL, NULL, '2024-04-16 11:07:43', '2024-04-16 11:07:43', 69, 69),
	(763, 1320, 19, NULL, NULL, NULL, NULL, '2024-04-16 11:16:14', '2024-04-16 11:16:14', 69, 69),
	(765, 1328, 19, NULL, NULL, NULL, NULL, '2024-04-16 11:41:53', '2024-04-16 11:41:53', 66, 66),
	(766, 1328, 8, NULL, NULL, NULL, NULL, '2024-04-16 11:42:00', '2024-04-16 11:42:00', 66, 66),
	(767, 1329, 15, NULL, NULL, NULL, NULL, '2024-04-16 11:45:08', '2024-04-16 11:45:08', 69, 69),
	(768, 1329, 20, NULL, NULL, NULL, NULL, '2024-04-16 11:45:18', '2024-04-16 11:45:18', 69, 69),
	(769, 1333, 5, NULL, NULL, NULL, NULL, '2024-04-16 11:55:57', '2024-04-16 11:55:57', 69, 69),
	(770, 1334, 5, NULL, NULL, NULL, NULL, '2024-04-16 11:56:26', '2024-04-16 11:56:26', 66, 66),
	(771, 1339, 18, NULL, NULL, NULL, NULL, '2024-04-16 12:04:01', '2024-04-16 12:04:01', 66, 66),
	(773, 1343, 19, NULL, NULL, NULL, NULL, '2024-04-16 12:16:43', '2024-04-16 12:16:43', 69, 69),
	(774, 1343, 8, NULL, NULL, NULL, NULL, '2024-04-16 12:16:50', '2024-04-16 12:16:50', 69, 69),
	(775, 1348, 19, NULL, NULL, NULL, NULL, '2024-04-16 12:25:10', '2024-04-16 12:25:10', 69, 69),
	(776, 164, 20, NULL, NULL, NULL, NULL, '2024-04-16 12:34:00', '2024-04-16 12:34:00', 70, 70),
	(777, 1355, 5, NULL, NULL, NULL, NULL, '2024-04-16 12:40:04', '2024-04-16 12:40:04', 68, 68),
	(778, 1366, 19, NULL, NULL, NULL, NULL, '2024-04-16 13:19:39', '2024-04-16 13:19:39', 66, 66),
	(779, 1367, 5, NULL, NULL, NULL, NULL, '2024-04-16 13:20:01', '2024-04-16 13:20:01', 68, 68),
	(780, 1370, 24, NULL, NULL, NULL, NULL, '2024-04-16 13:28:27', '2024-04-16 13:28:27', 66, 66),
	(781, 1371, 19, NULL, NULL, NULL, NULL, '2024-04-16 13:28:44', '2024-04-16 13:28:44', 66, 66),
	(782, 1374, 20, NULL, NULL, NULL, NULL, '2024-04-16 13:39:36', '2024-04-16 13:39:36', 70, 70),
	(783, 1375, 8, NULL, NULL, NULL, NULL, '2024-04-16 13:42:51', '2024-04-16 13:42:51', 66, 66),
	(784, 1379, 19, NULL, NULL, NULL, NULL, '2024-04-16 14:09:19', '2024-04-16 14:09:19', 70, 70),
	(785, 1380, 5, NULL, NULL, NULL, NULL, '2024-04-16 14:18:04', '2024-04-16 14:18:04', 68, 68),
	(786, 1383, 19, NULL, NULL, NULL, NULL, '2024-04-16 14:30:37', '2024-04-16 14:30:37', 70, 70),
	(787, 1386, 19, NULL, NULL, NULL, NULL, '2024-04-16 14:40:43', '2024-04-16 14:40:43', 70, 70),
	(788, 1388, 19, NULL, NULL, NULL, NULL, '2024-04-16 14:51:32', '2024-04-16 14:51:32', 68, 68),
	(789, 1389, 8, NULL, NULL, NULL, NULL, '2024-04-16 14:52:48', '2024-04-16 14:52:48', 70, 70),
	(790, 1395, 19, NULL, NULL, NULL, NULL, '2024-04-16 15:23:15', '2024-04-16 15:23:15', 70, 70),
	(791, 1300, 22, 'gold medel', NULL, NULL, NULL, '2024-04-16 15:32:18', '2024-04-16 15:32:18', 66, 66),
	(792, 1011, 19, NULL, NULL, NULL, NULL, '2024-04-16 15:32:30', '2024-04-16 15:32:30', 71, 71),
	(793, 1399, 19, NULL, NULL, NULL, NULL, '2024-04-16 15:33:46', '2024-04-16 15:33:46', 70, 70),
	(794, 1044, 20, NULL, NULL, NULL, NULL, '2024-04-16 15:35:01', '2024-04-16 15:35:01', 71, 71),
	(795, 1307, 19, NULL, NULL, NULL, NULL, '2024-04-16 15:37:33', '2024-04-16 15:37:33', 66, 66),
	(796, 539, 20, NULL, NULL, NULL, NULL, '2024-04-16 15:42:43', '2024-04-16 15:42:43', 71, 71),
	(797, 486, 19, NULL, NULL, NULL, NULL, '2024-04-16 15:46:39', '2024-04-16 15:46:39', 71, 71),
	(798, 441, 20, NULL, NULL, NULL, NULL, '2024-04-16 15:55:11', '2024-04-16 15:55:11', 71, 71),
	(799, 1404, 20, NULL, NULL, NULL, NULL, '2024-04-16 15:58:13', '2024-04-16 15:58:13', 70, 70),
	(800, 1405, 20, NULL, NULL, NULL, NULL, '2024-04-16 15:59:13', '2024-04-16 15:59:13', 68, 68),
	(801, 467, 21, NULL, NULL, NULL, NULL, '2024-04-16 15:59:29', '2024-04-16 15:59:29', 71, 71),
	(802, 1408, 19, NULL, NULL, NULL, NULL, '2024-04-16 16:10:01', '2024-04-16 16:10:01', 70, 70),
	(803, 1408, 17, NULL, NULL, NULL, NULL, '2024-04-16 16:10:10', '2024-04-16 16:10:10', 70, 70),
	(804, 9, 14, NULL, NULL, NULL, NULL, '2024-04-16 16:26:45', '2024-04-16 16:26:45', 71, 71),
	(805, 1366, 20, NULL, NULL, NULL, NULL, '2024-04-16 16:33:57', '2024-04-16 16:33:57', 70, 70),
	(806, 1413, 20, NULL, NULL, NULL, NULL, '2024-04-16 16:34:56', '2024-04-16 16:34:56', 70, 70),
	(807, 1415, 20, NULL, NULL, NULL, NULL, '2024-04-16 16:41:59', '2024-04-16 16:41:59', 70, 70),
	(808, 1416, 19, NULL, NULL, NULL, NULL, '2024-04-16 16:43:03', '2024-04-16 16:43:03', 66, 66),
	(809, 432, 14, NULL, NULL, NULL, NULL, '2024-04-16 16:45:06', '2024-04-16 16:45:06', 71, 71),
	(810, 1419, 19, NULL, NULL, NULL, NULL, '2024-04-16 16:52:22', '2024-04-16 16:52:22', 70, 70),
	(811, 1420, 19, NULL, NULL, NULL, NULL, '2024-04-16 16:55:32', '2024-04-16 16:55:32', 66, 66),
	(812, 1421, 19, NULL, NULL, NULL, NULL, '2024-04-16 16:56:48', '2024-04-16 16:56:48', 70, 70),
	(813, 1096, 8, NULL, NULL, NULL, NULL, '2024-04-16 16:59:35', '2024-04-16 16:59:35', 71, 71),
	(814, 1258, 2, NULL, NULL, NULL, NULL, '2024-04-16 17:08:20', '2024-04-16 17:08:20', 66, 66),
	(815, 956, 18, NULL, NULL, NULL, NULL, '2024-04-16 17:11:54', '2024-04-16 17:11:54', 71, 71),
	(816, 1427, 19, NULL, NULL, NULL, NULL, '2024-04-16 17:21:14', '2024-04-16 17:21:14', 66, 66),
	(817, 1255, 5, NULL, NULL, NULL, NULL, '2024-04-16 17:28:06', '2024-04-16 17:28:06', 69, 69),
	(818, 532, 14, NULL, NULL, NULL, NULL, '2024-04-16 18:00:57', '2024-04-16 18:00:57', 71, 71),
	(819, 1429, 19, NULL, NULL, NULL, NULL, '2024-04-16 19:27:20', '2024-04-16 19:27:20', 70, 70),
	(820, 1431, 19, NULL, NULL, NULL, NULL, '2024-04-16 19:33:31', '2024-04-16 19:33:31', 70, 70),
	(821, 1432, 19, NULL, NULL, NULL, NULL, '2024-04-16 19:41:29', '2024-04-16 19:41:29', 70, 70),
	(822, 1432, 20, NULL, NULL, NULL, NULL, '2024-04-16 19:41:37', '2024-04-16 19:41:37', 70, 70),
	(823, 1435, 19, NULL, NULL, NULL, NULL, '2024-04-16 19:49:28', '2024-04-16 19:49:28', 70, 70),
	(824, 1435, 20, NULL, NULL, NULL, NULL, '2024-04-16 19:49:36', '2024-04-16 19:49:36', 70, 70),
	(825, 1437, 20, NULL, NULL, NULL, NULL, '2024-04-16 19:56:18', '2024-04-16 19:56:18', 70, 70),
	(826, 1438, 14, NULL, NULL, NULL, NULL, '2024-04-16 20:03:18', '2024-04-16 20:03:18', 70, 70),
	(827, 1441, 19, NULL, NULL, NULL, NULL, '2024-04-16 20:20:21', '2024-04-16 20:20:21', 66, 66),
	(828, 1170, 19, NULL, NULL, NULL, NULL, '2024-04-16 20:22:39', '2024-04-16 20:22:39', 71, 71),
	(829, 1227, 17, NULL, NULL, NULL, NULL, '2024-04-16 20:28:52', '2024-04-16 20:28:52', 69, 69),
	(830, 1082, 19, NULL, NULL, NULL, NULL, '2024-04-16 20:29:10', '2024-04-16 20:29:10', 70, 70),
	(831, 1292, 14, NULL, NULL, NULL, NULL, '2024-04-16 20:49:39', '2024-04-16 20:49:39', 71, 71),
	(832, 1447, 5, NULL, NULL, NULL, NULL, '2024-04-16 20:51:25', '2024-04-16 20:51:25', 70, 70),
	(833, 1447, 19, NULL, NULL, NULL, NULL, '2024-04-16 20:51:32', '2024-04-16 20:51:32', 70, 70),
	(834, 1448, 19, NULL, NULL, NULL, NULL, '2024-04-16 20:52:53', '2024-04-16 20:52:53', 66, 66),
	(835, 1450, 20, NULL, NULL, NULL, NULL, '2024-04-16 21:05:26', '2024-04-16 21:05:26', 70, 70),
	(836, 1318, 19, NULL, NULL, NULL, NULL, '2024-04-16 21:06:39', '2024-04-16 21:06:39', 71, 71),
	(837, 1450, 19, NULL, NULL, NULL, NULL, '2024-04-16 21:06:46', '2024-04-16 21:06:46', 70, 70),
	(838, 1451, 20, NULL, NULL, NULL, NULL, '2024-04-16 21:14:47', '2024-04-16 21:14:47', 66, 66),
	(839, 1454, 13, NULL, NULL, NULL, NULL, '2024-04-16 21:23:08', '2024-04-16 21:23:08', 70, 70),
	(840, 1454, 5, NULL, NULL, NULL, NULL, '2024-04-16 21:23:19', '2024-04-16 21:23:19', 70, 70),
	(841, 1461, 21, NULL, NULL, NULL, NULL, '2024-04-17 07:48:21', '2024-04-17 07:48:21', 66, 66),
	(842, 1459, 16, NULL, NULL, NULL, NULL, '2024-04-17 09:23:03', '2024-04-17 09:23:03', 67, 67),
	(843, 1463, 5, NULL, NULL, NULL, NULL, '2024-04-17 09:49:50', '2024-04-17 09:49:50', 67, 67),
	(844, 1464, 19, NULL, NULL, NULL, NULL, '2024-04-17 10:53:42', '2024-04-17 10:53:42', 69, 69),
	(845, 809, 23, NULL, NULL, NULL, NULL, '2024-04-17 10:58:14', '2024-04-17 10:58:14', 70, 70),
	(846, 1466, 20, NULL, NULL, NULL, NULL, '2024-04-17 11:05:29', '2024-04-17 11:05:29', 69, 69),
	(847, 1469, 24, NULL, NULL, NULL, NULL, '2024-04-17 11:31:45', '2024-04-17 11:31:45', 69, 69),
	(848, 1456, 19, NULL, NULL, NULL, NULL, '2024-04-17 11:33:58', '2024-04-17 11:33:58', 67, 67),
	(849, 230, 19, NULL, NULL, NULL, NULL, '2024-04-17 11:41:34', '2024-04-17 11:41:34', 70, 70),
	(850, 1470, 19, NULL, NULL, NULL, NULL, '2024-04-17 11:44:25', '2024-04-17 11:44:25', 69, 69),
	(851, 894, 19, NULL, NULL, NULL, NULL, '2024-04-17 12:16:36', '2024-04-17 12:16:36', 67, 67),
	(852, 894, 21, NULL, NULL, NULL, NULL, '2024-04-17 12:16:50', '2024-04-17 12:16:50', 67, 67),
	(853, 325, 19, NULL, NULL, NULL, NULL, '2024-04-17 12:29:08', '2024-04-17 12:29:08', 70, 70),
	(854, 518, 8, NULL, NULL, NULL, NULL, '2024-04-17 12:51:19', '2024-04-17 12:51:19', 70, 70);


ALTER TABLE `marking`
	DROP COLUMN `center_id`,
	DROP COLUMN `completed_in_minute`,
	DROP COLUMN `physical_id`,
	DROP COLUMN `mental_id`,
	DROP COLUMN `state_id`,
	DROP COLUMN `cell_mark`,
	DROP COLUMN `trg_cell_mark`,
	DROP COLUMN `overall_std_id`;

CREATE TABLE IF NOT EXISTS `character_assessment_marking` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `recruit_id` int(11) NOT NULL,
  `mark` decimal(10,6) DEFAULT NULL,
  `weight` decimal(10,6) DEFAULT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `batch_id_role_id_recruit_id` (`batch_id`,`role_id`,`recruit_id`),
  KEY `batch_id` (`batch_id`),
  KEY `role_id` (`role_id`),
  KEY `recruit_id` (`recruit_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

CREATE TABLE IF NOT EXISTS `character_assessment_marking_lock` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL DEFAULT '1' COMMENT '''1''=''Locked'', ''2''=''Unlock Request''',
  `unlock_message` text DEFAULT NULL,
  `locked_at` datetime NOT NULL,
  `locked_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `role_id` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=COMPACT;

DROP TABLE `trade_event_mks_distr`;

DROP TABLE IF EXISTS `recruit`;
CREATE TABLE IF NOT EXISTS `recruit` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) unsigned NOT NULL,
  `appointment_id` int(11) unsigned DEFAULT NULL,
  `arms_svc_id` int(11) unsigned DEFAULT NULL,
  `bru_id` int(11) unsigned NOT NULL,
  `trade_id` int(11) unsigned DEFAULT NULL,
  `full_name` varchar(255) NOT NULL,
  `nick_name` varchar(255) DEFAULT NULL,
  `photo` text DEFAULT NULL,
  `recruit_no` varchar(255) DEFAULT NULL,
  `army_no` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `mobile_no` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `religion_id` int(11) NOT NULL,
  `cast` varchar(255) DEFAULT NULL,
  `blood_group_id` int(11) DEFAULT NULL,
  `birth_certificate_no` varchar(255) DEFAULT NULL,
  `nid_no` varchar(255) DEFAULT NULL,
  `height_feet` decimal(10,0) DEFAULT NULL,
  `height_inch` decimal(10,1) DEFAULT NULL,
  `indentification_mark` varchar(255) DEFAULT NULL,
  `interview_taken` enum('0','1') DEFAULT '0' COMMENT '0 => no , 1 => yes',
  `interview_remarks` text DEFAULT NULL,
  `status` enum('1','2') NOT NULL COMMENT '1 => active , 2 => inactive',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `batch_id` (`batch_id`),
  KEY `arms_svc_id` (`arms_svc_id`),
  KEY `trade_id` (`trade_id`),
  KEY `appointment_id` (`appointment_id`),
  KEY `bru_id` (`bru_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DELETE FROM `recruit`;

DROP TABLE IF EXISTS `appointment`;
CREATE TABLE IF NOT EXISTS `appointment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `information` text DEFAULT NULL,
  `type` enum('1','2') NOT NULL COMMENT '1 => general , 2 => battalion appointment',
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '1 => active , 2 => inactive',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

DELETE FROM `appointment`;
INSERT INTO `appointment` (`id`, `name`, `code`, `information`, `type`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'General Officer Commanding', 'GOC', NULL, '1', 1, '1', '2018-03-04 05:39:33', 1, '2021-02-02 02:16:59', 1),
	(2, 'Military Secretary', 'MS', NULL, '1', 2, '1', '2018-03-04 05:48:47', 1, '2019-09-20 19:38:12', 1),
	(3, 'Chief of Army Staff', 'CAS', NULL, '1', 3, '1', '2018-03-29 05:32:03', 3, '2019-07-04 17:47:41', 1),
	(4, 'Director', 'Dir', NULL, '1', 4, '1', '2018-04-02 10:07:40', 18, '2019-09-20 19:38:12', 18),
	(5, 'Commandant', 'Comdt', NULL, '1', 5, '1', '2018-04-02 10:08:30', 18, '2019-09-20 19:38:12', 18),
	(6, 'Commander', 'Comd', NULL, '1', 6, '1', '2018-04-02 10:08:55', 18, '2019-09-20 19:38:12', 18),
	(7, 'Chief Evaluator', 'CE', NULL, '1', 7, '1', '2018-04-02 10:09:47', 18, '2019-09-20 19:38:12', 18),
	(8, 'Chief of Doctrine Division', 'CODD', NULL, '1', 8, '1', '2018-04-02 10:10:04', 18, '2019-09-21 20:02:45', 18),
	(9, 'Chief Instructor', 'CI', NULL, '1', 9, '1', '2018-04-02 10:10:27', 18, '2019-09-20 19:38:12', 18),
	(10, 'Colonel Staff', 'Col Staff', NULL, '1', 10, '1', '2018-04-02 10:10:49', 18, '2019-09-20 19:38:12', 18),
	(11, 'General Staff Officer 1', 'GSO 1', NULL, '1', 11, '1', '2018-04-02 10:11:09', 18, '2019-09-20 19:38:12', 18),
	(12, 'General Staff Officer 1 (Coord)', 'GSO 1 (Coord)', NULL, '1', 12, '1', '2018-04-02 10:11:28', 18, '2019-09-20 19:38:12', 18),
	(13, 'General Staff Officer 1 (Trg)', 'GSO 1 (Trg)', NULL, '1', 13, '1', '2018-04-02 10:11:51', 18, '2019-09-20 19:38:12', 18),
	(14, 'General Staff Officer 1 (R&D)', 'GSO 1 (R&D)', NULL, '1', 14, '1', '2018-04-02 10:12:07', 18, '2019-09-20 19:38:12', 18),
	(15, 'General Staff Officer 2', 'GSO 2 (Coord)', NULL, '1', 15, '1', '2018-04-02 10:12:25', 18, '2019-09-20 19:38:12', 18),
	(16, 'General Staff Officer 2 (Training)', 'GSO 2 (Trg)', NULL, '1', 16, '1', '2018-04-05 13:30:05', 18, '2019-09-20 19:38:12', 18),
	(17, 'Officer In Charge', 'OIC', NULL, '1', 17, '1', '2018-04-08 14:20:13', 18, '2019-09-20 19:38:12', 18),
	(18, 'Adjutant', 'Adjt', NULL, '1', 18, '1', '2018-04-26 23:23:11', 26, '2019-09-21 20:02:45', 1),
	(19, 'Cell OIC', 'Cell OIC', NULL, '1', 19, '1', '2019-08-23 21:20:44', 1, '2023-12-24 06:42:44', 1),
	(20, 'Adjutant General', 'AG', NULL, '1', 20, '1', '2019-09-18 20:33:54', 1, '2019-09-18 20:35:31', 1),
	(21, 'General Officer Commanding ARTDOC', 'GOC ARTDOC', NULL, '1', 21, '1', '2019-09-18 20:34:31', 1, '2019-09-20 19:36:12', 1),
	(22, 'Chief of General Staff', 'CGS', NULL, '1', 22, '1', '2019-09-18 20:34:58', 1, '2019-09-20 19:35:27', 1),
	(23, 'Assistant Adjutant General', 'AAG', NULL, '1', 23, '1', '2019-09-18 20:37:08', 1, '2019-09-20 19:38:12', 1),
	(24, 'Deputy Assistant Adjutant General', 'DAAG', NULL, '1', 24, '1', '2019-09-18 20:38:02', 1, '2019-09-20 19:38:12', 1),
	(25, 'Coy Comd', 'Coy Comd', NULL, '1', 25, '1', '2019-09-18 20:39:53', 1, '2019-09-20 19:38:12', 1),
	(26, 'Education Officer', 'AEC', NULL, '1', 26, '1', '2021-02-02 02:46:19', 1, '2021-02-02 02:46:19', 1),
	(27, 'Female Rect OIC', 'Capt', NULL, '1', 27, '1', '2023-03-05 18:15:46', 1, '2023-03-05 18:16:17', 1),
	(28, 'Cell Clerk', 'Cell Clk', NULL, '1', 28, '1', '2023-12-24 06:48:51', 1, '2023-12-24 06:48:52', 1),
	(29, 'BSR', 'BSR', NULL, '2', 29, '1', '2024-03-12 15:29:24', 11, '2024-03-12 15:29:25', 11),
	(30, 'BASR', 'BASR', NULL, '2', 30, '1', '2024-03-12 15:30:27', 11, '2024-03-12 15:30:28', 11),
	(31, 'BQMRR', 'BQMRR', NULL, '2', 31, '1', '2024-03-12 15:31:02', 11, '2024-03-12 15:31:02', 11),
	(32, 'BCR', 'BCR', NULL, '2', 32, '1', '2024-03-12 15:33:00', 11, '2024-03-12 15:33:01', 11),
	(33, 'BGR', 'BGR', NULL, '2', 33, '1', '2024-03-12 15:33:17', 11, '2024-03-12 15:33:17', 11),
	(34, 'BAQMR', 'BAQMR', NULL, '2', 34, '1', '2024-03-12 15:33:44', 11, '2024-03-12 15:33:45', 11),
	(35, 'BACR', 'BACR', NULL, '2', 35, '1', '2024-03-12 15:35:24', 11, '2024-03-12 15:35:25', 11),
	(36, 'BAGR', 'BAGR', NULL, '2', 36, '1', '2024-03-12 15:43:29', 11, '2024-03-12 15:43:30', 11),
	(37, 'CSR', 'CSR', NULL, '2', 37, '1', '2024-03-12 15:44:49', 11, '2024-03-12 15:44:55', 11),
	(38, 'CASR', 'CASR', NULL, '2', 38, '1', '2024-03-12 15:44:49', 11, '2024-03-12 15:44:55', 11),
	(39, 'CQMR', 'CQMR', NULL, '2', 39, '1', '2024-03-12 15:46:54', 11, '2024-03-12 15:46:55', 11),
	(40, 'CAQMR', 'CAQMR', NULL, '2', 40, '1', '2024-03-12 15:47:20', 11, '2024-03-12 15:47:21', 11),
	(41, 'CCR', 'CCR', NULL, '2', 41, '1', '2024-03-12 15:49:24', 11, '2024-03-12 15:49:25', 11),
	(42, 'CACR', 'CACR', NULL, '2', 42, '1', '2024-03-12 15:50:20', 11, '2024-03-12 15:50:21', 11),
	(43, 'CGR', 'CGR', NULL, '2', 43, '1', '2024-03-12 15:50:41', 11, '2024-03-12 15:50:42', 11),
	(44, 'CAGR', 'CAGR', NULL, '2', 44, '1', '2024-03-12 15:51:02', 11, '2024-03-12 15:51:03', 11),
	(45, 'CDR', 'CDR', NULL, '2', 45, '1', '2024-03-12 15:56:33', 11, '2024-03-12 15:56:35', 11),
	(46, 'CADR', 'CADR', NULL, '2', 46, '1', '2024-03-12 15:56:55', 11, '2024-03-12 15:56:35', 11),
	(47, 'PSR', 'PSR', NULL, '2', 47, '1', '2024-03-12 15:57:36', 11, '2024-03-12 15:57:36', 11),
	(48, 'RECT', 'RECT', NULL, '2', 48, '1', '2024-03-12 15:58:06', 11, '2024-03-12 15:58:07', 11);

DROP TABLE IF EXISTS `recruit_to_punishment`;
CREATE TABLE IF NOT EXISTS `recruit_to_punishment` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `recruit_id` int(11) unsigned NOT NULL,
  `date` date NOT NULL,
  `punishment_id` int(11) unsigned NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

DELETE FROM `recruit_to_punishment`;

DROP TABLE IF EXISTS `trades`;
CREATE TABLE IF NOT EXISTS `trades` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `name_bn` varchar(255) DEFAULT NULL,
  `type` enum('1','2') NOT NULL COMMENT '1 => trade 1 , 2 => trade 2',
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '1 => active , 2 => inactive',
  `created_at` datetime NOT NULL,
  `created_by` int(11) unsigned NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

DELETE FROM `trades`;
INSERT INTO `trades` (`id`, `name`, `name_bn`, `type`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'OPR (AD)', NULL, '1', 1, '1', '2019-06-22 22:27:15', 1, '2024-09-02 12:24:50', 1),
	(2, 'OPR (Locating)', NULL, '1', 2, '1', '2019-06-22 22:27:15', 1, '2024-09-02 12:24:02', 1),
	(3, 'TA (Field)', NULL, '1', 3, '1', '2019-06-22 22:27:15', 1, '2024-09-02 12:24:02', 1),
	(4, 'TA (Locating)', NULL, '1', 4, '1', '2019-06-22 22:27:15', 1, '2024-09-02 12:24:02', 1),
	(5, 'DC (U)', NULL, '1', 5, '1', '2019-06-22 22:27:15', 1, '2024-09-02 12:24:02', 1),
	(6, 'DMT', NULL, '1', 6, '1', '2019-06-22 22:27:15', 1, '2024-09-02 12:24:02', 1),
	(7, 'GNR (Field)', NULL, '1', 7, '1', '2019-06-22 22:27:15', 1, '2024-09-02 12:24:02', 1),
	(8, 'GNR (AD)', NULL, '1', 8, '1', '2019-06-22 22:27:15', 1, '2024-09-02 12:24:02', 1),
	(9, 'CLK', NULL, '1', 9, '1', '2019-06-22 22:27:15', 1, '2024-09-02 12:24:02', 1),
	(10, 'Cook (U)', 'কুক (ইউ)', '2', 10, '1', '2019-06-22 22:27:15', 1, '2024-09-02 12:24:02', 1),
	(11, 'Cook (Mass)', 'কুক (মেস)', '2', 11, '1', '2019-06-22 22:30:40', 1, '2024-09-02 12:24:02', 1),
	(12, 'ENBR', NULL, '2', 12, '1', '2019-06-22 22:30:40', 1, '2024-09-02 12:24:02', 1),
	(13, 'Brassband', 'ব্রাসবেন্ড', '2', 13, '1', '2019-06-22 22:30:40', 1, '2024-09-02 12:24:02', 1),
	(14, 'Tailor', NULL, '2', 14, '1', '2019-07-12 08:23:53', 1, '2024-09-02 12:24:02', 1),
	(15, 'Carpenter', NULL, '2', 15, '1', '2019-07-12 08:23:53', 1, '2024-09-02 12:24:02', 1);

ALTER TABLE `event_marking_lock` DROP COLUMN `center_id`;

ALTER TABLE `particular_marking_lock` DROP COLUMN `center_id`;

ALTER TABLE `observation_marking`
	ADD UNIQUE INDEX `batch_id_recruit_id_observer_id` (`batch_id`, `recruit_id`, `observer_id`);

ALTER TABLE `observation_marking_lock`
	ADD UNIQUE INDEX `batch_id_observer_id` (`batch_id`, `observer_id`);

	ALTER TABLE `branch_to_batch`
	ADD UNIQUE INDEX `batch_id_branch_id` (`batch_id`, `branch_id`);

ALTER TABLE `batches`
	CHANGE COLUMN `status` `status` ENUM('0','1','2') NOT NULL DEFAULT '0' COMMENT '0 = InActive,1 = Active 2=Close' COLLATE 'utf8_unicode_ci' AFTER `short_info`;

DROP TABLE `drop_status`;

DROP TABLE IF EXISTS `drop_category`;
CREATE TABLE IF NOT EXISTS `drop_category` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `order` int(11) unsigned NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '1' COMMENT ' ''0'' => ''inactive'', ''1'' => ''active''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) unsigned NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

DELETE FROM `drop_category`;

INSERT INTO `drop_category` (`id`, `name`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'Runaway', 1, '1', '2024-09-11 12:08:47', 1, '2024-09-11 12:08:47', 1),
	(2, 'Exemption', 2, '1', '2024-09-11 12:11:56', 1, '2024-09-11 12:11:57', 1),
	(3, 'Dismissed', 3, '1', '2024-09-11 12:12:24', 1, '2024-09-11 12:12:25', 1),
	(4, 'Religate', 4, '1', '2024-09-11 12:12:46', 1, '2024-09-11 12:12:50', 1);

ALTER TABLE `recruit`
	ADD COLUMN `is_player` ENUM('0','1') NOT NULL COMMENT '0 => no , 1 => yes' COLLATE 'utf8mb4_unicode_ci' AFTER `interview_remarks`;

DROP TABLE IF EXISTS `drop_logs`;
CREATE TABLE IF NOT EXISTS `drop_logs` (
  `recruit_id` int(10) unsigned NOT NULL,
  `drop_category_id` int(10) unsigned NOT NULL,
  `date` date NOT NULL,
  `remarks` text DEFAULT NULL,
  `status` enum('1','2') NOT NULL COMMENT '''1'' => drafted, ''2'' => dropped',
  `updated_at` datetime NOT NULL,
  `updated_by` int(10) NOT NULL,
  PRIMARY KEY (`recruit_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

DELETE FROM `drop_logs`;

DROP TABLE IF EXISTS `rct_modify_position`;
CREATE TABLE IF NOT EXISTS `rct_modify_position` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `rect_id` int(11) NOT NULL,
  `system_position` int(50) DEFAULT NULL,
  `actual_position` int(50) DEFAULT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DELETE FROM `rct_modify_position`;

DROP TABLE IF EXISTS `rct_modify_position_lock`;
CREATE TABLE IF NOT EXISTS `rct_modify_position_lock` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch_id` int(11) NOT NULL,
  `status` enum('1','2') DEFAULT '1' COMMENT '1 =>''Lock'' , 2=>''Unlock Request''',
  `unlock_message` text DEFAULT NULL,
  `locked_at` datetime NOT NULL,
  `locked_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DELETE FROM `rct_modify_position_lock`;


DROP TABLE IF EXISTS `trade_distributions`;
CREATE TABLE IF NOT EXISTS `trade_distributions` (
  `batch_id` int(11) unsigned NOT NULL,
  `demand` text NOT NULL,
  `status` enum('0','1') NOT NULL COMMENT '1 : drafted, 2 = locked',
  `created_at` datetime NOT NULL,
  `created_by` int(11) unsigned NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) unsigned NOT NULL,
  PRIMARY KEY (`batch_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

DELETE FROM `trade_distributions`;
INSERT INTO `trade_distributions` (`batch_id`, `demand`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, '{"1":{"trade_id":"1","trade":"OPR (AD)","allocation":{"1":{"division_category_id":"1","division_category":"science","number":"6"},"2":{"division_category_id":"2","division_category":"non_science","number":null}},"player_acquisition":false},"2":{"trade_id":"2","trade":"OPR (Locating)","allocation":{"1":{"division_category_id":"1","division_category":"science","number":"3"},"2":{"division_category_id":"2","division_category":"non_science","number":null}},"player_acquisition":false},"3":{"trade_id":"3","trade":"TA (Field)","allocation":{"1":{"division_category_id":"1","division_category":"science","number":"23"},"2":{"division_category_id":"2","division_category":"non_science","number":null}},"player_acquisition":true},"4":{"trade_id":"4","trade":"TA (Locating)","allocation":{"1":{"division_category_id":"1","division_category":"science","number":"9"},"2":{"division_category_id":"2","division_category":"non_science","number":null}},"player_acquisition":false},"5":{"trade_id":"5","trade":"DC (U)","allocation":{"1":{"division_category_id":"1","division_category":"science","number":"63"},"2":{"division_category_id":"2","division_category":"non_science","number":null}},"player_acquisition":true},"6":{"trade_id":"6","trade":"DMT","allocation":{"1":{"division_category_id":"1","division_category":"science","number":"17"},"2":{"division_category_id":"2","division_category":"non_science","number":"210"}},"player_acquisition":true},"7":{"trade_id":"7","trade":"GNR (Field)","allocation":{"1":{"division_category_id":"1","division_category":"science","number":"35"},"2":{"division_category_id":"2","division_category":"non_science","number":"244"}},"player_acquisition":true},"8":{"trade_id":"8","trade":"GNR (AD)","allocation":{"1":{"division_category_id":"1","division_category":"science","number":"22"},"2":{"division_category_id":"2","division_category":"non_science","number":"134"}},"player_acquisition":true},"9":{"trade_id":"9","trade":"CLK","allocation":{"1":{"division_category_id":"1","division_category":"science","number":null},"2":{"division_category_id":"2","division_category":"non_science","number":"97"}},"player_acquisition":false}}', '0', '2024-10-14 11:22:18', 1, '2024-10-14 18:23:30', 1);

DROP TABLE IF EXISTS `rec_division`;
CREATE TABLE IF NOT EXISTS `rec_division` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  `category` enum('1','2') NOT NULL COMMENT '1: science, 2: non-science',
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '1 => ''Active'', ''2'' => ''Inactive''',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

DELETE FROM `rec_division`;
INSERT INTO `rec_division` (`id`, `name`, `category`, `order`, `status`) VALUES
	(1, 'Humanities', '2', 3, '1'),
	(2, 'Business Studies', '2', 2, '1'),
	(3, 'Science', '1', 1, '1'),
	(4, 'Technical', '2', 4, '1'),
	(5, 'Other', '2', 5, '1');


DROP TABLE IF EXISTS `unit`;
CREATE TABLE IF NOT EXISTS `unit` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `unit_branch_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;


DROP TABLE IF EXISTS `unit_branches`;
CREATE TABLE IF NOT EXISTS `unit_branches` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(20) NOT NULL,
  `order` int(11) NOT NULL,
  `status` enum('0','1') NOT NULL COMMENT '''0''=>''Inactive'', ''1''=>''Active''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

DELETE FROM `unit_branches`;
INSERT INTO `unit_branches` (`id`, `name`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'Field', 1, '1', '2024-10-16 17:12:39', 1, '2024-10-16 17:12:41', 1),
	(2, 'AD', 2, '1', '2024-10-16 17:23:18', 1, '2024-10-16 17:23:19', 1),
	(3, 'Locating', 3, '1', '2024-10-16 17:27:27', 1, '2024-10-16 17:27:28', 1);

-- Dumping data for table acns_db_old.unit: ~49 rows (approximately)
DELETE FROM `unit`;
INSERT INTO `unit` (`id`, `unit_branch_id`, `name`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 1, 'মুজিব রেজিঃ', 1, '1', '2020-10-13 07:03:38', 1, '2024-10-17 11:52:46', 1),
	(2, 1, 'রওশন আরা রেজিঃ', 2, '1', '2024-10-23 18:17:00', 1, '2024-10-23 18:17:01', 1),
	(3, 1, '৩ ফিল্ড', 2, '1', '2020-10-15 12:46:11', 1, '2024-10-17 11:53:29', 1),
	(5, 1, '৪ ফিল্ড', 3, '1', '2020-11-09 12:42:51', 1, '2024-10-17 11:53:44', 1),
	(6, 1, '৬ ফিল্ড', 4, '1', '2020-11-09 12:43:21', 1, '2024-10-17 11:54:03', 1),
	(7, 1, '৭ ফিল্ড', 5, '1', '2020-11-09 12:44:34', 1, '2024-10-17 11:54:19', 1),
	(8, 1, '৮ ফিল্ড', 6, '1', '2020-11-09 12:44:49', 1, '2024-10-17 11:54:53', 1),
	(9, 1, '৯ ফিল্ড', 7, '1', '2020-11-09 12:45:04', 1, '2024-10-17 11:56:03', 1),
	(10, 1, '১১ ফিল্ড', 8, '1', '2020-11-09 12:45:26', 1, '2024-10-17 11:56:20', 1),
	(11, 1, '12 ফিল্ড', 9, '1', '2020-12-30 12:56:09', 1, '2024-10-17 11:58:34', 1),
	(12, 1, '14 ফিল্ড', 10, '1', '2020-12-30 13:19:08', 1, '2024-10-17 11:58:46', 1),
	(13, 1, '15 ফিল্ড', 11, '1', '2020-12-30 13:19:46', 1, '2024-10-17 11:59:21', 1),
	(14, 1, '১৬ ফিল্ড', 12, '1', '2020-12-30 13:20:04', 1, '2024-10-17 11:59:34', 1),
	(15, 1, '১৭ ফিল্ড', 13, '1', '2020-12-30 13:20:17', 1, '2024-10-17 12:05:55', 1),
	(16, 1, '১৮ ফিল্ড', 14, '1', '2020-12-30 13:20:30', 1, '2024-10-17 12:09:51', 1),
	(17, 1, '২০ ফিল্ড', 15, '1', '2020-12-30 13:20:46', 1, '2024-10-17 12:10:08', 1),
	(18, 1, '২২ ফিল্ড', 16, '1', '2020-12-30 13:21:15', 1, '2024-10-17 12:10:17', 1),
	(19, 1, '২৩ ফিল্ড', 17, '1', '2020-12-30 13:21:33', 1, '2024-10-17 12:10:40', 1),
	(22, 1, '২৪ ফিল্ড', 18, '1', '2023-12-21 05:42:20', 1, '2024-10-17 12:11:01', 1),
	(23, 1, '২৬ ফিল্ড', 19, '1', '2024-10-17 12:11:43', 1, '2024-10-17 12:11:44', 1),
	(24, 1, '২৭ ফিল্ড', 20, '1', '2024-10-17 12:12:17', 1, '2024-10-17 12:12:17', 1),
	(25, 1, '৩০ ফিল্ড', 21, '1', '2024-10-17 12:12:30', 1, '2024-10-17 12:12:30', 1),
	(26, 1, '৩২ ফিল্ড', 22, '1', '2024-10-17 12:18:35', 1, '2024-10-17 12:18:35', 1),
	(27, 1, '৪০ ফিল্ড', 23, '1', '2024-10-17 12:18:50', 1, '2024-10-17 12:18:50', 1),
	(28, 1, '৪৫ এমএলারএস', 24, '1', '2024-10-17 12:19:57', 1, '2024-10-17 12:19:58', 1),
	(29, 1, '৪৯ ফিল্ড', 25, '1', '2024-10-17 12:20:13', 1, '2024-10-17 12:20:13', 1),
	(30, 1, '৫০ ফিল্ড', 26, '1', '2024-10-17 12:20:25', 1, '2024-10-17 12:20:25', 1),
	(31, 1, '১০ মিডিয়াম', 27, '1', '2024-10-17 12:31:20', 1, '2024-10-17 12:31:20', 1),
	(32, 1, '১৯ মিডিয়াম', 28, '1', '2024-10-17 12:31:36', 1, '2024-10-17 12:31:36', 1),
	(33, 1, '২৮ মিডিয়াম', 29, '1', '2024-10-17 12:31:57', 1, '2024-10-17 12:31:57', 1),
	(34, 1, '৪১ মিডিয়াম', 30, '1', '2024-10-17 12:32:23', 1, '2024-10-17 12:32:23', 1),
	(35, 1, '৫২ এমএলআরএস', 31, '1', '2024-10-17 12:33:10', 1, '2024-10-17 12:33:10', 1),
	(36, 1, '৪৭ মর্টার (সংযুক্ত)', 32, '1', '2024-10-17 12:41:19', 1, '2024-10-17 12:41:19', 1),
	(37, 1, '৫১ এমএলআরএস (সংযুক্ত)', 33, '1', '2024-10-17 12:42:16', 1, '2024-10-17 12:42:16', 1),
	(38, 2, '৫ এডি', 34, '1', '2024-10-17 12:42:58', 1, '2024-10-17 12:43:21', 1),
	(39, 2, '২১ এডি', 35, '1', '2024-10-17 12:43:13', 1, '2024-10-17 12:43:13', 1),
	(40, 2, '২৫ এডি', 36, '1', '2024-10-17 12:43:42', 1, '2024-10-17 12:44:38', 1),
	(41, 2, '৩৬ এডি', 37, '1', '2024-10-17 12:43:53', 1, '2024-10-17 12:44:55', 1),
	(42, 2, '৩৮  এডি', 38, '1', '2024-10-17 12:44:25', 1, '2024-10-17 12:44:25', 1),
	(43, 2, '৪৩ শোরাড', 39, '1', '2024-10-17 12:45:50', 1, '2024-10-17 12:45:50', 1),
	(44, 2, '৪৪ শোরাড', 40, '1', '2024-10-17 12:46:32', 1, '2024-10-17 12:46:32', 1),
	(45, 2, '৫৬ মিডিয়াম ব্যাটারী', 41, '1', '2024-10-17 12:46:54', 1, '2024-10-17 12:46:54', 1),
	(46, 2, '৪৮ এডি (সংযুক্ত)', 42, '1', '2024-10-17 12:47:13', 1, '2024-10-17 12:47:13', 1),
	(47, 2, '৫৭ এডি (সংযুক্ত)', 43, '1', '2024-10-17 12:47:48', 1, '2024-10-17 12:47:48', 1),
	(48, 2, '৬০ এসএএম (সংযুক্ত)', 44, '1', '2024-10-17 12:48:31', 1, '2024-10-17 12:48:31', 1),
	(49, 3, '২৯ লোকেটিং', 45, '1', '2024-10-17 12:48:56', 1, '2024-10-17 12:48:56', 1),
	(50, 3, '৩৫ লোকেটিং', 46, '1', '2024-10-17 12:49:13', 1, '2024-10-17 12:49:13', 1),
	(51, 3, '৩৯ লোকেটিং', 47, '1', '2024-10-17 12:49:34', 1, '2024-10-17 12:49:34', 1),
	(52, 3, '৪৬ লোকেটিং', 48, '1', '2024-10-17 12:49:54', 1, '2024-10-17 12:49:54', 1);

CREATE TABLE IF NOT EXISTS `unit_distributions` (
  `batch_id` int(11) unsigned NOT NULL,
  `demand` text NOT NULL,
  `status` enum('0','1') NOT NULL COMMENT '1 : drafted, 2 = locked',
  `created_at` datetime NOT NULL,
  `created_by` int(11) unsigned NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) unsigned NOT NULL,
  PRIMARY KEY (`batch_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

DELETE FROM `unit_distributions`;
INSERT INTO `unit_distributions` (`batch_id`, `demand`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, '{"1":{"unit_id":"1","unit_name":"\\u09ae\\u09c1\\u099c\\u09bf\\u09ac \\u09b0\\u09c7\\u099c\\u09bf\\u0983","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"1"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"2"},"6":{"trade_id":"6","trade_name":"DMT","number":"9"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"10"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"1"}}},"2":{"unit_id":"2","unit_name":"\\u09b0\\u0993\\u09b6\\u09a8 \\u0986\\u09b0\\u09be \\u09b0\\u09c7\\u099c\\u09bf\\u0983","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"0"},"6":{"trade_id":"6","trade_name":"DMT","number":"1"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"2"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"2"}}},"3":{"unit_id":"3","unit_name":"\\u09e9 \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"1"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"1"},"6":{"trade_id":"6","trade_name":"DMT","number":"5"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"16"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"2"}}},"5":{"unit_id":"5","unit_name":"\\u09ea \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"1"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"3"},"6":{"trade_id":"6","trade_name":"DMT","number":"1"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"5"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"1"}}},"6":{"unit_id":"6","unit_name":"\\u09ec \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"1"},"6":{"trade_id":"6","trade_name":"DMT","number":"0"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"9"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"2"}}},"7":{"unit_id":"7","unit_name":"\\u09ed \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"0"},"6":{"trade_id":"6","trade_name":"DMT","number":"4"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"6"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"1"}}},"8":{"unit_id":"8","unit_name":"\\u09ee \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"1"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"0"},"6":{"trade_id":"6","trade_name":"DMT","number":"1"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"4"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"2"}}},"9":{"unit_id":"9","unit_name":"\\u09ef \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"1"},"6":{"trade_id":"6","trade_name":"DMT","number":"3"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"17"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"1"}}},"10":{"unit_id":"10","unit_name":"\\u09e7\\u09e7 \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"2"},"6":{"trade_id":"6","trade_name":"DMT","number":"2"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"4"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"1"}}},"11":{"unit_id":"11","unit_name":"12 \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"1"},"6":{"trade_id":"6","trade_name":"DMT","number":"3"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"2"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"3"}}},"12":{"unit_id":"12","unit_name":"14 \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"1"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"0"},"6":{"trade_id":"6","trade_name":"DMT","number":"1"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"6"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"2"}}},"13":{"unit_id":"13","unit_name":"15 \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"2"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"2"},"6":{"trade_id":"6","trade_name":"DMT","number":"4"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"8"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"1"}}},"14":{"unit_id":"14","unit_name":"\\u09e7\\u09ec \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"2"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"2"},"6":{"trade_id":"6","trade_name":"DMT","number":"9"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"8"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"0"}}},"15":{"unit_id":"15","unit_name":"\\u09e7\\u09ed \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"1"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"1"},"6":{"trade_id":"6","trade_name":"DMT","number":"0"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"9"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"2"}}},"16":{"unit_id":"16","unit_name":"\\u09e7\\u09ee \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"1"},"6":{"trade_id":"6","trade_name":"DMT","number":"7"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"7"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"3"}}},"17":{"unit_id":"17","unit_name":"\\u09e8\\u09e6 \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"1"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"1"},"6":{"trade_id":"6","trade_name":"DMT","number":"4"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"5"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"2"}}},"18":{"unit_id":"18","unit_name":"\\u09e8\\u09e8 \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"1"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"1"},"6":{"trade_id":"6","trade_name":"DMT","number":"9"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"12"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"1"}}},"19":{"unit_id":"19","unit_name":"\\u09e8\\u09e9 \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"2"},"6":{"trade_id":"6","trade_name":"DMT","number":"3"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"4"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"1"}}},"22":{"unit_id":"22","unit_name":"\\u09e8\\u09ea \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"2"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"1"},"6":{"trade_id":"6","trade_name":"DMT","number":"1"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"3"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"1"}}},"23":{"unit_id":"23","unit_name":"\\u09e8\\u09ec \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"2"},"6":{"trade_id":"6","trade_name":"DMT","number":"5"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"4"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"2"}}},"24":{"unit_id":"24","unit_name":"\\u09e8\\u09ed \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"1"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"1"},"6":{"trade_id":"6","trade_name":"DMT","number":"7"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"15"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"3"}}},"25":{"unit_id":"25","unit_name":"\\u09e9\\u09e6 \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"1"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"0"},"6":{"trade_id":"6","trade_name":"DMT","number":"8"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"6"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"3"}}},"26":{"unit_id":"26","unit_name":"\\u09e9\\u09e8 \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"3"},"6":{"trade_id":"6","trade_name":"DMT","number":"0"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"6"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"2"}}},"27":{"unit_id":"27","unit_name":"\\u09ea\\u09e6 \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"1"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"1"},"6":{"trade_id":"6","trade_name":"DMT","number":"4"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"12"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"2"}}},"28":{"unit_id":"28","unit_name":"\\u09ea\\u09eb \\u098f\\u09ae\\u098f\\u09b2\\u09be\\u09b0\\u098f\\u09b8","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"0"},"6":{"trade_id":"6","trade_name":"DMT","number":"10"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"5"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"2"}}},"29":{"unit_id":"29","unit_name":"\\u09ea\\u09ef \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"1"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"0"},"6":{"trade_id":"6","trade_name":"DMT","number":"8"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"12"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"3"}}},"30":{"unit_id":"30","unit_name":"\\u09eb\\u09e6 \\u09ab\\u09bf\\u09b2\\u09cd\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"1"},"6":{"trade_id":"6","trade_name":"DMT","number":"8"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"8"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"1"}}},"31":{"unit_id":"31","unit_name":"\\u09e7\\u09e6 \\u09ae\\u09bf\\u09a1\\u09bf\\u09df\\u09be\\u09ae","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"1"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"2"},"6":{"trade_id":"6","trade_name":"DMT","number":"6"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"5"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"5"}}},"32":{"unit_id":"32","unit_name":"\\u09e7\\u09ef \\u09ae\\u09bf\\u09a1\\u09bf\\u09df\\u09be\\u09ae","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"2"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"2"},"6":{"trade_id":"6","trade_name":"DMT","number":"0"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"7"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"1"}}},"33":{"unit_id":"33","unit_name":"\\u09e8\\u09ee \\u09ae\\u09bf\\u09a1\\u09bf\\u09df\\u09be\\u09ae","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"2"},"6":{"trade_id":"6","trade_name":"DMT","number":"3"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"7"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"2"}}},"34":{"unit_id":"34","unit_name":"\\u09ea\\u09e7 \\u09ae\\u09bf\\u09a1\\u09bf\\u09df\\u09be\\u09ae","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"1"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"2"},"6":{"trade_id":"6","trade_name":"DMT","number":"4"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"9"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"2"}}},"35":{"unit_id":"35","unit_name":"\\u09eb\\u09e8 \\u098f\\u09ae\\u098f\\u09b2\\u0986\\u09b0\\u098f\\u09b8","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"1"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"2"},"6":{"trade_id":"6","trade_name":"DMT","number":"14"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"8"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"2"}}},"36":{"unit_id":"36","unit_name":"\\u09ea\\u09ed \\u09ae\\u09b0\\u09cd\\u099f\\u09be\\u09b0 (\\u09b8\\u0982\\u09af\\u09c1\\u0995\\u09cd\\u09a4)","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"0"},"6":{"trade_id":"6","trade_name":"DMT","number":"9"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"12"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"2"}}},"37":{"unit_id":"37","unit_name":"\\u09eb\\u09e7 \\u098f\\u09ae\\u098f\\u09b2\\u0986\\u09b0\\u098f\\u09b8 (\\u09b8\\u0982\\u09af\\u09c1\\u0995\\u09cd\\u09a4)","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"0"},"6":{"trade_id":"6","trade_name":"DMT","number":"10"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"24"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"0"}}},"38":{"unit_id":"38","unit_name":"\\u09eb \\u098f\\u09a1\\u09bf","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"3"},"6":{"trade_id":"6","trade_name":"DMT","number":"5"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":null},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"9"},"9":{"trade_id":"9","trade_name":"CLK","number":"3"}}},"39":{"unit_id":"39","unit_name":"\\u09e8\\u09e7 \\u098f\\u09a1\\u09bf","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"2"},"6":{"trade_id":"6","trade_name":"DMT","number":"3"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":null},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"14"},"9":{"trade_id":"9","trade_name":"CLK","number":"3"}}},"40":{"unit_id":"40","unit_name":"\\u09e8\\u09eb \\u098f\\u09a1\\u09bf","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"2"},"6":{"trade_id":"6","trade_name":"DMT","number":"1"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":null},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"16"},"9":{"trade_id":"9","trade_name":"CLK","number":"3"}}},"41":{"unit_id":"41","unit_name":"\\u09e9\\u09ec \\u098f\\u09a1\\u09bf","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"2"},"6":{"trade_id":"6","trade_name":"DMT","number":"1"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":null},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"14"},"9":{"trade_id":"9","trade_name":"CLK","number":"3"}}},"42":{"unit_id":"42","unit_name":"\\u09e9\\u09ee  \\u098f\\u09a1\\u09bf","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"3"},"6":{"trade_id":"6","trade_name":"DMT","number":"3"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":null},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"26"},"9":{"trade_id":"9","trade_name":"CLK","number":"1"}}},"43":{"unit_id":"43","unit_name":"\\u09ea\\u09e9 \\u09b6\\u09cb\\u09b0\\u09be\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"2"},"6":{"trade_id":"6","trade_name":"DMT","number":"2"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":null},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"18"},"9":{"trade_id":"9","trade_name":"CLK","number":"1"}}},"44":{"unit_id":"44","unit_name":"\\u09ea\\u09ea \\u09b6\\u09cb\\u09b0\\u09be\\u09a1","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"2"},"6":{"trade_id":"6","trade_name":"DMT","number":"5"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":null},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"12"},"9":{"trade_id":"9","trade_name":"CLK","number":"1"}}},"45":{"unit_id":"45","unit_name":"\\u09eb\\u09ec \\u09ae\\u09bf\\u09a1\\u09bf\\u09df\\u09be\\u09ae \\u09ac\\u09cd\\u09af\\u09be\\u099f\\u09be\\u09b0\\u09c0","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"0"},"6":{"trade_id":"6","trade_name":"DMT","number":"2"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":null},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"7"},"9":{"trade_id":"9","trade_name":"CLK","number":"1"}}},"46":{"unit_id":"46","unit_name":"\\u09ea\\u09ee \\u098f\\u09a1\\u09bf (\\u09b8\\u0982\\u09af\\u09c1\\u0995\\u09cd\\u09a4)","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"8"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"0"},"6":{"trade_id":"6","trade_name":"DMT","number":"11"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":null},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"12"},"9":{"trade_id":"9","trade_name":"CLK","number":"4"}}},"47":{"unit_id":"47","unit_name":"\\u09eb\\u09ed \\u098f\\u09a1\\u09bf (\\u09b8\\u0982\\u09af\\u09c1\\u0995\\u09cd\\u09a4)","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"0"},"6":{"trade_id":"6","trade_name":"DMT","number":"5"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":null},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"8"},"9":{"trade_id":"9","trade_name":"CLK","number":"4"}}},"48":{"unit_id":"48","unit_name":"\\u09ec\\u09e6 \\u098f\\u09b8\\u098f\\u098f\\u09ae (\\u09b8\\u0982\\u09af\\u09c1\\u0995\\u09cd\\u09a4)","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"0"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"0"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"1"},"6":{"trade_id":"6","trade_name":"DMT","number":"9"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":null},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"18"},"9":{"trade_id":"9","trade_name":"CLK","number":"5"}}},"49":{"unit_id":"49","unit_name":"\\u09e8\\u09ef \\u09b2\\u09cb\\u0995\\u09c7\\u099f\\u09bf\\u0982","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"1"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"2"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"1"},"6":{"trade_id":"6","trade_name":"DMT","number":"2"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"0"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"1"}}},"50":{"unit_id":"50","unit_name":"\\u09e9\\u09eb \\u09b2\\u09cb\\u0995\\u09c7\\u099f\\u09bf\\u0982","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"1"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"1"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"2"},"6":{"trade_id":"6","trade_name":"DMT","number":"7"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"0"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"2"}}},"51":{"unit_id":"51","unit_name":"\\u09e9\\u09ef \\u09b2\\u09cb\\u0995\\u09c7\\u099f\\u09bf\\u0982","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"2"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"3"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"2"},"6":{"trade_id":"6","trade_name":"DMT","number":"3"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"0"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"1"}}},"52":{"unit_id":"52","unit_name":"\\u09ea\\u09ec \\u09b2\\u09cb\\u0995\\u09c7\\u099f\\u09bf\\u0982","allocation":{"1":{"trade_id":"1","trade_name":"OPR (AD)","number":"0"},"2":{"trade_id":"2","trade_name":"OPR (Locating)","number":"1"},"3":{"trade_id":"3","trade_name":"TA (Field)","number":"0"},"4":{"trade_id":"4","trade_name":"TA (Locating)","number":"3"},"5":{"trade_id":"5","trade_name":"DC (U)","number":"1"},"6":{"trade_id":"6","trade_name":"DMT","number":"5"},"7":{"trade_id":"7","trade_name":"GNR (Field)","number":"0"},"8":{"trade_id":"8","trade_name":"GNR (AD)","number":"0"},"9":{"trade_id":"9","trade_name":"CLK","number":"3"}}}}', '0', '2024-10-29 16:18:17', 1, '2024-10-29 16:18:17', 1);

DROP TABLE IF EXISTS `recruit_to_trade`;
CREATE TABLE IF NOT EXISTS `recruit_to_trade` (
  `recruit_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `trade_id` int(11) unsigned NOT NULL,
  `trade_allocation_type` enum('1','2','3') NOT NULL COMMENT '1 : on-admission, 2 : requested, 3 : system',
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) unsigned NOT NULL,
  PRIMARY KEY (`recruit_id`) USING BTREE,
  KEY `trade_id` (`trade_id`),
  CONSTRAINT `FK_recruit_to_trade_recruit` FOREIGN KEY (`recruit_id`) REFERENCES `recruit` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_recruit_to_trade_trades` FOREIGN KEY (`trade_id`) REFERENCES `trades` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=COMPACT;

DELETE FROM `recruit_to_trade`;

DROP TABLE IF EXISTS `trade_distributions`;
CREATE TABLE IF NOT EXISTS `trade_distributions` (
  `batch_id` int(11) unsigned NOT NULL,
  `demand` text NOT NULL,
  `distribution` longblob DEFAULT NULL,
  `status` enum('1','2') NOT NULL COMMENT '1 : drafted, 2 = locked',
  `created_at` datetime NOT NULL,
  `created_by` int(11) unsigned NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) unsigned NOT NULL,
  PRIMARY KEY (`batch_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

DELETE FROM `trade_distributions`;

RENAME TABLE `unit` TO `units`;
ALTER TABLE `battery_to_squad` DROP COLUMN `center_id`;

DROP TABLE IF EXISTS `unit`;
DROP TABLE IF EXISTS `units`;
CREATE TABLE IF NOT EXISTS `units` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `unit_branch_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `order` int(11) NOT NULL,
  `status` enum('1','2') NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

DELETE FROM `units`;
INSERT INTO `units` (`id`, `unit_branch_id`, `name`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 1, 'মুজিব রেজিঃ', 1, '1', '2020-10-13 07:03:38', 1, '2024-10-17 11:52:46', 1),
	(2, 1, 'রওশন আরা রেজিঃ', 2, '1', '2024-10-23 18:17:00', 1, '2024-10-23 18:17:01', 1),
	(3, 1, '৩ ফিল্ড', 2, '1', '2020-10-15 12:46:11', 1, '2024-10-17 11:53:29', 1),
	(5, 1, '৪ ফিল্ড', 3, '1', '2020-11-09 12:42:51', 1, '2024-10-17 11:53:44', 1),
	(6, 1, '৬ ফিল্ড', 4, '1', '2020-11-09 12:43:21', 1, '2024-10-17 11:54:03', 1),
	(7, 1, '৭ ফিল্ড', 5, '1', '2020-11-09 12:44:34', 1, '2024-10-17 11:54:19', 1),
	(8, 1, '৮ ফিল্ড', 6, '1', '2020-11-09 12:44:49', 1, '2024-10-17 11:54:53', 1),
	(9, 1, '৯ ফিল্ড', 7, '1', '2020-11-09 12:45:04', 1, '2024-10-17 11:56:03', 1),
	(10, 1, '১১ ফিল্ড', 8, '1', '2020-11-09 12:45:26', 1, '2024-10-17 11:56:20', 1),
	(11, 1, '12 ফিল্ড', 9, '1', '2020-12-30 12:56:09', 1, '2024-10-17 11:58:34', 1),
	(12, 1, '14 ফিল্ড', 10, '1', '2020-12-30 13:19:08', 1, '2024-10-17 11:58:46', 1),
	(13, 1, '15 ফিল্ড', 11, '1', '2020-12-30 13:19:46', 1, '2024-10-17 11:59:21', 1),
	(14, 1, '১৬ ফিল্ড', 12, '1', '2020-12-30 13:20:04', 1, '2024-10-17 11:59:34', 1),
	(15, 1, '১৭ ফিল্ড', 13, '1', '2020-12-30 13:20:17', 1, '2024-10-17 12:05:55', 1),
	(16, 1, '১৮ ফিল্ড', 14, '1', '2020-12-30 13:20:30', 1, '2024-10-17 12:09:51', 1),
	(17, 1, '২০ ফিল্ড', 15, '1', '2020-12-30 13:20:46', 1, '2024-10-17 12:10:08', 1),
	(18, 1, '২২ ফিল্ড', 16, '1', '2020-12-30 13:21:15', 1, '2024-10-17 12:10:17', 1),
	(19, 1, '২৩ ফিল্ড', 17, '1', '2020-12-30 13:21:33', 1, '2024-10-17 12:10:40', 1),
	(22, 1, '২৪ ফিল্ড', 18, '1', '2023-12-21 05:42:20', 1, '2024-10-17 12:11:01', 1),
	(23, 1, '২৬ ফিল্ড', 19, '1', '2024-10-17 12:11:43', 1, '2024-10-17 12:11:44', 1),
	(24, 1, '২৭ ফিল্ড', 20, '1', '2024-10-17 12:12:17', 1, '2024-10-17 12:12:17', 1),
	(25, 1, '৩০ ফিল্ড', 21, '1', '2024-10-17 12:12:30', 1, '2024-10-17 12:12:30', 1),
	(26, 1, '৩২ ফিল্ড', 22, '1', '2024-10-17 12:18:35', 1, '2024-10-17 12:18:35', 1),
	(27, 1, '৪০ ফিল্ড', 23, '1', '2024-10-17 12:18:50', 1, '2024-10-17 12:18:50', 1),
	(28, 1, '৪৫ এমএলারএস', 24, '1', '2024-10-17 12:19:57', 1, '2024-10-17 12:19:58', 1),
	(29, 1, '৪৯ ফিল্ড', 25, '1', '2024-10-17 12:20:13', 1, '2024-10-17 12:20:13', 1),
	(30, 1, '৫০ ফিল্ড', 26, '1', '2024-10-17 12:20:25', 1, '2024-10-17 12:20:25', 1),
	(31, 1, '১০ মিডিয়াম', 27, '1', '2024-10-17 12:31:20', 1, '2024-10-17 12:31:20', 1),
	(32, 1, '১৯ মিডিয়াম', 28, '1', '2024-10-17 12:31:36', 1, '2024-10-17 12:31:36', 1),
	(33, 1, '২৮ মিডিয়াম', 29, '1', '2024-10-17 12:31:57', 1, '2024-10-17 12:31:57', 1),
	(34, 1, '৪১ মিডিয়াম', 30, '1', '2024-10-17 12:32:23', 1, '2024-10-17 12:32:23', 1),
	(35, 1, '৫২ এমএলআরএস', 31, '1', '2024-10-17 12:33:10', 1, '2024-10-17 12:33:10', 1),
	(36, 1, '৪৭ মর্টার (সংযুক্ত)', 32, '1', '2024-10-17 12:41:19', 1, '2024-10-17 12:41:19', 1),
	(37, 1, '৫১ এমএলআরএস (সংযুক্ত)', 33, '1', '2024-10-17 12:42:16', 1, '2024-10-17 12:42:16', 1),
	(38, 2, '৫ এডি', 34, '1', '2024-10-17 12:42:58', 1, '2024-10-17 12:43:21', 1),
	(39, 2, '২১ এডি', 35, '1', '2024-10-17 12:43:13', 1, '2024-10-17 12:43:13', 1),
	(40, 2, '২৫ এডি', 36, '1', '2024-10-17 12:43:42', 1, '2024-10-17 12:44:38', 1),
	(41, 2, '৩৬ এডি', 37, '1', '2024-10-17 12:43:53', 1, '2024-10-17 12:44:55', 1),
	(42, 2, '৩৮  এডি', 38, '1', '2024-10-17 12:44:25', 1, '2024-10-17 12:44:25', 1),
	(43, 2, '৪৩ শোরাড', 39, '1', '2024-10-17 12:45:50', 1, '2024-10-17 12:45:50', 1),
	(44, 2, '৪৪ শোরাড', 40, '1', '2024-10-17 12:46:32', 1, '2024-10-17 12:46:32', 1),
	(45, 2, '৫৬ মিডিয়াম ব্যাটারী', 41, '1', '2024-10-17 12:46:54', 1, '2024-10-17 12:46:54', 1),
	(46, 2, '৪৮ এডি (সংযুক্ত)', 42, '1', '2024-10-17 12:47:13', 1, '2024-10-17 12:47:13', 1),
	(47, 2, '৫৭ এডি (সংযুক্ত)', 43, '1', '2024-10-17 12:47:48', 1, '2024-10-17 12:47:48', 1),
	(48, 2, '৬০ এসএএম (সংযুক্ত)', 44, '1', '2024-10-17 12:48:31', 1, '2024-10-17 12:48:31', 1),
	(49, 3, '২৯ লোকেটিং', 45, '1', '2024-10-17 12:48:56', 1, '2024-10-17 12:48:56', 1),
	(50, 3, '৩৫ লোকেটিং', 46, '1', '2024-10-17 12:49:13', 1, '2024-10-17 12:49:13', 1),
	(51, 3, '৩৯ লোকেটিং', 47, '1', '2024-10-17 12:49:34', 1, '2024-10-17 12:49:34', 1),
	(52, 3, '৪৬ লোকেটিং', 48, '1', '2024-10-17 12:49:54', 1, '2024-10-17 12:49:54', 1);

DROP TABLE IF EXISTS `recruit_to_unit`;
CREATE TABLE IF NOT EXISTS `recruit_to_unit` (
  `recruit_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `unit_id` int(11) unsigned NOT NULL,
  `unit_allocation_type` enum('1','2') NOT NULL COMMENT '1 : requested, 2 : system',
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) unsigned NOT NULL,
  PRIMARY KEY (`recruit_id`) USING BTREE,
  KEY `trade_id` (`unit_id`) USING BTREE,
  CONSTRAINT `FK_recruit_to_unit_unit` FOREIGN KEY (`unit_id`) REFERENCES `unit` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `recruit_to_unit_ibfk_1` FOREIGN KEY (`recruit_id`) REFERENCES `recruit` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=COMPACT;

DROP TABLE IF EXISTS `unit_distributions`;
CREATE TABLE IF NOT EXISTS `unit_distributions` (
  `batch_id` int(11) unsigned NOT NULL,
  `demand` text NOT NULL,
  `distribution` longblob DEFAULT NULL,
  `status` enum('1','2') NOT NULL COMMENT '1 : drafted, 2 : locked',
  `created_at` datetime NOT NULL,
  `created_by` int(11) unsigned NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) unsigned NOT NULL,
  PRIMARY KEY (`batch_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

ALTER TABLE `course_report` DROP COLUMN `center_id`;

CREATE TABLE `activity_log` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	`log_type_id` INT(10) UNSIGNED NULL DEFAULT NULL COMMENT '"1"=>"User Login, LogOut"',
	`causer_type_id` INT(10) UNSIGNED NULL DEFAULT NULL,
	`causer_id` INT(10) UNSIGNED NULL DEFAULT NULL,
	`info` LONGTEXT NULL DEFAULT NULL COLLATE 'utf8mb4_bin',
	`log_date` DATE NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `causer` (`causer_type_id`, `causer_id`) USING BTREE,
	INDEX `log_type_id` (`log_type_id`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci' ENGINE=InnoDB AUTO_INCREMENT=1;

ALTER TABLE `recruit`
	DROP COLUMN `appointment_id`,
	DROP COLUMN `arms_svc_id`,
	DROP COLUMN `trade_id`,
	DROP COLUMN `nick_name`,
	DROP COLUMN `date_of_birth`,
	DROP COLUMN `email`,
	DROP COLUMN `cast`,
	DROP COLUMN `blood_group_id`,
	DROP COLUMN `birth_certificate_no`,
	DROP COLUMN `nid_no`,
	DROP COLUMN `indentification_mark`,
	DROP COLUMN `interview_taken`,
	DROP COLUMN `interview_remarks`;

ALTER TABLE `appointment` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `arms_service` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `batches` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `battery` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `battery_to_squad` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `board` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `branch` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `branch_to_batch` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `branch_to_subject` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `bru` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `center` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `character_assessment` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `character_assessment_marking` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `character_assessment_marking_lock` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `character_assessment_to_br_oic` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `character_assmt_wt_distr` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `configuration` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `country` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `course_report` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `dashboard_setup` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `districts` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `divisions` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `document` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `document_category` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `drop_category` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `drop_logs` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `event` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `event_marking_lock` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `event_wt_distr` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `gallery` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `instructor_wt_distr` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `major_event` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `marking` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `mark_limit` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `migrations` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `module` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `module_wt_distr` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `no_of_particular` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `observation_marking` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `observation_marking_lock` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `observation_wt_distr` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `observer` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `parade_state_parameters` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `parade_state_parameter_to_batch` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `particular` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `particular_marking_lock` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `particular_wt_distr` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `photo_album` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `post_code` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `punishments` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rank` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rct_modify_position` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rct_modify_position_lock` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rct_state` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `recruit` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `recruit_to_punishment` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `recruit_to_squad` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `recruit_to_trade` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `recruit_to_unit` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rect_oic_to_batch` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_academic_level` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_address` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_civil_case_category` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_division` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_edu_level` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_fm_close_relatives` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_fm_earning_info` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_fm_general_info` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_fm_member` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_fm_overseas_relatives` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_fm_serving_relatives` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_govt_job_experience` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_grade` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_health_profiles` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_profession` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_relations_close_relative` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_relations_family` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_skill` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_special_skill` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_student_academic_activities` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_student_political_activities` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `rec_verificaion_info` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `slider` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `squad` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `squad_inst_obsn_marking_lock` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `squad_to_batch` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `subject` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `subject_wt_distr` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `term` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `term_to_batch` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `term_to_event` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `term_to_particular` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `thana` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `trades` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `trade_distributions` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `training_year` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `units` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `unit_branches` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `unit_distributions` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `users` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';
ALTER TABLE `user_group` COLLATE='utf8mb4_unicode_ci', CONVERT TO CHARSET utf8mb4 COLLATE 'utf8mb4_unicode_ci';

CREATE TABLE `remarks` (
	`id` INT(10) NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`order` INT(10) NOT NULL,
	`status` ENUM('1','2') NOT NULL COMMENT '\'1\' =\'active\', \'2\'=\'inactive\'' COLLATE 'utf8mb4_unicode_ci',
	`created_at` DATETIME NOT NULL,
	`created_by` INT(10) NOT NULL,
	`updated_at` DATETIME NOT NULL,
	`updated_by` INT(10) NOT NULL,
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=InnoDB
;

CREATE TABLE `rec_personal_remarks` (
	`id` INT(11) NOT NULL AUTO_INCREMENT,
	`recruit_id` INT(11) NOT NULL,
	`personal_achievement` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
	`good_side` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
	`bad_side` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
	`others` TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
	`created_at` DATETIME NOT NULL,
	`created_by` INT(11) UNSIGNED NOT NULL,
	`updated_at` DATETIME NOT NULL,
	`updated_by` INT(11) UNSIGNED NOT NULL,
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=InnoDB
;


