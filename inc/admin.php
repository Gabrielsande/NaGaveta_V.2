<?php
const ADMIN_EMAIL = 'adminnagaveta@admin.com';
function exigirAdmin(PDO $pdo): int {
    $id = exigirLogin();
    $s = $pdo->prepare("SELECT email FROM usuarios WHERE id = ?");
    $s->execute([$id]);
    if (strtolower((string) $s->fetchColumn()) !== ADMIN_EMAIL) erro('Acesso restrito ao administrador.', 403);
    return $id;
}

function admTabelas(PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS admin_log (id INT AUTO_INCREMENT PRIMARY KEY, tipo VARCHAR(20) NOT NULL, texto VARCHAR(255) NOT NULL, criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS avisos (id INT AUTO_INCREMENT PRIMARY KEY, titulo VARCHAR(120) NOT NULL, texto TEXT NOT NULL, ativo TINYINT(1) DEFAULT 1, criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS acessos (id INT AUTO_INCREMENT PRIMARY KEY, usuario_id INT NOT NULL, criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP, KEY (usuario_id), KEY (criado_em)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}
function admLog(PDO $pdo, string $tipo, string $texto): void {
    try { $pdo->prepare("INSERT INTO admin_log (tipo, texto) VALUES (?,?)")->execute([$tipo, mb_substr($texto, 0, 250)]); } catch (Throwable $e) {}
}
