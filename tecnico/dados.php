<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('GET');
$uid = exigirLogin();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/tecnico.php';
tecTabela($pdo);
$c = tecCarreira($pdo, $uid);
if (!$c) erro('Nenhuma carreira encontrada.', 404);
$cid = (int) $c['carreira_id']; $meu = (int) $c['clube_id'];

$s = $pdo->prepare("SELECT nome FROM usuarios WHERE id = ?"); $s->execute([$uid]);
$nome = (string) $s->fetchColumn();

// campanha no clube atual (ignora jogos anteriores à chegada, quando a diretoria os marcou como ocultos)
$q = "SELECT ca.clube_casa_id a, ca.gols_casa gc, ca.gols_fora gf FROM calendario ca
      INNER JOIN temporadas t ON t.id = ca.temporada_id
      WHERE t.carreira_id = ? AND ca.status = 'FINALIZADA' AND (ca.clube_casa_id = ? OR ca.clube_fora_id = ?)";
try {
    $s = $pdo->prepare($q . " AND NOT EXISTS (SELECT 1 FROM diretoria_msgs m WHERE m.carreira_id = ? AND m.ref = CONCAT('jogo:', ca.id) AND m.titulo = '')");
    $s->execute([$cid, $meu, $meu, $cid]);
} catch (Throwable $e) { $s = $pdo->prepare($q); $s->execute([$cid, $meu, $meu]); }
$j = $v = $e = $dd = $gp = $gc2 = 0;
foreach ($s->fetchAll() as $p) {
    $casa = (int) $p['a'] === $meu; $pro = (int) ($casa ? $p['gc'] : $p['gf']); $con = (int) ($casa ? $p['gf'] : $p['gc']);
    $j++; $gp += $pro; $gc2 += $con;
    if ($pro > $con) $v++; elseif ($pro == $con) $e++; else $dd++;
}
$apr = $j ? round(($v * 3 + $e) / ($j * 3) * 100) : 0;

$s = $pdo->prepare("SELECT t.tipo, t.ano, cl.nome clube, cl.sigla FROM tecnico_titulos t INNER JOIN clubes cl ON cl.id = t.clube_id WHERE t.usuario_id = ? ORDER BY t.ano DESC, t.id DESC");
$s->execute([$uid]);
$titulos = $s->fetchAll();

$s = $pdo->prepare("SELECT COUNT(*) FROM temporadas WHERE carreira_id = ? AND numero > 0"); $s->execute([$cid]);
$temps = (int) $s->fetchColumn();
$s = $pdo->prepare("SELECT COUNT(DISTINCT clube_id) FROM carreiras WHERE usuario_id = ?"); $s->execute([$uid]);
$clubes = (int) $s->fetchColumn();

$conf = 60;
try { $s = $pdo->prepare("SELECT confianca FROM diretoria_clube WHERE carreira_id = ?"); $s->execute([$cid]); $x = $s->fetchColumn(); if ($x !== false) $conf = (int) $x; } catch (Throwable $ex) {}

$score = $j ? max(0, min(100, (int) round($apr * 0.6 + count($titulos) * 12 + ($conf - 50) * 0.3))) : 0;
$rep = $score < 25 ? 'Iniciante' : ($score < 45 ? 'Promissor' : ($score < 65 ? 'Respeitado' : ($score < 85 ? 'Consagrado' : 'Lenda')));

// propostas: dependem da reputação e mudam a cada 8 jogos; clubes ordenados pela força média do elenco
$forca = $pdo->query("SELECT cl.id, cl.nome, cl.sigla, COALESCE(AVG(j.forca), 60) f FROM clubes cl LEFT JOIN jogadores j ON j.clube_id = cl.id AND j.ativo = 1 GROUP BY cl.id ORDER BY f DESC")->fetchAll();
$rank = []; foreach ($forca as $i => $x) $rank[(int) $x['id']] = $i + 1;
$outros = array_values(array_filter($forca, fn($x) => (int) $x['id'] !== $meu));
$n = $j < 3 ? 0 : ($score >= 65 ? 3 : ($score >= 45 ? 2 : 1));
$pool = $score >= 65 ? array_slice($outros, 0, 6) : ($score < 45 ? array_slice($outros, -6) : $outros);
$bloco = $cid . '-' . (int) $c['numero'] . '-' . intdiv($j, 8);
mt_srand($cid * 100 + (int) $c['numero'] * 10 + intdiv($j, 8));
shuffle($pool);
$ofertas = [];
foreach (array_slice($pool, 0, $n) as $x) {
    $r = $rank[(int) $x['id']]; $tot = count($forca);
    $obj = $r <= 3 ? 'Brigar pelo título' : ($r <= intdiv($tot, 2) ? 'Classificar para a Libertadores' : 'Fugir do rebaixamento');
    $ofertas[] = ['clube_id' => (int) $x['id'], 'clube' => $x['nome'], 'sigla' => $x['sigla'], 'forca' => (int) round($x['f']),
        'posicao_forca' => $r, 'bloco' => $bloco, 'objetivo' => $obj, 'contrato' => mt_rand(1, 3)];
}
mt_srand();
$s = $pdo->prepare("SELECT clube_id FROM tecnico_recusas WHERE usuario_id = ? AND bloco = ?"); $s->execute([$uid, $bloco]);
$rec = array_map('intval', $s->fetchAll(PDO::FETCH_COLUMN));
$ofertas = array_values(array_filter($ofertas, fn($o) => !in_array($o['clube_id'], $rec, true)));

responder(['sucesso' => true, 'tecnico' => [
    'nome' => $nome, 'clube' => $c['clube'], 'sigla' => $c['sigla'], 'reputacao' => $rep, 'score' => $score,
    'jogos' => $j, 'vitorias' => $v, 'empates' => $e, 'derrotas' => $dd, 'gols_pro' => $gp, 'gols_contra' => $gc2,
    'aproveitamento' => (int) $apr, 'temporadas' => $temps, 'clubes' => $clubes, 'confianca' => $conf,
], 'titulos' => $titulos, 'ofertas' => $ofertas]);
