ALTER TABLE `jogadores`
  ADD COLUMN `idade` int(11) NOT NULL DEFAULT 25,
  ADD COLUMN `pais` varchar(40) NOT NULL DEFAULT 'Brasil';
UPDATE `jogadores` SET `idade` = 18 + FLOOR(RAND() * 17);
