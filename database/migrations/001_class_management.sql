-- Class management upgrade for the existing dev schema (MariaDB 10.4+).
-- Back up first. Run once against dev's pre-upgrade schema, not the old feature-only schema.
-- DDL implicitly commits in MariaDB. Stop on errors; do not force the import.
-- Preflight: duplicate class names or shared work_session_id values must be resolved first.
-- SELECT name, COUNT(*) FROM classes GROUP BY name HAVING COUNT(*) > 1;
-- SELECT work_session_id, COUNT(*) FROM class_sessions WHERE work_session_id IS NOT NULL GROUP BY work_session_id HAVING COUNT(*) > 1;
-- SELECT id, capacity FROM classes WHERE capacity = 0;

-- Keep the existing instructor FK for legacy/default instructors, and keep fee for payments.
-- New class definitions may be created before an instructor is assigned.
ALTER TABLE `classes`
    DROP FOREIGN KEY `fk_classes_instructor`,
    MODIFY COLUMN `name` VARCHAR(120) NOT NULL,
    MODIFY COLUMN `instructor_id` INT(11) DEFAULT NULL,
    ADD COLUMN `category` VARCHAR(40) NOT NULL DEFAULT 'Other',
    ADD COLUMN `difficulty` ENUM('All Levels','Beginner','Intermediate','Advanced') NOT NULL DEFAULT 'All Levels',
    ADD COLUMN `duration` SMALLINT UNSIGNED NOT NULL DEFAULT 60,
    ADD COLUMN `image_mime` VARCHAR(32) DEFAULT NULL,
    ADD COLUMN `image_data` MEDIUMBLOB DEFAULT NULL,
    ADD COLUMN `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    ADD UNIQUE KEY `uq_class_name` (`name`),
    ADD CONSTRAINT `chk_class_capacity` CHECK (`capacity` > 0),
    ADD CONSTRAINT `chk_class_duration` CHECK (`duration` > 0),
    ADD CONSTRAINT `fk_classes_default_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

CREATE TABLE `halls` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(120) NOT NULL,
    `capacity` SMALLINT UNSIGNED NOT NULL,
    `status` ENUM('ACTIVE','INACTIVE') NOT NULL DEFAULT 'ACTIVE',
    PRIMARY KEY (`id`), UNIQUE KEY `uq_hall_name` (`name`),
    CONSTRAINT `chk_hall_capacity` CHECK (`capacity` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Retain session_date/start_time/end_time for existing attendance/check-in code.
-- New linked sessions must synchronize these fields with work_sessions in the scheduling service.
-- Legacy hall and work-session links may be NULL; never invent a hall or instructor assignment.
ALTER TABLE `class_sessions`
    ADD COLUMN `hall_id` INT DEFAULT NULL,
    ADD COLUMN `capacity` SMALLINT UNSIGNED DEFAULT NULL;

-- Capacity is initialized from the current class default, not historical booking counts.
UPDATE `class_sessions` cs JOIN `classes` c ON c.id = cs.class_id
    SET cs.capacity = c.capacity WHERE cs.capacity IS NULL;

ALTER TABLE `class_sessions`
    MODIFY COLUMN `capacity` SMALLINT UNSIGNED NOT NULL,
    DROP FOREIGN KEY `fk_class_sessions_work_session`,
    ADD UNIQUE KEY `uq_class_work_session` (`work_session_id`),
    ADD KEY `idx_class_sessions_class` (`class_id`, `status`),
    ADD KEY `idx_class_sessions_hall` (`hall_id`, `status`),
    ADD CONSTRAINT `chk_session_capacity` CHECK (`capacity` > 0),
    ADD CONSTRAINT `fk_cs_work_session_restrict` FOREIGN KEY (`work_session_id`) REFERENCES `work_sessions` (`id`) ON DELETE RESTRICT,
    ADD CONSTRAINT `fk_cs_hall` FOREIGN KEY (`hall_id`) REFERENCES `halls` (`id`) ON DELETE RESTRICT;

-- A booking is a seat for one specific occurrence, not a class enrollment or payment.
-- Actual attendance remains in the existing attendance table.
CREATE TABLE `class_bookings` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `class_session_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `status` ENUM('CONFIRMED','CANCELLED') NOT NULL DEFAULT 'CONFIRMED',
    `booked_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`), UNIQUE KEY `uq_class_booking` (`class_session_id`, `user_id`),
    KEY `idx_cb_user_status` (`user_id`, `status`),
    CONSTRAINT `fk_cb_session` FOREIGN KEY (`class_session_id`) REFERENCES `class_sessions` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_cb_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
