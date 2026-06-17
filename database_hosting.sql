-- AidConnect - baza finala pentru hosting
-- Generat din aidconnect_final.sql (versiunea finala din 17.06.2026)
-- Importa acest fisier in baza deja creata in phpMyAdmin.
-- Scriptul NU creeaza o baza de date noua si NU contine comanda USE.

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS `favorites`;
DROP TABLE IF EXISTS `applications`;
DROP TABLE IF EXISTS `contact_messages`;
DROP TABLE IF EXISTS `opportunities`;
DROP TABLE IF EXISTS `guides`;
DROP TABLE IF EXISTS `organizations`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS=1;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Июн 17 2026 г., 21:18
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `aidconnect_final`
--

-- --------------------------------------------------------

--
-- Структура таблицы `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `opportunity_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `status` enum('sent','reviewed','accepted','rejected') NOT NULL DEFAULT 'sent',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(80) NOT NULL,
  `slug` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`) VALUES
(1, 'Grant', 'grant'),
(2, 'Voluntariat', 'voluntariat'),
(3, 'Internship', 'internship'),
(4, 'Proiect', 'proiect'),
(5, 'Training', 'training');

-- --------------------------------------------------------

--
-- Структура таблицы `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(180) NOT NULL,
  `message` text NOT NULL,
  `status` enum('new','read','closed') NOT NULL DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `favorites`
--

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `opportunity_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `guides`
--

CREATE TABLE `guides` (
  `id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `category` varchar(100) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `guides`
--

INSERT INTO `guides` (`id`, `title`, `category`, `content`, `created_at`) VALUES
(1, 'Cum alegi oportunitatea IT potrivită', 'Carieră IT', 'Verifică direcția tehnică, nivelul cerut, tehnologiile, formatul de lucru, deadline-ul și rezultatul pe care îl poți obține. Alege oportunități compatibile cu portofoliul și obiectivele tale.', '2026-06-17 19:12:05'),
(2, 'Structura unei propuneri pentru un proiect software', 'Proiecte IT', 'O propunere tehnică bună include problema, utilizatorii, soluția software, stack-ul, arhitectura, planul de lucru, echipa, bugetul și indicatorii măsurabili.', '2026-06-17 19:12:05'),
(3, 'Pregătirea pentru un internship IT', 'Internship', 'Pregătește un CV scurt, proiecte pe GitHub, un portofoliu funcțional, bazele tehnice ale rolului și exemple clare despre modul în care ai rezolvat probleme.', '2026-06-17 19:12:05'),
(4, 'Greșeli frecvente în aplicațiile pentru granturi IT', 'Granturi IT', 'Evită obiectivele vagi, MVP-ul prea mare, bugetul nejustificat, lipsa analizei riscurilor tehnice și indicatorii care nu pot fi măsurați.', '2026-06-17 19:12:05');

-- --------------------------------------------------------

--
-- Структура таблицы `opportunities`
--

