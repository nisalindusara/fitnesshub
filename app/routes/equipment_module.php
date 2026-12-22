<?php

$router->get('/portal/equipment', [EquipmentController::class, 'showEquipmentScreen'], 'manage_equipment');
$router->get('/portal/facility-map', [EquipmentController::class, 'showFacilityMapScreen'], 'view_facility_map');

// Facility zones (areas of the gym that equipment is placed in)
$router->get('/portal/facility-zones', [FacilityZoneController::class, 'index'], 'manage_equipment');
$router->get('/portal/facility-zones/create', [FacilityZoneController::class, 'create'], 'manage_equipment');
$router->post('/portal/facility-zones/store', [FacilityZoneController::class, 'store'], 'manage_equipment');
$router->get('/portal/facility-zones/edit', [FacilityZoneController::class, 'edit'], 'manage_equipment');
$router->post('/portal/facility-zones/update', [FacilityZoneController::class, 'update'], 'manage_equipment');
$router->post('/portal/facility-zones/delete', [FacilityZoneController::class, 'delete'], 'manage_equipment');
