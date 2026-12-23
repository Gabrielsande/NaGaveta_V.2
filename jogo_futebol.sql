-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 09/12/2026 às 21:04
-- Versão do servidor: 10.11.19-MariaDB
-- Versão do PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `jogo_futebol`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `calendario`
--

CREATE TABLE `calendario` (
  `id` int(11) NOT NULL,
  `temporada_id` int(11) NOT NULL,
  `rodada` int(11) NOT NULL,
  `clube_casa_id` int(11) NOT NULL,
  `clube_fora_id` int(11) NOT NULL,
  `data_hora` datetime DEFAULT NULL,
  `local_partida` varchar(150) DEFAULT NULL,
  `gols_casa` int(11) DEFAULT NULL,
  `gols_fora` int(11) DEFAULT NULL,
  `status` enum('AGENDADA','EM_ANDAMENTO','FINALIZADA') DEFAULT 'AGENDADA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `calendario`
--

INSERT INTO `calendario` (`id`, `temporada_id`, `rodada`, `clube_casa_id`, `clube_fora_id`, `data_hora`, `local_partida`, `gols_casa`, `gols_fora`, `status`) VALUES
(1, 1, 1, 1, 12, '2026-12-05 16:00:00', 'Estádio do Flamengo', 2, 0, 'FINALIZADA'),
(2, 1, 1, 2, 11, '2026-12-05 18:30:00', 'Estádio do Corinthians', 2, 1, 'FINALIZADA'),
(3, 1, 1, 3, 10, '2026-12-05 21:00:00', 'Estádio do Palmeiras', 0, 0, 'FINALIZADA'),
(4, 1, 1, 4, 9, '2026-12-05 16:00:00', 'Estádio do São Paulo', 4, 5, 'FINALIZADA'),
(5, 1, 1, 5, 8, '2026-12-05 18:30:00', 'Estádio do Santos', 0, 2, 'FINALIZADA'),
(6, 1, 1, 6, 7, '2026-12-05 21:00:00', 'Estádio do Vasco', 1, 5, 'FINALIZADA'),
(7, 1, 2, 11, 1, '2026-12-12 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(8, 1, 2, 10, 12, '2026-12-12 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(9, 1, 2, 9, 2, '2026-12-12 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(10, 1, 2, 8, 3, '2026-12-12 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(11, 1, 2, 7, 4, '2026-12-12 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(12, 1, 2, 6, 5, '2026-12-12 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(13, 1, 3, 1, 10, '2026-12-19 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(14, 1, 3, 11, 9, '2026-12-19 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(15, 1, 3, 12, 8, '2026-12-19 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(16, 1, 3, 2, 7, '2026-12-19 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(17, 1, 3, 3, 6, '2026-12-19 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(18, 1, 3, 4, 5, '2026-12-19 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(19, 1, 4, 9, 1, '2026-12-26 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(20, 1, 4, 8, 10, '2026-12-26 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(21, 1, 4, 7, 11, '2026-12-26 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(22, 1, 4, 6, 12, '2026-12-26 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(23, 1, 4, 5, 2, '2026-12-26 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(24, 1, 4, 4, 3, '2026-12-26 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(25, 1, 5, 1, 8, '2027-01-02 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(26, 1, 5, 9, 7, '2027-01-02 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(27, 1, 5, 10, 6, '2027-01-02 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(28, 1, 5, 11, 5, '2027-01-02 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(29, 1, 5, 12, 4, '2027-01-02 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(30, 1, 5, 2, 3, '2027-01-02 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(31, 1, 6, 7, 1, '2027-01-09 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(32, 1, 6, 6, 8, '2027-01-09 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(33, 1, 6, 5, 9, '2027-01-09 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(34, 1, 6, 4, 10, '2027-01-09 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(35, 1, 6, 3, 11, '2027-01-09 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(36, 1, 6, 2, 12, '2027-01-09 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(37, 1, 7, 1, 6, '2027-01-16 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(38, 1, 7, 7, 5, '2027-01-16 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(39, 1, 7, 8, 4, '2027-01-16 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(40, 1, 7, 9, 3, '2027-01-16 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(41, 1, 7, 10, 2, '2027-01-16 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(42, 1, 7, 11, 12, '2027-01-16 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(43, 1, 8, 5, 1, '2027-01-23 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(44, 1, 8, 4, 6, '2027-01-23 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(45, 1, 8, 3, 7, '2027-01-23 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(46, 1, 8, 2, 8, '2027-01-23 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(47, 1, 8, 12, 9, '2027-01-23 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(48, 1, 8, 11, 10, '2027-01-23 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(49, 1, 9, 1, 4, '2027-01-30 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(50, 1, 9, 5, 3, '2027-01-30 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(51, 1, 9, 6, 2, '2027-01-30 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(52, 1, 9, 7, 12, '2027-01-30 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(53, 1, 9, 8, 11, '2027-01-30 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(54, 1, 9, 9, 10, '2027-01-30 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(55, 1, 10, 3, 1, '2027-02-06 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(56, 1, 10, 2, 4, '2027-02-06 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(57, 1, 10, 12, 5, '2027-02-06 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(58, 1, 10, 11, 6, '2027-02-06 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(59, 1, 10, 10, 7, '2027-02-06 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(60, 1, 10, 9, 8, '2027-02-06 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(61, 1, 11, 1, 2, '2027-02-13 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(62, 1, 11, 3, 12, '2027-02-13 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(63, 1, 11, 4, 11, '2027-02-13 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(64, 1, 11, 5, 10, '2027-02-13 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(65, 1, 11, 6, 9, '2027-02-13 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(66, 1, 11, 7, 8, '2027-02-13 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(67, 1, 12, 12, 1, '2027-02-20 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(68, 1, 12, 11, 2, '2027-02-20 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(69, 1, 12, 10, 3, '2027-02-20 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(70, 1, 12, 9, 4, '2027-02-20 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(71, 1, 12, 8, 5, '2027-02-20 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(72, 1, 12, 7, 6, '2027-02-20 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(73, 1, 13, 1, 11, '2027-02-27 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(74, 1, 13, 12, 10, '2027-02-27 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(75, 1, 13, 2, 9, '2027-02-27 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(76, 1, 13, 3, 8, '2027-02-27 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(77, 1, 13, 4, 7, '2027-02-27 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(78, 1, 13, 5, 6, '2027-02-27 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(79, 1, 14, 10, 1, '2027-03-06 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(80, 1, 14, 9, 11, '2027-03-06 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(81, 1, 14, 8, 12, '2027-03-06 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(82, 1, 14, 7, 2, '2027-03-06 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(83, 1, 14, 6, 3, '2027-03-06 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(84, 1, 14, 5, 4, '2027-03-06 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(85, 1, 15, 1, 9, '2027-03-13 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(86, 1, 15, 10, 8, '2027-03-13 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(87, 1, 15, 11, 7, '2027-03-13 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(88, 1, 15, 12, 6, '2027-03-13 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(89, 1, 15, 2, 5, '2027-03-13 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(90, 1, 15, 3, 4, '2027-03-13 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(91, 1, 16, 8, 1, '2027-03-20 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(92, 1, 16, 7, 9, '2027-03-20 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(93, 1, 16, 6, 10, '2027-03-20 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(94, 1, 16, 5, 11, '2027-03-20 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(95, 1, 16, 4, 12, '2027-03-20 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(96, 1, 16, 3, 2, '2027-03-20 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(97, 1, 17, 1, 7, '2027-03-27 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(98, 1, 17, 8, 6, '2027-03-27 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(99, 1, 17, 9, 5, '2027-03-27 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(100, 1, 17, 10, 4, '2027-03-27 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(101, 1, 17, 11, 3, '2027-03-27 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(102, 1, 17, 12, 2, '2027-03-27 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(103, 1, 18, 6, 1, '2027-04-03 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(104, 1, 18, 5, 7, '2027-04-03 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(105, 1, 18, 4, 8, '2027-04-03 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(106, 1, 18, 3, 9, '2027-04-03 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(107, 1, 18, 2, 10, '2027-04-03 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(108, 1, 18, 12, 11, '2027-04-03 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(109, 1, 19, 1, 5, '2027-04-10 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(110, 1, 19, 6, 4, '2027-04-10 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(111, 1, 19, 7, 3, '2027-04-10 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(112, 1, 19, 8, 2, '2027-04-10 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(113, 1, 19, 9, 12, '2027-04-10 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(114, 1, 19, 10, 11, '2027-04-10 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(115, 1, 20, 4, 1, '2027-04-17 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(116, 1, 20, 3, 5, '2027-04-17 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(117, 1, 20, 2, 6, '2027-04-17 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(118, 1, 20, 12, 7, '2027-04-17 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(119, 1, 20, 11, 8, '2027-04-17 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(120, 1, 20, 10, 9, '2027-04-17 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(121, 1, 21, 1, 3, '2027-04-24 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(122, 1, 21, 4, 2, '2027-04-24 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(123, 1, 21, 5, 12, '2027-04-24 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(124, 1, 21, 6, 11, '2027-04-24 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(125, 1, 21, 7, 10, '2027-04-24 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(126, 1, 21, 8, 9, '2027-04-24 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(127, 1, 22, 2, 1, '2027-05-01 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(128, 1, 22, 12, 3, '2027-05-01 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(129, 1, 22, 11, 4, '2027-05-01 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(130, 1, 22, 10, 5, '2027-05-01 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(131, 1, 22, 9, 6, '2027-05-01 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(132, 1, 22, 8, 7, '2027-05-01 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(133, 2, 1, 1, 12, '2026-12-12 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(134, 2, 1, 2, 11, '2026-12-12 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(135, 2, 1, 3, 10, '2026-12-12 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(136, 2, 1, 4, 9, '2026-12-12 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(137, 2, 1, 5, 8, '2026-12-12 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(138, 2, 1, 6, 7, '2026-12-12 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(139, 2, 2, 11, 1, '2026-12-19 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(140, 2, 2, 10, 12, '2026-12-19 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(141, 2, 2, 9, 2, '2026-12-19 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(142, 2, 2, 8, 3, '2026-12-19 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(143, 2, 2, 7, 4, '2026-12-19 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(144, 2, 2, 6, 5, '2026-12-19 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(145, 2, 3, 1, 10, '2026-12-26 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(146, 2, 3, 11, 9, '2026-12-26 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(147, 2, 3, 12, 8, '2026-12-26 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(148, 2, 3, 2, 7, '2026-12-26 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(149, 2, 3, 3, 6, '2026-12-26 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(150, 2, 3, 4, 5, '2026-12-26 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(151, 2, 4, 9, 1, '2027-01-02 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(152, 2, 4, 8, 10, '2027-01-02 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(153, 2, 4, 7, 11, '2027-01-02 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(154, 2, 4, 6, 12, '2027-01-02 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(155, 2, 4, 5, 2, '2027-01-02 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(156, 2, 4, 4, 3, '2027-01-02 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(157, 2, 5, 1, 8, '2027-01-09 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(158, 2, 5, 9, 7, '2027-01-09 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(159, 2, 5, 10, 6, '2027-01-09 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(160, 2, 5, 11, 5, '2027-01-09 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(161, 2, 5, 12, 4, '2027-01-09 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(162, 2, 5, 2, 3, '2027-01-09 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(163, 2, 6, 7, 1, '2027-01-16 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(164, 2, 6, 6, 8, '2027-01-16 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(165, 2, 6, 5, 9, '2027-01-16 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(166, 2, 6, 4, 10, '2027-01-16 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(167, 2, 6, 3, 11, '2027-01-16 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(168, 2, 6, 2, 12, '2027-01-16 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(169, 2, 7, 1, 6, '2027-01-23 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(170, 2, 7, 7, 5, '2027-01-23 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(171, 2, 7, 8, 4, '2027-01-23 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(172, 2, 7, 9, 3, '2027-01-23 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(173, 2, 7, 10, 2, '2027-01-23 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(174, 2, 7, 11, 12, '2027-01-23 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(175, 2, 8, 5, 1, '2027-01-30 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(176, 2, 8, 4, 6, '2027-01-30 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(177, 2, 8, 3, 7, '2027-01-30 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(178, 2, 8, 2, 8, '2027-01-30 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(179, 2, 8, 12, 9, '2027-01-30 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(180, 2, 8, 11, 10, '2027-01-30 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(181, 2, 9, 1, 4, '2027-02-06 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(182, 2, 9, 5, 3, '2027-02-06 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(183, 2, 9, 6, 2, '2027-02-06 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(184, 2, 9, 7, 12, '2027-02-06 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(185, 2, 9, 8, 11, '2027-02-06 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(186, 2, 9, 9, 10, '2027-02-06 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(187, 2, 10, 3, 1, '2027-02-13 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(188, 2, 10, 2, 4, '2027-02-13 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(189, 2, 10, 12, 5, '2027-02-13 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(190, 2, 10, 11, 6, '2027-02-13 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(191, 2, 10, 10, 7, '2027-02-13 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(192, 2, 10, 9, 8, '2027-02-13 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(193, 2, 11, 1, 2, '2027-02-20 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(194, 2, 11, 3, 12, '2027-02-20 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(195, 2, 11, 4, 11, '2027-02-20 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(196, 2, 11, 5, 10, '2027-02-20 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(197, 2, 11, 6, 9, '2027-02-20 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(198, 2, 11, 7, 8, '2027-02-20 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(199, 2, 12, 12, 1, '2027-02-27 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(200, 2, 12, 11, 2, '2027-02-27 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(201, 2, 12, 10, 3, '2027-02-27 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(202, 2, 12, 9, 4, '2027-02-27 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(203, 2, 12, 8, 5, '2027-02-27 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(204, 2, 12, 7, 6, '2027-02-27 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(205, 2, 13, 1, 11, '2027-03-06 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(206, 2, 13, 12, 10, '2027-03-06 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(207, 2, 13, 2, 9, '2027-03-06 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(208, 2, 13, 3, 8, '2027-03-06 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(209, 2, 13, 4, 7, '2027-03-06 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(210, 2, 13, 5, 6, '2027-03-06 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(211, 2, 14, 10, 1, '2027-03-13 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(212, 2, 14, 9, 11, '2027-03-13 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(213, 2, 14, 8, 12, '2027-03-13 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(214, 2, 14, 7, 2, '2027-03-13 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(215, 2, 14, 6, 3, '2027-03-13 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(216, 2, 14, 5, 4, '2027-03-13 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(217, 2, 15, 1, 9, '2027-03-20 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(218, 2, 15, 10, 8, '2027-03-20 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(219, 2, 15, 11, 7, '2027-03-20 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(220, 2, 15, 12, 6, '2027-03-20 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(221, 2, 15, 2, 5, '2027-03-20 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(222, 2, 15, 3, 4, '2027-03-20 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(223, 2, 16, 8, 1, '2027-03-27 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(224, 2, 16, 7, 9, '2027-03-27 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(225, 2, 16, 6, 10, '2027-03-27 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(226, 2, 16, 5, 11, '2027-03-27 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(227, 2, 16, 4, 12, '2027-03-27 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(228, 2, 16, 3, 2, '2027-03-27 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(229, 2, 17, 1, 7, '2027-04-03 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(230, 2, 17, 8, 6, '2027-04-03 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(231, 2, 17, 9, 5, '2027-04-03 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(232, 2, 17, 10, 4, '2027-04-03 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(233, 2, 17, 11, 3, '2027-04-03 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(234, 2, 17, 12, 2, '2027-04-03 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(235, 2, 18, 6, 1, '2027-04-10 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(236, 2, 18, 5, 7, '2027-04-10 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(237, 2, 18, 4, 8, '2027-04-10 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(238, 2, 18, 3, 9, '2027-04-10 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(239, 2, 18, 2, 10, '2027-04-10 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(240, 2, 18, 12, 11, '2027-04-10 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(241, 2, 19, 1, 5, '2027-04-17 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(242, 2, 19, 6, 4, '2027-04-17 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(243, 2, 19, 7, 3, '2027-04-17 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(244, 2, 19, 8, 2, '2027-04-17 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(245, 2, 19, 9, 12, '2027-04-17 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(246, 2, 19, 10, 11, '2027-04-17 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(247, 2, 20, 4, 1, '2027-04-24 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(248, 2, 20, 3, 5, '2027-04-24 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(249, 2, 20, 2, 6, '2027-04-24 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(250, 2, 20, 12, 7, '2027-04-24 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(251, 2, 20, 11, 8, '2027-04-24 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(252, 2, 20, 10, 9, '2027-04-24 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(253, 2, 21, 1, 3, '2027-05-01 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(254, 2, 21, 4, 2, '2027-05-01 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(255, 2, 21, 5, 12, '2027-05-01 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(256, 2, 21, 6, 11, '2027-05-01 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(257, 2, 21, 7, 10, '2027-05-01 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(258, 2, 21, 8, 9, '2027-05-01 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(259, 2, 22, 2, 1, '2027-05-08 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(260, 2, 22, 12, 3, '2027-05-08 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(261, 2, 22, 11, 4, '2027-05-08 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(262, 2, 22, 10, 5, '2027-05-08 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(263, 2, 22, 9, 6, '2027-05-08 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(264, 2, 22, 8, 7, '2027-05-08 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(265, 3, 1, 1, 12, '2026-12-12 16:00:00', 'Estádio do Flamengo', 2, 0, 'FINALIZADA'),
(266, 3, 1, 2, 11, '2026-12-12 18:30:00', 'Estádio do Corinthians', 3, 2, 'FINALIZADA'),
(267, 3, 1, 3, 10, '2026-12-12 21:00:00', 'Estádio do Palmeiras', 2, 1, 'FINALIZADA'),
(268, 3, 1, 4, 9, '2026-12-12 16:00:00', 'Estádio do São Paulo', 3, 0, 'FINALIZADA'),
(269, 3, 1, 5, 8, '2026-12-12 18:30:00', 'Estádio do Santos', 1, 1, 'FINALIZADA'),
(270, 3, 1, 6, 7, '2026-12-12 21:00:00', 'Estádio do Vasco', 1, 1, 'FINALIZADA'),
(271, 3, 2, 11, 1, '2026-12-19 16:00:00', 'Estádio do Cruzeiro', 1, 0, 'FINALIZADA'),
(272, 3, 2, 10, 12, '2026-12-19 18:30:00', 'Estádio do Internacional', 2, 2, 'FINALIZADA'),
(273, 3, 2, 9, 2, '2026-12-19 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(274, 3, 2, 8, 3, '2026-12-19 16:00:00', 'Estádio do Botafogo', 3, 5, 'FINALIZADA'),
(275, 3, 2, 7, 4, '2026-12-19 18:30:00', 'Estádio do Fluminense', 6, 0, 'FINALIZADA'),
(276, 3, 2, 6, 5, '2026-12-19 21:00:00', 'Estádio do Vasco', 0, 1, 'FINALIZADA'),
(277, 3, 3, 1, 10, '2026-12-26 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(278, 3, 3, 11, 9, '2026-12-26 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(279, 3, 3, 12, 8, '2026-12-26 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(280, 3, 3, 2, 7, '2026-12-26 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(281, 3, 3, 3, 6, '2026-12-26 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(282, 3, 3, 4, 5, '2026-12-26 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(283, 3, 4, 9, 1, '2027-01-02 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(284, 3, 4, 8, 10, '2027-01-02 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(285, 3, 4, 7, 11, '2027-01-02 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(286, 3, 4, 6, 12, '2027-01-02 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(287, 3, 4, 5, 2, '2027-01-02 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(288, 3, 4, 4, 3, '2027-01-02 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(289, 3, 5, 1, 8, '2027-01-09 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(290, 3, 5, 9, 7, '2027-01-09 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(291, 3, 5, 10, 6, '2027-01-09 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(292, 3, 5, 11, 5, '2027-01-09 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(293, 3, 5, 12, 4, '2027-01-09 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(294, 3, 5, 2, 3, '2027-01-09 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(295, 3, 6, 7, 1, '2027-01-16 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(296, 3, 6, 6, 8, '2027-01-16 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(297, 3, 6, 5, 9, '2027-01-16 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(298, 3, 6, 4, 10, '2027-01-16 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(299, 3, 6, 3, 11, '2027-01-16 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(300, 3, 6, 2, 12, '2027-01-16 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(301, 3, 7, 1, 6, '2027-01-23 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(302, 3, 7, 7, 5, '2027-01-23 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(303, 3, 7, 8, 4, '2027-01-23 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(304, 3, 7, 9, 3, '2027-01-23 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(305, 3, 7, 10, 2, '2027-01-23 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(306, 3, 7, 11, 12, '2027-01-23 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(307, 3, 8, 5, 1, '2027-01-30 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(308, 3, 8, 4, 6, '2027-01-30 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(309, 3, 8, 3, 7, '2027-01-30 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(310, 3, 8, 2, 8, '2027-01-30 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(311, 3, 8, 12, 9, '2027-01-30 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(312, 3, 8, 11, 10, '2027-01-30 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(313, 3, 9, 1, 4, '2027-02-06 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(314, 3, 9, 5, 3, '2027-02-06 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(315, 3, 9, 6, 2, '2027-02-06 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(316, 3, 9, 7, 12, '2027-02-06 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(317, 3, 9, 8, 11, '2027-02-06 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(318, 3, 9, 9, 10, '2027-02-06 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(319, 3, 10, 3, 1, '2027-02-13 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(320, 3, 10, 2, 4, '2027-02-13 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(321, 3, 10, 12, 5, '2027-02-13 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(322, 3, 10, 11, 6, '2027-02-13 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(323, 3, 10, 10, 7, '2027-02-13 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(324, 3, 10, 9, 8, '2027-02-13 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(325, 3, 11, 1, 2, '2027-02-20 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(326, 3, 11, 3, 12, '2027-02-20 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(327, 3, 11, 4, 11, '2027-02-20 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(328, 3, 11, 5, 10, '2027-02-20 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(329, 3, 11, 6, 9, '2027-02-20 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(330, 3, 11, 7, 8, '2027-02-20 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(331, 3, 12, 12, 1, '2027-02-27 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(332, 3, 12, 11, 2, '2027-02-27 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(333, 3, 12, 10, 3, '2027-02-27 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(334, 3, 12, 9, 4, '2027-02-27 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(335, 3, 12, 8, 5, '2027-02-27 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(336, 3, 12, 7, 6, '2027-02-27 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(337, 3, 13, 1, 11, '2027-03-06 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(338, 3, 13, 12, 10, '2027-03-06 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(339, 3, 13, 2, 9, '2027-03-06 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(340, 3, 13, 3, 8, '2027-03-06 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(341, 3, 13, 4, 7, '2027-03-06 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(342, 3, 13, 5, 6, '2027-03-06 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(343, 3, 14, 10, 1, '2027-03-13 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(344, 3, 14, 9, 11, '2027-03-13 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(345, 3, 14, 8, 12, '2027-03-13 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(346, 3, 14, 7, 2, '2027-03-13 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(347, 3, 14, 6, 3, '2027-03-13 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(348, 3, 14, 5, 4, '2027-03-13 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(349, 3, 15, 1, 9, '2027-03-20 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(350, 3, 15, 10, 8, '2027-03-20 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(351, 3, 15, 11, 7, '2027-03-20 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(352, 3, 15, 12, 6, '2027-03-20 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(353, 3, 15, 2, 5, '2027-03-20 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(354, 3, 15, 3, 4, '2027-03-20 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(355, 3, 16, 8, 1, '2027-03-27 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(356, 3, 16, 7, 9, '2027-03-27 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(357, 3, 16, 6, 10, '2027-03-27 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(358, 3, 16, 5, 11, '2027-03-27 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(359, 3, 16, 4, 12, '2027-03-27 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(360, 3, 16, 3, 2, '2027-03-27 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(361, 3, 17, 1, 7, '2027-04-03 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(362, 3, 17, 8, 6, '2027-04-03 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(363, 3, 17, 9, 5, '2027-04-03 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(364, 3, 17, 10, 4, '2027-04-03 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(365, 3, 17, 11, 3, '2027-04-03 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(366, 3, 17, 12, 2, '2027-04-03 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(367, 3, 18, 6, 1, '2027-04-10 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(368, 3, 18, 5, 7, '2027-04-10 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(369, 3, 18, 4, 8, '2027-04-10 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(370, 3, 18, 3, 9, '2027-04-10 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(371, 3, 18, 2, 10, '2027-04-10 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(372, 3, 18, 12, 11, '2027-04-10 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(373, 3, 19, 1, 5, '2027-04-17 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(374, 3, 19, 6, 4, '2027-04-17 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(375, 3, 19, 7, 3, '2027-04-17 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(376, 3, 19, 8, 2, '2027-04-17 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(377, 3, 19, 9, 12, '2027-04-17 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(378, 3, 19, 10, 11, '2027-04-17 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(379, 3, 20, 4, 1, '2027-04-24 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(380, 3, 20, 3, 5, '2027-04-24 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(381, 3, 20, 2, 6, '2027-04-24 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(382, 3, 20, 12, 7, '2027-04-24 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(383, 3, 20, 11, 8, '2027-04-24 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(384, 3, 20, 10, 9, '2027-04-24 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(385, 3, 21, 1, 3, '2027-05-01 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(386, 3, 21, 4, 2, '2027-05-01 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(387, 3, 21, 5, 12, '2027-05-01 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(388, 3, 21, 6, 11, '2027-05-01 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(389, 3, 21, 7, 10, '2027-05-01 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(390, 3, 21, 8, 9, '2027-05-01 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(391, 3, 22, 2, 1, '2027-05-08 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(392, 3, 22, 12, 3, '2027-05-08 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(393, 3, 22, 11, 4, '2027-05-08 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(394, 3, 22, 10, 5, '2027-05-08 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(395, 3, 22, 9, 6, '2027-05-08 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(396, 3, 22, 8, 7, '2027-05-08 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(397, 4, 1, 1, 12, '2026-12-12 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(398, 4, 1, 2, 11, '2026-12-12 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(399, 4, 1, 3, 10, '2026-12-12 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(400, 4, 1, 4, 9, '2026-12-12 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(401, 4, 1, 5, 8, '2026-12-12 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(402, 4, 1, 6, 7, '2026-12-12 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(403, 4, 2, 11, 1, '2026-12-19 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(404, 4, 2, 10, 12, '2026-12-19 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(405, 4, 2, 9, 2, '2026-12-19 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(406, 4, 2, 8, 3, '2026-12-19 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(407, 4, 2, 7, 4, '2026-12-19 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(408, 4, 2, 6, 5, '2026-12-19 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(409, 4, 3, 1, 10, '2026-12-26 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(410, 4, 3, 11, 9, '2026-12-26 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(411, 4, 3, 12, 8, '2026-12-26 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(412, 4, 3, 2, 7, '2026-12-26 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(413, 4, 3, 3, 6, '2026-12-26 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(414, 4, 3, 4, 5, '2026-12-26 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(415, 4, 4, 9, 1, '2027-01-02 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(416, 4, 4, 8, 10, '2027-01-02 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(417, 4, 4, 7, 11, '2027-01-02 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(418, 4, 4, 6, 12, '2027-01-02 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(419, 4, 4, 5, 2, '2027-01-02 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(420, 4, 4, 4, 3, '2027-01-02 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(421, 4, 5, 1, 8, '2027-01-09 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(422, 4, 5, 9, 7, '2027-01-09 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(423, 4, 5, 10, 6, '2027-01-09 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(424, 4, 5, 11, 5, '2027-01-09 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(425, 4, 5, 12, 4, '2027-01-09 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(426, 4, 5, 2, 3, '2027-01-09 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(427, 4, 6, 7, 1, '2027-01-16 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(428, 4, 6, 6, 8, '2027-01-16 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(429, 4, 6, 5, 9, '2027-01-16 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(430, 4, 6, 4, 10, '2027-01-16 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(431, 4, 6, 3, 11, '2027-01-16 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(432, 4, 6, 2, 12, '2027-01-16 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(433, 4, 7, 1, 6, '2027-01-23 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(434, 4, 7, 7, 5, '2027-01-23 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(435, 4, 7, 8, 4, '2027-01-23 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(436, 4, 7, 9, 3, '2027-01-23 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(437, 4, 7, 10, 2, '2027-01-23 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(438, 4, 7, 11, 12, '2027-01-23 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(439, 4, 8, 5, 1, '2027-01-30 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(440, 4, 8, 4, 6, '2027-01-30 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(441, 4, 8, 3, 7, '2027-01-30 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(442, 4, 8, 2, 8, '2027-01-30 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(443, 4, 8, 12, 9, '2027-01-30 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(444, 4, 8, 11, 10, '2027-01-30 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(445, 4, 9, 1, 4, '2027-02-06 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(446, 4, 9, 5, 3, '2027-02-06 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(447, 4, 9, 6, 2, '2027-02-06 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(448, 4, 9, 7, 12, '2027-02-06 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(449, 4, 9, 8, 11, '2027-02-06 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(450, 4, 9, 9, 10, '2027-02-06 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(451, 4, 10, 3, 1, '2027-02-13 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(452, 4, 10, 2, 4, '2027-02-13 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(453, 4, 10, 12, 5, '2027-02-13 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(454, 4, 10, 11, 6, '2027-02-13 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(455, 4, 10, 10, 7, '2027-02-13 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(456, 4, 10, 9, 8, '2027-02-13 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(457, 4, 11, 1, 2, '2027-02-20 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(458, 4, 11, 3, 12, '2027-02-20 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(459, 4, 11, 4, 11, '2027-02-20 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(460, 4, 11, 5, 10, '2027-02-20 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(461, 4, 11, 6, 9, '2027-02-20 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(462, 4, 11, 7, 8, '2027-02-20 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(463, 4, 12, 12, 1, '2027-02-27 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(464, 4, 12, 11, 2, '2027-02-27 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(465, 4, 12, 10, 3, '2027-02-27 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(466, 4, 12, 9, 4, '2027-02-27 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(467, 4, 12, 8, 5, '2027-02-27 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(468, 4, 12, 7, 6, '2027-02-27 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(469, 4, 13, 1, 11, '2027-03-06 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(470, 4, 13, 12, 10, '2027-03-06 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(471, 4, 13, 2, 9, '2027-03-06 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(472, 4, 13, 3, 8, '2027-03-06 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(473, 4, 13, 4, 7, '2027-03-06 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(474, 4, 13, 5, 6, '2027-03-06 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(475, 4, 14, 10, 1, '2027-03-13 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(476, 4, 14, 9, 11, '2027-03-13 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(477, 4, 14, 8, 12, '2027-03-13 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(478, 4, 14, 7, 2, '2027-03-13 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(479, 4, 14, 6, 3, '2027-03-13 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(480, 4, 14, 5, 4, '2027-03-13 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(481, 4, 15, 1, 9, '2027-03-20 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(482, 4, 15, 10, 8, '2027-03-20 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(483, 4, 15, 11, 7, '2027-03-20 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(484, 4, 15, 12, 6, '2027-03-20 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(485, 4, 15, 2, 5, '2027-03-20 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(486, 4, 15, 3, 4, '2027-03-20 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(487, 4, 16, 8, 1, '2027-03-27 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(488, 4, 16, 7, 9, '2027-03-27 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(489, 4, 16, 6, 10, '2027-03-27 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(490, 4, 16, 5, 11, '2027-03-27 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(491, 4, 16, 4, 12, '2027-03-27 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(492, 4, 16, 3, 2, '2027-03-27 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(493, 4, 17, 1, 7, '2027-04-03 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(494, 4, 17, 8, 6, '2027-04-03 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(495, 4, 17, 9, 5, '2027-04-03 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(496, 4, 17, 10, 4, '2027-04-03 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(497, 4, 17, 11, 3, '2027-04-03 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(498, 4, 17, 12, 2, '2027-04-03 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(499, 4, 18, 6, 1, '2027-04-10 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(500, 4, 18, 5, 7, '2027-04-10 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(501, 4, 18, 4, 8, '2027-04-10 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(502, 4, 18, 3, 9, '2027-04-10 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(503, 4, 18, 2, 10, '2027-04-10 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(504, 4, 18, 12, 11, '2027-04-10 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(505, 4, 19, 1, 5, '2027-04-17 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(506, 4, 19, 6, 4, '2027-04-17 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(507, 4, 19, 7, 3, '2027-04-17 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(508, 4, 19, 8, 2, '2027-04-17 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(509, 4, 19, 9, 12, '2027-04-17 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(510, 4, 19, 10, 11, '2027-04-17 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(511, 4, 20, 4, 1, '2027-04-24 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(512, 4, 20, 3, 5, '2027-04-24 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(513, 4, 20, 2, 6, '2027-04-24 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(514, 4, 20, 12, 7, '2027-04-24 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(515, 4, 20, 11, 8, '2027-04-24 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(516, 4, 20, 10, 9, '2027-04-24 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(517, 4, 21, 1, 3, '2027-05-01 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(518, 4, 21, 4, 2, '2027-05-01 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(519, 4, 21, 5, 12, '2027-05-01 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(520, 4, 21, 6, 11, '2027-05-01 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(521, 4, 21, 7, 10, '2027-05-01 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(522, 4, 21, 8, 9, '2027-05-01 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(523, 4, 22, 2, 1, '2027-05-08 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(524, 4, 22, 12, 3, '2027-05-08 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(525, 4, 22, 11, 4, '2027-05-08 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(526, 4, 22, 10, 5, '2027-05-08 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(527, 4, 22, 9, 6, '2027-05-08 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(528, 4, 22, 8, 7, '2027-05-08 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(529, 5, 1, 1, 12, '2026-12-12 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(530, 5, 1, 2, 11, '2026-12-12 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(531, 5, 1, 3, 10, '2026-12-12 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(532, 5, 1, 4, 9, '2026-12-12 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(533, 5, 1, 5, 8, '2026-12-12 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(534, 5, 1, 6, 7, '2026-12-12 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(535, 5, 2, 11, 1, '2026-12-19 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(536, 5, 2, 10, 12, '2026-12-19 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(537, 5, 2, 9, 2, '2026-12-19 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(538, 5, 2, 8, 3, '2026-12-19 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(539, 5, 2, 7, 4, '2026-12-19 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(540, 5, 2, 6, 5, '2026-12-19 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(541, 5, 3, 1, 10, '2026-12-26 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(542, 5, 3, 11, 9, '2026-12-26 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(543, 5, 3, 12, 8, '2026-12-26 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(544, 5, 3, 2, 7, '2026-12-26 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(545, 5, 3, 3, 6, '2026-12-26 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(546, 5, 3, 4, 5, '2026-12-26 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(547, 5, 4, 9, 1, '2027-01-02 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(548, 5, 4, 8, 10, '2027-01-02 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(549, 5, 4, 7, 11, '2027-01-02 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(550, 5, 4, 6, 12, '2027-01-02 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(551, 5, 4, 5, 2, '2027-01-02 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(552, 5, 4, 4, 3, '2027-01-02 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(553, 5, 5, 1, 8, '2027-01-09 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(554, 5, 5, 9, 7, '2027-01-09 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(555, 5, 5, 10, 6, '2027-01-09 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(556, 5, 5, 11, 5, '2027-01-09 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(557, 5, 5, 12, 4, '2027-01-09 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(558, 5, 5, 2, 3, '2027-01-09 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(559, 5, 6, 7, 1, '2027-01-16 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(560, 5, 6, 6, 8, '2027-01-16 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(561, 5, 6, 5, 9, '2027-01-16 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(562, 5, 6, 4, 10, '2027-01-16 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(563, 5, 6, 3, 11, '2027-01-16 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA');
INSERT INTO `calendario` (`id`, `temporada_id`, `rodada`, `clube_casa_id`, `clube_fora_id`, `data_hora`, `local_partida`, `gols_casa`, `gols_fora`, `status`) VALUES
(564, 5, 6, 2, 12, '2027-01-16 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(565, 5, 7, 1, 6, '2027-01-23 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(566, 5, 7, 7, 5, '2027-01-23 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(567, 5, 7, 8, 4, '2027-01-23 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(568, 5, 7, 9, 3, '2027-01-23 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(569, 5, 7, 10, 2, '2027-01-23 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(570, 5, 7, 11, 12, '2027-01-23 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(571, 5, 8, 5, 1, '2027-01-30 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(572, 5, 8, 4, 6, '2027-01-30 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(573, 5, 8, 3, 7, '2027-01-30 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(574, 5, 8, 2, 8, '2027-01-30 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(575, 5, 8, 12, 9, '2027-01-30 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(576, 5, 8, 11, 10, '2027-01-30 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(577, 5, 9, 1, 4, '2027-02-06 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(578, 5, 9, 5, 3, '2027-02-06 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(579, 5, 9, 6, 2, '2027-02-06 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(580, 5, 9, 7, 12, '2027-02-06 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(581, 5, 9, 8, 11, '2027-02-06 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(582, 5, 9, 9, 10, '2027-02-06 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(583, 5, 10, 3, 1, '2027-02-13 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(584, 5, 10, 2, 4, '2027-02-13 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(585, 5, 10, 12, 5, '2027-02-13 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(586, 5, 10, 11, 6, '2027-02-13 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(587, 5, 10, 10, 7, '2027-02-13 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(588, 5, 10, 9, 8, '2027-02-13 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(589, 5, 11, 1, 2, '2027-02-20 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(590, 5, 11, 3, 12, '2027-02-20 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(591, 5, 11, 4, 11, '2027-02-20 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(592, 5, 11, 5, 10, '2027-02-20 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(593, 5, 11, 6, 9, '2027-02-20 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(594, 5, 11, 7, 8, '2027-02-20 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(595, 5, 12, 12, 1, '2027-02-27 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(596, 5, 12, 11, 2, '2027-02-27 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(597, 5, 12, 10, 3, '2027-02-27 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(598, 5, 12, 9, 4, '2027-02-27 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(599, 5, 12, 8, 5, '2027-02-27 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(600, 5, 12, 7, 6, '2027-02-27 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(601, 5, 13, 1, 11, '2027-03-06 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(602, 5, 13, 12, 10, '2027-03-06 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(603, 5, 13, 2, 9, '2027-03-06 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(604, 5, 13, 3, 8, '2027-03-06 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(605, 5, 13, 4, 7, '2027-03-06 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(606, 5, 13, 5, 6, '2027-03-06 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(607, 5, 14, 10, 1, '2027-03-13 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(608, 5, 14, 9, 11, '2027-03-13 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(609, 5, 14, 8, 12, '2027-03-13 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(610, 5, 14, 7, 2, '2027-03-13 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(611, 5, 14, 6, 3, '2027-03-13 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(612, 5, 14, 5, 4, '2027-03-13 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(613, 5, 15, 1, 9, '2027-03-20 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(614, 5, 15, 10, 8, '2027-03-20 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(615, 5, 15, 11, 7, '2027-03-20 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(616, 5, 15, 12, 6, '2027-03-20 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(617, 5, 15, 2, 5, '2027-03-20 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(618, 5, 15, 3, 4, '2027-03-20 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(619, 5, 16, 8, 1, '2027-03-27 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(620, 5, 16, 7, 9, '2027-03-27 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(621, 5, 16, 6, 10, '2027-03-27 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(622, 5, 16, 5, 11, '2027-03-27 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(623, 5, 16, 4, 12, '2027-03-27 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(624, 5, 16, 3, 2, '2027-03-27 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(625, 5, 17, 1, 7, '2027-04-03 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(626, 5, 17, 8, 6, '2027-04-03 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(627, 5, 17, 9, 5, '2027-04-03 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(628, 5, 17, 10, 4, '2027-04-03 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(629, 5, 17, 11, 3, '2027-04-03 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(630, 5, 17, 12, 2, '2027-04-03 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(631, 5, 18, 6, 1, '2027-04-10 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(632, 5, 18, 5, 7, '2027-04-10 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(633, 5, 18, 4, 8, '2027-04-10 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(634, 5, 18, 3, 9, '2027-04-10 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(635, 5, 18, 2, 10, '2027-04-10 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(636, 5, 18, 12, 11, '2027-04-10 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(637, 5, 19, 1, 5, '2027-04-17 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(638, 5, 19, 6, 4, '2027-04-17 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(639, 5, 19, 7, 3, '2027-04-17 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(640, 5, 19, 8, 2, '2027-04-17 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(641, 5, 19, 9, 12, '2027-04-17 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(642, 5, 19, 10, 11, '2027-04-17 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(643, 5, 20, 4, 1, '2027-04-24 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(644, 5, 20, 3, 5, '2027-04-24 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(645, 5, 20, 2, 6, '2027-04-24 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(646, 5, 20, 12, 7, '2027-04-24 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(647, 5, 20, 11, 8, '2027-04-24 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(648, 5, 20, 10, 9, '2027-04-24 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(649, 5, 21, 1, 3, '2027-05-01 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(650, 5, 21, 4, 2, '2027-05-01 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(651, 5, 21, 5, 12, '2027-05-01 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(652, 5, 21, 6, 11, '2027-05-01 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(653, 5, 21, 7, 10, '2027-05-01 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(654, 5, 21, 8, 9, '2027-05-01 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(655, 5, 22, 2, 1, '2027-05-08 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(656, 5, 22, 12, 3, '2027-05-08 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(657, 5, 22, 11, 4, '2027-05-08 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(658, 5, 22, 10, 5, '2027-05-08 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(659, 5, 22, 9, 6, '2027-05-08 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(660, 5, 22, 8, 7, '2027-05-08 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(661, 6, 1, 1, 12, '2026-12-12 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(662, 6, 1, 2, 11, '2026-12-12 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(663, 6, 1, 3, 10, '2026-12-12 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(664, 6, 1, 4, 9, '2026-12-12 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(665, 6, 1, 5, 8, '2026-12-12 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(666, 6, 1, 6, 7, '2026-12-12 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(667, 6, 2, 11, 1, '2026-12-19 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(668, 6, 2, 10, 12, '2026-12-19 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(669, 6, 2, 9, 2, '2026-12-19 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(670, 6, 2, 8, 3, '2026-12-19 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(671, 6, 2, 7, 4, '2026-12-19 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(672, 6, 2, 6, 5, '2026-12-19 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(673, 6, 3, 1, 10, '2026-12-26 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(674, 6, 3, 11, 9, '2026-12-26 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(675, 6, 3, 12, 8, '2026-12-26 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(676, 6, 3, 2, 7, '2026-12-26 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(677, 6, 3, 3, 6, '2026-12-26 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(678, 6, 3, 4, 5, '2026-12-26 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(679, 6, 4, 9, 1, '2027-01-02 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(680, 6, 4, 8, 10, '2027-01-02 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(681, 6, 4, 7, 11, '2027-01-02 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(682, 6, 4, 6, 12, '2027-01-02 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(683, 6, 4, 5, 2, '2027-01-02 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(684, 6, 4, 4, 3, '2027-01-02 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(685, 6, 5, 1, 8, '2027-01-09 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(686, 6, 5, 9, 7, '2027-01-09 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(687, 6, 5, 10, 6, '2027-01-09 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(688, 6, 5, 11, 5, '2027-01-09 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(689, 6, 5, 12, 4, '2027-01-09 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(690, 6, 5, 2, 3, '2027-01-09 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(691, 6, 6, 7, 1, '2027-01-16 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(692, 6, 6, 6, 8, '2027-01-16 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(693, 6, 6, 5, 9, '2027-01-16 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(694, 6, 6, 4, 10, '2027-01-16 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(695, 6, 6, 3, 11, '2027-01-16 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(696, 6, 6, 2, 12, '2027-01-16 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(697, 6, 7, 1, 6, '2027-01-23 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(698, 6, 7, 7, 5, '2027-01-23 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(699, 6, 7, 8, 4, '2027-01-23 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(700, 6, 7, 9, 3, '2027-01-23 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(701, 6, 7, 10, 2, '2027-01-23 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(702, 6, 7, 11, 12, '2027-01-23 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(703, 6, 8, 5, 1, '2027-01-30 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(704, 6, 8, 4, 6, '2027-01-30 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(705, 6, 8, 3, 7, '2027-01-30 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(706, 6, 8, 2, 8, '2027-01-30 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(707, 6, 8, 12, 9, '2027-01-30 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(708, 6, 8, 11, 10, '2027-01-30 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(709, 6, 9, 1, 4, '2027-02-06 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(710, 6, 9, 5, 3, '2027-02-06 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(711, 6, 9, 6, 2, '2027-02-06 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(712, 6, 9, 7, 12, '2027-02-06 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(713, 6, 9, 8, 11, '2027-02-06 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(714, 6, 9, 9, 10, '2027-02-06 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(715, 6, 10, 3, 1, '2027-02-13 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(716, 6, 10, 2, 4, '2027-02-13 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(717, 6, 10, 12, 5, '2027-02-13 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(718, 6, 10, 11, 6, '2027-02-13 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(719, 6, 10, 10, 7, '2027-02-13 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(720, 6, 10, 9, 8, '2027-02-13 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(721, 6, 11, 1, 2, '2027-02-20 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(722, 6, 11, 3, 12, '2027-02-20 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(723, 6, 11, 4, 11, '2027-02-20 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(724, 6, 11, 5, 10, '2027-02-20 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(725, 6, 11, 6, 9, '2027-02-20 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(726, 6, 11, 7, 8, '2027-02-20 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(727, 6, 12, 12, 1, '2027-02-27 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(728, 6, 12, 11, 2, '2027-02-27 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(729, 6, 12, 10, 3, '2027-02-27 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(730, 6, 12, 9, 4, '2027-02-27 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(731, 6, 12, 8, 5, '2027-02-27 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(732, 6, 12, 7, 6, '2027-02-27 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(733, 6, 13, 1, 11, '2027-03-06 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(734, 6, 13, 12, 10, '2027-03-06 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(735, 6, 13, 2, 9, '2027-03-06 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(736, 6, 13, 3, 8, '2027-03-06 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(737, 6, 13, 4, 7, '2027-03-06 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(738, 6, 13, 5, 6, '2027-03-06 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(739, 6, 14, 10, 1, '2027-03-13 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(740, 6, 14, 9, 11, '2027-03-13 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(741, 6, 14, 8, 12, '2027-03-13 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(742, 6, 14, 7, 2, '2027-03-13 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(743, 6, 14, 6, 3, '2027-03-13 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(744, 6, 14, 5, 4, '2027-03-13 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(745, 6, 15, 1, 9, '2027-03-20 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(746, 6, 15, 10, 8, '2027-03-20 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(747, 6, 15, 11, 7, '2027-03-20 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(748, 6, 15, 12, 6, '2027-03-20 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(749, 6, 15, 2, 5, '2027-03-20 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(750, 6, 15, 3, 4, '2027-03-20 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(751, 6, 16, 8, 1, '2027-03-27 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(752, 6, 16, 7, 9, '2027-03-27 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(753, 6, 16, 6, 10, '2027-03-27 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(754, 6, 16, 5, 11, '2027-03-27 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(755, 6, 16, 4, 12, '2027-03-27 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(756, 6, 16, 3, 2, '2027-03-27 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(757, 6, 17, 1, 7, '2027-04-03 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(758, 6, 17, 8, 6, '2027-04-03 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(759, 6, 17, 9, 5, '2027-04-03 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(760, 6, 17, 10, 4, '2027-04-03 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(761, 6, 17, 11, 3, '2027-04-03 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(762, 6, 17, 12, 2, '2027-04-03 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(763, 6, 18, 6, 1, '2027-04-10 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(764, 6, 18, 5, 7, '2027-04-10 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(765, 6, 18, 4, 8, '2027-04-10 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(766, 6, 18, 3, 9, '2027-04-10 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(767, 6, 18, 2, 10, '2027-04-10 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(768, 6, 18, 12, 11, '2027-04-10 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(769, 6, 19, 1, 5, '2027-04-17 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(770, 6, 19, 6, 4, '2027-04-17 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(771, 6, 19, 7, 3, '2027-04-17 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(772, 6, 19, 8, 2, '2027-04-17 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(773, 6, 19, 9, 12, '2027-04-17 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(774, 6, 19, 10, 11, '2027-04-17 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(775, 6, 20, 4, 1, '2027-04-24 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(776, 6, 20, 3, 5, '2027-04-24 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(777, 6, 20, 2, 6, '2027-04-24 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(778, 6, 20, 12, 7, '2027-04-24 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(779, 6, 20, 11, 8, '2027-04-24 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(780, 6, 20, 10, 9, '2027-04-24 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(781, 6, 21, 1, 3, '2027-05-01 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(782, 6, 21, 4, 2, '2027-05-01 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(783, 6, 21, 5, 12, '2027-05-01 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(784, 6, 21, 6, 11, '2027-05-01 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(785, 6, 21, 7, 10, '2027-05-01 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(786, 6, 21, 8, 9, '2027-05-01 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(787, 6, 22, 2, 1, '2027-05-08 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(788, 6, 22, 12, 3, '2027-05-08 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(789, 6, 22, 11, 4, '2027-05-08 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(790, 6, 22, 10, 5, '2027-05-08 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(791, 6, 22, 9, 6, '2027-05-08 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(792, 6, 22, 8, 7, '2027-05-08 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA');

-- --------------------------------------------------------

--
-- Estrutura para tabela `carreiras`
--

CREATE TABLE `carreiras` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `equipe_id` int(11) NOT NULL,
  `clube_id` int(11) NOT NULL,
  `nome_save` varchar(100) NOT NULL,
  `temporada_atual` int(11) DEFAULT 1,
  `status` enum('ATIVA','FINALIZADA') DEFAULT 'ATIVA',
  `criada_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `carreiras`
--

INSERT INTO `carreiras` (`id`, `usuario_id`, `equipe_id`, `clube_id`, `nome_save`, `temporada_atual`, `status`, `criada_em`) VALUES
(1, 1, 1, 10, 'Minha carreira', 1, 'ATIVA', '2026-12-04 18:01:47'),
(2, 2, 2, 9, 'Minha carreira', 1, 'ATIVA', '2026-12-07 18:19:14'),
(3, 3, 3, 9, 'Minha carreira', 1, 'ATIVA', '2026-12-09 16:11:25'),
(4, 4, 4, 9, 'Minha carreira', 1, 'ATIVA', '2026-12-09 19:23:15'),
(5, 5, 5, 11, 'Minha carreira', 1, 'ATIVA', '2026-12-09 19:34:25'),
(6, 6, 6, 10, 'Minha carreira', 1, 'ATIVA', '2026-12-09 19:43:06');

-- --------------------------------------------------------

--
-- Estrutura para tabela `classificacao`
--

CREATE TABLE `classificacao` (
  `id` int(11) NOT NULL,
  `temporada_id` int(11) NOT NULL,
  `clube_id` int(11) NOT NULL,
  `pontos` int(11) DEFAULT 0,
  `jogos` int(11) DEFAULT 0,
  `vitorias` int(11) DEFAULT 0,
  `empates` int(11) DEFAULT 0,
  `derrotas` int(11) DEFAULT 0,
  `gols_pro` int(11) DEFAULT 0,
  `gols_contra` int(11) DEFAULT 0,
  `saldo_gols` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `clubes`
--

CREATE TABLE `clubes` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `sigla` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `clubes`
--

INSERT INTO `clubes` (`id`, `nome`, `sigla`) VALUES
(1, 'Flamengo', 'FLA'),
(2, 'Corinthians', 'COR'),
(3, 'Palmeiras', 'PAL'),
(4, 'São Paulo', 'SAO'),
(5, 'Santos', 'SAN'),
(6, 'Vasco', 'VAS'),
(7, 'Fluminense', 'FLU'),
(8, 'Botafogo', 'BOT'),
(9, 'Grêmio', 'GRE'),
(10, 'Internacional', 'INT'),
(11, 'Cruzeiro', 'CRU'),
(12, 'Atlético-MG', 'CAM');

-- --------------------------------------------------------

--
-- Estrutura para tabela `copas`
--

CREATE TABLE `copas` (
  `id` int(11) NOT NULL,
  `temporada_id` int(11) NOT NULL,
  `status` enum('AGUARDANDO','EM_ANDAMENTO','FINALIZADA') DEFAULT 'AGUARDANDO',
  `campeao_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `copas`
--

INSERT INTO `copas` (`id`, `temporada_id`, `status`, `campeao_id`) VALUES
(1, 1, 'FINALIZADA', 3),
(2, 2, 'EM_ANDAMENTO', NULL),
(3, 3, 'EM_ANDAMENTO', NULL),
(4, 4, 'EM_ANDAMENTO', NULL),
(5, 5, 'EM_ANDAMENTO', NULL),
(6, 6, 'EM_ANDAMENTO', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `copa_confrontos`
--

CREATE TABLE `copa_confrontos` (
  `id` int(11) NOT NULL,
  `copa_id` int(11) NOT NULL,
  `fase` enum('QUARTAS','SEMIFINAL','FINAL') NOT NULL,
  `jogo` int(11) NOT NULL,
  `clube_casa_id` int(11) NOT NULL,
  `clube_fora_id` int(11) NOT NULL,
  `gols_casa` int(11) DEFAULT NULL,
  `gols_fora` int(11) DEFAULT NULL,
  `penaltis_casa` int(11) DEFAULT NULL,
  `penaltis_fora` int(11) DEFAULT NULL,
  `vencedor_id` int(11) DEFAULT NULL,
  `status` enum('AGENDADO','FINALIZADO') DEFAULT 'AGENDADO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `copa_confrontos`
--

INSERT INTO `copa_confrontos` (`id`, `copa_id`, `fase`, `jogo`, `clube_casa_id`, `clube_fora_id`, `gols_casa`, `gols_fora`, `penaltis_casa`, `penaltis_fora`, `vencedor_id`, `status`) VALUES
(1, 1, 'QUARTAS', 1, 4, 2, 0, 2, NULL, NULL, 2, 'FINALIZADO'),
(2, 1, 'QUARTAS', 2, 5, 12, 1, 1, 5, 3, 5, 'FINALIZADO'),
(3, 1, 'QUARTAS', 3, 1, 11, 0, 0, 3, 5, 11, 'FINALIZADO'),
(4, 1, 'QUARTAS', 4, 10, 3, 1, 1, 3, 4, 3, 'FINALIZADO'),
(5, 1, 'SEMIFINAL', 1, 2, 5, 2, 0, NULL, NULL, 2, 'FINALIZADO'),
(6, 1, 'SEMIFINAL', 2, 11, 3, 0, 4, NULL, NULL, 3, 'FINALIZADO'),
(7, 1, 'FINAL', 1, 2, 3, 0, 1, NULL, NULL, 3, 'FINALIZADO'),
(8, 2, 'QUARTAS', 1, 5, 4, 2, 0, NULL, NULL, 5, 'FINALIZADO'),
(9, 2, 'QUARTAS', 2, 3, 8, 3, 2, NULL, NULL, 3, 'FINALIZADO'),
(10, 2, 'QUARTAS', 3, 2, 9, 3, 5, NULL, NULL, 9, 'FINALIZADO'),
(11, 2, 'QUARTAS', 4, 6, 11, 4, 2, NULL, NULL, 6, 'FINALIZADO'),
(12, 2, 'SEMIFINAL', 1, 5, 3, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(13, 2, 'SEMIFINAL', 2, 9, 6, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(14, 3, 'QUARTAS', 1, 2, 4, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(15, 3, 'QUARTAS', 2, 5, 1, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(16, 3, 'QUARTAS', 3, 9, 6, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(17, 3, 'QUARTAS', 4, 8, 10, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(18, 4, 'QUARTAS', 1, 3, 2, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(19, 4, 'QUARTAS', 2, 11, 10, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(20, 4, 'QUARTAS', 3, 1, 9, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(21, 4, 'QUARTAS', 4, 12, 7, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(22, 5, 'QUARTAS', 1, 6, 9, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(23, 5, 'QUARTAS', 2, 1, 7, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(24, 5, 'QUARTAS', 3, 3, 11, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(25, 5, 'QUARTAS', 4, 2, 4, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(26, 6, 'QUARTAS', 1, 11, 4, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(27, 6, 'QUARTAS', 2, 8, 3, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(28, 6, 'QUARTAS', 3, 1, 7, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(29, 6, 'QUARTAS', 4, 2, 10, NULL, NULL, NULL, NULL, NULL, 'AGENDADO');

-- --------------------------------------------------------

--
-- Estrutura para tabela `copa_participantes`
--

CREATE TABLE `copa_participantes` (
  `id` int(11) NOT NULL,
  `copa_id` int(11) NOT NULL,
  `clube_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `copa_participantes`
--

INSERT INTO `copa_participantes` (`id`, `copa_id`, `clube_id`) VALUES
(5, 1, 1),
(2, 1, 2),
(8, 1, 3),
(1, 1, 4),
(3, 1, 5),
(7, 1, 10),
(6, 1, 11),
(4, 1, 12),
(13, 2, 2),
(11, 2, 3),
(10, 2, 4),
(9, 2, 5),
(15, 2, 6),
(12, 2, 8),
(14, 2, 9),
(16, 2, 11),
(20, 3, 1),
(17, 3, 2),
(18, 3, 4),
(19, 3, 5),
(22, 3, 6),
(23, 3, 8),
(21, 3, 9),
(24, 3, 10),
(29, 4, 1),
(26, 4, 2),
(25, 4, 3),
(32, 4, 7),
(30, 4, 9),
(28, 4, 10),
(27, 4, 11),
(31, 4, 12),
(35, 5, 1),
(39, 5, 2),
(37, 5, 3),
(40, 5, 4),
(33, 5, 6),
(36, 5, 7),
(34, 5, 9),
(38, 5, 11),
(45, 6, 1),
(47, 6, 2),
(44, 6, 3),
(42, 6, 4),
(46, 6, 7),
(43, 6, 8),
(48, 6, 10),
(41, 6, 11);

-- --------------------------------------------------------

--
-- Estrutura para tabela `elenco`
--

CREATE TABLE `elenco` (
  `id` int(11) NOT NULL,
  `equipe_id` int(11) NOT NULL,
  `jogador_id` int(11) NOT NULL,
  `preco_compra` decimal(10,2) NOT NULL,
  `contratado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `ativo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `elenco`
--

INSERT INTO `elenco` (`id`, `equipe_id`, `jogador_id`, `preco_compra`, `contratado_em`, `ativo`) VALUES
(1, 1, 117, 8.80, '2026-12-04 18:01:47', 1),
(2, 1, 110, 7.50, '2026-12-04 18:01:47', 1),
(3, 1, 113, 8.40, '2026-12-04 18:01:47', 1),
(4, 1, 114, 8.10, '2026-12-04 18:01:47', 1),
(5, 1, 116, 8.20, '2026-12-04 18:01:47', 1),
(6, 1, 120, 8.50, '2026-12-04 18:01:47', 1),
(7, 1, 115, 8.30, '2026-12-04 18:01:47', 1),
(8, 1, 112, 8.20, '2026-12-04 18:01:47', 1),
(9, 1, 119, 8.60, '2026-12-04 18:01:47', 1),
(10, 1, 109, 8.60, '2026-12-04 18:01:47', 1),
(11, 1, 111, 8.50, '2026-12-04 18:01:47', 1),
(12, 1, 118, 8.40, '2026-12-04 18:01:47', 1),
(16, 1, 58, 9.20, '2026-12-04 18:02:02', 1),
(17, 2, 108, 8.10, '2026-12-07 18:19:14', 1),
(18, 2, 106, 8.60, '2026-12-07 18:19:14', 1),
(19, 2, 105, 8.40, '2026-12-07 18:19:14', 1),
(20, 2, 104, 7.90, '2026-12-07 18:19:14', 1),
(21, 2, 98, 7.70, '2026-12-07 18:19:14', 1),
(22, 2, 102, 7.90, '2026-12-07 18:19:14', 1),
(23, 2, 101, 8.10, '2026-12-07 18:19:14', 1),
(24, 2, 107, 8.20, '2026-12-07 18:19:14', 1),
(25, 2, 97, 8.20, '2026-12-07 18:19:14', 1),
(26, 2, 103, 8.50, '2026-12-07 18:19:14', 1),
(27, 2, 100, 8.00, '2026-12-07 18:19:14', 1),
(28, 2, 99, 8.30, '2026-12-07 18:19:14', 1),
(32, 3, 108, 8.10, '2026-12-09 16:11:25', 1),
(33, 3, 106, 8.60, '2026-12-09 16:11:25', 1),
(34, 3, 105, 8.40, '2026-12-09 16:11:25', 1),
(35, 3, 104, 7.90, '2026-12-09 16:11:25', 1),
(36, 3, 98, 7.70, '2026-12-09 16:11:25', 0),
(37, 3, 102, 7.90, '2026-12-09 16:11:25', 1),
(38, 3, 101, 8.10, '2026-12-09 16:11:25', 1),
(39, 3, 107, 8.20, '2026-12-09 16:11:25', 1),
(40, 3, 97, 8.20, '2026-12-09 16:11:25', 1),
(41, 3, 103, 8.50, '2026-12-09 16:11:25', 1),
(42, 3, 100, 8.00, '2026-12-09 16:11:25', 1),
(43, 3, 99, 8.30, '2026-12-09 16:11:25', 1),
(47, 3, 58, 9.20, '2026-12-09 16:11:36', 1),
(48, 3, 10, 9.10, '2026-12-09 17:46:18', 1),
(49, 3, 27, 9.00, '2026-12-09 17:46:26', 1),
(50, 3, 34, 8.90, '2026-12-09 17:46:28', 1),
(51, 1, 261, 7.70, '2026-12-09 18:17:41', 1),
(52, 1, 255, 7.50, '2026-12-09 18:17:41', 1),
(53, 1, 262, 7.40, '2026-12-09 18:17:41', 1),
(54, 1, 253, 7.20, '2026-12-09 18:17:41', 1),
(55, 1, 260, 7.50, '2026-12-09 18:17:41', 1),
(56, 1, 263, 7.80, '2026-12-09 18:17:41', 1),
(57, 1, 258, 7.50, '2026-12-09 18:17:41', 1),
(58, 1, 257, 7.70, '2026-12-09 18:17:41', 1),
(59, 1, 256, 7.40, '2026-12-09 18:17:41', 1),
(60, 1, 254, 7.80, '2026-12-09 18:17:41', 1),
(61, 1, 259, 7.80, '2026-12-09 18:17:41', 1),
(62, 1, 264, 7.80, '2026-12-09 18:17:41', 1),
(63, 2, 241, 7.30, '2026-12-09 18:17:41', 1),
(64, 2, 248, 7.70, '2026-12-09 18:17:41', 1),
(65, 2, 250, 7.60, '2026-12-09 18:17:41', 1),
(66, 2, 251, 7.80, '2026-12-09 18:17:41', 1),
(67, 2, 252, 7.70, '2026-12-09 18:17:41', 1),
(68, 2, 249, 7.80, '2026-12-09 18:17:41', 1),
(69, 2, 243, 7.60, '2026-12-09 18:17:41', 1),
(70, 2, 242, 7.70, '2026-12-09 18:17:41', 1),
(71, 2, 246, 7.50, '2026-12-09 18:17:41', 1),
(72, 2, 247, 7.90, '2026-12-09 18:17:41', 1),
(73, 2, 245, 7.70, '2026-12-09 18:17:41', 1),
(74, 2, 244, 7.50, '2026-12-09 18:17:41', 1),
(75, 3, 241, 7.30, '2026-12-09 18:17:41', 1),
(76, 3, 248, 7.70, '2026-12-09 18:17:41', 1),
(77, 3, 250, 7.60, '2026-12-09 18:17:41', 1),
(78, 3, 251, 7.80, '2026-12-09 18:17:41', 1),
(79, 3, 252, 7.70, '2026-12-09 18:17:41', 1),
(80, 3, 249, 7.80, '2026-12-09 18:17:41', 1),
(81, 3, 243, 7.60, '2026-12-09 18:17:41', 1),
(82, 3, 242, 7.70, '2026-12-09 18:17:41', 1),
(83, 3, 246, 7.50, '2026-12-09 18:17:41', 1),
(84, 3, 247, 7.90, '2026-12-09 18:17:41', 1),
(85, 3, 245, 7.70, '2026-12-09 18:17:41', 1),
(86, 3, 244, 7.50, '2026-12-09 18:17:41', 1),
(114, 4, 698, 7.00, '2026-12-09 19:23:15', 1),
(115, 4, 251, 7.80, '2026-12-09 19:23:15', 1),
(116, 4, 107, 8.20, '2026-12-09 19:23:15', 1),
(117, 4, 701, 7.00, '2026-12-09 19:23:15', 1),
(118, 4, 700, 7.00, '2026-12-09 19:23:15', 1),
(119, 4, 104, 7.90, '2026-12-09 19:23:15', 1),
(120, 4, 702, 7.00, '2026-12-09 19:23:15', 1),
(121, 4, 694, 7.00, '2026-12-09 19:23:15', 1),
(122, 4, 710, 7.00, '2026-12-09 19:23:15', 1),
(123, 4, 108, 8.10, '2026-12-09 19:23:15', 1),
(124, 4, 98, 7.70, '2026-12-09 19:23:15', 1),
(125, 4, 712, 7.00, '2026-12-09 19:23:15', 1),
(126, 4, 692, 7.00, '2026-12-09 19:23:15', 1),
(127, 4, 243, 7.60, '2026-12-09 19:23:15', 1),
(128, 4, 102, 7.90, '2026-12-09 19:23:15', 1),
(129, 4, 711, 7.00, '2026-12-09 19:23:15', 1),
(130, 4, 714, 7.00, '2026-12-09 19:23:15', 1),
(131, 4, 703, 7.00, '2026-12-09 19:23:15', 1),
(132, 4, 704, 7.00, '2026-12-09 19:23:15', 1),
(133, 4, 695, 7.00, '2026-12-09 19:23:15', 1),
(134, 4, 30, 8.00, '2026-12-09 19:23:15', 1),
(135, 4, 101, 8.10, '2026-12-09 19:23:15', 1),
(136, 4, 106, 8.60, '2026-12-09 19:23:15', 1),
(137, 4, 715, 7.00, '2026-12-09 19:23:15', 1),
(138, 4, 103, 8.50, '2026-12-09 19:23:15', 1),
(139, 4, 705, 7.00, '2026-12-09 19:23:15', 1),
(140, 4, 699, 7.00, '2026-12-09 19:23:15', 1),
(141, 4, 706, 7.00, '2026-12-09 19:23:15', 1),
(142, 4, 707, 7.00, '2026-12-09 19:23:15', 1),
(143, 4, 713, 7.00, '2026-12-09 19:23:15', 1),
(144, 4, 693, 7.00, '2026-12-09 19:23:15', 1),
(145, 4, 708, 7.00, '2026-12-09 19:23:15', 1),
(146, 4, 696, 7.00, '2026-12-09 19:23:15', 1),
(147, 4, 100, 8.00, '2026-12-09 19:23:15', 1),
(148, 4, 697, 7.00, '2026-12-09 19:23:15', 1),
(149, 4, 99, 8.30, '2026-12-09 19:23:15', 1),
(150, 4, 25, 8.80, '2026-12-09 19:23:15', 1),
(151, 4, 709, 7.00, '2026-12-09 19:23:15', 1),
(177, 5, 749, 7.00, '2026-12-09 19:34:25', 1),
(178, 5, 753, 7.00, '2026-12-09 19:34:25', 1),
(179, 5, 121, 8.80, '2026-12-09 19:34:25', 1),
(180, 5, 271, 7.60, '2026-12-09 19:34:25', 1),
(181, 5, 123, 8.50, '2026-12-09 19:34:25', 1),
(182, 5, 741, 7.00, '2026-12-09 19:34:25', 1),
(183, 5, 744, 7.00, '2026-12-09 19:34:25', 1),
(184, 5, 745, 7.00, '2026-12-09 19:34:25', 1),
(185, 5, 273, 7.40, '2026-12-09 19:34:25', 1),
(186, 5, 266, 7.50, '2026-12-09 19:34:25', 1),
(187, 5, 268, 7.80, '2026-12-09 19:34:25', 1),
(188, 5, 742, 7.00, '2026-12-09 19:34:25', 1),
(189, 5, 131, 8.50, '2026-12-09 19:34:25', 1),
(190, 5, 739, 7.00, '2026-12-09 19:34:25', 1),
(191, 5, 743, 7.00, '2026-12-09 19:34:25', 1),
(192, 5, 737, 7.00, '2026-12-09 19:34:25', 1),
(193, 5, 127, 8.40, '2026-12-09 19:34:25', 1),
(194, 5, 128, 8.10, '2026-12-09 19:34:25', 1),
(195, 5, 124, 8.20, '2026-12-09 19:34:25', 1),
(196, 5, 751, 7.00, '2026-12-09 19:34:25', 1),
(197, 5, 276, 7.90, '2026-12-09 19:34:25', 1),
(198, 5, 746, 7.00, '2026-12-09 19:34:25', 1),
(199, 5, 129, 8.90, '2026-12-09 19:34:25', 1),
(200, 5, 752, 7.00, '2026-12-09 19:34:25', 1),
(201, 5, 738, 7.00, '2026-12-09 19:34:25', 1),
(202, 5, 748, 7.00, '2026-12-09 19:34:25', 1),
(203, 5, 740, 7.00, '2026-12-09 19:34:25', 1),
(204, 5, 272, 7.60, '2026-12-09 19:34:25', 1),
(205, 5, 750, 7.00, '2026-12-09 19:34:25', 1),
(206, 5, 118, 8.40, '2026-12-09 19:34:25', 1),
(207, 5, 126, 8.30, '2026-12-09 19:34:25', 1),
(208, 5, 747, 7.00, '2026-12-09 19:34:25', 1),
(240, 6, 117, 8.80, '2026-12-09 19:43:06', 1),
(241, 6, 733, 7.00, '2026-12-09 19:43:06', 1),
(242, 6, 113, 8.40, '2026-12-09 19:43:06', 1),
(243, 6, 729, 7.00, '2026-12-09 19:43:06', 1),
(244, 6, 110, 7.50, '2026-12-09 19:43:06', 1),
(245, 6, 735, 7.00, '2026-12-09 19:43:06', 1),
(246, 6, 736, 7.00, '2026-12-09 19:43:06', 1),
(247, 6, 723, 7.00, '2026-12-09 19:43:06', 1),
(248, 6, 114, 8.10, '2026-12-09 19:43:06', 1),
(249, 6, 116, 8.20, '2026-12-09 19:43:06', 1),
(250, 6, 728, 7.00, '2026-12-09 19:43:06', 1),
(251, 6, 717, 7.00, '2026-12-09 19:43:06', 1),
(252, 6, 720, 7.00, '2026-12-09 19:43:06', 1),
(253, 6, 112, 8.20, '2026-12-09 19:43:06', 1),
(254, 6, 719, 7.00, '2026-12-09 19:43:06', 1),
(255, 6, 722, 7.00, '2026-12-09 19:43:06', 1),
(256, 6, 732, 7.00, '2026-12-09 19:43:06', 1),
(257, 6, 718, 7.00, '2026-12-09 19:43:06', 1),
(258, 6, 716, 7.00, '2026-12-09 19:43:06', 1),
(259, 6, 734, 7.00, '2026-12-09 19:43:06', 1),
(260, 6, 724, 7.00, '2026-12-09 19:43:06', 1),
(261, 6, 2, 7.80, '2026-12-09 19:43:06', 1),
(262, 6, 730, 7.00, '2026-12-09 19:43:06', 1),
(263, 6, 727, 7.00, '2026-12-09 19:43:06', 1),
(264, 6, 725, 7.00, '2026-12-09 19:43:06', 1),
(265, 6, 726, 7.00, '2026-12-09 19:43:06', 1),
(266, 6, 109, 8.60, '2026-12-09 19:43:06', 1),
(267, 6, 259, 7.80, '2026-12-09 19:43:06', 1),
(268, 6, 721, 7.00, '2026-12-09 19:43:06', 1),
(269, 6, 731, 7.00, '2026-12-09 19:43:06', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `equipes`
--

CREATE TABLE `equipes` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `clube_id` int(11) DEFAULT NULL,
  `nome` varchar(100) NOT NULL,
  `modo` enum('ONLINE','CARREIRA') NOT NULL,
  `saldo` decimal(10,2) NOT NULL DEFAULT 100.00,
  `criada_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `equipes`
--

INSERT INTO `equipes` (`id`, `usuario_id`, `clube_id`, `nome`, `modo`, `saldo`, `criada_em`) VALUES
(1, 1, 10, 'Internacional', 'CARREIRA', 90.80, '2026-12-04 18:01:47'),
(2, 2, 9, 'Grêmio', 'CARREIRA', 100.00, '2026-12-07 18:19:14'),
(3, 3, 9, 'Grêmio', 'CARREIRA', 63.80, '2026-12-09 16:11:25'),
(4, 4, 9, 'Grêmio', 'CARREIRA', 100.00, '2026-12-09 19:23:15'),
(5, 5, 11, 'Cruzeiro', 'CARREIRA', 100.00, '2026-12-09 19:34:25'),
(6, 6, 10, 'Internacional', 'CARREIRA', 100.00, '2026-12-09 19:43:06');

-- --------------------------------------------------------

--
-- Estrutura para tabela `escalacao_jogadores`
--

CREATE TABLE `escalacao_jogadores` (
  `id` int(11) NOT NULL,
  `escalacao_id` int(11) NOT NULL,
  `jogador_id` int(11) NOT NULL,
  `posicao_campo` varchar(20) NOT NULL,
  `numero_camisa` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `escalacao_jogadores`
--

INSERT INTO `escalacao_jogadores` (`id`, `escalacao_id`, `jogador_id`, `posicao_campo`, `numero_camisa`) VALUES
(1, 1, 97, 'GOL', 1),
(2, 1, 99, 'ZAG1', 2),
(3, 1, 100, 'ZAG2', 3),
(4, 1, 101, 'LAT1', 4),
(5, 1, 102, 'LAT2', 5),
(6, 1, 103, 'MEI1', 6),
(7, 1, 105, 'MEI2', 7),
(8, 1, 104, 'MEI3', 8),
(9, 1, 58, 'ATA1', 9),
(10, 1, 106, 'ATA2', 10),
(11, 1, 107, 'ATA3', 11);

-- --------------------------------------------------------

--
-- Estrutura para tabela `escalacoes`
--

CREATE TABLE `escalacoes` (
  `id` int(11) NOT NULL,
  `equipe_id` int(11) NOT NULL,
  `rodada_id` int(11) DEFAULT NULL,
  `formacao_id` int(11) NOT NULL,
  `modo` enum('ONLINE','CARREIRA') NOT NULL,
  `estilo` enum('EQUILIBRADO','OFENSIVO','DEFENSIVO','TOQUE_DE_BOLA','PELAS_LATERAIS','CONTRA_ATAQUE','RETRANCA','PRESSAO_TOTAL') NOT NULL DEFAULT 'EQUILIBRADO',
  `criada_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `escalacoes`
--

INSERT INTO `escalacoes` (`id`, `equipe_id`, `rodada_id`, `formacao_id`, `modo`, `criada_em`) VALUES
(1, 3, NULL, 1, 'CARREIRA', '2026-12-09 16:11:47');

-- --------------------------------------------------------

--
-- Estrutura para tabela `formacoes`
--

CREATE TABLE `formacoes` (
  `id` int(11) NOT NULL,
  `nome` varchar(10) NOT NULL,
  `goleiros` int(11) NOT NULL DEFAULT 1,
  `defensores` int(11) NOT NULL,
  `meio_campistas` int(11) NOT NULL,
  `atacantes` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `formacoes`
--

INSERT INTO `formacoes` (`id`, `nome`, `goleiros`, `defensores`, `meio_campistas`, `atacantes`) VALUES
(1, '4-3-3', 1, 4, 3, 3),
(2, '4-4-2', 1, 4, 4, 2),
(3, '3-5-2', 1, 3, 5, 2),
(4, '4-2-3-1', 1, 4, 5, 1),
(5, '3-4-3', 1, 3, 4, 3),
(6, '5-3-2', 1, 5, 3, 2),
(7, '5-4-1', 1, 5, 4, 1),
(8, '4-2-4', 1, 4, 2, 4),
(9, '5-2-3', 1, 5, 2, 3);

-- --------------------------------------------------------

--
-- Estrutura para tabela `jogadores`
--

CREATE TABLE `jogadores` (
  `id` int(11) NOT NULL,
  `clube_id` int(11) NOT NULL,
  `nome` varchar(120) NOT NULL,
  `posicao` enum('GOL','ZAG','LAT','MEI','ATA') NOT NULL,
  `forca` int(11) NOT NULL DEFAULT 70,
  `status_elenco` enum('TITULAR','RESERVA') DEFAULT 'TITULAR',
  `nota_ataque` int(11) DEFAULT 50,
  `nota_passe` int(11) DEFAULT 50,
  `nota_defesa` int(11) DEFAULT 50,
  `nota_goleiro` int(11) DEFAULT 0,
  `preco_base` decimal(10,2) DEFAULT 5.00,
  `ativo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `jogadores`
--

INSERT INTO `jogadores` (`id`, `clube_id`, `nome`, `posicao`, `forca`, `status_elenco`, `nota_ataque`, `nota_passe`, `nota_defesa`, `nota_goleiro`, `preco_base`, `ativo`) VALUES
(1, 1, 'Agustín Rossi', 'GOL', 88, 'TITULAR', 80, 86, 80, 93, 8.80, 1),
(2, 10, 'Matheus Cunha', 'GOL', 78, 'RESERVA', 70, 76, 70, 83, 7.80, 1),
(3, 1, 'Léo Pereira', 'ZAG', 84, 'TITULAR', 76, 82, 89, 0, 8.40, 1),
(4, 1, 'Léo Ortiz', 'ZAG', 86, 'TITULAR', 78, 84, 91, 0, 8.60, 1),
(5, 1, 'Alex Sandro', 'LAT', 82, 'RESERVA', 74, 85, 87, 0, 8.20, 1),
(6, 1, 'Guillermo Varela', 'LAT', 79, 'RESERVA', 71, 82, 84, 0, 7.90, 1),
(7, 1, 'Erick Pulgar', 'MEI', 83, 'RESERVA', 83, 86, 75, 0, 8.30, 1),
(8, 1, 'Jorginho', 'MEI', 87, 'TITULAR', 87, 90, 79, 0, 8.70, 1),
(9, 1, 'Nicolás De la Cruz', 'MEI', 86, 'TITULAR', 86, 89, 78, 0, 8.60, 1),
(10, 1, 'Giorgian De Arrascaeta', 'MEI', 91, 'TITULAR', 91, 94, 83, 0, 9.10, 0),
(11, 1, 'Pedro', 'ATA', 90, 'TITULAR', 95, 88, 82, 0, 9.00, 1),
(12, 1, 'Bruno Henrique', 'ATA', 86, 'TITULAR', 91, 84, 78, 0, 8.60, 1),
(13, 2, 'Hugo Souza', 'GOL', 86, 'TITULAR', 78, 84, 78, 91, 8.60, 1),
(14, 2, 'Matheus Donelli', 'GOL', 74, 'RESERVA', 66, 72, 66, 79, 7.40, 0),
(15, 2, 'Gustavo Henrique', 'ZAG', 79, 'TITULAR', 71, 77, 84, 0, 7.90, 1),
(16, 2, 'André Ramalho', 'ZAG', 82, 'TITULAR', 74, 80, 87, 0, 8.20, 1),
(17, 2, 'Matheus Bidu', 'LAT', 77, 'TITULAR', 69, 80, 82, 0, 7.70, 1),
(18, 2, 'Matheuzinho', 'LAT', 80, 'TITULAR', 72, 83, 85, 0, 8.00, 1),
(19, 2, 'Raniele', 'MEI', 81, 'TITULAR', 81, 84, 73, 0, 8.10, 1),
(20, 2, 'Breno Bidon', 'MEI', 78, 'TITULAR', 78, 81, 70, 0, 7.80, 1),
(21, 2, 'Maycon', 'MEI', 79, 'TITULAR', 79, 82, 71, 0, 7.90, 0),
(22, 2, 'Rodrigo Garro', 'MEI', 87, 'TITULAR', 87, 90, 79, 0, 8.70, 1),
(23, 2, 'Yuri Alberto', 'ATA', 85, 'TITULAR', 90, 83, 77, 0, 8.50, 1),
(24, 2, 'Memphis Depay', 'ATA', 89, 'TITULAR', 94, 87, 81, 0, 8.90, 1),
(25, 9, 'Weverton', 'GOL', 88, 'TITULAR', 80, 86, 80, 93, 8.80, 1),
(26, 3, 'Marcelo Lomba', 'GOL', 78, 'RESERVA', 70, 76, 70, 83, 7.80, 1),
(27, 3, 'Gustavo Gómez', 'ZAG', 90, 'TITULAR', 82, 88, 95, 0, 9.00, 1),
(28, 3, 'Murilo', 'ZAG', 85, 'TITULAR', 77, 83, 90, 0, 8.50, 1),
(29, 3, 'Joaquín Piquerez', 'LAT', 86, 'TITULAR', 78, 89, 91, 0, 8.60, 1),
(30, 9, 'Marcos Rocha', 'LAT', 80, 'TITULAR', 72, 83, 85, 0, 8.00, 1),
(31, 3, 'Aníbal Moreno', 'MEI', 84, 'TITULAR', 84, 87, 76, 0, 8.40, 0),
(32, 3, 'Richard Ríos', 'MEI', 85, 'TITULAR', 85, 88, 77, 0, 8.50, 0),
(33, 3, 'Raphael Veiga', 'MEI', 88, 'TITULAR', 88, 91, 80, 0, 8.80, 1),
(34, 3, 'Estêvão', 'ATA', 89, 'TITULAR', 94, 87, 81, 0, 8.90, 0),
(35, 3, 'Vitor Roque', 'ATA', 87, 'TITULAR', 92, 85, 79, 0, 8.70, 1),
(36, 3, 'Felipe Anderson', 'MEI', 85, 'TITULAR', 85, 88, 77, 0, 8.50, 1),
(37, 4, 'Rafael', 'GOL', 86, 'TITULAR', 78, 84, 78, 91, 8.60, 1),
(38, 4, 'Jandrei', 'GOL', 76, 'RESERVA', 68, 74, 68, 81, 7.60, 0),
(39, 4, 'Arboleda', 'ZAG', 85, 'TITULAR', 77, 83, 90, 0, 8.50, 0),
(40, 4, 'Alan Franco', 'ZAG', 83, 'TITULAR', 75, 81, 88, 0, 8.30, 0),
(41, 4, 'Welington', 'LAT', 79, 'TITULAR', 71, 82, 84, 0, 7.90, 0),
(42, 5, 'Igor Vinícius', 'LAT', 78, 'TITULAR', 70, 81, 83, 0, 7.80, 1),
(43, 4, 'Pablo Maia', 'MEI', 84, 'TITULAR', 84, 87, 76, 0, 8.40, 1),
(44, 7, 'Alisson', 'MEI', 82, 'TITULAR', 82, 85, 74, 0, 8.20, 1),
(45, 4, 'Lucas Moura', 'MEI', 89, 'TITULAR', 94, 87, 81, 0, 8.90, 1),
(46, 4, 'Luciano', 'ATA', 85, 'TITULAR', 90, 83, 77, 0, 8.50, 1),
(47, 4, 'Calleri', 'ATA', 87, 'TITULAR', 92, 85, 79, 0, 8.70, 1),
(48, 4, 'Ferreira', 'ATA', 82, 'TITULAR', 87, 80, 74, 0, 8.20, 1),
(49, 5, 'Gabriel Brazão', 'GOL', 82, 'TITULAR', 74, 80, 74, 87, 8.20, 1),
(50, 5, 'João Paulo', 'GOL', 81, 'RESERVA', 73, 79, 73, 86, 8.10, 1),
(51, 5, 'Gil', 'ZAG', 80, 'TITULAR', 72, 78, 85, 0, 8.00, 0),
(52, 5, 'João Basso', 'ZAG', 77, 'TITULAR', 69, 75, 82, 0, 7.70, 1),
(53, 5, 'Guilherme', 'LAT', 80, 'TITULAR', 72, 83, 85, 0, 8.00, 0),
(54, 5, 'Hayner', 'LAT', 75, 'TITULAR', 67, 78, 80, 0, 7.50, 0),
(55, 5, 'João Schmidt', 'MEI', 80, 'TITULAR', 80, 83, 72, 0, 8.00, 1),
(56, 5, 'Diego Pituca', 'MEI', 82, 'TITULAR', 82, 85, 74, 0, 8.20, 0),
(57, 5, 'Giuliano', 'MEI', 81, 'TITULAR', 81, 84, 73, 0, 8.10, 0),
(58, 5, 'Neymar', 'MEI', 92, 'TITULAR', 97, 90, 84, 0, 9.20, 1),
(59, 5, 'Guilherme Augusto', 'ATA', 80, 'TITULAR', 85, 78, 72, 0, 8.00, 0),
(60, 5, 'Weslley Patati', 'ATA', 77, 'TITULAR', 82, 75, 69, 0, 7.70, 0),
(61, 6, 'Léo Jardim', 'GOL', 85, 'TITULAR', 77, 83, 77, 90, 8.50, 1),
(62, 6, 'Pablo', 'ATA', 74, 'RESERVA', 66, 72, 66, 79, 7.40, 1),
(63, 1, 'João Victor', 'ZAG', 83, 'TITULAR', 75, 81, 88, 0, 8.30, 1),
(64, 6, 'Lucas Freitas', 'ZAG', 76, 'TITULAR', 68, 74, 81, 0, 7.60, 0),
(65, 6, 'Lucas Piton', 'LAT', 82, 'TITULAR', 74, 85, 87, 0, 8.20, 1),
(66, 6, 'Paulo Henrique', 'LAT', 79, 'TITULAR', 71, 82, 84, 0, 7.90, 1),
(67, 6, 'Hugo Moura', 'MEI', 79, 'TITULAR', 79, 82, 71, 0, 7.90, 1),
(68, 6, 'Mateus Carvalho', 'MEI', 77, 'TITULAR', 77, 80, 69, 0, 7.70, 1),
(69, 6, 'Payet', 'MEI', 86, 'TITULAR', 86, 89, 78, 0, 8.60, 0),
(70, 5, 'Philippe Coutinho', 'MEI', 87, 'TITULAR', 87, 90, 79, 0, 8.70, 0),
(71, 6, 'Rayan', 'ATA', 80, 'TITULAR', 85, 78, 72, 0, 8.00, 0),
(72, 6, 'Vegetti', 'ATA', 85, 'TITULAR', 90, 83, 77, 0, 8.50, 0),
(73, 7, 'Fábio', 'GOL', 86, 'TITULAR', 78, 84, 78, 91, 8.60, 1),
(74, 7, 'Vitor Eudes', 'GOL', 73, 'RESERVA', 65, 71, 65, 78, 7.30, 1),
(75, 7, 'Thiago Silva', 'ZAG', 89, 'TITULAR', 81, 87, 94, 0, 8.90, 1),
(76, 7, 'Ignácio', 'ZAG', 80, 'TITULAR', 72, 78, 85, 0, 8.00, 1),
(77, 7, 'Marcelo', 'LAT', 84, 'TITULAR', 76, 87, 89, 0, 8.40, 0),
(78, 7, 'Samuel Xavier', 'LAT', 80, 'TITULAR', 72, 83, 85, 0, 8.00, 1),
(79, 7, 'Martinelli', 'MEI', 83, 'TITULAR', 83, 86, 75, 0, 8.30, 1),
(80, 7, 'André', 'MEI', 87, 'TITULAR', 87, 90, 79, 0, 8.70, 0),
(81, 7, 'Paulo Henrique Ganso', 'MEI', 86, 'TITULAR', 86, 89, 78, 0, 8.60, 0),
(82, 3, 'Jhon Arias', 'ATA', 88, 'TITULAR', 93, 86, 80, 0, 8.80, 1),
(83, 7, 'Germán Cano', 'ATA', 88, 'TITULAR', 93, 86, 80, 0, 8.80, 1),
(84, 7, 'Keno', 'ATA', 82, 'TITULAR', 87, 80, 74, 0, 8.20, 0),
(85, 8, 'John', 'GOL', 84, 'TITULAR', 76, 82, 76, 89, 8.40, 0),
(86, 8, 'Raul', 'GOL', 75, 'RESERVA', 67, 73, 67, 80, 7.50, 0),
(87, 3, 'Alexander Barboza', 'ZAG', 84, 'TITULAR', 76, 82, 89, 0, 8.40, 1),
(88, 8, 'Bastos', 'ZAG', 85, 'TITULAR', 77, 83, 90, 0, 8.50, 0),
(89, 8, 'Alex Telles', 'LAT', 84, 'TITULAR', 76, 87, 89, 0, 8.40, 1),
(90, 8, 'Vitinho', 'ATA', 80, 'TITULAR', 72, 83, 85, 0, 8.00, 1),
(91, 3, 'Marlon Freitas', 'MEI', 85, 'TITULAR', 85, 88, 77, 0, 8.50, 1),
(92, 8, 'Gregore', 'MEI', 83, 'TITULAR', 83, 86, 75, 0, 8.30, 0),
(93, 8, 'Eduardo', 'MEI', 82, 'TITULAR', 82, 85, 74, 0, 8.20, 0),
(94, 8, 'Jeffinho', 'ATA', 83, 'TITULAR', 88, 81, 75, 0, 8.30, 0),
(95, 8, 'Igor Jesus', 'ATA', 86, 'TITULAR', 91, 84, 78, 0, 8.60, 0),
(96, 8, 'Luiz Henrique', 'ATA', 89, 'TITULAR', 94, 87, 81, 0, 8.90, 0),
(97, 9, 'Tiago Volpi', 'GOL', 82, 'TITULAR', 74, 80, 74, 87, 8.20, 0),
(98, 9, 'Gabriel Grando', 'GOL', 77, 'RESERVA', 69, 75, 69, 82, 7.70, 1),
(99, 9, 'Walter Kannemann', 'ZAG', 83, 'TITULAR', 75, 81, 88, 0, 8.30, 1),
(100, 9, 'Wagner Leonardo', 'ZAG', 80, 'TITULAR', 72, 78, 85, 0, 8.00, 1),
(101, 9, 'Marlon', 'LAT', 81, 'TITULAR', 73, 84, 86, 0, 8.10, 1),
(102, 9, 'João Pedro', 'LAT', 79, 'TITULAR', 71, 82, 84, 0, 7.90, 1),
(103, 9, 'Mathías Villasanti', 'MEI', 85, 'TITULAR', 85, 88, 77, 0, 8.50, 1),
(104, 9, 'Dodi', 'MEI', 79, 'TITULAR', 79, 82, 71, 0, 7.90, 1),
(105, 9, 'Cristaldo', 'MEI', 84, 'TITULAR', 84, 87, 76, 0, 8.40, 0),
(106, 9, 'Martin Braithwaite', 'ATA', 86, 'TITULAR', 91, 84, 78, 0, 8.60, 1),
(107, 9, 'Cristian Pavón', 'ATA', 82, 'TITULAR', 87, 80, 74, 0, 8.20, 1),
(108, 9, 'Francis Amuzu', 'ATA', 81, 'TITULAR', 86, 79, 73, 0, 8.10, 1),
(109, 10, 'Sergio Rochet', 'GOL', 86, 'TITULAR', 78, 84, 78, 91, 8.60, 1),
(110, 10, 'Anthoni', 'GOL', 75, 'RESERVA', 67, 73, 67, 80, 7.50, 1),
(111, 1, 'Vitão', 'ZAG', 85, 'TITULAR', 77, 83, 90, 0, 8.50, 1),
(112, 10, 'Gabriel Mercado', 'ZAG', 82, 'TITULAR', 74, 80, 87, 0, 8.20, 1),
(113, 10, 'Alexandro Bernabei', 'LAT', 84, 'TITULAR', 76, 87, 89, 0, 8.40, 1),
(114, 10, 'Bruno Gomes', 'LAT', 81, 'TITULAR', 73, 84, 86, 0, 8.10, 1),
(115, 10, 'Fernando', 'MEI', 83, 'TITULAR', 83, 86, 75, 0, 8.30, 0),
(116, 10, 'Bruno Henrique', 'MEI', 82, 'TITULAR', 82, 85, 74, 0, 8.20, 1),
(117, 10, 'Alan Patrick', 'MEI', 88, 'TITULAR', 88, 91, 80, 0, 8.80, 1),
(118, 11, 'Wesley', 'ATA', 84, 'TITULAR', 89, 82, 76, 0, 8.40, 1),
(119, 10, 'Rafael Borré', 'ATA', 86, 'TITULAR', 91, 84, 78, 0, 8.60, 0),
(120, 10, 'Enner Valencia', 'ATA', 85, 'TITULAR', 90, 83, 77, 0, 8.50, 0),
(121, 11, 'Cássio', 'GOL', 88, 'TITULAR', 80, 86, 80, 93, 8.80, 1),
(122, 11, 'Anderson', 'GOL', 78, 'RESERVA', 70, 76, 70, 83, 7.80, 0),
(123, 11, 'Fabrício Bruno', 'ZAG', 85, 'TITULAR', 77, 83, 90, 0, 8.50, 1),
(124, 11, 'Lucas Villalba', 'ZAG', 82, 'TITULAR', 74, 80, 87, 0, 8.20, 1),
(125, 11, 'Kaiki', 'LAT', 78, 'TITULAR', 70, 81, 83, 0, 7.80, 0),
(126, 11, 'William', 'LAT', 83, 'TITULAR', 75, 86, 88, 0, 8.30, 1),
(127, 11, 'Lucas Romero', 'MEI', 84, 'TITULAR', 84, 87, 76, 0, 8.40, 1),
(128, 11, 'Lucas Silva', 'MEI', 81, 'TITULAR', 81, 84, 73, 0, 8.10, 1),
(129, 11, 'Matheus Pereira', 'MEI', 89, 'TITULAR', 89, 92, 81, 0, 8.90, 1),
(130, 5, 'Gabigol', 'ATA', 88, 'TITULAR', 93, 86, 80, 0, 8.80, 0),
(131, 11, 'Kaio Jorge', 'ATA', 85, 'TITULAR', 90, 83, 77, 0, 8.50, 1),
(132, 12, 'Dudu', 'ATA', 84, 'TITULAR', 89, 82, 76, 0, 8.40, 1),
(133, 12, 'Everson', 'GOL', 87, 'TITULAR', 79, 85, 79, 92, 8.70, 1),
(134, 12, 'Matheus Mendes', 'GOL', 75, 'RESERVA', 67, 73, 67, 80, 7.50, 0),
(135, 12, 'Junior Alonso', 'ZAG', 85, 'TITULAR', 77, 83, 90, 0, 8.50, 1),
(136, 12, 'Lyanco', 'ZAG', 83, 'TITULAR', 75, 81, 88, 0, 8.30, 1),
(137, 7, 'Guilherme Arana', 'LAT', 88, 'TITULAR', 80, 91, 93, 0, 8.80, 1),
(138, 12, 'Saravia', 'LAT', 80, 'TITULAR', 72, 83, 85, 0, 8.00, 0),
(139, 12, 'Alan Franco', 'MEI', 83, 'TITULAR', 83, 86, 75, 0, 8.30, 1),
(140, 12, 'Gustavo Scarpa', 'MEI', 87, 'TITULAR', 87, 90, 79, 0, 8.70, 1),
(141, 12, 'Igor Gomes', 'MEI', 81, 'TITULAR', 81, 84, 73, 0, 8.10, 1),
(142, 7, 'Hulk', 'ATA', 91, 'TITULAR', 96, 89, 83, 0, 9.10, 1),
(143, 12, 'Deyverson', 'ATA', 82, 'TITULAR', 87, 80, 74, 0, 8.20, 0),
(144, 3, 'Paulinho', 'ATA', 89, 'TITULAR', 94, 87, 81, 0, 8.90, 1),
(145, 1, 'Dyogo Alves', 'GOL', 74, 'RESERVA', 66, 72, 66, 79, 7.40, 1),
(146, 1, 'Danilo', 'ZAG', 81, 'RESERVA', 73, 79, 86, 0, 8.10, 1),
(147, 1, 'Pablo Marí', 'ZAG', 76, 'RESERVA', 68, 74, 81, 0, 7.60, 0),
(148, 1, 'Natan', 'ZAG', 75, 'RESERVA', 67, 73, 80, 0, 7.50, 0),
(149, 1, 'Ayrton Lucas', 'LAT', 83, 'RESERVA', 75, 86, 88, 0, 8.30, 1),
(150, 1, 'Wesley França', 'LAT', 79, 'RESERVA', 71, 82, 84, 0, 7.90, 0),
(151, 1, 'Allan', 'MEI', 80, 'RESERVA', 80, 83, 72, 0, 8.00, 0),
(152, 1, 'Saul', 'MEI', 82, 'RESERVA', 82, 85, 74, 0, 8.20, 1),
(153, 1, 'Gerson', 'MEI', 84, 'RESERVA', 84, 87, 76, 0, 8.40, 0),
(154, 1, 'Carlos Alcaraz', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 7.80, 0),
(155, 1, 'Luiz Araújo', 'ATA', 82, 'RESERVA', 87, 80, 74, 0, 8.20, 1),
(156, 1, 'Gonzalo Plata', 'ATA', 80, 'RESERVA', 85, 78, 72, 0, 8.00, 1),
(157, 2, 'Felipe Longo', 'GOL', 70, 'RESERVA', 62, 68, 62, 75, 7.00, 1),
(158, 2, 'Félix Torres', 'ZAG', 79, 'RESERVA', 71, 77, 84, 0, 7.90, 0),
(159, 2, 'Cacá', 'ZAG', 75, 'RESERVA', 67, 73, 80, 0, 7.50, 1),
(160, 2, 'Tchoca', 'ZAG', 72, 'RESERVA', 64, 70, 77, 0, 7.20, 0),
(161, 2, 'Fabrizio Angileri', 'LAT', 76, 'RESERVA', 68, 79, 81, 0, 7.60, 1),
(162, 2, 'Hugo', 'LAT', 77, 'RESERVA', 69, 80, 82, 0, 7.70, 0),
(163, 2, 'Alex Santana', 'MEI', 76, 'RESERVA', 76, 79, 68, 0, 7.60, 1),
(164, 2, 'Charles', 'MEI', 72, 'RESERVA', 72, 75, 64, 0, 7.20, 1),
(165, 2, 'José Martínez', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 7.80, 0),
(166, 2, 'André Carrillo', 'MEI', 79, 'RESERVA', 79, 82, 71, 0, 7.90, 1),
(167, 2, 'Talles Magno', 'ATA', 77, 'RESERVA', 82, 75, 69, 0, 7.70, 0),
(168, 2, 'Ángel Romero', 'ATA', 77, 'RESERVA', 82, 75, 69, 0, 7.70, 0),
(169, 3, 'Carlos Miguel', 'GOL', 80, 'RESERVA', 72, 78, 72, 85, 8.00, 1),
(170, 3, 'Bruno Fuchs', 'ZAG', 78, 'RESERVA', 70, 76, 83, 0, 7.80, 1),
(171, 3, 'Micael', 'ZAG', 74, 'RESERVA', 66, 72, 79, 0, 7.40, 0),
(172, 3, 'Vitor Reis', 'ZAG', 77, 'RESERVA', 69, 75, 82, 0, 7.70, 0),
(173, 3, 'Giay', 'LAT', 77, 'RESERVA', 69, 80, 82, 0, 7.70, 0),
(174, 3, 'Caio Paulista', 'LAT', 77, 'RESERVA', 69, 80, 82, 0, 7.70, 0),
(175, 3, 'Zé Rafael', 'MEI', 79, 'RESERVA', 79, 82, 71, 0, 7.90, 0),
(176, 3, 'Fabinho', 'MEI', 74, 'RESERVA', 74, 77, 66, 0, 7.40, 0),
(177, 3, 'Emiliano Martínez', 'MEI', 76, 'RESERVA', 76, 79, 68, 0, 7.60, 1),
(178, 3, 'Maurício', 'MEI', 77, 'RESERVA', 77, 80, 69, 0, 7.70, 1),
(179, 3, 'Facundo Torres', 'ATA', 80, 'RESERVA', 85, 78, 72, 0, 8.00, 0),
(180, 3, 'Flaco López', 'ATA', 79, 'RESERVA', 84, 77, 71, 0, 7.90, 1),
(181, 4, 'Felipe Preis', 'GOL', 70, 'RESERVA', 62, 68, 62, 75, 7.00, 0),
(182, 4, 'Ferraresi', 'ZAG', 77, 'RESERVA', 69, 75, 82, 0, 7.70, 1),
(183, 4, 'Sabino', 'ZAG', 76, 'RESERVA', 68, 74, 81, 0, 7.60, 1),
(184, 4, 'Dória', 'ZAG', 76, 'RESERVA', 68, 74, 81, 0, 7.60, 0),
(185, 4, 'Wendell', 'LAT', 79, 'RESERVA', 71, 82, 84, 0, 7.90, 1),
(186, 4, 'Enzo Díaz', 'LAT', 77, 'RESERVA', 69, 80, 82, 0, 7.70, 1),
(187, 4, 'Bobadilla', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 7.80, 0),
(188, 4, 'Marcos Antônio', 'MEI', 74, 'RESERVA', 74, 77, 66, 0, 7.40, 1),
(189, 4, 'Michel Araújo', 'MEI', 77, 'RESERVA', 77, 80, 69, 0, 7.70, 0),
(190, 4, 'Luiz Gustavo', 'MEI', 76, 'RESERVA', 76, 79, 68, 0, 7.60, 0),
(191, 4, 'André Silva', 'ATA', 76, 'RESERVA', 81, 74, 68, 0, 7.60, 1),
(192, 4, 'Ferreirinha', 'ATA', 77, 'RESERVA', 82, 75, 69, 0, 7.70, 0),
(193, 5, 'Diógenes', 'GOL', 72, 'RESERVA', 64, 70, 64, 77, 7.20, 1),
(194, 5, 'Luan Peres', 'ZAG', 77, 'RESERVA', 69, 75, 82, 0, 7.70, 1),
(195, 5, 'Adonis Frías', 'ZAG', 76, 'RESERVA', 68, 74, 81, 0, 7.60, 1),
(196, 5, 'Zé Ivaldo', 'ZAG', 75, 'RESERVA', 67, 73, 80, 0, 7.50, 0),
(197, 5, 'Escobar', 'LAT', 76, 'RESERVA', 68, 79, 81, 0, 7.60, 0),
(198, 5, 'Aderlan', 'LAT', 75, 'RESERVA', 67, 78, 80, 0, 7.50, 0),
(199, 5, 'Tomás Rincón', 'MEI', 77, 'RESERVA', 77, 80, 69, 0, 7.70, 0),
(200, 5, 'Gabriel Bontempo', 'MEI', 74, 'RESERVA', 74, 77, 66, 0, 7.40, 0),
(201, 5, 'Willian Arão', 'MEI', 74, 'RESERVA', 74, 77, 66, 0, 7.40, 1),
(202, 5, 'Thaciano', 'MEI', 75, 'RESERVA', 75, 78, 67, 0, 7.50, 1),
(203, 5, 'Deivid Washington', 'ATA', 76, 'RESERVA', 81, 74, 68, 0, 7.60, 0),
(204, 5, 'Julio Furch', 'ATA', 77, 'RESERVA', 82, 75, 69, 0, 7.70, 0),
(205, 6, 'Daniel Fuzato', 'GOL', 73, 'RESERVA', 65, 71, 65, 78, 7.30, 1),
(206, 6, 'Léo', 'ZAG', 78, 'RESERVA', 70, 76, 83, 0, 7.80, 0),
(207, 6, 'Robert Renan', 'ZAG', 77, 'RESERVA', 69, 75, 82, 0, 7.70, 1),
(208, 6, 'Maicon', 'ZAG', 74, 'RESERVA', 66, 72, 79, 0, 7.40, 0),
(209, 6, 'Puma Rodríguez', 'LAT', 78, 'RESERVA', 70, 81, 83, 0, 7.80, 1),
(210, 6, 'Victor Luis', 'LAT', 77, 'RESERVA', 69, 80, 82, 0, 7.70, 1),
(211, 6, 'Barbieri', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 7.80, 0),
(212, 6, 'Tchê Tchê', 'MEI', 74, 'RESERVA', 74, 77, 66, 0, 7.40, 1),
(213, 6, 'Jair', 'ZAG', 75, 'RESERVA', 75, 78, 67, 0, 7.50, 1),
(214, 6, 'Sforza', 'MEI', 77, 'RESERVA', 77, 80, 69, 0, 7.70, 0),
(215, 6, 'David', 'ATA', 76, 'RESERVA', 81, 74, 68, 0, 7.60, 1),
(216, 6, 'Nuno Moreira', 'ATA', 77, 'RESERVA', 82, 75, 69, 0, 7.70, 1),
(217, 7, 'Pedro Rangel', 'GOL', 72, 'RESERVA', 64, 70, 64, 77, 7.20, 0),
(218, 7, 'Manoel', 'ZAG', 77, 'RESERVA', 69, 75, 82, 0, 7.70, 0),
(219, 7, 'Freytes', 'ZAG', 76, 'RESERVA', 68, 74, 81, 0, 7.60, 0),
(220, 7, 'Antônio Carlos', 'ZAG', 79, 'RESERVA', 71, 77, 84, 0, 7.90, 0),
(221, 7, 'Gabriel Fuentes', 'LAT', 78, 'RESERVA', 70, 81, 83, 0, 7.80, 0),
(222, 7, 'Guga', 'LAT', 76, 'RESERVA', 68, 79, 81, 0, 7.60, 1),
(223, 7, 'Nonato', 'MEI', 76, 'RESERVA', 76, 79, 68, 0, 7.60, 1),
(224, 7, 'Lima', 'MEI', 76, 'RESERVA', 76, 79, 68, 0, 7.60, 0),
(225, 7, 'Facundo Bernal', 'MEI', 75, 'RESERVA', 75, 78, 67, 0, 7.50, 1),
(226, 7, 'Hércules', 'MEI', 74, 'RESERVA', 74, 77, 66, 0, 7.40, 1),
(227, 7, 'Everaldo', 'ATA', 78, 'RESERVA', 83, 76, 70, 0, 7.80, 0),
(228, 7, 'Kevin Serna', 'ATA', 77, 'RESERVA', 82, 75, 69, 0, 7.70, 1),
(229, 8, 'Gatito Fernández', 'GOL', 74, 'RESERVA', 66, 72, 66, 79, 7.40, 0),
(230, 8, 'Adryelson', 'ZAG', 76, 'RESERVA', 68, 74, 81, 0, 7.60, 0),
(231, 8, 'Jair Cunha', 'ZAG', 75, 'RESERVA', 67, 73, 80, 0, 7.50, 0),
(232, 8, 'Lucas Halter', 'ZAG', 75, 'RESERVA', 67, 73, 80, 0, 7.50, 0),
(233, 8, 'Marçal', 'LAT', 77, 'RESERVA', 69, 80, 82, 0, 7.70, 1),
(234, 8, 'Cuiabano', 'LAT', 77, 'RESERVA', 69, 80, 82, 0, 7.70, 0),
(235, 8, 'Danilo Barbosa', 'MEI', 77, 'RESERVA', 77, 80, 69, 0, 7.70, 0),
(236, 8, 'Newton', 'MEI', 74, 'RESERVA', 74, 77, 66, 0, 7.40, 1),
(237, 8, 'Patrick de Paula', 'MEI', 77, 'RESERVA', 77, 80, 69, 0, 7.70, 0),
(238, 8, 'Allan Saint-Maximin', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 7.80, 0),
(239, 8, 'Arthur Cabral', 'ATA', 79, 'RESERVA', 84, 77, 71, 0, 7.90, 1),
(240, 8, 'Savarino', 'ATA', 81, 'RESERVA', 86, 79, 73, 0, 8.10, 0),
(241, 9, 'Caíque', 'GOL', 73, 'RESERVA', 65, 71, 65, 78, 7.30, 0),
(242, 9, 'Jemerson', 'ZAG', 77, 'RESERVA', 69, 75, 82, 0, 7.70, 0),
(243, 9, 'Gustavo Martins', 'ZAG', 76, 'RESERVA', 68, 74, 81, 0, 7.60, 1),
(244, 9, 'Rodrigo Ely', 'ZAG', 75, 'RESERVA', 67, 73, 80, 0, 7.50, 0),
(245, 9, 'Reinaldo', 'LAT', 77, 'RESERVA', 69, 80, 82, 0, 7.70, 0),
(246, 9, 'Mayk', 'LAT', 75, 'RESERVA', 67, 78, 80, 0, 7.50, 0),
(247, 9, 'Pepê', 'MEI', 79, 'RESERVA', 79, 82, 71, 0, 7.90, 0),
(248, 9, 'Camilo', 'MEI', 77, 'RESERVA', 77, 80, 69, 0, 7.70, 0),
(249, 9, 'Edenilson', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 7.80, 0),
(250, 9, 'Carballo', 'MEI', 76, 'RESERVA', 76, 79, 68, 0, 7.60, 0),
(251, 9, 'Carlos Vinícius', 'ATA', 78, 'RESERVA', 83, 76, 70, 0, 7.80, 1),
(252, 9, 'Cristian Olivera', 'ATA', 77, 'RESERVA', 82, 75, 69, 0, 7.70, 0),
(253, 10, 'Ivan', 'GOL', 72, 'RESERVA', 64, 70, 64, 77, 7.20, 0),
(254, 10, 'Rodrigo Moledo', 'ZAG', 78, 'RESERVA', 70, 76, 83, 0, 7.80, 0),
(255, 10, 'Clayton Sampaio', 'ZAG', 75, 'RESERVA', 67, 73, 80, 0, 7.50, 0),
(256, 10, 'Ricardo Mathias', 'ZAG', 74, 'RESERVA', 66, 72, 79, 0, 7.40, 0),
(257, 10, 'Renê', 'LAT', 77, 'RESERVA', 69, 80, 82, 0, 7.70, 0),
(258, 10, 'Matheus Dias', 'LAT', 75, 'RESERVA', 67, 78, 80, 0, 7.50, 0),
(259, 10, 'Thiago Maia', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 7.80, 1),
(260, 10, 'Johnny', 'MEI', 75, 'RESERVA', 75, 78, 67, 0, 7.50, 0),
(261, 10, 'Charles Aránguiz', 'MEI', 77, 'RESERVA', 77, 80, 69, 0, 7.70, 0),
(262, 10, 'Gustavo Prado', 'MEI', 74, 'RESERVA', 74, 77, 66, 0, 7.40, 0),
(263, 10, 'Lucas Alario', 'ATA', 78, 'RESERVA', 83, 76, 70, 0, 7.80, 0),
(264, 10, 'Wanderson', 'ATA', 78, 'RESERVA', 83, 76, 70, 0, 7.80, 0),
(265, 11, 'Rafael Cabral', 'GOL', 74, 'RESERVA', 66, 72, 66, 79, 7.40, 0),
(266, 11, 'João Marcelo', 'ZAG', 75, 'RESERVA', 67, 73, 80, 0, 7.50, 1),
(267, 11, 'Neris', 'ZAG', 76, 'RESERVA', 68, 74, 81, 0, 7.60, 0),
(268, 11, 'Jonathan Jesus', 'ZAG', 78, 'RESERVA', 70, 76, 83, 0, 7.80, 1),
(269, 11, 'Marlon Cruzeiro', 'LAT', 77, 'RESERVA', 69, 80, 82, 0, 7.70, 0),
(270, 11, 'Kauã Prates', 'LAT', 76, 'RESERVA', 68, 79, 81, 0, 7.60, 0),
(271, 11, 'Christian', 'MEI', 76, 'RESERVA', 76, 79, 68, 0, 7.60, 1),
(272, 11, 'Walace', 'MEI', 76, 'RESERVA', 76, 79, 68, 0, 7.60, 1),
(273, 11, 'Japa', 'MEI', 74, 'RESERVA', 74, 77, 66, 0, 7.40, 1),
(274, 11, 'Rodriguinho', 'MEI', 75, 'RESERVA', 75, 78, 67, 0, 7.50, 0),
(275, 11, 'Juan Dinenno', 'ATA', 79, 'RESERVA', 84, 77, 71, 0, 7.90, 0),
(276, 11, 'Marquinhos', 'ATA', 79, 'RESERVA', 84, 77, 71, 0, 7.90, 1),
(277, 12, 'Gabriel Delfim', 'GOL', 72, 'RESERVA', 64, 70, 64, 77, 7.20, 1),
(278, 12, 'Ruan Tressoldi', 'ZAG', 76, 'RESERVA', 68, 74, 81, 0, 7.60, 1),
(279, 12, 'Mauricio Lemos', 'ZAG', 76, 'RESERVA', 68, 74, 81, 0, 7.60, 0),
(280, 12, 'Igor Rabello', 'ZAG', 77, 'RESERVA', 69, 75, 82, 0, 7.70, 0),
(281, 12, 'Rubens', 'LAT', 76, 'RESERVA', 68, 79, 81, 0, 7.60, 0),
(282, 12, 'Natanael', 'LAT', 76, 'RESERVA', 68, 79, 81, 0, 7.60, 1),
(283, 12, 'Otávio', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 7.80, 0),
(284, 12, 'Fausto Vera', 'MEI', 76, 'RESERVA', 76, 79, 68, 0, 7.60, 0),
(285, 12, 'Bernard', 'MEI', 77, 'RESERVA', 77, 80, 69, 0, 7.70, 1),
(286, 12, 'Battaglia', 'MEI', 76, 'RESERVA', 76, 79, 68, 0, 7.60, 0),
(287, 12, 'Rony', 'ATA', 79, 'RESERVA', 84, 77, 71, 0, 7.90, 0),
(288, 12, 'Biel', 'ATA', 75, 'RESERVA', 80, 73, 67, 0, 7.50, 0),
(571, 1, 'Andrew', 'GOL', 70, 'RESERVA', 70, 70, 70, 70, 7.00, 1),
(572, 1, 'Emerson Royal', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(573, 1, 'Lucas Paquetá', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(574, 1, 'De Arrascaeta', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(575, 1, 'Carrascal', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(576, 1, 'Evertton Araújo', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(577, 1, 'Samuel Lino', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(578, 1, 'Anthony Valencia', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(579, 1, 'Joaquín Freitas', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(580, 2, 'Kauê', 'GOL', 70, 'RESERVA', 70, 70, 70, 70, 7.00, 1),
(581, 2, 'João Vitor', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(582, 2, 'Pedro Milans', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(583, 2, 'Allan', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(584, 2, 'Jesse Lingard', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(585, 2, 'Zakaria Labyad', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(586, 2, 'Pedro Raul', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(587, 2, 'Vitinho', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(588, 2, 'Kayke', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(589, 2, 'Kaio Lima', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(590, 3, 'Bruno Bertinato', 'GOL', 70, 'RESERVA', 70, 70, 70, 70, 7.00, 1),
(591, 3, 'Benedetti', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(592, 3, 'Agustín Giay', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(593, 3, 'Khellven', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(594, 3, 'Jefté', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(595, 3, 'Andreas Pereira', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(596, 3, 'Lucas Evangelista', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(597, 3, 'Allan', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(598, 3, 'Ramón Sosa', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(599, 3, 'Luighi', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(600, 3, 'Erick Belé', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(601, 4, 'Carlos Coronel', 'GOL', 70, 'RESERVA', 70, 70, 70, 70, 7.00, 1),
(602, 4, 'Young', 'GOL', 70, 'RESERVA', 70, 70, 70, 70, 7.00, 1),
(603, 4, 'Rafael Tolói', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(604, 4, 'Domingos Duarte', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(605, 4, 'Robert Arboleda', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(606, 4, 'Cédric', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(607, 4, 'Lucas Ramon', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(608, 4, 'Buta', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(609, 4, 'Damián Bobadilla', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(610, 4, 'Igor Gomes', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(611, 4, 'Cauly', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(612, 4, 'Artur', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(613, 4, 'Ryan Francisco', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(614, 4, 'Tetê', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(615, 4, 'Lucca', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(616, 5, 'Rafael Gonzaga', 'GOL', 70, 'RESERVA', 70, 70, 70, 70, 7.00, 1),
(617, 5, 'Lucas Veríssimo', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(618, 5, 'Gustavo Henrique', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(619, 5, 'Gonzalo Escobar', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(620, 5, 'Rodinei', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(621, 5, 'JP Chermont', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(622, 5, 'Gabriel Menino', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(623, 5, 'Christian Oliva', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(624, 5, 'Rollheiser', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(625, 5, 'Barreal', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(626, 5, 'Miguelito', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(627, 5, 'Gabriel Barbosa', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(628, 5, 'Rony', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(629, 5, 'Tiquinho Soares', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(630, 5, 'Moisés', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(631, 5, 'Gustavo Caballero', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(632, 5, 'Mateus Xavier', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(633, 5, 'Robinho Jr.', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(634, 6, 'Phillipe Gabriel', 'GOL', 70, 'RESERVA', 70, 70, 70, 70, 7.00, 1),
(635, 6, 'Carlos Cuesta', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(636, 6, 'Alan Saldivia', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(637, 6, 'João Vitor', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(638, 6, 'Cuiabano', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(639, 6, 'Thiago Mendes', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(640, 6, 'Santiago Sosa', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(641, 6, 'Johan Rojas', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(642, 6, 'Guilherme Estrella', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(643, 6, 'Lukas Zuccarello', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(644, 6, 'Spinelli', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(645, 6, 'Brenner', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(646, 6, 'Adson', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(647, 6, 'Loide Augusto', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(648, 6, 'Marino Hinestroza', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(649, 6, 'Bruno Duarte', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(650, 6, 'Facundo Colidio', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(651, 7, 'Marcelo Pitaluga', 'GOL', 70, 'RESERVA', 70, 70, 70, 70, 7.00, 1),
(652, 7, 'Juan Freytes', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(653, 7, 'Igor Rabello', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(654, 7, 'Jemmes', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(655, 7, 'Julián Millán', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(656, 7, 'Renê', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(657, 7, 'PH Ganso', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(658, 7, 'Lucho Acosta', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(659, 7, 'Savarino', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(660, 7, 'Otávio', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(661, 7, 'Agustín Canobbio', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(662, 7, 'Soteldo', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(663, 7, 'John Kennedy', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(664, 7, 'Rodrigo Castillo', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(665, 7, 'Vitinho', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(666, 7, 'Wesley Natã', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(667, 8, 'Warleson', 'GOL', 70, 'RESERVA', 70, 70, 70, 70, 7.00, 1),
(668, 8, 'Kauan', 'GOL', 70, 'RESERVA', 70, 70, 70, 70, 7.00, 1),
(669, 8, 'Gabriel Batista', 'GOL', 70, 'RESERVA', 70, 70, 70, 70, 7.00, 1),
(670, 8, 'Alexander Barboza', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(671, 8, 'Nahuel Ferraresi', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(672, 8, 'Arthur Chaves', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(673, 8, 'Kaio Pantaleão', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(674, 8, 'Cristhian Loor', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(675, 8, 'Lucas Villalba', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(676, 8, 'Mateo Ponte', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(677, 8, 'Jhoan Hernández', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(678, 8, 'Allan', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(679, 8, 'Edenilson', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(680, 8, 'Danilo', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(681, 8, 'Cristian Medina', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(682, 8, 'Ziyech', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(683, 8, 'Jordan Barrera', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(684, 8, 'Victor Hugo', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(685, 8, 'Tiquinho Soares', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(686, 8, 'Paulinho', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(687, 8, 'Matheus Martins', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(688, 8, 'Nathan Fernandes', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(689, 8, 'Júnior Santos', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(690, 8, 'Carlos Santos', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(691, 8, 'Huguinho', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(692, 9, 'Gabriel Menegon', 'GOL', 70, 'RESERVA', 70, 70, 70, 70, 7.00, 1),
(693, 9, 'Thiago Beltrame', 'GOL', 70, 'RESERVA', 70, 70, 70, 70, 7.00, 1),
(694, 9, 'Fabián Balbuena', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(695, 9, 'Luis Eduardo', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(696, 9, 'Viery', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(697, 9, 'Wallace', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(698, 9, 'Caio Paulista', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(699, 9, 'Pedro Gabriel', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(700, 9, 'Diego Caito', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(701, 9, 'Danilo Barbosa', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(702, 9, 'Erick Noriega', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(703, 9, 'Juan Nardoni', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(704, 9, 'Leonel Pérez', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(705, 9, 'Monsalve', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(706, 9, 'Riquelme', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(707, 9, 'Roger', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(708, 9, 'Tiago', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(709, 9, 'Willian', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(710, 9, 'Filip Krovinovic', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(711, 9, 'José Enamorado', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(712, 9, 'Gabriel Mec', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(713, 9, 'Tetê', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(714, 9, 'Jovane Cabral', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(715, 9, 'Matheus Nascimento', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(716, 10, 'Kauan Jesus', 'GOL', 70, 'RESERVA', 70, 70, 70, 70, 7.00, 1),
(717, 10, 'Diego Esser', 'GOL', 70, 'RESERVA', 70, 70, 70, 70, 7.00, 1),
(718, 10, 'Juninho', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(719, 10, 'Guillermo Maripán', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(720, 10, 'Félix Torres', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(721, 10, 'Victor Gabriel', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(722, 10, 'João Victor', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(723, 10, 'Braian Aguirre', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(724, 10, 'Matheus Bahia', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(725, 10, 'Rodrigo Villagra', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(726, 10, 'Ronaldo', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(727, 10, 'Paulinho', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(728, 10, 'Calebe', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(729, 10, 'Allex', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(730, 10, 'Niclas Eliasson', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(731, 10, 'Vitinho', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(732, 10, 'Johan Carbonero', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(733, 10, 'Alerrandro', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(734, 10, 'Kayky', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(735, 10, 'Antonio Sanabria', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(736, 10, 'Borré', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(737, 11, 'Leo Aragão', 'GOL', 70, 'RESERVA', 70, 70, 70, 70, 7.00, 1),
(738, 11, 'Otávio', 'GOL', 70, 'RESERVA', 70, 70, 70, 70, 7.00, 1),
(739, 11, 'Kaique Kenji', 'GOL', 70, 'RESERVA', 70, 70, 70, 70, 7.00, 1),
(740, 11, 'Vitão', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(741, 11, 'Fagner', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(742, 11, 'Kaiki Bruno', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(743, 11, 'Kauã Moraes', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(744, 11, 'Gabriel Rojas', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(745, 11, 'Gerson', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(746, 11, 'Matheus Henrique', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(747, 11, 'Zé Lucas', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(748, 11, 'Sinisterra', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(749, 11, 'Arroyo', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(750, 11, 'Wanderson', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(751, 11, 'Luciano Rodríguez', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(752, 11, 'Neiser Villarreal', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(753, 11, 'Bruno Rodrigues', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(754, 12, 'Vitão', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(755, 12, 'Ivan Román', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(756, 12, 'Vitor Hugo', 'ZAG', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(757, 12, 'Renan Lodi', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(758, 12, 'Angelo Preciado', 'LAT', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(759, 12, 'Alexsander', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(760, 12, 'Maycon', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(761, 12, 'Castaño', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(762, 12, 'Reinier', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(763, 12, 'Fred', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(764, 12, 'Hendel Índio', 'MEI', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(765, 12, 'Hulk', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(766, 12, 'Cuello', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(767, 12, 'Cassierra', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(768, 12, 'Alan Minda', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(769, 12, 'Thiago Borbas', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(770, 12, 'Wanderson Júnior', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1),
(771, 12, 'Mamady Cissé', 'ATA', 70, 'RESERVA', 70, 70, 70, 0, 7.00, 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `lances`
--

CREATE TABLE `lances` (
  `id` int(11) NOT NULL,
  `leilao_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `leiloes`
--

CREATE TABLE `leiloes` (
  `id` int(11) NOT NULL,
  `liga_id` int(11) NOT NULL,
  `rodada_id` int(11) DEFAULT NULL,
  `jogador_id` int(11) NOT NULL,
  `valor_atual` decimal(10,2) DEFAULT 0.00,
  `usuario_lider_id` int(11) DEFAULT NULL,
  `proximo_usuario_id` int(11) DEFAULT NULL,
  `inicio_em` datetime NOT NULL,
  `encerra_em` datetime NOT NULL,
  `status` enum('AGUARDANDO','ABERTO','FINALIZADO','CANCELADO') DEFAULT 'AGUARDANDO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `ligas_online`
--

CREATE TABLE `ligas_online` (
  `id` int(11) NOT NULL,
  `criador_id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `codigo_convite` varchar(20) DEFAULT NULL,
  `status` enum('AGUARDANDO','EM_ANDAMENTO','FINALIZADA') DEFAULT 'AGUARDANDO',
  `criada_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `liga_participantes`
--

CREATE TABLE `liga_participantes` (
  `id` int(11) NOT NULL,
  `liga_id` int(11) NOT NULL,
  `equipe_id` int(11) NOT NULL,
  `data_entrada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `partidas_online`
--

CREATE TABLE `partidas_online` (
  `id` int(11) NOT NULL,
  `liga_id` int(11) NOT NULL,
  `rodada_id` int(11) NOT NULL,
  `equipe_casa_id` int(11) NOT NULL,
  `equipe_fora_id` int(11) NOT NULL,
  `gols_casa` int(11) DEFAULT 0,
  `gols_fora` int(11) DEFAULT 0,
  `pontos_casa` decimal(8,2) DEFAULT 0.00,
  `pontos_fora` decimal(8,2) DEFAULT 0.00,
  `status` enum('AGENDADA','EM_ANDAMENTO','FINALIZADA') DEFAULT 'AGENDADA',
  `jogada_em` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `pontuacao_jogadores`
--

CREATE TABLE `pontuacao_jogadores` (
  `id` int(11) NOT NULL,
  `rodada_id` int(11) NOT NULL,
  `jogador_id` int(11) NOT NULL,
  `pontos` decimal(8,2) NOT NULL DEFAULT 0.00,
  `desempenho` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`desempenho`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `rodadas_online`
--

CREATE TABLE `rodadas_online` (
  `id` int(11) NOT NULL,
  `liga_id` int(11) NOT NULL,
  `numero` int(11) NOT NULL,
  `data_inicio` datetime DEFAULT NULL,
  `data_fim` datetime DEFAULT NULL,
  `status` enum('AGUARDANDO','ABERTA','FINALIZADA') DEFAULT 'AGUARDANDO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `salas_online`
--

CREATE TABLE `salas_online` (
  `id` int(11) NOT NULL,
  `codigo` varchar(12) NOT NULL,
  `criador_id` int(11) NOT NULL,
  `status` enum('aguardando','iniciada','finalizada') NOT NULL DEFAULT 'aguardando',
  `max_jogadores` tinyint(4) NOT NULL DEFAULT 2,
  `criada_em` timestamp NULL DEFAULT current_timestamp(),
  `iniciada_em` datetime DEFAULT NULL,
  `finalizada_em` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `salas_online`
--

INSERT INTO `salas_online` (`id`, `codigo`, `criador_id`, `status`, `max_jogadores`, `criada_em`, `iniciada_em`, `finalizada_em`) VALUES
(1, '50CF663E', 1, 'iniciada', 2, '2026-12-08 15:34:45', '2026-12-08 12:36:09', NULL),
(2, 'AB0903EE', 1, 'iniciada', 2, '2026-12-08 15:48:47', '2026-12-08 12:49:01', NULL),
(3, '726A8FB8', 3, 'aguardando', 2, '2026-12-09 16:11:19', NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `salas_online_configuracoes`
--

CREATE TABLE `salas_online_configuracoes` (
  `id` int(11) NOT NULL,
  `sala_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `nome_time` varchar(100) NOT NULL DEFAULT 'Meu Time',
  `formacao_id` int(11) DEFAULT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `pronto` tinyint(1) NOT NULL DEFAULT 0,
  `atualizado_em` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `salas_online_jogadores`
--

CREATE TABLE `salas_online_jogadores` (
  `id` int(11) NOT NULL,
  `sala_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `entrou_em` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `salas_online_jogadores`
--

INSERT INTO `salas_online_jogadores` (`id`, `sala_id`, `usuario_id`, `entrou_em`) VALUES
(1, 1, 1, '2026-12-08 15:34:45'),
(2, 1, 2, '2026-12-08 15:35:46'),
(3, 2, 1, '2026-12-08 15:48:47'),
(4, 2, 2, '2026-12-08 15:48:57'),
(5, 3, 3, '2026-12-09 16:11:19');

-- --------------------------------------------------------

--
-- Estrutura para tabela `temporadas`
--

CREATE TABLE `temporadas` (
  `id` int(11) NOT NULL,
  `carreira_id` int(11) NOT NULL,
  `numero` int(11) NOT NULL,
  `ano` int(11) NOT NULL,
  `status` enum('AGUARDANDO','EM_ANDAMENTO','FINALIZADA') DEFAULT 'AGUARDANDO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `temporadas`
--

INSERT INTO `temporadas` (`id`, `carreira_id`, `numero`, `ano`, `status`) VALUES
(1, 1, 1, 2026, 'EM_ANDAMENTO'),
(2, 2, 1, 2026, 'EM_ANDAMENTO'),
(3, 3, 1, 2026, 'EM_ANDAMENTO'),
(4, 4, 1, 2026, 'EM_ANDAMENTO'),
(5, 5, 1, 2026, 'EM_ANDAMENTO'),
(6, 6, 1, 2026, 'EM_ANDAMENTO');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha_hash` varchar(255) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha_hash`, `criado_em`) VALUES
(1, 'pedro', 'p@gmai.com', '$2y$10$tcmLaM/9FIgRF.Q7QdDckuXSkx/yr36qrZ2yKhwM3BnWGuEny41bC', '2026-12-04 18:01:41'),
(2, 'lucas', 'lucasmatheusmatos03@gmail.com', '$2y$10$DSZt4VSgHlt/Cq28jOw93O.aV8USBxINOEdCbv/g9a0OHpVVMRera', '2026-12-07 18:19:07'),
(3, 'Gabriel Sandes', 's@s.com', '$2y$10$G6Ka1YD1oTaOhuMKAmuiAOKrBGV4cQz8GzEFitQbUkhx3GGUBhwJm', '2026-12-09 16:10:55'),
(4, '1', '1@1.com', '$2y$10$7nPlXXgvs.uo3HvD.sCX.uXDjhjNgThpFjBErZSJNXUl65JGenizu', '2026-12-09 19:23:10'),
(5, '2', '2@2.com', '$2y$10$i7CbtFvT7tk.6m9p1PLWiuybJ5eweBFvdW4uB2.aOBOZ4WmftDDPm', '2026-12-09 19:34:21'),
(6, '3', '3@3.com', '$2y$10$DLSX0We3Wxnmp0qSmNNrHOpWDRhdsm/QPIV.VXWBXjPq1rSW2qUyS', '2026-12-09 19:43:01');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `calendario`
--
ALTER TABLE `calendario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `clube_casa_id` (`clube_casa_id`),
  ADD KEY `clube_fora_id` (`clube_fora_id`),
  ADD KEY `idx_calendario_rodada` (`temporada_id`,`rodada`),
  ADD KEY `idx_calendario_agenda` (`local_partida`,`data_hora`);

--
-- Índices de tabela `carreiras`
--
ALTER TABLE `carreiras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `equipe_id` (`equipe_id`),
  ADD KEY `clube_id` (`clube_id`);

--
-- Índices de tabela `classificacao`
--
ALTER TABLE `classificacao`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `temporada_id` (`temporada_id`,`clube_id`),
  ADD KEY `clube_id` (`clube_id`);

--
-- Índices de tabela `clubes`
--
ALTER TABLE `clubes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices de tabela `copas`
--
ALTER TABLE `copas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `temporada_id` (`temporada_id`),
  ADD KEY `campeao_id` (`campeao_id`);

--
-- Índices de tabela `copa_confrontos`
--
ALTER TABLE `copa_confrontos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `copa_id` (`copa_id`,`fase`,`jogo`),
  ADD KEY `clube_casa_id` (`clube_casa_id`),
  ADD KEY `clube_fora_id` (`clube_fora_id`),
  ADD KEY `vencedor_id` (`vencedor_id`);

--
-- Índices de tabela `copa_participantes`
--
ALTER TABLE `copa_participantes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `copa_id` (`copa_id`,`clube_id`),
  ADD KEY `clube_id` (`clube_id`);

--
-- Índices de tabela `elenco`
--
ALTER TABLE `elenco`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `equipe_id` (`equipe_id`,`jogador_id`),
  ADD KEY `jogador_id` (`jogador_id`);

--
-- Índices de tabela `equipes`
--
ALTER TABLE `equipes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `clube_id` (`clube_id`);

--
-- Índices de tabela `escalacao_jogadores`
--
ALTER TABLE `escalacao_jogadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `escalacao_id` (`escalacao_id`,`jogador_id`),
  ADD UNIQUE KEY `escalacao_id_2` (`escalacao_id`,`posicao_campo`),
  ADD KEY `jogador_id` (`jogador_id`);

--
-- Índices de tabela `escalacoes`
--
ALTER TABLE `escalacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `equipe_id` (`equipe_id`),
  ADD KEY `rodada_id` (`rodada_id`),
  ADD KEY `formacao_id` (`formacao_id`);

--
-- Índices de tabela `formacoes`
--
ALTER TABLE `formacoes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices de tabela `jogadores`
--
ALTER TABLE `jogadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_jogador_clube` (`clube_id`,`nome`);

--
-- Índices de tabela `lances`
--
ALTER TABLE `lances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `idx_lances_leilao` (`leilao_id`,`criado_em`);

--
-- Índices de tabela `leiloes`
--
ALTER TABLE `leiloes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `liga_id` (`liga_id`),
  ADD KEY `rodada_id` (`rodada_id`),
  ADD KEY `jogador_id` (`jogador_id`),
  ADD KEY `usuario_lider_id` (`usuario_lider_id`),
  ADD KEY `proximo_usuario_id` (`proximo_usuario_id`);

--
-- Índices de tabela `ligas_online`
--
ALTER TABLE `ligas_online`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo_convite` (`codigo_convite`),
  ADD KEY `criador_id` (`criador_id`);

--
-- Índices de tabela `liga_participantes`
--
ALTER TABLE `liga_participantes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `liga_id` (`liga_id`,`equipe_id`),
  ADD KEY `equipe_id` (`equipe_id`);

--
-- Índices de tabela `partidas_online`
--
ALTER TABLE `partidas_online`
  ADD PRIMARY KEY (`id`),
  ADD KEY `liga_id` (`liga_id`),
  ADD KEY `rodada_id` (`rodada_id`),
  ADD KEY `equipe_casa_id` (`equipe_casa_id`),
  ADD KEY `equipe_fora_id` (`equipe_fora_id`);

--
-- Índices de tabela `pontuacao_jogadores`
--
ALTER TABLE `pontuacao_jogadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rodada_id` (`rodada_id`,`jogador_id`),
  ADD KEY `jogador_id` (`jogador_id`);

--
-- Índices de tabela `rodadas_online`
--
ALTER TABLE `rodadas_online`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `liga_id` (`liga_id`,`numero`);

--
-- Índices de tabela `salas_online`
--
ALTER TABLE `salas_online`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Índices de tabela `salas_online_configuracoes`
--
ALTER TABLE `salas_online_configuracoes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_sala_usuario` (`sala_id`,`usuario_id`),
  ADD KEY `fk_online_config_usuario` (`usuario_id`),
  ADD KEY `fk_online_config_formacao` (`formacao_id`);

--
-- Índices de tabela `salas_online_jogadores`
--
ALTER TABLE `salas_online_jogadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jogador_por_sala` (`sala_id`,`usuario_id`);

--
-- Índices de tabela `temporadas`
--
ALTER TABLE `temporadas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `carreira_id` (`carreira_id`,`numero`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `calendario`
--
ALTER TABLE `calendario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=793;

--
-- AUTO_INCREMENT de tabela `carreiras`
--
ALTER TABLE `carreiras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `classificacao`
--
ALTER TABLE `classificacao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `clubes`
--
ALTER TABLE `clubes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `copas`
--
ALTER TABLE `copas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `copa_confrontos`
--
ALTER TABLE `copa_confrontos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de tabela `copa_participantes`
--
ALTER TABLE `copa_participantes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT de tabela `elenco`
--
ALTER TABLE `elenco`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=271;

--
-- AUTO_INCREMENT de tabela `equipes`
--
ALTER TABLE `equipes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `escalacao_jogadores`
--
ALTER TABLE `escalacao_jogadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de tabela `escalacoes`
--
ALTER TABLE `escalacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `formacoes`
--
ALTER TABLE `formacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `jogadores`
--
ALTER TABLE `jogadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=928;

--
-- AUTO_INCREMENT de tabela `lances`
--
ALTER TABLE `lances`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `leiloes`
--
ALTER TABLE `leiloes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `ligas_online`
--
ALTER TABLE `ligas_online`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `liga_participantes`
--
ALTER TABLE `liga_participantes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `partidas_online`
--
ALTER TABLE `partidas_online`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `pontuacao_jogadores`
--
ALTER TABLE `pontuacao_jogadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `rodadas_online`
--
ALTER TABLE `rodadas_online`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `salas_online`
--
ALTER TABLE `salas_online`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `salas_online_configuracoes`
--
ALTER TABLE `salas_online_configuracoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `salas_online_jogadores`
--
ALTER TABLE `salas_online_jogadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `temporadas`
--
ALTER TABLE `temporadas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `calendario`
--
ALTER TABLE `calendario`
  ADD CONSTRAINT `calendario_ibfk_1` FOREIGN KEY (`temporada_id`) REFERENCES `temporadas` (`id`),
  ADD CONSTRAINT `calendario_ibfk_2` FOREIGN KEY (`clube_casa_id`) REFERENCES `clubes` (`id`),
  ADD CONSTRAINT `calendario_ibfk_3` FOREIGN KEY (`clube_fora_id`) REFERENCES `clubes` (`id`);

--
-- Restrições para tabelas `carreiras`
--
ALTER TABLE `carreiras`
  ADD CONSTRAINT `carreiras_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `carreiras_ibfk_2` FOREIGN KEY (`equipe_id`) REFERENCES `equipes` (`id`),
  ADD CONSTRAINT `carreiras_ibfk_3` FOREIGN KEY (`clube_id`) REFERENCES `clubes` (`id`);

--
-- Restrições para tabelas `classificacao`
--
ALTER TABLE `classificacao`
  ADD CONSTRAINT `classificacao_ibfk_1` FOREIGN KEY (`temporada_id`) REFERENCES `temporadas` (`id`),
  ADD CONSTRAINT `classificacao_ibfk_2` FOREIGN KEY (`clube_id`) REFERENCES `clubes` (`id`);

--
-- Restrições para tabelas `copas`
--
ALTER TABLE `copas`
  ADD CONSTRAINT `copas_ibfk_1` FOREIGN KEY (`temporada_id`) REFERENCES `temporadas` (`id`),
  ADD CONSTRAINT `copas_ibfk_2` FOREIGN KEY (`campeao_id`) REFERENCES `clubes` (`id`);

--
-- Restrições para tabelas `copa_confrontos`
--
ALTER TABLE `copa_confrontos`
  ADD CONSTRAINT `copa_confrontos_ibfk_1` FOREIGN KEY (`copa_id`) REFERENCES `copas` (`id`),
  ADD CONSTRAINT `copa_confrontos_ibfk_2` FOREIGN KEY (`clube_casa_id`) REFERENCES `clubes` (`id`),
  ADD CONSTRAINT `copa_confrontos_ibfk_3` FOREIGN KEY (`clube_fora_id`) REFERENCES `clubes` (`id`),
  ADD CONSTRAINT `copa_confrontos_ibfk_4` FOREIGN KEY (`vencedor_id`) REFERENCES `clubes` (`id`);

--
-- Restrições para tabelas `copa_participantes`
--
ALTER TABLE `copa_participantes`
  ADD CONSTRAINT `copa_participantes_ibfk_1` FOREIGN KEY (`copa_id`) REFERENCES `copas` (`id`),
  ADD CONSTRAINT `copa_participantes_ibfk_2` FOREIGN KEY (`clube_id`) REFERENCES `clubes` (`id`);

--
-- Restrições para tabelas `elenco`
--
ALTER TABLE `elenco`
  ADD CONSTRAINT `elenco_ibfk_1` FOREIGN KEY (`equipe_id`) REFERENCES `equipes` (`id`),
  ADD CONSTRAINT `elenco_ibfk_2` FOREIGN KEY (`jogador_id`) REFERENCES `jogadores` (`id`);

--
-- Restrições para tabelas `equipes`
--
ALTER TABLE `equipes`
  ADD CONSTRAINT `equipes_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `equipes_ibfk_2` FOREIGN KEY (`clube_id`) REFERENCES `clubes` (`id`);

--
-- Restrições para tabelas `escalacao_jogadores`
--
ALTER TABLE `escalacao_jogadores`
  ADD CONSTRAINT `escalacao_jogadores_ibfk_1` FOREIGN KEY (`escalacao_id`) REFERENCES `escalacoes` (`id`),
  ADD CONSTRAINT `escalacao_jogadores_ibfk_2` FOREIGN KEY (`jogador_id`) REFERENCES `jogadores` (`id`);

--
-- Restrições para tabelas `escalacoes`
--
ALTER TABLE `escalacoes`
  ADD CONSTRAINT `escalacoes_ibfk_1` FOREIGN KEY (`equipe_id`) REFERENCES `equipes` (`id`),
  ADD CONSTRAINT `escalacoes_ibfk_2` FOREIGN KEY (`rodada_id`) REFERENCES `rodadas_online` (`id`),
  ADD CONSTRAINT `escalacoes_ibfk_3` FOREIGN KEY (`formacao_id`) REFERENCES `formacoes` (`id`);

--
-- Restrições para tabelas `jogadores`
--
ALTER TABLE `jogadores`
  ADD CONSTRAINT `jogadores_ibfk_1` FOREIGN KEY (`clube_id`) REFERENCES `clubes` (`id`);

--
-- Restrições para tabelas `lances`
--
ALTER TABLE `lances`
  ADD CONSTRAINT `lances_ibfk_1` FOREIGN KEY (`leilao_id`) REFERENCES `leiloes` (`id`),
  ADD CONSTRAINT `lances_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `leiloes`
--
ALTER TABLE `leiloes`
  ADD CONSTRAINT `leiloes_ibfk_1` FOREIGN KEY (`liga_id`) REFERENCES `ligas_online` (`id`),
  ADD CONSTRAINT `leiloes_ibfk_2` FOREIGN KEY (`rodada_id`) REFERENCES `rodadas_online` (`id`),
  ADD CONSTRAINT `leiloes_ibfk_3` FOREIGN KEY (`jogador_id`) REFERENCES `jogadores` (`id`),
  ADD CONSTRAINT `leiloes_ibfk_4` FOREIGN KEY (`usuario_lider_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `leiloes_ibfk_5` FOREIGN KEY (`proximo_usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `ligas_online`
--
ALTER TABLE `ligas_online`
  ADD CONSTRAINT `ligas_online_ibfk_1` FOREIGN KEY (`criador_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `liga_participantes`
--
ALTER TABLE `liga_participantes`
  ADD CONSTRAINT `liga_participantes_ibfk_1` FOREIGN KEY (`liga_id`) REFERENCES `ligas_online` (`id`),
  ADD CONSTRAINT `liga_participantes_ibfk_2` FOREIGN KEY (`equipe_id`) REFERENCES `equipes` (`id`);

--
-- Restrições para tabelas `partidas_online`
--
ALTER TABLE `partidas_online`
  ADD CONSTRAINT `partidas_online_ibfk_1` FOREIGN KEY (`liga_id`) REFERENCES `ligas_online` (`id`),
  ADD CONSTRAINT `partidas_online_ibfk_2` FOREIGN KEY (`rodada_id`) REFERENCES `rodadas_online` (`id`),
  ADD CONSTRAINT `partidas_online_ibfk_3` FOREIGN KEY (`equipe_casa_id`) REFERENCES `equipes` (`id`),
  ADD CONSTRAINT `partidas_online_ibfk_4` FOREIGN KEY (`equipe_fora_id`) REFERENCES `equipes` (`id`);

--
-- Restrições para tabelas `pontuacao_jogadores`
--
ALTER TABLE `pontuacao_jogadores`
  ADD CONSTRAINT `pontuacao_jogadores_ibfk_1` FOREIGN KEY (`rodada_id`) REFERENCES `rodadas_online` (`id`),
  ADD CONSTRAINT `pontuacao_jogadores_ibfk_2` FOREIGN KEY (`jogador_id`) REFERENCES `jogadores` (`id`);

--
-- Restrições para tabelas `rodadas_online`
--
ALTER TABLE `rodadas_online`
  ADD CONSTRAINT `rodadas_online_ibfk_1` FOREIGN KEY (`liga_id`) REFERENCES `ligas_online` (`id`);

--
-- Restrições para tabelas `salas_online_configuracoes`
--
ALTER TABLE `salas_online_configuracoes`
  ADD CONSTRAINT `fk_online_config_formacao` FOREIGN KEY (`formacao_id`) REFERENCES `formacoes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_online_config_sala` FOREIGN KEY (`sala_id`) REFERENCES `salas_online` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_online_config_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `salas_online_jogadores`
--
ALTER TABLE `salas_online_jogadores`
  ADD CONSTRAINT `fk_online_sala` FOREIGN KEY (`sala_id`) REFERENCES `salas_online` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `temporadas`
--
ALTER TABLE `temporadas`
  ADD CONSTRAINT `temporadas_ibfk_1` FOREIGN KEY (`carreira_id`) REFERENCES `carreiras` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
