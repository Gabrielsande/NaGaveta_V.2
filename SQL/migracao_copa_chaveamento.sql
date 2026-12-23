-- Copa do Brasil: suporte a vagas diretas na primeira fase (formato de 12 participantes).
-- Para banco já existente, execute uma vez no phpMyAdmin. Em instalação nova
-- importando SQL/jogo_futebol.sql atualizado, esta coluna já estará criada.
SET @col_existe := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'copa_participantes'
    AND COLUMN_NAME = 'isento_primeira'
);
SET @sql := IF(@col_existe = 0,
  'ALTER TABLE copa_participantes ADD COLUMN isento_primeira TINYINT(1) NOT NULL DEFAULT 0 AFTER clube_id',
  'SELECT "Coluna isento_primeira já existe" AS aviso'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Se copa_confrontos.fase ainda não aceitar PRIMEIRA e OITAVAS, execute
-- também SQL/migracao_copa_32.sql antes de iniciar uma nova Copa.
