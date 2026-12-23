-- Migração: 8 estilos de jogo (toque de bola, pelas laterais, contra-ataque, retranca, pressão total...)
-- Rode SOMENTE se você já tinha rodado a migracao_formacoes_estilo.sql antiga (com 3 estilos).
-- Quem ainda não rodou nenhuma migração deve rodar apenas a migracao_formacoes_estilo.sql.

ALTER TABLE `escalacoes`
  MODIFY COLUMN `estilo` ENUM('EQUILIBRADO','OFENSIVO','DEFENSIVO','TOQUE_DE_BOLA','PELAS_LATERAIS','CONTRA_ATAQUE','RETRANCA','PRESSAO_TOTAL') NOT NULL DEFAULT 'EQUILIBRADO';
