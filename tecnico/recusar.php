<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('POST');
$uid = exigirLogin();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/tecnico.php';
$d = lerEntrada();
$clube = filter_var($d['clube_id'] ?? null, FILTER_VALIDATE_INT);
if (!$clube) erro('Clube inválido.');
tecTabela($pdo);
$c = tecCarreira($pdo, $uid);
if (!$c) erro('Nenhuma carreira encontrada.', 404);
$s = $pdo->prepare("SELECT COUNT(*) FROM calendario ca INNER JOIN temporadas t ON t.id = ca.temporada_id
    WHERE t.carreira_id = ? AND ca.status = 'FINALIZADA' AND (ca.clube_casa_id = ? OR ca.clube_fora_id = ?)");
$s->execute([$c['carreira_id'], $c['clube_id'], $c['clube_id']]);
$bloco = $c['carreira_id'] . '-' . (int) $c['numero'] . '-' . intdiv((int) $s->fetchColumn(), 8);
$pdo->prepare("INSERT IGNORE INTO tecnico_recusas (usuario_id, clube_id, bloco) VALUES (?,?,?)")->execute([$uid, $clube, $bloco]);
responder(['sucesso' => true]);
