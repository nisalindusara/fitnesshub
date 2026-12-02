-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 28, 2026 at 05:02 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fitnesshub_db`
--
CREATE DATABASE IF NOT EXISTS `fitnesshub_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `fitnesshub_db`;

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

DROP TABLE IF EXISTS `attendance`;
CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `class_id` int(11) DEFAULT NULL,
  `check_in_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `check_out_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `user_id`, `class_id`, `check_in_at`, `check_out_at`) VALUES
(1, 1, NULL, '2026-09-27 06:39:45', '2026-09-27 06:39:53'),
(2, 11, NULL, '2026-09-27 07:00:02', '2026-09-27 07:00:10'),
(3, 11, NULL, '2026-09-27 07:00:24', '2026-09-27 07:05:11'),
(4, 1, NULL, '2026-09-27 07:05:01', '2026-09-27 07:05:21'),
(5, 1, NULL, '2026-09-27 07:06:26', '2026-09-27 08:46:48'),
(6, 11, NULL, '2026-09-27 07:06:38', '2026-09-27 09:46:50'),
(7, 17, NULL, '2026-09-27 16:00:52', '2026-09-27 16:03:20');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

DROP TABLE IF EXISTS `classes`;
CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `instructor_id` int(11) NOT NULL,
  `status` enum('ACTIVE','INACTIVE') NOT NULL DEFAULT 'ACTIVE',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `name`, `description`, `instructor_id`, `status`, `created_at`) VALUES
(1, 'Yoga Basics', 'Beginner-friendly yoga session', 12, 'ACTIVE', '2026-09-27 09:44:54');

-- --------------------------------------------------------

--
-- Table structure for table `class_enrollments`
--

DROP TABLE IF EXISTS `class_enrollments`;
CREATE TABLE `class_enrollments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `status` enum('ACTIVE','CANCELLED') NOT NULL DEFAULT 'ACTIVE',
  `enrolled_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class_enrollments`
--

INSERT INTO `class_enrollments` (`id`, `user_id`, `class_id`, `status`, `enrolled_at`) VALUES
(1, 11, 1, 'ACTIVE', '2026-09-27 09:44:55'),
(2, 17, 1, 'ACTIVE', '2026-09-27 16:03:06');

-- --------------------------------------------------------

--
-- Table structure for table `class_payments`
--

DROP TABLE IF EXISTS `class_payments`;
CREATE TABLE `class_payments` (
  `payment_id` int(11) NOT NULL,
  `class_fee_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `class_sessions`
--

