-- Migração: novas formações + estilo de jogo do time (Modo Carreira)
-- Rode uma vez no banco `jogo_futebol` (phpMyAdmin > SQL).

ALTER TABLE `escalacoes`
  ADD COLUMN `estilo` ENUM('EQUILIBRADO','OFENSIVO','DEFENSIVO','TOQUE_DE_BOLA','PELAS_LATERAIS','CONTRA_ATAQUE','RETRANCA','PRESSAO_TOTAL') NOT NULL DEFAULT 'EQUILIBRADO' AFTER `modo`;

INSERT INTO `formacoes` (`id`, `nome`, `goleiros`, `defensores`, `meio_campistas`, `atacantes`) VALUES
(5, '3-4-3', 1, 3, 4, 3),
(6, '5-3-2', 1, 5, 3, 2),
(7, '5-4-1', 1, 5, 4, 1),
(8, '4-2-4', 1, 4, 2, 4),
(9, '5-2-3', 1, 5, 2, 3);
