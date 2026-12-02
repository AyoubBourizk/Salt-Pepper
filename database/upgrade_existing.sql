-- =====================================================================
-- Upgrade an EXISTING development database (built with the old
-- sql/database.sql + update_db.php scripts) to the current schema.
--
-- Written for MariaDB (the database bundled with XAMPP), which supports
-- "ADD COLUMN IF NOT EXISTS". Run it, then run database/schema.sql to
-- create any missing table:
--
--   mysql -u root -p portail_medical < database/upgrade_existing.sql
--   mysql -u root -p portail_medical < database/schema.sql
--
-- New installations only need database/schema.sql.
-- =====================================================================

SET NAMES utf8mb4;

-- users ---------------------------------------------------------------
ALTER TABLE `users`
  MODIFY `statut` ENUM('actif', 'inactif', 'en_attente', 'banni') NOT NULL DEFAULT 'actif',
  ADD COLUMN IF NOT EXISTS `admin_type` ENUM('primary', 'secondary') DEFAULT NULL AFTER `role`,
  ADD COLUMN IF NOT EXISTS `avatar_url` VARCHAR(255) DEFAULT NULL AFTER `statut`,
  ADD COLUMN IF NOT EXISTS `two_factor_code` CHAR(64) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `two_factor_expires_at` DATETIME DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `two_factor_attempts` TINYINT UNSIGNED NOT NULL DEFAULT 0;

-- 2FA codes are now stored hashed: widen the column and drop pending plain codes
ALTER TABLE `users` MODIFY `two_factor_code` CHAR(64) DEFAULT NULL;
UPDATE `users` SET `two_factor_code` = NULL, `two_factor_expires_at` = NULL;

-- Existing admins without a type become primary admins
UPDATE `users` SET `admin_type` = 'primary' WHERE `role` = 'admin' AND `admin_type` IS NULL;

-- patients ------------------------------------------------------------
ALTER TABLE `patients`
  ADD COLUMN IF NOT EXISTS `primary_account_id` INT DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `relationship` VARCHAR(50) DEFAULT NULL;

-- medecins ------------------------------------------------------------
ALTER TABLE `medecins`
  ADD COLUMN IF NOT EXISTS `bio` TEXT DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `city` VARCHAR(100) DEFAULT 'Casablanca',
  ADD COLUMN IF NOT EXISTS `accepts_home_visits` TINYINT(1) NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS `accepted_insurances` JSON DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `tele_offer` TINYINT(1) NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS `email_notifications` TINYINT(1) NOT NULL DEFAULT 1,
  ADD COLUMN IF NOT EXISTS `sms_notifications` TINYINT(1) NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS `appointment_reminders` TINYINT(1) NOT NULL DEFAULT 1;

-- rendezvous ----------------------------------------------------------
ALTER TABLE `rendezvous`
  ADD COLUMN IF NOT EXISTS `teleconsultation_url` VARCHAR(512) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `teleconsultation_token` VARCHAR(64) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `teleconsultation_enabled` TINYINT(1) NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS `lab_results_file` VARCHAR(255) DEFAULT NULL;

-- dossiers ------------------------------------------------------------
ALTER TABLE `dossiers`
  ADD COLUMN IF NOT EXISTS `medecin_id` INT DEFAULT NULL AFTER `patient_id`,
  ADD COLUMN IF NOT EXISTS `file_url` VARCHAR(255) DEFAULT NULL;

-- audit_logs: 2FA / reset codes must never be stored ------------------
ALTER TABLE `audit_logs` DROP COLUMN IF EXISTS `code_2fa`;

-- medical_info: one row per user (keep the most recent one) -----------
DELETE m1 FROM `medical_info` m1
JOIN `medical_info` m2 ON m1.user_id = m2.user_id AND m1.id < m2.id;
ALTER TABLE `medical_info` ADD UNIQUE INDEX IF NOT EXISTS `uniq_user` (`user_id`);

-- insurances: column "name" renamed to "nom" --------------------------
CREATE TABLE IF NOT EXISTS `insurances` (`code` VARCHAR(50) NOT NULL PRIMARY KEY, `nom` VARCHAR(100) NOT NULL);
ALTER TABLE `insurances` CHANGE COLUMN IF EXISTS `name` `nom` VARCHAR(100) NOT NULL;
UPDATE `insurances` SET `code` = UPPER(`code`);

-- symptoms: recommended specialty -------------------------------------
CREATE TABLE IF NOT EXISTS `symptoms` (`id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY, `nom` VARCHAR(255) NOT NULL);
ALTER TABLE `symptoms`
  ADD COLUMN IF NOT EXISTS `description` TEXT DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `specialite_recommandee` VARCHAR(100) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `gravite_level` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  ADD COLUMN IF NOT EXISTS `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;

-- The old, unused forum tables (the forum uses questions/answers)
DROP TABLE IF EXISTS `forum_replies`;
DROP TABLE IF EXISTS `forum_posts`;