DROP TABLE IF EXISTS `class_sessions`;
CREATE TABLE `class_sessions` (
  `id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `session_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `status` enum('SCHEDULED','CANCELLED','COMPLETED') NOT NULL DEFAULT 'SCHEDULED',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class_sessions`
--

INSERT INTO `class_sessions` (`id`, `class_id`, `session_date`, `start_time`, `end_time`, `status`, `created_at`) VALUES
(1, 1, '2026-09-27', '18:00:00', '19:00:00', 'SCHEDULED', '2026-09-27 09:44:54');

-- --------------------------------------------------------

--
-- Table structure for table `exercises`
--

DROP TABLE IF EXISTS `exercises`;
CREATE TABLE `exercises` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `muscle_group` varchar(30) NOT NULL,
  `equipment` varchar(30) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exercises`
--

INSERT INTO `exercises` (`id`, `name`, `muscle_group`, `equipment`, `is_active`, `created_at`) VALUES
(1, 'Barbell bench press', 'Chest', 'Barbell', 1, '2026-09-27 16:40:35'),
(2, 'Incline dumbbell press', 'Chest', 'Dumbbell', 1, '2026-09-27 16:40:35'),
(3, 'Dumbbell fly', 'Chest', 'Dumbbell', 1, '2026-09-27 16:40:35'),
(4, 'Push-up', 'Chest', 'Bodyweight', 1, '2026-09-27 16:40:35'),
(5, 'Cable crossover', 'Chest', 'Cable', 1, '2026-09-27 16:40:35'),
(6, 'Seated cable row', 'Back', 'Cable', 1, '2026-09-27 16:40:35'),
(7, 'Lat pulldown', 'Back', 'Cable', 1, '2026-09-27 16:40:35'),
(8, 'Pull-up', 'Back', 'Bodyweight', 1, '2026-09-27 16:40:35'),
(9, 'Bent-over barbell row', 'Back', 'Barbell', 1, '2026-09-27 16:40:35'),
(10, 'Chest-supported row', 'Back', 'Dumbbell', 1, '2026-09-27 16:40:35'),
(11, 'Barbell back squat', 'Legs', 'Barbell', 1, '2026-09-27 16:40:35'),
(12, 'Romanian deadlift', 'Legs', 'Barbell', 1, '2026-09-27 16:40:35'),
(13, 'Walking lunge', 'Legs', 'Dumbbell', 1, '2026-09-27 16:40:35'),
(14, 'Leg press', 'Legs', 'Machine', 1, '2026-09-27 16:40:35'),
(15, 'Lying leg curl', 'Legs', 'Machine', 1, '2026-09-27 16:40:35'),
(16, 'Standing calf raise', 'Legs', 'Machine', 1, '2026-09-27 16:40:35'),
(17, 'Bulgarian split squat', 'Legs', 'Dumbbell', 1, '2026-09-27 16:40:35'),
(18, 'Goblet squat', 'Legs', 'Kettlebell', 1, '2026-09-27 16:40:35'),
(19, 'Trap bar deadlift', 'Legs', 'Barbell', 1, '2026-09-27 16:40:35'),
(20, 'Seated shoulder press', 'Shoulders', 'Dumbbell', 1, '2026-09-27 16:40:35'),
(21, 'Lateral raise', 'Shoulders', 'Dumbbell', 1, '2026-09-27 16:40:35'),
(22, 'Face pull', 'Shoulders', 'Cable', 1, '2026-09-27 16:40:35'),
(23, 'Overhead barbell press', 'Shoulders', 'Barbell', 1, '2026-09-27 16:40:35'),
(24, 'Rope tricep pushdown', 'Arms', 'Cable', 1, '2026-09-27 16:40:35'),
(25, 'Hammer curl', 'Arms', 'Dumbbell', 1, '2026-09-27 16:40:35'),
(26, 'Barbell curl', 'Arms', 'Barbell', 1, '2026-09-27 16:40:35'),
(27, 'Overhead tricep extension', 'Arms', 'Dumbbell', 1, '2026-09-27 16:40:35'),
(28, 'Plank', 'Core', 'Bodyweight', 1, '2026-09-27 16:40:35'),
(29, 'Hanging leg raise', 'Core', 'Bodyweight', 1, '2026-09-27 16:40:35'),
(30, 'Cable woodchop', 'Core', 'Cable', 1, '2026-09-27 16:40:35'),
(31, 'Farmer carry', 'Core', 'Dumbbell', 1, '2026-09-27 16:40:35'),
(32, 'Treadmill intervals', 'Cardio', 'Machine', 1, '2026-09-27 16:40:35'),
(33, 'Rowing machine', 'Cardio', 'Machine', 1, '2026-09-27 16:40:35'),
(34, 'Assault bike sprint', 'Cardio', 'Machine', 1, '2026-09-27 16:40:35'),
(35, 'Hip flow sequence', 'Mobility', 'Bodyweight', 1, '2026-09-27 16:40:35'),
(36, 'Thoracic rotation', 'Mobility', 'Bodyweight', 1, '2026-09-27 16:40:35');

-- --------------------------------------------------------

--
-- Table structure for table `instructor_clients`
--

DROP TABLE IF EXISTS `instructor_clients`;
CREATE TABLE `instructor_clients` (
  `id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `client_type` enum('1-on-1','group') NOT NULL DEFAULT '1-on-1',
  `status` enum('active','paused') NOT NULL DEFAULT 'active',
  `flag_title` varchar(100) DEFAULT NULL,
  `flag_note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `instructor_clients`
--

INSERT INTO `instructor_clients` (`id`, `instructor_id`, `member_id`, `client_type`, `status`, `flag_title`, `flag_note`, `created_at`) VALUES
(1, 12, 1, '1-on-1', 'active', 'Shoulder flag on file', 'Keep overhead pressing under 12 reps and check form on Friday.', '2026-09-01 09:00:00'),
(2, 12, 11, 'group', 'active', NULL, NULL, '2026-09-24 09:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `leave_requests`
--

DROP TABLE IF EXISTS `leave_requests`;
CREATE TABLE `leave_requests` (
  `id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `leave_type` enum('planned','immediate') NOT NULL,
  `reason` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('pending','approved','rejected','cancelled') NOT NULL DEFAULT 'pending',
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp(),
  `decided_by` int(11) DEFAULT NULL,
  `decided_at` datetime DEFAULT NULL,
  `cancelled_by` int(11) DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leave_requests`
--

INSERT INTO `leave_requests` (`id`, `instructor_id`, `leave_type`, `reason`, `start_date`, `end_date`, `status`, `submitted_at`, `decided_by`, `decided_at`, `cancelled_by`, `cancelled_at`) VALUES
(1, 20, 'planned', 'Family holiday', '2026-10-14', '2026-10-18', 'pending', '2026-09-21 10:05:00', NULL, NULL, NULL, NULL),
(2, 20, 'immediate', 'Family emergency', '2026-09-28', '2026-09-28', 'pending', '2026-09-27 08:16:00', NULL, NULL, NULL, NULL),
(3, 20, 'planned', 'Fitness conference', '2026-10-05', '2026-10-06', 'approved', '2026-09-15 09:30:00', 10, '2026-09-20 16:42:00', NULL, NULL),
(4, 20, 'immediate', 'Feeling unwell', '2026-09-21', '2026-09-21', 'rejected', '2026-09-21 07:10:00', 10, '2026-09-21 07:25:00', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `leave_request_sessions`
--

DROP TABLE IF EXISTS `leave_request_sessions`;
CREATE TABLE `leave_request_sessions` (
  `id` int(11) NOT NULL,
  `leave_request_id` int(11) NOT NULL,
  `work_session_id` int(11) DEFAULT NULL,
  `session_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `session_type` varchar(30) NOT NULL,
  `notes` varchar(500) DEFAULT NULL,
  `original_instructor_id` int(11) NOT NULL,
  `replacement_instructor_id` int(11) DEFAULT NULL,
  `outcome` enum('replaced','cancelled','kept','reverted','restored') NOT NULL,
  `outcome_note` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leave_request_sessions`
--

INSERT INTO `leave_request_sessions` (`id`, `leave_request_id`, `work_session_id`, `session_date`, `start_time`, `end_time`, `session_type`, `notes`, `original_instructor_id`, `replacement_instructor_id`, `outcome`, `outcome_note`) VALUES
(1, 3, 31, '2026-10-05', '09:00:00', '10:00:00', 'class', 'Strength Foundations, Studio A', 20, 21, 'replaced', NULL),
(2, 3, NULL, '2026-10-05', '10:30:00', '11:15:00', 'pt', 'Oliver Chen, 1:1 coaching', 20, NULL, 'cancelled', 'Cancelled automatically — no suitable instructor available.'),
(3, 3, NULL, '2026-10-06', '12:00:00', '13:00:00', 'class', 'Mobility Flow, Studio B', 20, NULL, 'cancelled', 'Cancelled automatically — no suitable instructor available.'),
(4, 3, 32, '2026-10-06', '16:30:00', '17:30:00', 'class', 'Core & Stability, Studio A', 20, 22, 'replaced', NULL),
(5, 4, 33, '2026-09-21', '09:00:00', '10:00:00', 'class', 'Strength Foundations, Studio A', 20, NULL, 'kept', NULL),
(6, 4, 34, '2026-09-21', '14:00:00', '14:45:00', 'pt', 'Amelia Davis, mobility assessment', 20, NULL, 'kept', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `meal_logs`
--

DROP TABLE IF EXISTS `meal_logs`;
CREATE TABLE `meal_logs` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `meal_item_id` int(11) NOT NULL,
  `log_date` date NOT NULL,
  `completed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meal_logs`
--

INSERT INTO `meal_logs` (`id`, `member_id`, `meal_item_id`, `log_date`, `completed_at`) VALUES
(1, 1, 1, '2026-09-21', '2026-09-27 19:15:01'),
(2, 1, 2, '2026-09-21', '2026-09-27 19:15:01'),
(3, 1, 3, '2026-09-21', '2026-09-27 19:15:01'),
(4, 1, 4, '2026-09-21', '2026-09-27 19:15:01'),
(5, 1, 5, '2026-09-22', '2026-09-27 19:15:01'),
(6, 1, 6, '2026-09-22', '2026-09-27 19:15:01'),
(7, 1, 7, '2026-09-22', '2026-09-27 19:15:01'),
(8, 1, 9, '2026-09-23', '2026-09-27 19:15:01'),
(9, 1, 10, '2026-09-23', '2026-09-27 19:15:01'),
(10, 1, 13, '2026-09-24', '2026-09-27 19:15:01'),
(11, 1, 14, '2026-09-24', '2026-09-27 19:15:01'),
(12, 1, 15, '2026-09-24', '2026-09-27 19:15:01'),
(13, 1, 16, '2026-09-24', '2026-09-27 19:15:01'),
(14, 1, 17, '2026-09-25', '2026-09-27 19:15:01'),
(15, 1, 19, '2026-09-25', '2026-09-27 19:15:01');

-- --------------------------------------------------------

--
-- Table structure for table `meal_plan_items`
--

DROP TABLE IF EXISTS `meal_plan_items`;
CREATE TABLE `meal_plan_items` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `instructor_id` int(11) DEFAULT NULL,
  `day_of_week` tinyint(3) UNSIGNED NOT NULL,
  `meal_type` enum('breakfast','lunch','dinner','snack','pre_workout','post_workout') NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `calories` smallint(5) UNSIGNED DEFAULT NULL,
  `protein_g` smallint(5) UNSIGNED DEFAULT NULL,
  `sort_order` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meal_plan_items`
--

INSERT INTO `meal_plan_items` (`id`, `member_id`, `instructor_id`, `day_of_week`, `meal_type`, `name`, `description`, `calories`, `protein_g`, `sort_order`, `created_at`) VALUES
(1, 1, 12, 1, 'breakfast', 'Oatmeal with Berries', 'Rolled oats, blueberries, honey, almond milk', 380, 14, 1, '2026-09-27 19:15:01'),
(2, 1, 12, 1, 'lunch', 'Chicken Rice Bowl', 'Grilled chicken, brown rice, steamed broccoli', 560, 42, 2, '2026-09-27 19:15:01'),
(3, 1, 12, 1, 'dinner', 'Beef Stir-fry', 'Lean beef, peppers, snap peas, jasmine rice', 610, 40, 3, '2026-09-27 19:15:01'),
(4, 1, 12, 1, 'snack', 'Protein Shake', 'Whey protein, banana, oat milk', 260, 28, 4, '2026-09-27 19:15:01'),
(5, 1, 12, 2, 'breakfast', 'Scrambled Eggs on Toast', '3 eggs, whole grain toast, spinach', 400, 24, 1, '2026-09-27 19:15:01'),
(6, 1, 12, 2, 'lunch', 'Tuna Wrap', 'Tuna, whole wheat wrap, lettuce, light mayo', 480, 36, 2, '2026-09-27 19:15:01'),
(7, 1, 12, 2, 'dinner', 'Chicken Curry', 'Chicken breast, light coconut curry, basmati rice', 640, 44, 3, '2026-09-27 19:15:01'),
(8, 1, 12, 2, 'snack', 'Apple & Peanut Butter', '1 apple, 2 tbsp peanut butter', 280, 8, 4, '2026-09-27 19:15:01'),
(9, 1, 12, 3, 'breakfast', 'Avocado Toast with Egg', '2 slices whole grain bread, 2 poached eggs', 420, 22, 1, '2026-09-27 19:15:01'),
(10, 1, 12, 3, 'lunch', 'Grilled Chicken Salad', 'Mixed greens, cherry tomatoes, balsamic', 510, 45, 2, '2026-09-27 19:15:01'),
(11, 1, 12, 3, 'dinner', 'Baked Salmon & Quinoa', 'Atlantic salmon, tri-color quinoa', 620, 38, 3, '2026-09-27 19:15:01'),
(12, 1, 12, 3, 'snack', 'Greek Yogurt & Berries', 'Low-fat Greek yogurt, mixed berries', 220, 18, 4, '2026-09-27 19:15:01'),
(13, 1, 12, 4, 'breakfast', 'Protein Pancakes', 'Oat and egg-white pancakes, maple syrup', 430, 30, 1, '2026-09-27 19:15:01'),
(14, 1, 12, 4, 'lunch', 'Turkey Sandwich', 'Sliced turkey, whole grain bread, avocado', 520, 38, 2, '2026-09-27 19:15:01'),
(15, 1, 12, 4, 'dinner', 'Shrimp Pasta', 'Whole wheat pasta, garlic shrimp, tomato sauce', 600, 36, 3, '2026-09-27 19:15:01'),
(16, 1, 12, 4, 'snack', 'Mixed Nuts', 'Almonds, cashews, walnuts (30 g)', 190, 6, 4, '2026-09-27 19:15:01'),
(17, 1, 12, 5, 'breakfast', 'Smoothie Bowl', 'Banana, spinach, protein powder, granola', 410, 26, 1, '2026-09-27 19:15:01'),
(18, 1, 12, 5, 'lunch', 'Lentil Soup & Bread', 'Red lentil soup, sourdough slice', 460, 22, 2, '2026-09-27 19:15:01'),
(19, 1, 12, 5, 'dinner', 'Grilled Fish Tacos', 'White fish, corn tortillas, cabbage slaw', 580, 40, 3, '2026-09-27 19:15:01'),
(20, 1, 12, 5, 'snack', 'Cottage Cheese & Pineapple', 'Low-fat cottage cheese, pineapple chunks', 200, 20, 4, '2026-09-27 19:15:01'),
(21, 1, 12, 6, 'breakfast', 'Egg White Omelette', 'Egg whites, mushrooms, peppers, feta', 320, 28, 1, '2026-09-27 19:15:01'),
(22, 1, 12, 6, 'lunch', 'Quinoa Buddha Bowl', 'Quinoa, chickpeas, roasted veg, tahini', 550, 22, 2, '2026-09-27 19:15:01'),
(23, 1, 12, 6, 'dinner', 'Chicken & Sweet Potato', 'Roast chicken thigh, baked sweet potato, greens', 630, 45, 3, '2026-09-27 19:15:01'),
(24, 1, 12, 6, 'snack', 'Rice Cakes & Hummus', '2 rice cakes, 3 tbsp hummus', 180, 6, 4, '2026-09-27 19:15:01'),
(25, 1, 12, 7, 'breakfast', 'French Toast', 'Whole grain bread, egg, cinnamon, berries', 450, 20, 1, '2026-09-27 19:15:01'),
(26, 1, 12, 7, 'lunch', 'Chicken Caesar Wrap', 'Grilled chicken, romaine, light Caesar dressing', 530, 40, 2, '2026-09-27 19:15:01'),
(27, 1, 12, 7, 'dinner', 'Vegetable Stir-fry with Tofu', 'Firm tofu, mixed vegetables, brown rice', 540, 28, 3, '2026-09-27 19:15:01'),
(28, 1, 12, 7, 'snack', 'Dark Chocolate & Almonds', '20 g dark chocolate, 15 almonds', 210, 5, 4, '2026-09-27 19:15:01'),
(29, 1, 12, 1, 'breakfast', 'Greek Yogurt Parfait', 'Greek yogurt, granola, strawberries', 350, 20, 1, '2026-09-27 19:15:01'),
(30, 1, 12, 1, 'breakfast', 'Veggie Omelette', '3 eggs, peppers, onion, spinach', 360, 24, 1, '2026-09-27 19:15:01'),
(31, 1, 12, 1, 'lunch', 'Turkey & Hummus Wrap', 'Turkey breast, hummus, cucumber, wholemeal wrap', 520, 38, 2, '2026-09-27 19:15:01'),
(32, 1, 12, 1, 'lunch', 'Lentil & Feta Salad', 'Green lentils, feta, rocket, lemon dressing', 490, 26, 2, '2026-09-27 19:15:01'),
(33, 1, 12, 1, 'dinner', 'Grilled Chicken & Vegetables', 'Chicken breast, roasted courgette, peppers', 540, 46, 3, '2026-09-27 19:15:01'),
(34, 1, 12, 1, 'dinner', 'Salmon Teriyaki Bowl', 'Salmon, teriyaki glaze, rice, edamame', 630, 38, 3, '2026-09-27 19:15:01'),
(35, 1, 12, 1, 'snack', 'Boiled Eggs', '2 hard-boiled eggs, pinch of salt', 150, 12, 4, '2026-09-27 19:15:01'),
(36, 1, 12, 1, 'snack', 'Banana & Almonds', '1 banana, 15 almonds', 210, 5, 4, '2026-09-27 19:15:01'),
(37, 1, 12, 2, 'breakfast', 'Overnight Oats', 'Oats, chia seeds, milk, apple, cinnamon', 390, 15, 1, '2026-09-27 19:15:01'),
(38, 1, 12, 2, 'breakfast', 'Peanut Butter Toast', 'Whole grain toast, peanut butter, banana', 420, 14, 1, '2026-09-27 19:15:01'),
(39, 1, 12, 2, 'lunch', 'Chicken Noodle Soup', 'Chicken, egg noodles, carrots, celery', 450, 32, 2, '2026-09-27 19:15:01'),
(40, 1, 12, 2, 'lunch', 'Falafel Pita', 'Baked falafel, pita, salad, yogurt sauce', 530, 20, 2, '2026-09-27 19:15:01'),
(41, 1, 12, 2, 'dinner', 'Beef & Bean Chilli', 'Lean beef mince, kidney beans, brown rice', 620, 42, 3, '2026-09-27 19:15:01'),
(42, 1, 12, 2, 'dinner', 'Baked Cod & Potatoes', 'Cod fillet, baby potatoes, green beans', 520, 40, 3, '2026-09-27 19:15:01'),
(43, 1, 12, 2, 'snack', 'Protein Bar', 'Low-sugar protein bar', 220, 20, 4, '2026-09-27 19:15:01'),
(44, 1, 12, 2, 'snack', 'Carrot Sticks & Hummus', 'Carrot sticks, 3 tbsp hummus', 170, 5, 4, '2026-09-27 19:15:01'),
(45, 1, 12, 3, 'breakfast', 'Berry Protein Smoothie', 'Whey protein, mixed berries, oat milk', 330, 28, 1, '2026-09-27 19:15:01'),
(46, 1, 12, 3, 'breakfast', 'Egg & Spinach Muffins', '3 baked egg muffins with spinach and cheese', 360, 26, 1, '2026-09-27 19:15:01'),
(47, 1, 12, 3, 'lunch', 'Tuna Poke Bowl', 'Tuna, sushi rice, avocado, cucumber, soy', 560, 40, 2, '2026-09-27 19:15:01'),
(48, 1, 12, 3, 'lunch', 'Chickpea Buddha Bowl', 'Chickpeas, quinoa, roasted veg, tahini', 530, 20, 2, '2026-09-27 19:15:01'),
(49, 1, 12, 3, 'dinner', 'Turkey Meatballs & Pasta', 'Turkey meatballs, wholewheat spaghetti, tomato sauce', 640, 44, 3, '2026-09-27 19:15:01'),
(50, 1, 12, 3, 'dinner', 'Chicken Fajitas', 'Chicken strips, peppers, onion, 2 tortillas', 600, 42, 3, '2026-09-27 19:15:01'),
(51, 1, 12, 3, 'snack', 'Cottage Cheese & Honey', 'Low-fat cottage cheese, drizzle of honey', 190, 22, 4, '2026-09-27 19:15:01'),
(52, 1, 12, 3, 'snack', 'Trail Mix', 'Nuts, seeds, raisins (30 g)', 200, 6, 4, '2026-09-27 19:15:01'),
(53, 1, 12, 4, 'breakfast', 'Breakfast Burrito', 'Scrambled eggs, black beans, salsa, wrap', 450, 26, 1, '2026-09-27 19:15:01'),
(54, 1, 12, 4, 'breakfast', 'Muesli with Milk', 'Unsweetened muesli, low-fat milk, banana', 380, 14, 1, '2026-09-27 19:15:01'),
(55, 1, 12, 4, 'lunch', 'Chicken Pesto Pasta Salad', 'Chicken, pasta, pesto, cherry tomatoes', 560, 40, 2, '2026-09-27 19:15:01'),
(56, 1, 12, 4, 'lunch', 'Egg Fried Rice', 'Brown rice, egg, peas, carrots, soy', 500, 20, 2, '2026-09-27 19:15:01'),
(57, 1, 12, 4, 'dinner', 'Lamb Kofta & Couscous', 'Lean lamb kofta, couscous, cucumber salad', 640, 38, 3, '2026-09-27 19:15:01'),
(58, 1, 12, 4, 'dinner', 'Vegetable Lasagne', 'Spinach, ricotta, courgette lasagne', 560, 26, 3, '2026-09-27 19:15:01'),
(59, 1, 12, 4, 'snack', 'Greek Yogurt & Walnuts', 'Greek yogurt, walnuts, cinnamon', 210, 15, 4, '2026-09-27 19:15:01'),
(60, 1, 12, 4, 'snack', 'Edamame', 'Steamed edamame, sea salt', 190, 17, 4, '2026-09-27 19:15:01'),
(61, 1, 12, 5, 'breakfast', 'Cottage Cheese Toast', 'Whole grain toast, cottage cheese, tomato', 340, 24, 1, '2026-09-27 19:15:01'),
(62, 1, 12, 5, 'breakfast', 'Banana Oat Pancakes', 'Banana, oats, egg, berries', 400, 18, 1, '2026-09-27 19:15:01'),
(63, 1, 12, 5, 'lunch', 'Chicken Burrito Bowl', 'Chicken, rice, black beans, corn, salsa', 580, 44, 2, '2026-09-27 19:15:01'),
(64, 1, 12, 5, 'lunch', 'Salmon Salad', 'Smoked salmon, leafy greens, new potatoes', 480, 32, 2, '2026-09-27 19:15:01'),
(65, 1, 12, 5, 'dinner', 'Steak & Sweet Potato Fries', 'Sirloin steak, sweet potato fries, salad', 650, 46, 3, '2026-09-27 19:15:01'),
(66, 1, 12, 5, 'dinner', 'Prawn Stir-fry', 'Prawns, noodles, pak choi, ginger', 540, 36, 3, '2026-09-27 19:15:01'),
(67, 1, 12, 5, 'snack', 'Protein Shake', 'Whey protein, water or milk', 160, 25, 4, '2026-09-27 19:15:01'),
(68, 1, 12, 5, 'snack', 'Apple & Cheese', '1 apple, 30 g cheddar', 200, 8, 4, '2026-09-27 19:15:01'),
(69, 1, 12, 6, 'breakfast', 'Shakshuka', '2 eggs baked in tomato and pepper sauce, toast', 400, 22, 1, '2026-09-27 19:15:01'),
(70, 1, 12, 6, 'breakfast', 'Acai Bowl', 'Acai, banana, granola, coconut flakes', 420, 10, 1, '2026-09-27 19:15:01'),
(71, 1, 12, 6, 'lunch', 'Grilled Halloumi Wrap', 'Halloumi, roasted peppers, rocket, wrap', 560, 26, 2, '2026-09-27 19:15:01'),
(72, 1, 12, 6, 'lunch', 'Chicken & Avocado Salad', 'Chicken, avocado, mixed greens, lime', 520, 42, 2, '2026-09-27 19:15:01'),
(73, 1, 12, 6, 'dinner', 'Homemade Chicken Pizza', 'Wholemeal base, chicken, peppers, mozzarella', 660, 42, 3, '2026-09-27 19:15:01'),
(74, 1, 12, 6, 'dinner', 'Pork Tenderloin & Rice', 'Pork tenderloin, rice, steamed greens', 600, 44, 3, '2026-09-27 19:15:01'),
(75, 1, 12, 6, 'snack', 'Popcorn', 'Air-popped popcorn (30 g)', 120, 4, 4, '2026-09-27 19:15:01'),
(76, 1, 12, 6, 'snack', 'Chocolate Milk', '300 ml low-fat chocolate milk', 200, 10, 4, '2026-09-27 19:15:01'),
(77, 1, 12, 7, 'breakfast', 'Full English (Lighter)', 'Eggs, turkey bacon, beans, mushrooms, toast', 520, 34, 1, '2026-09-27 19:15:01'),
(78, 1, 12, 7, 'breakfast', 'Chia Pudding', 'Chia seeds, coconut milk, mango', 350, 10, 1, '2026-09-27 19:15:01'),
(79, 1, 12, 7, 'lunch', 'Roast Chicken Sandwich', 'Roast chicken, whole grain bread, salad', 500, 38, 2, '2026-09-27 19:15:01'),
(80, 1, 12, 7, 'lunch', 'Minestrone & Bread', 'Vegetable minestrone, sourdough slice', 420, 16, 2, '2026-09-27 19:15:01'),
(81, 1, 12, 7, 'dinner', 'Sunday Roast Beef', 'Lean roast beef, potatoes, carrots, peas', 650, 46, 3, '2026-09-27 19:15:01'),
(82, 1, 12, 7, 'dinner', 'Baked Salmon & Asparagus', 'Salmon fillet, asparagus, new potatoes', 580, 40, 3, '2026-09-27 19:15:01'),
(83, 1, 12, 7, 'snack', 'Frozen Yogurt', 'Low-fat frozen yogurt, berries', 180, 8, 4, '2026-09-27 19:15:01'),
(84, 1, 12, 7, 'snack', 'Oat Energy Balls', '2 oat, date and peanut butter balls', 220, 6, 4, '2026-09-27 19:15:01');

-- --------------------------------------------------------

--
-- Table structure for table `meal_plan_requests`
--

DROP TABLE IF EXISTS `meal_plan_requests`;
CREATE TABLE `meal_plan_requests` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `goal` varchar(100) NOT NULL,
  `notes` varchar(500) DEFAULT NULL,
  `status` enum('pending','completed') NOT NULL DEFAULT 'pending',
  `requested_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `completed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meal_plan_requests`
--

INSERT INTO `meal_plan_requests` (`id`, `member_id`, `instructor_id`, `goal`, `notes`, `status`, `requested_at`, `completed_at`) VALUES
(1, 27, 12, 'Muscle gain', 'Vegetarian. Trains at 6 PM on weekdays.', 'pending', '2026-09-27 13:35:00', NULL),
(2, 28, 12, 'Fat loss', 'Lactose intolerant. Prefers rice over bread.', 'pending', '2026-09-26 03:10:00', NULL),
(3, 29, 12, 'Endurance', 'Training for the Colombo marathon. No seafood.', 'pending', '2026-09-24 15:45:00', NULL),
(4, 27, 20, 'Muscle gain', 'Asked Maya as well for a second opinion.', 'pending', '2026-09-27 13:40:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `membership_payments`
--

DROP TABLE IF EXISTS `membership_payments`;
CREATE TABLE `membership_payments` (
  `payment_id` int(11) NOT NULL,
  `membership_fee_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `membership_plans`
--

DROP TABLE IF EXISTS `membership_plans`;
CREATE TABLE `membership_plans` (
  `plan_id` int(11) NOT NULL,
  `plan_name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `duration_days` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `included_pt_sessions` int(11) NOT NULL DEFAULT 0,
  `status` enum('ACTIVE','INACTIVE') NOT NULL DEFAULT 'ACTIVE',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `membership_plans`
--

INSERT INTO `membership_plans` (`plan_id`, `plan_name`, `description`, `duration_days`, `price`, `included_pt_sessions`, `status`, `created_at`) VALUES
(1, 'Basic', 'General gym access with standard equipment', 30, 5000.00, 0, 'ACTIVE', '2026-09-26 03:29:46'),
(2, 'Premium', 'Gym access with personal training sessions', 30, 8500.00, 4, 'ACTIVE', '2026-09-26 03:29:46'),
(3, '5 Month', 'kjdfkjskfjl', 150, 15000.00, 5, 'ACTIVE', '2026-09-26 03:33:25'),
(4, 'sdfafda', '', 30, 50000.00, 0, 'ACTIVE', '2026-09-28 08:24:23');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 12, 1, 'Hi! I have published your Hypertrophy Block A plan. Take a look and let me know if you have questions.', 1, '2026-09-20 12:35:00', NULL, NULL),
(2, 1, 12, 'Thanks coach! Looks great. How heavy should I go on overhead press?', 1, '2026-09-20 13:42:00', NULL, NULL),
(3, 12, 1, 'Keep it under 12 reps and focus on form. We will check it together on Friday.', 1, '2026-09-20 14:00:00', NULL, NULL),
(4, 1, 12, 'My shoulder felt a bit tight after yesterday\'s session.', 1, '2026-09-27 03:10:00', '2026-09-28 08:30:49', NULL),
(5, 1, 12, 'Should I skip pressing today?', 1, '2026-09-27 03:11:00', '2026-09-28 08:30:49', NULL),
(6, 11, 12, 'Is the group class still on this Thursday?', 1, '2026-09-25 04:45:00', NULL, NULL),
(7, 12, 11, 'Yes, same time in Studio A. See you there!', 1, '2026-09-25 05:32:00', NULL, NULL),
(8, 12, 11, 'knb', 0, '2026-09-28 08:30:36', NULL, '2026-09-28 08:30:46');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(30) NOT NULL,
  `member_id` int(11) DEFAULT NULL,
  `guest_name` varchar(100) DEFAULT NULL,
  `guest_phone` varchar(20) DEFAULT NULL,
  `placed_by` int(11) NOT NULL,
  `shipping_method_id` int(11) DEFAULT NULL,
  `channel` enum('in_store','online') NOT NULL DEFAULT 'online',
  `shipping_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','paid','ready_for_pickup','completed','cancelled') NOT NULL DEFAULT 'pending',
  `notes` varchar(255) DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `cancelled_reason` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `member_id`, `guest_name`, `guest_phone`, `placed_by`, `shipping_method_id`, `channel`, `shipping_cost`, `subtotal`, `discount_amount`, `tax_amount`, `total_amount`, `status`, `notes`, `cancelled_at`, `cancelled_reason`, `created_at`, `updated_at`) VALUES
(15, 'ORD-SEED-0001', 11, NULL, NULL, 11, 1, 'online', 0.00, 6500.00, 0.00, 0.00, 6500.00, 'completed', NULL, NULL, NULL, '2026-09-21 11:26:27', '2026-09-21 11:26:27'),
(16, 'ORD-SEED-0002', 11, NULL, NULL, 11, 2, 'online', 500.00, 23000.00, 0.00, 0.00, 23500.00, 'paid', NULL, NULL, NULL, '2026-09-21 11:26:27', '2026-09-21 11:26:27'),
(17, 'ORD-SEED-0003', NULL, 'Walk-in Customer', '0771234567', 1, 1, 'in_store', 0.00, 6500.00, 0.00, 0.00, 6500.00, 'completed', 'In-store sale', NULL, NULL, '2026-09-21 11:26:27', '2026-09-23 10:23:30'),
(18, 'ORD-SEED-0004', 11, NULL, NULL, 11, 1, 'online', 0.00, 11500.00, 0.00, 0.00, 11500.00, 'pending', NULL, NULL, NULL, '2026-09-21 11:26:27', '2026-09-21 11:26:27'),
(19, 'ORD-SEED-0005', 11, NULL, NULL, 11, 1, 'online', 0.00, 6500.00, 0.00, 0.00, 6500.00, 'cancelled', NULL, '2026-09-21 11:26:27', 'payment not received', '2026-09-21 11:26:27', '2026-09-21 11:26:27');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_variant_id` int(11) NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `variant_label` varchar(100) DEFAULT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `line_subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_variant_id`, `product_name`, `variant_label`, `unit_price`, `quantity`, `line_subtotal`) VALUES
(6, 15, 1, 'Whey Protein', '1kg', 6500.00, 1, 6500.00),
(7, 16, 2, 'Whey Protein', '2kg', 11500.00, 2, 23000.00),
(8, 17, 1, 'Whey Protein', '1kg', 6500.00, 1, 6500.00),
(9, 18, 2, 'Whey Protein', '2kg', 11500.00, 1, 11500.00),
(10, 19, 1, 'Whey Protein', '1kg', 6500.00, 1, 6500.00);

-- --------------------------------------------------------

--
-- Table structure for table `order_payments`
--

DROP TABLE IF EXISTS `order_payments`;
CREATE TABLE `order_payments` (
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_payments`
--

INSERT INTO `order_payments` (`payment_id`, `order_id`) VALUES
(3, 15),
(4, 16),
(5, 17);

-- --------------------------------------------------------

--
-- Table structure for table `order_status_history`
--

DROP TABLE IF EXISTS `order_status_history`;
CREATE TABLE `order_status_history` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `status` enum('confirmed','ready_for_pickup','handed_for_delivery','completed','cancelled') NOT NULL,
  `changed_by` int(11) DEFAULT NULL,
  `changed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` enum('cash','card','bank_transfer','other') NOT NULL,
  `verification_status` enum('verified','pending_verification') NOT NULL DEFAULT 'verified',
  `recorded_by` int(11) NOT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `amount`, `method`, `verification_status`, `recorded_by`, `notes`, `created_at`) VALUES
(1, 2200.00, 'cash', 'verified', 7, NULL, '2026-09-10 21:05:32'),
(2, 2200.00, 'card', 'verified', 7, NULL, '2026-09-20 01:13:43'),
(3, 6500.00, 'card', 'verified', 11, 'Sample data', '2026-09-21 11:26:27'),
(4, 23500.00, 'bank_transfer', 'verified', 1, 'Sample data', '2026-09-21 11:26:27'),
(5, 6500.00, 'cash', 'verified', 1, 'Sample data', '2026-09-21 11:26:27'),
(6, 3500.00, 'cash', 'verified', 1, 'Sample PT session payment', '2026-09-21 11:26:27'),
(7, 3500.00, 'card', 'verified', 1, 'Sample PT session payment', '2026-09-21 11:26:27');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE `permissions` (
  `id` int(11) NOT NULL,
  `key` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `key`, `description`) VALUES
(1, 'manage_members', 'View/edit member accounts and membership status'),
(2, 'manage_classes', 'Book/manage class enrollments'),
(3, 'handle_support_tickets', 'Respond to and resolve support tickets'),
(4, 'manage_inventory', 'Manage store products and stock'),
(5, 'manage_orders', 'View/process store orders'),
(6, 'manage_schedule', 'Manage instructor schedules'),
(7, 'manage_equipment', 'Manage equipment records'),
(8, 'manage_payments', 'Process/view payments and billing'),
(9, 'view_reports', 'View analytics and reports'),
(10, 'register_super_admins', 'Create/manage Super Admin accounts'),
(11, 'manage_attendance', 'Mark and view member attendance'),
(12, 'view_overview', 'View dashboard overview and summary metrics'),
(13, 'view_payments_overview', 'View payment history and summary'),
(14, 'add_payment', 'Record a new payment'),
(15, 'view_own_clients', 'View and manage only the members assigned as this instructor\'s own clients'),
(16, 'manage_membership_plans', 'Create/edit membership plans and tiers'),
(17, 'manage_personal_training', 'Manage personal training bookings and instructor assignment'),
(18, 'manage_messages', 'Send and manage member-instructor messaging'),
(19, 'manage_notifications', 'Manage system notifications and retention alerts'),
(20, 'verify_bank_slips', 'Verify uploaded bank transfer slips'),
(21, 'manage_action_plans', 'Assign workout and meal plans to members'),
(22, 'view_adherence', 'View member adherence to assigned action plans'),
(23, 'view_facility_map', 'View the facility equipment map'),
(24, 'view_at_risk_members', 'View members flagged for dropping attendance or poor adherence'),
(25, 'change_payment_settings', 'Edit payment related settings'),
(26, 'view_own_schedule', 'View own floor duty shifts and personal training bookings (read-only)'),
(27, 'view_daily_overview', 'View front-desk daily overview (receptionist, manager, super_admin)'),
(28, 'view_ecommerce_overview', 'View ecommerce dashboard overview (ecommerce_admin, manager, super_admin)'),
(29, 'view_system_overview', 'View system-wide overview (super_admin, manager)'),
(30, 'view_manager_summary', 'View manager-only summary dashboard'),
(31, 'search_members', 'Search members by name, phone, or ID'),
(32, 'manage_leave_requests', 'Approve, reject and cancel instructor leave requests (manager only)');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `base_price` decimal(10,2) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `base_price`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Whey Protein', 'Chocolate flavored whey protein powder', 6500.00, 1, '2026-08-27 02:57:33', '2026-08-27 02:57:33'),
(2, 1, 'Gym T-Shirt', 'FitnessHub branded training tee', 2200.00, 1, '2026-08-27 02:57:33', '2026-08-27 02:57:33');

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

DROP TABLE IF EXISTS `product_categories`;
CREATE TABLE `product_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Supplements', 'Protein powders, vitamins, and pre-workout', '2026-08-27 02:57:33'),
(4, 'Apparel', 'Gym shirts, leggings, and hoodies', '2026-09-21 12:57:41'),
(5, 'Accessories', 'Shaker bottles, gym bags, and lifting straps', '2026-09-21 12:57:41'),
(6, 'Relaxation', 'Foam rollers, massage guns, and recovery balms', '2026-09-21 12:57:41'),
(8, 'Fitnees', 'Fitness related stuff', '2026-09-24 06:03:00');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

DROP TABLE IF EXISTS `product_variants`;
CREATE TABLE `product_variants` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `size` varchar(20) DEFAULT NULL,
  `color` varchar(30) DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `size`, `color`, `sku`, `price`, `stock_quantity`, `is_active`, `created_at`) VALUES
(1, 1, '1kg', NULL, 'WP-1KG-CHOC', 6500.00, 20, 1, '2026-08-27 02:57:33'),
(2, 1, '2kg', NULL, 'WP-2KG-CHOC', 11500.00, 10, 1, '2026-08-27 02:57:33'),
(3, 2, 'M', 'Black', 'TSHIRT-M-BLK', 2200.00, 15, 1, '2026-08-27 02:57:33'),
(4, 2, 'L', 'Black', 'TSHIRT-L-BLK', 2200.00, 10, 1, '2026-08-27 02:57:33');

-- --------------------------------------------------------

--
-- Table structure for table `pt_session_payments`
--

DROP TABLE IF EXISTS `pt_session_payments`;
CREATE TABLE `pt_session_payments` (
  `payment_id` int(11) NOT NULL,
  `pt_booking_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pt_session_payments`
--

INSERT INTO `pt_session_payments` (`payment_id`, `pt_booking_id`) VALUES
(6, 1),
(7, 2);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`) VALUES
(1, 'receptionist', 'Front desk: members, classes, support tickets'),
(2, 'ecommerce_admin', 'Store: inventory, products, orders'),
(3, 'super_admin', 'Full operational access — superset of receptionist + ecommerce_admin'),
(4, 'manager', 'Oversight: everything super_admin has, plus reports and admin provisioning'),
(5, 'instructor', 'Leads classes and manages personal training clients');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

DROP TABLE IF EXISTS `role_permissions`;
CREATE TABLE `role_permissions` (
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 11),
(1, 14),
(1, 27),
(1, 31),
(2, 4),
(2, 5),
(2, 28),
(2, 31),
(3, 1),
(3, 2),
(3, 3),
(3, 4),
(3, 5),
(3, 6),
(3, 7),
(3, 8),
(3, 10),
(3, 11),
(3, 12),
(3, 13),
(3, 14),
(3, 16),
(3, 17),
(3, 18),
(3, 19),
(3, 20),
(3, 21),
(3, 22),
(3, 23),
(3, 25),
(3, 27),
(3, 28),
(3, 29),
(3, 31),
(4, 1),
(4, 2),
(4, 3),
(4, 4),
(4, 5),
(4, 6),
(4, 7),
(4, 8),
(4, 9),
(4, 10),
(4, 11),
(4, 12),
(4, 13),
(4, 14),
(4, 16),
(4, 17),
(4, 18),
(4, 19),
(4, 20),
(4, 21),
(4, 22),
(4, 23),
(4, 24),
(4, 25),
(4, 27),
(4, 28),
(4, 29),
(4, 30),
(4, 31),
(4, 32),
(5, 11),
(5, 15),
(5, 18),
(5, 21),
(5, 22),
(5, 26),
(5, 31);

-- --------------------------------------------------------

--
-- Table structure for table `shipping_methods`
--

DROP TABLE IF EXISTS `shipping_methods`;
CREATE TABLE `shipping_methods` (
  `id` int(11) NOT NULL,
  `key` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `base_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `requires_address` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shipping_methods`
--

INSERT INTO `shipping_methods` (`id`, `key`, `name`, `base_cost`, `requires_address`, `is_active`) VALUES
(1, 'pickup', 'Pickup at Gym', 0.00, 0, 1),
(2, 'standard_delivery', 'Standard Delivery', 500.00, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `staff_profiles`
--

DROP TABLE IF EXISTS `staff_profiles`;
CREATE TABLE `staff_profiles` (
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `employee_id` varchar(50) DEFAULT NULL,
  `hire_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `phone_number`, `profile_image`, `password_hash`, `role_id`, `created_at`) VALUES
(1, 'user', 'example', 'userexample@example.com', '5678901234', 'uploads/profiles/profile_1.jpg', '$2y$10$wxFiQdTzAHDHi.X1Cq3Jk.1xzVqcQBHZpWrq7Pz43GB5kUrd8nW72', NULL, '2026-08-27 02:50:10'),
(7, 'superadmin', 'example', 'superadminexample@example.com', '1234567890', 'uploads/profiles/profile_2.jpg', '$2y$10$vH7dpzSMdaI4ghzbB82I7.1AK5994gqr8TmRWNgho6HpB8JdMNQii', 3, '2026-08-26 05:32:54'),
(8, 'ecomadmin', 'example', 'ecomadminexample@example.com', '2345678901', 'uploads/profiles/profile_3.jpg', '$2y$10$XCi2RjLD/Xdybxsx.mDBD.BlpvXa/Bus7qOLIrnXQ1Wk6P0q3wMEy', 2, '2026-08-26 05:35:00'),
(9, 'receptionist', 'example', 'receptionistexample@example.com', '3456789012', 'uploads/profiles/profile_4.jpg', '$2y$10$qzT2/JMMGkayLBh7Z4BtPOfWu0gUMszhv2MdzmuuYRZyEWYsd/M1u', 1, '2026-08-26 05:36:54'),
(10, 'manager', 'example', 'managerexample@example.com', '4567890123', 'uploads/profiles/profile_5.jpg', '$2y$10$.ZIbxS9yuZrTyCE.9CaiPegHkgfPw1t4l1/zs26Gnyl3Vkk3DZ3By', 4, '2026-08-26 05:37:58'),
(11, 'user2', 'example', 'userexample1@example.com', '3456789238', 'uploads/profiles/profile_6.jpg', '$2y$10$0uWEGx/MYI6I/qUHtlNgo.0HfLP7tXiuKm/GdEHYViAr0bEz.Apgu', NULL, '2026-08-27 02:56:38'),
(12, 'Instructor', 'One', 'instructorexample@example.com', '077 123 4567', 'uploads/profiles/profile_2.jpg', '$2y$10$TYCdOhNEF9QcfWyxJdcFEu8bJ8OI5l/g3hiNDNdpdqSMMW6x3FHtC', 5, '2026-09-23 06:19:24'),
(13, 'Tharusha', 'Devindu', 'tharusha@example.com', '1234567890', 'uploads/profiles/profile_5.jpg', '$2y$10$epK44fLMwgzpZwcXNtYE8uWnHCixffQNS.7AVFz//V0IxV.ZHD2qG', NULL, '2026-09-27 11:40:50'),
(17, 'Nisal', 'Paranawithana', 'nisal@gmail.com', '0714567890', 'uploads/profiles/profile_5.jpg', '$2y$10$d1Yz1Dw13R5451vlS82vy.v8HVswY5.FenDx3XMzRqTGIt6UMxAF.', NULL, '2026-09-27 15:51:32'),
(18, 'Manuja', 'Nirmal', 'manuja@gmail.com', '0713456789', 'uploads/profiles/profile_3.jpg', '$2y$10$IABBOrCTWU61oeBngd18peljqjDO7SGQqC8bctYq5MOmqOvGN27BK', NULL, '2026-09-27 15:56:43'),
(19, 'Melani', 'Muthumini', 'melani@gmail.com', '0789651234', 'uploads/profiles/profile_3.jpg', '$2y$10$EkCGESE4cHJ.KsaT1qEK8eKnyhsUQPFA38ZVFaGbxGWN1cjEs8bvm', NULL, '2026-09-27 15:58:25'),
(20, 'Maya', 'Thompson', 'maya.thompson@example.com', '077 234 5678', NULL, '$2y$10$TYCdOhNEF9QcfWyxJdcFEu8bJ8OI5l/g3hiNDNdpdqSMMW6x3FHtC', 5, '2026-09-23 11:55:00'),
(21, 'Jordan', 'Lee', 'jordan.lee@example.com', '077 345 6789', NULL, '$2y$10$TYCdOhNEF9QcfWyxJdcFEu8bJ8OI5l/g3hiNDNdpdqSMMW6x3FHtC', 5, '2026-09-23 11:56:00'),
(22, 'Priya', 'Nair', 'priya.nair@example.com', '077 456 7890', NULL, '$2y$10$TYCdOhNEF9QcfWyxJdcFEu8bJ8OI5l/g3hiNDNdpdqSMMW6x3FHtC', 5, '2026-09-23 11:57:00'),
(23, '', '', 'kjkjk@gmail.com', '', NULL, '$2y$10$Jr42vxeUzXdvxZkRPBHEdOcY/nFR4Yv9iuAH5HBwVYg5qJeuhGqkO', NULL, '2026-09-28 04:42:49'),
(24, '', '', 'yasa@gmail.com', '', NULL, '$2y$10$6SiOMUOPBVHp388MENU3hO5.yCAAhTtVHtqjiEtARnAUD7O4m1Xlm', NULL, '2026-09-28 04:43:19'),
(26, 'nimal', 'del', 'nimaldel@gmail.comy', '+94766424009', NULL, '$2y$10$DiJdl266Fkhqk5pDIzC/jOp9sCADgWsYUFerHwHQyZ2ZewqL1l.1a', NULL, '2026-09-28 04:53:31'),
(27, 'Kasun', 'Perera', 'kasun.perera@example.com', '077 567 8901', NULL, '$2y$10$wxFiQdTzAHDHi.X1Cq3Jk.1xzVqcQBHZpWrq7Pz43GB5kUrd8nW72', NULL, '2026-09-10 03:00:00'),
(28, 'Nimali', 'Fernando', 'nimali.fernando@example.com', '077 678 9012', NULL, '$2y$10$wxFiQdTzAHDHi.X1Cq3Jk.1xzVqcQBHZpWrq7Pz43GB5kUrd8nW72', NULL, '2026-09-12 12:15:00'),
(29, 'Dinesh', 'Silva', 'dinesh.silva@example.com', '077 789 0123', NULL, '$2y$10$wxFiQdTzAHDHi.X1Cq3Jk.1xzVqcQBHZpWrq7Pz43GB5kUrd8nW72', NULL, '2026-09-18 00:50:00');

-- --------------------------------------------------------

--
-- Table structure for table `user_memberships`
--

DROP TABLE IF EXISTS `user_memberships`;
CREATE TABLE `user_memberships` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `plan_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('ACTIVE','EXPIRED','CANCELLED') NOT NULL DEFAULT 'ACTIVE',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_memberships`
--

INSERT INTO `user_memberships` (`id`, `user_id`, `plan_id`, `start_date`, `end_date`, `status`, `created_at`) VALUES
(4, 17, 1, '2026-09-17', '2026-10-17', 'ACTIVE', '2026-09-27 16:00:25'),
(5, 19, 1, '2026-07-29', '2026-08-28', 'EXPIRED', '2026-09-27 16:00:25'),
(6, 18, 2, '2026-09-12', '2026-10-12', 'CANCELLED', '2026-09-27 16:00:25');

-- --------------------------------------------------------

--
-- Table structure for table `workout_logs`
--

DROP TABLE IF EXISTS `workout_logs`;
CREATE TABLE `workout_logs` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `plan_exercise_id` int(11) NOT NULL,
  `log_date` date NOT NULL,
  `completed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `workout_logs`
--

INSERT INTO `workout_logs` (`id`, `member_id`, `plan_exercise_id`, `log_date`, `completed_at`) VALUES
(1, 1, 1, '2026-09-21', '2026-09-27 16:40:35'),
(2, 1, 2, '2026-09-21', '2026-09-27 16:40:35'),
(3, 1, 3, '2026-09-21', '2026-09-27 16:40:35'),
(4, 1, 4, '2026-09-21', '2026-09-27 16:40:35'),
(5, 1, 5, '2026-09-21', '2026-09-27 16:40:35'),
(6, 1, 6, '2026-09-21', '2026-09-27 16:40:35'),
(7, 1, 7, '2026-09-22', '2026-09-27 16:40:35'),
(8, 1, 8, '2026-09-22', '2026-09-27 16:40:35'),
(9, 1, 9, '2026-09-22', '2026-09-27 16:40:35'),
(10, 1, 10, '2026-09-23', '2026-09-27 16:40:35'),
(11, 1, 11, '2026-09-23', '2026-09-27 16:40:35'),
(12, 1, 12, '2026-09-23', '2026-09-27 16:40:35'),
(13, 1, 13, '2026-09-23', '2026-09-27 16:40:35'),
(14, 1, 14, '2026-09-23', '2026-09-27 16:40:35'),
(15, 1, 16, '2026-09-25', '2026-09-27 16:40:35'),
(16, 1, 17, '2026-09-25', '2026-09-27 16:40:35'),
(17, 1, 18, '2026-09-25', '2026-09-27 16:40:35'),
(18, 1, 19, '2026-09-25', '2026-09-27 16:40:35'),
(19, 1, 24, '2026-09-28', '2026-09-28 08:29:28');

-- --------------------------------------------------------

--
-- Table structure for table `workout_plans`
--

DROP TABLE IF EXISTS `workout_plans`;
CREATE TABLE `workout_plans` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `goal` varchar(50) NOT NULL,
  `duration_weeks` tinyint(3) UNSIGNED NOT NULL,
  `start_date` date NOT NULL,
  `sessions_per_week` tinyint(3) UNSIGNED NOT NULL,
  `difficulty` enum('beginner','intermediate','advanced') NOT NULL DEFAULT 'beginner',
  `status` enum('draft','published','archived') NOT NULL DEFAULT 'draft',
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `workout_plans`
--

INSERT INTO `workout_plans` (`id`, `member_id`, `instructor_id`, `name`, `goal`, `duration_weeks`, `start_date`, `sessions_per_week`, `difficulty`, `status`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 1, 12, 'Hypertrophy Block A', 'Muscle gain', 8, '2026-09-21', 5, 'intermediate', 'archived', '2026-09-20 18:00:00', '2026-09-27 16:40:35', '2026-09-28 08:28:16'),
(2, 1, 12, 'Hypertrophy Block A', 'Muscle gain', 8, '2026-09-21', 5, 'intermediate', 'published', '2026-09-28 13:58:16', '2026-09-28 08:28:16', '2026-09-28 08:28:16'),
(3, 11, 12, 'rgjngr', 'Muscle gain', 8, '2026-10-05', 3, 'beginner', 'archived', '2026-09-28 13:58:45', '2026-09-28 08:28:45', '2026-09-28 08:28:53');

-- --------------------------------------------------------

--
-- Table structure for table `workout_plan_days`
--

DROP TABLE IF EXISTS `workout_plan_days`;
CREATE TABLE `workout_plan_days` (
  `id` int(11) NOT NULL,
  `plan_id` int(11) NOT NULL,
  `day_of_week` tinyint(3) UNSIGNED NOT NULL,
  `focus` varchar(50) DEFAULT NULL,
  `note` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `workout_plan_days`
--

INSERT INTO `workout_plan_days` (`id`, `plan_id`, `day_of_week`, `focus`, `note`) VALUES
(1, 1, 1, 'Upper body', NULL),
(2, 1, 2, 'Cardio', NULL),
(3, 1, 3, 'Lower body', NULL),
(4, 1, 4, NULL, NULL),
(5, 1, 5, 'Full body', 'Check shoulder form before pressing.'),
(6, 1, 6, 'Mobility', NULL),
(7, 1, 7, NULL, NULL),
(8, 2, 1, 'Upper body', NULL),
(9, 2, 2, 'Cardio', NULL),
(10, 2, 3, 'Lower body', NULL),
(11, 2, 4, NULL, NULL),
(12, 2, 5, 'Full body', 'Check shoulder form before pressing.'),
(13, 2, 6, 'Mobility', NULL),
(14, 2, 7, NULL, NULL),
(15, 3, 1, NULL, NULL),
(16, 3, 2, NULL, NULL),
(17, 3, 3, NULL, NULL),
(18, 3, 4, NULL, NULL),
(19, 3, 5, NULL, NULL),
(20, 3, 6, NULL, NULL),
(21, 3, 7, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `workout_plan_exercises`
--

DROP TABLE IF EXISTS `workout_plan_exercises`;
CREATE TABLE `workout_plan_exercises` (
  `id` int(11) NOT NULL,
  `plan_day_id` int(11) NOT NULL,
  `exercise_id` int(11) NOT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `sets` tinyint(3) UNSIGNED NOT NULL,
  `reps` smallint(5) UNSIGNED NOT NULL,
  `load_text` varchar(20) DEFAULT NULL,
  `rest_seconds` smallint(5) UNSIGNED NOT NULL DEFAULT 60,
  `superset_group` tinyint(3) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `workout_plan_exercises`
--

INSERT INTO `workout_plan_exercises` (`id`, `plan_day_id`, `exercise_id`, `sort_order`, `sets`, `reps`, `load_text`, `rest_seconds`, `superset_group`) VALUES
(1, 1, 1, 1, 4, 8, '60 kg', 90, NULL),
(2, 1, 2, 2, 3, 10, '22 kg', 75, NULL),
(3, 1, 6, 3, 4, 12, '50 kg', 60, NULL),
(4, 1, 7, 4, 3, 12, '45 kg', 60, NULL),
(5, 1, 20, 5, 3, 10, '18 kg', 60, NULL),
(6, 1, 24, 6, 3, 15, '25 kg', 45, NULL),
(7, 2, 32, 1, 8, 1, NULL, 60, NULL),
(8, 2, 33, 2, 3, 1, NULL, 90, NULL),
(9, 2, 34, 3, 6, 1, NULL, 45, NULL),
(10, 3, 11, 1, 4, 8, '80 kg', 120, NULL),
(11, 3, 12, 2, 3, 10, '60 kg', 90, NULL),
(12, 3, 13, 3, 3, 12, '14 kg', 60, NULL),
(13, 3, 14, 4, 3, 12, '120 kg', 75, NULL),
(14, 3, 15, 5, 3, 12, '35 kg', 60, 1),
(15, 3, 16, 6, 4, 15, '40 kg', 45, 1),
(16, 5, 19, 1, 4, 6, '90 kg', 120, NULL),
(17, 5, 1, 2, 3, 10, '55 kg', 75, NULL),
(18, 5, 8, 3, 3, 8, 'BW', 90, NULL),
(19, 5, 18, 4, 3, 12, '24 kg', 60, NULL),
(20, 5, 31, 5, 3, 40, '32 kg', 60, NULL),
(21, 6, 35, 1, 2, 8, NULL, 30, NULL),
(22, 6, 36, 2, 2, 10, NULL, 30, NULL),
(23, 6, 29, 3, 3, 12, NULL, 30, NULL),
(24, 8, 1, 1, 4, 8, '60 kg', 90, NULL),
(25, 8, 2, 2, 3, 10, '22 kg', 75, NULL),
(26, 8, 6, 3, 4, 12, '50 kg', 60, NULL),
(27, 8, 7, 4, 3, 12, '45 kg', 60, NULL),
(28, 8, 27, 5, 3, 10, NULL, 60, NULL),
(29, 8, 24, 6, 3, 10, NULL, 60, NULL),
(30, 9, 32, 1, 8, 1, NULL, 60, NULL),
(31, 9, 33, 2, 3, 1, NULL, 90, NULL),
(32, 9, 34, 3, 6, 1, NULL, 45, NULL),
(33, 10, 11, 1, 4, 8, '80 kg', 120, NULL),
(34, 10, 12, 2, 3, 10, '60 kg', 90, NULL),
(35, 10, 13, 3, 3, 12, '14 kg', 60, NULL),
(36, 10, 14, 4, 3, 12, '120 kg', 75, NULL),
(37, 10, 15, 5, 3, 12, '35 kg', 60, 1),
(38, 10, 16, 6, 4, 15, '40 kg', 45, 1),
(39, 12, 19, 1, 4, 6, '90 kg', 120, NULL),
(40, 12, 1, 2, 3, 10, '55 kg', 75, NULL),
(41, 12, 8, 3, 3, 8, 'BW', 90, NULL),
(42, 12, 18, 4, 3, 12, '24 kg', 60, NULL),
(43, 12, 31, 5, 3, 40, '32 kg', 60, NULL),
(44, 13, 35, 1, 2, 8, NULL, 30, NULL),
(45, 13, 36, 2, 2, 10, NULL, 30, NULL),
(46, 13, 29, 3, 3, 12, NULL, 30, NULL),
(47, 15, 26, 1, 3, 10, NULL, 60, NULL),
(48, 15, 25, 2, 3, 10, NULL, 60, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `work_sessions`
--

DROP TABLE IF EXISTS `work_sessions`;
CREATE TABLE `work_sessions` (
  `id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `session_type` varchar(30) NOT NULL,
  `session_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `notes` varchar(500) DEFAULT NULL,
  `series_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `work_sessions`
--

INSERT INTO `work_sessions` (`id`, `instructor_id`, `session_type`, `session_date`, `start_time`, `end_time`, `notes`, `series_id`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 12, 'floor', '2026-09-21', '09:30:00', '10:30:00', NULL, 1, 7, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(2, 12, 'floor', '2026-09-23', '09:30:00', '10:30:00', NULL, 1, 7, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(3, 12, 'floor', '2026-09-28', '09:30:00', '10:30:00', NULL, 1, 7, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(4, 12, 'floor', '2026-09-30', '09:30:00', '10:30:00', NULL, 1, 7, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(5, 12, 'floor', '2026-10-05', '09:30:00', '10:30:00', NULL, 1, 7, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(6, 12, 'floor', '2026-10-07', '09:30:00', '10:30:00', NULL, 1, 7, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(7, 12, 'floor', '2026-10-12', '09:30:00', '10:30:00', NULL, 1, 7, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(8, 12, 'floor', '2026-10-14', '09:30:00', '10:30:00', NULL, 1, 7, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(9, 12, 'floor', '2026-10-19', '09:30:00', '10:30:00', NULL, 1, 7, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(10, 12, 'floor', '2026-10-21', '09:30:00', '10:30:00', NULL, 1, 7, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(11, 12, 'floor', '2026-10-26', '09:30:00', '10:30:00', NULL, 1, 7, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(12, 12, 'floor', '2026-10-28', '09:30:00', '10:30:00', NULL, 1, 7, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(13, 12, 'class', '2026-09-22', '11:00:00', '12:00:00', 'HIIT Bootcamp, Studio A', NULL, 7, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(14, 12, 'pt', '2026-09-25', '13:00:00', '15:30:00', 'Strength block with new PT clients', NULL, 7, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(15, 12, 'meeting', '2026-09-29', '08:00:00', '09:00:00', 'Monthly staff meeting', NULL, 7, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(16, 12, 'class', '2026-10-01', '17:30:00', '18:30:00', 'Spin class cover', NULL, 7, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(17, 12, 'orientation', '2026-10-02', '10:00:00', '11:00:00', 'New member orientation', NULL, 7, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(18, 20, 'class', '2026-10-14', '09:00:00', '10:00:00', 'Morning Vinyasa Yoga, Studio B', NULL, 10, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(19, 20, 'pt', '2026-10-14', '13:30:00', '14:30:00', 'Emma Miller, 1:1 coaching', NULL, 10, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(20, 20, 'class', '2026-10-16', '10:00:00', '11:00:00', 'Strength Foundations, Studio A', NULL, 10, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(21, 20, 'pt', '2026-10-16', '16:00:00', '17:00:00', 'Oliver Chen, 1:1 coaching', NULL, 10, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(22, 20, 'class', '2026-09-28', '09:00:00', '10:00:00', 'Strength Foundations, Studio A', NULL, 10, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(23, 20, 'pt', '2026-09-28', '10:30:00', '11:15:00', 'Oliver Chen, 1:1 coaching', NULL, 10, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(24, 20, 'class', '2026-09-28', '12:00:00', '13:00:00', 'Power Circuit, Studio B', NULL, 10, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(25, 20, 'pt', '2026-09-28', '14:00:00', '14:45:00', 'Amelia Davis, mobility assessment', NULL, 10, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(26, 20, 'class', '2026-09-28', '16:30:00', '17:30:00', 'Core & Stability, Studio A', NULL, 10, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(27, 21, 'floor', '2026-09-28', '10:00:00', '13:30:00', NULL, NULL, 10, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(28, 22, 'class', '2026-09-28', '10:00:00', '11:30:00', 'Spin Express, Studio C', NULL, 10, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(29, 22, 'floor', '2026-09-28', '11:30:00', '13:00:00', NULL, NULL, 10, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(30, 12, 'pt', '2026-09-28', '10:30:00', '13:00:00', 'Back-to-back PT clients', NULL, 10, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(31, 21, 'class', '2026-10-05', '09:00:00', '10:00:00', 'Strength Foundations, Studio A', NULL, 10, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(32, 22, 'class', '2026-10-06', '16:30:00', '17:30:00', 'Core & Stability, Studio A', NULL, 10, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(33, 20, 'class', '2026-09-21', '09:00:00', '10:00:00', 'Strength Foundations, Studio A', NULL, 10, '2026-09-27 19:15:01', '2026-09-27 19:15:01'),
(34, 20, 'pt', '2026-09-21', '14:00:00', '14:45:00', 'Amelia Davis, mobility assessment', NULL, 10, '2026-09-27 19:15:01', '2026-09-27 19:15:01');

-- --------------------------------------------------------

--
-- Table structure for table `work_session_series`
--

DROP TABLE IF EXISTS `work_session_series`;
CREATE TABLE `work_session_series` (
  `id` int(11) NOT NULL,
  `frequency` enum('daily','weekly','monthly') NOT NULL,
  `weekdays` varchar(20) DEFAULT NULL COMMENT 'Weekly only: ISO weekdays, e.g. 1,3,5 = Mon, Wed, Fri',
  `repeat_until` date NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `work_session_series`
--

INSERT INTO `work_session_series` (`id`, `frequency`, `weekdays`, `repeat_until`, `created_by`, `created_at`) VALUES
(1, 'weekly', '1,3', '2026-10-31', 7, '2026-09-27 19:15:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_attendance_class` (`class_id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_classes_instructor` (`instructor_id`);

--
-- Indexes for table `class_enrollments`
--
ALTER TABLE `class_enrollments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_class_enrollments_user` (`user_id`),
  ADD KEY `fk_class_enrollments_class` (`class_id`);

--
-- Indexes for table `class_payments`
--
ALTER TABLE `class_payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `class_fee_id` (`class_fee_id`);

--
-- Indexes for table `class_sessions`
--
ALTER TABLE `class_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_class_sessions_class` (`class_id`);

--
-- Indexes for table `exercises`
--
ALTER TABLE `exercises`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_exercises_name` (`name`),
  ADD KEY `idx_exercises_muscle` (`muscle_group`);

--
-- Indexes for table `instructor_clients`
--
ALTER TABLE `instructor_clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_instructor_member` (`instructor_id`,`member_id`),
  ADD KEY `fk_ic_member` (`member_id`);

--
-- Indexes for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_lr_status` (`status`,`start_date`),
  ADD KEY `idx_lr_instructor_dates` (`instructor_id`,`start_date`,`end_date`),
  ADD KEY `fk_lr_decided_by` (`decided_by`),
  ADD KEY `fk_lr_cancelled_by` (`cancelled_by`);

--
-- Indexes for table `leave_request_sessions`
--
ALTER TABLE `leave_request_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_lrs_request` (`leave_request_id`,`session_date`,`start_time`),
  ADD KEY `fk_lrs_work_session` (`work_session_id`),
  ADD KEY `fk_lrs_original` (`original_instructor_id`),
  ADD KEY `fk_lrs_replacement` (`replacement_instructor_id`);

--
-- Indexes for table `meal_logs`
--
ALTER TABLE `meal_logs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_meal_log_member_item_date` (`member_id`,`meal_item_id`,`log_date`),
  ADD KEY `fk_ml_meal_item` (`meal_item_id`);

--
-- Indexes for table `meal_plan_items`
--
ALTER TABLE `meal_plan_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_mpi_member_day` (`member_id`,`day_of_week`,`sort_order`),
  ADD KEY `fk_mpi_instructor` (`instructor_id`);

--
-- Indexes for table `meal_plan_requests`
--
ALTER TABLE `meal_plan_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_mpr_instructor_status` (`instructor_id`,`status`,`requested_at`),
  ADD KEY `fk_mpr_member` (`member_id`);

--
-- Indexes for table `membership_payments`
--
ALTER TABLE `membership_payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `membership_fee_id` (`membership_fee_id`);

--
-- Indexes for table `membership_plans`
--
ALTER TABLE `membership_plans`
  ADD PRIMARY KEY (`plan_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_msg_thread` (`sender_id`,`receiver_id`,`created_at`),
  ADD KEY `idx_msg_inbox` (`receiver_id`,`is_read`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `fk_orders_member` (`member_id`),
  ADD KEY `fk_orders_placed_by` (`placed_by`),
  ADD KEY `fk_orders_shipping_method` (`shipping_method_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_items_order` (`order_id`),
  ADD KEY `fk_order_items_variant` (`product_variant_id`);

--
-- Indexes for table `order_payments`
--
ALTER TABLE `order_payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD UNIQUE KEY `uq_order_payments_order` (`order_id`),
  ADD KEY `fk_order_payments_order` (`order_id`);

--
-- Indexes for table `order_status_history`
--
ALTER TABLE `order_status_history`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_order_status` (`order_id`,`status`),
  ADD KEY `idx_changed_by` (`changed_by`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_payments_recorded_by` (`recorded_by`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `key` (`key`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_products_category` (`category_id`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_images_product` (`product_id`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD UNIQUE KEY `uk_variant_product_size_color` (`product_id`,`size`,`color`);

--
-- Indexes for table `pt_session_payments`
--
ALTER TABLE `pt_session_payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `pt_booking_id` (`pt_booking_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `permission_id` (`permission_id`);

--
-- Indexes for table `shipping_methods`
--
ALTER TABLE `shipping_methods`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `key` (`key`);

--
-- Indexes for table `staff_profiles`
--
ALTER TABLE `staff_profiles`
  ADD PRIMARY KEY (`user_id`),
  ADD KEY `role_id` (`role_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_users_role` (`role_id`);

--
-- Indexes for table `user_memberships`
--
ALTER TABLE `user_memberships`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_memberships_user` (`user_id`),
  ADD KEY `fk_user_memberships_plan` (`plan_id`);

--
-- Indexes for table `workout_logs`
--
ALTER TABLE `workout_logs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_log_member_exercise_date` (`member_id`,`plan_exercise_id`,`log_date`),
  ADD KEY `fk_wl_plan_exercise` (`plan_exercise_id`);

--
-- Indexes for table `workout_plans`
--
ALTER TABLE `workout_plans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_wp_member_status` (`member_id`,`status`),
  ADD KEY `fk_wp_instructor` (`instructor_id`);

--
-- Indexes for table `workout_plan_days`
--
ALTER TABLE `workout_plan_days`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_plan_day` (`plan_id`,`day_of_week`);

--
-- Indexes for table `workout_plan_exercises`
--
ALTER TABLE `workout_plan_exercises`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_wpe_day_order` (`plan_day_id`,`sort_order`),
  ADD KEY `fk_wpe_exercise` (`exercise_id`);

--
-- Indexes for table `work_sessions`
--
ALTER TABLE `work_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ws_date` (`session_date`,`start_time`),
  ADD KEY `idx_ws_instructor_date` (`instructor_id`,`session_date`),
  ADD KEY `fk_ws_series` (`series_id`),
  ADD KEY `fk_ws_created_by` (`created_by`);

--
-- Indexes for table `work_session_series`
--
ALTER TABLE `work_session_series`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_wss_created_by` (`created_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `class_enrollments`
--
ALTER TABLE `class_enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `class_sessions`
--
ALTER TABLE `class_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `exercises`
--
ALTER TABLE `exercises`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `instructor_clients`
--
ALTER TABLE `instructor_clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `leave_requests`
--
ALTER TABLE `leave_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `leave_request_sessions`
--
ALTER TABLE `leave_request_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `meal_logs`
--
ALTER TABLE `meal_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `meal_plan_items`
--
ALTER TABLE `meal_plan_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `meal_plan_requests`
--
ALTER TABLE `meal_plan_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `membership_plans`
--
ALTER TABLE `membership_plans`
  MODIFY `plan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `order_status_history`
--
ALTER TABLE `order_status_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `shipping_methods`
--
ALTER TABLE `shipping_methods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `user_memberships`
--
ALTER TABLE `user_memberships`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `workout_logs`
--
ALTER TABLE `workout_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `workout_plans`
--
ALTER TABLE `workout_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `workout_plan_days`
--
ALTER TABLE `workout_plan_days`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `workout_plan_exercises`
--
ALTER TABLE `workout_plan_exercises`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `work_sessions`
--
ALTER TABLE `work_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `work_session_series`
--
ALTER TABLE `work_session_series`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `fk_attendance_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`);

--
-- Constraints for table `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `fk_classes_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `class_enrollments`
--
ALTER TABLE `class_enrollments`
  ADD CONSTRAINT `fk_class_enrollments_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`),
  ADD CONSTRAINT `fk_class_enrollments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `class_payments`
--
ALTER TABLE `class_payments`
  ADD CONSTRAINT `fk_class_payments_payment` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `class_sessions`
--
ALTER TABLE `class_sessions`
  ADD CONSTRAINT `fk_class_sessions_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`);

--
-- Constraints for table `instructor_clients`
--
ALTER TABLE `instructor_clients`
  ADD CONSTRAINT `fk_ic_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ic_member` FOREIGN KEY (`member_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD CONSTRAINT `fk_lr_cancelled_by` FOREIGN KEY (`cancelled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_lr_decided_by` FOREIGN KEY (`decided_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_lr_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `leave_request_sessions`
--
ALTER TABLE `leave_request_sessions`
  ADD CONSTRAINT `fk_lrs_original` FOREIGN KEY (`original_instructor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_lrs_replacement` FOREIGN KEY (`replacement_instructor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_lrs_request` FOREIGN KEY (`leave_request_id`) REFERENCES `leave_requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_lrs_work_session` FOREIGN KEY (`work_session_id`) REFERENCES `work_sessions` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `meal_logs`
--
ALTER TABLE `meal_logs`
  ADD CONSTRAINT `fk_ml_meal_item` FOREIGN KEY (`meal_item_id`) REFERENCES `meal_plan_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ml_member` FOREIGN KEY (`member_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `meal_plan_items`
--
ALTER TABLE `meal_plan_items`
  ADD CONSTRAINT `fk_mpi_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_mpi_member` FOREIGN KEY (`member_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `meal_plan_requests`
--
ALTER TABLE `meal_plan_requests`
  ADD CONSTRAINT `fk_mpr_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_mpr_member` FOREIGN KEY (`member_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `membership_payments`
--
ALTER TABLE `membership_payments`
  ADD CONSTRAINT `fk_membership_payments_payment` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_msg_receiver` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_msg_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_member` FOREIGN KEY (`member_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_orders_placed_by` FOREIGN KEY (`placed_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_orders_shipping_method` FOREIGN KEY (`shipping_method_id`) REFERENCES `shipping_methods` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_order_items_variant` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`);

--
-- Constraints for table `order_payments`
--
ALTER TABLE `order_payments`
  ADD CONSTRAINT `fk_order_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `fk_order_payments_payment` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_status_history`
--
ALTER TABLE `order_status_history`
  ADD CONSTRAINT `fk_osh_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `fk_osh_user` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_recorded_by` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `product_categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `fk_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `fk_variants_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pt_session_payments`
--
ALTER TABLE `pt_session_payments`
  ADD CONSTRAINT `fk_pt_session_payments_payment` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff_profiles`
--
ALTER TABLE `staff_profiles`
  ADD CONSTRAINT `staff_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `staff_profiles_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Constraints for table `user_memberships`
--
ALTER TABLE `user_memberships`
  ADD CONSTRAINT `fk_user_memberships_plan` FOREIGN KEY (`plan_id`) REFERENCES `membership_plans` (`plan_id`),
  ADD CONSTRAINT `fk_user_memberships_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `workout_logs`
--
ALTER TABLE `workout_logs`
  ADD CONSTRAINT `fk_wl_member` FOREIGN KEY (`member_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_wl_plan_exercise` FOREIGN KEY (`plan_exercise_id`) REFERENCES `workout_plan_exercises` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `workout_plans`
--
ALTER TABLE `workout_plans`
  ADD CONSTRAINT `fk_wp_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_wp_member` FOREIGN KEY (`member_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `workout_plan_days`
--
ALTER TABLE `workout_plan_days`
  ADD CONSTRAINT `fk_wpd_plan` FOREIGN KEY (`plan_id`) REFERENCES `workout_plans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `workout_plan_exercises`
--
ALTER TABLE `workout_plan_exercises`
  ADD CONSTRAINT `fk_wpe_day` FOREIGN KEY (`plan_day_id`) REFERENCES `workout_plan_days` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_wpe_exercise` FOREIGN KEY (`exercise_id`) REFERENCES `exercises` (`id`);

--
-- Constraints for table `work_sessions`
--
ALTER TABLE `work_sessions`
  ADD CONSTRAINT `fk_ws_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_ws_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ws_series` FOREIGN KEY (`series_id`) REFERENCES `work_session_series` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `work_session_series`
--
ALTER TABLE `work_session_series`
  ADD CONSTRAINT `fk_wss_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
-- ========================================================================
-- FitnessHub: completion of the database
-- ------------------------------------------------------------------------
-- Everything above this line is an unchanged copy of
-- database/fitnesshub_db.sql (exported 2026-11-28 17:02).
--
-- This section brings the database in line with the ER diagram
-- (database/ERdiagrams.drawio):
--   Part 1  Changes to existing tables
--   Part 2  The 9 missing tables
--   Part 3  Sample data (existing tables)
--   Part 4  Sample data (new tables)
--   Part 5  Foreign keys
--
-- Import into an EMPTY `fitnesshub_db` database.
-- Code that must change to match is listed in code-updates.md.
-- ========================================================================

-- ------------------------------------------------------------------------
-- Part 1: Changes to existing tables
-- ------------------------------------------------------------------------

-- users: account status and last-update time (ER diagram)
ALTER TABLE `users`
  ADD COLUMN `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active' AFTER `role_id`,
  ADD COLUMN `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() AFTER `created_at`;

UPDATE `users` SET `updated_at` = `created_at`;

-- staff_profiles: role is kept only on users.role_id (E2)
-- !! StaffProfile::create() still inserts role_id. See code-updates.md, section 2.
ALTER TABLE `staff_profiles`
  DROP FOREIGN KEY `staff_profiles_ibfk_2`;
ALTER TABLE `staff_profiles`
  DROP KEY `role_id`,
  DROP COLUMN `role_id`,
  ADD UNIQUE KEY `uq_staff_employee_id` (`employee_id`);

-- classes: capacity and fee (ER diagram)
ALTER TABLE `classes`
  ADD COLUMN `capacity` smallint(5) UNSIGNED NOT NULL DEFAULT 20 AFTER `instructor_id`,
  ADD COLUMN `fee` decimal(10,2) NOT NULL DEFAULT 0.00 AFTER `capacity`;

-- class_sessions: optional link to the instructor's work session (C1).
-- session_date / start_time / end_time stay, because the check-in code reads them.
ALTER TABLE `class_sessions`
  ADD COLUMN `work_session_id` int(11) DEFAULT NULL AFTER `class_id`,
  ADD KEY `fk_class_sessions_work_session` (`work_session_id`);

-- attendance: class_id replaced by class_session_id, plus method and recorded_by (B2)
-- !! Attendance check-in code still uses class_id. See code-updates.md, section 1.
ALTER TABLE `attendance`
  DROP FOREIGN KEY `fk_attendance_class`;
ALTER TABLE `attendance`
  DROP KEY `fk_attendance_class`,
  DROP COLUMN `class_id`,
  ADD COLUMN `class_session_id` int(11) DEFAULT NULL AFTER `user_id`,
  ADD COLUMN `method` enum('manual','qr_scan') NOT NULL DEFAULT 'manual' AFTER `class_session_id`,
  ADD COLUMN `recorded_by` int(11) DEFAULT NULL AFTER `method`,
  ADD KEY `fk_attendance_class_session` (`class_session_id`),
  ADD KEY `fk_attendance_recorded_by` (`recorded_by`),
  ADD KEY `idx_attendance_user_open` (`user_id`,`check_out_at`);

-- payments: payer, online gateway and verification details (ER diagram)
ALTER TABLE `payments`
  ADD COLUMN `payer_id` int(11) DEFAULT NULL AFTER `verification_status`,
  ADD COLUMN `gateway` varchar(30) DEFAULT NULL AFTER `recorded_by`,
  ADD COLUMN `gateway_reference` varchar(100) DEFAULT NULL AFTER `gateway`,
  ADD COLUMN `verified_by` int(11) DEFAULT NULL AFTER `gateway_reference`,
  ADD COLUMN `verified_at` timestamp NULL DEFAULT NULL AFTER `verified_by`,
  ADD KEY `fk_payments_payer` (`payer_id`),
  ADD KEY `fk_payments_verified_by` (`verified_by`);

-- orders: delivery address (ER diagram). cancelled_at / cancelled_reason stay (F1).
ALTER TABLE `orders`
  ADD COLUMN `delivery_name` varchar(100) DEFAULT NULL AFTER `channel`,
  ADD COLUMN `delivery_phone` varchar(20) DEFAULT NULL AFTER `delivery_name`,
  ADD COLUMN `delivery_address_line1` varchar(150) DEFAULT NULL AFTER `delivery_phone`,
  ADD COLUMN `delivery_address_line2` varchar(150) DEFAULT NULL AFTER `delivery_address_line1`,
  ADD COLUMN `delivery_city` varchar(80) DEFAULT NULL AFTER `delivery_address_line2`,
  ADD COLUMN `delivery_postal_code` varchar(10) DEFAULT NULL AFTER `delivery_city`;

-- order_status_history: optional note per status change (ER diagram)
ALTER TABLE `order_status_history`
  ADD COLUMN `note` varchar(255) DEFAULT NULL AFTER `changed_by`;

-- ------------------------------------------------------------------------
-- Part 2: The 9 missing tables
-- ------------------------------------------------------------------------

-- Member-only details, one row per member (users.role_id IS NULL)
CREATE TABLE `member_profiles` (
  `user_id` int(11) NOT NULL,
  `member_code` varchar(20) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other','prefer_not_to_say') DEFAULT NULL,
  `emergency_contact_name` varchar(100) DEFAULT NULL,
  `emergency_contact_phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `qr_version` smallint(5) UNSIGNED NOT NULL DEFAULT 1 COMMENT 'Increase to invalidate the old QR code',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uq_member_code` (`member_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Sidebar menu entries. parent_id NULL = top level; route NULL = group heading.
CREATE TABLE `nav_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `parent_id` int(11) DEFAULT NULL,
  `audience` enum('staff','member') NOT NULL,
  `label` varchar(100) NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `route` varchar(150) DEFAULT NULL,
  `permission_id` int(11) DEFAULT NULL COMMENT 'NULL = visible to everyone in the audience',
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_nav_parent_order` (`parent_id`,`sort_order`),
  KEY `idx_nav_audience` (`audience`,`is_active`),
  KEY `fk_nav_permission` (`permission_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Personal training bookings, each on an instructor's 'pt' work session.
-- active_work_session_id = work_session_id while the booking holds the slot,
-- NULL once cancelled. Its UNIQUE key allows only one live booking per slot.
CREATE TABLE `pt_bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `work_session_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `user_membership_id` int(11) DEFAULT NULL COMMENT 'Set when the session is covered by the plan''s included PT sessions',
  `fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('booked','completed','cancelled','no_show') NOT NULL DEFAULT 'booked',
  `active_work_session_id` int(11) DEFAULT NULL,
  `booked_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pt_active_session` (`active_work_session_id`),
  KEY `fk_pt_work_session` (`work_session_id`),
  KEY `idx_pt_member_status` (`member_id`,`status`),
  KEY `fk_pt_user_membership` (`user_membership_id`),
  KEY `fk_pt_booked_by` (`booked_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `equipment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `serial_number` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `purchase_date` date DEFAULT NULL,
  `status` enum('available','maintenance','out_of_order','retired') NOT NULL DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_equipment_serial` (`serial_number`),
  KEY `idx_equipment_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `equipment_maintenance_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `equipment_id` int(11) NOT NULL,
  `maintenance_type` enum('inspection','servicing','repair','replacement') NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `performed_on` date NOT NULL,
  `next_due_on` date DEFAULT NULL,
  `recorded_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_eml_equipment_date` (`equipment_id`,`performed_on`),
  KEY `idx_eml_next_due` (`next_due_on`),
  KEY `fk_eml_recorded_by` (`recorded_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Audit trail of every stock change. stock_after = stock level right after the change.
CREATE TABLE `stock_adjustments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_variant_id` int(11) NOT NULL,
  `quantity_change` int(11) NOT NULL COMMENT 'Positive adds stock, negative removes it',
  `stock_after` int(11) NOT NULL,
  `reason` enum('restock','sale','return','damaged','correction') NOT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `adjusted_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_sa_variant_date` (`product_variant_id`,`created_at`),
  KEY `fk_sa_adjusted_by` (`adjusted_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `support_tickets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `member_id` int(11) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `status` enum('open','in_progress','resolved','closed') NOT NULL DEFAULT 'open',
  `assigned_to` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_st_member` (`member_id`),
  KEY `idx_st_status` (`status`,`created_at`),
  KEY `fk_st_assigned_to` (`assigned_to`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `support_ticket_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ticket_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_stm_ticket` (`ticket_id`,`created_at`),
  KEY `fk_stm_sender` (`sender_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ends_at NULL = no end date
CREATE TABLE `announcements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `body` text NOT NULL,
  `audience` enum('all','members','staff','instructors') NOT NULL DEFAULT 'all',
  `starts_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `ends_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_ann_window` (`audience`,`starts_at`,`ends_at`),
  KEY `fk_ann_created_by` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------------------
-- Part 3: Sample data for existing tables
-- ------------------------------------------------------------------------

-- users.status: cover every value. 23 and 24 are the blank sign-up accounts.
UPDATE `users` SET `status` = 'inactive',  `updated_at` = '2026-10-01 09:00:00' WHERE `id` = 23;
UPDATE `users` SET `status` = 'suspended', `updated_at` = '2026-10-01 09:05:00' WHERE `id` = 24;

-- staff_profiles: one per staff account (one without a hire date)
INSERT INTO `staff_profiles` (`user_id`, `employee_id`, `hire_date`) VALUES
(7, 'EMP-0001', '2025-01-06'),
(8, 'EMP-0002', '2025-03-17'),
(9, 'EMP-0003', '2025-05-02'),
(10, 'EMP-0004', '2024-11-11'),
(12, 'EMP-0005', '2025-08-01'),
(20, 'EMP-0006', '2026-02-09'),
(21, 'EMP-0007', '2026-04-20'),
(22, 'EMP-0008', NULL);

-- classes: capacity/fee for the existing class, plus a free class and an inactive one
UPDATE `classes` SET `capacity` = 15, `fee` = 1500.00 WHERE `id` = 1;

INSERT INTO `classes` (`id`, `name`, `description`, `instructor_id`, `capacity`, `fee`, `status`, `created_at`) VALUES
(2, 'Strength Foundations', 'Barbell basics: squat, hinge, press and pull with coaching on form', 20, 12, 2000.00, 'ACTIVE', '2026-09-20 08:00:00'),
(3, 'Spin Express', 'Fast 90-minute indoor cycling session, free for members', 22, 20, 0.00, 'ACTIVE', '2026-09-20 08:10:00'),
(4, 'HIIT Bootcamp', 'High-intensity interval circuit. Paused until a new instructor is assigned', 12, 16, 1800.00, 'INACTIVE', '2026-09-15 08:00:00');

-- class_sessions: covers SCHEDULED / COMPLETED / CANCELLED, with and without a work session
INSERT INTO `class_sessions` (`id`, `class_id`, `work_session_id`, `session_date`, `start_time`, `end_time`, `status`, `created_at`) VALUES
(2, 2, 22, '2026-09-28', '09:00:00', '10:00:00', 'COMPLETED', '2026-09-20 08:00:00'),
(3, 3, 28, '2026-09-28', '10:00:00', '11:30:00', 'COMPLETED', '2026-09-20 08:10:00'),
(4, 2, 20, '2026-10-16', '10:00:00', '11:00:00', 'SCHEDULED', '2026-09-27 19:15:01'),
(5, 2, 31, '2026-10-05', '09:00:00', '10:00:00', 'SCHEDULED', '2026-09-27 19:15:01'),
(6, 4, 13, '2026-09-22', '11:00:00', '12:00:00', 'CANCELLED', '2026-09-15 08:00:00');

-- class_enrollments: adds a CANCELLED enrolment and a free-class enrolment
INSERT INTO `class_enrollments` (`id`, `user_id`, `class_id`, `status`, `enrolled_at`) VALUES
(3, 1, 2, 'ACTIVE', '2026-09-24 10:00:00'),
(4, 13, 3, 'ACTIVE', '2026-09-25 18:30:00'),
(5, 19, 2, 'CANCELLED', '2026-09-24 11:00:00');

-- attendance: the 7 existing rows were manual gym check-ins (class_session_id NULL).
-- New rows: a QR class check-in, a staff-recorded class check-in, and a member still checked in.
INSERT INTO `attendance` (`id`, `user_id`, `class_session_id`, `method`, `recorded_by`, `check_in_at`, `check_out_at`) VALUES
(8, 1, 2, 'qr_scan', NULL, '2026-09-28 08:52:10', '2026-09-28 10:04:30'),
(9, 13, 3, 'manual', 9, '2026-09-28 09:57:45', '2026-09-28 11:35:00'),
(10, 29, NULL, 'manual', 9, '2026-09-28 17:20:00', NULL);

-- user_memberships: an active Premium plan whose included PT sessions cover a booking
INSERT INTO `user_memberships` (`id`, `user_id`, `plan_id`, `start_date`, `end_date`, `status`, `created_at`) VALUES
(7, 27, 2, '2026-09-20', '2026-10-20', 'ACTIVE', '2026-09-20 09:15:00');

-- payments: fill the new columns for existing rows
UPDATE `payments` SET `payer_id` = 11 WHERE `id` IN (3, 4, 7);
UPDATE `payments` SET `payer_id` = 1  WHERE `id` = 6;
UPDATE `payments` SET `gateway` = 'payhere', `gateway_reference` = 'PH-320194857' WHERE `id` = 3;
UPDATE `payments` SET `verified_by` = 7, `verified_at` = '2026-09-21 14:02:00' WHERE `id` = 4;

-- New payments: class fee (verified), class fee by bank slip (awaiting verification),
-- membership fees (cash, and card through the gateway), a delivery order, and method 'other'
INSERT INTO `payments` (`id`, `amount`, `method`, `verification_status`, `payer_id`, `recorded_by`, `gateway`, `gateway_reference`, `verified_by`, `verified_at`, `notes`, `created_at`) VALUES
(8, 2000.00, 'cash', 'verified', 1, 9, NULL, NULL, NULL, NULL, 'Strength Foundations class fee', '2026-09-24 10:02:00'),
(9, 1500.00, 'bank_transfer', 'pending_verification', 11, 11, NULL, NULL, NULL, NULL, 'Yoga Basics fee, bank slip uploaded', '2026-09-27 09:50:00'),
(10, 5000.00, 'cash', 'verified', 17, 9, NULL, NULL, NULL, NULL, 'Basic plan, paid at front desk', '2026-09-17 08:30:00'),
(11, 8500.00, 'card', 'verified', 27, 27, 'payhere', 'PH-320877104', NULL, NULL, 'Premium plan, paid online', '2026-09-20 09:14:00'),
(12, 2700.00, 'card', 'verified', 1, 1, 'payhere', 'PH-321005562', NULL, NULL, 'Online order ORD-SEED-0006', '2026-09-24 12:40:00'),
(13, 3500.00, 'other', 'verified', 28, 9, NULL, NULL, 7, '2026-09-21 15:00:00', 'Gift voucher GV-1042 redeemed for PT session', '2026-09-21 13:55:00');

-- Link the new payments (class_fee_id -> class_enrollments.id, membership_fee_id -> user_memberships.id)
INSERT INTO `class_payments` (`payment_id`, `class_fee_id`) VALUES
(8, 3),
(9, 1);

INSERT INTO `membership_payments` (`payment_id`, `membership_fee_id`) VALUES
(10, 4),
(11, 7);

INSERT INTO `pt_session_payments` (`payment_id`, `pt_booking_id`) VALUES
(13, 5);

-- orders: delivery address for the existing delivery order, and a new delivery order
-- that goes all the way through handed_for_delivery to completed
UPDATE `orders` SET
  `delivery_name` = 'user2 example',
  `delivery_phone` = '3456789238',
  `delivery_address_line1` = '42 Temple Road',
  `delivery_address_line2` = NULL,
  `delivery_city` = 'Colombo 05',
  `delivery_postal_code` = '00500'
WHERE `id` = 16;

INSERT INTO `orders` (`id`, `order_number`, `member_id`, `guest_name`, `guest_phone`, `placed_by`, `shipping_method_id`, `channel`, `delivery_name`, `delivery_phone`, `delivery_address_line1`, `delivery_address_line2`, `delivery_city`, `delivery_postal_code`, `shipping_cost`, `subtotal`, `discount_amount`, `tax_amount`, `total_amount`, `status`, `notes`, `cancelled_at`, `cancelled_reason`, `created_at`, `updated_at`) VALUES
(20, 'ORD-SEED-0006', 1, NULL, NULL, 1, 2, 'online', 'user example', '5678901234', '17/3 Lake Drive', 'Apartment 4B', 'Kandy', '20000', 500.00, 2200.00, 0.00, 0.00, 2700.00, 'completed', 'Please call before delivery', NULL, NULL, '2026-09-24 12:38:00', '2026-09-26 16:10:00');

INSERT INTO `order_items` (`id`, `order_id`, `product_variant_id`, `product_name`, `variant_label`, `unit_price`, `quantity`, `line_subtotal`) VALUES
(11, 20, 3, 'Gym T-Shirt', 'M / Black', 2200.00, 1, 2200.00);

INSERT INTO `order_payments` (`payment_id`, `order_id`) VALUES
(12, 20);

-- order_status_history: every status, with and without a note
INSERT INTO `order_status_history` (`id`, `order_id`, `status`, `changed_by`, `note`, `changed_at`) VALUES
(1, 15, 'confirmed', 8, NULL, '2026-09-21 11:30:00'),
(2, 15, 'ready_for_pickup', 8, 'Packed and waiting at the front desk', '2026-09-21 15:00:00'),
(3, 15, 'completed', 9, 'Collected by member', '2026-09-22 10:15:00'),
(4, 16, 'confirmed', 8, 'Bank transfer verified', '2026-09-21 14:05:00'),
(5, 17, 'confirmed', 9, 'In-store sale', '2026-09-21 11:26:27'),
(6, 17, 'completed', 9, NULL, '2026-09-21 11:26:27'),
(7, 19, 'cancelled', 8, 'payment not received', '2026-09-21 11:26:27'),
(8, 20, 'confirmed', 8, NULL, '2026-09-24 12:45:00'),
(9, 20, 'handed_for_delivery', 8, 'Courier: Pronto, tracking PX-55021', '2026-09-25 09:30:00'),
(10, 20, 'completed', 8, 'Delivered', '2026-09-26 16:10:00');

-- ------------------------------------------------------------------------
-- Part 4: Sample data for the new tables
-- ------------------------------------------------------------------------

-- member_profiles: every gender value, a fully empty optional profile, and a re-issued QR code
INSERT INTO `member_profiles` (`user_id`, `member_code`, `date_of_birth`, `gender`, `emergency_contact_name`, `emergency_contact_phone`, `address`, `qr_version`, `created_at`, `updated_at`) VALUES
(1, 'MB-0001', '1998-04-12', 'male', 'Sunil Example', '0771112233', '17/3 Lake Drive, Kandy', 1, '2026-08-27 02:50:10', '2026-08-27 02:50:10'),
(11, 'MB-0011', '2001-11-30', 'female', 'Anoma Example', '0772223344', '42 Temple Road, Colombo 05', 2, '2026-08-27 02:56:38', '2026-09-15 10:00:00'),
(17, 'MB-0017', '2004-02-18', 'male', 'Ruwan Paranawithana', '0713334455', 'Maharagama', 1, '2026-09-27 15:51:32', '2026-09-27 15:51:32'),
(18, 'MB-0018', '2003-07-05', 'other', NULL, NULL, NULL, 1, '2026-09-27 15:56:43', '2026-09-27 15:56:43'),
(19, 'MB-0019', '2002-09-21', 'female', 'Chamari Muthumini', '0784445566', 'Nugegoda', 1, '2026-09-27 15:58:25', '2026-09-27 15:58:25'),
(27, 'MB-0027', '1990-01-08', 'prefer_not_to_say', 'Ishara Perera', '0775556677', 'Dehiwala', 1, '2026-09-10 03:00:00', '2026-09-10 03:00:00'),
(28, 'MB-0028', NULL, NULL, NULL, NULL, NULL, 1, '2026-09-12 12:15:00', '2026-09-12 12:15:00');

-- nav_items: the current staff sidebar (app/views/layouts/staff-layout.php) and member sidebar.
-- Top level = section, then group, then link. Ids 1-45 staff, 46-50 member.
INSERT INTO `nav_items` (`id`, `parent_id`, `audience`, `label`, `icon`, `route`, `permission_id`, `sort_order`, `is_active`) VALUES
(1, NULL, 'staff', 'My Work', NULL, NULL, NULL, 1, 1),
(2, NULL, 'staff', 'Operations', NULL, NULL, NULL, 2, 1),
(3, NULL, 'staff', 'eCommerce', NULL, NULL, NULL, 3, 1),
(4, 1, 'staff', 'Overview', 'pie-chart', '/portal/instructor', 15, 1, 1),
(5, 1, 'staff', 'My Clients', 'users', '/portal/clients', 15, 2, 1),
(6, 1, 'staff', 'My Schedule', 'calendar', '/portal/schedule', 26, 3, 1),
(7, 1, 'staff', 'Attendance', 'clipboard-check', '/portal/attendance', 11, 4, 1),
(8, 1, 'staff', 'Adherence Tracking', 'activity', '/portal/adherence', 22, 5, 1),
(9, 1, 'staff', 'Meal Plan Requests', 'clipboard-list', '/portal/meal-plan-requests', 21, 6, 1),
(10, 1, 'staff', 'Messages', 'message-circle', '/portal/messages', 18, 7, 1),
(11, 2, 'staff', 'Overview', 'pie-chart', '/portal', NULL, 1, 1),
(12, 2, 'staff', 'Members', 'users', NULL, NULL, 2, 1),
(13, 2, 'staff', 'Scheduling', 'calendar', NULL, NULL, 3, 1),
(14, 2, 'staff', 'Communication', 'message-circle', NULL, NULL, 4, 1),
(15, 2, 'staff', 'Payments', 'credit-card', NULL, NULL, 5, 1),
(16, 2, 'staff', 'Training', 'clipboard-list', NULL, NULL, 6, 1),
(17, 2, 'staff', 'Facility', 'tool', NULL, NULL, 7, 1),
(18, 2, 'staff', 'Insights', 'trending-up', NULL, NULL, 8, 1),
(19, 12, 'staff', 'Members', 'users', '/portal/members', 1, 1, 1),
(20, 12, 'staff', 'Membership Plans', 'id-card', '/portal/membership-plans', 16, 2, 1),
(21, 13, 'staff', 'Classes', 'folder', '/portal/classes', 2, 1, 1),
(22, 13, 'staff', 'Personal Training', 'user-check', '/portal/personal-training', 17, 2, 1),
(23, 13, 'staff', 'Instructor Sessions', 'calendar', '/portal/instructor-sessions', 6, 3, 1),
(24, 13, 'staff', 'Staff Availability', 'calendar', '/portal/staff-availability', 6, 4, 1),
(25, 13, 'staff', 'Leave Requests', 'calendar', '/portal/leave-requests', 32, 5, 1),
(26, 13, 'staff', 'Attendance', 'clipboard-check', '/portal/attendance', 11, 6, 1),
(27, 14, 'staff', 'Messages', 'message-circle', '/portal/messages', 18, 1, 1),
(28, 14, 'staff', 'Notifications', 'bell', '/portal/notifications', 19, 2, 1),
(29, 14, 'staff', 'Support', 'headset', '/portal/support-tickets', 3, 3, 1),
(30, 14, 'staff', 'Staff Requests', 'headset', '/portal/staff-requests', 32, 4, 1),
(31, 14, 'staff', 'Announcements', 'megaphone', '/portal/announcements', 19, 5, 0),
(32, 15, 'staff', 'Transactions', 'bar-chart', '/portal/payments', 13, 1, 1),
(33, 15, 'staff', 'Record Payment', 'credit-card', '/portal/payments/record', 14, 2, 1),
(34, 15, 'staff', 'Bank Slip Verification', 'file-check', '/portal/payments/bank-slips', 20, 3, 1),
(35, 15, 'staff', 'Payment Settings', 'settings', '/portal/payments/settings', 25, 4, 1),
(36, 16, 'staff', 'Assigned Plans', 'clipboard-list', '/portal/action-plans', 21, 1, 1),
(37, 16, 'staff', 'Adherence Tracking', 'activity', '/portal/adherence', 22, 2, 1),
(38, 17, 'staff', 'Equipment', 'tool', '/portal/equipment', 7, 1, 1),
(39, 17, 'staff', 'Facility Map', 'map', '/portal/facility-map', 23, 2, 1),
(40, 18, 'staff', 'Reports', 'trending-up', '/portal/reports', 9, 1, 1),
(41, 18, 'staff', 'At-Risk Members', 'alert-triangle', '/portal/reports/at-risk', 24, 2, 1),
(42, 3, 'staff', 'eCommerce', 'package', NULL, NULL, 1, 1),
(43, 42, 'staff', 'Orders', 'package', '/portal/orders', 5, 1, 1),
(44, 42, 'staff', 'Products', 'box', '/portal/products', 4, 2, 1),
(45, 42, 'staff', 'Categories', 'tag', '/portal/categories', 4, 3, 1),
(46, NULL, 'member', 'Dashboard', 'home', '/member', NULL, 1, 1),
(47, NULL, 'member', 'Membership', 'id-card', '/member/membership', NULL, 2, 1),
(48, NULL, 'member', 'Analytics', 'bar-chart', '/member/analytics', NULL, 3, 1),
(49, NULL, 'member', 'Classes', 'calendar', '/member/classes', NULL, 4, 1),
(50, NULL, 'member', 'Messages', 'message-circle', '/member/messages', NULL, 5, 1);

-- pt_bookings: 1 and 2 already have payments (pt_session_payments 6 and 7).
-- Covers booked / completed / cancelled / no_show, paid vs covered by plan, booked by staff vs member.
INSERT INTO `pt_bookings` (`id`, `work_session_id`, `member_id`, `user_membership_id`, `fee`, `status`, `active_work_session_id`, `booked_by`, `created_at`, `updated_at`) VALUES
(1, 14, 1, NULL, 3500.00, 'completed', 14, 9, '2026-09-21 11:20:00', '2026-09-25 15:35:00'),
(2, 19, 11, NULL, 3500.00, 'booked', 19, 11, '2026-09-21 11:22:00', '2026-09-21 11:22:00'),
(3, 25, 27, 7, 0.00, 'completed', 25, 9, '2026-09-22 09:00:00', '2026-09-28 14:50:00'),
(4, 30, 13, NULL, 3500.00, 'cancelled', NULL, 13, '2026-09-23 18:00:00', '2026-09-26 08:15:00'),
(5, 34, 28, NULL, 3500.00, 'no_show', 34, 9, '2026-09-19 10:00:00', '2026-09-21 15:00:00');

-- equipment: every status, one item without serial number or purchase date
INSERT INTO `equipment` (`id`, `name`, `category`, `serial_number`, `location`, `purchase_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Treadmill T-900', 'Cardio', 'TM900-24-0183', 'Cardio Zone', '2024-06-14', 'available', '2026-09-01 08:00:00', '2026-09-01 08:00:00'),
(2, 'Concept Rowing Machine', 'Cardio', 'RW-D-88172', 'Cardio Zone', '2023-11-02', 'maintenance', '2026-09-01 08:00:00', '2026-09-26 10:00:00'),
(3, 'Smith Machine', 'Strength', 'SM-PRO-5521', 'Free Weights Area', '2022-03-20', 'out_of_order', '2026-09-01 08:00:00', '2026-09-27 17:30:00'),
(4, 'Spin Bike', 'Cardio', 'SB-X2-0091', 'Studio C', '2025-01-10', 'available', '2026-09-01 08:00:00', '2026-09-01 08:00:00'),
(5, 'Elliptical Trainer E-200', 'Cardio', 'EL200-19-0042', 'Storage Room', '2019-05-08', 'retired', '2026-09-01 08:00:00', '2026-09-10 12:00:00'),
(6, 'Adjustable Dumbbell Set (2-24 kg)', 'Free Weights', NULL, 'Free Weights Area', NULL, 'available', '2026-09-01 08:00:00', '2026-09-01 08:00:00');

-- equipment_maintenance_logs: every type, with and without a next due date
INSERT INTO `equipment_maintenance_logs` (`id`, `equipment_id`, `maintenance_type`, `description`, `performed_on`, `next_due_on`, `recorded_by`, `created_at`) VALUES
(1, 1, 'servicing', 'Belt lubricated and motor checked', '2026-09-05', '2026-12-05', 9, '2026-09-05 11:00:00'),
(2, 1, 'inspection', 'Monthly safety inspection, no issues', '2026-09-25', '2026-10-25', 9, '2026-09-25 09:30:00'),
(3, 2, 'repair', 'Seat roller worn, replacement part ordered', '2026-09-26', NULL, 7, '2026-09-26 10:00:00'),
(4, 3, 'inspection', 'Safety catch failed inspection, taken out of use', '2026-09-27', NULL, 7, '2026-09-27 17:30:00'),
(5, 5, 'replacement', 'Replaced by two new spin bikes, unit moved to storage', '2026-09-10', NULL, 10, '2026-09-10 12:00:00');

-- stock_adjustments: each variant ends at its current stock_quantity (20 / 10 / 15 / 10)
INSERT INTO `stock_adjustments` (`id`, `product_variant_id`, `quantity_change`, `stock_after`, `reason`, `notes`, `adjusted_by`, `created_at`) VALUES
(1, 1, 22, 22, 'restock', 'Opening stock', 8, '2026-08-27 03:00:00'),
(2, 1, -1, 21, 'sale', 'ORD-SEED-0001', NULL, '2026-09-21 11:26:27'),
(3, 1, -1, 20, 'sale', 'ORD-SEED-0003 (in store)', 9, '2026-09-21 11:26:27'),
(4, 1, -1, 19, 'sale', 'ORD-SEED-0005', NULL, '2026-09-21 11:26:27'),
(5, 1, 1, 20, 'return', 'ORD-SEED-0005 cancelled, stock restored', 8, '2026-09-21 11:30:00'),
(6, 2, 13, 13, 'restock', 'Opening stock', 8, '2026-08-27 03:00:00'),
(7, 2, -2, 11, 'sale', 'ORD-SEED-0002', NULL, '2026-09-21 11:26:27'),
(8, 2, -1, 10, 'sale', 'ORD-SEED-0004', NULL, '2026-09-21 11:26:27'),
(9, 3, 16, 16, 'restock', 'Opening stock', 8, '2026-08-27 03:00:00'),
(10, 3, -1, 15, 'sale', 'ORD-SEED-0006', NULL, '2026-09-24 12:38:00'),
(11, 4, 12, 12, 'restock', 'Opening stock', 8, '2026-08-27 03:00:00'),
(12, 4, -1, 11, 'damaged', 'Print defect, removed from sale', 8, '2026-09-05 14:00:00'),
(13, 4, -1, 10, 'correction', 'Stock count found one fewer than recorded', 8, '2026-09-15 17:00:00');

-- support_tickets: every status, one unassigned
INSERT INTO `support_tickets` (`id`, `member_id`, `subject`, `status`, `assigned_to`, `created_at`, `updated_at`) VALUES
(1, 1, 'Locker 23 will not lock', 'open', NULL, '2026-09-28 07:45:00', '2026-09-28 07:45:00'),
(2, 11, 'Bank slip uploaded but class still unpaid', 'in_progress', 9, '2026-09-27 10:05:00', '2026-09-27 11:20:00'),
(3, 17, 'Cannot see my membership end date', 'resolved', 9, '2026-09-20 16:00:00', '2026-09-21 09:10:00'),
(4, 18, 'Request refund for cancelled Premium plan', 'closed', 7, '2026-09-13 12:00:00', '2026-09-16 15:30:00');

INSERT INTO `support_ticket_messages` (`id`, `ticket_id`, `sender_id`, `message`, `created_at`) VALUES
(1, 1, 1, 'The lock on locker 23 in the men''s changing room is jammed.', '2026-09-28 07:45:00'),
(2, 2, 11, 'I uploaded my bank slip for Yoga Basics yesterday but it still shows unpaid.', '2026-09-27 10:05:00'),
(3, 2, 9, 'Thanks, we have passed it to the payments team to verify. It usually takes one working day.', '2026-09-27 11:20:00'),
(4, 3, 17, 'My membership page does not show when my plan ends.', '2026-09-20 16:00:00'),
(5, 3, 9, 'Fixed. Your Basic plan ends on 17 October. Please refresh the page.', '2026-09-21 09:05:00'),
(6, 3, 17, 'I can see it now, thank you!', '2026-09-21 09:10:00'),
(7, 4, 18, 'I cancelled my Premium plan on day one. Can I get a refund?', '2026-09-13 12:00:00'),
(8, 4, 7, 'A partial refund has been issued to your card. Closing this ticket.', '2026-09-16 15:30:00');

-- announcements: every audience; past, current, open-ended and scheduled
INSERT INTO `announcements` (`id`, `title`, `body`, `audience`, `starts_at`, `ends_at`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Gym closed for Poya day', 'The gym will be closed all day on the Poya holiday. Normal hours resume the next morning.', 'all', '2026-09-20 00:00:00', '2026-09-26 23:59:59', 10, '2026-09-18 09:00:00', '2026-09-18 09:00:00'),
(2, 'New Spin Express class', 'Spin Express runs in Studio C and is free for all members. Book from the Classes page.', 'members', '2026-09-21 06:00:00', NULL, 7, '2026-09-20 17:00:00', '2026-09-20 17:00:00'),
(3, 'Monthly staff meeting', 'All staff: monthly meeting on 29 September at 8:00 AM in the studio.', 'staff', '2026-09-24 08:00:00', '2026-09-29 09:00:00', 10, '2026-09-24 08:00:00', '2026-09-24 08:00:00'),
(4, 'Updated leave request process', 'Please submit leave requests at least 48 hours ahead so classes can be covered.', 'instructors', '2026-09-25 08:00:00', '2026-10-31 23:59:59', 10, '2026-09-25 08:00:00', '2026-09-25 08:00:00'),
(5, 'Holiday season opening hours', 'From 20 December the gym opens 7 AM to 7 PM. Full schedule to follow.', 'all', '2026-12-15 00:00:00', '2027-01-05 23:59:59', 10, '2026-11-28 10:00:00', '2026-11-28 10:00:00');

-- ------------------------------------------------------------------------
-- Part 5: Foreign keys
-- ------------------------------------------------------------------------

ALTER TABLE `attendance`
  ADD CONSTRAINT `fk_attendance_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_attendance_class_session` FOREIGN KEY (`class_session_id`) REFERENCES `class_sessions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_attendance_recorded_by` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `class_sessions`
  ADD CONSTRAINT `fk_class_sessions_work_session` FOREIGN KEY (`work_session_id`) REFERENCES `work_sessions` (`id`) ON DELETE SET NULL;

ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_payer` FOREIGN KEY (`payer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_payments_verified_by` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

-- Payment link tables (D1: existing column names kept)
ALTER TABLE `class_payments`
  ADD CONSTRAINT `fk_class_payments_enrollment` FOREIGN KEY (`class_fee_id`) REFERENCES `class_enrollments` (`id`);

ALTER TABLE `membership_payments`
  ADD CONSTRAINT `fk_membership_payments_membership` FOREIGN KEY (`membership_fee_id`) REFERENCES `user_memberships` (`id`);

ALTER TABLE `pt_session_payments`
  ADD CONSTRAINT `fk_pt_session_payments_booking` FOREIGN KEY (`pt_booking_id`) REFERENCES `pt_bookings` (`id`);

ALTER TABLE `member_profiles`
  ADD CONSTRAINT `fk_mp_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `nav_items`
  ADD CONSTRAINT `fk_nav_parent` FOREIGN KEY (`parent_id`) REFERENCES `nav_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_nav_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE SET NULL;

ALTER TABLE `pt_bookings`
  ADD CONSTRAINT `fk_pt_work_session` FOREIGN KEY (`work_session_id`) REFERENCES `work_sessions` (`id`),
  ADD CONSTRAINT `fk_pt_member` FOREIGN KEY (`member_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pt_user_membership` FOREIGN KEY (`user_membership_id`) REFERENCES `user_memberships` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_pt_booked_by` FOREIGN KEY (`booked_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `equipment_maintenance_logs`
  ADD CONSTRAINT `fk_eml_equipment` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_eml_recorded_by` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `stock_adjustments`
  ADD CONSTRAINT `fk_sa_variant` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`),
  ADD CONSTRAINT `fk_sa_adjusted_by` FOREIGN KEY (`adjusted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `support_tickets`
  ADD CONSTRAINT `fk_st_member` FOREIGN KEY (`member_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_st_assigned_to` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `support_ticket_messages`
  ADD CONSTRAINT `fk_stm_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `support_tickets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_stm_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `announcements`
  ADD CONSTRAINT `fk_ann_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

-- ========================================================================
-- End of completion section
-- ========================================================================

-- BEGIN CLASS MANAGEMENT UPGRADE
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
-- END CLASS MANAGEMENT UPGRADE

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
