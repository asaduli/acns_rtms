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


