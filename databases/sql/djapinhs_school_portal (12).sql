-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2023 at 02:15 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `djapinhs_school_portal`
--

-- --------------------------------------------------------

--
-- Table structure for table `administrators`
--

CREATE TABLE `administrators` (
  `id` int(155) NOT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `extension_name` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `administrators`
--

INSERT INTO `administrators` (`id`, `user_id`, `last_name`, `first_name`, `middle_name`, `extension_name`, `created_at`, `updated_at`) VALUES
(1, 'USER_ID-001', 'Garcia', 'Shenalyn', 'Pasia', '', '2023-10-09 11:37:18 pm', '2023-11-02 08:19:37 am'),
(2, 'USER_ID-002', 'Perez', 'Allan', 'Castro', '', '2023-12-06 08:47:16 am', '2023-12-06 08:47:16 am');

-- --------------------------------------------------------

--
-- Table structure for table `advisers`
--

CREATE TABLE `advisers` (
  `id` int(155) NOT NULL,
  `section_id` varchar(255) DEFAULT NULL,
  `teacher_id` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `advisers`
--

INSERT INTO `advisers` (`id`, `section_id`, `teacher_id`, `created_at`, `updated_at`) VALUES
(1, 'SECTION_ID-001', 'TCHR-001', '2023-12-06 08:45:06 am', '2023-12-06 08:45:06 am');

-- --------------------------------------------------------

--
-- Table structure for table `alumni_requests`
--

CREATE TABLE `alumni_requests` (
  `id` int(155) NOT NULL,
  `request_id` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `email_address` varchar(255) DEFAULT NULL,
  `year_graduated` varchar(255) DEFAULT NULL,
  `appointment_date` varchar(255) DEFAULT NULL,
  `requests` varchar(255) DEFAULT NULL,
  `specify_others` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(155) NOT NULL,
  `announcement_id` varchar(255) DEFAULT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `image_description` varchar(255) DEFAULT NULL,
  `announcement_description` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int(155) NOT NULL,
  `class_id` varchar(255) DEFAULT NULL,
  `teacher_id` varchar(255) DEFAULT NULL,
  `section_id` varchar(255) NOT NULL,
  `schedule_id` varchar(255) DEFAULT NULL,
  `student_id` varchar(255) DEFAULT NULL,
  `grade_level` varchar(100) NOT NULL,
  `section` varchar(255) NOT NULL,
  `class_description` varchar(255) DEFAULT NULL,
  `start_SY` varchar(255) DEFAULT NULL,
  `end_SY` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `class_rooms`
--

CREATE TABLE `class_rooms` (
  `id` int(155) NOT NULL,
  `classroom_id` varchar(255) DEFAULT NULL,
  `room_code` varchar(255) DEFAULT NULL,
  `room_description` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class_rooms`
--

INSERT INTO `class_rooms` (`id`, `classroom_id`, `room_code`, `room_description`, `created_at`, `updated_at`) VALUES
(1, 'ROOM_ID-001', '07', 'Room 1', '2023-12-06 08:44:29 am', '2023-12-06 08:44:29 am'),
(2, 'ROOM_ID-002', '1101', 'GYMASIUM', '2023-12-06 08:57:48 am', '2023-12-06 08:57:48 am');

-- --------------------------------------------------------

--
-- Table structure for table `class_schedules`
--

CREATE TABLE `class_schedules` (
  `id` int(155) NOT NULL,
  `class_schedule_id` varchar(255) DEFAULT NULL,
  `section_id` varchar(255) DEFAULT NULL,
  `room_id` varchar(255) NOT NULL,
  `time` varchar(255) DEFAULT NULL,
  `days` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class_schedules`
--

INSERT INTO `class_schedules` (`id`, `class_schedule_id`, `section_id`, `room_id`, `time`, `days`, `created_at`, `updated_at`) VALUES
(1, 'SCHED_ID-001', 'SECTION_ID-001', 'ROOM_ID-001', '8:00 am - 9:00 am', 'MTWF', '2023-12-06 08:57:34 am', '2023-12-06 08:57:34 am');

-- --------------------------------------------------------

--
-- Table structure for table `class_subjects`
--

CREATE TABLE `class_subjects` (
  `id` int(155) NOT NULL,
  `class_subject_id` varchar(255) DEFAULT NULL,
  `class_schedule_id` varchar(255) DEFAULT NULL,
  `section_id` varchar(255) DEFAULT NULL,
  `teacher_id` varchar(255) DEFAULT NULL,
  `subject_title` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class_subjects`
--

INSERT INTO `class_subjects` (`id`, `class_subject_id`, `class_schedule_id`, `section_id`, `teacher_id`, `subject_title`, `created_at`, `updated_at`) VALUES
(1, 'SUBJECT_ID-001', 'SCHED_ID-001', 'SECTION_ID-001', 'TCHR-002', 'ENGLISH', '2023-12-06 08:57:34 am', '2023-12-06 08:57:34 am');

-- --------------------------------------------------------

--
-- Table structure for table `current_addresses`
--

CREATE TABLE `current_addresses` (
  `id` int(155) NOT NULL,
  `enrollee_id` varchar(255) DEFAULT NULL,
  `curr_house_no` varchar(255) DEFAULT NULL,
  `curr_sitio_street` varchar(255) DEFAULT NULL,
  `curr_barangay` varchar(255) DEFAULT NULL,
  `curr_municipality` varchar(255) DEFAULT NULL,
  `curr_province` varchar(255) DEFAULT NULL,
  `curr_country` varchar(255) DEFAULT NULL,
  `curr_zip_code` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `enrollees`
--

CREATE TABLE `enrollees` (
  `id` int(155) NOT NULL,
  `enrollee_id` varchar(255) DEFAULT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `lrn_no` varchar(255) DEFAULT NULL,
  `returning_student` varchar(255) DEFAULT NULL,
  `grade_lvl` varchar(255) DEFAULT NULL,
  `if_senior_hs` varchar(255) DEFAULT NULL,
  `track` varchar(255) DEFAULT NULL,
  `strand` varchar(255) DEFAULT NULL,
  `semester` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `four_ps_beneficiaries`
--

CREATE TABLE `four_ps_beneficiaries` (
  `id` int(155) NOT NULL,
  `enrollee_id` varchar(255) DEFAULT NULL,
  `verify_four_ps` varchar(255) DEFAULT NULL,
  `household_id_no` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `indigenous_beneficiaries`
--

CREATE TABLE `indigenous_beneficiaries` (
  `id` int(155) NOT NULL,
  `enrollee_id` varchar(255) DEFAULT NULL,
  `verify_ip` varchar(255) DEFAULT NULL,
  `ip_other_specify` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `modalities`
--

CREATE TABLE `modalities` (
  `id` int(155) NOT NULL,
  `enrollee_id` varchar(255) DEFAULT NULL,
  `mode_of_learning` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `parental_details`
--

CREATE TABLE `parental_details` (
  `id` int(155) NOT NULL,
  `enrollee_id` varchar(255) DEFAULT NULL,
  `father_lastname` varchar(255) DEFAULT NULL,
  `father_firstname` varchar(255) DEFAULT NULL,
  `father_middlename` varchar(255) DEFAULT NULL,
  `father_contact` varchar(255) DEFAULT NULL,
  `mother_lastname` varchar(255) DEFAULT NULL,
  `mother_firstname` varchar(255) DEFAULT NULL,
  `mother_middlename` varchar(255) DEFAULT NULL,
  `mother_contact` varchar(255) DEFAULT NULL,
  `legal_guardian_lastname` varchar(255) DEFAULT NULL,
  `legal_guardian_firstname` varchar(255) DEFAULT NULL,
  `legal_guardian_middlename` varchar(255) DEFAULT NULL,
  `legal_guardian_contact` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permanent_addresses`
--

CREATE TABLE `permanent_addresses` (
  `id` int(155) NOT NULL,
  `enrollee_id` varchar(255) DEFAULT NULL,
  `perm_house_no` varchar(255) DEFAULT NULL,
  `perm_sitio_street` varchar(255) DEFAULT NULL,
  `perm_barangay` varchar(255) DEFAULT NULL,
  `perm_municipality` varchar(255) DEFAULT NULL,
  `perm_province` varchar(255) DEFAULT NULL,
  `perm_country` varchar(255) DEFAULT NULL,
  `perm_zip_code` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_details`
--

CREATE TABLE `personal_details` (
  `id` int(11) NOT NULL,
  `enrollee_id` varchar(255) DEFAULT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `psa_no` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `extension_name` varchar(255) DEFAULT NULL,
  `birthdate` varchar(255) DEFAULT NULL,
  `place_of_birth` varchar(255) DEFAULT NULL,
  `age` varchar(255) DEFAULT NULL,
  `mother_tongue` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `returning_students`
--

CREATE TABLE `returning_students` (
  `id` int(155) NOT NULL,
  `enrollee_id` varchar(255) DEFAULT NULL,
  `last_grade_completed` varchar(255) DEFAULT NULL,
  `last_sy_completed` varchar(255) DEFAULT NULL,
  `last_school_attended` varchar(255) DEFAULT NULL,
  `school_id` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(155) NOT NULL,
  `room_id` varchar(255) DEFAULT NULL,
  `schedule_id` varchar(255) DEFAULT NULL,
  `room_code` varchar(255) DEFAULT NULL,
  `room_description` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` int(155) NOT NULL,
  `schedule_id` varchar(255) DEFAULT NULL,
  `subject_id` varchar(255) DEFAULT NULL,
  `student_id` varchar(255) DEFAULT NULL,
  `room_id` varchar(255) DEFAULT NULL,
  `time` varchar(255) DEFAULT NULL,
  `days` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` int(155) NOT NULL,
  `section_id` varchar(255) DEFAULT NULL,
  `grade_level` varchar(255) DEFAULT NULL,
  `section` varchar(255) DEFAULT NULL,
  `class_description` varchar(255) DEFAULT NULL,
  `student_numbers` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `section_id`, `grade_level`, `section`, `class_description`, `student_numbers`, `created_at`, `updated_at`) VALUES
(1, 'SECTION_ID-001', 'VII', 'I', 'Aquamarine', '0', '2023-12-06 08:45:06 am', '2023-12-06 08:45:06 am');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(1) NOT NULL,
  `student_id` varchar(255) DEFAULT NULL,
  `enrollee_id` varchar(255) DEFAULT NULL,
  `section_id` varchar(255) DEFAULT NULL,
  `current_grade_section_id` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_with_disabilities`
--

CREATE TABLE `student_with_disabilities` (
  `id` int(155) NOT NULL,
  `enrollee_id` varchar(255) DEFAULT NULL,
  `verify_disabilities` varchar(255) DEFAULT NULL,
  `disabilities` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int(155) NOT NULL,
  `subject_id` varchar(255) DEFAULT NULL,
  `student_id` varchar(255) DEFAULT NULL,
  `subject_title` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subject_grades`
--

CREATE TABLE `subject_grades` (
  `id` int(155) NOT NULL,
  `subject_grade_id` varchar(255) DEFAULT NULL,
  `subject_id` varchar(255) DEFAULT NULL,
  `student_id` varchar(255) DEFAULT NULL,
  `enrollee_id` varchar(255) DEFAULT NULL,
  `teacher_id` varchar(255) DEFAULT NULL,
  `average` varchar(255) DEFAULT NULL,
  `semester` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(255) NOT NULL,
  `teacher_id` varchar(255) DEFAULT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `extension_name` varchar(255) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `teacher_id`, `user_id`, `last_name`, `first_name`, `middle_name`, `extension_name`, `position`, `created_at`, `updated_at`) VALUES
(1, 'TCHR-001', 'USER_ID-002', 'Perez', 'Allan', 'Castro', '', 'TEACHER I', '2023-12-06 08:42:42 am', '2023-12-06 08:42:42 am'),
(2, 'TCHR-002', 'USER_ID-003', 'BUENVIAJE', 'MARISOL', 'JAVIER', '', 'TEACHER I', '2023-12-06 08:46:20 am', '2023-12-06 08:46:20 am'),
(3, 'TCHR-003', 'USER_ID-004', 'PASIA', 'JAMES', 'CRUZ', '', 'TEACHER I', '2023-12-06 08:48:54 am', '2023-12-06 08:48:54 am'),
(4, 'TCHR-004', 'USER_ID-005', 'GARCIA', 'MARIBEL', 'PURINO', '', 'TEACHER I', '2023-12-06 08:49:52 am', '2023-12-06 08:49:52 am'),
(5, 'TCHR-005', 'USER_ID-006', 'PEREZ', 'MARILYN', 'PURINO', '', 'TEACHER I', '2023-12-06 08:51:29 am', '2023-12-06 08:51:29 am'),
(6, 'TCHR-006', 'USER_ID-007', 'ROSALES', 'AARON', 'DELA CRUZ', '', 'TEACHER I', '2023-12-06 08:52:12 am', '2023-12-06 08:52:12 am'),
(7, 'TCHR-007', 'USER_ID-008', 'PALMA', 'ROSE ANN', 'ALCANTARA', '', 'TEACHER I', '2023-12-06 08:53:33 am', '2023-12-06 08:53:33 am'),
(8, 'TCHR-008', 'USER_ID-009', 'CANUSA', 'MARIA GRACIA', 'GARCIA', '', 'TEACHER I', '2023-12-06 08:54:43 am', '2023-12-06 08:54:43 am'),
(9, 'TCHR-009', 'USER_ID-010', 'ZARASPE', 'LENY', 'MONTALBO', '', 'TEACHER I', '2023-12-06 08:55:40 am', '2023-12-06 08:55:40 am');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(155) NOT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `profile_img` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` varchar(255) DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_id`, `role`, `profile_img`, `email`, `password`, `status`, `created_at`, `updated_at`) VALUES
(1, 'USER_ID-001', '0', NULL, 'shenalyngarcia@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '1', '2022-12-16 08:43:41 am', '2023-12-06 08:47:28 am'),
(2, 'USER_ID-002', '0', NULL, 'allan.perez123@yahoo.com', '827ccb0eea8a706c4c34a16891f84e7b', '2', '2023-12-06 08:42:42 am', '2023-12-06 08:47:16 am'),
(3, 'USER_ID-003', '1', NULL, 'marisol@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '1', '2023-12-06 08:46:20 am', '2023-12-06 08:46:20 am'),
(4, 'USER_ID-004', '1', NULL, 'james@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '1', '2023-12-06 08:48:54 am', '2023-12-06 08:48:54 am'),
(5, 'USER_ID-005', '1', NULL, 'maribel@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '1', '2023-12-06 08:49:52 am', '2023-12-06 08:49:52 am'),
(6, 'USER_ID-006', '1', NULL, 'marilyn@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '1', '2023-12-06 08:51:29 am', '2023-12-06 08:51:29 am'),
(7, 'USER_ID-007', '1', NULL, 'aaron@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '1', '2023-12-06 08:52:12 am', '2023-12-06 08:52:12 am'),
(8, 'USER_ID-008', '1', NULL, 'roseann@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '1', '2023-12-06 08:53:33 am', '2023-12-06 08:53:33 am'),
(9, 'USER_ID-009', '1', NULL, 'maria.gracia@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '1', '2023-12-06 08:54:43 am', '2023-12-06 08:54:43 am'),
(10, 'USER_ID-010', '1', NULL, 'leny@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '1', '2023-12-06 08:55:40 am', '2023-12-06 08:55:40 am');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `administrators`
--
ALTER TABLE `administrators`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `advisers`
--
ALTER TABLE `advisers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `alumni_requests`
--
ALTER TABLE `alumni_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `class_rooms`
--
ALTER TABLE `class_rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `class_schedules`
--
ALTER TABLE `class_schedules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `class_subjects`
--
ALTER TABLE `class_subjects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `current_addresses`
--
ALTER TABLE `current_addresses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enrollees`
--
ALTER TABLE `enrollees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `four_ps_beneficiaries`
--
ALTER TABLE `four_ps_beneficiaries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `indigenous_beneficiaries`
--
ALTER TABLE `indigenous_beneficiaries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `modalities`
--
ALTER TABLE `modalities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parental_details`
--
ALTER TABLE `parental_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permanent_addresses`
--
ALTER TABLE `permanent_addresses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_details`
--
ALTER TABLE `personal_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `returning_students`
--
ALTER TABLE `returning_students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_with_disabilities`
--
ALTER TABLE `student_with_disabilities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subject_grades`
--
ALTER TABLE `subject_grades`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `administrators`
--
ALTER TABLE `administrators`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `advisers`
--
ALTER TABLE `advisers`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `alumni_requests`
--
ALTER TABLE `alumni_requests`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `class_rooms`
--
ALTER TABLE `class_rooms`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `class_schedules`
--
ALTER TABLE `class_schedules`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `class_subjects`
--
ALTER TABLE `class_subjects`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `current_addresses`
--
ALTER TABLE `current_addresses`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `enrollees`
--
ALTER TABLE `enrollees`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `four_ps_beneficiaries`
--
ALTER TABLE `four_ps_beneficiaries`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `indigenous_beneficiaries`
--
ALTER TABLE `indigenous_beneficiaries`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `modalities`
--
ALTER TABLE `modalities`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `parental_details`
--
ALTER TABLE `parental_details`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permanent_addresses`
--
ALTER TABLE `permanent_addresses`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_details`
--
ALTER TABLE `personal_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `returning_students`
--
ALTER TABLE `returning_students`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(1) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_with_disabilities`
--
ALTER TABLE `student_with_disabilities`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subject_grades`
--
ALTER TABLE `subject_grades`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
