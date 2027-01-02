<?php

// Equipment (machines and gear, each placed in a facility zone)
$router->get('/portal/equipment', [EquipmentController::class, 'index'], 'manage_equipment');
$router->get('/portal/equipment/create', [EquipmentController::class, 'create'], 'manage_equipment');
$router->post('/portal/equipment/store', [EquipmentController::class, 'store'], 'manage_equipment');
$router->get('/portal/equipment/edit', [EquipmentController::class, 'edit'], 'manage_equipment');
$router->post('/portal/equipment/update', [EquipmentController::class, 'update'], 'manage_equipment');
$router->post('/portal/equipment/delete', [EquipmentController::class, 'delete'], 'manage_equipment');

// Facility map (each zone with its equipment status, and people in the gym now)
$router->get('/portal/facility-map', [EquipmentController::class, 'showFacilityMapScreen'], 'view_facility_map');

// Facility zones (areas of the gym that equipment is placed in)
$router->get('/portal/facility-zones', [FacilityZoneController::class, 'index'], 'manage_equipment');
$router->get('/portal/facility-zones/create', [FacilityZoneController::class, 'create'], 'manage_equipment');
$router->post('/portal/facility-zones/store', [FacilityZoneController::class, 'store'], 'manage_equipment');
$router->get('/portal/facility-zones/edit', [FacilityZoneController::class, 'edit'], 'manage_equipment');
$router->post('/portal/facility-zones/update', [FacilityZoneController::class, 'update'], 'manage_equipment');
$router->post('/portal/facility-zones/delete', [FacilityZoneController::class, 'delete'], 'manage_equipment');

// Maintenance records (service history of each piece of equipment)
$router->get('/portal/maintenance', [MaintenanceController::class, 'index'], 'manage_equipment');
$router->get('/portal/maintenance/create', [MaintenanceController::class, 'create'], 'manage_equipment');
$router->post('/portal/maintenance/store', [MaintenanceController::class, 'store'], 'manage_equipment');
$router->get('/portal/maintenance/edit', [MaintenanceController::class, 'edit'], 'manage_equipment');
$router->post('/portal/maintenance/update', [MaintenanceController::class, 'update'], 'manage_equipment');
$router->post('/portal/maintenance/delete', [MaintenanceController::class, 'delete'], 'manage_equipment');
