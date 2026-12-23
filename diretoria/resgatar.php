<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('POST');
$usuarioId = exigirLogin();
$dados = lerEntrada();
$id = $dados['id'] ?? 'todos';
$id = ($id === 'todos') ? 'todos' : filter_var($id, FILTER_VALIDATE_INT);
if ($id === false || $id === null || ($id !== 'todos' && $id <= 0)) erro('Objetivo inválido.');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/diretoria.php';

$resultado = dirTransacao($pdo, $usuarioId, function (array $c, array $d) use ($pdo, $id) {
    dirExigirAtiva($d);
    $sql = "SELECT id, titulo, recompensa FROM diretoria_objetivos
            WHERE carreira_id = ? AND temporada_id = ? AND estado = 'CONCLUIDO'" . ($id === 'todos' ? '' : ' AND id = ?') . ' FOR UPDATE';
    $s = $pdo->prepare($sql);
    $s->execute($id === 'todos' ? [$c['carreira_id'], $c['temporada_id']] : [$c['carreira_id'], $c['temporada_id'], $id]);
    $lista = $s->fetchAll();
    if (!$lista) throw new DirException('Não há bônus disponível para resgatar.');
    $total = 0.0;
    foreach ($lista as $o) {
        $pdo->prepare("UPDATE diretoria_objetivos SET estado = 'RESGATADO' WHERE id = ?")->execute([$o['id']]);
        dirCaixa($pdo, $c, 'Bônus: ' . $o['titulo'], (float) $o['recompensa']);
        $total += (float) $o['recompensa'];
    }
    dirSalvar($pdo, $c['carreira_id'], ['confianca' => (int) min(100, (int) $d['confianca'] + count($lista))]);
    return ['tipo' => 'bonus', 'valor' => $total, 'quantidade' => count($lista)];
});

$estado = dirEstadoCompleto($pdo, $usuarioId);
$estado['acao'] = $resultado;
responder($estado);
