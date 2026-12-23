CREATE TABLE IF NOT EXISTS `tecnico_titulos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `usuario_id` INT NOT NULL,
  `tipo` ENUM('LIGA','COPA') NOT NULL,
  `clube_id` INT NOT NULL,
  `ano` INT NOT NULL,
  `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `u` (`usuario_id`,`tipo`,`clube_id`,`ano`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tecnico_recusas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `usuario_id` INT NOT NULL,
  `clube_id` INT NOT NULL,
  `bloco` VARCHAR(40) NOT NULL,
  UNIQUE KEY `u` (`usuario_id`,`clube_id`,`bloco`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
