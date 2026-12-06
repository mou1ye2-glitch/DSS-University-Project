-- Base de données : `dss_db`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE TABLE `criteria` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `criterion_type` enum('maximize','minimize') NOT NULL,
  `weight` decimal(4,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `criteria` (`id`, `name`, `criterion_type`, `weight`) VALUES
(1, 'Programming', 'maximize', 0.20),
(2, 'Mathematics', 'maximize', 0.15),
(3, 'Competencies Alignment', 'maximize', 0.20),
(4, 'Career Opportunities', 'maximize', 0.20),
(5, 'Difficulty', 'minimize', 0.10),
(6, 'Personal Interest', 'maximize', 0.15);

CREATE TABLE `evaluations` (
  `student_id` int(11) NOT NULL,
  `specialization_id` int(11) NOT NULL,
  `criterion_id` int(11) NOT NULL,
  `score` decimal(3,1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `specializations` (
  `id` int(11) NOT NULL,
  `code` varchar(10) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `specializations` (`id`, `code`, `name`, `description`) VALUES
(1, 'P1', 'Artificial Intelligence', 'Study of intelligent systems and machine learning'),
(2, 'P2', 'Cybersecurity', 'Protection of computer systems and networks'),
(3, 'P3', 'Data Science', 'Analysis and interpretation of data'),
(4, 'P4', 'Information Systems and Software Engineering', 'Development of software and information systems');

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `criteria`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

ALTER TABLE `evaluations`
  ADD PRIMARY KEY (`student_id`,`specialization_id`,`criterion_id`),
  ADD KEY `specialization_id` (`specialization_id`),
  ADD KEY `criterion_id` (`criterion_id`);

ALTER TABLE `specializations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `criteria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

ALTER TABLE `specializations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `evaluations`
  ADD CONSTRAINT `evaluations_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `evaluations_ibfk_2` FOREIGN KEY (`specialization_id`) REFERENCES `specializations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `evaluations_ibfk_3` FOREIGN KEY (`criterion_id`) REFERENCES `criteria` (`id`) ON DELETE CASCADE;

COMMIT;