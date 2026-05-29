-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Temps de generació: 17-05-2026 a les 07:53:49
-- Versió del servidor: 8.4.3
-- Versió de PHP: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de dades: `web_cms`
--

-- --------------------------------------------------------

--
-- Estructura de la taula `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de la taula `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de la taula `compositions`
--

CREATE TABLE `compositions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('pre-postre','postre','petit-fours') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'postre',
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Bolcament de dades per a la taula `compositions`
--

INSERT INTO `compositions` (`id`, `name`, `type`, `description`, `created_at`, `updated_at`) VALUES
(2, 'Escuma de Crema Catalana', 'postre', NULL, '2026-04-26 07:02:28', '2026-04-26 07:02:28'),
(3, 'Pa amb Oli i Xocolata', 'postre', NULL, '2026-05-08 05:47:41', '2026-05-08 05:47:41');

-- --------------------------------------------------------

--
-- Estructura de la taula `composition_recipe`
--

CREATE TABLE `composition_recipe` (
  `id` bigint UNSIGNED NOT NULL,
  `composition_id` bigint UNSIGNED NOT NULL,
  `recipe_id` bigint UNSIGNED NOT NULL,
  `quantity` decimal(10,3) NOT NULL DEFAULT '0.000',
  `unit` enum('kg','gr','Litre','ml','uni','c/S') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'gr',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Bolcament de dades per a la taula `composition_recipe`
--

INSERT INTO `composition_recipe` (`id`, `composition_id`, `recipe_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES
(5, 2, 6, 0.150, 'kg', '2026-04-26 07:08:29', '2026-04-26 07:53:32'),
(6, 2, 7, 0.100, 'kg', '2026-04-26 07:39:32', '2026-04-26 07:53:32'),
(7, 2, 8, 0.530, 'kg', '2026-04-26 07:53:32', '2026-04-26 07:53:32'),
(8, 3, 9, 0.120, 'kg', '2026-05-08 06:15:52', '2026-05-14 12:43:23'),
(9, 3, 10, 0.121, 'kg', '2026-05-08 06:15:52', '2026-05-14 12:43:23');

-- --------------------------------------------------------

--
-- Estructura de la taula `elaboration_steps`
--

