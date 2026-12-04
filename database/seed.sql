-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 02:57 AM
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

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `body`, `audience`, `starts_at`, `ends_at`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Gym closed for Poya day', 'The gym will be closed all day on the Poya holiday. Normal hours resume the next morning.', 'all', '2026-09-20 00:00:00', '2026-09-26 23:59:59', 10, '2026-09-18 09:00:00', '2026-09-18 09:00:00'),
(2, 'New Spin Express class', 'Spin Express runs in Studio C and is free for all members. Book from the Classes page.', 'members', '2026-09-21 06:00:00', NULL, 7, '2026-09-20 17:00:00', '2026-09-20 17:00:00'),
(3, 'Monthly staff meeting', 'All staff: monthly meeting on 29 September at 8:00 AM in the studio.', 'staff', '2026-09-24 08:00:00', '2026-09-29 09:00:00', 10, '2026-09-24 08:00:00', '2026-09-24 08:00:00'),
(4, 'Updated leave request process', 'Please submit leave requests at least 48 hours ahead so classes can be covered.', 'instructors', '2026-09-25 08:00:00', '2026-10-31 23:59:59', 10, '2026-09-25 08:00:00', '2026-09-25 08:00:00'),
(5, 'Holiday season opening hours', 'From 20 December the gym opens 7 AM to 7 PM. Full schedule to follow.', 'all', '2026-12-15 00:00:00', '2027-01-05 23:59:59', 10, '2026-11-28 10:00:00', '2026-11-28 10:00:00');

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `user_id`, `class_session_id`, `method`, `recorded_by`, `check_in_at`, `check_out_at`) VALUES
(1, 1, NULL, 'manual', NULL, '2026-09-27 06:39:45', '2026-09-27 06:39:53'),
(2, 11, NULL, 'manual', NULL, '2026-09-27 07:00:02', '2026-09-27 07:00:10'),
(3, 11, NULL, 'manual', NULL, '2026-09-27 07:00:24', '2026-09-27 07:05:11'),
(4, 1, NULL, 'manual', NULL, '2026-09-27 07:05:01', '2026-09-27 07:05:21'),
(5, 1, NULL, 'manual', NULL, '2026-09-27 07:06:26', '2026-09-27 08:46:48'),
(6, 11, NULL, 'manual', NULL, '2026-09-27 07:06:38', '2026-09-27 09:46:50'),
(7, 17, NULL, 'manual', NULL, '2026-09-27 16:00:52', '2026-09-27 16:03:20'),
(8, 1, 2, 'qr_scan', NULL, '2026-09-28 08:52:10', '2026-09-28 10:04:30'),
(9, 13, 3, 'manual', 9, '2026-09-28 09:57:45', '2026-09-28 11:35:00'),
(10, 29, NULL, 'manual', 9, '2026-09-28 17:20:00', NULL);

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `name`, `description`, `instructor_id`, `capacity`, `fee`, `status`, `created_at`) VALUES
(1, 'Yoga Basics', 'Beginner-friendly yoga session', 12, 15, 1500.00, 'ACTIVE', '2026-09-27 09:44:54'),
(2, 'Strength Foundations', 'Barbell basics: squat, hinge, press and pull with coaching on form', 20, 12, 2000.00, 'ACTIVE', '2026-09-20 08:00:00'),
(3, 'Spin Express', 'Fast 90-minute indoor cycling session, free for members', 22, 20, 0.00, 'ACTIVE', '2026-09-20 08:10:00'),
(4, 'HIIT Bootcamp', 'High-intensity interval circuit. Paused until a new instructor is assigned', 12, 16, 1800.00, 'INACTIVE', '2026-09-15 08:00:00');

--
-- Dumping data for table `class_enrollments`
--

INSERT INTO `class_enrollments` (`id`, `user_id`, `class_id`, `status`, `enrolled_at`) VALUES
(1, 11, 1, 'ACTIVE', '2026-09-27 09:44:55'),
(2, 17, 1, 'ACTIVE', '2026-09-27 16:03:06'),
(3, 1, 2, 'ACTIVE', '2026-09-24 10:00:00'),
(4, 13, 3, 'ACTIVE', '2026-09-25 18:30:00'),
(5, 19, 2, 'CANCELLED', '2026-09-24 11:00:00');

--
-- Dumping data for table `class_payments`
--

