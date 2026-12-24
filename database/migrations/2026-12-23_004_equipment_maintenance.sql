-- Create the new equipment maintenance table.
-- Run after the equipment CRUD migration.
-- Preserve existing maintenance history.

CREATE TABLE equipment_maintenance (
    id INT(11) NOT NULL AUTO_INCREMENT,
    equipment_id INT(11) NOT NULL,
    service_date DATE NOT NULL,
    type ENUM('routine', 'repair', 'inspection') NOT NULL,
    description VARCHAR(255) NOT NULL,
    performed_by VARCHAR(100) DEFAULT NULL,
    cost DECIMAL(10,2) DEFAULT NULL,

    legacy_maintenance_type VARCHAR(20) DEFAULT NULL,
    legacy_next_due_on DATE DEFAULT NULL,
    legacy_recorded_by INT(11) DEFAULT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    KEY idx_maintenance_service_date (service_date),
    KEY fk_maintenance_equipment (equipment_id),

    CONSTRAINT fk_maintenance_equipment
        FOREIGN KEY (equipment_id)
        REFERENCES equipment(id)
        ON DELETE CASCADE

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;


-- Transfer existing maintenance records.

INSERT INTO equipment_maintenance (
    id,
    equipment_id,
    service_date,
    type,
    description,
    legacy_maintenance_type,
    legacy_next_due_on,
    legacy_recorded_by,
    created_at,
    updated_at
)
SELECT
    id,
    equipment_id,
    performed_on,
    CASE
        WHEN maintenance_type = 'servicing' THEN 'routine'
        WHEN maintenance_type = 'replacement' THEN 'repair'
        ELSE maintenance_type
    END,
    COALESCE(description, 'No description recorded'),
    maintenance_type,
    next_due_on,
    recorded_by,
    created_at,
    created_at
FROM equipment_maintenance_logs;