CREATE TABLE `opportunities` (
  `id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `category_id` int(11) NOT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `type` varchar(80) NOT NULL,
  `region` varchar(100) NOT NULL,
  `country` varchar(100) NOT NULL,
  `deadline` date DEFAULT NULL,
  `budget` varchar(100) DEFAULT NULL,
  `description` text NOT NULL,
  `requirements` text DEFAULT NULL,
  `status` enum('pending','approved','rejected','closed') NOT NULL DEFAULT 'pending',
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `opportunities`
--

INSERT INTO `opportunities` (`id`, `title`, `category_id`, `organization_id`, `type`, `region`, `country`, `deadline`, `budget`, `description`, `requirements`, `status`, `featured`, `user_id`, `created_at`) VALUES
(1, 'Grant pentru startup-uri cloud și inteligență artificială', 1, 1, 'Grant', 'Global', 'Online', '2026-09-15', 'Credite cloud și mentorat', 'Program pentru echipe care dezvoltă produse SaaS, soluții AI, automatizări sau platforme digitale și au nevoie de infrastructură cloud și consultanță tehnică.', 'MVP funcțional, prezentarea echipei, arhitectură tehnică și plan de dezvoltare pentru următoarele 6 luni.', 'approved', 1, NULL, '2026-06-17 19:12:05'),
(2, 'Internship Software Engineering pentru studenți', 3, 2, 'Internship', 'Europa', 'România', '2026-08-20', 'Stagiu remunerat', 'Internship pentru studenți interesați de dezvoltare web, algoritmi, testare automată și lucrul într-o echipă de produs.', 'CV, GitHub sau portofoliu, cunoștințe de programare și limba engleză la nivel conversațional.', 'approved', 1, NULL, '2026-06-17 19:12:05'),
(3, 'Voluntariat pentru dezvoltarea unei platforme civice', 2, 5, 'Voluntariat', 'Moldova', 'Moldova', '2026-10-01', 'Experiență și mentorat', 'Echipă de voluntari pentru dezvoltarea unei aplicații web destinate raportării problemelor comunitare și vizualizării datelor publice.', 'HTML, CSS, JavaScript, PHP, UI/UX, QA sau disponibilitate pentru documentare și management de proiect.', 'approved', 1, NULL, '2026-06-17 19:12:05'),
(4, 'Proiect open-source pentru automatizarea fluxurilor GitHub', 4, 3, 'Proiect', 'Global', 'Online', '2026-11-10', 'Open-source', 'Colaborare la un instrument care automatizează verificările, etichetarea issue-urilor și generarea rapoartelor pentru repository-uri publice.', 'Git, GitHub Actions, JavaScript sau Python și respectarea regulilor de contribuție open-source.', 'approved', 0, NULL, '2026-06-17 19:12:05'),
(5, 'Training Full-Stack Web Development', 5, 4, 'Training', 'Moldova', 'Moldova', '2026-08-30', 'Locuri gratuite și cu taxă', 'Program practic despre HTML, CSS, JavaScript, PHP, MySQL, Git și publicarea unei aplicații web.', 'Laptop personal, cunoștințe digitale de bază și disponibilitate pentru proiecte practice.', 'approved', 1, NULL, '2026-06-17 19:12:05'),
(6, 'Mentorat individual pentru portofoliu frontend', 4, 6, 'Proiect', 'Moldova', 'Online', '2026-12-15', 'Gratuit pentru 3 participanți', 'Sesiuni individuale pentru îmbunătățirea unui proiect frontend, organizarea GitHub-ului și pregătirea prezentării pentru interviu.', 'Un proiect realizat în HTML, CSS sau JavaScript și disponibilitate pentru feedback săptămânal.', 'approved', 0, 2, '2026-06-17 19:12:05'),
(7, 'Program cloud pentru dezvoltatori juniori', 5, 7, 'Training', 'Global', 'Online', '2026-08-15', 'Acces gratuit la resurse', 'Program online despre servicii cloud, găzduirea aplicațiilor web, baze de date și configurarea infrastructurii.', 'Cunoștințe de bază despre programare și disponibilitate pentru activități practice.', 'approved', 1, NULL, '2026-06-17 19:17:46'),
(8, 'Training introductiv în inteligență artificială', 5, 8, 'Training', 'Global', 'Online', '2026-09-10', 'Gratuit', 'Curs introductiv despre inteligență artificială, machine learning, analiza datelor și utilizarea responsabilă a tehnologiilor AI.', 'Cont pe platformă și cunoștințe digitale de bază.', 'approved', 1, NULL, '2026-06-17 19:17:46'),
(9, 'Internship în securitate cibernetică și rețelistică', 3, 9, 'Internship', 'Europa', 'Online', '2026-08-25', 'Stagiu educațional', 'Program pentru studenți interesați de configurarea rețelelor, securitate, identificarea vulnerabilităților și administrarea sistemelor.', 'Cunoștințe de bază despre rețele, TCP/IP și sisteme de operare.', 'approved', 0, NULL, '2026-06-17 19:17:46'),
(10, 'Academie practică de baze de date SQL', 5, 10, 'Training', 'Global', 'Online', '2026-10-05', 'Acces educațional', 'Program despre proiectarea bazelor de date, SQL, relații între tabele, interogări și administrarea datelor.', 'Cunoștințe elementare de programare și acces la un calculator.', 'approved', 0, NULL, '2026-06-17 19:17:46'),
(11, 'Voluntariat pentru un proiect web open-source', 2, 11, 'Voluntariat', 'Global', 'Online', '2026-11-01', 'Experiență open-source', 'Colaborare la dezvoltarea și testarea unei aplicații web open-source pentru promovarea accesului liber la informație.', 'HTML, CSS, JavaScript, testare software, documentare sau design UI/UX.', 'approved', 1, NULL, '2026-06-17 19:17:46'),
(12, 'Proiect open-source pentru automatizarea proceselor DevOps', 4, 12, 'Proiect', 'Global', 'Online', '2026-12-01', 'Open-source', 'Proiect colaborativ pentru automatizarea testării, integrării continue și publicării aplicațiilor software.', 'Git, Linux, Docker, GitHub Actions sau disponibilitate pentru învățare.', 'approved', 0, NULL, '2026-06-17 19:17:46'),
(13, 'Program de mentorat pentru cariera în IT', 4, 13, 'Proiect', 'Moldova', 'Moldova', '2026-09-20', 'Mentorat gratuit', 'Program de mentorat despre alegerea specializării IT, dezvoltarea portofoliului, GitHub, CV și pregătirea pentru interviuri.', 'Interes pentru domeniul IT și disponibilitate pentru participarea la sesiuni.', 'approved', 1, NULL, '2026-06-17 19:17:46'),
(14, 'Grant pentru un prototip de aplicație digitală', 1, 14, 'Grant', 'Moldova', 'Moldova', '2026-10-15', 'Până la 5000 EUR', 'Sprijin pentru dezvoltarea unui MVP în domeniul educației digitale, automatizării, serviciilor online sau aplicațiilor mobile.', 'Descrierea ideii, problema identificată, echipa, prototipul și planul tehnic.', 'approved', 1, NULL, '2026-06-17 19:17:46'),
(15, 'Internship Junior Software Developer', 3, 15, 'Internship', 'Europa', 'Moldova', '2026-08-31', 'Stagiu remunerat', 'Internship pentru dezvoltarea competențelor în programare, lucrul cu Git, testare, baze de date și colaborarea în echipe Agile.', 'CV, proiecte personale, GitHub și cunoștințe de bază într-un limbaj de programare.', 'approved', 1, NULL, '2026-06-17 19:17:46'),
(16, 'Mentorat pentru dezvoltarea unui API în PHP', 4, 16, 'Proiect', 'Moldova', 'Online', '2026-11-30', 'Gratuit pentru 5 participanți', 'Program individual pentru dezvoltarea unui API REST folosind PHP, MySQL, autentificare și operații CRUD.', 'Cunoștințe de bază PHP, MySQL și existența unui proiect personal.', 'approved', 0, NULL, '2026-06-17 19:17:46');

-- --------------------------------------------------------

--
-- Структура таблицы `organizations`
--

CREATE TABLE `organizations` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `type` varchar(80) NOT NULL,
  `country` varchar(100) NOT NULL,
  `website` varchar(200) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `description` text NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'approved',
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `organizations`
--

INSERT INTO `organizations` (`id`, `name`, `type`, `country`, `website`, `email`, `description`, `status`, `user_id`, `created_at`) VALUES
(1, 'Microsoft for Startups', 'Finanțator IT', 'Statele Unite', 'https://www.microsoft.com/startups', NULL, 'Program și ecosistem pentru startup-uri tehnologice care dezvoltă produse cloud, AI și soluții software scalabile.', 'approved', NULL, '2026-06-17 19:12:05'),
(2, 'Google for Developers', 'Companie IT', 'Statele Unite', 'https://developers.google.com', NULL, 'Resurse, comunități și programe pentru dezvoltatori care lucrează cu tehnologii web, mobile, cloud și inteligență artificială.', 'approved', NULL, '2026-06-17 19:12:05'),
(3, 'GitHub', 'Companie IT', 'Statele Unite', 'https://github.com', NULL, 'Platformă pentru colaborare software, proiecte open-source, controlul versiunilor și dezvoltarea portofoliului tehnic.', 'approved', NULL, '2026-06-17 19:12:05'),
(4, 'Tekwill', 'Instituție educațională IT', 'Moldova', 'https://tekwill.md', NULL, 'Hub tehnologic din Moldova care susține educația digitală, startup-urile, comunitățile și dezvoltarea competențelor IT.', 'approved', NULL, '2026-06-17 19:12:05'),
(5, 'Code for Moldova', 'ONG / Comunitate IT', 'Moldova', 'https://code4.md', NULL, 'Comunitate civică de tehnologie care dezvoltă produse digitale și conectează voluntari IT cu proiecte cu impact.', 'approved', NULL, '2026-06-17 19:12:05'),
(6, 'Elena Rusu - Mentor Frontend', 'Personal', 'Moldova', NULL, 'elena.mentor@example.com', 'Persoană independentă care oferă mentorat pentru HTML, CSS, JavaScript, GitHub și pregătirea portofoliului junior.', 'approved', 2, '2026-06-17 19:12:05'),
(7, 'Amazon Web Services', 'Companie cloud', 'Statele Unite', 'https://aws.amazon.com', NULL, 'Platformă cloud care oferă servicii de infrastructură, baze de date, securitate, inteligență artificială și instrumente pentru dezvoltatori.', 'approved', NULL, '2026-06-17 19:17:23'),
(8, 'IBM SkillsBuild', 'Platformă educațională IT', 'Statele Unite', 'https://skillsbuild.org', NULL, 'Platformă educațională cu resurse pentru inteligență artificială, cloud computing, securitate cibernetică și competențe profesionale.', 'approved', NULL, '2026-06-17 19:17:23'),
(9, 'Cisco Networking Academy', 'Instituție educațională IT', 'Statele Unite', 'https://www.netacad.com', NULL, 'Program educațional specializat în rețelistică, securitate cibernetică, Linux, programare și administrarea infrastructurii IT.', 'approved', NULL, '2026-06-17 19:17:23'),
(10, 'Oracle Academy', 'Instituție educațională IT', 'Statele Unite', 'https://academy.oracle.com', NULL, 'Program educațional orientat spre baze de date, Java, dezvoltare software, cloud și tehnologii enterprise.', 'approved', NULL, '2026-06-17 19:17:23'),
(11, 'Mozilla Foundation', 'Fundație open-source', 'Statele Unite', 'https://foundation.mozilla.org', NULL, 'Organizație care susține internetul deschis, confidențialitatea, proiectele open-source și educația digitală.', 'approved', NULL, '2026-06-17 19:17:23'),
(12, 'Linux Foundation', 'Fundație open-source', 'Statele Unite', 'https://www.linuxfoundation.org', NULL, 'Organizație care susține proiecte open-source, Linux, cloud native, securitate și colaborarea dintre dezvoltatori.', 'approved', NULL, '2026-06-17 19:17:23'),
(13, 'Women in Tech Moldova', 'Comunitate IT', 'Moldova', 'https://womenintech.md', NULL, 'Comunitate care susține educația, mentoratul, dezvoltarea profesională și participarea femeilor în industria IT.', 'approved', NULL, '2026-06-17 19:17:23'),
(14, 'Orange Digital Center Moldova', 'Centru educațional IT', 'Moldova', 'https://digitalcenter.orange.md', NULL, 'Centru pentru educație digitală, programare, antreprenoriat tehnologic și dezvoltarea proiectelor inovatoare.', 'approved', NULL, '2026-06-17 19:17:23'),
(15, 'Endava', 'Companie IT', 'Moldova', 'https://www.endava.com', NULL, 'Companie internațională de servicii IT specializată în dezvoltare software, consultanță, testare și transformare digitală.', 'approved', NULL, '2026-06-17 19:17:23'),
(16, 'Andrei Popa - Mentor Backend', 'Personal', 'Moldova', NULL, 'andrei.backend@example.com', 'Mentor independent care oferă suport pentru PHP, MySQL, API-uri REST, Git și dezvoltarea proiectelor backend.', 'approved', NULL, '2026-06-17 19:17:23');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `username` varchar(80) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `status` enum('active','blocked') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `username`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'Administrator AidConnect', 'admin@aidconnect.local', 'admin', '$2y$12$kajNiOV9/aAtRF3uQ0fA7uugf5Wom.YX8TjFAryIB0kkwEEhZma1O', 'admin', 'active', '2026-06-17 19:12:05'),
(2, 'Utilizator Demo', 'demo@aidconnect.local', NULL, '$2y$12$XQ2Y3ouNTYlBVOzXOgJqCuiYXW1oqy28paJz7p/HnaQZnFFTnTAaS', 'user', 'active', '2026-06-17 19:12:05');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_application` (`user_id`,`opportunity_id`),
  ADD KEY `opportunity_id` (`opportunity_id`);

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Индексы таблицы `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_favorite` (`user_id`,`opportunity_id`),
  ADD KEY `opportunity_id` (`opportunity_id`);

--
-- Индексы таблицы `guides`
--
ALTER TABLE `guides`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `opportunities`
--
ALTER TABLE `opportunities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `organization_id` (`organization_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `organizations`
--
ALTER TABLE `organizations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `guides`
--
ALTER TABLE `guides`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `opportunities`
--
ALTER TABLE `opportunities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT для таблицы `organizations`
--
ALTER TABLE `organizations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`opportunity_id`) REFERENCES `opportunities` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`opportunity_id`) REFERENCES `opportunities` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `opportunities`
--
ALTER TABLE `opportunities`
  ADD CONSTRAINT `opportunities_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `opportunities_ibfk_2` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `opportunities_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `organizations`
--
ALTER TABLE `organizations`
  ADD CONSTRAINT `organizations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
