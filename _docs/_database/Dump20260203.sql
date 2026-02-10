-- MySQL dump 10.13  Distrib 8.0.36, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: db_beabadodindin
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.27-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `attempts`
--

DROP TABLE IF EXISTS `attempts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attempts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `exam_id` bigint(20) unsigned NOT NULL,
  `student_id` bigint(20) unsigned NOT NULL,
  `score` int(10) unsigned NOT NULL DEFAULT 0,
  `passed` tinyint(1) NOT NULL DEFAULT 0,
  `answers` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`answers`)),
  `finished_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_attempts_exam` (`exam_id`),
  KEY `idx_attempts_student_exam` (`student_id`,`exam_id`),
  CONSTRAINT `fk_attempts_exam` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_attempts_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `CONSTRAINT_1` CHECK (`score` >= 0),
  CONSTRAINT `CONSTRAINT_2` CHECK (json_valid(`answers`) or `answers` is null)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attempts`
--

LOCK TABLES `attempts` WRITE;
/*!40000 ALTER TABLE `attempts` DISABLE KEYS */;
/*!40000 ALTER TABLE `attempts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `classrooms`
--

DROP TABLE IF EXISTS `classrooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `classrooms` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `grade_year` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_classrooms_school_name` (`school_id`,`name`),
  KEY `idx_classrooms_school` (`school_id`),
  CONSTRAINT `fk_classrooms_school` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `classrooms`
--

LOCK TABLES `classrooms` WRITE;
/*!40000 ALTER TABLE `classrooms` DISABLE KEYS */;
INSERT INTO `classrooms` VALUES (2,1,'2ºB','2','2025-08-26 02:54:40','2025-08-26 02:54:40',NULL),(3,1,'1º Ano A','1º Ano','2025-09-29 15:06:04','2025-09-29 15:06:04',NULL),(5,1,'2º Ano A','2º Ano','2025-09-29 15:06:04','2025-09-29 15:06:04',NULL),(6,1,'3º Ano A','3º Ano','2025-09-29 15:06:04','2025-09-29 15:06:04',NULL),(7,1,'4º Ano A','4º Ano','2025-09-29 15:06:04','2025-09-29 15:06:04',NULL),(8,1,'5º Ano A','5º Ano','2025-09-29 15:06:04','2025-09-29 15:06:04',NULL),(9,1,'6º Ano A','6º Ano/2025','2025-09-29 15:06:04','2025-09-30 14:39:15',NULL),(10,2,'1º Ano Csss','1º Anosss','2025-09-29 15:06:04','2025-09-29 15:10:28',NULL),(11,2,'2º Ano B','2º Ano','2025-09-29 15:06:04','2025-09-29 15:06:04',NULL),(12,2,'3º Ano B','3º Ano','2025-09-29 15:06:04','2025-09-29 15:06:04',NULL),(13,2,'7º Ano A','7º Ano','2025-09-29 15:06:04','2025-09-29 15:06:04',NULL),(14,2,'8º Ano A','8º Ano','2025-09-29 15:06:04','2025-09-29 15:06:04',NULL),(15,2,'9º Ano A','9º Ano','2025-09-29 15:06:04','2025-09-29 15:06:04',NULL),(16,2,'1º EM A','1º EM','2025-09-29 15:06:04','2025-09-29 15:06:04',NULL),(17,3,'1º Ano D','1º Ano','2025-09-29 15:06:04','2025-09-29 15:06:04',NULL),(18,3,'2º Ano C','2º Ano','2025-09-29 15:06:04','2025-09-29 15:06:04',NULL),(19,3,'3º Ano C','3º Ano','2025-09-29 15:06:04','2025-09-29 15:06:04',NULL),(20,3,'1º EM B','1º EM','2025-09-29 15:06:04','2025-09-29 15:06:04',NULL),(21,3,'2º EM A','2º EM','2025-09-29 15:06:04','2025-09-29 15:06:04',NULL),(22,3,'3º EM A','3º EM','2025-09-29 15:06:04','2025-09-29 15:06:04',NULL),(25,10,'6º A','6 ano','2025-11-05 12:37:24','2025-11-05 12:37:24',NULL);
/*!40000 ALTER TABLE `classrooms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dynamics`
--

DROP TABLE IF EXISTS `dynamics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dynamics` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `lesson_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_dynamics_lesson` (`lesson_id`),
  CONSTRAINT `fk_dynamics_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dynamics`
--

LOCK TABLES `dynamics` WRITE;
/*!40000 ALTER TABLE `dynamics` DISABLE KEYS */;
INSERT INTO `dynamics` VALUES (1,40,'teste','<h3>1. Reflexão Individual (5–8 min)</h3>\n<p>Assista novamente ao vídeo e responda:</p>\n<p><strong>O que mais chamou sua atenção sobre a realidade financeira das famílias brasileiras e a importância de ensinar dinheiro às crianças desde cedo?</strong></p>\n<p>Anote suas percepções de forma livre.</p>\n\n<hr>\n\n<h3>2. Compartilhamento em Duplas (8–10 min)</h3>\n<p>Conversem sobre:</p>\n<ul>\n    <li>O que cada um entendeu sobre o problema do endividamento no Brasil.</li>\n    <li>Como a educação financeira pode mudar o futuro das crianças.</li>\n    <li>Por que aprender sobre dinheiro pode ser algo leve e divertido.</li>\n</ul>\n\n<hr>\n\n<h3>3. Compartilhamento com a Turma (2 min por dupla)</h3>\n<p>Cada dupla deve apresentar:</p>\n<ul>\n    <li>O principal problema destacado no vídeo.</li>\n    <li>O principal benefício do Bebá do Din Din para as crianças.</li>\n    <li>Um exemplo prático de como isso pode melhorar o futuro delas.</li>\n</ul>\n\n<hr>\n\n<h3>Fechamento do Professor</h3>\n<p>Reforce com a turma:</p>\n<ul>\n    <li>A maioria das famílias enfrenta desafios financeiros reais.</li>\n    <li>A educação financeira desde cedo constrói liberdade, consciência e responsabilidade.</li>\n    <li>O Bebá do Din Din transforma esse aprendizado em algo natural e divertido.</li>\n    <li>Falar de dinheiro é falar de futuro, sonhos e realização.</li>\n</ul>','active','2025-11-17 12:48:35','2025-11-17 12:48:35'),(3,37,'Preço x Valor: O que o Dinheiro Realmente Significa?','<h3>1. Reflexão Individual (5–8 min)</h3>\n<p>Depois de assistir ao vídeo, responda:</p>\n<p><strong>Qual foi o principal ensinamento sobre o valor do dinheiro e por que ele não serve apenas para gastar?</strong></p>\n<p>Pense também em como guardar e investir podem ajudar a realizar sonhos e preservar o patrimônio da família.</p>\n\n<hr>\n\n<h3>2. Compartilhamento em Duplas (8–10 min)</h3>\n<p>Conversem sobre:</p>\n<ul>\n    <li>O que mais chamou atenção nos números de endividamento apresentados no vídeo.</li>\n    <li>Como as crianças podem aprender desde cedo a fugir do consumismo.</li>\n    <li>A diferença entre preço e valor, com exemplos práticos.</li>\n    <li>Por que o dinheiro é uma ferramenta para construir liberdade financeira.</li>\n</ul>\n\n<hr>\n\n<h3>3. Compartilhamento com a Turma (2 min por dupla)</h3>\n<p>Cada dupla deve apresentar:</p>\n<ul>\n    <li>Um exemplo de “preço” e um exemplo de “valor”.</li>\n    <li>Um aprendizado que ajuda a construir um futuro com mais responsabilidade.</li>\n    <li>Como guardar e planejar podem ajudar na realização de sonhos.</li>\n</ul>\n\n<hr>\n\n<h3>Fechamento do Professor</h3>\n<p>Reforce com a turma:</p>\n<ul>\n    <li>O Brasil vive uma realidade de alto endividamento — e educação financeira é uma forma de mudar esse cenário.</li>\n    <li>O dinheiro é uma ferramenta para proteger o patrimônio, construir sonhos e planejar o futuro.</li>\n    <li>Aprender sobre preço x valor ajuda a fazer boas escolhas.</li>\n    <li>Disciplina, responsabilidade e foco são habilidades que vão muito além das finanças.</li>\n</ul>\n<p>Finalize lembrando: <strong>aprender sobre dinheiro é aprender sobre a vida.</strong></p>','active','2025-11-17 13:01:37','2025-11-17 13:01:37');
/*!40000 ALTER TABLE `dynamics` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `engagement`
--

DROP TABLE IF EXISTS `engagement`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `engagement` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint(20) unsigned NOT NULL,
  `date` date NOT NULL,
  `seconds` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_engagement_student_date` (`student_id`,`date`),
  CONSTRAINT `fk_engagement_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `CONSTRAINT_1` CHECK (`seconds` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `engagement`
--

LOCK TABLES `engagement` WRITE;
/*!40000 ALTER TABLE `engagement` DISABLE KEYS */;
INSERT INTO `engagement` VALUES (1,1,'2025-08-20',1800,'2025-08-26 02:54:40'),(2,2,'2025-08-20',900,'2025-08-26 02:54:40'),(3,23,'2025-10-21',2470,'2025-10-21 20:08:09'),(4,23,'2025-10-22',7960,'2025-10-22 11:44:14'),(5,23,'2025-10-23',60,'2025-10-23 11:50:48'),(6,55,'2025-10-23',20,'2025-10-23 13:06:57'),(7,23,'2025-10-24',2540,'2025-10-24 12:47:05'),(8,23,'2025-10-27',4600,'2025-10-27 11:22:18'),(9,23,'2025-10-29',1130,'2025-10-29 14:03:21'),(10,23,'2025-10-31',220,'2025-10-31 12:25:30'),(11,56,'2025-11-05',710,'2025-11-05 13:07:28'),(12,56,'2025-11-06',140,'2025-11-06 18:27:21'),(13,23,'2025-11-14',130,'2025-11-14 12:21:31'),(14,57,'2025-11-14',150,'2025-11-14 14:50:20'),(15,23,'2025-11-20',4140,'2025-11-20 11:20:41'),(16,23,'2025-11-24',350,'2025-11-24 11:48:51'),(17,23,'2025-11-25',30,'2025-11-26 01:51:14'),(18,23,'2025-12-02',450,'2025-12-02 13:13:49'),(19,23,'2025-12-03',5320,'2025-12-03 18:50:38'),(20,23,'2025-12-04',160,'2025-12-04 12:45:48'),(21,23,'2025-12-09',1570,'2025-12-09 13:51:58'),(22,23,'2025-12-27',20,'2025-12-27 12:29:34'),(23,23,'2026-01-21',750,'2026-01-21 12:00:37'),(24,23,'2026-01-26',150,'2026-01-26 13:40:49'),(25,23,'2026-01-30',1150,'2026-01-30 12:01:25');
/*!40000 ALTER TABLE `engagement` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `enrollments`
--

DROP TABLE IF EXISTS `enrollments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `enrollments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint(20) unsigned NOT NULL,
  `classroom_id` bigint(20) unsigned NOT NULL,
  `status` enum('active','inactive','transferred') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_enrollments_student_classroom` (`student_id`,`classroom_id`),
  KEY `idx_enrollments_classroom_student` (`classroom_id`,`student_id`),
  KEY `idx_enrollments_student` (`student_id`),
  CONSTRAINT `fk_enrollments_classroom` FOREIGN KEY (`classroom_id`) REFERENCES `classrooms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_enrollments_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `enrollments`
--

LOCK TABLES `enrollments` WRITE;
/*!40000 ALTER TABLE `enrollments` DISABLE KEYS */;
INSERT INTO `enrollments` VALUES (2,2,2,'active','2025-08-26 02:54:40','2025-08-26 02:54:40');
/*!40000 ALTER TABLE `enrollments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `exam_completions`
--

DROP TABLE IF EXISTS `exam_completions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam_completions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint(20) unsigned NOT NULL,
  `exam_id` bigint(20) unsigned NOT NULL,
  `completed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_exam_completions_student` (`student_id`),
  KEY `fk_exam_completions_exam` (`exam_id`),
  CONSTRAINT `fk_exam_completions_exam` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_exam_completions_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `exam_completions`
--

LOCK TABLES `exam_completions` WRITE;
/*!40000 ALTER TABLE `exam_completions` DISABLE KEYS */;
/*!40000 ALTER TABLE `exam_completions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `exams`
--

DROP TABLE IF EXISTS `exams`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exams` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `module_id` bigint(20) unsigned NOT NULL,
  `total_points` int(10) unsigned NOT NULL,
  `passing_score` int(10) unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_exams_module` (`module_id`),
  CONSTRAINT `fk_exams_module` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `CONSTRAINT_1` CHECK (`passing_score` <= `total_points`),
  CONSTRAINT `CONSTRAINT_2` CHECK (`total_points` > 0)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `exams`
--

LOCK TABLES `exams` WRITE;
/*!40000 ALTER TABLE `exams` DISABLE KEYS */;
/*!40000 ALTER TABLE `exams` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `faqs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `audience` enum('responsavel','aluno') NOT NULL,
  `question` varchar(500) NOT NULL,
  `answer` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_faqs_audience` (`audience`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faqs`
--

LOCK TABLES `faqs` WRITE;
/*!40000 ALTER TABLE `faqs` DISABLE KEYS */;
INSERT INTO `faqs` VALUES (1,'aluno','O que é D$?','É a moeda do jogo para suas conquistas.','2025-08-26 02:54:40','2025-08-26 02:54:40'),(2,'responsavel','Como acompanho o progresso?','Use o relatório mensal no app.','2025-08-26 02:54:40','2025-08-26 02:54:40');
/*!40000 ALTER TABLE `faqs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `guardians`
--

DROP TABLE IF EXISTS `guardians`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `guardians` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `student_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `whatsapp` varchar(32) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_guardians_student_email` (`student_id`,`email`),
  KEY `idx_guardians_student` (`student_id`),
  KEY `idx_guardians_email` (`email`),
  KEY `fk_guardians_users` (`user_id`),
  CONSTRAINT `fk_guardians_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_guardians_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `guardians`
--

LOCK TABLES `guardians` WRITE;
/*!40000 ALTER TABLE `guardians` DISABLE KEYS */;
INSERT INTO `guardians` VALUES (1,3,1,'Maria Silva','mae.julia@example.com','+55 11 99999-0001','2025-08-26 02:54:40','2025-10-02 14:16:03'),(2,15,2,'Carlos Souza','pai.pedro@example.com.br','+55 11 99999-0002','2025-08-26 02:54:40','2025-10-06 14:03:30'),(7,26,23,'Vera Lucia Bento Campos','vlbento@gmail.com','11985458755','2025-10-06 13:12:04','2025-10-22 12:01:50'),(8,27,24,'Marcos Silva','marcos.silva@gmail.com','(11) 98765-4321','2025-10-06 15:06:25','2025-10-06 15:06:25'),(9,28,25,'Patrícia Almeida','patricia.almeida@gmail.com','(11) 98123-4567','2025-10-06 15:06:25','2025-10-06 15:06:25'),(10,29,26,'João Ferreira','joao.ferreira@gmail.com','(11) 99234-5678','2025-10-06 15:06:25','2025-10-06 15:06:25'),(11,30,27,'Luciana Santos','luciana.santos@gmail.com','(11) 97788-9988','2025-10-06 15:06:25','2025-10-06 15:06:25'),(12,31,28,'Fernando Nunes','fernando.nunes@gmail.com','(11) 99654-3210','2025-10-06 15:06:25','2025-10-06 15:06:25'),(13,32,29,'Renata Costa','renata.costa@gmail.com','(11) 98877-6655','2025-10-06 15:06:25','2025-10-06 15:06:25'),(14,33,30,'André Souza','andre.souza@gmail.com','(11) 99775-4433','2025-10-06 15:06:26','2025-10-06 15:06:26'),(15,34,31,'Camila Rocha','camila.rocha@gmail.com','(11) 99511-2299','2025-10-06 15:06:26','2025-10-06 15:06:26'),(16,35,32,'Ricardo Moraes','ricardo.moraes@gmail.com','(11) 99333-8877','2025-10-06 15:06:26','2025-10-06 15:06:26'),(17,36,33,'Carolina Lima','carolina.lima@gmail.com','(11) 98222-3344','2025-10-06 15:06:26','2025-10-06 15:06:26'),(18,37,34,'Marcelo Ribeiro','marcelo.ribeiro@gmail.com','(11) 98444-5566','2025-10-06 15:06:26','2025-10-06 15:06:26'),(19,38,35,'Fernanda Mendes','fernanda.mendes@gmail.com','(11) 99123-4455','2025-10-06 15:06:26','2025-10-06 15:06:26'),(20,39,36,'Eduardo Torres','eduardo.torres@gmail.com','(11) 98666-7788','2025-10-06 15:06:26','2025-10-06 15:06:26'),(21,40,37,'Tatiane Andrade','tatiane.andrade@gmail.com','(11) 98211-2233','2025-10-06 15:06:26','2025-10-06 15:06:26'),(22,41,38,'Rodrigo Freitas','rodrigo.freitas@gmail.com','(11) 98333-6677','2025-10-06 15:06:26','2025-10-06 15:06:26'),(23,42,39,'Juliana Henrique','juliana.henrique@gmail.com','(11) 98111-5566','2025-10-06 15:06:26','2025-10-06 15:06:26'),(24,43,40,'Daniel Campos','daniel.campos@gmail.com','(11) 99222-4488','2025-10-06 15:06:26','2025-10-06 15:06:26'),(25,44,41,'Thiago Lopes','thiago.lopes@gmail.com','(11) 98777-6655','2025-10-06 15:06:26','2025-10-06 15:06:26'),(26,45,42,'Beatriz Torres','beatriz.torres@gmail.com','(11) 98555-3344','2025-10-06 15:06:26','2025-10-06 15:06:26'),(27,46,43,'Gustavo Gonçalves','gustavo.goncalves@gmail.com','(11) 99666-7788','2025-10-06 15:06:26','2025-10-06 15:06:26'),(28,47,44,'Isabela Duarte','isabela.duarte@gmail.com','(11) 99444-2233','2025-10-06 15:06:26','2025-10-06 15:06:26'),(29,48,45,'Pedro Lima','pedro.lima@gmail.com','(11) 98233-4455','2025-10-06 15:06:26','2025-10-06 15:06:26'),(30,49,46,'Paula Castro','paula.castro@gmail.com','(11) 99888-7766','2025-10-06 15:06:26','2025-10-06 15:06:26'),(31,50,47,'Rodrigo Almeida','rodrigo.almeida@gmail.com','(11) 99777-3322','2025-10-06 15:06:26','2025-10-06 15:06:26'),(32,51,48,'Isabela Rocha','isabela.rocha@gmail.com','(11) 98322-5544','2025-10-06 15:06:26','2025-10-06 15:06:26'),(33,52,49,'Fernando Duarte','fernando.duarte@gmail.com','(11) 98644-6677','2025-10-06 15:06:26','2025-10-06 15:06:26'),(34,53,50,'Beatriz Lima','beatriz.lima@gmail.com','(11) 98455-7788','2025-10-06 15:06:26','2025-10-06 15:06:26'),(35,54,51,'João Matos','joao.matos@gmail.com','(11) 99233-4466','2025-10-06 15:06:27','2025-10-06 15:06:27'),(36,55,52,'José Oliveira','jose.oliveira@gmail.com','(11) 99111-2244','2025-10-06 15:06:27','2025-10-06 15:06:27'),(37,56,53,'Renata Martins','renata.martins@gmail.com','(11) 98788-9900','2025-10-06 15:06:27','2025-10-06 15:06:27'),(41,78,57,'Inshock Responsável - t2','inshokcomunicacao@gmail.com',NULL,'2025-11-14 14:48:43','2025-11-14 14:48:43');
/*!40000 ALTER TABLE `guardians` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ia_credits`
--

DROP TABLE IF EXISTS `ia_credits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ia_credits` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint(20) unsigned NOT NULL,
  `balance` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_ia_credits_student` (`student_id`),
  CONSTRAINT `fk_ia_credits_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `CONSTRAINT_1` CHECK (`balance` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ia_credits`
--

LOCK TABLES `ia_credits` WRITE;
/*!40000 ALTER TABLE `ia_credits` DISABLE KEYS */;
INSERT INTO `ia_credits` VALUES (1,1,10,'2025-08-26 02:54:40','2025-08-26 02:54:40'),(2,2,0,'2025-08-26 02:54:40','2025-08-26 02:54:40');
/*!40000 ALTER TABLE `ia_credits` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ia_interactions`
--

DROP TABLE IF EXISTS `ia_interactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ia_interactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint(20) unsigned NOT NULL,
  `mode` enum('duvida','revisao','mini_trilha') NOT NULL,
  `credits_spent` int(10) unsigned NOT NULL DEFAULT 0,
  `tokens` int(10) unsigned NOT NULL DEFAULT 0,
  `status` enum('processing','completed','failed') NOT NULL DEFAULT 'processing',
  `rewarded` tinyint(1) NOT NULL DEFAULT 0,
  `guardrail_flags` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`guardrail_flags`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_ia_interactions_student_created` (`student_id`,`created_at`),
  CONSTRAINT `fk_ia_interactions_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `CONSTRAINT_1` CHECK (`credits_spent` >= 0),
  CONSTRAINT `CONSTRAINT_2` CHECK (`tokens` >= 0),
  CONSTRAINT `CONSTRAINT_3` CHECK (json_valid(`guardrail_flags`) or `guardrail_flags` is null)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ia_interactions`
--

LOCK TABLES `ia_interactions` WRITE;
/*!40000 ALTER TABLE `ia_interactions` DISABLE KEYS */;
INSERT INTO `ia_interactions` VALUES (1,1,'duvida',2,1200,'completed',0,'{\"safe\":true}','2025-08-26 02:54:40'),(2,1,'revisao',3,1900,'completed',0,'{\"safe\":true}','2025-08-26 02:54:40');
/*!40000 ALTER TABLE `ia_interactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invest_assets`
--

DROP TABLE IF EXISTS `invest_assets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `invest_assets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `session_id` bigint(20) unsigned NOT NULL,
  `board_position_id` tinyint(3) unsigned NOT NULL COMMENT 'Qual casa foi comprada (Ref lógica à board_config)',
  `asset_name` varchar(100) NOT NULL COMMENT 'Nome do ativo no momento da compra',
  `purchase_price` decimal(10,2) NOT NULL COMMENT 'Quanto foi pago',
  `weekly_yield_percent` decimal(5,2) NOT NULL COMMENT 'Taxa de retorno contratada',
  `weekly_income` decimal(10,2) DEFAULT 0.00 COMMENT 'Rendimento calculado em D$',
  `purchased_at_week` smallint(5) unsigned NOT NULL COMMENT 'Em qual semana foi comprado',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_invest_assets_session` (`session_id`),
  CONSTRAINT `fk_invest_assets_session` FOREIGN KEY (`session_id`) REFERENCES `invest_sessions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Inventário de ativos comprados';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invest_assets`
--

LOCK TABLES `invest_assets` WRITE;
/*!40000 ALTER TABLE `invest_assets` DISABLE KEYS */;
INSERT INTO `invest_assets` VALUES (1,1,1,'Fones Ouvido',60.00,2.50,1.50,1,'2025-12-03 18:52:38'),(2,1,14,'Violão',220.00,2.60,5.72,7,'2025-12-03 19:54:41'),(3,1,63,'App Delivery',2500.00,6.50,162.50,11,'2026-01-26 11:01:53');
/*!40000 ALTER TABLE `invest_assets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invest_board_config`
--

DROP TABLE IF EXISTS `invest_board_config`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `invest_board_config` (
  `position` tinyint(3) unsigned NOT NULL COMMENT 'Número da casa (0 a 255)',
  `type` enum('inicio','ativo','banco','sorte','reves','neutro') NOT NULL COMMENT 'Comportamento da casa',
  `name` varchar(50) NOT NULL COMMENT 'Nome exibido no card',
  `icon` varchar(50) NOT NULL COMMENT 'Emoji ou classe CSS do ícone',
  `color_class` varchar(30) DEFAULT 'card-default' COMMENT 'Classe CSS para estilização dinâmica',
  `purchase_price` decimal(10,2) DEFAULT 0.00 COMMENT 'Preço de compra',
  `weekly_yield_percent` decimal(5,2) DEFAULT 0.00 COMMENT 'Quanto rende por semana (%)',
  `category` varchar(30) DEFAULT NULL COMMENT 'Categoria para filtros/badges (ex: imovel, veiculo)',
  PRIMARY KEY (`position`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Layout e dados do tabuleiro';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invest_board_config`
--

LOCK TABLES `invest_board_config` WRITE;
/*!40000 ALTER TABLE `invest_board_config` DISABLE KEYS */;
INSERT INTO `invest_board_config` VALUES (0,'inicio','Partida','&#127937;','card-start',0.00,0.00,NULL),(1,'ativo','Fones Ouvido','&#127911;','card-asset',60.00,2.50,'eletronico'),(2,'ativo','Tênis Raro','&#128095;','card-asset',120.00,2.80,'colecionavel'),(3,'sorte','Achou Dinheiro','&#127808;','card-luck',0.00,0.00,NULL),(4,'ativo','Skate','&#128690;','card-asset',150.00,2.20,'veiculo'),(5,'banco','Banco Digital','&#127974;','card-bank',0.00,0.00,NULL),(6,'ativo','Celular Usado','&#128241;','card-asset',200.00,3.00,'eletronico'),(7,'reves','Tela Quebrada','&#128296;','card-bad',0.00,0.00,NULL),(8,'ativo','Bicicleta','&#128690;','card-asset',250.00,2.50,'veiculo'),(9,'ativo','Relógio Smart','&#8986;','card-asset',180.00,2.90,'eletronico'),(10,'neutro','Descanso','&#9749;','card-neutral',0.00,0.00,NULL),(11,'ativo','Tablet','&#128223;','card-asset',280.00,3.10,'eletronico'),(12,'sorte','Mesada Extra','&#128176;','card-luck',0.00,0.00,NULL),(13,'ativo','Caixa de Som','&#128266;','card-asset',140.00,2.40,'eletronico'),(14,'ativo','Violão','&#127928;','card-asset',220.00,2.60,'lazer'),(15,'banco','Corretora','&#128200;','card-bank',0.00,0.00,NULL),(16,'ativo','Câmera','&#128247;','card-asset',300.00,3.20,'eletronico'),(17,'reves','Pneu Furado','&#128690;','card-bad',0.00,0.00,NULL),(18,'ativo','Drone Mini','&#128641;','card-asset',290.00,3.50,'eletronico'),(19,'ativo','Monitor','&#128421;','card-asset',260.00,2.70,'eletronico'),(20,'neutro','Estudos','&#128218;','card-neutral',0.00,0.00,NULL),(21,'ativo','Patinete Elét.','&#128692;','card-asset',450.00,3.20,'veiculo'),(22,'ativo','Notebook Gamer','&#128187;','card-asset',800.00,4.00,'eletronico'),(23,'sorte','Bolsa Estudos','&#127891;','card-luck',0.00,0.00,NULL),(24,'ativo','Cadeira Gamer','&#128186;','card-asset',500.00,2.80,'moveis'),(25,'banco','Consultoria','&#128188;','card-bank',0.00,0.00,NULL),(26,'ativo','Impressora 3D','&#128424;','card-asset',600.00,3.80,'eletronico'),(27,'reves','Material Escolar','&#127890;','card-bad',0.00,0.00,NULL),(28,'ativo','Moto Usada','&#128757;','card-asset',900.00,3.50,'veiculo'),(29,'ativo','Curso Online','&#128104;&#8205;&#128187;','card-asset',350.00,5.00,'educacao'),(30,'sorte','Freelance','&#128187;','card-luck',0.00,0.00,NULL),(31,'ativo','PC Workstation','&#128421;','card-asset',950.00,4.10,'eletronico'),(32,'ativo','Mesa Digital','&#9997;','card-asset',400.00,3.30,'eletronico'),(33,'reves','Manutenção PC','&#128295;','card-bad',0.00,0.00,NULL),(34,'ativo','Patins Pro','&#9976;','card-asset',320.00,2.50,'lazer'),(35,'banco','Investimentos','&#128202;','card-bank',0.00,0.00,NULL),(36,'ativo','Bateria Musical','&#129345;','card-asset',750.00,2.90,'lazer'),(37,'ativo','Smartphone Top','&#128241;','card-asset',1000.00,3.60,'eletronico'),(38,'sorte','Venda Online','&#128230;','card-luck',0.00,0.00,NULL),(39,'ativo','TV 4K','&#128250;','card-asset',850.00,2.60,'eletronico'),(40,'neutro','Networking','&#129309;','card-neutral',0.00,0.00,NULL),(41,'ativo','Carro Popular','&#128663;','card-asset',2500.00,3.00,'veiculo'),(42,'ativo','Máq. de Café','&#9749;','card-asset',1200.00,4.50,'negocio'),(43,'reves','Imposto Renda','&#128184;','card-bad',0.00,0.00,NULL),(44,'ativo','Site E-commerce','&#127760;','card-asset',1500.00,6.00,'negocio'),(45,'banco','Empréstimo','&#127974;','card-bank',0.00,0.00,NULL),(46,'ativo','Food Truck','&#128666;','card-asset',4000.00,5.50,'negocio'),(47,'ativo','Estúdio Foto','&#128248;','card-asset',3000.00,5.00,'negocio'),(48,'sorte','Investidor Anjo','&#128124;','card-luck',0.00,0.00,NULL),(49,'ativo','Moto Esportiva','&#127949;','card-asset',3500.00,3.20,'veiculo'),(50,'ativo','Trailer Lanche','&#127789;','card-asset',2800.00,5.20,'negocio'),(51,'reves','Multa Sanitária','&#128683;','card-bad',0.00,0.00,NULL),(52,'ativo','Servidor Web','&#128190;','card-asset',2000.00,4.80,'negocio'),(53,'ativo','Loja Roupas','&#128087;','card-asset',4500.00,5.10,'negocio'),(54,'neutro','Férias','&#127958;','card-neutral',0.00,0.00,NULL),(55,'banco','Aporte Mensal','&#128176;','card-bank',0.00,0.00,NULL),(56,'ativo','Carro SUV','&#128665;','card-asset',5000.00,2.80,'veiculo'),(57,'ativo','Barbearia','&#128136;','card-asset',3800.00,5.30,'negocio'),(58,'sorte','Viralizou','&#128640;','card-luck',0.00,0.00,NULL),(59,'ativo','Estúdio Tattoo','&#128394;','card-asset',3200.00,5.00,'negocio'),(60,'ativo','Academia','&#128170;','card-asset',6000.00,4.90,'negocio'),(61,'reves','Processo Trab.','&#9878;','card-bad',0.00,0.00,NULL),(62,'ativo','Quiosque','&#127978;','card-asset',4200.00,5.40,'negocio'),(63,'ativo','App Delivery','&#128241;','card-asset',2500.00,6.50,'negocio'),(64,'neutro','Reunião','&#128197;','card-neutral',0.00,0.00,NULL),(65,'banco','Gestão Fortuna','&#128142;','card-bank',0.00,0.00,NULL),(66,'ativo','Produtora Vídeo','&#127916;','card-asset',5500.00,5.20,'negocio'),(67,'ativo','Pet Shop','&#128021;','card-asset',4800.00,4.70,'negocio'),(68,'sorte','Fusão Empresa','&#129309;','card-luck',0.00,0.00,NULL),(69,'ativo','Consultório','&#129463;','card-asset',7000.00,4.50,'negocio'),(70,'neutro','Cartório','&#128221;','card-neutral',0.00,0.00,NULL),(71,'ativo','Terreno Lote','&#127794;','card-asset',8000.00,2.00,'imovel'),(72,'ativo','Kitnet','&#127970;','card-asset',15000.00,3.50,'imovel'),(73,'reves','Reforma Urgente','&#129521;','card-bad',0.00,0.00,NULL),(74,'ativo','Sala Comercial','&#127970;','card-asset',20000.00,4.00,'imovel'),(75,'banco','Leilão','&#128296;','card-bank',0.00,0.00,NULL),(76,'ativo','Apartamento','&#127993;','card-asset',35000.00,3.20,'imovel'),(77,'ativo','Sítio','&#128668;','card-asset',28000.00,3.00,'imovel'),(78,'sorte','Herança','&#9905;','card-luck',0.00,0.00,NULL),(79,'ativo','Casa Praia','&#127965;','card-asset',45000.00,2.50,'imovel'),(80,'ativo','Galpão Log.','&#127981;','card-asset',50000.00,4.20,'imovel'),(81,'neutro','Fiscalização','&#128203;','card-neutral',0.00,0.00,NULL),(82,'ativo','Loja Shopping','&#128717;','card-asset',55000.00,4.50,'imovel'),(83,'reves','Bolha Imob.','&#128201;','card-bad',0.00,0.00,NULL),(84,'ativo','Pousada','&#128716;','card-asset',60000.00,3.80,'negocio'),(85,'banco','Private Bank','&#127963;','card-bank',0.00,0.00,NULL),(86,'ativo','Cobertura','&#127749;','card-asset',80000.00,2.80,'imovel'),(87,'ativo','Estacionamento','&#127359;','card-asset',40000.00,5.00,'imovel'),(88,'sorte','Valorização','&#128200;','card-luck',0.00,0.00,NULL),(89,'ativo','Prédio Misto','&#127970;','card-asset',90000.00,3.50,'imovel'),(90,'neutro','Gala','&#129346;','card-neutral',0.00,0.00,NULL),(91,'ativo','Carro Luxo','&#127950;','card-asset',120000.00,1.50,'veiculo'),(92,'ativo','Iate','&#128741;','card-asset',250000.00,1.00,'veiculo'),(93,'reves','Crise Global','&#127757;','card-bad',0.00,0.00,NULL),(94,'ativo','Helicóptero','&#128641;','card-asset',180000.00,1.20,'veiculo'),(95,'banco','Offshore','&#127965;','card-bank',0.00,0.00,NULL),(96,'ativo','Jatinho','&#9992;','card-asset',500000.00,1.00,'veiculo'),(97,'ativo','Ilha Privada','&#127965;','card-asset',800000.00,0.80,'imovel'),(98,'sorte','IPO Sucesso','&#128276;','card-luck',0.00,0.00,NULL),(99,'ativo','Arranha-Céu','&#127970;','card-gold',1000000.00,2.00,'imovel');
/*!40000 ALTER TABLE `invest_board_config` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invest_events_config`
--

DROP TABLE IF EXISTS `invest_events_config`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `invest_events_config` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `type` enum('luck','setback') NOT NULL COMMENT 'luck = ganha dinheiro, setback = perde dinheiro',
  `description` varchar(255) NOT NULL COMMENT 'Texto exibido no modal',
  `amount_min` decimal(10,2) NOT NULL COMMENT 'Valor mínimo do evento',
  `amount_max` decimal(10,2) NOT NULL COMMENT 'Valor máximo (se diferente, sistema sorteia)',
  `probability_weight` tinyint(4) DEFAULT 10 COMMENT 'Peso estatístico (futuro uso)',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Pool de eventos aleatórios';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invest_events_config`
--

LOCK TABLES `invest_events_config` WRITE;
/*!40000 ALTER TABLE `invest_events_config` DISABLE KEYS */;
INSERT INTO `invest_events_config` VALUES (1,'luck','Você ganhou um bônus de produtividade!',50.00,50.00,10),(2,'luck','Seu investimento antigo rendeu dividendos!',20.00,80.00,10),(3,'luck','Recebeu cashback de uma compra anterior.',15.00,30.00,10),(4,'setback','Multa por atraso na entrega de trabalho.',30.00,30.00,10),(5,'setback','A tela do celular quebrou. Conserto necessário.',40.00,100.00,10),(6,'setback','Gasto impulsivo no shopping.',25.00,60.00,10);
/*!40000 ALTER TABLE `invest_events_config` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invest_funds_config`
--

DROP TABLE IF EXISTS `invest_funds_config`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `invest_funds_config` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(20) NOT NULL COMMENT 'Identificador usado no código (ex: renda_fixa)',
  `name` varchar(50) NOT NULL COMMENT 'Nome exibido ao jogador',
  `color_hex` varchar(7) DEFAULT '#000000' COMMENT 'Cor hexadecimal para gráficos',
  `min_yield_percent` decimal(5,2) NOT NULL COMMENT 'Rendimento mínimo semanal (%)',
  `max_yield_percent` decimal(5,2) NOT NULL COMMENT 'Rendimento máximo semanal (%)',
  `risk_level` enum('baixo','medio','alto') DEFAULT 'baixo' COMMENT 'Indicador visual de risco',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_fund_slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Regras dos fundos de investimento';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invest_funds_config`
--

LOCK TABLES `invest_funds_config` WRITE;
/*!40000 ALTER TABLE `invest_funds_config` DISABLE KEYS */;
INSERT INTO `invest_funds_config` VALUES (1,'renda_fixa','Renda Fixa (Selic)','#2196F3',0.80,0.80,'baixo'),(2,'multimercado','Multimercado','#9C27B0',1.20,1.20,'medio'),(3,'renda_variavel','Renda Variável (B3)','#F44336',-0.50,3.00,'alto'),(4,'cambial','Fundo Cambial','#FF9800',2.10,2.10,'medio');
/*!40000 ALTER TABLE `invest_funds_config` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invest_progress`
--

DROP TABLE IF EXISTS `invest_progress`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `invest_progress` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `session_id` bigint(20) unsigned NOT NULL,
  `event_type` varchar(50) NOT NULL COMMENT 'Tipo: dice_roll, buy, income, event_luck...',
  `description` text NOT NULL COMMENT 'Texto descritivo para o usuário',
  `week_number` smallint(5) unsigned NOT NULL,
  `balance_before` decimal(10,2) NOT NULL COMMENT 'Saldo antes da ação',
  `balance_after` decimal(10,2) NOT NULL COMMENT 'Saldo depois da ação',
  `amount_involved` decimal(10,2) DEFAULT 0.00 COMMENT 'Valor transacionado',
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Dados extras (ex: resultado dos dados, ID do ativo)' CHECK (json_valid(`meta`)),
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_invest_progress_session` (`session_id`),
  CONSTRAINT `fk_invest_progress_session` FOREIGN KEY (`session_id`) REFERENCES `invest_sessions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Log de transações e eventos do jogo';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invest_progress`
--

LOCK TABLES `invest_progress` WRITE;
/*!40000 ALTER TABLE `invest_progress` DISABLE KEYS */;
INSERT INTO `invest_progress` VALUES (1,1,'dice_roll','Rolou dados: 2 + 6 = 8',1,710.00,705.00,5.00,'{\"dice1\":2,\"dice2\":6,\"move\":8}','2025-12-03 18:52:11'),(2,1,'dice_roll','Rolou dados: 6 + 5 = 11',1,705.00,700.00,5.00,'{\"dice1\":6,\"dice2\":5,\"move\":11}','2025-12-03 18:52:30'),(3,1,'buy_asset','Comprou Fones Ouvido',1,700.00,640.00,60.00,NULL,'2025-12-03 18:52:38'),(4,1,'invest_fund','Investiu D$ 200',1,640.00,440.00,200.00,'{\"allocation\":{\"rendaFixa\":\"0\",\"multimercado\":\"50\",\"rendaVariavel\":\"0\",\"cambial\":\"50\"}}','2025-12-03 18:53:29'),(5,1,'dice_roll','Rolou dados: 4 + 6 = 10',1,440.00,435.00,5.00,'{\"dice1\":4,\"dice2\":6,\"move\":10}','2025-12-03 18:58:01'),(6,1,'dice_roll','Rolou dados: 2 + 2 = 4',1,435.00,430.00,5.00,'{\"dice1\":2,\"dice2\":2,\"move\":4}','2025-12-03 19:01:15'),(7,1,'dice_roll','Rolou dados: 6 + 2 = 8',1,430.00,425.00,5.00,'{\"dice1\":6,\"dice2\":2,\"move\":8}','2025-12-03 19:16:19'),(8,1,'dice_roll','Rolou dados: 6 + 6 = 12',1,425.00,420.00,5.00,'{\"dice1\":6,\"dice2\":6,\"move\":12}','2025-12-03 19:16:31'),(9,1,'dice_roll','Rolou dados: 6 + 3 = 9',1,420.00,415.00,5.00,'{\"dice1\":6,\"dice2\":3,\"move\":9}','2025-12-03 19:16:43'),(10,1,'dice_roll','Rolou dados: 5 + 4 = 9',1,415.00,410.00,5.00,'{\"dice1\":5,\"dice2\":4,\"move\":9}','2025-12-03 19:16:59'),(11,1,'setback_event','Gasto impulsivo no shopping.',1,410.00,377.00,33.00,NULL,'2025-12-03 19:16:59'),(12,1,'dice_roll','Rolou dados: 3 + 6 = 9',1,377.00,372.00,5.00,'{\"dice1\":3,\"dice2\":6,\"move\":9}','2025-12-03 19:17:09'),(13,1,'luck_event','Seu investimento antigo rendeu dividendos!',1,372.00,397.00,25.00,NULL,'2025-12-03 19:17:09'),(14,1,'week_advance','Atualização Diária (Cron Teste). Rendimentos: D$ 4.80',2,397.00,397.00,NULL,'{\"source\":\"cron_test\"}','2025-12-03 19:24:48'),(15,1,'collect_income','Coletou D$ 4.80',2,397.00,401.80,4.80,NULL,'2025-12-03 19:25:05'),(16,1,'week_advance','Rendimento Diário (Semanas 3). Gerado: D$ 4.80',3,401.80,401.80,NULL,'{\"source\":\"cron_daily\",\"breakdown\":{\"fund\":3.3,\"asset\":1.5}}','2025-12-03 19:28:23'),(17,1,'collect_income','Coletou D$ 8.10',3,401.80,409.90,8.10,NULL,'2025-12-03 19:28:40'),(18,1,'week_advance','Rendimento Diário (Semanas 4). Gerado: D$ 4.80',4,409.90,409.90,NULL,'{\"source\":\"cron_daily\",\"breakdown\":{\"fund\":3.3,\"asset\":1.5}}','2025-12-03 19:28:53'),(19,1,'collect_income','Coletou D$ 4.80',4,409.90,414.70,4.80,NULL,'2025-12-03 19:29:02'),(20,1,'dice_roll','Rolou dados: 5 + 3 = 8',4,414.70,409.70,5.00,'{\"dice1\":5,\"dice2\":3,\"move\":8}','2025-12-03 19:29:15'),(21,1,'dice_roll','Rolou dados: 6 + 6 = 12',4,409.70,404.70,5.00,'{\"dice1\":6,\"dice2\":6,\"move\":12}','2025-12-03 19:29:24'),(22,1,'week_advance','Rendimento Diário (Semanas 5). Gerado: D$ 4.80',5,404.70,404.70,NULL,'{\"source\":\"cron_daily\",\"breakdown\":{\"fund\":3.3,\"asset\":1.5}}','2025-12-03 19:35:19'),(23,1,'dice_roll','Rolou dados: 6 + 3 = 9',5,404.70,399.70,5.00,'{\"dice1\":6,\"dice2\":3,\"move\":9}','2025-12-03 19:35:38'),(24,1,'setback_event','Gasto impulsivo no shopping.',5,399.70,370.70,29.00,NULL,'2025-12-03 19:35:38'),(25,1,'dice_roll','Rolou dados: 2 + 3 = 5',5,370.70,365.70,5.00,'{\"dice1\":2,\"dice2\":3,\"move\":5}','2025-12-03 19:35:47'),(26,1,'dice_roll','Rolou dados: 2 + 2 = 4',5,365.70,360.70,5.00,'{\"dice1\":2,\"dice2\":2,\"move\":4}','2025-12-03 19:35:53'),(27,1,'week_advance','Rendimento Diário (Semanas 7). Gerado: D$ 4.80',7,360.70,360.70,NULL,'{\"source\":\"cron_daily\",\"breakdown\":{\"fund\":3.3,\"asset\":1.5}}','2025-12-03 19:45:52'),(28,1,'dice_roll','Rolou dados: 1 + 5 = 6',7,360.70,355.70,5.00,'{\"dice1\":1,\"dice2\":5,\"move\":6}','2025-12-03 19:54:33'),(29,1,'buy_asset','Comprou Violão',7,355.70,135.70,220.00,NULL,'2025-12-03 19:54:41'),(30,1,'collect_income','Coletou D$ 12.91',7,135.70,148.61,12.91,NULL,'2025-12-03 19:54:49'),(31,1,'week_advance','Rendimento Diário (Semanas 8). Gerado: D$ 10.52',8,148.61,148.61,NULL,'{\"source\":\"cron_daily\",\"breakdown\":{\"fund\":3.3,\"asset\":7.22}}','2025-12-03 19:54:56'),(32,1,'collect_income','Coletou D$ 10.52',8,148.61,159.13,10.52,NULL,'2025-12-03 19:55:07'),(33,1,'week_advance','Rendimento Diário (Semanas 9). Gerado: D$ 10.52',9,159.13,159.13,NULL,'{\"source\":\"cron_daily\",\"breakdown\":{\"fund\":3.3,\"asset\":7.22}}','2025-12-03 19:55:16'),(34,1,'collect_income','Coletou D$ 10.52',9,159.13,169.65,10.52,NULL,'2025-12-03 19:55:52'),(35,1,'week_advance','Rendimento Diário (Semanas 10). Gerado: D$ 10.52',10,169.65,169.65,NULL,'{\"source\":\"cron_daily\",\"breakdown\":{\"fund\":3.3,\"asset\":7.22}}','2025-12-03 19:55:56'),(36,1,'collect_income','Coletou D$ 10.52',10,169.65,180.17,10.52,NULL,'2025-12-03 19:56:06'),(37,1,'invest_fund','Investiu D$ 60',10,180.17,120.17,60.00,'{\"allocation\":{\"rendaFixa\":\"0\",\"multimercado\":\"0\",\"rendaVariavel\":\"0\",\"cambial\":\"100\"}}','2025-12-03 19:56:20'),(38,1,'week_advance','Rendimento Diário (Semanas 11). Gerado: D$ 11.78',11,120.17,120.17,NULL,'{\"source\":\"cron_daily\",\"breakdown\":{\"fund\":4.5600000000000005,\"asset\":7.22}}','2025-12-03 19:56:42'),(39,1,'fund_withdraw','Resgatou D$ 260',11,120.17,380.17,260.00,NULL,'2025-12-03 19:57:11'),(40,1,'collect_income','Coletou D$ 11.78',11,380.17,391.95,11.78,NULL,'2025-12-03 19:57:26'),(41,1,'invest_fund','Investiu D$ 150',11,391.95,241.95,150.00,'{\"allocation\":{\"rendaFixa\":\"0\",\"multimercado\":\"0\",\"rendaVariavel\":\"50\",\"cambial\":\"50\"}}','2025-12-09 11:28:44'),(42,1,'dice_roll','Rolou dados: 2 + 3 = 5',11,241.95,236.95,5.00,'{\"dice1\":2,\"dice2\":3,\"move\":5}','2025-12-09 11:29:06'),(43,1,'dice_roll','Rolou dados: 2 + 4 = 6',11,236.95,231.95,5.00,'{\"dice1\":2,\"dice2\":4,\"move\":6}','2025-12-09 11:29:25'),(44,1,'dice_roll','Rolou dados: 5 + 6 = 11',11,231.95,226.95,5.00,'{\"dice1\":5,\"dice2\":6,\"move\":11}','2025-12-09 11:29:38'),(45,1,'dice_roll','Rolou dados: 5 + 1 = 6',11,226.95,221.95,5.00,'{\"dice1\":5,\"dice2\":1,\"move\":6}','2025-12-09 11:29:50'),(46,1,'setback_event','Multa por atraso na entrega de trabalho.',11,221.95,191.95,30.00,NULL,'2025-12-09 11:29:50'),(47,1,'dice_roll','Rolou dados: 1 + 6 = 7',11,191.95,186.95,5.00,'{\"dice1\":1,\"dice2\":6,\"move\":7}','2026-01-21 09:08:57'),(48,1,'luck_event','Você ganhou um bônus de produtividade!',11,186.95,236.95,50.00,NULL,'2026-01-21 09:08:57'),(49,1,'admin_credit','Crédito administrativo: Bonus',11,236.95,436.95,200.00,'{\"admin_id\":75,\"reason\":\"Bonus\"}','2026-01-26 10:33:41'),(50,1,'admin_credit','Crédito administrativo: ',11,936.95,1036.95,100.00,'{\"admin_id\":75,\"reason\":\"\"}','2026-01-26 10:55:23'),(51,1,'admin_credit','Crédito administrativo: ',11,1036.95,1136.95,100.00,'{\"admin_id\":75,\"reason\":\"\"}','2026-01-26 10:55:38'),(52,1,'admin_credit','Crédito administrativo: ',11,1136.95,1156.95,20.00,'{\"admin_id\":75,\"reason\":\"\"}','2026-01-26 10:55:50'),(53,1,'admin_credit','Crédito administrativo: ',11,1156.95,1176.95,20.00,'{\"admin_id\":75,\"reason\":\"\"}','2026-01-26 10:56:10'),(54,1,'admin_debit','Débito administrativo: ',11,1176.95,976.95,200.00,'{\"admin_id\":75,\"reason\":\"\"}','2026-01-26 10:56:29'),(55,1,'admin_add_asset','Ativo adicionado administrativamente: App Delivery',11,976.95,976.95,2500.00,'{\"admin_id\":75,\"asset_name\":\"App Delivery\"}','2026-01-26 11:01:53'),(56,1,'admin_update_investments','Investimentos atualizados administrativamente',11,976.95,976.95,1000.00,'{\"admin_id\":75,\"old_total\":150,\"new_total\":1150,\"renda_fixa\":1000,\"multimercado\":0,\"renda_variavel\":75,\"cambial\":75}','2026-01-26 11:03:16'),(57,1,'admin_update_investments','Investimentos atualizados administrativamente',11,976.95,976.95,800.00,'{\"admin_id\":75,\"old_total\":1150,\"new_total\":350,\"renda_fixa\":200,\"multimercado\":0,\"renda_variavel\":75,\"cambial\":75}','2026-01-26 11:03:38');
/*!40000 ALTER TABLE `invest_progress` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invest_sessions`
--

DROP TABLE IF EXISTS `invest_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `invest_sessions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint(20) unsigned NOT NULL COMMENT 'FK para tabela students (não incluída neste script)',
  `current_position` tinyint(3) unsigned DEFAULT 0 COMMENT 'Em qual casa (0-99) o peão está',
  `current_week` smallint(5) unsigned DEFAULT 1 COMMENT 'Contador de semanas (turnos)',
  `balance_ds` decimal(10,2) DEFAULT 0.00 COMMENT 'Dinheiro livre (Caixa)',
  `investment_renda_fixa` decimal(10,2) DEFAULT 0.00 COMMENT 'Valor investido no Fundo 1',
  `investment_multimercado` decimal(10,2) DEFAULT 0.00 COMMENT 'Valor investido no Fundo 2',
  `investment_renda_variavel` decimal(10,2) DEFAULT 0.00 COMMENT 'Valor investido no Fundo 3',
  `investment_cambial` decimal(10,2) DEFAULT 0.00 COMMENT 'Valor investido no Fundo 4',
  `investment_total` decimal(10,2) DEFAULT 0.00 COMMENT 'Soma total investida (cache)',
  `pending_income` decimal(10,2) DEFAULT 0.00 COMMENT 'Lucro acumulado esperando coleta',
  `total_earned` decimal(10,2) DEFAULT 0.00 COMMENT 'Estatística: total ganho na história',
  `is_active` tinyint(1) DEFAULT 1 COMMENT '1 = Sessão atual, 0 = Histórico',
  `game_state` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'JSON de backup para dados extras' CHECK (json_valid(`game_state`)),
  `last_played_at` datetime DEFAULT current_timestamp(),
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_invest_student_active` (`student_id`,`is_active`),
  CONSTRAINT `fk_invest_sessions_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Sessões de jogo ativas e passadas';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invest_sessions`
--

LOCK TABLES `invest_sessions` WRITE;
/*!40000 ALTER TABLE `invest_sessions` DISABLE KEYS */;
INSERT INTO `invest_sessions` VALUES (1,23,NULL,11,976.95,200.00,NULL,75.00,75.00,350.00,NULL,73.95,1,'{\"board_map\":[null,90,88,80,50,67,15,62,77,37,21,39,52,40,17,23,36,84,68,60]}','2026-01-21 09:08:57','2025-12-03 18:31:26','2026-01-26 11:03:38');
/*!40000 ALTER TABLE `invest_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invest_settings`
--

DROP TABLE IF EXISTS `invest_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `invest_settings` (
  `setting_key` varchar(50) NOT NULL COMMENT 'Chave única da configuração',
  `setting_value` text NOT NULL COMMENT 'Valor da configuração',
  `description` varchar(100) DEFAULT NULL COMMENT 'Descrição para o painel administrativo',
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Configurações gerais do jogo';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invest_settings`
--

LOCK TABLES `invest_settings` WRITE;
/*!40000 ALTER TABLE `invest_settings` DISABLE KEYS */;
INSERT INTO `invest_settings` VALUES ('dice_cost','5.00','Custo em D$ para jogar os dados a cada rodada'),('game_active','1','Flag global: 1 = Jogo Ativo, 0 = Em Manutenção'),('initial_balance','500.00','Saldo inicial concedido ao estudante na 1ª semana'),('max_weeks','52','Limite sugerido de semanas (opcional)');
/*!40000 ALTER TABLE `invest_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lesson_completions`
--

DROP TABLE IF EXISTS `lesson_completions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lesson_completions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint(20) unsigned NOT NULL,
  `lesson_id` bigint(20) unsigned NOT NULL,
  `completed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_lc_student_lesson` (`student_id`,`lesson_id`),
  KEY `idx_lc_student` (`student_id`),
  KEY `idx_lc_lesson` (`lesson_id`),
  CONSTRAINT `fk_lc_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_lc_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lesson_completions`
--

LOCK TABLES `lesson_completions` WRITE;
/*!40000 ALTER TABLE `lesson_completions` DISABLE KEYS */;
INSERT INTO `lesson_completions` VALUES (4,23,32,'2025-10-20 12:08:40'),(5,23,33,'2025-10-20 12:08:40'),(27,23,34,'2025-10-20 18:06:19'),(30,23,29,'2025-10-21 19:09:56'),(31,23,30,'2025-10-21 19:37:03'),(32,23,31,'2025-10-21 20:02:43'),(33,23,28,'2025-10-21 20:08:13'),(34,23,37,'2025-10-29 14:27:57'),(36,23,24,'2025-11-20 12:24:52'),(37,23,25,'2025-11-20 12:28:33'),(38,23,26,'2025-11-20 12:33:36'),(39,23,27,'2025-11-20 12:35:35');
/*!40000 ALTER TABLE `lesson_completions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lessons`
--

DROP TABLE IF EXISTS `lessons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lessons` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `module_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `video_url` varchar(2048) DEFAULT NULL,
  `pdf_url` varchar(2048) DEFAULT NULL,
  `ord` int(10) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `reward` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_lessons_module_ord` (`module_id`,`ord`),
  KEY `idx_lessons_module_ord` (`module_id`,`ord`),
  KEY `idx_lessons_module` (`module_id`),
  CONSTRAINT `fk_lessons_module` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lessons`
--

LOCK TABLES `lessons` WRITE;
/*!40000 ALTER TABLE `lessons` DISABLE KEYS */;
INSERT INTO `lessons` VALUES (24,2,'Introdução ao Consumo Consciente',NULL,'https://player.vimeo.com/video/1136105512',NULL,0,'introducao-consumo',NULL,'2025-09-25 13:26:00','2025-11-20 11:22:51',NULL),(25,2,'Necessidades Básicas x Desejos Supérfluos',NULL,'https://player.vimeo.com/video/1136105512','https://meusite.com/pdfs/necessidades_desejos.pdf',1,'s1',NULL,'2025-09-25 13:26:00','2025-11-20 12:26:27',NULL),(26,2,'Publicidade e Influência no Consumo',NULL,'https://player.vimeo.com/video/1136105512',NULL,2,'s2',NULL,'2025-09-25 13:26:00','2025-11-20 12:31:27',NULL),(27,2,'Consumo Sustentável no Dia a Dia',NULL,'https://player.vimeo.com/video/1136105512','https://meusite.com/pdfs/consumo_sustentavel.pdf',3,'s3',NULL,'2025-09-25 13:26:00','2025-11-20 12:31:27',NULL),(28,3,'O que é uma Mesada',NULL,'https://player.vimeo.com/video/1128237603',NULL,5,'o-que-e-uma-mesada','60','2025-09-25 13:26:00','2025-10-21 20:07:00',NULL),(29,3,'Planejamento de Gastos da Mesada',NULL,'https://player.vimeo.com/video/1128237603','https://meusite.com/pdfs/planejamento_mesada.pdf',1,'planejamento-de-gastos-da-mesada','50','2025-09-25 13:26:00','2025-10-21 18:43:36',NULL),(30,3,'Metas de Curto e Longo Prazo do CG',NULL,'https://player.vimeo.com/video/1128237603','https://meusite.com/pdfs/metas.pdf',2,'metas-de-curto-e-longo-prazo-do-cg','80','2025-09-25 13:26:00','2025-10-27 19:31:49',NULL),(31,3,'Orçamento Familiar Simples',NULL,'https://player.vimeo.com/video/1128237603',NULL,3,'orcamento-familiar-simples','125','2025-09-25 13:26:00','2025-10-21 20:01:27',NULL),(32,4,'Introdução à Poupança','Aprenda o conceito básico de poupança, entenda como ela funciona e por que é o primeiro passo para construir uma vida financeira mais segura. Nesta aula, você vai descobrir como começar a guardar dinheiro, mesmo com pouco, e quais hábitos podem ajudar a c','https://player.vimeo.com/video/1128237603',NULL,1,'introducao-a-poupanca','150','2025-09-25 13:26:00','2025-10-20 12:44:15',NULL),(33,4,'Juros Simples na Prática','Descubra como calcular e aplicar os juros simples no seu dia a dia. Com exemplos práticos e linguagem clara, esta aula mostra como o dinheiro guardado pode crescer ao longo do tempo e como os juros influenciam diretamente seus ganhos e decisões financeira','https://player.vimeo.com/video/1128237603','https://meusite.com/pdfs/juros_simples.pdf',2,'juros-simples-na-pratica','200','2025-09-25 13:26:00','2025-10-20 13:00:34',NULL),(34,4,'Importância de Guardar Dinheiro','Compreenda por que guardar dinheiro é essencial para alcançar estabilidade e liberdade financeira. Você vai entender como criar uma reserva para emergências, planejar metas futuras e evitar dívidas, construindo um futuro mais tranquilo e independente.','https://player.vimeo.com/video/1128237603',NULL,3,'importancia-de-guardar-dinheiro','125','2025-09-25 13:26:00','2025-10-20 14:01:39',NULL),(37,10,'Dinheiro também é coisa de criança!','Nesta aula, os alunos vão entender que o dinheiro também é coisa de criança! De forma divertida, aprenderão por que é importante cuidar do dinheiro desde cedo e como o Beabado Din Din ajuda a criar hábitos financeiros inteligentes para o futuro.','https://player.vimeo.com/video/1131698115',NULL,1,'dinheiro-tambem-e-coisa-de-crianca','150','2025-10-29 14:20:48','2025-10-29 14:25:54',NULL),(40,13,'Aual Testessss','Essa é só uma aula para testar o cadastro','https://player.vimeo.com/video/1128237603',NULL,3,'aual-testessss','120','2025-11-05 12:00:27','2025-11-05 12:00:38',NULL);
/*!40000 ALTER TABLE `lessons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `licenses`
--

DROP TABLE IF EXISTS `licenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `licenses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint(20) unsigned NOT NULL,
  `plan_id` int(10) unsigned NOT NULL,
  `expires_at` date DEFAULT NULL,
  `start_at` date NOT NULL,
  `status` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_licenses_school` (`school_id`),
  KEY `idx_licenses_plan` (`plan_id`),
  KEY `idx_licenses_expires` (`expires_at`),
  CONSTRAINT `fk_licenses_plan` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_licenses_school` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `licenses`
--

LOCK TABLES `licenses` WRITE;
/*!40000 ALTER TABLE `licenses` DISABLE KEYS */;
INSERT INTO `licenses` VALUES (1,1,3,NULL,'2025-09-19','active','2025-09-19 23:12:37','2025-10-27 19:27:54'),(3,2,1,NULL,'2025-09-20','active','2025-09-20 13:35:34','2025-10-09 14:15:25'),(8,10,20,NULL,'2025-11-05','active','2025-11-05 11:53:25','2025-11-05 11:53:25');
/*!40000 ALTER TABLE `licenses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mission_completions`
--

DROP TABLE IF EXISTS `mission_completions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mission_completions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `mission_id` bigint(20) unsigned NOT NULL,
  `student_id` bigint(20) unsigned NOT NULL,
  `completed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_mission_completion` (`mission_id`,`student_id`),
  KEY `idx_mission_completions_student` (`student_id`),
  CONSTRAINT `fk_mission_completions_mission` FOREIGN KEY (`mission_id`) REFERENCES `missions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_mission_completions_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mission_completions`
--

LOCK TABLES `mission_completions` WRITE;
/*!40000 ALTER TABLE `mission_completions` DISABLE KEYS */;
INSERT INTO `mission_completions` VALUES (1,1,1,'2025-08-26 02:54:40'),(2,2,2,'2025-08-26 02:54:40');
/*!40000 ALTER TABLE `mission_completions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `missions`
--

DROP TABLE IF EXISTS `missions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `missions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint(20) unsigned NOT NULL,
  `weekly` tinyint(1) NOT NULL DEFAULT 0,
  `title` varchar(255) NOT NULL,
  `rules` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`rules`)),
  `reward_ds` decimal(12,2) unsigned NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_missions_school` (`school_id`),
  CONSTRAINT `fk_missions_school` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `CONSTRAINT_1` CHECK (`reward_ds` >= 0),
  CONSTRAINT `CONSTRAINT_2` CHECK (json_valid(`rules`))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `missions`
--

LOCK TABLES `missions` WRITE;
/*!40000 ALTER TABLE `missions` DISABLE KEYS */;
INSERT INTO `missions` VALUES (1,1,1,'Semana da Economia','{\"complete_lessons\":2}',15.00,'2025-08-26 02:54:40','2025-08-26 02:54:40'),(2,1,0,'Feira do Cofrinho','{\"bring_coin_saving\":true}',25.00,'2025-08-26 02:54:40','2025-08-26 02:54:40');
/*!40000 ALTER TABLE `missions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `modules`
--

DROP TABLE IF EXISTS `modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `modules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `track_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `ordination` int(11) NOT NULL DEFAULT 0,
  `slug` varchar(255) DEFAULT NULL,
  `reward` varchar(45) DEFAULT NULL,
  `bncc_objectives` longtext DEFAULT NULL,
  `status` varchar(45) DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `modules`
--

LOCK TABLES `modules` WRITE;
/*!40000 ALTER TABLE `modules` DISABLE KEYS */;
INSERT INTO `modules` VALUES (2,1,'Consumo Consciente: Necessidades x Desejos',3,'consumo-consciente-necessidades-x-desejos','100','EF02MA06,EF03MA07,EF03LP05','active','2025-09-25 12:24:56','2025-10-15 14:58:03',NULL),(3,1,'Mesada, Orçamento e Metas',2,'mesada-orcamento-e-metas','280','EF03MA09,EF04MA06,EF04LP02','active','2025-09-25 12:24:56','2025-10-15 14:57:57',NULL),(4,1,'Poupança e Juros Simples (Noções)',1,'poupanca-e-juros-simples-nocoes','300','EF04MA07,EF05MA06,EF05LP03','active','2025-09-25 12:24:56','2025-10-15 14:57:51',NULL),(10,1,'Modulo 1 - Introdução',1,'modulo-1-introducao','500',NULL,'active','2025-10-29 14:06:23','2025-10-29 14:21:48',NULL),(13,1,'Modulo teste',5,'modulo-teste','542',NULL,'active','2025-11-05 11:59:58','2025-11-05 11:59:58',NULL);
/*!40000 ALTER TABLE `modules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `news`
--

DROP TABLE IF EXISTS `news`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `news` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `school_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `audience` enum('all','responsavel','aluno','gestor_escola') NOT NULL DEFAULT 'all',
  `path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_news_audience_time` (`audience`,`starts_at`,`ends_at`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `news`
--

LOCK TABLES `news` WRITE;
/*!40000 ALTER TABLE `news` DISABLE KEYS */;
INSERT INTO `news` VALUES (1,1,'Semana da Educação Financeira','Eventos especiais durante a semana.','2025-08-26 02:54:40','2025-09-02 02:54:40','all',NULL,'2025-08-26 02:54:40'),(4,1,'Bem-vindos ao novo ano letivo 2025!','É com grande alegria que iniciamos mais um ano letivo. Desejamos a todos os alunos, responsáveis e colaboradores um ano repleto de aprendizado e conquistas. Contamos com a parceria de todos para garantir o sucesso educacional de nossas crianças.','2025-01-15 11:00:00',NULL,'all',NULL,'2025-10-07 14:48:13'),(5,1,'Calendário escolar 2025 já está disponível','O calendário escolar do ano de 2025 já está disponível para consulta. Confira as datas de provas, feriados, recesso e eventos importantes. Planeje-se com antecedência para não perder nenhuma atividade.','2025-01-20 13:00:00','2025-03-01 02:59:59','all',NULL,'2025-10-07 14:48:13'),(6,1,'Horário de funcionamento da secretaria','Informamos que a secretaria escolar funciona de segunda a sexta-feira, das 8h às 17h. Durante o horário de almoço (12h às 13h) permanecemos fechados. Para atendimento, solicite agendamento prévio.',NULL,NULL,'all',NULL,'2025-10-07 14:48:13'),(7,1,'Uniforme escolar é obrigatório','Lembramos a todos que o uso do uniforme escolar é obrigatório. O uniforme completo deve ser utilizado diariamente. Em caso de dúvidas sobre a aquisição, procure a secretaria.','2025-02-01 03:00:00',NULL,'all',NULL,'2025-10-07 14:48:13'),(8,1,'Campanha de vacinação na escola','Nos dias 10 e 11 de março, nossa escola receberá uma equipe da secretaria de saúde para atualização da caderneta de vacinação dos alunos. A participação é voluntária, mas altamente recomendada.','2025-03-01 11:00:00','2025-03-11 21:00:00','all',NULL,'2025-10-07 14:48:13'),(9,1,'Feira de Ciências 2025','Está aberta a inscrição para a Feira de Ciências 2025! Os alunos interessados devem procurar seus professores para inscrever seus projetos até o dia 20 de abril. Venha mostrar seu talento científico!','2025-03-15 11:00:00','2025-04-21 02:59:59','all',NULL,'2025-10-07 14:48:13'),(10,1,'Semana do Meio Ambiente','Entre os dias 3 e 7 de junho teremos atividades especiais relacionadas ao meio ambiente. Haverá oficinas de reciclagem, plantio de árvores e palestras sobre sustentabilidade. Participem!','2025-05-15 11:00:00','2025-06-07 21:00:00','all',NULL,'2025-10-07 14:48:13'),(11,1,'Festa Junina 2025 - Save the date!','Já pode anotar na agenda: nossa tradicional Festa Junina será no dia 28 de junho! Em breve divulgaremos mais detalhes sobre a programação e como participar. Não percam!','2025-05-20 13:00:00','2025-06-29 02:59:59','all',NULL,'2025-10-07 14:48:13'),(12,1,'Biblioteca amplia horário de atendimento','A partir de março, nossa biblioteca estará aberta também aos sábados, das 9h às 13h. Aproveitem para estudar e fazer empréstimos de livros. A leitura transforma!','2025-02-25 11:00:00',NULL,'all',NULL,'2025-10-07 14:48:13'),(13,1,'Atenção: recesso escolar em abril','Informamos que teremos recesso escolar entre os dias 17 e 21 de abril. As aulas retornam normalmente no dia 22 de abril. Aproveitem o descanso!','2025-04-01 11:00:00','2025-04-22 02:59:59','all',NULL,'2025-10-07 14:48:13'),(14,1,'Reunião de pais e responsáveis - 1º bimestre','Convocamos todos os pais e responsáveis para a reunião do 1º bimestre, que acontecerá no dia 15 de março, às 19h. Será apresentado o desempenho dos alunos e planejamento pedagógico. Contamos com a presença de todos!','2025-03-01 11:00:00','2025-03-16 00:00:00','responsavel',NULL,'2025-10-07 14:48:13'),(15,1,'Portal do responsável: acompanhe o desempenho do seu filho','Já conhece o portal do responsável? Por meio dele você pode acompanhar notas, frequência e comunicados da escola em tempo real. Acesse e fique por dentro de tudo!','2025-02-10 11:00:00',NULL,'responsavel',NULL,'2025-10-07 14:48:13'),(16,1,'Autorização para passeio ao museu','Solicitamos que os responsáveis dos alunos do 5º ano autorizem o passeio pedagógico ao Museu de História Natural, previsto para o dia 25 de abril. A autorização deve ser entregue até 15 de abril.','2025-04-01 11:00:00','2025-04-15 21:00:00','responsavel',NULL,'2025-10-07 14:48:13'),(17,1,'Vencimento da mensalidade escolar','Lembramos que o vencimento da mensalidade escolar é todo dia 10. Mantenha seus pagamentos em dia para evitar transtornos. Em caso de dúvidas, procure o setor financeiro.',NULL,NULL,'responsavel',NULL,'2025-10-07 14:48:13'),(18,1,'Atualização de dados cadastrais','Pedimos que todos os responsáveis atualizem os dados cadastrais de seus filhos junto à secretaria. É importante manter telefones, endereços e informações médicas sempre atualizadas.','2025-02-15 11:00:00','2025-03-31 21:00:00','responsavel',NULL,'2025-10-07 14:48:13'),(19,1,'Lista de material escolar - 2º semestre','Já está disponível a lista de material escolar para o 2º semestre. Os materiais devem ser entregues na primeira semana de agosto. Consulte a lista no portal ou retire uma cópia na secretaria.','2025-07-01 11:00:00','2025-08-07 21:00:00','responsavel',NULL,'2025-10-07 14:48:13'),(20,1,'Horário de atendimento individual com professores','Os professores estarão disponíveis para atendimento individual todas as quartas-feiras, das 17h às 18h. Agende com antecedência através da coordenação pedagógica.','2025-02-20 11:00:00',NULL,'responsavel',NULL,'2025-10-07 14:48:13'),(21,1,'Projeto \"Família na Escola\"','Convidamos os responsáveis a participarem do projeto \"Família na Escola\", onde você pode passar um período na sala de aula com seu filho. Inscrições abertas na coordenação.','2025-03-10 11:00:00','2025-06-30 21:00:00','responsavel',NULL,'2025-10-07 14:48:13'),(22,1,'Alimentação escolar: cardápio mensal','O cardápio da alimentação escolar do mês está disponível no mural e no portal. Caso seu filho tenha alguma restrição alimentar, informe imediatamente a coordenação.',NULL,NULL,'responsavel',NULL,'2025-10-07 14:48:13'),(23,1,'Atraso na entrada: procedimentos','Lembramos que alunos que chegarem após o horário de entrada (7h30) devem ser acompanhados pelos responsáveis até a secretaria para justificar o atraso. Pontualidade é importante!','2025-02-01 11:00:00',NULL,'responsavel',NULL,'2025-10-07 14:48:13'),(24,1,'Olimpíada Brasileira de Matemática - Inscrições abertas!','Atenção, estudantes! Estão abertas as inscrições para a Olimpíada Brasileira de Matemática. Desafie seus conhecimentos e represente nossa escola. Procure seu professor de matemática!','2025-03-01 11:00:00','2025-04-16 02:59:59','aluno',NULL,'2025-10-07 14:48:13'),(25,1,'Gincana cultural: participe!','Nos dias 20 e 21 de maio teremos nossa tradicional gincana cultural. Serão provas de conhecimentos gerais, esportes e artes. Formem suas equipes e divirtam-se aprendendo!','2025-04-15 11:00:00','2025-05-21 21:00:00','aluno',NULL,'2025-10-07 14:48:13'),(26,1,'Clube de leitura: novos livros chegaram!','A biblioteca acaba de receber novos títulos incríveis! Passem lá para conhecer e fazer empréstimos. Lembre-se: cada empréstimo dura 15 dias.','2025-02-25 11:00:00',NULL,'aluno',NULL,'2025-10-07 14:48:13'),(27,1,'Campeonato interclasses de futsal','Começa na próxima semana o campeonato interclasses de futsal! As turmas já estão inscritas. Torçam e participem! Os jogos serão sempre nas quartas e sextas, no horário do intervalo.','2025-03-20 11:00:00','2025-04-30 21:00:00','aluno',NULL,'2025-10-07 14:48:13'),(28,1,'Semana de provas do 1º bimestre','A semana de provas do 1º bimestre será de 10 a 14 de março. Organizem seus estudos e revisem os conteúdos. Bom estudo a todos!','2025-03-01 11:00:00','2025-03-14 21:00:00','aluno',NULL,'2025-10-07 14:48:13'),(29,1,'Aula de campo no zoológico','Os alunos do 4º ano terão uma aula de campo no zoológico municipal no dia 18 de abril. Não esqueçam de trazer lanche, água e usar roupas confortáveis. Será uma experiência incrível!','2025-04-10 11:00:00','2025-04-18 21:00:00','aluno',NULL,'2025-10-07 14:48:13'),(30,1,'Regras de uso do laboratório de informática','Lembramos a todos que o laboratório de informática deve ser usado com responsabilidade. É proibido acessar sites inadequados, instalar programas ou alterar configurações. Respeitem as regras!',NULL,NULL,'aluno',NULL,'2025-10-07 14:48:13'),(31,1,'Resultado do concurso de redação','Parabéns a todos que participaram do concurso de redação! Os vencedores serão divulgados no dia 20 de março, durante o intervalo. Fiquem atentos!','2025-03-15 11:00:00','2025-03-20 18:00:00','aluno',NULL,'2025-10-07 14:48:13'),(32,1,'Dica de estudo: mapas mentais','Você sabia que fazer mapas mentais ajuda muito nos estudos? Organize as informações de forma visual e melhore sua memorização. Experimente essa técnica!','2025-02-18 11:00:00',NULL,'aluno',NULL,'2025-10-07 14:48:13'),(33,1,'Projeto de música: inscrições para coral','Estão abertas as inscrições para participar do coral da escola! Os ensaios serão às terças e quintas, das 16h às 17h. Não precisa saber cantar, basta ter vontade de aprender!','2025-03-05 11:00:00','2025-03-31 21:00:00','aluno',NULL,'2025-10-07 14:48:13'),(34,1,'Reunião pedagógica mensal - março','Convocamos todos os gestores para a reunião pedagógica do mês de março, dia 05, às 14h, na sala de reuniões. Pauta: análise de desempenho do 1º bimestre e planejamento de ações.','2025-02-28 11:00:00','2025-03-05 19:00:00','gestor_escola',NULL,'2025-10-07 14:48:13'),(35,1,'Capacitação em tecnologias educacionais','Nos dias 12 e 13 de abril ofereceremos capacitação sobre o uso de tecnologias educacionais em sala de aula. Inscrições até 05 de abril com a coordenação pedagógica.','2025-03-25 11:00:00','2025-04-05 21:00:00','gestor_escola',NULL,'2025-10-07 14:48:13'),(36,1,'Relatório de frequência e evasão - fevereiro','Solicitamos que todos os gestores enviem o relatório de frequência e evasão escolar referente ao mês de fevereiro até o dia 10 de março. Utilize o formulário padrão disponibilizado.','2025-03-01 11:00:00','2025-03-10 21:00:00','gestor_escola',NULL,'2025-10-07 14:48:13'),(37,1,'Atualização do sistema de gestão escolar','No dia 15 de março, das 22h às 2h, o sistema de gestão escolar passará por manutenção e atualização. Durante esse período, o acesso estará temporariamente indisponível.','2025-03-10 11:00:00','2025-03-16 02:59:59','gestor_escola',NULL,'2025-10-07 14:48:13'),(38,1,'Diretrizes para elaboração do PPP 2025','Disponibilizamos o documento com as diretrizes para elaboração do Projeto Político Pedagógico 2025. O documento deve ser finalizado e enviado até 30 de abril. Contamos com a dedicação de todos.','2025-03-15 11:00:00','2025-05-01 02:59:59','gestor_escola',NULL,'2025-10-07 14:48:13'),(42,10,'Estamos na reta final pra conclusão do projeto','teste de conteúdo','2025-11-05 13:05:00','2025-11-12 13:05:00','all','storage/images/news/news_42_1762347906.png','2025-11-05 13:05:06');
/*!40000 ALTER TABLE `news` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `parent_reports`
--

DROP TABLE IF EXISTS `parent_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `parent_reports` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint(20) unsigned NOT NULL,
  `period` char(7) NOT NULL,
  `summary_pdf_url` varchar(2048) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_parent_reports_student_period` (`student_id`,`period`),
  CONSTRAINT `fk_parent_reports_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parent_reports`
--

LOCK TABLES `parent_reports` WRITE;
/*!40000 ALTER TABLE `parent_reports` DISABLE KEYS */;
INSERT INTO `parent_reports` VALUES (1,1,'2025-08','https://cdn/reports/2025-08-julia.pdf','2025-08-26 02:54:40');
/*!40000 ALTER TABLE `parent_reports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `plans`
--

DROP TABLE IF EXISTS `plans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `plans` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `students` int(11) DEFAULT NULL,
  `status` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_plans_name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `plans`
--

LOCK TABLES `plans` WRITE;
/*!40000 ALTER TABLE `plans` DISABLE KEYS */;
INSERT INTO `plans` VALUES (1,'Plano Básico',49.00,10,'active','2025-09-19 20:12:11','2025-09-20 13:10:25'),(2,'Plano Intermediário',99.00,30,'active','2025-09-19 20:12:11','2025-10-24 20:02:54'),(3,'Plano Avançado',199.00,100,'active','2025-09-19 20:12:11','2025-09-20 13:10:25'),(4,'Plano Corporativo',499.00,1000,'active','2025-09-19 20:12:11','2025-09-20 13:10:25'),(5,'Plano Educacional',29.00,1,'active','2025-09-19 20:12:11','2025-09-20 13:10:25'),(6,'Plano Premium',299.00,300,'inactive','2025-09-19 20:12:11','2025-09-20 13:10:25'),(20,'Plano Super',10000.00,50000,'active','2025-10-29 11:37:42','2025-10-29 11:38:01');
/*!40000 ALTER TABLE `plans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `progress_events`
--

DROP TABLE IF EXISTS `progress_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `progress_events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint(20) unsigned NOT NULL,
  `module_id` bigint(20) unsigned DEFAULT NULL,
  `event_type` varchar(50) NOT NULL,
  `reference_id` bigint(20) unsigned DEFAULT NULL,
  `weight` decimal(5,2) DEFAULT 1.00,
  `completed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_progress_events_student_type` (`student_id`,`event_type`),
  KEY `idx_progress_events_module` (`module_id`),
  KEY `idx_progress_events_completed_at` (`completed_at`),
  CONSTRAINT `fk_progress_events_module` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_progress_events_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `progress_events`
--

LOCK TABLES `progress_events` WRITE;
/*!40000 ALTER TABLE `progress_events` DISABLE KEYS */;
INSERT INTO `progress_events` VALUES (1,23,4,'lesson_completed',32,1.00,'2025-10-20 12:08:40'),(2,23,4,'lesson_completed',33,1.00,'2025-10-20 12:08:40'),(8,23,4,'lesson_completed',34,125.00,'2025-10-20 18:06:19'),(9,23,3,'lesson_completed',29,50.00,'2025-10-21 18:45:15'),(10,23,3,'lesson_completed',30,80.00,'2025-10-21 19:37:03'),(11,23,3,'lesson_completed',31,125.00,'2025-10-21 20:02:43'),(12,23,3,'lesson_completed',28,60.00,'2025-10-21 20:08:13'),(13,23,10,'lesson_completed',37,150.00,'2025-10-29 14:27:57'),(14,23,2,'lesson_completed',24,1.00,'2025-11-20 11:51:12'),(15,23,2,'lesson_completed',25,1.00,'2025-11-20 12:28:33'),(16,23,2,'lesson_completed',26,1.00,'2025-11-20 12:33:36'),(17,23,2,'lesson_completed',27,1.00,'2025-11-20 12:35:35');
/*!40000 ALTER TABLE `progress_events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `progress_snapshots`
--

DROP TABLE IF EXISTS `progress_snapshots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `progress_snapshots` (
  `student_id` bigint(20) unsigned NOT NULL,
  `module_id` bigint(20) unsigned NOT NULL,
  `lessons_done` int(10) unsigned NOT NULL DEFAULT 0,
  `exams_passed` int(10) unsigned NOT NULL DEFAULT 0,
  `forecast_end_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `total_points` int(11) DEFAULT 0,
  `progress_percent` decimal(5,2) DEFAULT 0.00,
  `last_event_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`student_id`,`module_id`),
  KEY `fk_progress_module` (`module_id`),
  CONSTRAINT `fk_progress_module` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_progress_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `CONSTRAINT_1` CHECK (`lessons_done` >= 0),
  CONSTRAINT `CONSTRAINT_2` CHECK (`exams_passed` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `progress_snapshots`
--

LOCK TABLES `progress_snapshots` WRITE;
/*!40000 ALTER TABLE `progress_snapshots` DISABLE KEYS */;
INSERT INTO `progress_snapshots` VALUES (23,2,4,0,NULL,'2025-10-29 15:17:50','2025-11-20 14:40:49',4,100.00,'2025-11-20 12:35:35'),(23,3,4,0,NULL,'2025-10-21 19:09:57','2025-10-31 13:16:31',315,100.00,'2025-10-21 20:08:13'),(23,4,3,0,'2025-10-25 14:36:33','2025-10-15 14:36:33','2025-10-21 13:18:12',127,100.00,'2025-10-20 18:06:19'),(23,10,1,0,NULL,'2025-10-29 14:07:02','2025-11-20 14:20:04',150,100.00,'2025-10-29 14:27:57'),(23,13,0,0,NULL,'2025-11-20 14:50:04','2025-11-20 14:50:04',0,0.00,NULL),(55,4,0,0,NULL,'2025-10-23 13:06:56','2025-10-23 13:06:56',0,0.00,NULL);
/*!40000 ALTER TABLE `progress_snapshots` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ranking_snapshots`
--

DROP TABLE IF EXISTS `ranking_snapshots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ranking_snapshots` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint(20) unsigned NOT NULL,
  `scope` enum('class','school','municipal') NOT NULL COMMENT 'Escopo do ranking: turma, escola, municipal',
  `period` varchar(32) NOT NULL COMMENT 'Período no formato YYYY-MM ou YYYY-WW',
  `info` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL COMMENT 'Snapshot consolidado do ranking em formato JSON',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_ranking_snapshots` (`school_id`,`scope`,`period`),
  KEY `idx_ranking_snapshots_school_period` (`school_id`,`period`),
  CONSTRAINT `fk_ranking_snapshots_school` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `chk_ranking_snapshots_data` CHECK (json_valid(`info`))
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ranking_snapshots`
--

LOCK TABLES `ranking_snapshots` WRITE;
/*!40000 ALTER TABLE `ranking_snapshots` DISABLE KEYS */;
INSERT INTO `ranking_snapshots` VALUES (8,1,'municipal','2025-08','{\n        \"points\": 250,\n        \"municipality\": \"Cidade X\"\n    }','2025-08-28 13:39:04'),(9,2,'municipal','2025-08','{\n        \"points\": 300,\n        \"municipality\": \"Cidade Y\"\n    }','2025-08-28 13:39:04');
/*!40000 ALTER TABLE `ranking_snapshots` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `school_user`
--

DROP TABLE IF EXISTS `school_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `school_user` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `school_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_school_user` (`user_id`,`school_id`),
  KEY `fk_school_user_school` (`school_id`),
  CONSTRAINT `fk_school_user_school` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION,
  CONSTRAINT `fk_school_user_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=69 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `school_user`
--

LOCK TABLES `school_user` WRITE;
/*!40000 ALTER TABLE `school_user` DISABLE KEYS */;
INSERT INTO `school_user` VALUES (1,6,1,'2025-09-29 12:06:53','2025-09-30 13:02:49'),(11,2,2,'2025-09-30 13:04:30','2025-09-30 13:04:30'),(19,26,1,'2025-10-06 13:12:04','2025-10-06 13:12:04'),(20,27,1,'2025-10-06 15:06:25','2025-10-06 15:06:25'),(21,28,1,'2025-10-06 15:06:25','2025-10-06 15:06:25'),(22,29,1,'2025-10-06 15:06:25','2025-10-06 15:06:25'),(23,30,1,'2025-10-06 15:06:25','2025-10-06 15:06:25'),(24,31,1,'2025-10-06 15:06:25','2025-10-06 15:06:25'),(25,32,1,'2025-10-06 15:06:25','2025-10-06 15:06:25'),(26,33,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(27,34,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(28,35,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(29,36,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(30,37,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(31,38,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(32,39,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(33,40,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(34,41,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(35,42,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(36,43,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(37,44,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(38,45,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(39,46,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(40,47,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(41,48,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(42,49,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(43,50,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(44,51,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(45,52,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(46,53,1,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(47,54,1,'2025-10-06 15:06:27','2025-10-06 15:06:27'),(48,55,1,'2025-10-06 15:06:27','2025-10-06 15:06:27'),(49,56,1,'2025-10-06 15:06:27','2025-10-06 15:06:27'),(65,75,1,'2025-11-05 12:05:50','2025-11-14 12:46:04'),(67,77,10,'2025-11-05 12:56:34','2025-11-05 12:56:34'),(68,78,1,'2025-11-14 14:48:43','2025-11-14 14:48:43');
/*!40000 ALTER TABLE `school_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `schools`
--

DROP TABLE IF EXISTS `schools`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `schools` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `schools`
--

LOCK TABLES `schools` WRITE;
/*!40000 ALTER TABLE `schools` DISABLE KEYS */;
INSERT INTO `schools` VALUES (1,'Escola Alpha','2025-08-26 02:54:40','2025-08-26 02:54:40'),(2,'Escola Beta','2025-08-26 02:54:40','2025-08-26 02:54:40'),(3,'Escola Gamma','2025-09-19 13:51:23','2025-09-19 14:47:41'),(10,'Escola Teste','2025-11-05 11:52:37','2025-11-05 11:52:37');
/*!40000 ALTER TABLE `schools` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `student_progress_overview`
--

DROP TABLE IF EXISTS `student_progress_overview`;
/*!50001 DROP VIEW IF EXISTS `student_progress_overview`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `student_progress_overview` AS SELECT 
 1 AS `student_id`,
 1 AS `module_id`,
 1 AS `total_events`,
 1 AS `total_points`,
 1 AS `last_event_at`*/;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `students` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint(20) unsigned NOT NULL,
  `classroom_id` bigint(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `avatar` varchar(2048) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_students_school` (`school_id`),
  KEY `idx_students_name` (`name`),
  CONSTRAINT `fk_students_school` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `students`
--

LOCK TABLES `students` WRITE;
/*!40000 ALTER TABLE `students` DISABLE KEYS */;
INSERT INTO `students` VALUES (1,1,8,'Júlia Silva',NULL,'2025-08-26 02:54:40','2025-10-02 13:18:49',NULL),(2,1,2,'Pedro Souza',NULL,'2025-08-26 02:54:40','2025-10-02 13:50:04',NULL),(6,1,9,'Michael Figueiredo','images/2025/10/stundent-michael-figueiredo-68de7fb45cce3.jpg','2025-10-02 13:35:48','2025-10-02 13:35:48',NULL),(23,1,8,'Michael Campos','images/avatar_69023076afa2c.png','2025-10-06 13:12:03','2025-10-29 15:19:18',NULL),(24,1,8,'Amanda Silva',NULL,'2025-10-06 15:06:25','2025-10-06 15:06:25',NULL),(25,1,8,'Bruno Almeida',NULL,'2025-10-06 15:06:25','2025-10-06 15:06:25',NULL),(26,1,8,'Carla Ferreira',NULL,'2025-10-06 15:06:25','2025-10-06 15:06:25',NULL),(27,1,8,'Diego Santos',NULL,'2025-10-06 15:06:25','2025-10-06 15:06:25',NULL),(28,1,8,'Eduarda Nunes',NULL,'2025-10-06 15:06:25','2025-10-06 15:06:25',NULL),(29,1,8,'Felipe Costa',NULL,'2025-10-06 15:06:25','2025-10-06 15:06:25',NULL),(30,1,8,'Gabriela Souza',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(31,1,8,'Henrique Rocha',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(32,1,8,'Isabela Moraes',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(33,1,8,'João Pedro Lima',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(34,1,8,'Karen Ribeiro',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(35,1,8,'Lucas Mendes',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(36,1,8,'Mariana Torres',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(37,1,8,'Nicolas Andrade',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(38,1,8,'Olívia Freitas',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(39,1,8,'Paulo Henrique',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(40,1,8,'Queila Campos',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(41,1,8,'Rafaela Lopes',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(42,1,8,'Samuel Torres',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(43,1,8,'Tatiane Gonçalves',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(44,1,8,'Ulisses Duarte',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(45,1,8,'Vitória Lima',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(46,1,8,'Wesley Castro',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(47,1,8,'Xênia Almeida',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(48,1,8,'Yasmin Rocha',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(49,1,8,'Zeca Duarte',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(50,1,8,'Arthur Lima',NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26',NULL),(51,1,8,'Bianca Matos',NULL,'2025-10-06 15:06:27','2025-10-06 15:06:27',NULL),(52,1,8,'Caio Oliveira',NULL,'2025-10-06 15:06:27','2025-10-06 15:06:27',NULL),(53,1,8,'Diana Martins',NULL,'2025-10-06 15:06:27','2025-10-06 15:06:27',NULL),(55,2,11,'Aluno Inshok',NULL,'2025-10-23 13:06:19','2025-10-23 13:06:19',NULL),(56,10,25,'Inshock Aluno','images/2025/11/stundent-inshock-aluno-690b4549239c1.jpg','2025-11-05 12:38:33','2025-11-05 12:38:33',NULL),(57,1,7,'Inshock Aluno','images/avatar_691741a98389f.jpg','2025-11-14 14:48:43','2025-11-14 14:50:17',NULL);
/*!40000 ALTER TABLE `students` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `support_tickets`
--

DROP TABLE IF EXISTS `support_tickets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `support_tickets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `school_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `requester_role` enum('admin','gestor_escola','responsavel') NOT NULL,
  `status` enum('open','pending','closed') NOT NULL DEFAULT 'open',
  `messages` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`messages`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_support_tickets_school_status` (`school_id`,`status`),
  KEY `idx_user_id` (`user_id`),
  CONSTRAINT `fk_support_tickets_school` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_support_tickets_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `CONSTRAINT_1` CHECK (json_valid(`messages`))
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `support_tickets`
--

LOCK TABLES `support_tickets` WRITE;
/*!40000 ALTER TABLE `support_tickets` DISABLE KEYS */;
INSERT INTO `support_tickets` VALUES (1,1,6,'admin','open','[{\"author_role\":\"admin\",\"text\":\"teste de envia de mensagem pro suporte\",\"meta\":{\"user_id\":6,\"user_name\":\"Michael Figueiredo\"},\"created_at\":\"2025-10-09T12:05:53+00:00\"}]','2025-08-26 02:54:40','2025-10-09 12:39:52'),(2,1,6,'admin','open','[{\"author_role\":\"admin\",\"text\":\"teste de envia de mensagem pro suporte\",\"meta\":{\"user_id\":6,\"user_name\":\"Michael Figueiredo\"},\"created_at\":\"2025-10-09T12:05:53+00:00\"}]','2025-10-09 12:05:53','2025-10-09 12:39:52'),(3,1,6,'admin','open','[{\"author_role\":\"admin\",\"text\":\"Isso é mais um teste de abertura de tickets\",\"meta\":{\"user_id\":6,\"user_name\":\"Michael Figueiredo\"},\"created_at\":\"2025-10-09T12:07:28+00:00\"}]','2025-10-09 12:07:28','2025-10-09 12:39:52'),(4,1,6,'admin','open','[{\"author_role\":\"admin\",\"text\":\"Esse é mais um teste no cadastro do ticket\",\"meta\":{\"user_id\":6,\"user_name\":\"Michael Figueiredo\"},\"created_at\":\"2025-10-09T12:26:41+00:00\"}]','2025-10-09 12:26:41','2025-10-09 12:39:52'),(5,1,6,'admin','open','[{\"author_role\":\"admin\",\"text\":\"Esse é mais um teste no cadastro do ticket\",\"meta\":{\"user_id\":6,\"user_name\":\"Michael Figueiredo\"},\"created_at\":\"2025-10-09T12:27:51+00:00\"}]','2025-10-09 12:27:51','2025-10-09 12:39:52'),(7,1,6,'admin','pending','[{\"author_role\":\"admin\",\"text\":\"testeteste teste teste teste teste teste teste teste teste\",\"meta\":{\"user_id\":6,\"user_name\":\"Michael Figueiredo\"},\"created_at\":\"2025-10-09T12:46:20+00:00\"},{\"author_role\":\"admin\",\"text\":\"teste 123 resposta\",\"meta\":{\"user_id\":6,\"user_name\":\"Michael Figueiredo\"},\"created_at\":\"2025-10-09T13:17:00+00:00\"},{\"author_role\":\"admin\",\"text\":\"Resposta pra 123\",\"meta\":[],\"created_at\":\"2025-10-09T13:19:34+00:00\"},{\"author_role\":\"admin\",\"text\":\"resposta teste meta\",\"meta\":{\"user_id\":null,\"user_name\":null},\"created_at\":\"2025-10-09T13:23:42+00:00\"},{\"author_role\":\"admin\",\"text\":\"teste cadastro meta\",\"meta\":{\"user_id\":6,\"user_name\":\"Michael Figueiredo\"},\"created_at\":\"2025-10-09T13:24:46+00:00\"},{\"author_role\":\"admin\",\"text\":\"teste de envio de role\",\"meta\":{\"user_id\":6,\"user_name\":\"Michael Figueiredo\"},\"created_at\":\"2025-10-09T13:25:27+00:00\"}]','2025-10-09 12:46:20','2025-10-09 13:43:06'),(8,1,6,'admin','open','[{\"author_role\":\"admin\",\"text\":\"teste meta message\",\"meta\":{\"user_id\":6,\"user_name\":\"Michael Figueiredo\"},\"created_at\":\"2025-10-09T13:22:30+00:00\"}]','2025-10-09 13:22:30','2025-10-09 13:22:30');
/*!40000 ALTER TABLE `support_tickets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `teachers`
--

DROP TABLE IF EXISTS `teachers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `teachers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL COMMENT 'FK para users (role=professor)',
  `school_id` bigint(20) unsigned NOT NULL COMMENT 'FK para schools',
  `name` varchar(255) NOT NULL COMMENT 'Nome do professor',
  `email` varchar(255) NOT NULL COMMENT 'E-mail do professor',
  `phone` varchar(32) DEFAULT NULL COMMENT 'Telefone do professor',
  `specialization` varchar(255) DEFAULT NULL COMMENT 'Área de especialização',
  `bio` text DEFAULT NULL COMMENT 'Biografia/descrição do professor',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_teachers_user_id` (`user_id`),
  KEY `idx_teachers_school_id` (`school_id`),
  KEY `idx_teachers_email` (`email`),
  KEY `idx_teachers_deleted_at` (`deleted_at`),
  CONSTRAINT `fk_teachers_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Professores vinculados às escolas';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `teachers`
--

LOCK TABLES `teachers` WRITE;
/*!40000 ALTER TABLE `teachers` DISABLE KEYS */;
INSERT INTO `teachers` VALUES (10,77,10,'Professor Atibares','atibares@gmail.com','11985457855','educação financeira','Educação Financeira','2025-11-05 12:56:35','2025-11-05 12:56:35',NULL);
/*!40000 ALTER TABLE `teachers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `test_attempts`
--

DROP TABLE IF EXISTS `test_attempts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `test_attempts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `module_id` bigint(20) unsigned NOT NULL COMMENT 'FK para modules',
  `student_id` bigint(20) unsigned NOT NULL COMMENT 'FK para students',
  `score` int(10) unsigned NOT NULL DEFAULT 0 COMMENT 'Pontuação obtida (soma dos pesos corretos)',
  `total_weight` int(10) unsigned NOT NULL COMMENT 'Peso total do teste',
  `percentage` decimal(5,2) unsigned NOT NULL DEFAULT 0.00 COMMENT 'Porcentagem de acerto',
  `passed` tinyint(1) DEFAULT 0,
  `answers` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Respostas do estudante em JSON' CHECK (`answers` is null or json_valid(`answers`)),
  `finished_at` timestamp NULL DEFAULT NULL COMMENT 'Data e hora de finalização',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_test_attempts_module` (`module_id`),
  KEY `fk_test_attempts_student` (`student_id`),
  KEY `idx_test_attempts_student_module` (`student_id`,`module_id`),
  KEY `idx_test_attempts_passed` (`passed`),
  KEY `idx_test_attempts_module_passed` (`module_id`,`passed`),
  KEY `idx_test_attempts_student_created` (`student_id`,`created_at`),
  CONSTRAINT `fk_test_attempts_module` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_test_attempts_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `check_score_positive` CHECK (`score` >= 0),
  CONSTRAINT `check_total_weight_positive` CHECK (`total_weight` > 0),
  CONSTRAINT `check_percentage_range` CHECK (`percentage` >= 0.00 and `percentage` <= 100.00)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `test_attempts`
--

LOCK TABLES `test_attempts` WRITE;
/*!40000 ALTER TABLE `test_attempts` DISABLE KEYS */;
INSERT INTO `test_attempts` VALUES (3,4,23,5,5,100.00,1,'{\"17\":1,\"18\":1,\"19\":2,\"20\":2}','2025-10-21 13:17:07','2025-10-21 13:17:07','2025-10-21 13:17:07'),(4,10,23,6,6,100.00,1,'{\"22\":3,\"23\":1,\"26\":1,\"28\":3,\"29\":2,\"30\":2}','2025-10-29 15:16:37','2025-10-29 15:16:37','2025-10-29 15:16:37'),(5,3,23,4,4,100.00,1,'{\"14\":2,\"15\":2,\"16\":1}','2025-10-29 15:17:41','2025-10-29 15:17:41','2025-10-29 15:17:41'),(12,2,23,3,3,100.00,1,'{\"11\":3,\"12\":2,\"13\":1}','2025-11-20 14:40:42','2025-11-20 14:40:42','2025-11-20 14:40:42');
/*!40000 ALTER TABLE `test_attempts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tests`
--

DROP TABLE IF EXISTS `tests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `module_id` bigint(20) unsigned NOT NULL,
  `question` text NOT NULL,
  `weight` tinyint(3) unsigned NOT NULL DEFAULT 1,
  `answers` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`answers`)),
  `slug` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_tests_module` (`module_id`),
  CONSTRAINT `fk_tests_module` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tests`
--

LOCK TABLES `tests` WRITE;
/*!40000 ALTER TABLE `tests` DISABLE KEYS */;
INSERT INTO `tests` VALUES (11,2,'Qual é a capital do Brasil?',1,'[\n    {\"id\":1,\"text\":\"São Paulo\",\"is_correct\":false},\n    {\"id\":2,\"text\":\"Rio de Janeiro\",\"is_correct\":false},\n    {\"id\":3,\"text\":\"Brasília\",\"is_correct\":true}\n  ]',NULL,'2025-09-25 14:29:11','2025-09-25 14:29:11'),(12,2,'Quanto é 5 + 7?',1,'[\n    {\"id\":1,\"text\":\"10\",\"is_correct\":false},\n    {\"id\":2,\"text\":\"12\",\"is_correct\":true},\n    {\"id\":3,\"text\":\"14\",\"is_correct\":false}\n  ]',NULL,'2025-09-25 14:29:11','2025-09-25 14:29:11'),(13,2,'Quem escreveu \"Dom Casmurro\"?',1,'[\n    {\"id\":1,\"text\":\"Machado de Assis\",\"is_correct\":true},\n    {\"id\":2,\"text\":\"José de Alencar\",\"is_correct\":false},\n    {\"id\":3,\"text\":\"Monteiro Lobato\",\"is_correct\":false}\n  ]',NULL,'2025-09-25 14:29:11','2025-09-25 14:29:11'),(14,3,'Qual é o maior planeta do Sistema Solar?',2,'[\n    {\"id\":1,\"text\":\"Terra\",\"is_correct\":false},\n    {\"id\":2,\"text\":\"Júpiter\",\"is_correct\":true},\n    {\"id\":3,\"text\":\"Saturno\",\"is_correct\":false}\n  ]',NULL,'2025-09-25 14:29:11','2025-09-25 14:29:11'),(15,3,'Qual destes animais é um mamífero?',1,'[\n    {\"id\":1,\"text\":\"Tubarão\",\"is_correct\":false},\n    {\"id\":2,\"text\":\"Golfinho\",\"is_correct\":true},\n    {\"id\":3,\"text\":\"Jacaré\",\"is_correct\":false}\n  ]',NULL,'2025-09-25 14:29:11','2025-09-25 14:29:11'),(16,3,'Em que continente fica o Egito?',1,'[\n    {\"id\":1,\"text\":\"África\",\"is_correct\":true},\n    {\"id\":2,\"text\":\"Ásia\",\"is_correct\":false},\n    {\"id\":3,\"text\":\"Europa\",\"is_correct\":false}\n  ]',NULL,'2025-09-25 14:29:11','2025-09-25 14:29:11'),(17,4,'Qual é o resultado de 9 x 8?',1,'[{\"id\":1,\"text\":\"72\",\"is_correct\":true},{\"id\":2,\"text\":\"81\",\"is_correct\":false},{\"id\":3,\"text\":\"64\",\"is_correct\":false}]','qual-e-o-resultado-de-9-x-8','2025-09-25 14:29:11','2025-10-20 13:16:25'),(18,4,'Quem pintou a Mona Lisa?',1,'[{\"id\":1,\"text\":\"Leonardo da Vinci\",\"is_correct\":true},{\"id\":2,\"text\":\"Michelangelo\",\"is_correct\":false},{\"id\":3,\"text\":\"Rafael\",\"is_correct\":false}]','quem-pintou-a-mona-lisa','2025-09-25 14:29:11','2025-10-20 13:16:18'),(19,4,'Qual é o elemento químico representado por H?',1,'[{\"id\":1,\"text\":\"Hélio\",\"is_correct\":false},{\"id\":2,\"text\":\"Hidrogênio\",\"is_correct\":true},{\"id\":3,\"text\":\"Mercúrio\",\"is_correct\":false}]','qual-e-o-elemento-quimico-representado-por-h','2025-09-25 14:29:11','2025-10-20 13:16:11'),(20,4,'Quantos estados tem o Brasil?',2,'[{\"id\":1,\"text\":\"24\",\"is_correct\":false},{\"id\":2,\"text\":\"26\",\"is_correct\":true},{\"id\":3,\"text\":\"27\",\"is_correct\":false}]','quantos-estados-tem-o-brasil','2025-09-25 14:29:11','2025-10-20 13:16:01'),(22,10,'Qual é o principal objetivo da educação financeira?',1,'[{\"id\":1,\"text\":\"Aprender a gastar todo o dinheiro para movimentar a economia.\",\"is_correct\":false},{\"id\":2,\"text\":\"Evitar completamente o uso de crédito e cartões.\",\"is_correct\":false},{\"id\":3,\"text\":\"Planejar, poupar e investir para alcançar objetivos financeiros.\",\"is_correct\":true},{\"id\":4,\"text\":\"Depender de sorte e heranças para conquistar estabilidade financeira.\",\"is_correct\":false}]','qual-e-o-principal-objetivo-da-educacao-financeira','2025-10-29 14:10:41','2025-10-29 14:10:41'),(23,10,'Por que é importante aprender sobre dinheiro desde cedo?',1,'[{\"id\":1,\"text\":\"Porque ajuda a tomar boas decisões no futuro.\",\"is_correct\":true},{\"id\":2,\"text\":\"Porque o dinheiro é apenas um tema para adultos.\",\"is_correct\":false},{\"id\":3,\"text\":\"Porque evita que as crianças estudem matemática.\",\"is_correct\":false},{\"id\":4,\"text\":\"Porque ensina a gastar mais rapidamente.\",\"is_correct\":false}]','por-que-e-importante-aprender-sobre-dinheiro-desde-cedo','2025-10-29 14:29:50','2025-10-29 14:29:50'),(26,10,'Qual é o principal desafio citado no texto sobre aprender a lidar com dinheiro?',1,'[{\"id\":1,\"text\":\"O tema ainda é tratado como tabu.\",\"is_correct\":true},{\"id\":2,\"text\":\"As pessoas ganham pouco dinheiro.\",\"is_correct\":false},{\"id\":3,\"text\":\"Faltam aplicativos de educação financeira.\",\"is_correct\":false},{\"id\":4,\"text\":\"Crianças não se interessam por finanças.\",\"is_correct\":false}]','qual-e-o-principal-desafio-citado-no-texto-sobre-aprender-a-lidar-com-dinheiro','2025-10-29 14:36:10','2025-10-29 14:36:10'),(28,10,'Quem pode participar do aprendizado com o Beabado Din Din?',1,'[{\"id\":1,\"text\":\"Apenas as crianças.\",\"is_correct\":false},{\"id\":2,\"text\":\"Somente professores.\",\"is_correct\":false},{\"id\":3,\"text\":\"Crianças, adolescentes, adultos, pais e professores.\",\"is_correct\":true},{\"id\":4,\"text\":\"Apenas especialistas em finanças.\",\"is_correct\":false}]','quem-pode-participar-do-aprendizado-com-o-beabado-din-din','2025-10-29 14:56:15','2025-10-29 14:56:15'),(29,10,'O que é o Beabado Din Din?',1,'[{\"id\":1,\"text\":\"Um jogo de tabuleiro sobre economia.\",\"is_correct\":false},{\"id\":2,\"text\":\"Um aplicativo que ensina finanças de forma divertida.\",\"is_correct\":true},{\"id\":3,\"text\":\"Um livro para adultos sobre investimentos.\",\"is_correct\":false},{\"id\":4,\"text\":\"Um curso presencial para adolescentes.\",\"is_correct\":false}]','o-que-e-o-beabado-din-din','2025-10-29 14:56:42','2025-10-29 14:56:42'),(30,10,'De acordo com o texto, onde o dinheiro está presente?',1,'[{\"id\":1,\"text\":\"Apenas em bancos e empresas.\",\"is_correct\":false},{\"id\":2,\"text\":\"Em tudo, como hospitais, bombeiros e mercados.\",\"is_correct\":true},{\"id\":3,\"text\":\"Somente nas compras do dia a dia.\",\"is_correct\":false},{\"id\":4,\"text\":\"Apenas nas contas de casa.\",\"is_correct\":false}]','de-acordo-com-o-texto-onde-o-dinheiro-esta-presente','2025-10-29 14:57:55','2025-10-29 14:57:55'),(40,13,'Isso é só um teste mesmo?',1,'[{\"id\":1,\"text\":\"Siiiiiim\",\"is_correct\":false},{\"id\":2,\"text\":\"Não\",\"is_correct\":true}]','isso-e-so-um-teste-mesmo','2025-11-05 12:01:15','2025-11-05 12:01:30');
/*!40000 ALTER TABLE `tests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tracks`
--

DROP TABLE IF EXISTS `tracks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tracks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tracks_name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tracks`
--

LOCK TABLES `tracks` WRITE;
/*!40000 ALTER TABLE `tracks` DISABLE KEYS */;
INSERT INTO `tracks` VALUES (1,'Trilha Principal','2025-08-26 02:54:40','2025-08-26 02:54:40');
/*!40000 ALTER TABLE `tracks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `wallet_id` bigint(20) unsigned NOT NULL,
  `type` enum('earned','spent') NOT NULL,
  `amount_ds` decimal(12,2) unsigned NOT NULL,
  `reason` enum('lesson_complete','exam_pass','mission_reward','purchase_item','ia_conversion','admin_adjustment','other') NOT NULL DEFAULT 'other',
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_transactions_wallet_created` (`wallet_id`,`created_at`),
  CONSTRAINT `fk_transactions_wallet` FOREIGN KEY (`wallet_id`) REFERENCES `wallets` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `CONSTRAINT_1` CHECK (`amount_ds` > 0),
  CONSTRAINT `CONSTRAINT_2` CHECK (json_valid(`meta`) or `meta` is null)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transactions`
--

LOCK TABLES `transactions` WRITE;
/*!40000 ALTER TABLE `transactions` DISABLE KEYS */;
INSERT INTO `transactions` VALUES (1,1,'earned',20.00,'lesson_complete','{\"lesson_id\":1}','2025-08-26 02:54:40'),(2,1,'spent',10.00,'ia_conversion','{\"credits\":10}','2025-08-26 02:54:40'),(3,2,'earned',10.00,'mission_reward','{\"mission_id\":1}','2025-08-26 02:54:40'),(4,3,'earned',50.00,'','{\"module_id\":4,\"attempt_id\":1,\"score\":5,\"percentage\":100}','2025-10-20 21:44:10'),(5,3,'earned',50.00,'','{\"module_id\":4,\"attempt_id\":2,\"score\":5,\"percentage\":100}','2025-10-21 13:00:26'),(6,3,'earned',50.00,'','{\"module_id\":4,\"attempt_id\":3,\"score\":5,\"percentage\":100}','2025-10-21 13:17:07'),(7,3,'earned',50.00,'','{\"module_id\":10,\"attempt_id\":4,\"score\":6,\"percentage\":100}','2025-10-29 15:16:37'),(8,3,'earned',50.00,'','{\"module_id\":3,\"attempt_id\":5,\"score\":4,\"percentage\":100}','2025-10-29 15:17:41'),(9,3,'earned',50.00,'','{\"module_id\":2,\"attempt_id\":12,\"score\":3,\"percentage\":100}','2025-11-20 14:40:42');
/*!40000 ALTER TABLE `transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `role` enum('admin','gestor_escola','responsavel','professor') NOT NULL,
  `email` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `two_factor_enabled` tinyint(1) DEFAULT 0,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=79 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin Geral','admin','admin@beabadodindin.com',NULL,'$2y$10$y7I3topqHIciFvNdyrXv9.AzNjRuTzUM2yh4g6/hC.CVvdy0geFOa',1,NULL,'2025-08-26 02:54:40','2025-10-02 14:40:19'),(2,'Gestor Escola Beta','gestor_escola','gestor@escolaalpha.edu.br',NULL,'$2y$10$KFyAFgmwXdDU15fXoUCsJ.P62HQNHqv96FgInMWvAjEu8diikSPHa',NULL,NULL,'2025-08-26 02:54:40','2026-01-21 12:03:19'),(3,'Maria Silva','responsavel','mae.julia@example.com',NULL,'$2y$10$y7I3topqHIciFvNdyrXv9.AzNjRuTzUM2yh4g6/hC.CVvdy0geFOa',0,NULL,'2025-08-26 02:54:40','2025-10-02 14:15:48'),(6,'Michael Figueiredo','admin','fig.michael@gmail.com',NULL,'$2y$10$lyVlryjyovx4Xeg6EFKzveFfHfGCJhmSeZ2XLqgwx3zj8Nr4q6ZTK',NULL,NULL,'2025-09-19 13:08:17','2025-10-29 11:12:02'),(15,'Carlos Souza','responsavel','pai.pedro@example.com.br',NULL,'$2y$10$y7I3topqHIciFvNdyrXv9.AzNjRuTzUM2yh4g6/hC.CVvdy0geFOa',NULL,NULL,'2025-10-02 14:15:48','2025-10-06 14:03:30'),(26,'Vera Lucia Bento','responsavel','vlbento@gmail.com',NULL,'$2y$10$KFyAFgmwXdDU15fXoUCsJ.P62HQNHqv96FgInMWvAjEu8diikSPHa',NULL,NULL,'2025-10-06 13:12:04','2025-10-23 11:49:53'),(27,'Marcos Silva','responsavel','marcos.silva@gmail.com',NULL,'$2y$10$5wo1mfegNQKqks0eRIQv8uc2obWB4er8kluR/phWTpZjfabcV3YmW',NULL,NULL,'2025-10-06 15:06:25','2025-10-06 15:06:25'),(28,'Patrícia Almeida','responsavel','patricia.almeida@gmail.com',NULL,'$2y$10$MtaSTvnbiE6KXREFrEDMNOVPPhMeuvJAt86BfwkeEjs8E/IKHBi7i',NULL,NULL,'2025-10-06 15:06:25','2025-10-06 15:06:25'),(29,'João Ferreira','responsavel','joao.ferreira@gmail.com',NULL,'$2y$10$Lq9AxwlEliQ0yEkI8cLSIeaiJTRe9gxwxdMIYwLCEq6oMFMnGczty',NULL,NULL,'2025-10-06 15:06:25','2025-10-06 15:06:25'),(30,'Luciana Santos','responsavel','luciana.santos@gmail.com',NULL,'$2y$10$X8of1wB3iL1iYzoedmpGJ.h9xNiMu/CC6aUGgTs7o3in1hdbWKzby',NULL,NULL,'2025-10-06 15:06:25','2025-10-06 15:06:25'),(31,'Fernando Nunes','responsavel','fernando.nunes@gmail.com',NULL,'$2y$10$w0vhEiDMtK9WG37nzBec.uJ4Dk6kct.taWBgszna6dn1.tgZeS4pa',NULL,NULL,'2025-10-06 15:06:25','2025-10-06 15:06:25'),(32,'Renata Costa','responsavel','renata.costa@gmail.com',NULL,'$2y$10$iBLwerYTQkZ5A5evii/0oOGQCiDehFtY5jrVDShrhN.pzFEMoTlAG',NULL,NULL,'2025-10-06 15:06:25','2025-10-06 15:06:25'),(33,'André Souza','responsavel','andre.souza@gmail.com',NULL,'$2y$10$xHfPBDB6U8el039NRaYzJe/GLzyotr5ayShU0GHoWsvQKQhE8TjSq',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(34,'Camila Rocha','responsavel','camila.rocha@gmail.com',NULL,'$2y$10$kat1DEQi6tsZZL4Wv9J7ze24ZjIhu68z6m2dHruKgavrZQBNWXIj.',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(35,'Ricardo Moraes','responsavel','ricardo.moraes@gmail.com',NULL,'$2y$10$IM5u.wSCsTVMrsK6anxWeO3UgkwDALZhc2ZNCHiI5JpZ7rfKoX6QK',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(36,'Carolina Lima','responsavel','carolina.lima@gmail.com',NULL,'$2y$10$8K7TiKe/CUSVA2f1S9xtqe8YVImAdHpp/a1k9sQcEda7CkHFoccgu',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(37,'Marcelo Ribeiro','responsavel','marcelo.ribeiro@gmail.com',NULL,'$2y$10$O.l5EqVZbm7t.cSVsAjIZOl4Nvihi6f89.oJLpGIDrbPYT/u2bc9C',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(38,'Fernanda Mendes','responsavel','fernanda.mendes@gmail.com',NULL,'$2y$10$Y/V4bgaETXj/KON.WALVFed2gLXSl.EV78PGMvDAokdfPWmdfqCi6',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(39,'Eduardo Torres','responsavel','eduardo.torres@gmail.com',NULL,'$2y$10$j/7fVoT.0z//N/a00FHcievTwDasr7WQpGdDxCVKlcXAmXHgS5caa',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(40,'Tatiane Andrade','responsavel','tatiane.andrade@gmail.com',NULL,'$2y$10$GolibdZbnW29rEql7tn.fe.MqMmbseBhRFIowt.G9TgFE8L94YPkS',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(41,'Rodrigo Freitas','responsavel','rodrigo.freitas@gmail.com',NULL,'$2y$10$1iMyZh41WJ3lC7YWa221L.Tw8kXse/APeyiosBR.7otepNjluIhiq',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(42,'Juliana Henrique','responsavel','juliana.henrique@gmail.com',NULL,'$2y$10$K27PGVig1FvzbqaEDMkFF.hRE.Dyav8XV/uatqDZsiNqZ5FZw8ki2',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(43,'Daniel Campos','responsavel','daniel.campos@gmail.com',NULL,'$2y$10$Pg6Z59hi5HkDLjFfktEYfOSfetwXTf1B1Iu9XE.jfaFnIQtFfoJmu',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(44,'Thiago Lopes','responsavel','thiago.lopes@gmail.com',NULL,'$2y$10$4apJE8v6H40Qm5dXYTOv1emmdRW7xfA2OSnrvf1CpHc83uzXnlrNC',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(45,'Beatriz Torres','responsavel','beatriz.torres@gmail.com',NULL,'$2y$10$ghrVJZ8499GTe4GbX5j8AeRCtBd4K/08kc3Xe5edDG7rH2Zm1P1w.',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(46,'Gustavo Gonçalves','responsavel','gustavo.goncalves@gmail.com',NULL,'$2y$10$mUUiCYanXyMIJOhfYNmzB.Cp7xX93O58F58CI7uYGjCUlTFTM7xLu',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(47,'Isabela Duarte','responsavel','isabela.duarte@gmail.com',NULL,'$2y$10$ybQTBNjM2DLR.6LtNAbqxOUb/RlxgnTiYyatDGvCnA0ti.SFhpkNq',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(48,'Pedro Lima','responsavel','pedro.lima@gmail.com',NULL,'$2y$10$laHqQ9CSUrz85VhAyCLcHu01OQF8tjBBfamtH6ly54HMiYhLF1JKy',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(49,'Paula Castro','responsavel','paula.castro@gmail.com',NULL,'$2y$10$WAocZejwXiqAhOsxZ4DRhuSMGFBsGqXoK/JDMonyYzP2sHeacsPTe',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(50,'Rodrigo Almeida','responsavel','rodrigo.almeida@gmail.com',NULL,'$2y$10$oDwP101CrL98YGa/PM8Bhe//1yqXaHJhinM4yuAvdWpN0w5vmRXPy',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(51,'Isabela Rocha','responsavel','isabela.rocha@gmail.com',NULL,'$2y$10$dUo9Nu7UHl.AuKSbNDtp/uz4EhdoCdvSrEIlks1ByygeNbC/Ia2fC',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(52,'Fernando Duarte','responsavel','fernando.duarte@gmail.com',NULL,'$2y$10$mdKOdvulKZ3EJXk20Va5M.YDu3LDB6WGacdg8PnL/uusduMqHJ3S.',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(53,'Beatriz Lima','responsavel','beatriz.lima@gmail.com',NULL,'$2y$10$FAuYqrqZk5Qv/.YJbL0L2O9Vj7HJStXQOIWKX8fXQPGepFRmCji3u',NULL,NULL,'2025-10-06 15:06:26','2025-10-06 15:06:26'),(54,'João Matos','responsavel','joao.matos@gmail.com',NULL,'$2y$10$JEaGiAdtHRj8/L.HqSIROueqxXcQyYk2fZlcg7fFtqvQ/wUkU0.oK',NULL,NULL,'2025-10-06 15:06:27','2025-10-06 15:06:27'),(55,'José Oliveira','responsavel','jose.oliveira@gmail.com',NULL,'$2y$10$oQB0BMFWvEY0AA6BGiXspumaMHx54FADJ798RCT4qwRInMmRDF.0a',NULL,NULL,'2025-10-06 15:06:27','2025-10-06 15:06:27'),(56,'Renata Martins','responsavel','renata.martins@gmail.com',NULL,'$2y$10$Xxh57cxStz/jhiJ.f8CEgeT1RULDQbFyLpRiK4QmUoAwVl9vI5dFa',NULL,NULL,'2025-10-06 15:06:27','2025-10-06 15:06:27'),(57,'CG Pereira','admin','cg@gmail.com',NULL,'$2y$10$L2N0yTWa7GXmnPid.iRALe1wRgilrb6.syRd.FKdP5I4snKXqpqaS',NULL,NULL,'2025-10-08 11:42:47','2025-10-08 11:42:47'),(75,'Inshock Teste','gestor_escola','inshocktecnologia@gmail.com',NULL,'$2y$10$MhkCMJ0bh4sGNicUslUJROw/ZqOuU.lEEspMNwpVRxsp1l1WW3uAu',NULL,NULL,'2025-11-05 12:05:50','2025-11-14 12:39:47'),(77,'Professor Atibares','professor','atibares@gmail.com',NULL,'$2y$10$m5Fmz.kYqbDI5V.Uqzj7AOTVWjtLnz8H7doPb.rAC0gETxeBR5Yee',NULL,NULL,'2025-11-05 12:56:34','2025-11-05 12:56:34'),(78,'Inshock Responsável - t2','responsavel','inshokcomunicacao@gmail.com',NULL,'$2y$10$St8O1FidvWok9DiDz8.NL.bLaBMk3793ehmFIvyzu7edQHLvXIFrm',NULL,NULL,'2025-11-14 14:48:42','2025-11-14 14:48:42');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wallets`
--

DROP TABLE IF EXISTS `wallets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wallets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint(20) unsigned NOT NULL,
  `balance_ds` decimal(12,2) unsigned NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_wallets_student` (`student_id`),
  CONSTRAINT `fk_wallets_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `CONSTRAINT_1` CHECK (`balance_ds` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wallets`
--

LOCK TABLES `wallets` WRITE;
/*!40000 ALTER TABLE `wallets` DISABLE KEYS */;
INSERT INTO `wallets` VALUES (1,1,50.00,'2025-08-26 02:54:40','2025-08-26 02:54:40'),(2,2,10.00,'2025-08-26 02:54:40','2025-08-26 02:54:40'),(3,23,976.95,'2025-10-20 21:44:10','2026-01-26 13:56:29');
/*!40000 ALTER TABLE `wallets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'db_beabadodindin'
--

--
-- Dumping routines for database 'db_beabadodindin'
--

--
-- Final view structure for view `student_progress_overview`
--

/*!50001 DROP VIEW IF EXISTS `student_progress_overview`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `student_progress_overview` AS select `pe`.`student_id` AS `student_id`,`pe`.`module_id` AS `module_id`,count(0) AS `total_events`,sum(`pe`.`weight`) AS `total_points`,max(`pe`.`completed_at`) AS `last_event_at` from `progress_events` `pe` group by `pe`.`student_id`,`pe`.`module_id` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-02-03  9:06:18
