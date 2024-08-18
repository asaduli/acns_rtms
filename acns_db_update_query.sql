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
