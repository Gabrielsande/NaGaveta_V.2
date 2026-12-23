CREATE TABLE IF NOT EXISTS `escalacao_banco` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `escalacao_id` INT NOT NULL,
  `jogador_id` INT NOT NULL,
  `ordem` INT NOT NULL DEFAULT 0,
  KEY `escalacao_id` (`escalacao_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
