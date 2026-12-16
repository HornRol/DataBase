CREATE TABLE `DEPARTMENT` (
  `ID_department` int PRIMARY KEY AUTO_INCREMENT,
  `name` varchar(150) UNIQUE NOT NULL,
  `description` text
);

CREATE TABLE `SPECIALTY` (
  `ID_specialty` char(3) PRIMARY KEY,
  `name` varchar(200) UNIQUE NOT NULL,
  `description` text
);

CREATE TABLE `SPECIALTY_DEPARTMENT` (
  `ID_specialty` char(3) NOT NULL,
  `ID_department` int NOT NULL,
  `description` text,
  PRIMARY KEY (`ID_specialty`, `ID_department`)
);

CREATE TABLE `GROUP` (
  `group_name` varchar(10) PRIMARY KEY,
  `ID_specialty` char(3) NOT NULL,
  `enrollment_year` int NOT NULL,
  `comment` text
);

CREATE TABLE `STUDENT` (
  `ID_student` int PRIMARY KEY AUTO_INCREMENT,
  `last_name` varchar(100) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `patronymic` varchar(100),
  `birth_date` date,
  `phone` varchar(20),
  `email` varchar(150),
  `status` varchar(30) NOT NULL,
  `group_name` varchar(10) NOT NULL,
  `description` text
);

CREATE TABLE `TEACHER` (
  `ID_teacher` int PRIMARY KEY AUTO_INCREMENT,
  `last_name` varchar(100) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `patronymic` varchar(100),
  `birth_date` date,
  `phone` varchar(20),
  `email` varchar(150),
  `position` varchar(100),
  `ID_department` int NOT NULL,
  `status` varchar(30),
  `description` text
);

CREATE TABLE `SUBJECT` (
  `ID_subject` char(6) PRIMARY KEY,
  `name` varchar(150) NOT NULL,
  `total_hours` int,
  `assessment_type` varchar(50),
  `course_year` int,
  `semester` int,
  `description` text
);

CREATE TABLE `SCHEDULE` (
  `ID_schedule` int PRIMARY KEY AUTO_INCREMENT,
  `subject_code` char(6) NOT NULL,
  `ID_teacher` int NOT NULL,
  `lesson_date` date NOT NULL,
  `lesson_time` time NOT NULL,
  `lesson_type` varchar(30) NOT NULL,
  `classroom` varchar(50),
  `link` varchar(500),
  `status` varchar(30) NOT NULL,
  `description` text
);

CREATE TABLE `ATTENDANCE` (
  `ID_attendance` int PRIMARY KEY AUTO_INCREMENT,
  `ID_student` int NOT NULL,
  `ID_schedule` int NOT NULL,
  `is_present` boolean NOT NULL,
  `description` text
);

CREATE TABLE `GRADES` (
  `ID_grade` int PRIMARY KEY AUTO_INCREMENT,
  `ID_attendance` int NOT NULL,
  `score` DECIMAL(5,2) NOT NULL CHECK (score BETWEEN 0 AND 100),
  `grade_type` varchar(30) NOT NULL,
  `updated_at` datetime,
  `description` text
);

CREATE UNIQUE INDEX `ATTENDANCE_index_0` ON `ATTENDANCE` (`ID_student`, `ID_schedule`);

ALTER TABLE `SPECIALTY_DEPARTMENT` ADD FOREIGN KEY (`ID_specialty`) REFERENCES `SPECIALTY` (`ID_specialty`);

ALTER TABLE `SPECIALTY_DEPARTMENT` ADD FOREIGN KEY (`ID_department`) REFERENCES `DEPARTMENT` (`ID_department`);

ALTER TABLE `GROUP` ADD FOREIGN KEY (`ID_specialty`) REFERENCES `SPECIALTY` (`ID_specialty`);

ALTER TABLE `STUDENT` ADD FOREIGN KEY (`group_name`) REFERENCES `GROUP` (`group_name`);

ALTER TABLE `TEACHER` ADD FOREIGN KEY (`ID_department`) REFERENCES `DEPARTMENT` (`ID_department`);

ALTER TABLE `SCHEDULE` ADD FOREIGN KEY (`subject_code`) REFERENCES `SUBJECT` (`ID_subject`);

ALTER TABLE `SCHEDULE` ADD FOREIGN KEY (`ID_teacher`) REFERENCES `TEACHER` (`ID_teacher`);

ALTER TABLE `ATTENDANCE` ADD FOREIGN KEY (`ID_student`) REFERENCES `STUDENT` (`ID_student`);

ALTER TABLE `ATTENDANCE` ADD FOREIGN KEY (`ID_schedule`) REFERENCES `SCHEDULE` (`ID_schedule`);

ALTER TABLE `GRADES` ADD FOREIGN KEY (`ID_attendance`) REFERENCES `ATTENDANCE` (`ID_attendance`);