INSERT INTO `class_payments` (`payment_id`, `class_fee_id`) VALUES
(9, 1),
(8, 3);

--
-- Dumping data for table `class_sessions`
--

INSERT INTO `class_sessions` (`id`, `class_id`, `work_session_id`, `session_date`, `start_time`, `end_time`, `status`, `created_at`) VALUES
(1, 1, NULL, '2026-11-29', '18:00:00', '19:00:00', 'SCHEDULED', '2026-09-27 09:44:54'),
(2, 2, 22, '2026-09-28', '09:00:00', '10:00:00', 'COMPLETED', '2026-09-20 08:00:00'),
(3, 3, 28, '2026-09-28', '10:00:00', '11:30:00', 'COMPLETED', '2026-09-20 08:10:00'),
(4, 2, 20, '2026-10-16', '10:00:00', '11:00:00', 'SCHEDULED', '2026-09-27 19:15:01'),
(5, 2, 31, '2026-10-05', '09:00:00', '10:00:00', 'SCHEDULED', '2026-09-27 19:15:01'),
(6, 4, 13, '2026-09-22', '11:00:00', '12:00:00', 'CANCELLED', '2026-09-15 08:00:00');

--
-- Dumping data for table `equipment`
--

INSERT INTO `equipment` (`id`, `name`, `category`, `serial_number`, `location`, `purchase_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Treadmill T-900', 'Cardio', 'TM900-24-0183', 'Cardio Zone', '2024-06-14', 'available', '2026-09-01 08:00:00', '2026-09-01 08:00:00'),
(2, 'Concept Rowing Machine', 'Cardio', 'RW-D-88172', 'Cardio Zone', '2023-11-02', 'maintenance', '2026-09-01 08:00:00', '2026-09-26 10:00:00'),
(3, 'Smith Machine', 'Strength', 'SM-PRO-5521', 'Free Weights Area', '2022-03-20', 'out_of_order', '2026-09-01 08:00:00', '2026-09-27 17:30:00'),
(4, 'Spin Bike', 'Cardio', 'SB-X2-0091', 'Studio C', '2025-01-10', 'available', '2026-09-01 08:00:00', '2026-09-01 08:00:00'),
(5, 'Elliptical Trainer E-200', 'Cardio', 'EL200-19-0042', 'Storage Room', '2019-05-08', 'retired', '2026-09-01 08:00:00', '2026-09-10 12:00:00'),
(6, 'Adjustable Dumbbell Set (2-24 kg)', 'Free Weights', NULL, 'Free Weights Area', NULL, 'available', '2026-09-01 08:00:00', '2026-09-01 08:00:00');

--
-- Dumping data for table `equipment_maintenance_logs`
--

INSERT INTO `equipment_maintenance_logs` (`id`, `equipment_id`, `maintenance_type`, `description`, `performed_on`, `next_due_on`, `recorded_by`, `created_at`) VALUES
(1, 1, 'servicing', 'Belt lubricated and motor checked', '2026-09-05', '2026-12-05', 9, '2026-09-05 11:00:00'),
(2, 1, 'inspection', 'Monthly safety inspection, no issues', '2026-09-25', '2026-10-25', 9, '2026-09-25 09:30:00'),
(3, 2, 'repair', 'Seat roller worn, replacement part ordered', '2026-09-26', NULL, 7, '2026-09-26 10:00:00'),
(4, 3, 'inspection', 'Safety catch failed inspection, taken out of use', '2026-09-27', NULL, 7, '2026-09-27 17:30:00'),
(5, 5, 'replacement', 'Replaced by two new spin bikes, unit moved to storage', '2026-09-10', NULL, 10, '2026-09-10 12:00:00');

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

--
-- Dumping data for table `instructor_clients`
--

INSERT INTO `instructor_clients` (`id`, `instructor_id`, `member_id`, `client_type`, `status`, `flag_title`, `flag_note`, `created_at`) VALUES
(1, 12, 1, '1-on-1', 'active', 'Shoulder flag on file', 'Keep overhead pressing under 12 reps and check form on Friday.', '2026-09-01 09:00:00'),
(2, 12, 11, 'group', 'active', NULL, NULL, '2026-09-24 09:00:00');

--
-- Dumping data for table `leave_requests`
--

INSERT INTO `leave_requests` (`id`, `instructor_id`, `leave_type`, `reason`, `start_date`, `end_date`, `status`, `submitted_at`, `decided_by`, `decided_at`, `cancelled_by`, `cancelled_at`) VALUES
(1, 20, 'planned', 'Family holiday', '2026-10-14', '2026-10-18', 'pending', '2026-09-21 10:05:00', NULL, NULL, NULL, NULL),
(2, 20, 'immediate', 'Family emergency', '2026-09-28', '2026-09-28', 'pending', '2026-09-27 08:16:00', NULL, NULL, NULL, NULL),
(3, 20, 'planned', 'Fitness conference', '2026-10-05', '2026-10-06', 'approved', '2026-09-15 09:30:00', 10, '2026-09-20 16:42:00', NULL, NULL),
(4, 20, 'immediate', 'Feeling unwell', '2026-09-21', '2026-09-21', 'rejected', '2026-09-21 07:10:00', 10, '2026-09-21 07:25:00', NULL, NULL);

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

--
-- Dumping data for table `meal_plan_requests`
--

INSERT INTO `meal_plan_requests` (`id`, `member_id`, `instructor_id`, `goal`, `notes`, `status`, `requested_at`, `completed_at`) VALUES
(1, 27, 12, 'Muscle gain', 'Vegetarian. Trains at 6 PM on weekdays.', 'pending', '2026-09-27 13:35:00', NULL),
(2, 28, 12, 'Fat loss', 'Lactose intolerant. Prefers rice over bread.', 'pending', '2026-09-26 03:10:00', NULL),
(3, 29, 12, 'Endurance', 'Training for the Colombo marathon. No seafood.', 'pending', '2026-09-24 15:45:00', NULL),
(4, 27, 20, 'Muscle gain', 'Asked Maya as well for a second opinion.', 'pending', '2026-09-27 13:40:00', NULL);

--
-- Dumping data for table `membership_payments`
--

INSERT INTO `membership_payments` (`payment_id`, `membership_fee_id`) VALUES
(10, 4),
(11, 7);

--
-- Dumping data for table `membership_plans`
--

INSERT INTO `membership_plans` (`plan_id`, `plan_name`, `description`, `duration_days`, `price`, `included_pt_sessions`, `status`, `created_at`) VALUES
(1, 'Basic', 'General gym access with standard equipment', 30, 5000.00, 0, 'ACTIVE', '2026-09-26 03:29:46'),
(2, 'Premium', 'Gym access with personal training sessions', 30, 8500.00, 4, 'ACTIVE', '2026-09-26 03:29:46'),
(3, '5 Month', 'kjdfkjskfjl', 150, 15000.00, 5, 'ACTIVE', '2026-09-26 03:33:25'),
(4, 'sdfafda', '', 30, 50000.00, 0, 'ACTIVE', '2026-09-28 08:24:23');

--
-- Dumping data for table `member_profiles`
--

INSERT INTO `member_profiles` (`user_id`, `member_code`, `date_of_birth`, `gender`, `emergency_contact_name`, `emergency_contact_phone`, `address`, `qr_version`, `created_at`, `updated_at`) VALUES
(1, 'MB-0001', '1998-04-12', 'male', 'Sunil Example', '0771112233', '17/3 Lake Drive, Kandy', 1, '2026-08-27 02:50:10', '2026-08-27 02:50:10'),
(11, 'MB-0011', '2001-11-30', 'female', 'Anoma Example', '0772223344', '42 Temple Road, Colombo 05', 2, '2026-08-27 02:56:38', '2026-09-15 10:00:00'),
(17, 'MB-0017', '2004-02-18', 'male', 'Ruwan Paranawithana', '0713334455', 'Maharagama', 1, '2026-09-27 15:51:32', '2026-09-27 15:51:32'),
(18, 'MB-0018', '2003-07-05', 'other', NULL, NULL, NULL, 1, '2026-09-27 15:56:43', '2026-09-27 15:56:43'),
(19, 'MB-0019', '2002-09-21', 'female', 'Chamari Muthumini', '0784445566', 'Nugegoda', 1, '2026-09-27 15:58:25', '2026-09-27 15:58:25'),
(27, 'MB-0027', '1990-01-08', 'prefer_not_to_say', 'Ishara Perera', '0775556677', 'Dehiwala', 1, '2026-09-10 03:00:00', '2026-09-10 03:00:00'),
(28, 'MB-0028', NULL, NULL, NULL, NULL, NULL, 1, '2026-09-12 12:15:00', '2026-09-12 12:15:00');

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

--
-- Dumping data for table `nav_items`
--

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

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `member_id`, `guest_name`, `guest_phone`, `placed_by`, `shipping_method_id`, `channel`, `delivery_name`, `delivery_phone`, `delivery_address_line1`, `delivery_address_line2`, `delivery_city`, `delivery_postal_code`, `shipping_cost`, `subtotal`, `discount_amount`, `tax_amount`, `total_amount`, `status`, `notes`, `cancelled_at`, `cancelled_reason`, `created_at`, `updated_at`) VALUES
(15, 'ORD-SEED-0001', 11, NULL, NULL, 11, 1, 'online', NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 6500.00, 0.00, 0.00, 6500.00, 'completed', NULL, NULL, NULL, '2026-09-21 11:26:27', '2026-09-21 11:26:27'),
(16, 'ORD-SEED-0002', 11, NULL, NULL, 11, 2, 'online', 'user2 example', '3456789238', '42 Temple Road', NULL, 'Colombo 05', '00500', 500.00, 23000.00, 0.00, 0.00, 23500.00, 'confirmed', NULL, NULL, NULL, '2026-09-21 11:26:27', '2026-11-29 13:15:52'),
(17, 'ORD-SEED-0003', NULL, 'Walk-in Customer', '0771234567', 1, 1, 'in_store', NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 6500.00, 0.00, 0.00, 6500.00, 'completed', 'In-store sale', NULL, NULL, '2026-09-21 11:26:27', '2026-09-23 10:23:30'),
(18, 'ORD-SEED-0004', 11, NULL, NULL, 11, 1, 'online', NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 11500.00, 0.00, 0.00, 11500.00, 'pending', NULL, NULL, NULL, '2026-09-21 11:26:27', '2026-09-21 11:26:27'),
(19, 'ORD-SEED-0005', 11, NULL, NULL, 11, 1, 'online', NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 6500.00, 0.00, 0.00, 6500.00, 'cancelled', NULL, '2026-09-21 11:26:27', 'payment not received', '2026-09-21 11:26:27', '2026-09-21 11:26:27'),
(20, 'ORD-SEED-0006', 1, NULL, NULL, 1, 2, 'online', 'user example', '5678901234', '17/3 Lake Drive', 'Apartment 4B', 'Kandy', '20000', 500.00, 2200.00, 0.00, 0.00, 2700.00, 'completed', 'Please call before delivery', NULL, NULL, '2026-09-24 12:38:00', '2026-09-26 16:10:00');

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_variant_id`, `product_name`, `variant_label`, `unit_price`, `quantity`, `line_subtotal`) VALUES
(6, 15, 1, 'Whey Protein', '1kg', 6500.00, 1, 6500.00),
(7, 16, 2, 'Whey Protein', '2kg', 11500.00, 2, 23000.00),
(8, 17, 1, 'Whey Protein', '1kg', 6500.00, 1, 6500.00),
(9, 18, 2, 'Whey Protein', '2kg', 11500.00, 1, 11500.00),
(10, 19, 1, 'Whey Protein', '1kg', 6500.00, 1, 6500.00),
(11, 20, 3, 'Gym T-Shirt', 'M / Black', 2200.00, 1, 2200.00);

