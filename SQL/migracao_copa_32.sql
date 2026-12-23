-- Copa do Brasil com 32 clubes (pode rodar de novo sem problema)
-- 1) copas antigas: quartas/semi/final passam a ser as rodadas 3, 4 e 5
UPDATE calendario ca INNER JOIN temporadas t ON t.id = ca.temporada_id
SET ca.rodada = ca.rodada + 2
WHERE t.numero < 0 AND t.numero > -1000
  AND (SELECT COLUMN_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE()
       AND TABLE_NAME = 'copa_confrontos' AND COLUMN_NAME = 'fase') NOT LIKE '%PRIMEIRA%';
-- 2) novas fases
ALTER TABLE copa_confrontos MODIFY fase ENUM('PRIMEIRA','OITAVAS','QUARTAS','SEMIFINAL','FINAL') NOT NULL;
