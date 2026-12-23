<?php
// Conexão PDO com o MySQL (banco do projeto: jogo_futebol)
//
// Credenciais diferentes na sua máquina? Crie config/db.local.php (já está no .gitignore):
//   <?php return ['usuario' => 'root', 'senha' => 'minhasenha'];

$cfg = [
    'host'    => 'localhost',
    'banco'   => 'jogo_futebol',
    'usuario' => 'root',
    'senha'   => '',
];

if (is_file(__DIR__ . '/db.local.php')) {
    $cfg = array_merge($cfg, require __DIR__ . '/db.local.php');
}

try {
    $pdo = new PDO(
        "mysql:host={$cfg['host']};dbname={$cfg['banco']};charset=utf8mb4",
        $cfg['usuario'],
        $cfg['senha'],
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    error_log('[db] ' . $e->getMessage());
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['sucesso' => false, 'erro' => 'Erro de conexão com o banco de dados'], JSON_UNESCAPED_UNICODE);
    exit;
}