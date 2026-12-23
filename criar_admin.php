<?php
// Rode UMA vez no navegador (http://localhost/SEU_PROJETO/criar_admin.php) e depois APAGUE este arquivo.
require_once __DIR__ . '/resposta.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/inc/admin.php';
header('Content-Type: text/plain; charset=utf-8');
$s = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
$s->execute([ADMIN_EMAIL]);
if ($s->fetchColumn()) exit("A conta admin já existe. Apague este arquivo.");
$pdo->prepare("INSERT INTO usuarios (nome, email, senha_hash) VALUES (?,?,?)")
    ->execute(['Administrador', ADMIN_EMAIL, password_hash('123456', PASSWORD_DEFAULT)]);
echo "Conta criada: " . ADMIN_EMAIL . " / 123456\nAgora APAGUE o arquivo criar_admin.php.";