--
-- Dumping data for table `order_payments`
--

INSERT INTO `order_payments` (`payment_id`, `order_id`) VALUES
(3, 15),
(4, 16),
(5, 17),
(12, 20);

--
-- Dumping data for table `order_status_history`
--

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

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `amount`, `method`, `verification_status`, `payer_id`, `recorded_by`, `gateway`, `gateway_reference`, `verified_by`, `verified_at`, `notes`, `created_at`) VALUES
(1, 2200.00, 'cash', 'verified', NULL, 7, NULL, NULL, NULL, NULL, NULL, '2026-09-10 21:05:32'),
(2, 2200.00, 'card', 'verified', NULL, 7, NULL, NULL, NULL, NULL, NULL, '2026-09-20 01:13:43'),
(3, 6500.00, 'card', 'verified', 11, 11, 'payhere', 'PH-320194857', NULL, NULL, 'Sample data', '2026-09-21 11:26:27'),
(4, 23500.00, 'bank_transfer', 'verified', 11, 1, NULL, NULL, 7, '2026-09-21 14:02:00', 'Sample data', '2026-09-21 11:26:27'),
(5, 6500.00, 'cash', 'verified', NULL, 1, NULL, NULL, NULL, NULL, 'Sample data', '2026-09-21 11:26:27'),
(6, 3500.00, 'cash', 'verified', 1, 1, NULL, NULL, NULL, NULL, 'Sample PT session payment', '2026-09-21 11:26:27'),
(7, 3500.00, 'card', 'verified', 11, 1, NULL, NULL, NULL, NULL, 'Sample PT session payment', '2026-09-21 11:26:27'),
(8, 2000.00, 'cash', 'verified', 1, 9, NULL, NULL, NULL, NULL, 'Strength Foundations class fee', '2026-09-24 10:02:00'),
(9, 1500.00, 'bank_transfer', 'pending_verification', 11, 11, NULL, NULL, NULL, NULL, 'Yoga Basics fee, bank slip uploaded', '2026-09-27 09:50:00'),
(10, 5000.00, 'cash', 'verified', 17, 9, NULL, NULL, NULL, NULL, 'Basic plan, paid at front desk', '2026-09-17 08:30:00'),
(11, 8500.00, 'card', 'verified', 27, 27, 'payhere', 'PH-320877104', NULL, NULL, 'Premium plan, paid online', '2026-09-20 09:14:00'),
(12, 2700.00, 'card', 'verified', 1, 1, 'payhere', 'PH-321005562', NULL, NULL, 'Online order ORD-SEED-0006', '2026-09-24 12:40:00'),
(13, 3500.00, 'other', 'verified', 28, 9, NULL, NULL, 7, '2026-09-21 15:00:00', 'Gift voucher GV-1042 redeemed for PT session', '2026-09-21 13:55:00');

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

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `base_price`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Whey Protein', 'Chocolate flavored whey protein powder', 6500.00, 1, '2026-08-27 02:57:33', '2026-08-27 02:57:33'),
(2, 1, 'Gym T-Shirt', 'FitnessHub branded training tee', 2200.00, 1, '2026-08-27 02:57:33', '2026-08-27 02:57:33');

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Supplements', 'Protein powders, vitamins, and pre-workout', '2026-08-27 02:57:33'),
(4, 'Apparel', 'Gym shirts, leggings, and hoodies', '2026-09-21 12:57:41'),
(5, 'Accessories', 'Shaker bottles, gym bags, and lifting straps', '2026-09-21 12:57:41'),
(6, 'Relaxation', 'Foam rollers, massage guns, and recovery balms', '2026-09-21 12:57:41'),
(8, 'Fitnees', 'Fitness related stuff', '2026-09-24 06:03:00');

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `size`, `color`, `sku`, `price`, `stock_quantity`, `is_active`, `created_at`) VALUES
(1, 1, '1kg', NULL, 'WP-1KG-CHOC', 6500.00, 20, 1, '2026-08-27 02:57:33'),
(2, 1, '2kg', NULL, 'WP-2KG-CHOC', 11500.00, 10, 1, '2026-08-27 02:57:33'),
(3, 2, 'M', 'Black', 'TSHIRT-M-BLK', 2200.00, 15, 1, '2026-08-27 02:57:33'),
(4, 2, 'L', 'Black', 'TSHIRT-L-BLK', 2200.00, 10, 1, '2026-08-27 02:57:33');

