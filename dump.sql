-- MySQL dump 10.13  Distrib 8.4.13, for Linux (x86_64)
--
-- Host: localhost    Database: demo
-- ------------------------------------------------------
-- Server version	8.4.13

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `ATTENDANCE`
--

DROP TABLE IF EXISTS `ATTENDANCE`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ATTENDANCE` (
  `ID_attendance` int NOT NULL AUTO_INCREMENT,
  `ID_student` int NOT NULL,
  `ID_schedule` int NOT NULL,
  `Присутній` tinyint(1) NOT NULL,
  `Коментар` text,
  PRIMARY KEY (`ID_attendance`),
  UNIQUE KEY `ATTENDANCE_index_0` (`ID_student`,`ID_schedule`),
  KEY `ID_schedule` (`ID_schedule`),
  CONSTRAINT `ATTENDANCE_ibfk_1` FOREIGN KEY (`ID_student`) REFERENCES `STUDENT` (`ID_student`),
  CONSTRAINT `ATTENDANCE_ibfk_2` FOREIGN KEY (`ID_schedule`) REFERENCES `SCHEDULE` (`ID_schedule`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ATTENDANCE`
--

LOCK TABLES `ATTENDANCE` WRITE;
/*!40000 ALTER TABLE `ATTENDANCE` DISABLE KEYS */;
INSERT INTO `ATTENDANCE` VALUES (1,1,1,1,'Присутність підтверджено'),(2,2,1,1,'Присутність підтверджено'),(3,3,1,1,'Присутність підтверджено'),(4,4,1,1,'Присутність підтверджено'),(5,1,2,1,'Присутність підтверджено'),(6,2,2,1,'Присутність підтверджено'),(7,3,2,0,'Хвороба'),(8,4,2,1,'Присутність підтверджено'),(9,1,3,1,'Присутність підтверджено'),(10,2,3,1,'Присутність підтверджено'),(11,3,3,1,'Присутність підтверджено'),(12,4,3,1,'Присутність підтверджено'),(13,1,4,1,'Присутність підтверджено'),(14,2,4,0,'Причину не вказано'),(15,3,4,1,'Присутність підтверджено'),(16,4,4,1,'Присутність підтверджено'),(17,6,5,1,'Присутність підтверджено'),(18,7,5,0,'Хвороба'),(19,8,5,1,'Присутність підтверджено'),(20,9,5,1,'Присутність підтверджено'),(21,6,6,1,'Присутність підтверджено'),(22,7,6,1,'Присутність підтверджено'),(23,8,6,1,'Присутність підтверджено'),(24,9,6,0,'Причину не вказано'),(25,11,7,1,'Присутність підтверджено'),(26,12,7,1,'Присутність підтверджено'),(27,1,8,1,'Присутність підтверджено'),(28,2,8,1,'Присутність підтверджено'),(29,3,8,1,'Присутність підтверджено'),(30,4,8,1,'Присутність підтверджено');
/*!40000 ALTER TABLE `ATTENDANCE` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `DEPARTMENT`
--

DROP TABLE IF EXISTS `DEPARTMENT`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `DEPARTMENT` (
  `ID_department` int NOT NULL AUTO_INCREMENT,
  `Назва` varchar(150) NOT NULL,
  `Опис` text,
  PRIMARY KEY (`ID_department`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `DEPARTMENT`
--

LOCK TABLES `DEPARTMENT` WRITE;
/*!40000 ALTER TABLE `DEPARTMENT` DISABLE KEYS */;
INSERT INTO `DEPARTMENT` VALUES (1,'Кафедра комп’ютерної інженерії','Обчислювальна техніка та бази даних'),(2,'Кафедра транспортних технологій','Організація перевезень'),(3,'Кафедра математики','Загальноосвітні дисципліни');
/*!40000 ALTER TABLE `DEPARTMENT` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `GRADES`
--

DROP TABLE IF EXISTS `GRADES`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `GRADES` (
  `ID_grade` int NOT NULL AUTO_INCREMENT,
  `ID_attendance` int NOT NULL,
  `Оцінка` decimal(5,2) DEFAULT NULL,
  `Тип_оцінки` varchar(30) NOT NULL COMMENT 'Практична / Контрольна / Лабораторна / Іспит',
  `Дата_зміни` datetime DEFAULT NULL,
  `Коментар` text,
  PRIMARY KEY (`ID_grade`),
  KEY `ID_attendance` (`ID_attendance`),
  CONSTRAINT `GRADES_ibfk_1` FOREIGN KEY (`ID_attendance`) REFERENCES `ATTENDANCE` (`ID_attendance`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `GRADES`
--

LOCK TABLES `GRADES` WRITE;
/*!40000 ALTER TABLE `GRADES` DISABLE KEYS */;
INSERT INTO `GRADES` VALUES (1,5,95.00,'Лабораторна','2026-11-18 16:00:00','Завдання виконано повністю'),(2,6,82.00,'Лабораторна','2026-11-18 16:00:00','Є незначні зауваження'),(3,8,74.50,'Лабораторна','2026-11-18 16:00:00','Завдання виконано частково'),(4,9,91.00,'Контрольна','2026-11-25 16:00:00','Завдання виконано повністю'),(5,10,86.00,'Контрольна','2026-11-25 16:00:00','Є незначні зауваження'),(6,11,65.00,'Контрольна','2026-11-25 16:00:00','Завдання виконано частково'),(7,13,88.00,'Лабораторна','2026-11-26 16:00:00','Є незначні зауваження'),(8,15,79.00,'Лабораторна','2026-11-26 16:00:00','Є незначні зауваження'),(9,16,100.00,'Лабораторна','2026-11-26 16:00:00','Завдання виконано повністю'),(10,21,96.00,'Практична','2026-11-30 16:00:00','Завдання виконано повністю'),(11,22,60.00,'Практична','2026-11-30 16:00:00','Завдання виконано частково'),(12,23,57.00,'Практична','2026-11-30 16:00:00','Завдання виконано частково'),(13,25,83.00,'Практична','2026-12-01 16:00:00','Є незначні зауваження'),(14,26,76.00,'Практична','2026-12-01 16:00:00','Є незначні зауваження'),(15,27,98.00,'Іспит','2026-12-11 16:00:00','Завдання виконано повністю'),(16,28,88.00,'Іспит','2026-12-11 16:00:00','Є незначні зауваження'),(17,29,72.00,'Іспит','2026-12-11 16:00:00','Завдання виконано частково'),(18,30,52.00,'Іспит','2026-12-11 16:00:00','Завдання виконано частково');
/*!40000 ALTER TABLE `GRADES` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `GROUP`
--

DROP TABLE IF EXISTS `GROUP`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `GROUP` (
  `ID_group` int NOT NULL AUTO_INCREMENT,
  `Назва_групи` varchar(100) NOT NULL,
  `Спеціальність` varchar(200) DEFAULT NULL,
  `Рік_вступу` int DEFAULT NULL,
  `Коментар` text,
  PRIMARY KEY (`ID_group`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `GROUP`
--

LOCK TABLES `GROUP` WRITE;
/*!40000 ALTER TABLE `GROUP` DISABLE KEYS */;
INSERT INTO `GROUP` VALUES (1,'КІ-251','123 Комп’ютерна інженерія',2025,'Група комп’ютерної інженерії другого курсу'),(2,'ТТ-251','275 Транспортні технології',2025,'Група транспортних технологій другого курсу'),(3,'КІ-261','123 Комп’ютерна інженерія',2026,'Група першого курсу');
/*!40000 ALTER TABLE `GROUP` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `SCHEDULE`
--

DROP TABLE IF EXISTS `SCHEDULE`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `SCHEDULE` (
  `ID_schedule` int NOT NULL AUTO_INCREMENT,
  `ID_subject` int NOT NULL,
  `ID_teacher` int NOT NULL,
  `Date` date NOT NULL,
  `Time` time NOT NULL,
  `Тип_заняття` varchar(30) NOT NULL COMMENT 'Лекція / Практика / Лабораторна / Іспит',
  `Аудиторія` varchar(50) DEFAULT NULL,
  `Посилання` varchar(500) DEFAULT NULL,
  `Статус` varchar(30) NOT NULL COMMENT 'Заплановано / Скасовано / Перенесено / Проведено',
  `Коментар` text,
  PRIMARY KEY (`ID_schedule`),
  KEY `ID_subject` (`ID_subject`),
  KEY `ID_teacher` (`ID_teacher`),
  CONSTRAINT `SCHEDULE_ibfk_1` FOREIGN KEY (`ID_subject`) REFERENCES `SUBJECT` (`ID_subject`),
  CONSTRAINT `SCHEDULE_ibfk_2` FOREIGN KEY (`ID_teacher`) REFERENCES `TEACHER` (`ID_teacher`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `SCHEDULE`
--

LOCK TABLES `SCHEDULE` WRITE;
/*!40000 ALTER TABLE `SCHEDULE` DISABLE KEYS */;
INSERT INTO `SCHEDULE` VALUES (1,1,1,'2026-11-16','08:30:00','Лекція','201','https://example.com/lesson/1','Проведено','Реляційна модель'),(2,1,1,'2026-11-18','10:05:00','Лабораторна','205','https://example.com/lesson/2','Проведено','Створення таблиць'),(3,1,1,'2026-11-25','10:05:00','Практика','205','https://example.com/lesson/3','Проведено','Запити SELECT і JOIN'),(4,2,2,'2026-11-26','11:40:00','Лабораторна','212','https://example.com/lesson/4','Проведено','Дослідження регістрів'),(5,3,3,'2026-11-23','08:30:00','Лекція','302','https://example.com/lesson/5','Проведено','Основи організації перевезень'),(6,3,3,'2026-11-30','10:05:00','Практика','302','https://example.com/lesson/6','Проведено','Планування маршруту'),(7,4,4,'2026-12-01','11:40:00','Практика','Віртуальна аудиторія','https://example.com/lesson/math','Проведено','Онлайн-заняття'),(8,1,1,'2026-12-11','10:05:00','Іспит','205','https://example.com/lesson/8','Проведено','Підсумковий іспит з баз даних'),(9,3,3,'2026-12-15','08:30:00','Іспит','302','https://example.com/lesson/9','Заплановано','Підсумковий іспит з організації перевезень'),(10,2,2,'2026-12-16','11:40:00','Лекція','212','https://example.com/lesson/10','Скасовано','Аудиторія недоступна'),(11,4,4,'2026-12-17','10:05:00','Практика','303','https://example.com/lesson/11','Перенесено','Нова дата — 2026-12-21'),(12,4,4,'2026-12-21','10:05:00','Практика','303','https://example.com/lesson/12','Заплановано','Замість заняття 2026-12-17');
/*!40000 ALTER TABLE `SCHEDULE` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `STUDENT`
--

DROP TABLE IF EXISTS `STUDENT`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `STUDENT` (
  `ID_student` int NOT NULL AUTO_INCREMENT,
  `Прізвище` varchar(100) NOT NULL,
  `Імя` varchar(100) NOT NULL,
  `Побатькові` varchar(100) DEFAULT NULL,
  `Дата_народження` date DEFAULT NULL,
  `Телефон` varchar(20) DEFAULT NULL,
  `Email` varchar(150) DEFAULT NULL,
  `Статус` varchar(30) NOT NULL COMMENT 'Навчається / Відрахований / Завершив навчання / Академвідпустка',
  `ID_group` int NOT NULL,
  `Коментар` text,
  PRIMARY KEY (`ID_student`),
  KEY `ID_group` (`ID_group`),
  CONSTRAINT `STUDENT_ibfk_1` FOREIGN KEY (`ID_group`) REFERENCES `GROUP` (`ID_group`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `STUDENT`
--

LOCK TABLES `STUDENT` WRITE;
/*!40000 ALTER TABLE `STUDENT` DISABLE KEYS */;
INSERT INTO `STUDENT` VALUES (1,'Коваль','Андрій','Вікторович','2008-01-15','+380000000001','student01@example.com','Навчається',1,'Староста групи'),(2,'Мельник','Ірина','Олегівна','2008-02-15','+380000000002','student02@example.com','Навчається',1,'Навчається за основним розкладом'),(3,'Шевченко','Олексій','Петрович','2008-03-15','+380000000003','student03@example.com','Навчається',1,'Навчається за основним розкладом'),(4,'Бондар','Марія','Сергіївна','2008-04-15','+380000000004','student04@example.com','Навчається',1,'Навчається за основним розкладом'),(5,'Ткаченко','Назар','Ігорович','2008-05-15','+380000000005','student05@example.com','Академвідпустка',1,'Академвідпустка з початку семестру'),(6,'Кравчук','Софія','Андріївна','2008-06-15','+380000000006','student06@example.com','Навчається',2,'Допомагає з груповим проєктом'),(7,'Олійник','Богдан','Романович','2008-07-15','+380000000007','student07@example.com','Навчається',2,'Навчається за основним розкладом'),(8,'Романюк','Анна','Василівна','2008-08-15','+380000000008','student08@example.com','Навчається',2,'Навчається за основним розкладом'),(9,'Лисенко','Дмитро','Юрійович','2008-09-15','+380000000009','student09@example.com','Навчається',2,'Навчається за основним розкладом'),(10,'Мороз','Олена','Миколаївна','2008-10-15','+380000000010','student10@example.com','Відрахований',2,'Відраховано до початку семестру'),(11,'Савчук','Максим','Іванович','2009-11-15','+380000000011','student11@example.com','Навчається',3,'Представник групи першого курсу'),(12,'Поліщук','Юлія','Віталіївна','2009-12-15','+380000000012','student12@example.com','Навчається',3,'Навчається за основним розкладом');
/*!40000 ALTER TABLE `STUDENT` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `SUBJECT`
--

DROP TABLE IF EXISTS `SUBJECT`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `SUBJECT` (
  `ID_subject` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(150) NOT NULL,
  `Опис` text,
  `Кількість_годин` int DEFAULT NULL,
  `Тип_контролю` varchar(50) DEFAULT NULL,
  `Курс` int DEFAULT NULL,
  `Семестр` int DEFAULT NULL,
  PRIMARY KEY (`ID_subject`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `SUBJECT`
--

LOCK TABLES `SUBJECT` WRITE;
/*!40000 ALTER TABLE `SUBJECT` DISABLE KEYS */;
INSERT INTO `SUBJECT` VALUES (1,'Бази даних','Реляційні бази даних і SQL',90,'Іспит',2,3),(2,'Комп’ютерна архітектура','Будова комп’ютерних систем',60,'Диференційований залік',2,3),(3,'Організація перевезень','Планування пасажирських перевезень',90,'Іспит',2,3),(4,'Вища математика','Лінійна алгебра та математичний аналіз',60,'Залік',1,1);
/*!40000 ALTER TABLE `SUBJECT` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `TEACHER`
--

DROP TABLE IF EXISTS `TEACHER`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `TEACHER` (
  `ID_teacher` int NOT NULL AUTO_INCREMENT,
  `Прізвище` varchar(100) NOT NULL,
  `Імя` varchar(100) NOT NULL,
  `Побатькові` varchar(100) DEFAULT NULL,
  `Дата_народження` date DEFAULT NULL,
  `Телефон` varchar(20) DEFAULT NULL,
  `Email` varchar(150) DEFAULT NULL,
  `Посада` varchar(100) DEFAULT NULL,
  `ID_department` int NOT NULL,
  `Статус` varchar(30) DEFAULT NULL,
  `Коментар` text,
  PRIMARY KEY (`ID_teacher`),
  KEY `ID_department` (`ID_department`),
  CONSTRAINT `TEACHER_ibfk_1` FOREIGN KEY (`ID_department`) REFERENCES `DEPARTMENT` (`ID_department`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `TEACHER`
--

LOCK TABLES `TEACHER` WRITE;
/*!40000 ALTER TABLE `TEACHER` DISABLE KEYS */;
INSERT INTO `TEACHER` VALUES (1,'Гнатюк','Віктор','Іванович','1984-02-17','+380000000101','teacher01@example.com','Викладач',1,'Працює','Викладає бази даних'),(2,'Клименко','Оксана','Петрівна','1979-08-25','+380000000102','teacher02@example.com','Старший викладач',1,'Працює','Викладає комп’ютерну архітектуру'),(3,'Даниленко','Артем','Олександрович','1988-04-11','+380000000103','teacher03@example.com','Викладач',2,'Працює','Викладає організацію перевезень'),(4,'Зінченко','Людмила','Михайлівна','1982-10-03','+380000000104','teacher04@example.com','Викладач',3,'Працює','Викладає вищу математику');
/*!40000 ALTER TABLE `TEACHER` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-15 12:40:47
