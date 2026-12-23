<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('GET');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/admin.php';
exigirAdmin($pdo);
admTabelas($pdo);
$s = (string) ($_GET['s'] ?? '');
$all = fn(string $q, array $p = []) => (function () use ($pdo, $q, $p) { $x = $pdo->prepare($q); $x->execute($p); return $x->fetchAll(); })();
$one = fn(string $q) => (int) $pdo->query($q)->fetchColumn();
$dias = function (string $sql): array {
    global $pdo; $o = [];
    for ($i = 6; $i >= 0; $i--) $o[date('Y-m-d', strtotime("-$i day"))] = 0;
    foreach ($pdo->query($sql) as $r) $o[$r['d']] = (int) $r['c'];
    return $o;
};

if ($s === 'atividade') {
    $ev = [];
    foreach ($all("SELECT nome, criado_em q FROM usuarios ORDER BY id DESC LIMIT 15") as $r) $ev[] = ['cadastro', $r['nome'] . ' criou uma conta', $r['q']];
    foreach ($all("SELECT u.nome, cl.nome clube, c.criada_em q FROM carreiras c INNER JOIN usuarios u ON u.id = c.usuario_id INNER JOIN clubes cl ON cl.id = c.clube_id ORDER BY c.id DESC LIMIT 15") as $r) $ev[] = ['carreira', $r['nome'] . ' iniciou carreira no ' . $r['clube'], $r['q']];
    foreach ($all("SELECT u.nome, cl.nome clube, t.tipo, t.ano, t.criado_em q FROM tecnico_titulos t INNER JOIN usuarios u ON u.id = t.usuario_id INNER JOIN clubes cl ON cl.id = t.clube_id ORDER BY t.id DESC LIMIT 15") as $r)
        $ev[] = ['titulo', $r['nome'] . ' conquistou ' . ($r['tipo'] === 'LIGA' ? 'o Brasileirão' : 'a Copa do Brasil') . ' ' . $r['ano'] . ' com o ' . $r['clube'], $r['q']];
    foreach ($all("SELECT tipo, texto, criado_em q FROM admin_log ORDER BY id DESC LIMIT 15") as $r) $ev[] = [$r['tipo'], $r['texto'], $r['q']];
    usort($ev, fn($a, $b) => strcmp($b[2], $a[2]));
    $ev = array_map(fn($e) => ['tipo' => $e[0], 'texto' => $e[1], 'quando' => $e[2]], array_slice($ev, 0, 25));
    $top = $all("SELECT u.nome, COUNT(*) n FROM tecnico_titulos t INNER JOIN usuarios u ON u.id = t.usuario_id GROUP BY t.usuario_id ORDER BY n DESC LIMIT 1")[0] ?? null;
    $cl = $all("SELECT cl.nome, COUNT(*) n FROM carreiras c INNER JOIN clubes cl ON cl.id = c.clube_id GROUP BY c.clube_id ORDER BY n DESC LIMIT 1")[0] ?? null;
    $jg = $all("SELECT j.nome, j.forca, cl.nome clube FROM jogadores j INNER JOIN clubes cl ON cl.id = j.clube_id WHERE j.ativo = 1 ORDER BY j.forca DESC LIMIT 1")[0] ?? null;
    responder(['sucesso' => true, 'eventos' => $ev, 'destaques' => ['tecnico' => $top, 'clube' => $cl, 'jogador' => $jg]]);
}
if ($s === 'eng') {
    responder(['sucesso' => true,
        'acessos' => $dias("SELECT DATE(criado_em) d, COUNT(*) c FROM acessos WHERE criado_em >= CURDATE() - INTERVAL 6 DAY GROUP BY d"),
        'hoje' => $one("SELECT COUNT(*) FROM acessos WHERE DATE(criado_em) = CURDATE()"),
        'unicos_hoje' => $one("SELECT COUNT(DISTINCT usuario_id) FROM acessos WHERE DATE(criado_em) = CURDATE()"),
        'unicos7' => $one("SELECT COUNT(DISTINCT usuario_id) FROM acessos WHERE criado_em >= NOW() - INTERVAL 7 DAY"),
        'total7' => $one("SELECT COUNT(*) FROM acessos WHERE criado_em >= NOW() - INTERVAL 7 DAY"),
        'top' => $all("SELECT u.nome, COUNT(*) n, MAX(a.criado_em) ultimo FROM acessos a INNER JOIN usuarios u ON u.id = a.usuario_id GROUP BY a.usuario_id ORDER BY n DESC LIMIT 8")]);
}
if ($s === 'car') {
    responder(['sucesso' => true,
        'totais' => ['clubes' => $one("SELECT COUNT(*) FROM clubes"), 'temporadas' => $one("SELECT COUNT(*) FROM temporadas WHERE numero > 0 AND status = 'EM_ANDAMENTO'"),
            'liga' => $one("SELECT COUNT(*) FROM tecnico_titulos WHERE tipo = 'LIGA'"), 'copa' => $one("SELECT COUNT(*) FROM tecnico_titulos WHERE tipo = 'COPA'")],
        'ranking' => $all("SELECT u.nome, COUNT(*) n FROM tecnico_titulos t INNER JOIN usuarios u ON u.id = t.usuario_id GROUP BY t.usuario_id ORDER BY n DESC LIMIT 10"),
        'clubes' => $all("SELECT cl.id, cl.nome, cl.sigla, (SELECT COUNT(*) FROM jogadores j WHERE j.clube_id = cl.id AND j.ativo = 1) jogadores,
            (SELECT COUNT(*) FROM carreiras c WHERE c.clube_id = cl.id AND c.status = 'ATIVA') ativas FROM clubes cl ORDER BY cl.nome"),
        'competicoes' => $all("SELECT t.id, t.numero, t.ano, t.status, u.nome usuario, cp.id copa_id, cp.status copa_status, camp.nome campeao
            FROM temporadas t INNER JOIN carreiras c ON c.id = t.carreira_id INNER JOIN usuarios u ON u.id = c.usuario_id
            LEFT JOIN copas cp ON cp.temporada_id = t.id LEFT JOIN clubes camp ON camp.id = cp.campeao_id WHERE t.numero > 0 ORDER BY t.id DESC LIMIT 30")]);
}
if ($s === 'jogadores') {
    $q = '%' . addcslashes(trim((string) ($_GET['q'] ?? '')), '%_\\') . '%';
    responder(['sucesso' => true, 'jogadores' => $all("SELECT j.id, j.nome, j.posicao, j.forca, j.preco_base, j.ativo, cl.nome clube FROM jogadores j INNER JOIN clubes cl ON cl.id = j.clube_id WHERE j.nome LIKE ? OR cl.nome LIKE ? ORDER BY j.forca DESC LIMIT 30", [$q, $q])]);
}
if ($s === 'adm') {
    $t0 = microtime(true); $dbOk = true; $ver = '';
    try { $ver = (string) $pdo->query("SELECT VERSION()")->fetchColumn(); } catch (Throwable $e) { $dbOk = false; }
    $ms = round((microtime(true) - $t0) * 1000, 1);
    $mb = round($one("SELECT COALESCE(SUM(data_length + index_length), 0) FROM information_schema.tables WHERE table_schema = DATABASE()") / 1048576, 1);
    $raiz = realpath(__DIR__ . '/..'); $ult = 0;
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($raiz, FilesystemIterator::SKIP_DOTS)) as $f) {
        if (preg_match('/\.(php|js|css)$/', $f->getFilename())) $ult = max($ult, $f->getMTime());
    }
    $log = ini_get('error_log'); $erros = [];
    if ($log && is_readable($log)) $erros = array_slice(array_filter(array_map('trim', file($log, FILE_IGNORE_NEW_LINES) ?: [])), -8);
    $tot = @disk_total_space($raiz) ?: 0; $livre = @disk_free_space($raiz) ?: 0;
    responder(['sucesso' => true,
        'sistema' => ['db_ok' => $dbOk, 'db_ms' => $ms, 'db_versao' => $ver, 'db_mb' => $mb, 'php' => PHP_VERSION, 'servidor' => $_SERVER['SERVER_SOFTWARE'] ?? 'n/d',
            'atualizado' => $ult ? date('Y-m-d H:i:s', $ult) : null, 'disco_total_gb' => round($tot / 1073741824, 1), 'disco_usado_gb' => round(($tot - $livre) / 1073741824, 1),
            'erros' => array_values($erros), 'log' => $log ?: null],
        'manutencao' => is_file(__DIR__ . '/../manutencao.flag'),
        'avisos' => $all("SELECT id, titulo, texto, ativo, criado_em FROM avisos ORDER BY id DESC LIMIT 10"),
        'historico' => $all("SELECT tipo, texto, criado_em quando FROM admin_log ORDER BY id DESC LIMIT 25")]);
}
erro('Seção inválida.');
