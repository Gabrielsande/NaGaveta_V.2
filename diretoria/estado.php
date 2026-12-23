<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('GET');
$usuarioId = exigirLogin();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/diretoria.php';

responder(dirEstadoCompleto($pdo, $usuarioId));
