SET NAMES utf8mb4;

CREATE TABLE `STUDENT` (
  `ID_student` int PRIMARY KEY AUTO_INCREMENT,
  `last_name` varchar(100) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `patronymic` varchar(100),
  `birth_date` date,
  `phone` varchar(20),
  `Email` varchar(150),
  `status` varchar(30) NOT NULL COMMENT 'Studying / Expelled / Graduated / Academic leave',
  `ID_group` int NOT NULL,
  `comment` text
);

CREATE TABLE `TEACHER` (
  `ID_teacher` int PRIMARY KEY AUTO_INCREMENT,
  `last_name` varchar(100) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `patronymic` varchar(100),
  `birth_date` date,
  `phone` varchar(20),
  `Email` varchar(150),
  `position` varchar(100),
  `ID_department` int NOT NULL,
  `status` varchar(30),
  `comment` text
);

CREATE TABLE `SUBJECT` (
  `ID_subject` int PRIMARY KEY AUTO_INCREMENT,
  `Name` varchar(150) NOT NULL,
  `description` text,
  `total_hours` int,
  `assessment_type` varchar(50),
  `course_year` int,
  `semester` int
);

CREATE TABLE `SCHEDULE` (
  `ID_schedule` int PRIMARY KEY AUTO_INCREMENT,
  `ID_subject` int NOT NULL,
  `ID_teacher` int NOT NULL,
  `Date` date NOT NULL,
  `Time` time NOT NULL,
  `lesson_type` varchar(30) NOT NULL COMMENT 'Lecture / Practice / Laboratory / Exam',
  `classroom` varchar(50),
  `link` varchar(500),
  `status` varchar(30) NOT NULL COMMENT 'Scheduled / Canceled / Rescheduled / Completed',
  `comment` text
);

CREATE TABLE `ATTENDANCE` (
  `ID_attendance` int PRIMARY KEY AUTO_INCREMENT,
  `ID_student` int NOT NULL,
  `ID_schedule` int NOT NULL,
  `is_present` boolean NOT NULL,
  `comment` text
);

CREATE TABLE `GRADES` (
  `ID_grade` int PRIMARY KEY AUTO_INCREMENT,
  `ID_attendance` int NOT NULL,
  `score` decimal(5,2),
  `grade_type` varchar(30) NOT NULL COMMENT 'Practice / Test / Laboratory / Exam',
  `updated_at` datetime,
  `comment` text
);

CREATE TABLE `DEPARTMENT` (
  `ID_department` int PRIMARY KEY AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `description` text
);

CREATE TABLE `GROUP` (
  `ID_group` int PRIMARY KEY AUTO_INCREMENT,
  `group_name` varchar(100) NOT NULL,
  `specialty` varchar(200),
  `enrollment_year` int,
  `comment` text
);

CREATE UNIQUE INDEX `ATTENDANCE_index_0` ON `ATTENDANCE` (`ID_student`, `ID_schedule`);

ALTER TABLE `STUDENT` ADD FOREIGN KEY (`ID_group`) REFERENCES `GROUP` (`ID_group`);

ALTER TABLE `TEACHER` ADD FOREIGN KEY (`ID_department`) REFERENCES `DEPARTMENT` (`ID_department`);

ALTER TABLE `SCHEDULE` ADD FOREIGN KEY (`ID_subject`) REFERENCES `SUBJECT` (`ID_subject`);

ALTER TABLE `SCHEDULE` ADD FOREIGN KEY (`ID_teacher`) REFERENCES `TEACHER` (`ID_teacher`);

ALTER TABLE `ATTENDANCE` ADD FOREIGN KEY (`ID_student`) REFERENCES `STUDENT` (`ID_student`);

ALTER TABLE `ATTENDANCE` ADD FOREIGN KEY (`ID_schedule`) REFERENCES `SCHEDULE` (`ID_schedule`);

ALTER TABLE `GRADES` ADD FOREIGN KEY (`ID_attendance`) REFERENCES `ATTENDANCE` (`ID_attendance`);
