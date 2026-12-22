<?php

// Classes and their scheduled sessions
$router->get('/portal/classes', [ClassManagementController::class, 'index'], 'manage_classes');
$router->get('/portal/classes/create', [ClassManagementController::class, 'create'], 'manage_classes');
$router->get('/portal/classes/show', [ClassManagementController::class, 'show'], 'manage_classes');
$router->get('/portal/classes/sessions', [ClassManagementController::class, 'sessionsPending'], 'manage_classes');
$router->get('/portal/classes/sessions/create', [ClassManagementController::class, 'sessionsPending'], 'manage_classes');
$router->get('/portal/classes/sessions/show', [ClassManagementController::class, 'sessionsPending'], 'manage_classes');

$router->post('/portal/classes/save', [ClassManagementController::class, 'save'], 'manage_classes');
$router->post('/portal/classes/status', [ClassManagementController::class, 'status'], 'manage_classes');
$router->get('/portal/classes/image', [ClassManagementController::class, 'image'], 'manage_classes');

// Personal training bookings
$router->get('/portal/personal-training', [PersonalTrainingController::class, 'showPersonalTrainingScreen'], 'manage_personal_training');
