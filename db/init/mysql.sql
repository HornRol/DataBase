CREATE TABLE IF NOT EXISTS `DEPARTMENT` (
    `ID_department` int AUTO_INCREMENT,
    `name` varchar(150) NOT NULL UNIQUE,
    `description` text,
    PRIMARY KEY (ID_department)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `SPECIALTY` (
    `ID_specialty` int AUTO_INCREMENT,
    `specialty_code` char(3) NOT NULL UNIQUE,
    `name` varchar(200) NOT NULL UNIQUE,
    `description` text,
    PRIMARY KEY (ID_specialty)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `SPECIALTY_DEPARTMENT` (
    `ID_specialty_department` int AUTO_INCREMENT,
    `ID_specialty` int NOT NULL,
    `ID_department` int NOT NULL,
    `description` text,
    PRIMARY KEY (ID_specialty_department),
    UNIQUE (ID_specialty, ID_department)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `GROUP` (
    `ID_group` int AUTO_INCREMENT,
    `group_name` varchar(10) NOT NULL UNIQUE,
    `ID_specialty` int NOT NULL,
    `enrollment_year` int NOT NULL,
    `comment` text,
    PRIMARY KEY (ID_group)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `STUDENT` (
    `ID_student` int AUTO_INCREMENT,
    `last_name` varchar(30) NOT NULL,
    `first_name` varchar(20) NOT NULL,
    `patronymic` varchar(30),
    `birth_date` date,
    `phone` varchar(20),
    `email` varchar(50),
    `status` varchar(20) NOT NULL,
    `ID_group` int NOT NULL,
    `description` text,
    PRIMARY KEY (ID_student)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `TEACHER` (
    `ID_teacher` int AUTO_INCREMENT,
    `last_name` varchar(100) NOT NULL,
    `first_name` varchar(100) NOT NULL,
    `patronymic` varchar(100),
    `birth_date` date,
    `phone` varchar(20),
    `email` varchar(150),
    `position` varchar(100),
    `ID_department` int NOT NULL,
    `status` varchar(30),
    `description` text,
    PRIMARY KEY (ID_teacher)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `SUBJECT` (
    `ID_subject` int AUTO_INCREMENT,
    `name` varchar(150) NOT NULL,
    `total_hours` int,
    `assessment_type` varchar(50),
    `course_year` int,
    `semester` int,
    `description` text,
    PRIMARY KEY (ID_subject)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `SCHEDULE` (
    `ID_schedule` int AUTO_INCREMENT,
    `ID_group` int NULL,
    `ID_subject` int NOT NULL,
    `ID_teacher` int NOT NULL,
    `lesson_date` date NOT NULL,
    `lesson_time` time NOT NULL,
    `lesson_type` varchar(30) NOT NULL,
    `classroom` varchar(50),
    `link` varchar(500),
    `status` varchar(30) NOT NULL,
    `description` text,
    PRIMARY KEY (ID_schedule),
    FOREIGN KEY (ID_group) REFERENCES `GROUP` (ID_group)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `ATTENDANCE` (
    `ID_attendance` int AUTO_INCREMENT,
    `ID_student` int NOT NULL,
    `ID_schedule` int NOT NULL,
    `is_present` boolean NOT NULL,
    `description` text,
    PRIMARY KEY (ID_attendance)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `GRADES` (
    `ID_grade` int AUTO_INCREMENT,
    `ID_attendance` int NOT NULL,
    `score` decimal(5,2) NOT NULL CHECK(score BETWEEN 0 AND 100),
    `grade_type` varchar(30) NOT NULL,
    `updated_at` datetime,
    `description` text,
    PRIMARY KEY (ID_grade)
) ENGINE=InnoDB;

CREATE UNIQUE INDEX `ATTENDANCE_index_0` ON `ATTENDANCE` (`ID_student`, `ID_schedule`);
ALTER TABLE `SPECIALTY_DEPARTMENT` ADD FOREIGN KEY (`ID_specialty`) REFERENCES `SPECIALTY` (`ID_specialty`);
ALTER TABLE `SPECIALTY_DEPARTMENT` ADD FOREIGN KEY (`ID_department`) REFERENCES `DEPARTMENT` (`ID_department`);
ALTER TABLE `GROUP` ADD FOREIGN KEY (`ID_specialty`) REFERENCES `SPECIALTY` (`ID_specialty`);
ALTER TABLE `STUDENT` ADD FOREIGN KEY (`ID_group`) REFERENCES `GROUP` (`ID_group`);
ALTER TABLE `TEACHER` ADD FOREIGN KEY (`ID_department`) REFERENCES `DEPARTMENT` (`ID_department`);
ALTER TABLE `SCHEDULE` ADD FOREIGN KEY (`ID_subject`) REFERENCES `SUBJECT` (`ID_subject`);
ALTER TABLE `SCHEDULE` ADD FOREIGN KEY (`ID_teacher`) REFERENCES `TEACHER` (`ID_teacher`);
ALTER TABLE `ATTENDANCE` ADD FOREIGN KEY (`ID_student`) REFERENCES `STUDENT` (`ID_student`);
ALTER TABLE `ATTENDANCE` ADD FOREIGN KEY (`ID_schedule`) REFERENCES `SCHEDULE` (`ID_schedule`);
ALTER TABLE `GRADES` ADD FOREIGN KEY (`ID_attendance`) REFERENCES `ATTENDANCE` (`ID_attendance`);
