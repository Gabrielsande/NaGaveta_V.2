<?php
function tecTabela(PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS tecnico_titulos (
        id INT AUTO_INCREMENT PRIMARY KEY, usuario_id INT NOT NULL,
        tipo ENUM('LIGA','COPA') NOT NULL, clube_id INT NOT NULL, ano INT NOT NULL,
        criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY u (usuario_id, tipo, clube_id, ano)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS tecnico_recusas (
        id INT AUTO_INCREMENT PRIMARY KEY, usuario_id INT NOT NULL, clube_id INT NOT NULL, bloco VARCHAR(40) NOT NULL,
        UNIQUE KEY u (usuario_id, clube_id, bloco)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}
function tecCarreira(PDO $pdo, int $uid): ?array {
    $s = $pdo->prepare("SELECT c.id AS carreira_id, c.clube_id, c.equipe_id, cl.nome AS clube, cl.sigla,
            t.id AS temporada_id, t.numero, t.ano
        FROM carreiras c INNER JOIN clubes cl ON cl.id = c.clube_id
        LEFT JOIN temporadas t ON t.carreira_id = c.id AND t.numero > 0
        WHERE c.usuario_id = ? AND c.status = 'ATIVA' ORDER BY c.id DESC, t.numero DESC LIMIT 1");
    $s->execute([$uid]);
    $r = $s->fetch();
    return $r ?: null;
}
