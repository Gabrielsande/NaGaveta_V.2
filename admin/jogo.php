<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('POST');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/admin.php';
exigirAdmin($pdo);
admTabelas($pdo);
$d = lerEntrada(); $a = (string) ($d['acao'] ?? '');
$txt = fn($k, $max) => mb_substr(trim((string) ($d[$k] ?? '')), 0, $max);
$int = fn($k) => filter_var($d[$k] ?? null, FILTER_VALIDATE_INT);
$ok = function (string $msg, string $log) use ($pdo) { admLog($pdo, 'admin', $log); responder(['sucesso' => true, 'mensagem' => $msg]); };

if ($a === 'clube_criar' || $a === 'clube_editar') {
    $n = $txt('nome', 100); $sg = strtoupper($txt('sigla', 10));
    if ($n === '' || $sg === '') erro('Informe nome e sigla.');
    if ($a === 'clube_criar') { $pdo->prepare("INSERT INTO clubes (nome, sigla) VALUES (?,?)")->execute([$n, $sg]); $ok('Clube criado.', "Criou o clube $n ($sg)"); }
    $id = $int('id'); if (!$id) erro('Clube inválido.');
    $pdo->prepare("UPDATE clubes SET nome = ?, sigla = ? WHERE id = ?")->execute([$n, $sg, $id]); $ok('Clube atualizado.', "Editou o clube #$id: $n ($sg)");
}
if ($a === 'jogador_editar') {
    $id = $int('id'); $f = $int('forca'); $p = (float) ($d['preco_base'] ?? -1);
    if (!$id || !$f || $f < 1 || $f > 99 || $p < 0) erro('Dados inválidos (força 1–99, preço ≥ 0).');
    $pdo->prepare("UPDATE jogadores SET forca = ?, preco_base = ?, ativo = ? WHERE id = ?")->execute([$f, $p, empty($d['ativo']) ? 0 : 1, $id]);
    $ok('Jogador atualizado.', "Editou o jogador #$id (força $f, preço $p)");
}
if ($a === 'temporada_status' || $a === 'copa_status') {
    $id = $int('id'); $st = (string) ($d['status'] ?? '');
    if (!$id || !in_array($st, ['AGUARDANDO', 'EM_ANDAMENTO', 'FINALIZADA'], true)) erro('Dados inválidos.');
    $tb = $a === 'copa_status' ? 'copas' : 'temporadas';
    $pdo->prepare("UPDATE $tb SET status = ? WHERE id = ?")->execute([$st, $id]);
    $ok('Status atualizado.', ($tb === 'copas' ? 'Copa' : 'Temporada') . " #$id alterada para $st");
}
if ($a === 'aviso_publicar') {
    $t = $txt('titulo', 120); $x = $txt('texto', 1000);
    if ($t === '' || $x === '') erro('Informe título e texto.');
    $pdo->prepare("UPDATE avisos SET ativo = 0")->execute();
    $pdo->prepare("INSERT INTO avisos (titulo, texto) VALUES (?,?)")->execute([$t, $x]); $ok('Aviso publicado para todos os jogadores.', "Publicou o aviso \"$t\"");
}
if ($a === 'aviso_remover') {
    $id = $int('id'); if (!$id) erro('Aviso inválido.');
    $pdo->prepare("UPDATE avisos SET ativo = 0 WHERE id = ?")->execute([$id]); $ok('Aviso removido.', "Removeu o aviso #$id");
}
if ($a === 'manutencao') {
    $_SESSION['usuario_email'] = ADMIN_EMAIL;
    $f = __DIR__ . '/../manutencao.flag'; $on = !empty($d['ligar']);
    if ($on) { if (@file_put_contents($f, date('c')) === false) erro('Sem permissão para gravar o arquivo manutencao.flag na pasta do projeto.', 500); }
    elseif (is_file($f)) @unlink($f);
    $ok($on ? 'Modo manutenção ATIVADO.' : 'Modo manutenção desativado.', $on ? 'Ativou o modo manutenção' : 'Desativou o modo manutenção');
}
erro('Ação inválida.');
