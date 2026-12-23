-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 11/12/2026 às 04:08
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
(265, 3, 1, 1, 12, '2026-12-12 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(266, 3, 1, 2, 11, '2026-12-12 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(267, 3, 1, 3, 10, '2026-12-12 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(268, 3, 1, 4, 9, '2026-12-12 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(269, 3, 1, 5, 8, '2026-12-12 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(270, 3, 1, 6, 7, '2026-12-12 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(271, 3, 2, 11, 1, '2026-12-19 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(272, 3, 2, 10, 12, '2026-12-19 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(273, 3, 2, 9, 2, '2026-12-19 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(274, 3, 2, 8, 3, '2026-12-19 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(275, 3, 2, 7, 4, '2026-12-19 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(276, 3, 2, 6, 5, '2026-12-19 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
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
(529, 5, 1, 1, 12, '2026-12-12 16:00:00', 'Estádio do Flamengo', 1, 3, 'FINALIZADA'),
(530, 5, 1, 2, 11, '2026-12-12 18:30:00', 'Estádio do Corinthians', 0, 4, 'FINALIZADA'),
(531, 5, 1, 3, 10, '2026-12-12 21:00:00', 'Estádio do Palmeiras', 1, 3, 'FINALIZADA'),
(532, 5, 1, 4, 9, '2026-12-12 16:00:00', 'Estádio do São Paulo', 3, 2, 'FINALIZADA'),
(533, 5, 1, 5, 8, '2026-12-12 18:30:00', 'Estádio do Santos', 1, 2, 'FINALIZADA'),
(534, 5, 1, 6, 7, '2026-12-12 21:00:00', 'Estádio do Vasco', 0, 1, 'FINALIZADA'),
(535, 5, 2, 11, 1, '2026-12-19 16:00:00', 'Estádio do Cruzeiro', 1, 0, 'FINALIZADA'),
(536, 5, 2, 10, 12, '2026-12-19 18:30:00', 'Estádio do Internacional', 1, 1, 'FINALIZADA'),
(537, 5, 2, 9, 2, '2026-12-19 21:00:00', 'Estádio do Grêmio', 0, 1, 'FINALIZADA'),
(538, 5, 2, 8, 3, '2026-12-19 16:00:00', 'Estádio do Botafogo', 0, 0, 'FINALIZADA'),
(539, 5, 2, 7, 4, '2026-12-19 18:30:00', 'Estádio do Fluminense', 0, 2, 'FINALIZADA'),
(540, 5, 2, 6, 5, '2026-12-19 21:00:00', 'Estádio do Vasco', 1, 0, 'FINALIZADA'),
(541, 5, 3, 1, 10, '2026-12-26 16:00:00', 'Estádio do Flamengo', 2, 1, 'FINALIZADA'),
(542, 5, 3, 11, 9, '2026-12-26 18:30:00', 'Estádio do Cruzeiro', 0, 0, 'FINALIZADA'),
(543, 5, 3, 12, 8, '2026-12-26 21:00:00', 'Estádio do Atlético-MG', 3, 1, 'FINALIZADA'),
(544, 5, 3, 2, 7, '2026-12-26 16:00:00', 'Estádio do Corinthians', 3, 2, 'FINALIZADA'),
(545, 5, 3, 3, 6, '2026-12-26 18:30:00', 'Estádio do Palmeiras', 0, 2, 'FINALIZADA'),
(546, 5, 3, 4, 5, '2026-12-26 21:00:00', 'Estádio do São Paulo', 2, 1, 'FINALIZADA'),
(547, 5, 4, 9, 1, '2027-01-02 16:00:00', 'Estádio do Grêmio', 3, 0, 'FINALIZADA'),
(548, 5, 4, 8, 10, '2027-01-02 18:30:00', 'Estádio do Botafogo', 2, 2, 'FINALIZADA'),
(549, 5, 4, 7, 11, '2027-01-02 21:00:00', 'Estádio do Fluminense', 2, 1, 'FINALIZADA'),
(550, 5, 4, 6, 12, '2027-01-02 16:00:00', 'Estádio do Vasco', 0, 2, 'FINALIZADA'),
(551, 5, 4, 5, 2, '2027-01-02 18:30:00', 'Estádio do Santos', 5, 1, 'FINALIZADA'),
(552, 5, 4, 4, 3, '2027-01-02 21:00:00', 'Estádio do São Paulo', 0, 2, 'FINALIZADA'),
(553, 5, 5, 1, 8, '2027-01-09 16:00:00', 'Estádio do Flamengo', 3, 0, 'FINALIZADA'),
(554, 5, 5, 9, 7, '2027-01-09 18:30:00', 'Estádio do Grêmio', 4, 0, 'FINALIZADA'),
(555, 5, 5, 10, 6, '2027-01-09 21:00:00', 'Estádio do Internacional', 5, 5, 'FINALIZADA'),
(556, 5, 5, 11, 5, '2027-01-09 16:00:00', 'Estádio do Cruzeiro', 0, 1, 'FINALIZADA'),
(557, 5, 5, 12, 4, '2027-01-09 18:30:00', 'Estádio do Atlético-MG', 4, 1, 'FINALIZADA'),
(558, 5, 5, 2, 3, '2027-01-09 21:00:00', 'Estádio do Corinthians', 0, 2, 'FINALIZADA'),
(559, 5, 6, 7, 1, '2027-01-16 16:00:00', 'Estádio do Fluminense', 3, 1, 'FINALIZADA'),
(560, 5, 6, 6, 8, '2027-01-16 18:30:00', 'Estádio do Vasco', 0, 1, 'FINALIZADA'),
(561, 5, 6, 5, 9, '2027-01-16 21:00:00', 'Estádio do Santos', 1, 2, 'FINALIZADA'),
(562, 5, 6, 4, 10, '2027-01-16 16:00:00', 'Estádio do São Paulo', 2, 2, 'FINALIZADA'),
(563, 5, 6, 3, 11, '2027-01-16 18:30:00', 'Estádio do Palmeiras', 1, 2, 'FINALIZADA'),
(564, 5, 6, 2, 12, '2027-01-16 21:00:00', 'Estádio do Corinthians', 2, 1, 'FINALIZADA');
INSERT INTO `calendario` (`id`, `temporada_id`, `rodada`, `clube_casa_id`, `clube_fora_id`, `data_hora`, `local_partida`, `gols_casa`, `gols_fora`, `status`) VALUES
(565, 5, 7, 1, 6, '2027-01-23 16:00:00', 'Estádio do Flamengo', 1, 3, 'FINALIZADA'),
(566, 5, 7, 7, 5, '2027-01-23 18:30:00', 'Estádio do Fluminense', 2, 2, 'FINALIZADA'),
(567, 5, 7, 8, 4, '2027-01-23 21:00:00', 'Estádio do Botafogo', 2, 1, 'FINALIZADA'),
(568, 5, 7, 9, 3, '2027-01-23 16:00:00', 'Estádio do Grêmio', 2, 1, 'FINALIZADA'),
(569, 5, 7, 10, 2, '2027-01-23 18:30:00', 'Estádio do Internacional', 0, 1, 'FINALIZADA'),
(570, 5, 7, 11, 12, '2027-01-23 21:00:00', 'Estádio do Cruzeiro', 1, 1, 'FINALIZADA'),
(571, 5, 8, 5, 1, '2027-01-30 16:00:00', 'Estádio do Santos', 0, 1, 'FINALIZADA'),
(572, 5, 8, 4, 6, '2027-01-30 18:30:00', 'Estádio do São Paulo', 2, 2, 'FINALIZADA'),
(573, 5, 8, 3, 7, '2027-01-30 21:00:00', 'Estádio do Palmeiras', 1, 2, 'FINALIZADA'),
(574, 5, 8, 2, 8, '2027-01-30 16:00:00', 'Estádio do Corinthians', 5, 0, 'FINALIZADA'),
(575, 5, 8, 12, 9, '2027-01-30 18:30:00', 'Estádio do Atlético-MG', 3, 1, 'FINALIZADA'),
(576, 5, 8, 11, 10, '2027-01-30 21:00:00', 'Estádio do Cruzeiro', 2, 4, 'FINALIZADA'),
(577, 5, 9, 1, 4, '2027-02-06 16:00:00', 'Estádio do Flamengo', 0, 1, 'FINALIZADA'),
(578, 5, 9, 5, 3, '2027-02-06 18:30:00', 'Estádio do Santos', 2, 3, 'FINALIZADA'),
(579, 5, 9, 6, 2, '2027-02-06 21:00:00', 'Estádio do Vasco', 4, 1, 'FINALIZADA'),
(580, 5, 9, 7, 12, '2027-02-06 16:00:00', 'Estádio do Fluminense', 0, 0, 'FINALIZADA'),
(581, 5, 9, 8, 11, '2027-02-06 18:30:00', 'Estádio do Botafogo', 2, 2, 'FINALIZADA'),
(582, 5, 9, 9, 10, '2027-02-06 21:00:00', 'Estádio do Grêmio', 2, 2, 'FINALIZADA'),
(583, 5, 10, 3, 1, '2027-02-13 16:00:00', 'Estádio do Palmeiras', 0, 1, 'FINALIZADA'),
(584, 5, 10, 2, 4, '2027-02-13 18:30:00', 'Estádio do Corinthians', 1, 3, 'FINALIZADA'),
(585, 5, 10, 12, 5, '2027-02-13 21:00:00', 'Estádio do Atlético-MG', 1, 1, 'FINALIZADA'),
(586, 5, 10, 11, 6, '2027-02-13 16:00:00', 'Estádio do Cruzeiro', 2, 1, 'FINALIZADA'),
(587, 5, 10, 10, 7, '2027-02-13 18:30:00', 'Estádio do Internacional', 0, 1, 'FINALIZADA'),
(588, 5, 10, 9, 8, '2027-02-13 21:00:00', 'Estádio do Grêmio', 1, 0, 'FINALIZADA'),
(589, 5, 11, 1, 2, '2027-02-20 16:00:00', 'Estádio do Flamengo', 1, 1, 'FINALIZADA'),
(590, 5, 11, 3, 12, '2027-02-20 18:30:00', 'Estádio do Palmeiras', 0, 0, 'FINALIZADA'),
(591, 5, 11, 4, 11, '2027-02-20 21:00:00', 'Estádio do São Paulo', 1, 3, 'FINALIZADA'),
(592, 5, 11, 5, 10, '2027-02-20 16:00:00', 'Estádio do Santos', 1, 2, 'FINALIZADA'),
(593, 5, 11, 6, 9, '2027-02-20 18:30:00', 'Estádio do Vasco', 2, 2, 'FINALIZADA'),
(594, 5, 11, 7, 8, '2027-02-20 21:00:00', 'Estádio do Fluminense', 1, 2, 'FINALIZADA'),
(595, 5, 12, 12, 1, '2027-02-27 16:00:00', 'Estádio do Atlético-MG', 2, 2, 'FINALIZADA'),
(596, 5, 12, 11, 2, '2027-02-27 18:30:00', 'Estádio do Cruzeiro', 2, 1, 'FINALIZADA'),
(597, 5, 12, 10, 3, '2027-02-27 21:00:00', 'Estádio do Internacional', 1, 1, 'FINALIZADA'),
(598, 5, 12, 9, 4, '2027-02-27 16:00:00', 'Estádio do Grêmio', 0, 1, 'FINALIZADA'),
(599, 5, 12, 8, 5, '2027-02-27 18:30:00', 'Estádio do Botafogo', 0, 1, 'FINALIZADA'),
(600, 5, 12, 7, 6, '2027-02-27 21:00:00', 'Estádio do Fluminense', 1, 2, 'FINALIZADA'),
(601, 5, 13, 1, 11, '2027-03-06 16:00:00', 'Estádio do Flamengo', 3, 1, 'FINALIZADA'),
(602, 5, 13, 12, 10, '2027-03-06 18:30:00', 'Estádio do Atlético-MG', 4, 1, 'FINALIZADA'),
(603, 5, 13, 2, 9, '2027-03-06 21:00:00', 'Estádio do Corinthians', 4, 2, 'FINALIZADA'),
(604, 5, 13, 3, 8, '2027-03-06 16:00:00', 'Estádio do Palmeiras', 0, 4, 'FINALIZADA'),
(605, 5, 13, 4, 7, '2027-03-06 18:30:00', 'Estádio do São Paulo', 1, 0, 'FINALIZADA'),
(606, 5, 13, 5, 6, '2027-03-06 21:00:00', 'Estádio do Santos', 2, 1, 'FINALIZADA'),
(607, 5, 14, 10, 1, '2027-03-13 16:00:00', 'Estádio do Internacional', 0, 1, 'FINALIZADA'),
(608, 5, 14, 9, 11, '2027-03-13 18:30:00', 'Estádio do Grêmio', 0, 2, 'FINALIZADA'),
(609, 5, 14, 8, 12, '2027-03-13 21:00:00', 'Estádio do Botafogo', 1, 4, 'FINALIZADA'),
(610, 5, 14, 7, 2, '2027-03-13 16:00:00', 'Estádio do Fluminense', 1, 1, 'FINALIZADA'),
(611, 5, 14, 6, 3, '2027-03-13 18:30:00', 'Estádio do Vasco', 4, 4, 'FINALIZADA'),
(612, 5, 14, 5, 4, '2027-03-13 21:00:00', 'Estádio do Santos', 1, 2, 'FINALIZADA'),
(613, 5, 15, 1, 9, '2027-03-20 16:00:00', 'Estádio do Flamengo', 0, 1, 'FINALIZADA'),
(614, 5, 15, 10, 8, '2027-03-20 18:30:00', 'Estádio do Internacional', 1, 1, 'FINALIZADA'),
(615, 5, 15, 11, 7, '2027-03-20 21:00:00', 'Estádio do Cruzeiro', 1, 1, 'FINALIZADA'),
(616, 5, 15, 12, 6, '2027-03-20 16:00:00', 'Estádio do Atlético-MG', 1, 0, 'FINALIZADA'),
(617, 5, 15, 2, 5, '2027-03-20 18:30:00', 'Estádio do Corinthians', 1, 5, 'FINALIZADA'),
(618, 5, 15, 3, 4, '2027-03-20 21:00:00', 'Estádio do Palmeiras', 4, 1, 'FINALIZADA'),
(619, 5, 16, 8, 1, '2027-03-27 16:00:00', 'Estádio do Botafogo', 1, 3, 'FINALIZADA'),
(620, 5, 16, 7, 9, '2027-03-27 18:30:00', 'Estádio do Fluminense', 0, 0, 'FINALIZADA'),
(621, 5, 16, 6, 10, '2027-03-27 21:00:00', 'Estádio do Vasco', 2, 1, 'FINALIZADA'),
(622, 5, 16, 5, 11, '2027-03-27 16:00:00', 'Estádio do Santos', 1, 4, 'FINALIZADA'),
(623, 5, 16, 4, 12, '2027-03-27 18:30:00', 'Estádio do São Paulo', 2, 0, 'FINALIZADA'),
(624, 5, 16, 3, 2, '2027-03-27 21:00:00', 'Estádio do Palmeiras', 0, 1, 'FINALIZADA'),
(625, 5, 17, 1, 7, '2027-04-03 16:00:00', 'Estádio do Flamengo', 0, 2, 'FINALIZADA'),
(626, 5, 17, 8, 6, '2027-04-03 18:30:00', 'Estádio do Botafogo', 1, 1, 'FINALIZADA'),
(627, 5, 17, 9, 5, '2027-04-03 21:00:00', 'Estádio do Grêmio', 5, 1, 'FINALIZADA'),
(628, 5, 17, 10, 4, '2027-04-03 16:00:00', 'Estádio do Internacional', 3, 0, 'FINALIZADA'),
(629, 5, 17, 11, 3, '2027-04-03 18:30:00', 'Estádio do Cruzeiro', 2, 2, 'FINALIZADA'),
(630, 5, 17, 12, 2, '2027-04-03 21:00:00', 'Estádio do Atlético-MG', 2, 1, 'FINALIZADA'),
(631, 5, 18, 6, 1, '2027-04-10 16:00:00', 'Estádio do Vasco', 2, 2, 'FINALIZADA'),
(632, 5, 18, 5, 7, '2027-04-10 18:30:00', 'Estádio do Santos', 1, 1, 'FINALIZADA'),
(633, 5, 18, 4, 8, '2027-04-10 21:00:00', 'Estádio do São Paulo', 2, 2, 'FINALIZADA'),
(634, 5, 18, 3, 9, '2027-04-10 16:00:00', 'Estádio do Palmeiras', 1, 1, 'FINALIZADA'),
(635, 5, 18, 2, 10, '2027-04-10 18:30:00', 'Estádio do Corinthians', 1, 0, 'FINALIZADA'),
(636, 5, 18, 12, 11, '2027-04-10 21:00:00', 'Estádio do Atlético-MG', 1, 2, 'FINALIZADA'),
(637, 5, 19, 1, 5, '2027-04-17 16:00:00', 'Estádio do Flamengo', 3, 0, 'FINALIZADA'),
(638, 5, 19, 6, 4, '2027-04-17 18:30:00', 'Estádio do Vasco', 5, 5, 'FINALIZADA'),
(639, 5, 19, 7, 3, '2027-04-17 21:00:00', 'Estádio do Fluminense', 2, 4, 'FINALIZADA'),
(640, 5, 19, 8, 2, '2027-04-17 16:00:00', 'Estádio do Botafogo', 1, 1, 'FINALIZADA'),
(641, 5, 19, 9, 12, '2027-04-17 18:30:00', 'Estádio do Grêmio', 2, 3, 'FINALIZADA'),
(642, 5, 19, 10, 11, '2027-04-17 21:00:00', 'Estádio do Internacional', 1, 3, 'FINALIZADA'),
(643, 5, 20, 4, 1, '2027-04-24 16:00:00', 'Estádio do São Paulo', 2, 1, 'FINALIZADA'),
(644, 5, 20, 3, 5, '2027-04-24 18:30:00', 'Estádio do Palmeiras', 4, 0, 'FINALIZADA'),
(645, 5, 20, 2, 6, '2027-04-24 21:00:00', 'Estádio do Corinthians', 3, 1, 'FINALIZADA'),
(646, 5, 20, 12, 7, '2027-04-24 16:00:00', 'Estádio do Atlético-MG', 1, 2, 'FINALIZADA'),
(647, 5, 20, 11, 8, '2027-04-24 18:30:00', 'Estádio do Cruzeiro', 3, 0, 'FINALIZADA'),
(648, 5, 20, 10, 9, '2027-04-24 21:00:00', 'Estádio do Internacional', 0, 2, 'FINALIZADA'),
(649, 5, 21, 1, 3, '2027-05-01 16:00:00', 'Estádio do Flamengo', 1, 3, 'FINALIZADA'),
(650, 5, 21, 4, 2, '2027-05-01 18:30:00', 'Estádio do São Paulo', 3, 1, 'FINALIZADA'),
(651, 5, 21, 5, 12, '2027-05-01 21:00:00', 'Estádio do Santos', 0, 4, 'FINALIZADA'),
(652, 5, 21, 6, 11, '2027-05-01 16:00:00', 'Estádio do Vasco', 0, 2, 'FINALIZADA'),
(653, 5, 21, 7, 10, '2027-05-01 18:30:00', 'Estádio do Fluminense', 2, 2, 'FINALIZADA'),
(654, 5, 21, 8, 9, '2027-05-01 21:00:00', 'Estádio do Botafogo', 1, 1, 'FINALIZADA'),
(655, 5, 22, 2, 1, '2027-05-08 16:00:00', 'Estádio do Corinthians', 1, 2, 'FINALIZADA'),
(656, 5, 22, 12, 3, '2027-05-08 18:30:00', 'Estádio do Atlético-MG', 0, 1, 'FINALIZADA'),
(657, 5, 22, 11, 4, '2027-05-08 21:00:00', 'Estádio do Cruzeiro', 1, 2, 'FINALIZADA'),
(658, 5, 22, 10, 5, '2027-05-08 16:00:00', 'Estádio do Internacional', 1, 1, 'FINALIZADA'),
(659, 5, 22, 9, 6, '2027-05-08 18:30:00', 'Estádio do Grêmio', 0, 3, 'FINALIZADA'),
(660, 5, 22, 8, 7, '2027-05-08 21:00:00', 'Estádio do Botafogo', 0, 2, 'FINALIZADA'),
(661, 6, 1, 1, 12, '2027-01-02 16:00:00', 'Estádio do Flamengo', 1, 2, 'FINALIZADA'),
(662, 6, 1, 2, 11, '2027-01-02 18:30:00', 'Estádio do Corinthians', 2, 1, 'FINALIZADA'),
(663, 6, 1, 3, 10, '2027-01-02 21:00:00', 'Estádio do Palmeiras', 3, 2, 'FINALIZADA'),
(664, 6, 1, 4, 9, '2027-01-02 16:00:00', 'Estádio do São Paulo', 0, 0, 'FINALIZADA'),
(665, 6, 1, 5, 8, '2027-01-02 18:30:00', 'Estádio do Santos', 1, 2, 'FINALIZADA'),
(666, 6, 1, 6, 7, '2027-01-02 21:00:00', 'Estádio do Vasco', 3, 0, 'FINALIZADA'),
(667, 6, 2, 11, 1, '2027-01-09 16:00:00', 'Estádio do Cruzeiro', 0, 3, 'FINALIZADA'),
(668, 6, 2, 10, 12, '2027-01-09 18:30:00', 'Estádio do Internacional', 0, 3, 'FINALIZADA'),
(669, 6, 2, 9, 2, '2027-01-09 21:00:00', 'Estádio do Grêmio', 2, 0, 'FINALIZADA'),
(670, 6, 2, 8, 3, '2027-01-09 16:00:00', 'Estádio do Botafogo', 1, 1, 'FINALIZADA'),
(671, 6, 2, 7, 4, '2027-01-09 18:30:00', 'Estádio do Fluminense', 2, 0, 'FINALIZADA'),
(672, 6, 2, 6, 5, '2027-01-09 21:00:00', 'Estádio do Vasco', 0, 1, 'FINALIZADA'),
(673, 6, 3, 1, 10, '2027-01-16 16:00:00', 'Estádio do Flamengo', 1, 1, 'FINALIZADA'),
(674, 6, 3, 11, 9, '2027-01-16 18:30:00', 'Estádio do Cruzeiro', 2, 2, 'FINALIZADA'),
(675, 6, 3, 12, 8, '2027-01-16 21:00:00', 'Estádio do Atlético-MG', 2, 5, 'FINALIZADA'),
(676, 6, 3, 2, 7, '2027-01-16 16:00:00', 'Estádio do Corinthians', 1, 1, 'FINALIZADA'),
(677, 6, 3, 3, 6, '2027-01-16 18:30:00', 'Estádio do Palmeiras', 1, 1, 'FINALIZADA'),
(678, 6, 3, 4, 5, '2027-01-16 21:00:00', 'Estádio do São Paulo', 0, 0, 'FINALIZADA'),
(679, 6, 4, 9, 1, '2027-01-23 16:00:00', 'Estádio do Grêmio', 1, 1, 'FINALIZADA'),
(680, 6, 4, 8, 10, '2027-01-23 18:30:00', 'Estádio do Botafogo', 4, 1, 'FINALIZADA'),
(681, 6, 4, 7, 11, '2027-01-23 21:00:00', 'Estádio do Fluminense', 0, 0, 'FINALIZADA'),
(682, 6, 4, 6, 12, '2027-01-23 16:00:00', 'Estádio do Vasco', 3, 2, 'FINALIZADA'),
(683, 6, 4, 5, 2, '2027-01-23 18:30:00', 'Estádio do Santos', 0, 2, 'FINALIZADA'),
(684, 6, 4, 4, 3, '2027-01-23 21:00:00', 'Estádio do São Paulo', 1, 0, 'FINALIZADA'),
(685, 6, 5, 1, 8, '2027-01-30 16:00:00', 'Estádio do Flamengo', 1, 3, 'FINALIZADA'),
(686, 6, 5, 9, 7, '2027-01-30 18:30:00', 'Estádio do Grêmio', 0, 3, 'FINALIZADA'),
(687, 6, 5, 10, 6, '2027-01-30 21:00:00', 'Estádio do Internacional', 2, 1, 'FINALIZADA'),
(688, 6, 5, 11, 5, '2027-01-30 16:00:00', 'Estádio do Cruzeiro', 1, 2, 'FINALIZADA'),
(689, 6, 5, 12, 4, '2027-01-30 18:30:00', 'Estádio do Atlético-MG', 0, 0, 'FINALIZADA'),
(690, 6, 5, 2, 3, '2027-01-30 21:00:00', 'Estádio do Corinthians', 0, 3, 'FINALIZADA'),
(691, 6, 6, 7, 1, '2027-02-06 16:00:00', 'Estádio do Fluminense', 2, 4, 'FINALIZADA'),
(692, 6, 6, 6, 8, '2027-02-06 18:30:00', 'Estádio do Vasco', 0, 4, 'FINALIZADA'),
(693, 6, 6, 5, 9, '2027-02-06 21:00:00', 'Estádio do Santos', 2, 1, 'FINALIZADA'),
(694, 6, 6, 4, 10, '2027-02-06 16:00:00', 'Estádio do São Paulo', 3, 1, 'FINALIZADA'),
(695, 6, 6, 3, 11, '2027-02-06 18:30:00', 'Estádio do Palmeiras', 3, 1, 'FINALIZADA'),
(696, 6, 6, 2, 12, '2027-02-06 21:00:00', 'Estádio do Corinthians', 3, 1, 'FINALIZADA'),
(697, 6, 7, 1, 6, '2027-02-13 16:00:00', 'Estádio do Flamengo', 4, 1, 'FINALIZADA'),
(698, 6, 7, 7, 5, '2027-02-13 18:30:00', 'Estádio do Fluminense', 2, 0, 'FINALIZADA'),
(699, 6, 7, 8, 4, '2027-02-13 21:00:00', 'Estádio do Botafogo', 1, 1, 'FINALIZADA'),
(700, 6, 7, 9, 3, '2027-02-13 16:00:00', 'Estádio do Grêmio', 1, 1, 'FINALIZADA'),
(701, 6, 7, 10, 2, '2027-02-13 18:30:00', 'Estádio do Internacional', 4, 0, 'FINALIZADA'),
(702, 6, 7, 11, 12, '2027-02-13 21:00:00', 'Estádio do Cruzeiro', 1, 0, 'FINALIZADA'),
(703, 6, 8, 5, 1, '2027-02-20 16:00:00', 'Estádio do Santos', 4, 1, 'FINALIZADA'),
(704, 6, 8, 4, 6, '2027-02-20 18:30:00', 'Estádio do São Paulo', 2, 1, 'FINALIZADA'),
(705, 6, 8, 3, 7, '2027-02-20 21:00:00', 'Estádio do Palmeiras', 2, 0, 'FINALIZADA'),
(706, 6, 8, 2, 8, '2027-02-20 16:00:00', 'Estádio do Corinthians', 3, 1, 'FINALIZADA'),
(707, 6, 8, 12, 9, '2027-02-20 18:30:00', 'Estádio do Atlético-MG', 2, 3, 'FINALIZADA'),
(708, 6, 8, 11, 10, '2027-02-20 21:00:00', 'Estádio do Cruzeiro', 0, 1, 'FINALIZADA'),
(709, 6, 9, 1, 4, '2027-02-27 16:00:00', 'Estádio do Flamengo', 1, 0, 'FINALIZADA'),
(710, 6, 9, 5, 3, '2027-02-27 18:30:00', 'Estádio do Santos', 0, 4, 'FINALIZADA'),
(711, 6, 9, 6, 2, '2027-02-27 21:00:00', 'Estádio do Vasco', 3, 1, 'FINALIZADA'),
(712, 6, 9, 7, 12, '2027-02-27 16:00:00', 'Estádio do Fluminense', 1, 2, 'FINALIZADA'),
(713, 6, 9, 8, 11, '2027-02-27 18:30:00', 'Estádio do Botafogo', 1, 1, 'FINALIZADA'),
(714, 6, 9, 9, 10, '2027-02-27 21:00:00', 'Estádio do Grêmio', 4, 3, 'FINALIZADA'),
(715, 6, 10, 3, 1, '2027-03-06 16:00:00', 'Estádio do Palmeiras', 1, 0, 'FINALIZADA'),
(716, 6, 10, 2, 4, '2027-03-06 18:30:00', 'Estádio do Corinthians', 0, 3, 'FINALIZADA'),
(717, 6, 10, 12, 5, '2027-03-06 21:00:00', 'Estádio do Atlético-MG', 2, 0, 'FINALIZADA'),
(718, 6, 10, 11, 6, '2027-03-06 16:00:00', 'Estádio do Cruzeiro', 1, 0, 'FINALIZADA'),
(719, 6, 10, 10, 7, '2027-03-06 18:30:00', 'Estádio do Internacional', 1, 2, 'FINALIZADA'),
(720, 6, 10, 9, 8, '2027-03-06 21:00:00', 'Estádio do Grêmio', 0, 1, 'FINALIZADA'),
(721, 6, 11, 1, 2, '2027-03-13 16:00:00', 'Estádio do Flamengo', 2, 1, 'FINALIZADA'),
(722, 6, 11, 3, 12, '2027-03-13 18:30:00', 'Estádio do Palmeiras', 1, 0, 'FINALIZADA'),
(723, 6, 11, 4, 11, '2027-03-13 21:00:00', 'Estádio do São Paulo', 2, 1, 'FINALIZADA'),
(724, 6, 11, 5, 10, '2027-03-13 16:00:00', 'Estádio do Santos', 1, 2, 'FINALIZADA'),
(725, 6, 11, 6, 9, '2027-03-13 18:30:00', 'Estádio do Vasco', 1, 1, 'FINALIZADA'),
(726, 6, 11, 7, 8, '2027-03-13 21:00:00', 'Estádio do Fluminense', 1, 0, 'FINALIZADA'),
(727, 6, 12, 12, 1, '2027-03-20 16:00:00', 'Estádio do Atlético-MG', 1, 0, 'FINALIZADA'),
(728, 6, 12, 11, 2, '2027-03-20 18:30:00', 'Estádio do Cruzeiro', 0, 1, 'FINALIZADA'),
(729, 6, 12, 10, 3, '2027-03-20 21:00:00', 'Estádio do Internacional', 0, 2, 'FINALIZADA'),
(730, 6, 12, 9, 4, '2027-03-20 16:00:00', 'Estádio do Grêmio', 0, 4, 'FINALIZADA'),
(731, 6, 12, 8, 5, '2027-03-20 18:30:00', 'Estádio do Botafogo', 6, 2, 'FINALIZADA'),
(732, 6, 12, 7, 6, '2027-03-20 21:00:00', 'Estádio do Fluminense', 1, 2, 'FINALIZADA'),
(733, 6, 13, 1, 11, '2027-03-27 16:00:00', 'Estádio do Flamengo', 1, 0, 'FINALIZADA'),
(734, 6, 13, 12, 10, '2027-03-27 18:30:00', 'Estádio do Atlético-MG', 2, 1, 'FINALIZADA'),
(735, 6, 13, 2, 9, '2027-03-27 21:00:00', 'Estádio do Corinthians', 1, 0, 'FINALIZADA'),
(736, 6, 13, 3, 8, '2027-03-27 16:00:00', 'Estádio do Palmeiras', 2, 1, 'FINALIZADA'),
(737, 6, 13, 4, 7, '2027-03-27 18:30:00', 'Estádio do São Paulo', 0, 3, 'FINALIZADA'),
(738, 6, 13, 5, 6, '2027-03-27 21:00:00', 'Estádio do Santos', 1, 0, 'FINALIZADA'),
(739, 6, 14, 10, 1, '2027-04-03 16:00:00', 'Estádio do Internacional', 2, 2, 'FINALIZADA'),
(740, 6, 14, 9, 11, '2027-04-03 18:30:00', 'Estádio do Grêmio', 4, 2, 'FINALIZADA'),
(741, 6, 14, 8, 12, '2027-04-03 21:00:00', 'Estádio do Botafogo', 1, 1, 'FINALIZADA'),
(742, 6, 14, 7, 2, '2027-04-03 16:00:00', 'Estádio do Fluminense', 1, 0, 'FINALIZADA'),
(743, 6, 14, 6, 3, '2027-04-03 18:30:00', 'Estádio do Vasco', 3, 1, 'FINALIZADA'),
(744, 6, 14, 5, 4, '2027-04-03 21:00:00', 'Estádio do Santos', 2, 1, 'FINALIZADA'),
(745, 6, 15, 1, 9, '2027-04-10 16:00:00', 'Estádio do Flamengo', 2, 2, 'FINALIZADA'),
(746, 6, 15, 10, 8, '2027-04-10 18:30:00', 'Estádio do Internacional', 0, 2, 'FINALIZADA'),
(747, 6, 15, 11, 7, '2027-04-10 21:00:00', 'Estádio do Cruzeiro', 0, 3, 'FINALIZADA'),
(748, 6, 15, 12, 6, '2027-04-10 16:00:00', 'Estádio do Atlético-MG', 0, 1, 'FINALIZADA'),
(749, 6, 15, 2, 5, '2027-04-10 18:30:00', 'Estádio do Corinthians', 2, 1, 'FINALIZADA'),
(750, 6, 15, 3, 4, '2027-04-10 21:00:00', 'Estádio do Palmeiras', 1, 2, 'FINALIZADA'),
(751, 6, 16, 8, 1, '2027-04-17 16:00:00', 'Estádio do Botafogo', 1, 1, 'FINALIZADA'),
(752, 6, 16, 7, 9, '2027-04-17 18:30:00', 'Estádio do Fluminense', 1, 1, 'FINALIZADA'),
(753, 6, 16, 6, 10, '2027-04-17 21:00:00', 'Estádio do Vasco', 1, 2, 'FINALIZADA'),
(754, 6, 16, 5, 11, '2027-04-17 16:00:00', 'Estádio do Santos', 1, 3, 'FINALIZADA'),
(755, 6, 16, 4, 12, '2027-04-17 18:30:00', 'Estádio do São Paulo', 1, 2, 'FINALIZADA'),
(756, 6, 16, 3, 2, '2027-04-17 21:00:00', 'Estádio do Palmeiras', 1, 0, 'FINALIZADA'),
(757, 6, 17, 1, 7, '2027-04-24 16:00:00', 'Estádio do Flamengo', 1, 0, 'FINALIZADA'),
(758, 6, 17, 8, 6, '2027-04-24 18:30:00', 'Estádio do Botafogo', 1, 2, 'FINALIZADA'),
(759, 6, 17, 9, 5, '2027-04-24 21:00:00', 'Estádio do Grêmio', 1, 2, 'FINALIZADA'),
(760, 6, 17, 10, 4, '2027-04-24 16:00:00', 'Estádio do Internacional', 0, 0, 'FINALIZADA'),
(761, 6, 17, 11, 3, '2027-04-24 18:30:00', 'Estádio do Cruzeiro', 0, 3, 'FINALIZADA'),
(762, 6, 17, 12, 2, '2027-04-24 21:00:00', 'Estádio do Atlético-MG', 2, 2, 'FINALIZADA'),
(763, 6, 18, 6, 1, '2027-05-01 16:00:00', 'Estádio do Vasco', 0, 2, 'FINALIZADA'),
(764, 6, 18, 5, 7, '2027-05-01 18:30:00', 'Estádio do Santos', 2, 2, 'FINALIZADA'),
(765, 6, 18, 4, 8, '2027-05-01 21:00:00', 'Estádio do São Paulo', 0, 2, 'FINALIZADA'),
(766, 6, 18, 3, 9, '2027-05-01 16:00:00', 'Estádio do Palmeiras', 2, 0, 'FINALIZADA'),
(767, 6, 18, 2, 10, '2027-05-01 18:30:00', 'Estádio do Corinthians', 0, 2, 'FINALIZADA'),
(768, 6, 18, 12, 11, '2027-05-01 21:00:00', 'Estádio do Atlético-MG', 1, 0, 'FINALIZADA'),
(769, 6, 19, 1, 5, '2027-05-08 16:00:00', 'Estádio do Flamengo', 4, 2, 'FINALIZADA'),
(770, 6, 19, 6, 4, '2027-05-08 18:30:00', 'Estádio do Vasco', 4, 0, 'FINALIZADA'),
(771, 6, 19, 7, 3, '2027-05-08 21:00:00', 'Estádio do Fluminense', 0, 1, 'FINALIZADA'),
(772, 6, 19, 8, 2, '2027-05-08 16:00:00', 'Estádio do Botafogo', 3, 4, 'FINALIZADA'),
(773, 6, 19, 9, 12, '2027-05-08 18:30:00', 'Estádio do Grêmio', 2, 1, 'FINALIZADA'),
(774, 6, 19, 10, 11, '2027-05-08 21:00:00', 'Estádio do Internacional', 0, 3, 'FINALIZADA'),
(775, 6, 20, 4, 1, '2027-05-15 16:00:00', 'Estádio do São Paulo', 2, 1, 'FINALIZADA'),
(776, 6, 20, 3, 5, '2027-05-15 18:30:00', 'Estádio do Palmeiras', 1, 1, 'FINALIZADA'),
(777, 6, 20, 2, 6, '2027-05-15 21:00:00', 'Estádio do Corinthians', 1, 1, 'FINALIZADA'),
(778, 6, 20, 12, 7, '2027-05-15 16:00:00', 'Estádio do Atlético-MG', 0, 2, 'FINALIZADA'),
(779, 6, 20, 11, 8, '2027-05-15 18:30:00', 'Estádio do Cruzeiro', 3, 0, 'FINALIZADA'),
(780, 6, 20, 10, 9, '2027-05-15 21:00:00', 'Estádio do Internacional', 4, 2, 'FINALIZADA'),
(781, 6, 21, 1, 3, '2027-05-22 16:00:00', 'Estádio do Flamengo', 2, 3, 'FINALIZADA'),
(782, 6, 21, 4, 2, '2027-05-22 18:30:00', 'Estádio do São Paulo', 2, 3, 'FINALIZADA'),
(783, 6, 21, 5, 12, '2027-05-22 21:00:00', 'Estádio do Santos', 3, 3, 'FINALIZADA'),
(784, 6, 21, 6, 11, '2027-05-22 16:00:00', 'Estádio do Vasco', 1, 1, 'FINALIZADA'),
(785, 6, 21, 7, 10, '2027-05-22 18:30:00', 'Estádio do Fluminense', 3, 3, 'FINALIZADA'),
(786, 6, 21, 8, 9, '2027-05-22 21:00:00', 'Estádio do Botafogo', 1, 0, 'FINALIZADA'),
(787, 6, 22, 2, 1, '2027-05-29 16:00:00', 'Estádio do Corinthians', 0, 2, 'FINALIZADA'),
(788, 6, 22, 12, 3, '2027-05-29 18:30:00', 'Estádio do Atlético-MG', 0, 0, 'FINALIZADA'),
(789, 6, 22, 11, 4, '2027-05-29 21:00:00', 'Estádio do Cruzeiro', 2, 4, 'FINALIZADA'),
(790, 6, 22, 10, 5, '2027-05-29 16:00:00', 'Estádio do Internacional', 1, 1, 'FINALIZADA'),
(791, 6, 22, 9, 6, '2027-05-29 18:30:00', 'Estádio do Grêmio', 1, 1, 'FINALIZADA'),
(792, 6, 22, 8, 7, '2027-05-29 21:00:00', 'Estádio do Botafogo', 0, 3, 'FINALIZADA'),
(793, 7, 1, 7, 11, '2027-03-02 21:30:00', 'Copa do Brasil · Estádio do Fluminense', 0, 1, 'FINALIZADA'),
(794, 7, 1, 2, 1, '2027-03-02 21:30:00', 'Copa do Brasil · Estádio do Corinthians', 1, 1, 'FINALIZADA'),
(795, 7, 1, 12, 5, '2027-03-02 21:30:00', 'Copa do Brasil · Estádio do Atlético-MG', 1, 0, 'FINALIZADA'),
(796, 7, 1, 3, 10, '2027-03-02 21:30:00', 'Copa do Brasil · Estádio do Palmeiras', 0, 3, 'FINALIZADA'),
(797, 7, 2, 11, 1, '2027-05-11 21:30:00', 'Copa do Brasil · Estádio do Cruzeiro', 3, 3, 'FINALIZADA'),
(798, 7, 2, 12, 10, '2027-05-11 21:30:00', 'Copa do Brasil · Estádio do Atlético-MG', 2, 2, 'FINALIZADA'),
(799, 7, 3, 11, 10, '2027-07-20 21:30:00', 'Copa do Brasil · Estádio do Cruzeiro', 2, 1, 'FINALIZADA'),
(800, 8, 1, 1, 12, '2028-01-01 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(801, 8, 1, 2, 11, '2028-01-01 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(802, 8, 1, 3, 10, '2028-01-01 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(803, 8, 1, 4, 9, '2028-01-01 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(804, 8, 1, 5, 8, '2028-01-01 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(805, 8, 1, 6, 7, '2028-01-01 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(806, 8, 2, 11, 1, '2028-01-08 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(807, 8, 2, 10, 12, '2028-01-08 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(808, 8, 2, 9, 2, '2028-01-08 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(809, 8, 2, 8, 3, '2028-01-08 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(810, 8, 2, 7, 4, '2028-01-08 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(811, 8, 2, 6, 5, '2028-01-08 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(812, 8, 3, 1, 10, '2028-01-15 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(813, 8, 3, 11, 9, '2028-01-15 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(814, 8, 3, 12, 8, '2028-01-15 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(815, 8, 3, 2, 7, '2028-01-15 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(816, 8, 3, 3, 6, '2028-01-15 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(817, 8, 3, 4, 5, '2028-01-15 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(818, 8, 4, 9, 1, '2028-01-22 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(819, 8, 4, 8, 10, '2028-01-22 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(820, 8, 4, 7, 11, '2028-01-22 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(821, 8, 4, 6, 12, '2028-01-22 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(822, 8, 4, 5, 2, '2028-01-22 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(823, 8, 4, 4, 3, '2028-01-22 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(824, 8, 5, 1, 8, '2028-01-29 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(825, 8, 5, 9, 7, '2028-01-29 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(826, 8, 5, 10, 6, '2028-01-29 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(827, 8, 5, 11, 5, '2028-01-29 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(828, 8, 5, 12, 4, '2028-01-29 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(829, 8, 5, 2, 3, '2028-01-29 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(830, 8, 6, 7, 1, '2028-02-05 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(831, 8, 6, 6, 8, '2028-02-05 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(832, 8, 6, 5, 9, '2028-02-05 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(833, 8, 6, 4, 10, '2028-02-05 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(834, 8, 6, 3, 11, '2028-02-05 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(835, 8, 6, 2, 12, '2028-02-05 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(836, 8, 7, 1, 6, '2028-02-12 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(837, 8, 7, 7, 5, '2028-02-12 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(838, 8, 7, 8, 4, '2028-02-12 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(839, 8, 7, 9, 3, '2028-02-12 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(840, 8, 7, 10, 2, '2028-02-12 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(841, 8, 7, 11, 12, '2028-02-12 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(842, 8, 8, 5, 1, '2028-02-19 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(843, 8, 8, 4, 6, '2028-02-19 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(844, 8, 8, 3, 7, '2028-02-19 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(845, 8, 8, 2, 8, '2028-02-19 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(846, 8, 8, 12, 9, '2028-02-19 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(847, 8, 8, 11, 10, '2028-02-19 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(848, 8, 9, 1, 4, '2028-02-26 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(849, 8, 9, 5, 3, '2028-02-26 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(850, 8, 9, 6, 2, '2028-02-26 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(851, 8, 9, 7, 12, '2028-02-26 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(852, 8, 9, 8, 11, '2028-02-26 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(853, 8, 9, 9, 10, '2028-02-26 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(854, 8, 10, 3, 1, '2028-03-04 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(855, 8, 10, 2, 4, '2028-03-04 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(856, 8, 10, 12, 5, '2028-03-04 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(857, 8, 10, 11, 6, '2028-03-04 16:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(858, 8, 10, 10, 7, '2028-03-04 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(859, 8, 10, 9, 8, '2028-03-04 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(860, 8, 11, 1, 2, '2028-03-11 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(861, 8, 11, 3, 12, '2028-03-11 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(862, 8, 11, 4, 11, '2028-03-11 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(863, 8, 11, 5, 10, '2028-03-11 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(864, 8, 11, 6, 9, '2028-03-11 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(865, 8, 11, 7, 8, '2028-03-11 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(866, 8, 12, 12, 1, '2028-03-18 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(867, 8, 12, 11, 2, '2028-03-18 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(868, 8, 12, 10, 3, '2028-03-18 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(869, 8, 12, 9, 4, '2028-03-18 16:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(870, 8, 12, 8, 5, '2028-03-18 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(871, 8, 12, 7, 6, '2028-03-18 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(872, 8, 13, 1, 11, '2028-03-25 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(873, 8, 13, 12, 10, '2028-03-25 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(874, 8, 13, 2, 9, '2028-03-25 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(875, 8, 13, 3, 8, '2028-03-25 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(876, 8, 13, 4, 7, '2028-03-25 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(877, 8, 13, 5, 6, '2028-03-25 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(878, 8, 14, 10, 1, '2028-04-01 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(879, 8, 14, 9, 11, '2028-04-01 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(880, 8, 14, 8, 12, '2028-04-01 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(881, 8, 14, 7, 2, '2028-04-01 16:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(882, 8, 14, 6, 3, '2028-04-01 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(883, 8, 14, 5, 4, '2028-04-01 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(884, 8, 15, 1, 9, '2028-04-08 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(885, 8, 15, 10, 8, '2028-04-08 18:30:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(886, 8, 15, 11, 7, '2028-04-08 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(887, 8, 15, 12, 6, '2028-04-08 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(888, 8, 15, 2, 5, '2028-04-08 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(889, 8, 15, 3, 4, '2028-04-08 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(890, 8, 16, 8, 1, '2028-04-15 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(891, 8, 16, 7, 9, '2028-04-15 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(892, 8, 16, 6, 10, '2028-04-15 21:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(893, 8, 16, 5, 11, '2028-04-15 16:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(894, 8, 16, 4, 12, '2028-04-15 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(895, 8, 16, 3, 2, '2028-04-15 21:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(896, 8, 17, 1, 7, '2028-04-22 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(897, 8, 17, 8, 6, '2028-04-22 18:30:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(898, 8, 17, 9, 5, '2028-04-22 21:00:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(899, 8, 17, 10, 4, '2028-04-22 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(900, 8, 17, 11, 3, '2028-04-22 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(901, 8, 17, 12, 2, '2028-04-22 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(902, 8, 18, 6, 1, '2028-04-29 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(903, 8, 18, 5, 7, '2028-04-29 18:30:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(904, 8, 18, 4, 8, '2028-04-29 21:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(905, 8, 18, 3, 9, '2028-04-29 16:00:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(906, 8, 18, 2, 10, '2028-04-29 18:30:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(907, 8, 18, 12, 11, '2028-04-29 21:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(908, 8, 19, 1, 5, '2028-05-06 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(909, 8, 19, 6, 4, '2028-05-06 18:30:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(910, 8, 19, 7, 3, '2028-05-06 21:00:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(911, 8, 19, 8, 2, '2028-05-06 16:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(912, 8, 19, 9, 12, '2028-05-06 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(913, 8, 19, 10, 11, '2028-05-06 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(914, 8, 20, 4, 1, '2028-05-13 16:00:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(915, 8, 20, 3, 5, '2028-05-13 18:30:00', 'Estádio do Palmeiras', NULL, NULL, 'AGENDADA'),
(916, 8, 20, 2, 6, '2028-05-13 21:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(917, 8, 20, 12, 7, '2028-05-13 16:00:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(918, 8, 20, 11, 8, '2028-05-13 18:30:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(919, 8, 20, 10, 9, '2028-05-13 21:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(920, 8, 21, 1, 3, '2028-05-20 16:00:00', 'Estádio do Flamengo', NULL, NULL, 'AGENDADA'),
(921, 8, 21, 4, 2, '2028-05-20 18:30:00', 'Estádio do São Paulo', NULL, NULL, 'AGENDADA'),
(922, 8, 21, 5, 12, '2028-05-20 21:00:00', 'Estádio do Santos', NULL, NULL, 'AGENDADA'),
(923, 8, 21, 6, 11, '2028-05-20 16:00:00', 'Estádio do Vasco', NULL, NULL, 'AGENDADA'),
(924, 8, 21, 7, 10, '2028-05-20 18:30:00', 'Estádio do Fluminense', NULL, NULL, 'AGENDADA'),
(925, 8, 21, 8, 9, '2028-05-20 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA'),
(926, 8, 22, 2, 1, '2028-05-27 16:00:00', 'Estádio do Corinthians', NULL, NULL, 'AGENDADA'),
(927, 8, 22, 12, 3, '2028-05-27 18:30:00', 'Estádio do Atlético-MG', NULL, NULL, 'AGENDADA'),
(928, 8, 22, 11, 4, '2028-05-27 21:00:00', 'Estádio do Cruzeiro', NULL, NULL, 'AGENDADA'),
(929, 8, 22, 10, 5, '2028-05-27 16:00:00', 'Estádio do Internacional', NULL, NULL, 'AGENDADA'),
(930, 8, 22, 9, 6, '2028-05-27 18:30:00', 'Estádio do Grêmio', NULL, NULL, 'AGENDADA'),
(931, 8, 22, 8, 7, '2028-05-27 21:00:00', 'Estádio do Botafogo', NULL, NULL, 'AGENDADA');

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
(3, 3, 3, 9, 'Minha carreira', 1, 'ATIVA', '2026-12-11 00:29:07'),
(4, 4, 4, 9, 'Minha carreira', 1, 'FINALIZADA', '2026-12-11 01:12:35'),
(5, 4, 5, 11, 'Minha carreira', 1, 'FINALIZADA', '2026-12-11 01:14:41'),
(6, 4, 6, 1, 'Minha carreira', 3, 'ATIVA', '2026-12-11 02:21:24');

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
(5, 5, 'FINALIZADA', 12),
(6, 6, 'FINALIZADA', 11),
(7, 8, 'EM_ANDAMENTO', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `copa_confrontos`
--

CREATE TABLE `copa_confrontos` (
  `id` int(11) NOT NULL,
  `copa_id` int(11) NOT NULL,
  `fase` enum('PRIMEIRA','OITAVAS','QUARTAS','SEMIFINAL','FINAL') NOT NULL,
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
(14, 3, 'QUARTAS', 1, 12, 1, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(15, 3, 'QUARTAS', 2, 4, 8, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(16, 3, 'QUARTAS', 3, 9, 3, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(17, 3, 'QUARTAS', 4, 10, 6, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(18, 4, 'QUARTAS', 1, 2, 7, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(19, 4, 'QUARTAS', 2, 4, 9, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(20, 4, 'QUARTAS', 3, 1, 5, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(21, 4, 'QUARTAS', 4, 8, 10, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(22, 5, 'QUARTAS', 1, 3, 11, 2, 1, NULL, NULL, 3, 'FINALIZADO'),
(23, 5, 'QUARTAS', 2, 8, 1, 3, 0, NULL, NULL, 8, 'FINALIZADO'),
(24, 5, 'QUARTAS', 3, 10, 9, 4, 1, NULL, NULL, 10, 'FINALIZADO'),
(25, 5, 'QUARTAS', 4, 7, 12, 0, 2, NULL, NULL, 12, 'FINALIZADO'),
(26, 5, 'SEMIFINAL', 1, 3, 8, 0, 1, NULL, NULL, 8, 'FINALIZADO'),
(27, 5, 'SEMIFINAL', 2, 10, 12, 0, 2, NULL, NULL, 12, 'FINALIZADO'),
(28, 5, 'FINAL', 1, 8, 12, 1, 1, 4, 5, 12, 'FINALIZADO'),
(29, 6, 'QUARTAS', 1, 7, 11, 0, 1, NULL, NULL, 11, 'FINALIZADO'),
(30, 6, 'QUARTAS', 2, 2, 1, 1, 1, 3, 4, 1, 'FINALIZADO'),
(31, 6, 'QUARTAS', 3, 12, 5, 1, 0, NULL, NULL, 12, 'FINALIZADO'),
(32, 6, 'QUARTAS', 4, 3, 10, 0, 3, NULL, NULL, 10, 'FINALIZADO'),
(33, 6, 'SEMIFINAL', 1, 11, 1, 3, 3, 4, 3, 11, 'FINALIZADO'),
(34, 6, 'SEMIFINAL', 2, 12, 10, 2, 2, 4, 5, 10, 'FINALIZADO'),
(35, 6, 'FINAL', 1, 11, 10, 2, 1, NULL, NULL, 11, 'FINALIZADO'),
(36, 7, 'QUARTAS', 1, 5, 12, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(37, 7, 'QUARTAS', 2, 2, 9, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(38, 7, 'QUARTAS', 3, 1, 6, NULL, NULL, NULL, NULL, NULL, 'AGENDADO'),
(39, 7, 'QUARTAS', 4, 11, 4, NULL, NULL, NULL, NULL, NULL, 'AGENDADO');

-- --------------------------------------------------------

--
-- Estrutura para tabela `copa_participantes`
--

CREATE TABLE `copa_participantes` (
  `id` int(11) NOT NULL,
  `copa_id` int(11) NOT NULL,
  `clube_id` int(11) NOT NULL,
  `isento_primeira` tinyint(1) NOT NULL DEFAULT 0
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
(18, 3, 1),
(22, 3, 3),
(19, 3, 4),
(24, 3, 6),
(20, 3, 8),
(21, 3, 9),
(23, 3, 10),
(17, 3, 12),
(29, 4, 1),
(25, 4, 2),
(27, 4, 4),
(30, 4, 5),
(26, 4, 7),
(31, 4, 8),
(28, 4, 9),
(32, 4, 10),
(36, 5, 1),
(33, 5, 3),
(39, 5, 7),
(35, 5, 8),
(38, 5, 9),
(37, 5, 10),
(34, 5, 11),
(40, 5, 12),
(44, 6, 1),
(43, 6, 2),
(47, 6, 3),
(46, 6, 5),
(41, 6, 7),
(48, 6, 10),
(42, 6, 11),
(45, 6, 12),
(53, 7, 1),
(51, 7, 2),
(56, 7, 4),
(49, 7, 5),
(54, 7, 6),
(52, 7, 9),
(55, 7, 11),
(50, 7, 12);

-- --------------------------------------------------------

--
-- Estrutura para tabela `diretoria_clube`
--

CREATE TABLE `diretoria_clube` (
  `carreira_id` int(11) NOT NULL,
  `confianca` int(11) NOT NULL DEFAULT 65,
  `ultima_acao` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `diretoria_clube`
--

INSERT INTO `diretoria_clube` (`carreira_id`, `confianca`, `ultima_acao`) VALUES
(3, 64, '2026-12-10 22:09:17'),
(4, 63, '2026-12-10 22:13:16'),
(5, 74, '2026-12-10 22:56:59'),
(6, 65, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `diretoria_msgs`
--

CREATE TABLE `diretoria_msgs` (
  `id` int(11) NOT NULL,
  `carreira_id` int(11) NOT NULL,
  `ref` varchar(40) NOT NULL,
  `remetente` varchar(30) NOT NULL,
  `titulo` varchar(140) NOT NULL,
  `texto` text NOT NULL,
  `tom` enum('bom','neutro','ruim') NOT NULL DEFAULT 'neutro',
  `lida` tinyint(1) NOT NULL DEFAULT 0,
  `criada_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `diretoria_msgs`
--

INSERT INTO `diretoria_msgs` (`id`, `carreira_id`, `ref`, `remetente`, `titulo`, `texto`, `tom`, `lida`, `criada_em`) VALUES
(1, 3, 'temp:3', 'presidente', 'Início da temporada 2026', 'Bem-vindo à temporada 1 (2026). A diretoria confia no seu trabalho e espera uma campanha competitiva. Boa sorte, professor!', 'neutro', 1, '2026-12-11 00:35:29'),
(15, 3, 'ra2f0c6d3b2db', 'presidente', 'Reunião tensa', 'Saímos da reunião insatisfeitos. Esperamos mais do seu trabalho.', 'ruim', 1, '2026-12-11 00:38:24'),
(20, 3, 'r07288d803a36', 'presidente', 'Reunião produtiva', 'Gostamos da sua postura na reunião. Continue assim.', 'bom', 1, '2026-12-11 00:52:10'),
(25, 3, 'va456ea24b315', 'financeiro', 'Verba negada', 'Após análise, o pedido de R$ 22.000.000,00 foi negado. Apresente resultados e tente de novo.', 'ruim', 1, '2026-12-11 00:54:51'),
(31, 3, 'v064a9f00b243', 'financeiro', 'Verba aprovada', 'Analisamos o pedido de R$ 2.000.000,00 e aprovamos o valor integral. Use bem esse dinheiro.', 'bom', 1, '2026-12-11 01:00:35'),
(35, 3, 'v3a93e2bb1a3f', 'financeiro', 'Verba aprovada', 'Analisamos o pedido de R$ 2.000,00 e aprovamos o valor integral. Use bem esse dinheiro.', 'bom', 1, '2026-12-11 01:09:17'),
(36, 4, 'temp:4', 'presidente', 'Início da temporada 2026', 'Bem-vindo à temporada 1 (2026). A diretoria confia no seu trabalho e espera uma campanha competitiva. Boa sorte, professor!', 'neutro', 1, '2026-12-11 01:12:44'),
(39, 4, 'veac18c88cacb', 'financeiro', 'Verba aprovada', 'Analisamos o pedido de R$ 2.000,00 e aprovamos o valor integral. Use bem esse dinheiro.', 'bom', 1, '2026-12-11 01:13:16'),
(40, 5, 'temp:5', 'presidente', 'Início da temporada 2026', 'Bem-vindo à temporada 1 (2026). A diretoria confia no seu trabalho e espera uma campanha competitiva. Boa sorte, professor!', 'neutro', 1, '2026-12-11 01:14:54'),
(42, 5, 'v074e645fcc63', 'financeiro', 'Verba negada', 'Após análise, o pedido de R$ 5.000,00 foi negado. Apresente resultados e tente de novo.', 'ruim', 1, '2026-12-11 01:56:59'),
(45, 5, 'jogo:601', 'presidente', 'Derrota para Flamengo', 'O resultado (1 x 3) preocupa. A diretoria cobra uma reação imediata.', 'ruim', 1, '2026-12-11 02:20:03'),
(46, 5, 'jogo:608', 'presidente', 'Vitória sobre Grêmio', 'Parabéns pelo resultado (2 x 0) na rodada 14. A torcida e a diretoria estão satisfeitas.', 'bom', 1, '2026-12-11 02:20:03'),
(47, 5, 'jogo:615', 'presidente', 'Empate com Fluminense', 'O empate (1 x 1) não foi o ideal. Esperamos mais na próxima rodada.', 'neutro', 1, '2026-12-11 02:20:03'),
(48, 5, 'jogo:622', 'presidente', 'Vitória sobre Santos', 'Parabéns pelo resultado (4 x 1) na rodada 16. A torcida e a diretoria estão satisfeitas.', 'bom', 1, '2026-12-11 02:20:03'),
(49, 5, 'jogo:629', 'presidente', 'Empate com Palmeiras', 'O empate (2 x 2) não foi o ideal. Esperamos mais na próxima rodada.', 'neutro', 1, '2026-12-11 02:20:03'),
(50, 5, 'jogo:636', 'presidente', 'Vitória sobre Atlético-MG', 'Parabéns pelo resultado (2 x 1) na rodada 18. A torcida e a diretoria estão satisfeitas.', 'bom', 1, '2026-12-11 02:20:03'),
(51, 5, 'jogo:642', 'presidente', 'Vitória sobre Internacional', 'Parabéns pelo resultado (3 x 1) na rodada 19. A torcida e a diretoria estão satisfeitas.', 'bom', 1, '2026-12-11 02:20:03'),
(52, 5, 'jogo:647', 'presidente', 'Vitória sobre Botafogo', 'Parabéns pelo resultado (3 x 0) na rodada 20. A torcida e a diretoria estão satisfeitas.', 'bom', 1, '2026-12-11 02:20:03'),
(53, 5, 'jogo:652', 'presidente', 'Vitória sobre Vasco', 'Parabéns pelo resultado (2 x 0) na rodada 21. A torcida e a diretoria estão satisfeitas.', 'bom', 1, '2026-12-11 02:20:03'),
(54, 5, 'jogo:657', 'presidente', 'Derrota para São Paulo', 'O resultado (1 x 2) preocupa. A diretoria cobra uma reação imediata.', 'ruim', 1, '2026-12-11 02:20:03'),
(56, 5, 'jogo:542', 'presidente', 'Empate com Grêmio', 'O empate (0 x 0) não foi o ideal. Esperamos mais na próxima rodada.', 'neutro', 1, '2026-12-11 02:20:57'),
(57, 5, 'jogo:549', 'presidente', 'Derrota para Fluminense', 'O resultado (1 x 2) preocupa. A diretoria cobra uma reação imediata.', 'ruim', 1, '2026-12-11 02:20:57'),
(58, 5, 'jogo:556', 'presidente', 'Derrota para Santos', 'O resultado (0 x 1) preocupa. A diretoria cobra uma reação imediata.', 'ruim', 1, '2026-12-11 02:20:57'),
(59, 5, 'jogo:563', 'presidente', 'Vitória sobre Palmeiras', 'Parabéns pelo resultado (2 x 1) na rodada 6. A torcida e a diretoria estão satisfeitas.', 'bom', 1, '2026-12-11 02:20:57'),
(60, 5, 'jogo:570', 'presidente', 'Empate com Atlético-MG', 'O empate (1 x 1) não foi o ideal. Esperamos mais na próxima rodada.', 'neutro', 1, '2026-12-11 02:20:57'),
(61, 5, 'jogo:576', 'presidente', 'Derrota para Internacional', 'O resultado (2 x 4) preocupa. A diretoria cobra uma reação imediata.', 'ruim', 1, '2026-12-11 02:20:57'),
(62, 5, 'jogo:581', 'presidente', 'Empate com Botafogo', 'O empate (2 x 2) não foi o ideal. Esperamos mais na próxima rodada.', 'neutro', 1, '2026-12-11 02:20:57'),
(63, 5, 'jogo:586', 'presidente', 'Vitória sobre Vasco', 'Parabéns pelo resultado (2 x 1) na rodada 10. A torcida e a diretoria estão satisfeitas.', 'bom', 1, '2026-12-11 02:20:57'),
(64, 5, 'jogo:591', 'presidente', 'Vitória sobre São Paulo', 'Parabéns pelo resultado (3 x 1) na rodada 11. A torcida e a diretoria estão satisfeitas.', 'bom', 1, '2026-12-11 02:20:57'),
(65, 5, 'jogo:596', 'presidente', 'Vitória sobre Corinthians', 'Parabéns pelo resultado (2 x 1) na rodada 12. A torcida e a diretoria estão satisfeitas.', 'bom', 1, '2026-12-11 02:20:57'),
(66, 6, 'jogo:529', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(67, 6, 'jogo:535', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(68, 6, 'jogo:541', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(69, 6, 'jogo:547', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(70, 6, 'jogo:553', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(71, 6, 'jogo:559', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(72, 6, 'jogo:565', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(73, 6, 'jogo:571', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(74, 6, 'jogo:577', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(75, 6, 'jogo:583', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(76, 6, 'jogo:589', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(77, 6, 'jogo:595', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(78, 6, 'jogo:601', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(79, 6, 'jogo:607', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(80, 6, 'jogo:613', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(81, 6, 'jogo:619', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(82, 6, 'jogo:625', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(83, 6, 'jogo:631', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(84, 6, 'jogo:637', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(85, 6, 'jogo:643', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(86, 6, 'jogo:649', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(87, 6, 'jogo:655', 'presidente', '', '', 'neutro', 1, '2026-12-11 02:21:24'),
(97, 6, 'temp:8', 'presidente', 'Início da temporada 2028', 'Bem-vindo à temporada 3 (2028). A diretoria confia no seu trabalho e espera uma campanha competitiva. Boa sorte, professor!', 'neutro', 1, '2026-12-11 03:06:11');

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
(1, 1, 117, 5320.00, '2026-12-04 18:01:47', 1),
(2, 1, 110, 500.00, '2026-12-04 18:01:47', 1),
(3, 1, 113, 2570.00, '2026-12-04 18:01:47', 1),
(4, 1, 114, 1490.00, '2026-12-04 18:01:47', 1),
(5, 1, 116, 1780.00, '2026-12-04 18:01:47', 1),
(6, 1, 120, 3080.00, '2026-12-04 18:01:47', 1),
(7, 1, 115, 2140.00, '2026-12-04 18:01:47', 1),
(8, 1, 112, 1780.00, '2026-12-04 18:01:47', 1),
(9, 1, 119, 3700.00, '2026-12-04 18:01:47', 1),
(10, 1, 109, 3700.00, '2026-12-04 18:01:47', 1),
(11, 1, 111, 3080.00, '2026-12-04 18:01:47', 1),
(12, 1, 118, 2570.00, '2026-12-04 18:01:47', 1),
(16, 1, 58, 11040.00, '2026-12-04 18:02:02', 1),
(17, 2, 108, 1490.00, '2026-12-07 18:19:14', 1),
(18, 2, 106, 3700.00, '2026-12-07 18:19:14', 1),
(19, 2, 105, 2570.00, '2026-12-07 18:19:14', 1),
(20, 2, 104, 1030.00, '2026-12-07 18:19:14', 1),
(21, 2, 98, 720.00, '2026-12-07 18:19:14', 1),
(22, 2, 102, 1030.00, '2026-12-07 18:19:14', 1),
(23, 2, 101, 1490.00, '2026-12-07 18:19:14', 1),
(24, 2, 107, 1780.00, '2026-12-07 18:19:14', 1),
(25, 2, 97, 1780.00, '2026-12-07 18:19:14', 1),
(26, 2, 103, 3080.00, '2026-12-07 18:19:14', 1),
(27, 2, 100, 1240.00, '2026-12-07 18:19:14', 1),
(28, 2, 99, 2140.00, '2026-12-07 18:19:14', 1),
(32, 3, 108, 1490.00, '2026-12-11 00:29:07', 1),
(33, 3, 106, 3700.00, '2026-12-11 00:29:07', 1),
(34, 3, 105, 2570.00, '2026-12-11 00:29:07', 1),
(35, 3, 104, 1030.00, '2026-12-11 00:29:07', 1),
(36, 3, 98, 720.00, '2026-12-11 00:29:07', 1),
(37, 3, 102, 1030.00, '2026-12-11 00:29:07', 1),
(38, 3, 101, 1490.00, '2026-12-11 00:29:07', 1),
(39, 3, 107, 1780.00, '2026-12-11 00:29:07', 1),
(40, 3, 97, 1780.00, '2026-12-11 00:29:07', 1),
(41, 3, 103, 3080.00, '2026-12-11 00:29:07', 1),
(42, 3, 100, 1240.00, '2026-12-11 00:29:07', 1),
(43, 3, 99, 2140.00, '2026-12-11 00:29:07', 1),
(47, 3, 142, 9200.00, '2026-12-11 01:08:39', 1),
(48, 4, 108, 1490.00, '2026-12-11 01:12:35', 1),
(49, 4, 106, 3700.00, '2026-12-11 01:12:35', 1),
(50, 4, 105, 2570.00, '2026-12-11 01:12:35', 1),
(51, 4, 104, 1030.00, '2026-12-11 01:12:35', 1),
(52, 4, 98, 720.00, '2026-12-11 01:12:35', 1),
(53, 4, 102, 1030.00, '2026-12-11 01:12:35', 1),
(54, 4, 101, 1490.00, '2026-12-11 01:12:35', 1),
(55, 4, 107, 1780.00, '2026-12-11 01:12:35', 1),
(56, 4, 97, 1780.00, '2026-12-11 01:12:35', 1),
(57, 4, 103, 3080.00, '2026-12-11 01:12:35', 1),
(58, 4, 100, 1240.00, '2026-12-11 01:12:35', 1),
(59, 4, 99, 2140.00, '2026-12-11 01:12:35', 1),
(63, 5, 122, 860.00, '2026-12-11 01:14:41', 1),
(64, 5, 121, 5320.00, '2026-12-11 01:14:41', 1),
(65, 5, 132, 2570.00, '2026-12-11 01:14:41', 1),
(66, 5, 123, 3080.00, '2026-12-11 01:14:41', 1),
(67, 5, 130, 5320.00, '2026-12-11 01:14:41', 1),
(68, 5, 125, 860.00, '2026-12-11 01:14:41', 1),
(69, 5, 131, 3080.00, '2026-12-11 01:14:41', 1),
(70, 5, 127, 2570.00, '2026-12-11 01:14:41', 1),
(71, 5, 128, 1490.00, '2026-12-11 01:14:41', 1),
(72, 5, 124, 1780.00, '2026-12-11 01:14:41', 1),
(73, 5, 129, 6390.00, '2026-12-11 01:14:41', 1),
(74, 5, 126, 2140.00, '2026-12-11 01:14:41', 1),
(78, 6, 1, 5320.00, '2026-12-11 02:21:24', 1),
(79, 6, 5, 1780.00, '2026-12-11 02:21:24', 1),
(80, 6, 10, 9200.00, '2026-12-11 02:21:24', 1),
(81, 6, 12, 3700.00, '2026-12-11 02:21:24', 1),
(82, 6, 9, 3700.00, '2026-12-11 02:21:24', 1),
(83, 6, 7, 2140.00, '2026-12-11 02:21:24', 1),
(84, 6, 6, 1030.00, '2026-12-11 02:21:24', 1),
(85, 6, 8, 4440.00, '2026-12-11 02:21:24', 1),
(86, 6, 4, 3700.00, '2026-12-11 02:21:24', 1),
(87, 6, 3, 2570.00, '2026-12-11 02:21:24', 1),
(88, 6, 2, 860.00, '2026-12-11 02:21:24', 1),
(89, 6, 11, 7670.00, '2026-12-11 02:21:24', 1),
(93, 1, 257, 860.00, '2026-12-11 03:01:04', 1),
(94, 1, 263, 600.00, '2026-12-11 03:01:04', 1),
(95, 1, 255, 410.00, '2026-12-11 03:01:04', 1),
(96, 1, 261, 350.00, '2026-12-11 03:01:04', 1),
(97, 1, 253, 290.00, '2026-12-11 03:01:04', 1),
(98, 1, 254, 720.00, '2026-12-11 03:01:04', 1),
(99, 1, 264, 720.00, '2026-12-11 03:01:04', 1),
(100, 1, 258, 350.00, '2026-12-11 03:01:04', 1),
(101, 1, 260, 720.00, '2026-12-11 03:01:04', 1),
(102, 1, 259, 860.00, '2026-12-11 03:01:04', 1),
(103, 1, 256, 290.00, '2026-12-11 03:01:04', 1),
(104, 1, 262, 1030.00, '2026-12-11 03:01:04', 1),
(105, 2, 251, 860.00, '2026-12-11 03:01:04', 1),
(106, 2, 250, 1240.00, '2026-12-11 03:01:04', 1),
(107, 2, 249, 860.00, '2026-12-11 03:01:04', 1),
(108, 2, 248, 860.00, '2026-12-11 03:01:04', 1),
(109, 2, 252, 600.00, '2026-12-11 03:01:04', 1),
(110, 2, 247, 1030.00, '2026-12-11 03:01:04', 1),
(111, 2, 242, 720.00, '2026-12-11 03:01:04', 1),
(112, 2, 246, 290.00, '2026-12-11 03:01:04', 1),
(113, 2, 241, 200.00, '2026-12-11 03:01:04', 1),
(114, 2, 245, 720.00, '2026-12-11 03:01:04', 1),
(115, 2, 244, 500.00, '2026-12-11 03:01:04', 1),
(116, 2, 243, 860.00, '2026-12-11 03:01:04', 1),
(117, 3, 251, 860.00, '2026-12-11 03:01:04', 1),
(118, 3, 250, 1240.00, '2026-12-11 03:01:04', 1),
(119, 3, 249, 860.00, '2026-12-11 03:01:04', 1),
(120, 3, 248, 860.00, '2026-12-11 03:01:04', 1),
(121, 3, 252, 600.00, '2026-12-11 03:01:04', 1),
(122, 3, 247, 1030.00, '2026-12-11 03:01:04', 1),
(123, 3, 242, 720.00, '2026-12-11 03:01:04', 1),
(124, 3, 246, 290.00, '2026-12-11 03:01:04', 1),
(125, 3, 241, 200.00, '2026-12-11 03:01:04', 1),
(126, 3, 245, 720.00, '2026-12-11 03:01:04', 1),
(127, 3, 244, 500.00, '2026-12-11 03:01:04', 1),
(128, 3, 243, 860.00, '2026-12-11 03:01:04', 1),
(129, 4, 251, 860.00, '2026-12-11 03:01:04', 1),
(130, 4, 250, 1240.00, '2026-12-11 03:01:04', 1),
(131, 4, 249, 860.00, '2026-12-11 03:01:04', 1),
(132, 4, 248, 860.00, '2026-12-11 03:01:04', 1),
(133, 4, 252, 600.00, '2026-12-11 03:01:04', 1),
(134, 4, 247, 1030.00, '2026-12-11 03:01:04', 1),
(135, 4, 242, 720.00, '2026-12-11 03:01:04', 1),
(136, 4, 246, 290.00, '2026-12-11 03:01:04', 1),
(137, 4, 241, 200.00, '2026-12-11 03:01:04', 1),
(138, 4, 245, 720.00, '2026-12-11 03:01:04', 1),
(139, 4, 244, 500.00, '2026-12-11 03:01:04', 1),
(140, 4, 243, 860.00, '2026-12-11 03:01:04', 1),
(141, 5, 275, 720.00, '2026-12-11 03:01:04', 1),
(142, 5, 272, 860.00, '2026-12-11 03:01:04', 1),
(143, 5, 269, 500.00, '2026-12-11 03:01:04', 1),
(144, 5, 266, 500.00, '2026-12-11 03:01:04', 1),
(145, 5, 267, 860.00, '2026-12-11 03:01:04', 1),
(146, 5, 270, 410.00, '2026-12-11 03:01:04', 1),
(147, 5, 265, 200.00, '2026-12-11 03:01:04', 1),
(148, 5, 273, 860.00, '2026-12-11 03:01:04', 1),
(149, 5, 268, 600.00, '2026-12-11 03:01:04', 1),
(150, 5, 276, 410.00, '2026-12-11 03:01:04', 1),
(151, 5, 271, 1240.00, '2026-12-11 03:01:04', 1),
(152, 5, 274, 1240.00, '2026-12-11 03:01:04', 1),
(153, 6, 153, 860.00, '2026-12-11 03:01:04', 1),
(154, 6, 149, 1780.00, '2026-12-11 03:01:04', 1),
(155, 6, 147, 240.00, '2026-12-11 03:01:04', 1),
(156, 6, 146, 1240.00, '2026-12-11 03:01:04', 1),
(157, 6, 145, 290.00, '2026-12-11 03:01:04', 1),
(158, 6, 156, 1240.00, '2026-12-11 03:01:04', 1),
(159, 6, 151, 3700.00, '2026-12-11 03:01:04', 1),
(160, 6, 155, 1240.00, '2026-12-11 03:01:04', 1),
(161, 6, 154, 2140.00, '2026-12-11 03:01:04', 1),
(162, 6, 152, 1780.00, '2026-12-11 03:01:04', 1),
(163, 6, 150, 1240.00, '2026-12-11 03:01:04', 1),
(164, 6, 148, 100.00, '2026-12-11 03:01:04', 1);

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
  `saldo` decimal(10,2) NOT NULL DEFAULT 20000.00,
  `criada_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `equipes`
--

INSERT INTO `equipes` (`id`, `usuario_id`, `clube_id`, `nome`, `modo`, `saldo`, `criada_em`) VALUES
(1, 1, 10, 'Internacional', 'CARREIRA', 20000.00, '2026-12-04 18:01:47'),
(2, 2, 9, 'Grêmio', 'CARREIRA', 20000.00, '2026-12-07 18:19:14'),
(3, 3, 9, 'Grêmio', 'CARREIRA', 12800.00, '2026-12-11 00:29:07'),
(4, 4, 9, 'Grêmio', 'CARREIRA', 22000.00, '2026-12-11 01:12:35'),
(5, 4, 11, 'Cruzeiro', 'CARREIRA', 20000.00, '2026-12-11 01:14:41'),
(6, 4, 1, 'Flamengo', 'CARREIRA', 20000.00, '2026-12-11 02:21:24');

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
(1, 1, 'Agustín Rossi', 'GOL', 88, 'TITULAR', 80, 86, 80, 93, 5320.00, 1),
(2, 1, 'Matheus Cunha', 'GOL', 78, 'RESERVA', 70, 76, 70, 83, 860.00, 1),
(3, 1, 'Léo Pereira', 'ZAG', 84, 'TITULAR', 76, 82, 89, 0, 2570.00, 1),
(4, 1, 'Léo Ortiz', 'ZAG', 86, 'TITULAR', 78, 84, 91, 0, 3700.00, 1),
(5, 1, 'Alex Sandro', 'LAT', 82, 'TITULAR', 74, 85, 87, 0, 1780.00, 1),
(6, 1, 'Guillermo Varela', 'LAT', 79, 'TITULAR', 71, 82, 84, 0, 1030.00, 1),
(7, 1, 'Erick Pulgar', 'MEI', 83, 'TITULAR', 83, 86, 75, 0, 2140.00, 1),
(8, 1, 'Jorginho', 'MEI', 87, 'TITULAR', 87, 90, 79, 0, 4440.00, 1),
(9, 1, 'De la Cruz', 'MEI', 86, 'TITULAR', 86, 89, 78, 0, 3700.00, 1),
(10, 1, 'Arrascaeta', 'ATA', 91, 'TITULAR', 96, 89, 83, 0, 9200.00, 1),
(11, 1, 'Pedro', 'ATA', 90, 'TITULAR', 95, 88, 82, 0, 7670.00, 1),
(12, 1, 'Bruno Henrique', 'ATA', 86, 'TITULAR', 91, 84, 78, 0, 3700.00, 1),
(13, 2, 'Hugo Souza', 'GOL', 86, 'TITULAR', 78, 84, 78, 91, 3700.00, 1),
(14, 2, 'Matheus Donelli', 'GOL', 74, 'RESERVA', 66, 72, 66, 79, 410.00, 1),
(15, 2, 'Gustavo Henrique', 'ZAG', 79, 'TITULAR', 71, 77, 84, 0, 1030.00, 1),
(16, 2, 'André Ramalho', 'ZAG', 82, 'TITULAR', 74, 80, 87, 0, 1780.00, 1),
(17, 2, 'Matheus Bidu', 'LAT', 77, 'TITULAR', 69, 80, 82, 0, 720.00, 1),
(18, 2, 'Matheuzinho', 'LAT', 80, 'TITULAR', 72, 83, 85, 0, 1240.00, 1),
(19, 2, 'Raniele', 'MEI', 81, 'TITULAR', 81, 84, 73, 0, 1490.00, 1),
(20, 2, 'Breno Bidon', 'MEI', 78, 'TITULAR', 78, 81, 70, 0, 860.00, 1),
(21, 2, 'Maycon', 'MEI', 79, 'TITULAR', 79, 82, 71, 0, 1030.00, 1),
(22, 2, 'Rodrigo Garro', 'ATA', 87, 'TITULAR', 92, 85, 79, 0, 4440.00, 1),
(23, 2, 'Yuri Alberto', 'ATA', 85, 'TITULAR', 90, 83, 77, 0, 3080.00, 1),
(24, 2, 'Memphis Depay', 'ATA', 89, 'TITULAR', 94, 87, 81, 0, 6390.00, 1),
(25, 3, 'Weverton', 'GOL', 88, 'TITULAR', 80, 86, 80, 93, 5320.00, 1),
(26, 3, 'Marcelo Lomba', 'GOL', 78, 'RESERVA', 70, 76, 70, 83, 860.00, 1),
(27, 3, 'Gustavo Gómez', 'ZAG', 90, 'TITULAR', 82, 88, 95, 0, 7670.00, 1),
(28, 3, 'Murilo', 'ZAG', 85, 'TITULAR', 77, 83, 90, 0, 3080.00, 1),
(29, 3, 'Piquerez', 'LAT', 86, 'TITULAR', 78, 89, 91, 0, 3700.00, 1),
(30, 3, 'Marcos Rocha', 'LAT', 80, 'TITULAR', 72, 83, 85, 0, 1240.00, 1),
(31, 3, 'Aníbal Moreno', 'MEI', 84, 'TITULAR', 84, 87, 76, 0, 2570.00, 1),
(32, 3, 'Richard Ríos', 'MEI', 85, 'TITULAR', 85, 88, 77, 0, 3080.00, 1),
(33, 3, 'Raphael Veiga', 'MEI', 88, 'TITULAR', 88, 91, 80, 0, 5320.00, 1),
(34, 3, 'Estêvão', 'ATA', 89, 'TITULAR', 94, 87, 81, 0, 6390.00, 1),
(35, 3, 'Vitor Roque', 'ATA', 87, 'TITULAR', 92, 85, 79, 0, 4440.00, 1),
(36, 3, 'Felipe Anderson', 'ATA', 85, 'TITULAR', 90, 83, 77, 0, 3080.00, 1),
(37, 4, 'Rafael', 'GOL', 86, 'TITULAR', 78, 84, 78, 91, 3700.00, 1),
(38, 4, 'Jandrei', 'GOL', 76, 'RESERVA', 68, 74, 68, 81, 600.00, 1),
(39, 4, 'Arboleda', 'ZAG', 85, 'TITULAR', 77, 83, 90, 0, 3080.00, 1),
(40, 4, 'Alan Franco', 'ZAG', 83, 'TITULAR', 75, 81, 88, 0, 2140.00, 1),
(41, 4, 'Welington', 'LAT', 79, 'TITULAR', 71, 82, 84, 0, 1030.00, 1),
(42, 4, 'Igor Vinícius', 'LAT', 78, 'TITULAR', 70, 81, 83, 0, 860.00, 1),
(43, 4, 'Pablo Maia', 'MEI', 84, 'TITULAR', 84, 87, 76, 0, 2570.00, 1),
(44, 4, 'Alisson', 'MEI', 82, 'TITULAR', 82, 85, 74, 0, 1780.00, 1),
(45, 4, 'Lucas Moura', 'MEI', 89, 'TITULAR', 89, 92, 81, 0, 6390.00, 1),
(46, 4, 'Luciano', 'ATA', 85, 'TITULAR', 90, 83, 77, 0, 3080.00, 1),
(47, 4, 'Calleri', 'ATA', 87, 'TITULAR', 92, 85, 79, 0, 4440.00, 1),
(48, 4, 'Ferreira', 'ATA', 82, 'TITULAR', 87, 80, 74, 0, 1780.00, 1),
(49, 5, 'Gabriel Brazão', 'GOL', 82, 'TITULAR', 74, 80, 74, 87, 1780.00, 1),
(50, 5, 'João Paulo', 'GOL', 81, 'RESERVA', 73, 79, 73, 86, 1490.00, 1),
(51, 5, 'Gil', 'ZAG', 80, 'TITULAR', 72, 78, 85, 0, 1240.00, 1),
(52, 5, 'João Basso', 'ZAG', 77, 'TITULAR', 69, 75, 82, 0, 720.00, 1),
(53, 5, 'Guilherme', 'LAT', 80, 'TITULAR', 72, 83, 85, 0, 1240.00, 1),
(54, 5, 'Hayner', 'LAT', 75, 'TITULAR', 67, 78, 80, 0, 500.00, 1),
(55, 5, 'João Schmidt', 'MEI', 80, 'TITULAR', 80, 83, 72, 0, 1240.00, 1),
(56, 5, 'Diego Pituca', 'MEI', 82, 'TITULAR', 82, 85, 74, 0, 1780.00, 1),
(57, 5, 'Giuliano', 'MEI', 81, 'TITULAR', 81, 84, 73, 0, 1490.00, 1),
(58, 5, 'Neymar', 'ATA', 92, 'TITULAR', 97, 90, 84, 0, 11040.00, 1),
(59, 5, 'Guilherme Augusto', 'ATA', 80, 'TITULAR', 85, 78, 72, 0, 1240.00, 1),
(60, 5, 'Weslley Patati', 'ATA', 77, 'TITULAR', 82, 75, 69, 0, 720.00, 1),
(61, 6, 'Léo Jardim', 'GOL', 85, 'TITULAR', 77, 83, 77, 90, 3080.00, 1),
(62, 6, 'Pablo', 'GOL', 74, 'RESERVA', 66, 72, 66, 79, 410.00, 1),
(63, 6, 'João Victor', 'ZAG', 83, 'TITULAR', 75, 81, 88, 0, 2140.00, 1),
(64, 6, 'Lucas Freitas', 'ZAG', 76, 'TITULAR', 68, 74, 81, 0, 600.00, 1),
(65, 6, 'Lucas Piton', 'LAT', 82, 'TITULAR', 74, 85, 87, 0, 1780.00, 1),
(66, 6, 'Paulo Henrique', 'LAT', 79, 'TITULAR', 71, 82, 84, 0, 1030.00, 1),
(67, 6, 'Hugo Moura', 'MEI', 79, 'TITULAR', 79, 82, 71, 0, 1030.00, 1),
(68, 6, 'Mateus Carvalho', 'MEI', 77, 'TITULAR', 77, 80, 69, 0, 720.00, 1),
(69, 6, 'Payet', 'MEI', 86, 'TITULAR', 86, 89, 78, 0, 3700.00, 1),
(70, 6, 'Philippe Coutinho', 'ATA', 87, 'TITULAR', 92, 85, 79, 0, 4440.00, 1),
(71, 6, 'Rayan', 'ATA', 80, 'TITULAR', 85, 78, 72, 0, 1240.00, 1),
(72, 6, 'Vegetti', 'ATA', 85, 'TITULAR', 90, 83, 77, 0, 3080.00, 1),
(73, 7, 'Fábio', 'GOL', 86, 'TITULAR', 78, 84, 78, 91, 3700.00, 1),
(74, 7, 'Vitor Eudes', 'GOL', 73, 'RESERVA', 65, 71, 65, 78, 350.00, 1),
(75, 7, 'Thiago Silva', 'ZAG', 89, 'TITULAR', 81, 87, 94, 0, 6390.00, 1),
(76, 7, 'Ignácio', 'ZAG', 80, 'TITULAR', 72, 78, 85, 0, 1240.00, 1),
(77, 7, 'Marcelo', 'LAT', 84, 'TITULAR', 76, 87, 89, 0, 2570.00, 1),
(78, 7, 'Samuel Xavier', 'LAT', 80, 'TITULAR', 72, 83, 85, 0, 1240.00, 1),
(79, 7, 'Martinelli', 'MEI', 83, 'TITULAR', 83, 86, 75, 0, 2140.00, 1),
(80, 7, 'André', 'MEI', 87, 'TITULAR', 87, 90, 79, 0, 4440.00, 1),
(81, 7, 'Ganso', 'MEI', 86, 'TITULAR', 86, 89, 78, 0, 3700.00, 1),
(82, 7, 'Jhon Arias', 'ATA', 88, 'TITULAR', 93, 86, 80, 0, 5320.00, 1),
(83, 7, 'Cano', 'ATA', 88, 'TITULAR', 93, 86, 80, 0, 5320.00, 1),
(84, 7, 'Keno', 'ATA', 82, 'TITULAR', 87, 80, 74, 0, 1780.00, 1),
(85, 8, 'John', 'GOL', 84, 'TITULAR', 76, 82, 76, 89, 2570.00, 1),
(86, 8, 'Raul', 'GOL', 75, 'RESERVA', 67, 73, 67, 80, 500.00, 1),
(87, 8, 'Alexander Barboza', 'ZAG', 84, 'TITULAR', 76, 82, 89, 0, 2570.00, 1),
(88, 8, 'Bastos', 'ZAG', 85, 'TITULAR', 77, 83, 90, 0, 3080.00, 1),
(89, 8, 'Alex Telles', 'LAT', 84, 'TITULAR', 76, 87, 89, 0, 2570.00, 1),
(90, 8, 'Vitinho', 'LAT', 80, 'TITULAR', 72, 83, 85, 0, 1240.00, 1),
(91, 8, 'Marlon Freitas', 'MEI', 85, 'TITULAR', 85, 88, 77, 0, 3080.00, 1),
(92, 8, 'Gregore', 'MEI', 83, 'TITULAR', 83, 86, 75, 0, 2140.00, 1),
(93, 8, 'Eduardo', 'MEI', 82, 'TITULAR', 82, 85, 74, 0, 1780.00, 1),
(94, 8, 'Jeffinho', 'ATA', 83, 'TITULAR', 88, 81, 75, 0, 2140.00, 1),
(95, 8, 'Igor Jesus', 'ATA', 86, 'TITULAR', 91, 84, 78, 0, 3700.00, 1),
(96, 8, 'Luiz Henrique', 'ATA', 89, 'TITULAR', 94, 87, 81, 0, 6390.00, 1),
(97, 9, 'Tiago Volpi', 'GOL', 82, 'TITULAR', 74, 80, 74, 87, 1780.00, 1),
(98, 9, 'Gabriel Grando', 'GOL', 77, 'RESERVA', 69, 75, 69, 82, 720.00, 1),
(99, 9, 'Walter Kannemann', 'ZAG', 83, 'TITULAR', 75, 81, 88, 0, 2140.00, 1),
(100, 9, 'Wagner Leonardo', 'ZAG', 80, 'TITULAR', 72, 78, 85, 0, 1240.00, 1),
(101, 9, 'Marlon', 'LAT', 81, 'TITULAR', 73, 84, 86, 0, 1490.00, 1),
(102, 9, 'João Pedro', 'LAT', 79, 'TITULAR', 71, 82, 84, 0, 1030.00, 1),
(103, 9, 'Villasanti', 'MEI', 85, 'TITULAR', 85, 88, 77, 0, 3080.00, 1),
(104, 9, 'Dodi', 'MEI', 79, 'TITULAR', 79, 82, 71, 0, 1030.00, 1),
(105, 9, 'Cristaldo', 'MEI', 84, 'TITULAR', 84, 87, 76, 0, 2570.00, 1),
(106, 9, 'Braithwaite', 'ATA', 86, 'TITULAR', 91, 84, 78, 0, 3700.00, 1),
(107, 9, 'Pavón', 'ATA', 82, 'TITULAR', 87, 80, 74, 0, 1780.00, 1),
(108, 9, 'Amuzu', 'ATA', 81, 'TITULAR', 86, 79, 73, 0, 1490.00, 1),
(109, 10, 'Sergio Rochet', 'GOL', 86, 'TITULAR', 78, 84, 78, 91, 3700.00, 1),
(110, 10, 'Anthoni', 'GOL', 75, 'RESERVA', 67, 73, 67, 80, 500.00, 1),
(111, 10, 'Vitão', 'ZAG', 85, 'TITULAR', 77, 83, 90, 0, 3080.00, 1),
(112, 10, 'Gabriel Mercado', 'ZAG', 82, 'TITULAR', 74, 80, 87, 0, 1780.00, 1),
(113, 10, 'Bernabei', 'LAT', 84, 'TITULAR', 76, 87, 89, 0, 2570.00, 1),
(114, 10, 'Bruno Gomes', 'LAT', 81, 'TITULAR', 73, 84, 86, 0, 1490.00, 1),
(115, 10, 'Fernando', 'MEI', 83, 'TITULAR', 83, 86, 75, 0, 2140.00, 1),
(116, 10, 'Bruno Henrique', 'MEI', 82, 'TITULAR', 82, 85, 74, 0, 1780.00, 1),
(117, 10, 'Alan Patrick', 'MEI', 88, 'TITULAR', 88, 91, 80, 0, 5320.00, 1),
(118, 10, 'Wesley', 'ATA', 84, 'TITULAR', 89, 82, 76, 0, 2570.00, 1),
(119, 10, 'Rafael Borré', 'ATA', 86, 'TITULAR', 91, 84, 78, 0, 3700.00, 1),
(120, 10, 'Enner Valencia', 'ATA', 85, 'TITULAR', 90, 83, 77, 0, 3080.00, 1),
(121, 11, 'Cássio', 'GOL', 88, 'TITULAR', 80, 86, 80, 93, 5320.00, 1),
(122, 11, 'Anderson', 'GOL', 78, 'RESERVA', 70, 76, 70, 83, 860.00, 1),
(123, 11, 'Fabrício Bruno', 'ZAG', 85, 'TITULAR', 77, 83, 90, 0, 3080.00, 1),
(124, 11, 'Lucas Villalba', 'ZAG', 82, 'TITULAR', 74, 80, 87, 0, 1780.00, 1),
(125, 11, 'Kaiki', 'LAT', 78, 'TITULAR', 70, 81, 83, 0, 860.00, 1),
(126, 11, 'William', 'LAT', 83, 'TITULAR', 75, 86, 88, 0, 2140.00, 1),
(127, 11, 'Lucas Romero', 'MEI', 84, 'TITULAR', 84, 87, 76, 0, 2570.00, 1),
(128, 11, 'Lucas Silva', 'MEI', 81, 'TITULAR', 81, 84, 73, 0, 1490.00, 1),
(129, 11, 'Matheus Pereira', 'MEI', 89, 'TITULAR', 89, 92, 81, 0, 6390.00, 1),
(130, 11, 'Gabriel Barbosa', 'ATA', 88, 'TITULAR', 93, 86, 80, 0, 5320.00, 1),
(131, 11, 'Kaio Jorge', 'ATA', 85, 'TITULAR', 90, 83, 77, 0, 3080.00, 1),
(132, 11, 'Dudu', 'ATA', 84, 'TITULAR', 89, 82, 76, 0, 2570.00, 1),
(133, 12, 'Everson', 'GOL', 87, 'TITULAR', 79, 85, 79, 92, 4440.00, 1),
(134, 12, 'Matheus Mendes', 'GOL', 75, 'RESERVA', 67, 73, 67, 80, 500.00, 1),
(135, 12, 'Junior Alonso', 'ZAG', 85, 'TITULAR', 77, 83, 90, 0, 3080.00, 1),
(136, 12, 'Lyanco', 'ZAG', 83, 'TITULAR', 75, 81, 88, 0, 2140.00, 1),
(137, 12, 'Guilherme Arana', 'LAT', 88, 'TITULAR', 80, 91, 93, 0, 5320.00, 1),
(138, 12, 'Saravia', 'LAT', 80, 'TITULAR', 72, 83, 85, 0, 1240.00, 1),
(139, 12, 'Alan Franco', 'MEI', 83, 'TITULAR', 83, 86, 75, 0, 2140.00, 1),
(140, 12, 'Gustavo Scarpa', 'MEI', 87, 'TITULAR', 87, 90, 79, 0, 4440.00, 1),
(141, 12, 'Igor Gomes', 'MEI', 81, 'TITULAR', 81, 84, 73, 0, 1490.00, 1),
(142, 12, 'Hulk', 'ATA', 91, 'TITULAR', 96, 89, 83, 0, 9200.00, 1),
(143, 12, 'Deyverson', 'ATA', 82, 'TITULAR', 87, 80, 74, 0, 1780.00, 1),
(144, 12, 'Paulinho', 'ATA', 89, 'TITULAR', 94, 87, 81, 0, 6390.00, 1),
(145, 1, 'Dyogo Alves', 'GOL', 72, 'RESERVA', 64, 70, 64, 77, 290.00, 1),
(146, 1, 'Danilo', 'ZAG', 80, 'RESERVA', 72, 78, 85, 0, 1240.00, 1),
(147, 1, 'Cleiton', 'ZAG', 71, 'RESERVA', 63, 69, 76, 0, 240.00, 1),
(148, 1, 'Vitor Gabriel', 'ZAG', 66, 'RESERVA', 58, 64, 71, 0, 100.00, 1),
(149, 1, 'Ayrton Lucas', 'LAT', 82, 'RESERVA', 74, 85, 87, 0, 1780.00, 1),
(150, 1, 'Viña', 'LAT', 80, 'RESERVA', 72, 83, 85, 0, 1240.00, 1),
(151, 1, 'Gerson', 'MEI', 86, 'RESERVA', 86, 89, 78, 0, 3700.00, 1),
(152, 1, 'Saul', 'MEI', 82, 'RESERVA', 82, 85, 74, 0, 1780.00, 1),
(153, 1, 'Allan', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 860.00, 1),
(154, 1, 'Luiz Araújo', 'ATA', 83, 'RESERVA', 88, 81, 75, 0, 2140.00, 1),
(155, 1, 'Gonzalo Plata', 'ATA', 80, 'RESERVA', 85, 78, 72, 0, 1240.00, 1),
(156, 1, 'Everton Cebolinha', 'ATA', 80, 'RESERVA', 85, 78, 72, 0, 1240.00, 1),
(157, 2, 'Felipe Longo', 'GOL', 70, 'RESERVA', 62, 68, 62, 75, 200.00, 1),
(158, 2, 'Cacá', 'ZAG', 78, 'RESERVA', 70, 76, 83, 0, 860.00, 1),
(159, 2, 'Félix Torres', 'ZAG', 80, 'RESERVA', 72, 78, 85, 0, 1240.00, 1),
(160, 2, 'Gabriel Paulista', 'ZAG', 76, 'RESERVA', 68, 74, 81, 0, 600.00, 1),
(161, 2, 'Angileri', 'LAT', 77, 'RESERVA', 69, 80, 82, 0, 720.00, 1),
(162, 2, 'Hugo', 'LAT', 75, 'RESERVA', 67, 78, 80, 0, 500.00, 1),
(163, 2, 'Carrillo', 'MEI', 83, 'RESERVA', 83, 86, 75, 0, 2140.00, 1),
(164, 2, 'Alex Santana', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 860.00, 1),
(165, 2, 'José Martínez', 'MEI', 76, 'RESERVA', 76, 79, 68, 0, 600.00, 1),
(166, 2, 'Gustavo Mosquito', 'ATA', 77, 'RESERVA', 82, 75, 69, 0, 720.00, 1),
(167, 2, 'Talles Magno', 'ATA', 76, 'RESERVA', 81, 74, 68, 0, 600.00, 1),
(168, 2, 'Héctor Hernández', 'ATA', 79, 'RESERVA', 84, 77, 71, 0, 1030.00, 1),
(169, 3, 'Carlos Miguel', 'GOL', 80, 'RESERVA', 72, 78, 72, 85, 1240.00, 1),
(170, 3, 'Bruno Fuchs', 'ZAG', 81, 'RESERVA', 73, 79, 86, 0, 1490.00, 1),
(171, 3, 'Micael', 'ZAG', 75, 'RESERVA', 67, 73, 80, 0, 500.00, 1),
(172, 3, 'Naves', 'ZAG', 72, 'RESERVA', 64, 70, 77, 0, 290.00, 1),
(173, 3, 'Khellven', 'LAT', 80, 'RESERVA', 72, 83, 85, 0, 1240.00, 1),
(174, 3, 'Vanderlan', 'LAT', 74, 'RESERVA', 66, 77, 79, 0, 410.00, 1),
(175, 3, 'Mauricio', 'MEI', 82, 'RESERVA', 82, 85, 74, 0, 1780.00, 1),
(176, 3, 'Zé Rafael', 'MEI', 80, 'RESERVA', 80, 83, 72, 0, 1240.00, 1),
(177, 3, 'Emiliano Martínez', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 860.00, 1),
(178, 3, 'Facundo Torres', 'ATA', 82, 'RESERVA', 87, 80, 74, 0, 1780.00, 1),
(179, 3, 'Paulinho', 'ATA', 80, 'RESERVA', 85, 78, 72, 0, 1240.00, 1),
(180, 3, 'Flaco López', 'ATA', 82, 'RESERVA', 87, 80, 74, 0, 1780.00, 1),
(181, 4, 'Tiago Coronel', 'GOL', 74, 'RESERVA', 66, 72, 66, 79, 410.00, 1),
(182, 4, 'Sabino', 'ZAG', 80, 'RESERVA', 72, 78, 85, 0, 1240.00, 1),
(183, 4, 'Ruan', 'ZAG', 74, 'RESERVA', 66, 72, 79, 0, 410.00, 1),
(184, 4, 'Rafael Tolói', 'ZAG', 78, 'RESERVA', 70, 76, 83, 0, 860.00, 1),
(185, 4, 'Enzo Díaz', 'LAT', 77, 'RESERVA', 69, 80, 82, 0, 720.00, 1),
(186, 4, 'Cédric', 'LAT', 72, 'RESERVA', 64, 75, 77, 0, 290.00, 1),
(187, 4, 'Bobadilla', 'MEI', 80, 'RESERVA', 80, 83, 72, 0, 1240.00, 1),
(188, 4, 'Wellington Rato', 'MEI', 79, 'RESERVA', 79, 82, 71, 0, 1030.00, 1),
(189, 4, 'Michel Araújo', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 860.00, 1),
(190, 4, 'André Silva', 'ATA', 78, 'RESERVA', 83, 76, 70, 0, 860.00, 1),
(191, 4, 'Ryan Francisco', 'ATA', 77, 'RESERVA', 82, 75, 69, 0, 720.00, 1),
(192, 4, 'Gonzalo Tapia', 'ATA', 77, 'RESERVA', 82, 75, 69, 0, 720.00, 1),
(193, 5, 'Diógenes', 'GOL', 70, 'RESERVA', 62, 68, 62, 75, 200.00, 1),
(194, 5, 'Luan Peres', 'ZAG', 78, 'RESERVA', 70, 76, 83, 0, 860.00, 1),
(195, 5, 'Zé Ivaldo', 'ZAG', 74, 'RESERVA', 66, 72, 79, 0, 410.00, 1),
(196, 5, 'Adonis Frías', 'ZAG', 77, 'RESERVA', 69, 75, 82, 0, 720.00, 1),
(197, 5, 'Escobar', 'LAT', 74, 'RESERVA', 66, 77, 79, 0, 410.00, 1),
(198, 5, 'Souza', 'LAT', 73, 'RESERVA', 65, 76, 78, 0, 350.00, 1),
(199, 5, 'Tomás Rincón', 'MEI', 79, 'RESERVA', 79, 82, 71, 0, 1030.00, 1),
(200, 5, 'Thaciano', 'MEI', 76, 'RESERVA', 76, 79, 68, 0, 600.00, 1),
(201, 5, 'Gabriel Bontempo', 'MEI', 74, 'RESERVA', 74, 77, 66, 0, 410.00, 1),
(202, 5, 'Barreal', 'ATA', 78, 'RESERVA', 83, 76, 70, 0, 860.00, 1),
(203, 5, 'Deivid Washington', 'ATA', 76, 'RESERVA', 81, 74, 68, 0, 600.00, 1),
(204, 5, 'Rollheiser', 'ATA', 78, 'RESERVA', 83, 76, 70, 0, 860.00, 1),
(205, 6, 'Daniel Fuzato', 'GOL', 72, 'RESERVA', 64, 70, 64, 77, 290.00, 1),
(206, 6, 'Robert Renan', 'ZAG', 81, 'RESERVA', 73, 79, 86, 0, 1490.00, 1),
(207, 6, 'Lucas Oliveira', 'ZAG', 76, 'RESERVA', 68, 74, 81, 0, 600.00, 1),
(208, 6, 'Rodrigo Dias', 'ZAG', 72, 'RESERVA', 64, 70, 77, 0, 290.00, 1),
(209, 6, 'Puma Rodríguez', 'LAT', 78, 'RESERVA', 70, 81, 83, 0, 860.00, 1),
(210, 6, 'Victor Luis', 'LAT', 72, 'RESERVA', 64, 75, 77, 0, 290.00, 1),
(211, 6, 'Barros', 'MEI', 77, 'RESERVA', 77, 80, 69, 0, 720.00, 1),
(212, 6, 'Tchê Tchê', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 860.00, 1),
(213, 6, 'Johan Rojas', 'MEI', 76, 'RESERVA', 76, 79, 68, 0, 600.00, 1),
(214, 6, 'David', 'ATA', 77, 'RESERVA', 82, 75, 69, 0, 720.00, 1),
(215, 6, 'Adson', 'ATA', 76, 'RESERVA', 81, 74, 68, 0, 600.00, 1),
(216, 6, 'Nuno Moreira', 'ATA', 78, 'RESERVA', 83, 76, 70, 0, 860.00, 1),
(217, 7, 'Pedro Rangel', 'GOL', 70, 'RESERVA', 62, 68, 62, 75, 200.00, 1),
(218, 7, 'Freytes', 'ZAG', 78, 'RESERVA', 70, 76, 83, 0, 860.00, 1),
(219, 7, 'Manoel', 'ZAG', 77, 'RESERVA', 69, 75, 82, 0, 720.00, 1),
(220, 7, 'Thiago Santos', 'ZAG', 76, 'RESERVA', 68, 74, 81, 0, 600.00, 1),
(221, 7, 'Renê', 'LAT', 75, 'RESERVA', 67, 78, 80, 0, 500.00, 1),
(222, 7, 'Guga', 'LAT', 76, 'RESERVA', 68, 79, 81, 0, 600.00, 1),
(223, 7, 'Nonato', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 860.00, 1),
(224, 7, 'Hércules', 'MEI', 77, 'RESERVA', 77, 80, 69, 0, 720.00, 1),
(225, 7, 'Facundo Bernal', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 860.00, 1),
(226, 7, 'Canobbio', 'ATA', 79, 'RESERVA', 84, 77, 71, 0, 1030.00, 1),
(227, 7, 'Kevin Serna', 'ATA', 77, 'RESERVA', 82, 75, 69, 0, 720.00, 1),
(228, 7, 'John Kennedy', 'ATA', 78, 'RESERVA', 83, 76, 70, 0, 860.00, 1),
(229, 8, 'Neto', 'GOL', 75, 'RESERVA', 67, 73, 67, 80, 500.00, 1),
(230, 8, 'Jair', 'ZAG', 78, 'RESERVA', 70, 76, 83, 0, 860.00, 1),
(231, 8, 'Adryelson', 'ZAG', 76, 'RESERVA', 68, 74, 81, 0, 600.00, 1),
(232, 8, 'David Ricardo', 'ZAG', 70, 'RESERVA', 62, 68, 75, 0, 200.00, 1),
(233, 8, 'Cuiabano', 'LAT', 78, 'RESERVA', 70, 81, 83, 0, 860.00, 1),
(234, 8, 'Mateo Ponte', 'LAT', 76, 'RESERVA', 68, 79, 81, 0, 600.00, 1),
(235, 8, 'Savarino', 'MEI', 82, 'RESERVA', 82, 85, 74, 0, 1780.00, 1),
(236, 8, 'Danilo Barbosa', 'MEI', 80, 'RESERVA', 80, 83, 72, 0, 1240.00, 1),
(237, 8, 'Santiago Rodríguez', 'MEI', 79, 'RESERVA', 79, 82, 71, 0, 1030.00, 1),
(238, 8, 'Artur', 'ATA', 80, 'RESERVA', 85, 78, 72, 0, 1240.00, 1),
(239, 8, 'Júnior Santos', 'ATA', 80, 'RESERVA', 85, 78, 72, 0, 1240.00, 1),
(240, 8, 'Arthur Cabral', 'ATA', 79, 'RESERVA', 84, 77, 71, 0, 1030.00, 1),
(241, 9, 'Paulo Victor', 'GOL', 70, 'RESERVA', 62, 68, 62, 75, 200.00, 1),
(242, 9, 'Jemerson', 'ZAG', 77, 'RESERVA', 69, 75, 82, 0, 720.00, 1),
(243, 9, 'Viery', 'ZAG', 78, 'RESERVA', 70, 76, 83, 0, 860.00, 1),
(244, 9, 'Rodrigo Ely', 'ZAG', 75, 'RESERVA', 67, 73, 80, 0, 500.00, 1),
(245, 9, 'Reinaldo', 'LAT', 77, 'RESERVA', 69, 80, 82, 0, 720.00, 1),
(246, 9, 'Mayk', 'LAT', 72, 'RESERVA', 64, 75, 77, 0, 290.00, 1),
(247, 9, 'Edenílson', 'MEI', 79, 'RESERVA', 79, 82, 71, 0, 1030.00, 1),
(248, 9, 'Carballo', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 860.00, 1),
(249, 9, 'Arthur', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 860.00, 1),
(250, 9, 'Aravena', 'ATA', 80, 'RESERVA', 85, 78, 72, 0, 1240.00, 1),
(251, 9, 'Alysson', 'ATA', 78, 'RESERVA', 83, 76, 70, 0, 860.00, 1),
(252, 9, 'Carlos Vinícius', 'ATA', 76, 'RESERVA', 81, 74, 68, 0, 600.00, 1),
(253, 10, 'Ivan', 'GOL', 72, 'RESERVA', 64, 70, 64, 77, 290.00, 1),
(254, 10, 'Juninho', 'ZAG', 77, 'RESERVA', 69, 75, 82, 0, 720.00, 1),
(255, 10, 'Clayton Sampaio', 'ZAG', 74, 'RESERVA', 66, 72, 79, 0, 410.00, 1),
(256, 10, 'Victor Gabriel', 'ZAG', 72, 'RESERVA', 64, 70, 77, 0, 290.00, 1),
(257, 10, 'Aguirre', 'LAT', 78, 'RESERVA', 70, 81, 83, 0, 860.00, 1),
(258, 10, 'Matheus Bahia', 'LAT', 73, 'RESERVA', 65, 76, 78, 0, 350.00, 1),
(259, 10, 'Thiago Maia', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 860.00, 1),
(260, 10, 'Ricardo Mathias', 'MEI', 77, 'RESERVA', 77, 80, 69, 0, 720.00, 1),
(261, 10, 'Gustavo Prado', 'MEI', 73, 'RESERVA', 73, 76, 65, 0, 350.00, 1),
(262, 10, 'Vitinho', 'ATA', 79, 'RESERVA', 84, 77, 71, 0, 1030.00, 1),
(263, 10, 'Carbonero', 'ATA', 76, 'RESERVA', 81, 74, 68, 0, 600.00, 1),
(264, 10, 'Lucas Alario', 'ATA', 77, 'RESERVA', 82, 75, 69, 0, 720.00, 1),
(265, 11, 'Léo Aragão', 'GOL', 70, 'RESERVA', 62, 68, 62, 75, 200.00, 1),
(266, 11, 'João Marcelo', 'ZAG', 75, 'RESERVA', 67, 73, 80, 0, 500.00, 1),
(267, 11, 'Jonathan Jesus', 'ZAG', 78, 'RESERVA', 70, 76, 83, 0, 860.00, 1),
(268, 11, 'Neris', 'ZAG', 76, 'RESERVA', 68, 74, 81, 0, 600.00, 1),
(269, 11, 'Fagner', 'LAT', 75, 'RESERVA', 67, 78, 80, 0, 500.00, 1),
(270, 11, 'Kauã Prates', 'LAT', 74, 'RESERVA', 66, 77, 79, 0, 410.00, 1),
(271, 11, 'Walace', 'MEI', 80, 'RESERVA', 80, 83, 72, 0, 1240.00, 1),
(272, 11, 'Christian', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 860.00, 1),
(273, 11, 'Matheus Henrique', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 860.00, 1),
(274, 11, 'Wanderson', 'ATA', 80, 'RESERVA', 85, 78, 72, 0, 1240.00, 1),
(275, 11, 'Arthur Gomes', 'ATA', 77, 'RESERVA', 82, 75, 69, 0, 720.00, 1),
(276, 11, 'Rafael Elias', 'ATA', 74, 'RESERVA', 79, 72, 66, 0, 410.00, 1),
(277, 12, 'Gabriel Delfim', 'GOL', 72, 'RESERVA', 64, 70, 64, 77, 290.00, 1),
(278, 12, 'Vitor Hugo', 'ZAG', 74, 'RESERVA', 66, 72, 79, 0, 410.00, 1),
(279, 12, 'Ruan Tressoldi', 'ZAG', 77, 'RESERVA', 69, 75, 82, 0, 720.00, 1),
(280, 12, 'Rômulo', 'ZAG', 72, 'RESERVA', 64, 70, 77, 0, 290.00, 1),
(281, 12, 'Natanael', 'LAT', 75, 'RESERVA', 67, 78, 80, 0, 500.00, 1),
(282, 12, 'Mariano', 'LAT', 74, 'RESERVA', 66, 77, 79, 0, 410.00, 1),
(283, 12, 'Bernard', 'MEI', 79, 'RESERVA', 79, 82, 71, 0, 1030.00, 1),
(284, 12, 'Battaglia', 'MEI', 78, 'RESERVA', 78, 81, 70, 0, 860.00, 1),
(285, 12, 'Gabriel Menino', 'MEI', 77, 'RESERVA', 77, 80, 69, 0, 720.00, 1),
(286, 12, 'Cuello', 'ATA', 80, 'RESERVA', 85, 78, 72, 0, 1240.00, 1),
(287, 12, 'Rony', 'ATA', 80, 'RESERVA', 85, 78, 72, 0, 1240.00, 1),
(288, 12, 'Reinier', 'ATA', 77, 'RESERVA', 82, 75, 69, 0, 720.00, 1);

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
(2, 'AB0903EE', 1, 'iniciada', 2, '2026-12-08 15:48:47', '2026-12-08 12:49:01', NULL);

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
(4, 2, 2, '2026-12-08 15:48:57');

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
(5, 6, 1, 2026, 'FINALIZADA'),
(6, 6, 2, 2027, 'FINALIZADA'),
(7, 6, -2, 2027, 'FINALIZADA'),
(8, 6, 3, 2028, 'EM_ANDAMENTO');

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
(3, 'sandes', 'sandes@s.com', '$2y$10$refU1zGRA69RSf0QkNeMA.9AbU0EPqkwhITQrsbKs.ulW8DrDvUQq', '2026-12-11 00:28:58'),
(4, 'gabrielsandes', 'gabriels@s.com', '$2y$10$7Uu9jEHZeRckdNAV4mxWn.C4DgPzutiREmIj5gLyKDEYd2j8WgvHq', '2026-12-11 01:12:26');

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
-- Índices de tabela `diretoria_clube`
--
ALTER TABLE `diretoria_clube`
  ADD PRIMARY KEY (`carreira_id`);

--
-- Índices de tabela `diretoria_msgs`
--
ALTER TABLE `diretoria_msgs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_msg` (`carreira_id`,`ref`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=932;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `copa_confrontos`
--
ALTER TABLE `copa_confrontos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT de tabela `copa_participantes`
--
ALTER TABLE `copa_participantes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT de tabela `diretoria_msgs`
--
ALTER TABLE `diretoria_msgs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT de tabela `elenco`
--
ALTER TABLE `elenco`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=220;

--
-- AUTO_INCREMENT de tabela `equipes`
--
ALTER TABLE `equipes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `escalacao_jogadores`
--
ALTER TABLE `escalacao_jogadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `escalacoes`
--
ALTER TABLE `escalacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `formacoes`
--
ALTER TABLE `formacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `jogadores`
--
ALTER TABLE `jogadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=289;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `salas_online_configuracoes`
--
ALTER TABLE `salas_online_configuracoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `salas_online_jogadores`
--
ALTER TABLE `salas_online_jogadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `temporadas`
--
ALTER TABLE `temporadas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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
