-- Upgrade the existing equipment table.
-- Run after the facility zones migration.
-- Preserve existing equipment records and IDs.
-- Test against a fresh database before applying.

ALTER TABLE equipment
    ADD COLUMN zone_id INT(11) DEFAULT NULL,
    ADD COLUMN brand VARCHAR(60) DEFAULT NULL,
    ADD COLUMN last_serviced DATE DEFAULT NULL,
    ADD COLUMN notes VARCHAR(255) DEFAULT NULL,
    ADD COLUMN legacy_category VARCHAR(50) DEFAULT NULL,
    ADD COLUMN legacy_status VARCHAR(20) DEFAULT NULL;

-- Preserve original categories and statuses.
UPDATE equipment
SET legacy_category = category,
    legacy_status = status;

-- Temporarily support both old and new statuses.
ALTER TABLE equipment
MODIFY status ENUM(
    'available',
    'maintenance',
    'out_of_order',
    'retired',
    'working',
    'needs_service'
) NOT NULL DEFAULT 'available';

-- Convert categories.
UPDATE equipment
SET category = CASE
    WHEN LOWER(TRIM(category)) = 'cardio' THEN 'cardio'
    WHEN LOWER(TRIM(category)) IN ('strength', 'strength_machine')
        THEN 'strength_machine'
    WHEN LOWER(TRIM(category)) IN ('free weights', 'free_weights')
        THEN 'free_weights'
    WHEN LOWER(TRIM(category)) = 'functional' THEN 'functional'
    ELSE 'other'
END;

-- Keep retired equipment unavailable.
UPDATE equipment
SET notes = 'Previously marked as retired'
WHERE status = 'retired';

-- Convert statuses.
UPDATE equipment
SET status = CASE
    WHEN status = 'available' THEN 'working'
    WHEN status = 'maintenance' THEN 'needs_service'
    WHEN status = 'retired' THEN 'out_of_order'
    ELSE status
END;

-- Create a closed storage zone if required.
INSERT INTO facility_zones
    (name, location, capacity, description, status)
SELECT
    'Storage Room', 'Storage Room', 0,
    'Storage for unavailable equipment', 'closed'
WHERE NOT EXISTS (
    SELECT 1 FROM facility_zones
    WHERE name = 'Storage Room'
)
AND EXISTS (
    SELECT 1 FROM equipment
    WHERE LOWER(TRIM(location)) = 'storage room'
);

-- Connect existing equipment to its facility zone.
UPDATE equipment e
JOIN facility_zones z
    ON LOWER(z.name) = CASE
        WHEN LOWER(TRIM(e.location)) = 'free weights area'
            THEN 'free weights'
        ELSE LOWER(TRIM(e.location))
    END
SET e.zone_id = z.id;

-- Create a closed fallback zone for unmatched locations.
INSERT INTO facility_zones
    (name, location, capacity, description, status)
SELECT
    'Unassigned equipment', 'Unassigned', 0,
    'Equipment awaiting zone assignment', 'closed'
WHERE NOT EXISTS (
    SELECT 1 FROM facility_zones
    WHERE name = 'Unassigned equipment'
)
AND EXISTS (
    SELECT 1 FROM equipment WHERE zone_id IS NULL
);

UPDATE equipment
SET zone_id = (
    SELECT id FROM facility_zones
    WHERE name = 'Unassigned equipment'
)
WHERE zone_id IS NULL;

-- Apply the final table structure.
ALTER TABLE equipment
    MODIFY category ENUM(
        'cardio',
        'strength_machine',
        'free_weights',
        'functional',
        'other'
    ) NOT NULL,
    MODIFY status ENUM(
        'working',
        'needs_service',
        'out_of_order'
    ) NOT NULL DEFAULT 'working',
    MODIFY zone_id INT(11) NOT NULL,
    ADD CONSTRAINT fk_equipment_zone
        FOREIGN KEY (zone_id)
        REFERENCES facility_zones(id)
        ON DELETE RESTRICT;