--
-- Dumping data for table `pt_bookings`
--

INSERT INTO `pt_bookings` (`id`, `work_session_id`, `member_id`, `user_membership_id`, `fee`, `status`, `active_work_session_id`, `booked_by`, `created_at`, `updated_at`) VALUES
(1, 14, 1, NULL, 3500.00, 'completed', 14, 9, '2026-09-21 11:20:00', '2026-09-25 15:35:00'),
(2, 19, 11, NULL, 3500.00, 'booked', 19, 11, '2026-09-21 11:22:00', '2026-09-21 11:22:00'),
(3, 25, 27, 7, 0.00, 'completed', 25, 9, '2026-09-22 09:00:00', '2026-09-28 14:50:00'),
(4, 30, 13, NULL, 3500.00, 'cancelled', NULL, 13, '2026-09-23 18:00:00', '2026-09-26 08:15:00'),
(5, 34, 28, NULL, 3500.00, 'no_show', 34, 9, '2026-09-19 10:00:00', '2026-09-21 15:00:00');

--
-- Dumping data for table `pt_session_payments`
--

INSERT INTO `pt_session_payments` (`payment_id`, `pt_booking_id`) VALUES
(6, 1),
(7, 2),
(13, 5);

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`) VALUES
(1, 'receptionist', 'Front desk: members, classes, support tickets'),
(2, 'ecommerce_admin', 'Store: inventory, products, orders'),
(3, 'super_admin', 'Full operational access — superset of receptionist + ecommerce_admin'),
(4, 'manager', 'Oversight: everything super_admin has, plus reports and admin provisioning'),
(5, 'instructor', 'Leads classes and manages personal training clients');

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

--
-- Dumping data for table `shipping_methods`
--

INSERT INTO `shipping_methods` (`id`, `key`, `name`, `base_cost`, `requires_address`, `is_active`) VALUES
(1, 'pickup', 'Pickup at Gym', 0.00, 0, 1),
(2, 'standard_delivery', 'Standard Delivery', 500.00, 1, 1);

--
-- Dumping data for table `staff_profiles`
--

INSERT INTO `staff_profiles` (`user_id`, `employee_id`, `hire_date`) VALUES
(7, 'EMP-0001', '2025-01-06'),
(8, 'EMP-0002', '2025-03-17'),
(9, 'EMP-0003', '2025-05-02'),
(10, 'EMP-0004', '2024-11-11'),
(12, 'EMP-0005', '2025-08-01'),
(20, 'EMP-0006', '2026-02-09'),
(21, 'EMP-0007', '2026-04-20'),
(22, 'EMP-0008', NULL);

--
-- Dumping data for table `stock_adjustments`
--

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

--
-- Dumping data for table `support_tickets`
--

INSERT INTO `support_tickets` (`id`, `member_id`, `subject`, `status`, `assigned_to`, `created_at`, `updated_at`) VALUES
(1, 1, 'Locker 23 will not lock', 'open', NULL, '2026-09-28 07:45:00', '2026-09-28 07:45:00'),
(2, 11, 'Bank slip uploaded but class still unpaid', 'in_progress', 9, '2026-09-27 10:05:00', '2026-09-27 11:20:00'),
(3, 17, 'Cannot see my membership end date', 'resolved', 9, '2026-09-20 16:00:00', '2026-09-21 09:10:00'),
(4, 18, 'Request refund for cancelled Premium plan', 'closed', 7, '2026-09-13 12:00:00', '2026-09-16 15:30:00');

--
-- Dumping data for table `support_ticket_messages`
--

INSERT INTO `support_ticket_messages` (`id`, `ticket_id`, `sender_id`, `message`, `created_at`) VALUES
(1, 1, 1, 'The lock on locker 23 in the men\'s changing room is jammed.', '2026-09-28 07:45:00'),
(2, 2, 11, 'I uploaded my bank slip for Yoga Basics yesterday but it still shows unpaid.', '2026-09-27 10:05:00'),
(3, 2, 9, 'Thanks, we have passed it to the payments team to verify. It usually takes one working day.', '2026-09-27 11:20:00'),
(4, 3, 17, 'My membership page does not show when my plan ends.', '2026-09-20 16:00:00'),
(5, 3, 9, 'Fixed. Your Basic plan ends on 17 October. Please refresh the page.', '2026-09-21 09:05:00'),
(6, 3, 17, 'I can see it now, thank you!', '2026-09-21 09:10:00'),
(7, 4, 18, 'I cancelled my Premium plan on day one. Can I get a refund?', '2026-09-13 12:00:00'),
(8, 4, 7, 'A partial refund has been issued to your card. Closing this ticket.', '2026-09-16 15:30:00');

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `phone_number`, `profile_image`, `password_hash`, `role_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 'user', 'example', 'userexample@example.com', '5678901234', 'uploads/profiles/profile_1.jpg', '$2y$10$wxFiQdTzAHDHi.X1Cq3Jk.1xzVqcQBHZpWrq7Pz43GB5kUrd8nW72', NULL, 'active', '2026-08-27 02:50:10', '2026-08-27 02:50:10'),
(7, 'superadmin', 'example', 'superadminexample@example.com', '1234567890', 'uploads/profiles/profile_2.jpg', '$2y$10$vH7dpzSMdaI4ghzbB82I7.1AK5994gqr8TmRWNgho6HpB8JdMNQii', 3, 'active', '2026-08-26 05:32:54', '2026-08-26 05:32:54'),
(8, 'ecomadmin', 'example', 'ecomadminexample@example.com', '2345678901', 'uploads/profiles/profile_3.jpg', '$2y$10$XCi2RjLD/Xdybxsx.mDBD.BlpvXa/Bus7qOLIrnXQ1Wk6P0q3wMEy', 2, 'active', '2026-08-26 05:35:00', '2026-08-26 05:35:00'),
(9, 'receptionist', 'example', 'receptionistexample@example.com', '3456789012', 'uploads/profiles/profile_4.jpg', '$2y$10$qzT2/JMMGkayLBh7Z4BtPOfWu0gUMszhv2MdzmuuYRZyEWYsd/M1u', 1, 'active', '2026-08-26 05:36:54', '2026-08-26 05:36:54'),
(10, 'manager', 'example', 'managerexample@example.com', '4567890123', 'uploads/profiles/profile_5.jpg', '$2y$10$.ZIbxS9yuZrTyCE.9CaiPegHkgfPw1t4l1/zs26Gnyl3Vkk3DZ3By', 4, 'active', '2026-08-26 05:37:58', '2026-08-26 05:37:58'),
(11, 'user2', 'example', 'userexample1@example.com', '3456789238', 'uploads/profiles/profile_6.jpg', '$2y$10$0uWEGx/MYI6I/qUHtlNgo.0HfLP7tXiuKm/GdEHYViAr0bEz.Apgu', NULL, 'active', '2026-08-27 02:56:38', '2026-08-27 02:56:38'),
(12, 'Instructor', 'One', 'instructorexample@example.com', '077 123 4567', 'uploads/profiles/profile_2.jpg', '$2y$10$TYCdOhNEF9QcfWyxJdcFEu8bJ8OI5l/g3hiNDNdpdqSMMW6x3FHtC', 5, 'active', '2026-09-23 06:19:24', '2026-09-23 06:19:24'),
(13, 'Tharusha', 'Devindu', 'tharusha@example.com', '1234567890', 'uploads/profiles/profile_5.jpg', '$2y$10$epK44fLMwgzpZwcXNtYE8uWnHCixffQNS.7AVFz//V0IxV.ZHD2qG', NULL, 'active', '2026-09-27 11:40:50', '2026-09-27 11:40:50'),
(17, 'Nisal', 'Paranawithana', 'nisal@gmail.com', '0714567890', 'uploads/profiles/profile_5.jpg', '$2y$10$d1Yz1Dw13R5451vlS82vy.v8HVswY5.FenDx3XMzRqTGIt6UMxAF.', NULL, 'active', '2026-09-27 15:51:32', '2026-09-27 15:51:32'),
(18, 'Manuja', 'Nirmal', 'manuja@gmail.com', '0713456789', 'uploads/profiles/profile_3.jpg', '$2y$10$IABBOrCTWU61oeBngd18peljqjDO7SGQqC8bctYq5MOmqOvGN27BK', NULL, 'active', '2026-09-27 15:56:43', '2026-09-27 15:56:43'),
(19, 'Melani', 'Muthumini', 'melani@gmail.com', '0789651234', 'uploads/profiles/profile_3.jpg', '$2y$10$EkCGESE4cHJ.KsaT1qEK8eKnyhsUQPFA38ZVFaGbxGWN1cjEs8bvm', NULL, 'active', '2026-09-27 15:58:25', '2026-09-27 15:58:25'),
(20, 'Maya', 'Thompson', 'maya.thompson@example.com', '077 234 5678', NULL, '$2y$10$TYCdOhNEF9QcfWyxJdcFEu8bJ8OI5l/g3hiNDNdpdqSMMW6x3FHtC', 5, 'active', '2026-09-23 11:55:00', '2026-09-23 11:55:00'),
(21, 'Jordan', 'Lee', 'jordan.lee@example.com', '077 345 6789', NULL, '$2y$10$TYCdOhNEF9QcfWyxJdcFEu8bJ8OI5l/g3hiNDNdpdqSMMW6x3FHtC', 5, 'active', '2026-09-23 11:56:00', '2026-09-23 11:56:00'),
(22, 'Priya', 'Nair', 'priya.nair@example.com', '077 456 7890', NULL, '$2y$10$TYCdOhNEF9QcfWyxJdcFEu8bJ8OI5l/g3hiNDNdpdqSMMW6x3FHtC', 5, 'active', '2026-09-23 11:57:00', '2026-09-23 11:57:00'),
(23, '', '', 'kjkjk@gmail.com', '', NULL, '$2y$10$Jr42vxeUzXdvxZkRPBHEdOcY/nFR4Yv9iuAH5HBwVYg5qJeuhGqkO', NULL, 'inactive', '2026-09-28 04:42:49', '2026-10-01 09:00:00'),
(24, '', '', 'yasa@gmail.com', '', NULL, '$2y$10$6SiOMUOPBVHp388MENU3hO5.yCAAhTtVHtqjiEtARnAUD7O4m1Xlm', NULL, 'suspended', '2026-09-28 04:43:19', '2026-10-01 09:05:00'),
(26, 'nimal', 'del', 'nimaldel@gmail.comy', '+94766424009', NULL, '$2y$10$DiJdl266Fkhqk5pDIzC/jOp9sCADgWsYUFerHwHQyZ2ZewqL1l.1a', NULL, 'active', '2026-09-28 04:53:31', '2026-09-28 04:53:31'),
(27, 'Kasun', 'Perera', 'kasun.perera@example.com', '077 567 8901', NULL, '$2y$10$wxFiQdTzAHDHi.X1Cq3Jk.1xzVqcQBHZpWrq7Pz43GB5kUrd8nW72', NULL, 'active', '2026-09-10 03:00:00', '2026-09-10 03:00:00'),
(28, 'Nimali', 'Fernando', 'nimali.fernando@example.com', '077 678 9012', NULL, '$2y$10$wxFiQdTzAHDHi.X1Cq3Jk.1xzVqcQBHZpWrq7Pz43GB5kUrd8nW72', NULL, 'active', '2026-09-12 12:15:00', '2026-09-12 12:15:00'),
(29, 'Dinesh', 'Silva', 'dinesh.silva@example.com', '077 789 0123', NULL, '$2y$10$wxFiQdTzAHDHi.X1Cq3Jk.1xzVqcQBHZpWrq7Pz43GB5kUrd8nW72', NULL, 'active', '2026-09-18 00:50:00', '2026-09-18 00:50:00');

