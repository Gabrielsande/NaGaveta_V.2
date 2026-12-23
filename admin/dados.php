<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('GET');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/admin.php';
exigirAdmin($pdo);

$n = fn(string $q) => (int) $pdo->query($q)->fetchColumn();
$tot = [
    'usuarios' => $n("SELECT COUNT(*) FROM usuarios"),
    'novos7' => $n("SELECT COUNT(*) FROM usuarios WHERE criado_em >= NOW() - INTERVAL 7 DAY"),
    'carreiras_ativas' => $n("SELECT COUNT(*) FROM carreiras WHERE status = 'ATIVA'"),
    'jogadores_ativos' => $n("SELECT COUNT(DISTINCT usuario_id) FROM carreiras WHERE status = 'ATIVA'"),
    'partidas' => $n("SELECT COUNT(*) FROM calendario WHERE status = 'FINALIZADA'"),
    'titulos' => 0,
];
try { $tot['titulos'] = $n("SELECT COUNT(*) FROM tecnico_titulos"); } catch (Throwable $e) {}

$dias = [];
for ($i = 6; $i >= 0; $i--) $dias[date('Y-m-d', strtotime("-$i day"))] = 0;
foreach ($pdo->query("SELECT DATE(criado_em) d, COUNT(*) c FROM usuarios WHERE criado_em >= CURDATE() - INTERVAL 6 DAY GROUP BY d") as $r) $dias[$r['d']] = (int) $r['c'];

$q = trim((string) ($_GET['q'] ?? ''));
$like = '%' . addcslashes($q, '%_\\') . '%';
$s = $pdo->prepare("SELECT u.id, u.nome, u.email, u.criado_em,
    (SELECT COUNT(*) FROM carreiras c WHERE c.usuario_id = u.id) AS carreiras,
    (SELECT cl.nome FROM carreiras c INNER JOIN clubes cl ON cl.id = c.clube_id WHERE c.usuario_id = u.id AND c.status = 'ATIVA' ORDER BY c.id DESC LIMIT 1) AS clube
    FROM usuarios u WHERE (? = '' OR u.nome LIKE ? OR u.email LIKE ?) ORDER BY u.id DESC LIMIT 100");
$s->execute([$q, $like, $like]);
$us = $s->fetchAll();
foreach ($us as &$u) { $u['id'] = (int) $u['id']; $u['carreiras'] = (int) $u['carreiras']; $u['admin'] = strtolower($u['email']) === ADMIN_EMAIL; }
responder(['sucesso' => true, 'totais' => $tot, 'cadastros' => $dias, 'usuarios' => $us]);
