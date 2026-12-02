-- =====================================================================
-- Salt & Pepper Care - complete database schema
--
-- Import into an EMPTY database, for example:
--   mysql -u root -p -e "CREATE DATABASE portail_medical CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
--   mysql -u root -p portail_medical < database/schema.sql
--
-- No account is created here: run `php database/create_admin.php` afterwards.
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- Users & roles
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `users` (
  `id`                     INT NOT NULL AUTO_INCREMENT,
  `nom`                    VARCHAR(100) NOT NULL,
  `prenom`                 VARCHAR(100) NOT NULL,
  `email`                  VARCHAR(150) NOT NULL,
  `mot_de_passe`           VARCHAR(255) NOT NULL,
  `role`                   ENUM('patient', 'medecin', 'admin') NOT NULL DEFAULT 'patient',
  `admin_type`             ENUM('primary', 'secondary') DEFAULT NULL,
  `statut`                 ENUM('actif', 'inactif', 'en_attente', 'banni') NOT NULL DEFAULT 'actif',
  `avatar_url`             VARCHAR(255) DEFAULT NULL,
  `two_factor_code`        CHAR(64) DEFAULT NULL COMMENT 'SHA-256 of the current 2FA code',
  `two_factor_expires_at`  DATETIME DEFAULT NULL,
  `two_factor_attempts`    TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `date_creation`          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `date_modification`      DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_email` (`email`),
  KEY `idx_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `password_resets` (
  `id`          INT NOT NULL AUTO_INCREMENT,
  `user_id`     INT NOT NULL,
  `token_hash`  CHAR(64) NOT NULL COMMENT 'SHA-256 of the emailed token',
  `expires_at`  DATETIME NOT NULL,
  `used_at`     DATETIME DEFAULT NULL,
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_token_hash` (`token_hash`),
  KEY `idx_user` (`user_id`),
  CONSTRAINT `fk_resets_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `patients` (
  `id`                       INT NOT NULL AUTO_INCREMENT,
  `id_user`                  INT NOT NULL,
  `date_naissance`           DATE NOT NULL,
  `sexe`                     ENUM('M', 'F', 'Autre') NOT NULL,
  `telephone`                VARCHAR(20) DEFAULT NULL,
  `adresse`                  TEXT DEFAULT NULL,
  `numero_securite_sociale`  VARCHAR(20) DEFAULT NULL,
  `primary_account_id`       INT DEFAULT NULL COMMENT 'Family member: patients.id of the managing account',
  `relationship`             VARCHAR(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user` (`id_user`),
  KEY `idx_primary_account` (`primary_account_id`),
  CONSTRAINT `fk_patients_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_patients_primary` FOREIGN KEY (`primary_account_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `medecins` (
  `id`                     INT NOT NULL AUTO_INCREMENT,
  `id_user`                INT NOT NULL,
  `specialite`             VARCHAR(100) NOT NULL,
  `adresse_cabinet`        TEXT NOT NULL,
  `telephone`              VARCHAR(20) NOT NULL,
  `numero_ordre`           VARCHAR(50) DEFAULT NULL,
  `description`            TEXT DEFAULT NULL,
  `bio`                    TEXT DEFAULT NULL,
  `tarif_consultation`     DECIMAL(10, 2) DEFAULT NULL,
  `city`                   VARCHAR(100) DEFAULT 'Casablanca',
  `accepts_home_visits`    TINYINT(1) NOT NULL DEFAULT 0,
  `accepted_insurances`    JSON DEFAULT NULL COMMENT 'Array of insurances.code',
  `tele_offer`             TINYINT(1) NOT NULL DEFAULT 0,
  `email_notifications`    TINYINT(1) NOT NULL DEFAULT 1,
  `sms_notifications`      TINYINT(1) NOT NULL DEFAULT 0,
  `appointment_reminders`  TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user` (`id_user`),
  KEY `idx_specialite` (`specialite`),
  KEY `idx_city` (`city`),
  CONSTRAINT `fk_medecins_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Scheduling
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `disponibilites` (
  `id`               INT NOT NULL AUTO_INCREMENT,
  `id_medecin`       INT NOT NULL,
  `jour_semaine`     ENUM('lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche') NOT NULL,
  `heure_debut`      TIME NOT NULL,
  `heure_fin`        TIME NOT NULL,
  `date_specifique`  DATE DEFAULT NULL COMMENT 'NULL = every week, otherwise this date only',
  PRIMARY KEY (`id`),
  KEY `idx_medecin` (`id_medecin`),
  KEY `idx_jour` (`jour_semaine`),
  CONSTRAINT `fk_dispo_medecin` FOREIGN KEY (`id_medecin`) REFERENCES `medecins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `rendezvous` (
  `id`                        INT NOT NULL AUTO_INCREMENT,
  `id_patient`                INT NOT NULL,
  `id_medecin`                INT NOT NULL,
  `date_rdv`                  DATE NOT NULL,
  `heure_rdv`                 TIME NOT NULL,
  `statut`                    ENUM('en_attente', 'confirme', 'annule', 'termine') NOT NULL DEFAULT 'en_attente',
  `motif`                     TEXT DEFAULT NULL,
  `notes`                     TEXT DEFAULT NULL,
  `teleconsultation_url`      VARCHAR(512) DEFAULT NULL,
  `teleconsultation_token`    VARCHAR(64) DEFAULT NULL,
  `teleconsultation_enabled`  TINYINT(1) NOT NULL DEFAULT 0,
  `lab_results_file`          VARCHAR(255) DEFAULT NULL COMMENT 'File name in storage/lab_results',
  `date_creation`             DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `date_modification`         DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_patient` (`id_patient`),
  KEY `idx_medecin_date` (`id_medecin`, `date_rdv`),
  KEY `idx_statut` (`statut`),
  CONSTRAINT `fk_rdv_patient` FOREIGN KEY (`id_patient`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rdv_medecin` FOREIGN KEY (`id_medecin`) REFERENCES `medecins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `waitlists` (
  `id`                    INT NOT NULL AUTO_INCREMENT,
  `id_patient`            INT NOT NULL,
  `id_medecin`            INT NOT NULL,
  `preferred_date`        DATE DEFAULT NULL,
  `preferred_time_start`  TIME DEFAULT NULL,
  `preferred_time_end`    TIME DEFAULT NULL,
  `notified`              TINYINT(1) NOT NULL DEFAULT 0,
  `created_at`            DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_wait_patient` FOREIGN KEY (`id_patient`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_wait_medecin` FOREIGN KEY (`id_medecin`) REFERENCES `medecins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Medical records
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `medical_info` (
  `id`                   INT NOT NULL AUTO_INCREMENT,
  `user_id`              INT NOT NULL,
  `groupe_sanguin`       VARCHAR(5) DEFAULT NULL,
  `allergies`            TEXT DEFAULT NULL,
  `antecedents`          TEXT DEFAULT NULL,
  `traitements_actuels`  TEXT DEFAULT NULL,
  `medecin_traitant`     VARCHAR(100) DEFAULT NULL,
  `personne_contact`     VARCHAR(100) DEFAULT NULL,
  `telephone_contact`    VARCHAR(20) DEFAULT NULL,
  `created_at`           DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at`           DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user` (`user_id`),
  CONSTRAINT `fk_medinfo_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `dossiers` (
  `id`          INT NOT NULL AUTO_INCREMENT,
  `patient_id`  INT NOT NULL,
  `medecin_id`  INT NOT NULL,
  `titre`       VARCHAR(255) NOT NULL,
  `contenu`     TEXT DEFAULT NULL,
  `file_url`    VARCHAR(255) DEFAULT NULL COMMENT 'File name in storage/documents',
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_patient` (`patient_id`),
  CONSTRAINT `fk_dossiers_patient` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_dossiers_medecin` FOREIGN KEY (`medecin_id`) REFERENCES `medecins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ordonnances` (
  `id`                 INT NOT NULL AUTO_INCREMENT,
  `patient_id`         INT NOT NULL,
  `medecin_id`         INT NOT NULL,
  `texte`              TEXT NOT NULL,
  `date_prescription`  DATE NOT NULL,
  `statut`             VARCHAR(32) NOT NULL DEFAULT 'actif',
  PRIMARY KEY (`id`),
  KEY `idx_patient` (`patient_id`),
  CONSTRAINT `fk_ord_patient` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ord_medecin` FOREIGN KEY (`medecin_id`) REFERENCES `medecins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `analyses` (
  `id`             INT NOT NULL AUTO_INCREMENT,
  `patient_id`     INT NOT NULL,
  `medecin_id`     INT DEFAULT NULL,
  `type`           VARCHAR(128) NOT NULL,
  `resultat_url`   VARCHAR(512) DEFAULT NULL,
  `texte_extrait`  TEXT DEFAULT NULL,
  `date_resultat`  DATE DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_analyses_patient` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `vaccinations` (
  `id`                 INT NOT NULL AUTO_INCREMENT,
  `id_patient`         INT NOT NULL,
  `vaccine_name`       VARCHAR(100) NOT NULL,
  `date_administered`  DATE NOT NULL,
  `next_dose_date`     DATE DEFAULT NULL,
  `notes`              TEXT DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_vacc_patient` FOREIGN KEY (`id_patient`) REFERENCES `patients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `factures` (
  `id`          INT NOT NULL AUTO_INCREMENT,
  `patient_id`  INT NOT NULL,
  `montant`     DECIMAL(10, 2) NOT NULL,
  `statut`      VARCHAR(32) NOT NULL DEFAULT 'en_attente',
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `paid_at`     DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_factures_patient` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `reviews` (
  `id`          INT NOT NULL AUTO_INCREMENT,
  `id_patient`  INT NOT NULL,
  `id_medecin`  INT NOT NULL,
  `rating`      TINYINT UNSIGNED NOT NULL,
  `comment`     TEXT DEFAULT NULL,
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_patient_medecin` (`id_patient`, `id_medecin`),
  CONSTRAINT `fk_reviews_patient` FOREIGN KEY (`id_patient`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reviews_medecin` FOREIGN KEY (`id_medecin`) REFERENCES `medecins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Communication
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `messages` (
  `id`                INT NOT NULL AUTO_INCREMENT,
  `sender_user_id`    INT NOT NULL,
  `receiver_user_id`  INT NOT NULL,
  `sujet`             VARCHAR(255) DEFAULT NULL,
  `corps`             TEXT NOT NULL,
  `created_at`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `read_at`           DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_receiver` (`receiver_user_id`, `read_at`),
  CONSTRAINT `fk_msg_sender` FOREIGN KEY (`sender_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_msg_receiver` FOREIGN KEY (`receiver_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Medical Q&A forum (shown anonymously)
CREATE TABLE IF NOT EXISTS `questions` (
  `id`          INT NOT NULL AUTO_INCREMENT,
  `id_patient`  INT NOT NULL,
  `title`       VARCHAR(255) NOT NULL,
  `content`     TEXT NOT NULL,
  `specialty`   VARCHAR(100) DEFAULT NULL,
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_questions_patient` FOREIGN KEY (`id_patient`) REFERENCES `patients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `answers` (
  `id`           INT NOT NULL AUTO_INCREMENT,
  `id_question`  INT NOT NULL,
  `id_medecin`   INT NOT NULL,
  `content`      TEXT NOT NULL,
  `created_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_answers_question` FOREIGN KEY (`id_question`) REFERENCES `questions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_answers_medecin` FOREIGN KEY (`id_medecin`) REFERENCES `medecins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Privacy & audit
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `consents` (
  `id`          INT NOT NULL AUTO_INCREMENT,
  `user_id`     INT NOT NULL,
  `type`        VARCHAR(64) NOT NULL,
  `value`       TINYINT(1) NOT NULL DEFAULT 0,
  `updated_at`  DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user_type` (`user_id`, `type`),
  CONSTRAINT `fk_consents_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id`          INT NOT NULL AUTO_INCREMENT,
  `user_id`     INT DEFAULT NULL,
  `event_type`  VARCHAR(64) NOT NULL,
  `entity`      VARCHAR(64) DEFAULT NULL,
  `entity_id`   INT DEFAULT NULL,
  `payload`     TEXT DEFAULT NULL,
  `ip`          VARCHAR(64) DEFAULT NULL,
  `created_at`  DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_created` (`created_at`),
  KEY `idx_event` (`event_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Reference data (managed by admins)
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `insurances` (
  `code`  VARCHAR(50) NOT NULL,
  `nom`   VARCHAR(100) NOT NULL,
  PRIMARY KEY (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `symptoms` (
  `id`                      INT NOT NULL AUTO_INCREMENT,
  `nom`                     VARCHAR(255) NOT NULL,
  `description`             TEXT DEFAULT NULL,
  `specialite_recommandee`  VARCHAR(100) DEFAULT NULL,
  `gravite_level`           TINYINT UNSIGNED NOT NULL DEFAULT 1 COMMENT '1 = mild, 3 = urgent',
  `created_at`              DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `insurances` (`code`, `nom`) VALUES
  ('CNSS', 'CNSS'),
  ('CNOPS', 'CNOPS'),
  ('AXA', 'AXA Assurance'),
  ('WAFA', 'Wafa Assurance'),
  ('SANAD', 'Sanad'),
  ('ALLIANZ', 'Allianz'),
  ('SAHAM', 'Saham / Sanlam');

-- Only seeded when the table is empty, so the file can be re-run safely
INSERT INTO `symptoms` (`nom`, `description`, `specialite_recommandee`, `gravite_level`)
SELECT * FROM (
  SELECT 'Fièvre' AS nom, 'Température corporelle supérieure à 38°C' AS description, 'Médecine générale' AS spec, 2 AS level
  UNION ALL SELECT 'Toux', 'Toux sèche ou grasse persistante', 'Pneumologie', 1
  UNION ALL SELECT 'Fatigue', 'Sensation de fatigue intense et inexpliquée', 'Médecine générale', 1
  UNION ALL SELECT 'Maux de tête', 'Douleurs crâniennes persistantes', 'Neurologie', 1
  UNION ALL SELECT 'Difficultés respiratoires', 'Essoufflement au repos ou à l''effort', 'Pneumologie', 3
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM `symptoms`);

SET FOREIGN_KEY_CHECKS = 1;
