-- Tabelas da DIRETORIA. OPCIONAL: o jogo já cria estas tabelas sozinho no primeiro acesso à tela Diretoria.
/*M!999999\- enable the sandbox mode */ 
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `diretoria` (
  `carreira_id` int(11) NOT NULL,
  `confianca` int(11) NOT NULL DEFAULT 65,
  `torcida` int(11) NOT NULL DEFAULT 60,
  `estrutura` int(11) NOT NULL DEFAULT 1,
  `status` enum('ATIVA','DEMITIDO','DEMISSAO_PEDIDA') NOT NULL DEFAULT 'ATIVA',
  `jogos_avaliados` int(11) NOT NULL DEFAULT 0,
  `ultimato_ate` int(11) DEFAULT NULL,
  `meta_posicao` int(11) NOT NULL DEFAULT 4,
  `copa_marco` varchar(30) DEFAULT NULL,
  `promessa` text DEFAULT NULL,
  `cd` text DEFAULT NULL,
  `motivo_saida` varchar(255) DEFAULT NULL,
  `criada_em` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`carreira_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `diretoria_objetivos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `carreira_id` int(11) NOT NULL,
  `temporada_id` int(11) NOT NULL,
  `codigo` varchar(20) NOT NULL,
  `titulo` varchar(140) NOT NULL,
  `meta` int(11) NOT NULL DEFAULT 0,
  `recompensa` decimal(10,2) NOT NULL DEFAULT 0.00,
  `estado` enum('ABERTO','CONCLUIDO','FALHOU','RESGATADO') NOT NULL DEFAULT 'ABERTO',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_obj` (`carreira_id`,`temporada_id`,`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `diretoria_mensagens` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `carreira_id` int(11) NOT NULL,
  `remetente` varchar(20) NOT NULL,
  `titulo` varchar(140) NOT NULL,
  `texto` text NOT NULL,
  `tom` enum('bom','neutro','ruim') NOT NULL DEFAULT 'neutro',
  `lida` tinyint(1) NOT NULL DEFAULT 0,
  `criada_em` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_car` (`carreira_id`,`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `diretoria_financas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `carreira_id` int(11) NOT NULL,
  `descricao` varchar(160) NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `criada_em` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_car` (`carreira_id`,`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
