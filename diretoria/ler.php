<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('POST');
$usuarioId = exigirLogin();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/diretoria.php';

dirTabelas($pdo);
$c = dirContexto($pdo, $usuarioId);
if (!$c) erro('Nenhuma carreira encontrada.', 404);
$pdo->prepare("UPDATE diretoria_mensagens SET lida = 1 WHERE carreira_id = ? AND lida = 0")->execute([$c['carreira_id']]);
responder(['sucesso' => true]);
