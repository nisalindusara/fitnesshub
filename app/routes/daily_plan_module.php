<?php

// Daily plans (workout & meal plans)
// Clicking a client in My Clients opens their workout plan — ?member={id}
$router->get('/portal/clients/workout-plan', [WorkoutPlanController::class, 'showWorkoutPlanScreen'], 'manage_action_plans');
$router->post('/portal/clients/workout-plan/save', [WorkoutPlanController::class, 'saveWorkoutPlan'], 'manage_action_plans');
$router->post('/portal/clients/workout-plan/delete', [WorkoutPlanController::class, 'deleteWorkoutPlan'], 'manage_action_plans');

// Meal plan requests: members (not necessarily the instructor's clients) ask a specific instructor for a meal plan
$router->get('/portal/meal-plan-requests', [MealPlanRequestController::class, 'index'], 'manage_action_plans');
$router->get('/portal/meal-plan-requests/plan', [MealPlanRequestController::class, 'showMealPlanScreen'], 'manage_action_plans');
$router->post('/portal/meal-plan-requests/save', [MealPlanRequestController::class, 'saveMealPlan'], 'manage_action_plans');
$router->post('/portal/meal-plan-requests/delete', [MealPlanRequestController::class, 'deleteMealPlan'], 'manage_action_plans');

// Plans across all clients, and how well members stick to them
$router->get('/portal/action-plans', [ActionPlanController::class, 'showAssignedPlansScreen'], 'manage_action_plans');
$router->get('/portal/adherence', [ActionPlanController::class, 'showAdherenceScreen'], 'view_adherence');

// JSON
$router->get('/api/workout-plans/previous', [WorkoutPlanController::class, 'previousWorkoutPlan'], 'manage_action_plans');
$router->post('/api/exercises', [WorkoutPlanController::class, 'addLibraryExercise'], 'manage_action_plans');

// Exercise library: add, edit, remove and restore the exercises plans are built from
$router->get('/portal/exercises', [ExerciseLibraryController::class, 'index'], 'manage_action_plans');
$router->get('/portal/exercises/create', [ExerciseLibraryController::class, 'create'], 'manage_action_plans');
$router->post('/portal/exercises/store', [ExerciseLibraryController::class, 'store'], 'manage_action_plans');
$router->get('/portal/exercises/edit', [ExerciseLibraryController::class, 'edit'], 'manage_action_plans');
$router->post('/portal/exercises/update', [ExerciseLibraryController::class, 'update'], 'manage_action_plans');
$router->post('/portal/exercises/remove', [ExerciseLibraryController::class, 'remove'], 'manage_action_plans');
$router->post('/portal/exercises/restore', [ExerciseLibraryController::class, 'restore'], 'manage_action_plans');

// Member side of meal plan requests: ask an instructor, then change or cancel while pending
$router->get('/member/membership/meal-plan/requests', [MemberMealRequestController::class, 'index'], '@member');
$router->get('/member/membership/meal-plan/requests/new', [MemberMealRequestController::class, 'create'], '@member');
$router->post('/member/membership/meal-plan/requests/store', [MemberMealRequestController::class, 'store'], '@member');
$router->get('/member/membership/meal-plan/requests/edit', [MemberMealRequestController::class, 'edit'], '@member');
$router->post('/member/membership/meal-plan/requests/update', [MemberMealRequestController::class, 'update'], '@member');
$router->post('/member/membership/meal-plan/requests/cancel', [MemberMealRequestController::class, 'cancel'], '@member');
