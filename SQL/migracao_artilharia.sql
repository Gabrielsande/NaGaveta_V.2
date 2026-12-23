-- Gols e assistências por jogador (artilheiros e assistentes do Brasileirão).
-- Opcional: o sistema cria esta tabela sozinho na primeira partida/consulta.
CREATE TABLE IF NOT EXISTS `partida_eventos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `calendario_id` int(11) NOT NULL,
  `temporada_id` int(11) NOT NULL,
  `clube_id` int(11) NOT NULL,
  `jogador_id` int(11) NOT NULL,
  `tipo` enum('GOL','ASSISTENCIA') NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_partida` (`calendario_id`),
  KEY `idx_ranking` (`temporada_id`,`tipo`,`jogador_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
