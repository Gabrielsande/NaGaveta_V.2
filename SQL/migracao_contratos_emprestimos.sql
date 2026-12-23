-- Contratos e empréstimos do elenco (rode uma vez no banco jogo_futebol)
ALTER TABLE `elenco` ADD COLUMN `contrato_ate` int(11) DEFAULT NULL;

CREATE TABLE IF NOT EXISTS `emprestimos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `equipe_id` int(11) NOT NULL,
  `jogador_id` int(11) NOT NULL,
  `elenco_id` int(11) NOT NULL,
  `clube_destino_id` int(11) NOT NULL,
  `ate_temporada` int(11) NOT NULL,
  `valor` decimal(10,2) NOT NULL DEFAULT 0.00,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_emprestimo` (`equipe_id`,`jogador_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
