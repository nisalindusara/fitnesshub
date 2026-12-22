-- Equipment module: facility zones.
-- Facility zones are areas of the gym such as cardio, free weights, or studios.
-- Equipment and the facility map are placed in a zone.

DROP TABLE IF EXISTS `facility_zones`;

-- Table structure for table `facility_zones`.
-- `capacity` is the maximum number of people the zone holds at once.
-- A closed zone remains listed for repairs but is not counted as available.

CREATE TABLE `facility_zones` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(60) NOT NULL,
    `location` VARCHAR(100) NOT NULL,
    `capacity` SMALLINT(5) UNSIGNED NOT NULL,
    `description` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('open','closed') NOT NULL DEFAULT 'open',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP(),
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP() ON UPDATE CURRENT_TIMESTAMP(),
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_facility_zones_name` (`name`),
    KEY `idx_facility_zones_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Facility zones: areas of The Fitness Hub floor.

INSERT INTO `facility_zones`
    (`id`, `name`, `location`, `capacity`, `description`, `status`)
VALUES
    (1, 'Cardio zone', 'Ground floor, east', 30, 'Treadmills, bikes, rowers and cross-trainers.', 'open'),
    (2, 'Free weights', 'Ground floor, west', 25, 'Dumbbells, barbells, benches and squat racks.', 'open'),
    (3, 'Machines', 'First floor', 20, 'Selectorised and plate-loaded strength machines.', 'open'),
    (4, 'Studio A', 'First floor', 20, 'Group classes and strength foundations sessions.', 'open'),
    (5, 'Studio C', 'First floor', 15, 'Spin studio.', 'closed');
