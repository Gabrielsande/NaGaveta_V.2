<?php
require_once __DIR__ . '/resposta.php';
exigirMetodo('GET');
exigirLogin();
require_once __DIR__ . '/db.php';
$a = null;
try { $a = $pdo->query("SELECT id, titulo, texto FROM avisos WHERE ativo = 1 ORDER BY id DESC LIMIT 1")->fetch() ?: null; } catch (Throwable $e) {}
responder(['sucesso' => true, 'aviso' => $a]);