--
-- Dumping data for table `user_memberships`
--

INSERT INTO `user_memberships` (`id`, `user_id`, `plan_id`, `start_date`, `end_date`, `status`, `created_at`) VALUES
(4, 17, 1, '2026-09-17', '2026-10-17', 'ACTIVE', '2026-09-27 16:00:25'),
(5, 19, 1, '2026-07-29', '2026-08-28', 'EXPIRED', '2026-09-27 16:00:25'),
(6, 18, 2, '2026-09-12', '2026-10-12', 'CANCELLED', '2026-09-27 16:00:25'),
(7, 27, 2, '2026-09-20', '2026-10-20', 'ACTIVE', '2026-09-20 09:15:00');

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

--
-- Dumping data for table `workout_plans`
--

INSERT INTO `workout_plans` (`id`, `member_id`, `instructor_id`, `name`, `goal`, `duration_weeks`, `start_date`, `sessions_per_week`, `difficulty`, `status`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 1, 12, 'Hypertrophy Block A', 'Muscle gain', 8, '2026-09-21', 5, 'intermediate', 'archived', '2026-09-20 18:00:00', '2026-09-27 16:40:35', '2026-09-28 08:28:16'),
(2, 1, 12, 'Hypertrophy Block A', 'Muscle gain', 8, '2026-09-21', 5, 'intermediate', 'published', '2026-09-28 13:58:16', '2026-09-28 08:28:16', '2026-09-28 08:28:16'),
(3, 11, 12, 'rgjngr', 'Muscle gain', 8, '2026-10-05', 3, 'beginner', 'archived', '2026-09-28 13:58:45', '2026-09-28 08:28:45', '2026-09-28 08:28:53');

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

--
-- Dumping data for table `work_session_series`
--

INSERT INTO `work_session_series` (`id`, `frequency`, `weekdays`, `repeat_until`, `created_by`, `created_at`) VALUES
(1, 'weekly', '1,3', '2026-10-31', 7, '2026-09-27 19:15:01');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
