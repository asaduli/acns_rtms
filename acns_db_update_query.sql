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
