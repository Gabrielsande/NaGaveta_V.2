<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('GET');
$usuarioId = exigirLogin();
require_once __DIR__ . '/../db.php';

$stmt = $pdo->prepare("
    SELECT c.id AS carreira_id, c.nome_save, e.id AS equipe_id, e.nome AS equipe, e.saldo,
           c.clube_id, cl.nome AS clube, cl.sigla,
           t.id AS temporada_id, t.numero, t.ano
    FROM carreiras c
    INNER JOIN equipes e ON e.id = c.equipe_id
    INNER JOIN clubes cl ON cl.id = c.clube_id
    LEFT JOIN temporadas t ON t.carreira_id = c.id
    WHERE c.usuario_id = ? AND c.status = 'ATIVA'
    ORDER BY c.id DESC, t.numero DESC
    LIMIT 1
");
$stmt->execute([$usuarioId]);
$c = $stmt->fetch();
if (!$c) erro('Nenhuma carreira encontrada.', 404);
foreach (['carreira_id','equipe_id','clube_id','temporada_id','numero','ano'] as $k) {
    if ($c[$k] !== null) $c[$k] = (int) $c[$k];
}
$c['saldo'] = (float) $c['saldo'];
responder(['sucesso' => true, 'carreira' => $c]);