CREATE TABLE `elaboration_steps` (
  `id` bigint UNSIGNED NOT NULL,
  `sub_elaboration` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recipe_id` bigint UNSIGNED NOT NULL,
  `step_number` int NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Bolcament de dades per a la taula `elaboration_steps`
--

INSERT INTO `elaboration_steps` (`id`, `sub_elaboration`, `recipe_id`, `step_number`, `description`, `photo`, `created_at`, `updated_at`) VALUES
(3, NULL, 6, 1, 'Escalfar la llet a 40ºC, afegir la gelatina, fosa al microones. Volcar damunt del praliné i barrejar amb batedor, Refredar a 25ºC.\r\nAfegir la nata semi muntada, en moviments envoltants. \r\nEscudellar en gotet fins a un terç', NULL, '2026-04-26 07:08:03', '2026-04-26 07:08:03'),
(5, NULL, 8, 1, 'Barregem tots els ingredients fins aconseguir una massa uniforme. Estenem la massa en una safata de forn en forma de llengües d\'uns 3 dits d\'ample i les espolsem amb sucre per sobre.\r\nPosem els belgues a coure fins el forn a 140ºC una hora o fins que quedin ben daurats i cruixents. \r\nUn cop freds, trenquem els belgues donant forma d\'escandalls de forma irregular.', NULL, '2026-04-26 07:53:00', '2026-04-26 07:53:00'),
(6, NULL, 7, 2, '-Arenar tot plegat\r\n-Estendre en safata amb silpain\r\n-Enfornar a 155ºC 20 min', NULL, '2026-05-08 05:41:12', '2026-05-08 05:41:12'),
(7, NULL, 9, 1, 'Bullim la llet amb la nata.', NULL, '2026-05-08 05:52:55', '2026-05-08 05:52:55'),
(8, NULL, 9, 2, 'Barregem el rovell amb el sucre en un bol i hi incorporem la llet amb la nata. Fem una crema anglesa pujant la mescla a 85ºC. Un cop fora el foc, ho ajuntem amb la xocolata.', NULL, '2026-05-08 05:52:55', '2026-05-08 05:52:55'),
(9, NULL, 9, 3, 'Passem la mescla pel túrmix per tal que quedi ben emulsionat i fi.', NULL, '2026-05-08 05:52:55', '2026-05-08 05:52:55'),
(10, NULL, 9, 4, 'Guardem en nevera en barqueta fins a l´hora del seu servei, tapat a pell.', NULL, '2026-05-08 05:52:55', '2026-05-08 05:52:55'),
(11, NULL, 10, 1, 'Posem a hidratar les fulles de gelatina. Repartim la cobertura de xocolata en una safata de forn amb paper sulfuritzat i el posem dins el forn a 145ºC durant 10 minuts fins que es torri i enfosqueixi una mica. Així aconseguim realitzar un maillard dels sucres presents en la xocolata.', NULL, '2026-05-08 06:06:10', '2026-05-08 06:06:10'),
(12, NULL, 10, 2, 'Bullim la llet amb la vainilla i la glucosa i ho passem per un colador. Incorporarem les cues de gelatina i les dissolem bé. Acte seguit hi aboquem la xocolata torrada i la fonem bé. Afegim la nata i deixem refredar la mescla a la nevera.', NULL, '2026-05-08 06:06:10', '2026-05-08 06:06:10'),
(13, NULL, 10, 3, 'Muntem la mescla amb la kitchen aid i la disposem en una màniga pastissera amb boquilla arrissada. Reservem', NULL, '2026-05-08 06:06:10', '2026-05-08 06:06:10'),
(14, NULL, 11, 1, 'Posem a escalfar tots els ingredients menys la gelatina. Un cop arrenqui a bullir, apartem del foc i hi incorporem la gelatina prèviament hidratada.', NULL, '2026-05-08 06:13:51', '2026-05-08 06:13:51'),
(15, NULL, 11, 2, 'Conservem en biberó dins la nevera fins al seu ús.', NULL, '2026-05-08 06:13:51', '2026-05-08 06:13:51'),
(16, NULL, 12, 1, 'Treballeu a la batedora seguint l\'ordre de la fórmula per a l\'edició d\'ingredients. Un cop homogeni i havent reposat, dividir en peces de 30 grams i enfornar a 170 º C 15 min.', NULL, '2026-05-08 06:35:12', '2026-05-08 06:35:12'),
(17, NULL, 13, 1, 'Muntem les clares amb el sucre fins arribar a punt de neu. Seguidament per separat blanquejarem els rovells amb el sucre corresponent i barrejarem el resultat, es a dir, incorporem les clares als rovells. Per últim incorporem la farina amb el resultat anterior i amb moviments suaus anirem fent una massa homogènia.', 'elaborations/r1GaHiqGVHbZvUxQbiEsDhlgNYbJzaFo9ru7Fmhe.png', '2026-05-09 06:31:18', '2026-05-09 06:35:30'),
(18, NULL, 14, 1, 'Agafarem la maquina d’amassar i l\'incorporarem la farina tamisada amb tots els altres ingredients menys el Llevat Premsat i la Mantega. Aquesta se li afegirà al final per donar una textura molt més elàstica a la massa.', NULL, '2026-05-10 05:33:15', '2026-05-10 05:34:39'),
(19, NULL, 15, 1, 'En primer de tot serà posar a bullir la llet amb la pell de llimona i la canyella.', NULL, '2026-05-10 05:45:49', '2026-05-10 05:45:49'),
(20, NULL, 15, 2, 'Prèviament hem reservat una mica de llet i l\'hem barrejat amb la resta d\'ingredients, es a dir, amb els ous, la mido i el sucre.', NULL, '2026-05-10 05:45:49', '2026-05-10 05:47:20'),
(21, NULL, 15, 3, 'El següent pas serà adjuntar la barreja i la treballarem fins aconseguir una crema homogènia. Hem d’estar al cas de que la crema no s\'agafi a les bores i que no es cremi.', NULL, '2026-05-10 05:45:49', '2026-05-10 05:47:20'),
(22, NULL, 16, 1, 'En primer lloc serà integrar tots els ingredients que formen la recepta amb excepció del greix i del llevat. Seguidament un cop amassat afegirem el llevat i incorporem la mantega per donar elasticitat.', NULL, '2026-05-10 05:53:48', '2026-05-10 05:53:48'),
(23, 'Xarop', 18, 1, 'Posarem dins d´un vol, el total d’aigua amb el sucre fins que bulli. (punt de bola fluixa)', NULL, '2026-05-10 06:39:19', '2026-05-10 08:02:54'),
(24, 'Gemma', 18, 2, 'Un cop ja feta la barreja entre el xarop i la part dels ous amb la maicena i la llimona, hem de\r\nbarrejar fins aconseguir una textura homogènia.', NULL, '2026-05-10 06:39:19', '2026-05-10 08:02:54'),
(25, 'Gemma', 18, 3, 'La mantega s´incorpora al final.', NULL, '2026-05-10 06:39:19', '2026-05-10 08:02:54'),
(26, 'Full Mantega', 19, 1, 'Integrem la farina, tant la forta com la fluixa totes dues. Afegim la Sal i anem incorporant l´aigua de mica en mica. Aquesta massa no porta res de llevat, amb el que significa que no ha de fermentar.', NULL, '2026-05-10 08:00:10', '2026-05-10 08:01:35'),
(27, 'Full Base', 19, 2, 'Integrarem els dos tipus de farina, tant la forta com la fluixa. Seguidament integrarem la sal i l´aigua. Finalment incorporarem el bloc de mantega i treballarem laminant la massa per que aquesta quan entri al forn creixi.', NULL, '2026-05-10 08:00:10', '2026-05-10 08:00:10'),
(28, 'Full Rapid', 19, 3, 'Posem tots els ingredients a la maquina d’amassar. Aquesta és la forma més ràpida de fer un full.', NULL, '2026-05-10 08:00:10', '2026-05-10 08:00:10');

-- --------------------------------------------------------

--
-- Estructura de la taula `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de la taula `ingredients`
--

CREATE TABLE `ingredients` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(8,3) NOT NULL,
  `measure_unit` enum('kg','Litre','uni','gr','ml','c/S') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Bolcament de dades per a la taula `ingredients`
--

INSERT INTO `ingredients` (`id`, `name`, `price`, `measure_unit`, `created_at`, `updated_at`) VALUES
(66, 'Farina de Força (360W)', 1.250, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(67, 'Farina Fluixa', 0.850, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(68, 'Sucre Blanc', 1.100, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(69, 'Sucre Llustre (Glas)', 2.100, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(70, 'Sal Fina', 0.600, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(71, 'Xocolata Negra 70%', 14.500, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(72, 'Xocolata amb Llet 35%', 12.800, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(73, 'Mantega de Cacau', 18.000, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(74, 'Mantega (82% MG)', 9.500, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(75, 'Nata per muntar (35% MG)', 4.200, 'Litre', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(76, 'Llet Sencera', 1.050, 'Litre', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(77, 'Ou Sencer Pasteuritzat', 3.200, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(78, 'Rovell d\'Ou', 6.500, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(79, 'Clara d\'Ou', 3.800, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(80, 'Gelatina en Fulles (Or)', 45.000, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(81, 'Agar-Agar en Pols', 65.000, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(82, 'Pectina NH', 75.000, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(83, 'Glucosa Líquida', 5.400, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(84, 'Trimoline (Sucre Invertit)', 6.200, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(85, 'Beina de Vainilla Bourbon', 3.500, 'uni', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(86, 'Extracte de Vainilla', 42.000, 'Litre', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(87, 'Llevat Fresc', 4.800, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(88, 'Llevat Químic', 8.500, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(89, 'Ametlla en Pols', 13.500, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(90, 'Avellana Torrada', 15.200, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(91, 'Xocolata Blanca 28%', 13.500, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(92, 'Cacau en Pols (Pur)', 15.000, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(93, 'Sucre Morè (de Canya)', 1.800, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(94, 'Fècula de Blat de Moro (Maizena)', 2.500, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(95, 'Formatge Mascarpone', 7.500, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(96, 'Formatge Crema (tipus Philadelphia)', 6.000, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(97, 'Llet Condensada', 3.500, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(98, 'Festuc Pelat (Pistatxo)', 25.000, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(99, 'Nou Pelada', 14.000, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(100, 'Pinyons Ibèrics', 65.000, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(101, 'Puré de Llimona', 8.500, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(102, 'Puré de Gerd', 10.200, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(103, 'Canyella en Pols', 18.000, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(104, 'Fondant Blanc', 4.500, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(105, 'Pasta d\'Ametlla (Massapà)', 12.000, 'kg', '2026-04-26 05:37:44', '2026-04-26 07:12:46'),
(106, 'Praliné d\'Ametlla (50%)', 14.500, 'kg', '2026-04-26 06:42:44', '2026-04-26 07:12:46'),
(107, 'Praliné d\'Avellana (50%)', 16.800, 'kg', '2026-04-26 06:42:44', '2026-04-26 07:12:46'),
(108, 'Praliné Mixt (Ametlla i Avellana 50%)', 15.500, 'kg', '2026-04-26 06:42:44', '2026-04-26 07:12:46'),
(109, 'Praliné de Nou Pecana (50%)', 28.000, 'kg', '2026-04-26 06:42:44', '2026-04-26 07:12:46'),
(110, 'Praliné de Festuc (Pistatxo) (50%)', 48.000, 'kg', '2026-04-26 06:42:44', '2026-04-26 07:12:46'),
(111, 'Praliné Pur d\'Avellana (70%)', 22.500, 'kg', '2026-04-26 06:42:44', '2026-04-26 07:12:46'),
(112, 'Pasta Pura d\'Avellana (100% sense sucre)', 26.000, 'kg', '2026-04-26 06:42:44', '2026-04-26 07:12:46'),
(113, 'Pera Conferència', 1.900, 'kg', '2026-04-26 07:12:46', '2026-04-26 07:12:46'),
(114, 'Maduixot (Maduixa)', 4.500, 'kg', '2026-04-26 07:12:46', '2026-04-26 07:12:46'),
(115, 'Gerd Fresc', 18.000, 'kg', '2026-04-26 07:12:46', '2026-04-26 07:12:46'),
(116, 'Nabiu Fresc', 16.000, 'kg', '2026-04-26 07:12:46', '2026-04-26 07:12:46'),
(117, 'Llimona', 1.800, 'kg', '2026-04-26 07:12:46', '2026-04-26 07:12:46'),
(118, 'Taronja per a suc', 1.200, 'kg', '2026-04-26 07:12:46', '2026-04-26 07:12:46'),
(119, 'Plàtan', 1.600, 'kg', '2026-04-26 07:12:46', '2026-04-26 07:12:46'),
(120, 'Mango', 3.500, 'kg', '2026-04-26 07:12:46', '2026-04-26 07:12:46'),
(121, 'Fruita de la Passió (Maracujà)', 8.000, 'kg', '2026-04-26 07:12:46', '2026-04-26 07:12:46'),
(122, 'Cirera Fresca', 6.500, 'kg', '2026-04-26 07:12:46', '2026-04-26 07:12:46'),
(123, 'Préssec', 2.800, 'kg', '2026-04-26 07:12:46', '2026-04-26 07:12:46'),
(124, 'Pinya Natural', 2.500, 'kg', '2026-04-26 07:12:46', '2026-04-26 07:12:46'),
(125, 'Figa Fresca', 5.500, 'kg', '2026-04-26 07:12:46', '2026-04-26 07:12:46'),
(126, 'Kiwi', 2.900, 'kg', '2026-04-26 07:12:46', '2026-04-26 07:12:46'),
(127, 'Cirera Amarena (en almívar)', 14.500, 'kg', '2026-04-26 07:12:46', '2026-04-26 07:12:46'),
(128, 'Sucre Moscovat', 1.900, 'kg', '2026-04-26 07:34:25', '2026-04-26 07:34:25'),
(129, 'Aigua', 0.000, 'Litre', '2026-05-08 06:10:24', '2026-05-10 09:03:11'),
(130, 'Llet amb Pols', 7.790, 'kg', '2026-05-10 05:30:51', '2026-05-10 05:30:51');

-- --------------------------------------------------------

--
-- Estructura de la taula `ingredient_recipe`
--

CREATE TABLE `ingredient_recipe` (
  `id` bigint UNSIGNED NOT NULL,
  `sub_elaboration` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recipe_id` bigint UNSIGNED NOT NULL,
  `ingredient_id` bigint UNSIGNED NOT NULL,
  `quantity` decimal(10,3) NOT NULL,
  `unit` enum('kg','gr','Litre','ml','uni','c/S') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Bolcament de dades per a la taula `ingredient_recipe`
--

INSERT INTO `ingredient_recipe` (`id`, `sub_elaboration`, `recipe_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES
(16, NULL, 6, 76, 0.050, 'kg', '2026-04-26 07:08:03', '2026-05-10 05:10:12'),
(17, NULL, 6, 75, 0.360, 'kg', '2026-04-26 07:08:03', '2026-05-10 05:10:12'),
(18, NULL, 6, 107, 0.180, 'kg', '2026-04-26 07:08:03', '2026-05-10 05:10:12'),
(19, NULL, 6, 80, 3.000, 'gr', '2026-04-26 07:08:03', '2026-05-10 05:10:12'),
(20, NULL, 7, 74, 0.075, 'kg', '2026-04-26 07:39:03', '2026-05-08 05:41:12'),
(21, NULL, 7, 93, 0.075, 'kg', '2026-04-26 07:39:03', '2026-05-08 05:41:12'),
(22, NULL, 7, 89, 0.075, 'kg', '2026-04-26 07:39:03', '2026-05-08 05:41:12'),
(23, NULL, 7, 67, 0.075, 'kg', '2026-04-26 07:39:03', '2026-05-08 05:41:12'),
(24, NULL, 8, 74, 0.100, 'kg', '2026-04-26 07:53:00', '2026-04-26 07:54:36'),
(25, NULL, 8, 68, 0.100, 'kg', '2026-04-26 07:53:00', '2026-04-26 07:54:36'),
(26, NULL, 8, 75, 0.130, 'kg', '2026-04-26 07:53:00', '2026-04-26 07:54:36'),
(27, NULL, 8, 67, 0.200, 'kg', '2026-04-26 07:53:00', '2026-04-26 07:54:36'),
(28, NULL, 8, 70, 3.000, 'gr', '2026-04-26 07:53:00', '2026-04-26 07:54:36'),
(34, NULL, 10, 91, 0.370, 'kg', '2026-05-08 06:06:09', '2026-05-08 06:06:09'),
(35, NULL, 10, 76, 0.250, 'Litre', '2026-05-08 06:06:09', '2026-05-08 06:06:09'),
(36, NULL, 10, 83, 12.000, 'gr', '2026-05-08 06:06:09', '2026-05-08 06:06:09'),
(37, NULL, 10, 80, 12.000, 'gr', '2026-05-08 06:06:09', '2026-05-08 06:06:09'),
(38, NULL, 10, 75, 0.500, 'kg', '2026-05-08 06:06:09', '2026-05-08 06:06:09'),
(39, NULL, 10, 85, 1.000, 'uni', '2026-05-08 06:06:09', '2026-05-08 06:06:09'),
(40, NULL, 11, 129, 0.150, 'Litre', '2026-05-08 06:13:51', '2026-05-08 06:58:13'),
(41, NULL, 11, 68, 0.200, 'kg', '2026-05-08 06:13:51', '2026-05-08 06:58:13'),
(42, NULL, 11, 92, 0.060, 'kg', '2026-05-08 06:13:51', '2026-05-08 06:58:13'),
(43, NULL, 11, 83, 0.100, 'kg', '2026-05-08 06:13:51', '2026-05-08 06:58:13'),
(44, NULL, 11, 80, 3.000, 'gr', '2026-05-08 06:13:51', '2026-05-08 06:58:13'),
(53, NULL, 13, 79, 0.535, 'kg', '2026-05-09 06:31:18', '2026-05-09 06:36:20'),
(54, NULL, 13, 68, 0.465, 'kg', '2026-05-09 06:31:18', '2026-05-09 06:36:20'),
(55, NULL, 13, 78, 0.300, 'kg', '2026-05-09 06:31:18', '2026-05-09 06:36:20'),
(56, NULL, 13, 68, 0.465, 'kg', '2026-05-09 06:31:18', '2026-05-09 06:36:20'),
(57, NULL, 13, 67, 0.670, 'kg', '2026-05-09 06:31:18', '2026-05-09 06:36:20'),
(58, NULL, 13, 88, 10.000, 'gr', '2026-05-09 06:31:18', '2026-05-09 06:36:20'),
(59, NULL, 14, 66, 1.000, 'kg', '2026-05-10 05:30:08', '2026-05-10 05:38:20'),
(60, NULL, 14, 129, 0.200, 'Litre', '2026-05-10 05:30:08', '2026-05-10 05:38:20'),
(61, NULL, 14, 68, 0.150, 'kg', '2026-05-10 05:30:08', '2026-05-10 05:38:20'),
(62, NULL, 14, 70, 15.000, 'gr', '2026-05-10 05:30:08', '2026-05-10 05:38:20'),
(63, NULL, 14, 87, 75.000, 'gr', '2026-05-10 05:30:08', '2026-05-10 05:38:20'),
(64, NULL, 14, 130, 50.000, 'gr', '2026-05-10 05:33:15', '2026-05-10 05:38:20'),
(65, NULL, 14, 77, 0.300, 'Litre', '2026-05-10 05:33:15', '2026-05-10 05:38:20'),
(66, NULL, 14, 74, 0.100, 'kg', '2026-05-10 05:33:15', '2026-05-10 05:38:21'),
(67, NULL, 14, 117, 1.000, 'c/S', '2026-05-10 05:33:15', '2026-05-10 05:38:21'),
(213, 'Full Mantega', 19, 66, 125.000, 'gr', '2026-05-10 08:01:35', '2026-05-10 08:01:35'),
(214, 'Full Mantega', 19, 67, 125.000, 'gr', '2026-05-10 08:01:35', '2026-05-10 08:01:35'),
(215, 'Full Mantega', 19, 70, 5.000, 'gr', '2026-05-10 08:01:35', '2026-05-10 08:01:35'),
(216, 'Full Mantega', 19, 129, 120.000, 'ml', '2026-05-10 08:01:35', '2026-05-10 08:01:35'),
(217, 'Full Mantega', 19, 74, 15.000, 'gr', '2026-05-10 08:01:35', '2026-05-10 08:01:35'),
(218, 'Full Base', 19, 66, 125.000, 'gr', '2026-05-10 08:01:35', '2026-05-10 08:01:35'),
(219, 'Full Base', 19, 67, 125.000, 'gr', '2026-05-10 08:01:35', '2026-05-10 08:01:35'),
(220, 'Full Base', 19, 129, 100.000, 'ml', '2026-05-10 08:01:35', '2026-05-10 08:01:35'),
(221, 'Full Base', 19, 70, 5.000, 'gr', '2026-05-10 08:01:35', '2026-05-10 08:01:35'),
(222, 'Full Rapid', 19, 66, 125.000, 'gr', '2026-05-10 08:01:35', '2026-05-10 08:01:35'),
(223, 'Full Rapid', 19, 67, 125.000, 'gr', '2026-05-10 08:01:35', '2026-05-10 08:01:35'),
(224, 'Full Rapid', 19, 129, 150.000, 'gr', '2026-05-10 08:01:35', '2026-05-10 08:01:35'),
(225, 'Full Rapid', 19, 70, 5.000, 'gr', '2026-05-10 08:01:35', '2026-05-10 08:01:35'),
(232, NULL, 16, 66, 1.000, 'kg', '2026-05-10 08:10:50', '2026-05-10 08:10:50'),
(233, NULL, 16, 77, 300.000, 'gr', '2026-05-10 08:10:50', '2026-05-10 08:10:50'),
(234, NULL, 16, 68, 200.000, 'gr', '2026-05-10 08:10:50', '2026-05-10 08:10:50'),
(235, NULL, 16, 74, 200.000, 'gr', '2026-05-10 08:10:50', '2026-05-10 08:10:50'),
(236, NULL, 16, 76, 100.000, 'gr', '2026-05-10 08:10:50', '2026-05-10 08:10:50'),
(237, NULL, 16, 129, 100.000, 'ml', '2026-05-10 08:10:50', '2026-05-10 08:10:50'),
(238, NULL, 16, 87, 40.000, 'gr', '2026-05-10 08:10:50', '2026-05-10 08:10:50'),
(239, NULL, 16, 70, 20.000, 'gr', '2026-05-10 08:10:50', '2026-05-10 08:10:50'),
(240, 'Xarop', 18, 129, 125.000, 'ml', '2026-05-10 09:01:54', '2026-05-10 09:01:54'),
(241, 'Xarop', 18, 68, 180.000, 'gr', '2026-05-10 09:01:54', '2026-05-10 09:01:54'),
(242, 'Gemma', 18, 77, 190.000, 'ml', '2026-05-10 09:01:54', '2026-05-10 09:01:54'),
(243, 'Gemma', 18, 94, 7.000, 'gr', '2026-05-10 09:01:54', '2026-05-10 09:01:54'),
(244, 'Gemma', 18, 74, 30.000, 'gr', '2026-05-10 09:01:54', '2026-05-10 09:01:54'),
(245, 'Gemma', 18, 117, 1.000, 'c/S', '2026-05-10 09:01:54', '2026-05-10 09:01:54'),
(264, NULL, 9, 76, 0.050, 'Litre', '2026-05-14 13:01:25', '2026-05-14 13:01:25'),
(265, NULL, 9, 75, 0.050, 'Litre', '2026-05-14 13:01:25', '2026-05-14 13:01:25'),
(266, NULL, 9, 78, 0.020, 'kg', '2026-05-14 13:01:25', '2026-05-14 13:01:25'),
(267, NULL, 9, 68, 0.005, 'kg', '2026-05-14 13:01:25', '2026-05-14 13:01:25'),
(268, NULL, 9, 71, 0.040, 'kg', '2026-05-14 13:01:25', '2026-05-14 13:01:25'),
(281, NULL, 15, 76, 10.000, 'Litre', '2026-05-15 06:38:02', '2026-05-15 06:38:02'),
(282, NULL, 15, 78, 1200.000, 'ml', '2026-05-15 06:38:02', '2026-05-15 06:38:02'),
(283, NULL, 15, 94, 800.000, 'gr', '2026-05-15 06:38:02', '2026-05-15 06:38:02'),
(284, NULL, 15, 68, 1500.000, 'gr', '2026-05-15 06:38:02', '2026-05-15 06:38:02'),
(285, NULL, 15, 117, 10.000, 'c/S', '2026-05-15 06:38:02', '2026-05-15 06:38:02'),
(286, NULL, 15, 103, 10.000, 'c/S', '2026-05-15 06:38:02', '2026-05-15 06:38:02'),
(287, NULL, 12, 74, 0.008, 'kg', '2026-05-16 03:57:09', '2026-05-16 03:57:09'),
(288, NULL, 12, 93, 0.015, 'kg', '2026-05-16 03:57:09', '2026-05-16 03:57:09'),
(289, NULL, 12, 103, 0.033, 'c/S', '2026-05-16 03:57:09', '2026-05-16 03:57:09'),
(290, NULL, 12, 77, 0.067, 'uni', '2026-05-16 03:57:09', '2026-05-16 03:57:09'),
(291, NULL, 12, 67, 0.015, 'kg', '2026-05-16 03:57:09', '2026-05-16 03:57:09'),
(292, NULL, 12, 88, 0.033, 'c/S', '2026-05-16 03:57:09', '2026-05-16 03:57:09'),
(293, NULL, 12, 116, 0.003, 'kg', '2026-05-16 03:57:09', '2026-05-16 03:57:09'),
(294, NULL, 12, 91, 0.008, 'kg', '2026-05-16 03:57:09', '2026-05-16 03:57:09');

-- --------------------------------------------------------

--
-- Estructura de la taula `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de la taula `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de la taula `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Bolcament de dades per a la taula `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_04_25_000001_create_ingredients_table', 2),
(5, '2026_04_25_000002_create_recipes_table', 2),
(6, '2026_04_25_000003_create_elaboration_steps_table', 2),
(7, '2026_04_25_000004_create_ingredient_recipe_table', 2),
(8, '2026_04_26_000001_create_compositions_table', 3),
(9, '2026_04_26_000002_create_composition_recipe_table', 3),
(10, '2026_04_26_000003_add_quantity_and_unit_to_composition_recipe_table', 4),
(11, '2026_04_26_000004_add_technical_params_to_recipes_table', 5),
(12, '2026_05_10_000000_add_sub_elaboration_to_recipes_tables', 6);

-- --------------------------------------------------------

--
-- Estructura de la taula `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de la taula `recipes`
--

CREATE TABLE `recipes` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Bescuits, Pà de Pessic i Masses Fornejades',
  `prep_time` int DEFAULT NULL,
  `cook_time` int DEFAULT NULL,
  `oven_temp` int DEFAULT NULL,
  `difficulty` enum('Bàsic','Mitja','Avançat') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Mitja',
  `portions` int NOT NULL DEFAULT '1',
  `allergens` json DEFAULT NULL,
  `shelf_life` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `technical_params` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Bolcament de dades per a la taula `recipes`
--

INSERT INTO `recipes` (`id`, `title`, `category`, `prep_time`, `cook_time`, `oven_temp`, `difficulty`, `portions`, `allergens`, `shelf_life`, `technical_params`, `created_at`, `updated_at`) VALUES
(6, 'Mousse de Praliné', 'Mousses, Bavaroises i Semifreds', NULL, NULL, NULL, 'Mitja', 10, '[]', NULL, '{\"t1\": null, \"t2\": null, \"t3\": null, \"brix\": null, \"baume\": null, \"emulsion\": \"No\", \"base_temp\": \"25\", \"oven_vent\": \"Tancat\", \"room_temp\": null, \"work_temp\": null, \"dough_temp\": null, \"glaze_rest\": null, \"knead_fast\": null, \"knead_slow\": null, \"piece_temp\": null, \"sugar_temp\": null, \"bathing_temp\": null, \"proofer_temp\": null, \"resting_time\": null, \"service_temp\": null, \"freezing_time\": null, \"room_humidity\": null, \"steam_seconds\": null, \"demolding_temp\": \"Tebi\", \"proofer_humidity\": null, \"bulk_fermentation\": null, \"final_fermentation\": null, \"pasteurization_temp\": null}', '2026-04-26 07:08:03', '2026-05-10 05:10:12'),
(7, 'Crumble', 'Pasta de té', 10, 20, 155, 'Mitja', 10, '[\"Gluten\", \"Làctics\"]', NULL, '{\"t1\": null, \"t2\": null, \"t3\": null, \"brix\": null, \"baume\": null, \"emulsion\": \"No\", \"base_temp\": null, \"oven_vent\": \"Tancat\", \"room_temp\": null, \"work_temp\": null, \"dough_temp\": null, \"glaze_rest\": null, \"knead_fast\": null, \"knead_slow\": null, \"piece_temp\": null, \"sugar_temp\": null, \"bathing_temp\": null, \"proofer_temp\": null, \"resting_time\": null, \"service_temp\": null, \"freezing_time\": null, \"room_humidity\": null, \"steam_seconds\": null, \"demolding_temp\": \"Tebi\", \"proofer_humidity\": null, \"bulk_fermentation\": null, \"final_fermentation\": null, \"pasteurization_temp\": null}', '2026-04-26 07:39:03', '2026-05-08 05:41:12'),
(8, 'Belgues de Sabadell', 'Bescuits, Pà de Pessic i Masses Fornejades', NULL, 60, 140, 'Mitja', 10, '[\"Gluten\", \"Làctics\"]', NULL, '{\"t1\": null, \"t2\": null, \"t3\": null, \"brix\": null, \"baume\": null, \"emulsion\": \"No\", \"base_temp\": null, \"oven_vent\": \"Obert\", \"room_temp\": null, \"work_temp\": null, \"dough_temp\": null, \"glaze_rest\": null, \"knead_fast\": null, \"knead_slow\": null, \"piece_temp\": null, \"sugar_temp\": null, \"bathing_temp\": null, \"proofer_temp\": null, \"resting_time\": null, \"service_temp\": null, \"freezing_time\": null, \"room_humidity\": null, \"steam_seconds\": null, \"demolding_temp\": \"Calent\", \"proofer_humidity\": null, \"bulk_fermentation\": null, \"final_fermentation\": null, \"pasteurization_temp\": null}', '2026-04-26 07:53:00', '2026-04-26 07:54:36'),
(9, 'Ganache de Xocolata Negra', 'Cremes, Farcits i Ganaches', 90, NULL, NULL, 'Mitja', 1, '[\"Gluten\", \"Ous\", \"Làctics\"]', NULL, '{\"t1\": null, \"t2\": null, \"t3\": null, \"brix\": null, \"baume\": null, \"emulsion\": \"No\", \"base_temp\": null, \"oven_vent\": \"Tancat\", \"room_temp\": null, \"work_temp\": null, \"dough_temp\": null, \"glaze_rest\": null, \"knead_fast\": null, \"knead_slow\": null, \"piece_temp\": null, \"sugar_temp\": null, \"bathing_temp\": null, \"proofer_temp\": null, \"resting_time\": null, \"service_temp\": null, \"freezing_time\": null, \"room_humidity\": null, \"steam_seconds\": null, \"demolding_temp\": \"Tebi\", \"proofer_humidity\": null, \"bulk_fermentation\": null, \"final_fermentation\": null, \"pasteurization_temp\": \"85\"}', '2026-05-08 05:52:55', '2026-05-14 13:01:25'),
(10, 'Ganache Muntada de Xocolata Blanca Torrada', 'Cremes, Farcits i Ganaches', NULL, NULL, NULL, 'Mitja', 10, '[\"Gluten\", \"Ous\", \"Làctics\"]', NULL, '{\"t1\": null, \"t2\": null, \"t3\": null, \"brix\": null, \"baume\": null, \"emulsion\": \"No\", \"base_temp\": null, \"oven_vent\": \"Tancat\", \"room_temp\": null, \"work_temp\": null, \"dough_temp\": null, \"glaze_rest\": null, \"knead_fast\": null, \"knead_slow\": null, \"piece_temp\": null, \"sugar_temp\": null, \"bathing_temp\": null, \"proofer_temp\": null, \"resting_time\": null, \"service_temp\": null, \"freezing_time\": null, \"room_humidity\": null, \"steam_seconds\": null, \"demolding_temp\": \"Tebi\", \"proofer_humidity\": null, \"bulk_fermentation\": null, \"final_fermentation\": null, \"pasteurization_temp\": \"0\"}', '2026-05-08 06:06:09', '2026-05-08 06:06:09'),
(11, 'Gelea de Cacau', 'Pasta de té', NULL, NULL, NULL, 'Mitja', 10, '[]', NULL, '{\"t1\": null, \"t2\": null, \"t3\": null, \"brix\": null, \"baume\": null, \"emulsion\": \"No\", \"base_temp\": null, \"oven_vent\": \"Tancat\", \"room_temp\": null, \"work_temp\": null, \"dough_temp\": null, \"glaze_rest\": null, \"knead_fast\": null, \"knead_slow\": null, \"piece_temp\": null, \"sugar_temp\": null, \"bathing_temp\": null, \"proofer_temp\": null, \"resting_time\": null, \"service_temp\": null, \"freezing_time\": null, \"room_humidity\": null, \"steam_seconds\": null, \"demolding_temp\": \"Tebi\", \"proofer_humidity\": null, \"bulk_fermentation\": null, \"final_fermentation\": null, \"pasteurization_temp\": null}', '2026-05-08 06:13:51', '2026-05-08 06:58:13'),
(12, 'Aràndanos i Xocolata Blanca', 'Pasta de té', NULL, 10, 180, 'Mitja', 1, '[\"Gluten\"]', NULL, '{\"t1\": null, \"t2\": null, \"t3\": null, \"brix\": null, \"baume\": null, \"emulsion\": \"No\", \"base_temp\": null, \"oven_vent\": \"Tancat\", \"room_temp\": null, \"work_temp\": null, \"dough_temp\": null, \"glaze_rest\": null, \"knead_fast\": null, \"knead_slow\": null, \"piece_temp\": null, \"sugar_temp\": null, \"bathing_temp\": null, \"proofer_temp\": null, \"resting_time\": null, \"service_temp\": null, \"freezing_time\": null, \"room_humidity\": null, \"steam_seconds\": null, \"demolding_temp\": \"Tebi\", \"proofer_humidity\": null, \"bulk_fermentation\": null, \"final_fermentation\": null, \"pasteurization_temp\": null}', '2026-05-08 06:35:12', '2026-05-16 03:57:09'),
(13, 'Planxa Pà de Pessic', 'Bescuits, Pà de Pessic i Masses Fornejades', NULL, 10, 180, 'Mitja', 2, '[\"Gluten\", \"Ous\", \"Làctics\"]', NULL, '{\"t1\": null, \"t2\": null, \"t3\": null, \"brix\": null, \"baume\": null, \"emulsion\": \"No\", \"base_temp\": null, \"oven_vent\": \"Tancat\", \"room_temp\": null, \"work_temp\": null, \"dough_temp\": null, \"glaze_rest\": null, \"knead_fast\": null, \"knead_slow\": null, \"piece_temp\": null, \"sugar_temp\": null, \"bathing_temp\": null, \"proofer_temp\": null, \"resting_time\": null, \"service_temp\": null, \"freezing_time\": null, \"room_humidity\": null, \"steam_seconds\": null, \"demolding_temp\": \"Tebi\", \"proofer_humidity\": null, \"bulk_fermentation\": null, \"final_fermentation\": null, \"pasteurization_temp\": null}', '2026-05-09 06:31:18', '2026-05-09 06:36:20'),
(14, 'Briox', 'Pa, Brioixeria i Masses Fermentades', NULL, 10, 220, 'Mitja', 1, '[\"Gluten\", \"Ous\", \"Làctics\"]', NULL, '{\"t1\": null, \"t2\": null, \"t3\": null, \"brix\": null, \"baume\": null, \"emulsion\": \"No\", \"base_temp\": null, \"oven_vent\": \"Tancat\", \"room_temp\": null, \"work_temp\": null, \"dough_temp\": null, \"glaze_rest\": null, \"knead_fast\": null, \"knead_slow\": \"10\", \"piece_temp\": null, \"sugar_temp\": null, \"bathing_temp\": null, \"proofer_temp\": \"25\", \"resting_time\": null, \"service_temp\": null, \"freezing_time\": null, \"room_humidity\": null, \"steam_seconds\": null, \"demolding_temp\": \"Tebi\", \"proofer_humidity\": \"75\", \"bulk_fermentation\": null, \"final_fermentation\": \"0.8\", \"pasteurization_temp\": null}', '2026-05-10 05:30:08', '2026-05-10 05:38:20'),
(15, 'Crema Pastissera', 'Cremes, Farcits i Ganaches', NULL, NULL, NULL, 'Mitja', 50, '[\"Ous\", \"Làctics\"]', NULL, '{\"t1\": null, \"t2\": null, \"t3\": null, \"brix\": null, \"baume\": null, \"emulsion\": \"No\", \"base_temp\": null, \"oven_vent\": \"Tancat\", \"room_temp\": null, \"work_temp\": null, \"dough_temp\": null, \"glaze_rest\": null, \"knead_fast\": null, \"knead_slow\": null, \"piece_temp\": null, \"sugar_temp\": null, \"bathing_temp\": null, \"proofer_temp\": null, \"resting_time\": null, \"service_temp\": null, \"freezing_time\": null, \"room_humidity\": null, \"steam_seconds\": null, \"demolding_temp\": \"Tebi\", \"proofer_humidity\": null, \"bulk_fermentation\": null, \"final_fermentation\": null, \"pasteurization_temp\": null}', '2026-05-10 05:45:49', '2026-05-15 06:38:02'),
(16, 'Berlines', 'Pa, Brioixeria i Masses Fermentades', NULL, 3, 170, 'Mitja', 1, '[\"Gluten\", \"Ous\", \"Làctics\"]', NULL, '{\"t1\": null, \"t2\": null, \"t3\": null, \"brix\": null, \"baume\": null, \"emulsion\": \"No\", \"base_temp\": null, \"oven_vent\": \"Tancat\", \"room_temp\": null, \"work_temp\": null, \"dough_temp\": \"24\", \"glaze_rest\": null, \"knead_fast\": \"8\", \"knead_slow\": \"5\", \"piece_temp\": null, \"sugar_temp\": null, \"bathing_temp\": null, \"proofer_temp\": \"29.7\", \"resting_time\": null, \"service_temp\": null, \"freezing_time\": null, \"room_humidity\": null, \"steam_seconds\": \"0\", \"demolding_temp\": \"Tebi\", \"proofer_humidity\": \"80\", \"bulk_fermentation\": \"1\", \"final_fermentation\": \"1.5\", \"pasteurization_temp\": null}', '2026-05-10 05:53:48', '2026-05-10 08:10:50'),
(18, 'Gema Clara', 'Cremes, Farcits i Ganaches', NULL, NULL, NULL, 'Mitja', 10, '[\"Ous\", \"Làctics\"]', NULL, '{\"t1\": null, \"t2\": null, \"t3\": null, \"brix\": null, \"baume\": null, \"emulsion\": \"No\", \"base_temp\": null, \"oven_vent\": \"Tancat\", \"room_temp\": null, \"work_temp\": null, \"dough_temp\": null, \"glaze_rest\": null, \"knead_fast\": null, \"knead_slow\": null, \"piece_temp\": null, \"sugar_temp\": null, \"bathing_temp\": null, \"proofer_temp\": null, \"resting_time\": null, \"service_temp\": null, \"freezing_time\": null, \"room_humidity\": null, \"steam_seconds\": null, \"demolding_temp\": \"Tebi\", \"proofer_humidity\": null, \"bulk_fermentation\": null, \"final_fermentation\": null, \"pasteurization_temp\": \"85\"}', '2026-05-10 06:39:19', '2026-05-10 09:01:54'),
(19, 'MASSES DE FULL', 'Pa, Brioixeria i Masses Fermentades', NULL, 20, 190, 'Mitja', 1, '[]', NULL, '{\"t1\": null, \"t2\": null, \"t3\": null, \"brix\": null, \"baume\": null, \"emulsion\": \"No\", \"base_temp\": null, \"oven_vent\": \"Tancat\", \"room_temp\": null, \"work_temp\": null, \"dough_temp\": null, \"glaze_rest\": null, \"knead_fast\": null, \"knead_slow\": null, \"piece_temp\": null, \"sugar_temp\": null, \"bathing_temp\": null, \"proofer_temp\": null, \"resting_time\": null, \"service_temp\": null, \"freezing_time\": null, \"room_humidity\": null, \"steam_seconds\": null, \"demolding_temp\": \"Tebi\", \"proofer_humidity\": null, \"bulk_fermentation\": null, \"final_fermentation\": null, \"pasteurization_temp\": null}', '2026-05-10 07:33:20', '2026-05-10 08:01:35');

-- --------------------------------------------------------

--
-- Estructura de la taula `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Bolcament de dades per a la taula `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('f2Ug8L9q16tUn6vriCGTqnWQQjWooqMvmtIW57zF', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'eyJfdG9rZW4iOiJscDlUZkFVbGxBRWU3anJ5dW92T2JTcTZuZmNDbkxSVWNLWkJwa3ZkIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9yZWNpcGVzXC8xNlwvZWRpdCIsInJvdXRlIjoicmVjaXBlcy5lZGl0In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778834344),
('IDSeRAXWymAHFwd2X3vQjLZyHLcxCmqqpVE8bGl5', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'eyJfdG9rZW4iOiI0S2J5V0tidDVXelcxU1pQaW5HblBzYnpBQXN0ZGVtS053a3I4TTVwIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9yZWNpcGVzXC85XC9lZGl0Iiwicm91dGUiOiJyZWNpcGVzLmVkaXQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778770927),
('JmuqU6DyA5ih2Cju5UG9Xzv02S2RAVXh9WebP1Xa', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJhSFhDNDhBbU9PY3JtVXBwbzhOZWFNRkZXRWZrZkt2QmhVTFlGTzluIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdFwvd2ViLWNtc1wvcHVibGljXC9yZWNpcGVzXC8xM1wvcHJpbnQiLCJyb3V0ZSI6InJlY2lwZXMucHJpbnQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1778497592),
('SJTrLh06Rz8jYlSteK2wUoDiUyhQUlr2LkUCTuc7', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'eyJfdG9rZW4iOiJ2Q2M0UzR6cG9Jd2lRZjZUeEtvZTUzRnlJT3BHTEFqY1c5SEtGRUk5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9yZWNpcGVzXC8xNVwvZWRpdCIsInJvdXRlIjoicmVjaXBlcy5lZGl0In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1778411656),
('tqXsnkPWyFh4Gsyr7pqfjNI4NEpstwR98a4UjDbK', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'eyJfdG9rZW4iOiJ5cnY0dmFJeFNxTThGb2VjbFlaQWg2NExmR2VVdWdpRTMwRnB1dHNQIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9yZWNpcGVzXC8xMlwvZXNjYW5kYWxsIiwicm91dGUiOiJyZWNpcGVzLmVzY2FuZGFsbCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778912803),
('UhGFM8wbHiPktq5Ii4Gp8zCOsglnisp4QK7mrP47', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJwWFR1ejJsRnc5Yk5CUDJiSER1eU5qRmdvemk4cHhuU0RZU0NQdnQ5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdFwvd2ViLWNtc1wvcHVibGljIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1778497547);

-- --------------------------------------------------------

--
-- Estructura de la taula `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Índexs per a les taules bolcades
--

--
-- Índexs per a la taula `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Índexs per a la taula `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Índexs per a la taula `compositions`
--
ALTER TABLE `compositions`
  ADD PRIMARY KEY (`id`);

--
-- Índexs per a la taula `composition_recipe`
--
ALTER TABLE `composition_recipe`
  ADD PRIMARY KEY (`id`),
  ADD KEY `composition_recipe_composition_id_foreign` (`composition_id`),
  ADD KEY `composition_recipe_recipe_id_foreign` (`recipe_id`);

--
-- Índexs per a la taula `elaboration_steps`
--
ALTER TABLE `elaboration_steps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `elaboration_steps_recipe_id_foreign` (`recipe_id`);

--
-- Índexs per a la taula `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Índexs per a la taula `ingredients`
--
ALTER TABLE `ingredients`
  ADD PRIMARY KEY (`id`);

--
-- Índexs per a la taula `ingredient_recipe`
--
ALTER TABLE `ingredient_recipe`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ingredient_recipe_recipe_id_foreign` (`recipe_id`),
  ADD KEY `ingredient_recipe_ingredient_id_foreign` (`ingredient_id`);

--
-- Índexs per a la taula `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Índexs per a la taula `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Índexs per a la taula `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Índexs per a la taula `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Índexs per a la taula `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`id`);

--
-- Índexs per a la taula `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Índexs per a la taula `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT per les taules bolcades
--

--
-- AUTO_INCREMENT per la taula `compositions`
--
ALTER TABLE `compositions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT per la taula `composition_recipe`
--
ALTER TABLE `composition_recipe`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT per la taula `elaboration_steps`
--
ALTER TABLE `elaboration_steps`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT per la taula `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT per la taula `ingredients`
--
ALTER TABLE `ingredients`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=131;

--
-- AUTO_INCREMENT per la taula `ingredient_recipe`
--
ALTER TABLE `ingredient_recipe`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=295;

--
-- AUTO_INCREMENT per la taula `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT per la taula `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT per la taula `recipes`
--
ALTER TABLE `recipes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT per la taula `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Restriccions per a les taules bolcades
--

--
-- Restriccions per a la taula `composition_recipe`
--
ALTER TABLE `composition_recipe`
  ADD CONSTRAINT `composition_recipe_composition_id_foreign` FOREIGN KEY (`composition_id`) REFERENCES `compositions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `composition_recipe_recipe_id_foreign` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE CASCADE;

--
-- Restriccions per a la taula `elaboration_steps`
--
ALTER TABLE `elaboration_steps`
  ADD CONSTRAINT `elaboration_steps_recipe_id_foreign` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE CASCADE;

--
-- Restriccions per a la taula `ingredient_recipe`
--
ALTER TABLE `ingredient_recipe`
  ADD CONSTRAINT `ingredient_recipe_ingredient_id_foreign` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ingredient_recipe_recipe_id_foreign` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
