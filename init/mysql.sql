SET NAMES utf8mb4;

CREATE TABLE `STUDENT` (
  `ID_student` int PRIMARY KEY AUTO_INCREMENT,
  `Прізвище` varchar(100) NOT NULL,
  `Імя` varchar(100) NOT NULL,
  `Побатькові` varchar(100),
  `Дата_народження` date,
  `Телефон` varchar(20),
  `Email` varchar(150),
  `Статус` varchar(30) NOT NULL COMMENT 'Навчається / Відрахований / Завершив навчання / Академвідпустка',
  `ID_group` int NOT NULL,
  `Коментар` text
);

CREATE TABLE `TEACHER` (
  `ID_teacher` int PRIMARY KEY AUTO_INCREMENT,
  `Прізвище` varchar(100) NOT NULL,
  `Імя` varchar(100) NOT NULL,
  `Побатькові` varchar(100),
  `Дата_народження` date,
  `Телефон` varchar(20),
  `Email` varchar(150),
  `Посада` varchar(100),
  `ID_department` int NOT NULL,
  `Статус` varchar(30),
  `Коментар` text
);

CREATE TABLE `SUBJECT` (
  `ID_subject` int PRIMARY KEY AUTO_INCREMENT,
  `Name` varchar(150) NOT NULL,
  `Опис` text,
  `Кількість_годин` int,
  `Тип_контролю` varchar(50),
  `Курс` int,
  `Семестр` int
);

CREATE TABLE `SCHEDULE` (
  `ID_schedule` int PRIMARY KEY AUTO_INCREMENT,
  `ID_subject` int NOT NULL,
  `ID_teacher` int NOT NULL,
  `Date` date NOT NULL,
  `Time` time NOT NULL,
  `Тип_заняття` varchar(30) NOT NULL COMMENT 'Лекція / Практика / Лабораторна / Іспит',
  `Аудиторія` varchar(50),
  `Посилання` varchar(500),
  `Статус` varchar(30) NOT NULL COMMENT 'Заплановано / Скасовано / Перенесено / Проведено',
  `Коментар` text
);

CREATE TABLE `ATTENDANCE` (
  `ID_attendance` int PRIMARY KEY AUTO_INCREMENT,
  `ID_student` int NOT NULL,
  `ID_schedule` int NOT NULL,
  `Присутній` boolean NOT NULL,
  `Коментар` text
);

CREATE TABLE `GRADES` (
  `ID_grade` int PRIMARY KEY AUTO_INCREMENT,
  `ID_attendance` int NOT NULL,
  `Оцінка` decimal(5,2),
  `Тип_оцінки` varchar(30) NOT NULL COMMENT 'Практична / Контрольна / Лабораторна / Іспит',
  `Дата_зміни` datetime,
  `Коментар` text
);

CREATE TABLE `DEPARTMENT` (
  `ID_department` int PRIMARY KEY AUTO_INCREMENT,
  `Назва` varchar(150) NOT NULL,
  `Опис` text
);

CREATE TABLE `GROUP` (
  `ID_group` int PRIMARY KEY AUTO_INCREMENT,
  `Назва_групи` varchar(100) NOT NULL,
  `Спеціальність` varchar(200),
  `Рік_вступу` int,
  `Коментар` text
);

CREATE UNIQUE INDEX `ATTENDANCE_index_0` ON `ATTENDANCE` (`ID_student`, `ID_schedule`);

ALTER TABLE `STUDENT` ADD FOREIGN KEY (`ID_group`) REFERENCES `GROUP` (`ID_group`);

ALTER TABLE `TEACHER` ADD FOREIGN KEY (`ID_department`) REFERENCES `DEPARTMENT` (`ID_department`);

ALTER TABLE `SCHEDULE` ADD FOREIGN KEY (`ID_subject`) REFERENCES `SUBJECT` (`ID_subject`);

ALTER TABLE `SCHEDULE` ADD FOREIGN KEY (`ID_teacher`) REFERENCES `TEACHER` (`ID_teacher`);

ALTER TABLE `ATTENDANCE` ADD FOREIGN KEY (`ID_student`) REFERENCES `STUDENT` (`ID_student`);

ALTER TABLE `ATTENDANCE` ADD FOREIGN KEY (`ID_schedule`) REFERENCES `SCHEDULE` (`ID_schedule`);

ALTER TABLE `GRADES` ADD FOREIGN KEY (`ID_attendance`) REFERENCES `ATTENDANCE` (`ID_attendance`);
