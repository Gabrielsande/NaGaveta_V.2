
<?php

require_once __DIR__ . '/resposta.php';

exigirMetodo('GET');

$usuarioId = exigirLogin();

$temporadaId = filter_var(
    $_GET['temporada_id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$temporadaId || $temporadaId <= 0) {
    erro('ID da temporada inválido.', 400);
}

require_once __DIR__ . '/db.php';

// Verifica se a temporada pertence ao usuário.
$sql = "
    SELECT t.id, t.numero, t.ano, c.id AS carreira_id, c.clube_id
    FROM temporadas t
    INNER JOIN carreiras c ON c.id = t.carreira_id
    WHERE t.id = ?
      AND c.usuario_id = ?
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$temporadaId, $usuarioId]);

$temporada = $stmt->fetch();

if (!$temporada) {
    erro('Temporada não encontrada.', 404);
}

require_once __DIR__ . '/inc/divisao.php';
garantirTabelaDivisoes($pdo);
$divs = divisoesClubes($pdo, (int) $temporada['carreira_id'], (int) $temporada['numero']);
$minha = $divs[(int) $temporada['clube_id']];
unset($temporada['carreira_id'], $temporada['clube_id']);

// ?outra=1: tabela da outra divisão. Os placares são gerados com semente fixa,
// então não mudam ao recarregar, e avançam junto com as rodadas do seu campeonato.
if (!empty($_GET['outra'])) {
    $s = $pdo->prepare("SELECT MAX(rodada) total, MAX(CASE WHEN status = 'FINALIZADA' THEN rodada ELSE 0 END) feitas
        FROM calendario WHERE temporada_id = ?");
    $s->execute([$temporadaId]);
    $r = $s->fetch();

    $info = [];
    foreach ($pdo->query("SELECT id, nome, sigla FROM clubes ORDER BY id")->fetchAll() as $c) {
        if ($divs[$c['id']] !== $minha) $info[(int) $c['id']] = $c;
    }
    $n = count($info);
    if ($n < 2 || $n % 2) erro('A outra divisão não está cadastrada.', 409);

    $partidas = array_map(fn($p) => $p + [
        'clube_casa' => $info[$p['clube_casa_id']]['nome'], 'clube_fora' => $info[$p['clube_fora_id']]['nome'],
        'status' => $p['gols_casa'] !== null ? 'FINALIZADA' : 'AGENDADA',
    ], ligaSimulada($pdo, $temporadaId, array_keys($info), (int) $r['feitas'] / max(1, (int) $r['total'])));
    responder(['sucesso' => true, 'partidas' => $partidas,
        'ranking' => array_values(array_map(fn($c) => ['clube_id' => (int) $c['id'], 'clube' => $c['nome'], 'sigla' => $c['sigla'], 'divisao' => $divs[$c['id']]], $info))]);
}

// Busca somente os clubes que participam da temporada
// e calcula seus resultados com base nas partidas finalizadas.
$sql = "
    SELECT
        c.id AS clube_id,
        c.nome AS clube,
        c.sigla,
        c.divisao,

        COALESCE(est.jogos, 0) AS jogos,
        COALESCE(est.vitorias, 0) AS vitorias,
        COALESCE(est.empates, 0) AS empates,
        COALESCE(est.derrotas, 0) AS derrotas,
        COALESCE(est.gols_pro, 0) AS gols_pro,
        COALESCE(est.gols_contra, 0) AS gols_contra,
        COALESCE(est.saldo_gols, 0) AS saldo_gols,
        COALESCE(est.pontos, 0) AS pontos

    FROM (
        SELECT clube_casa_id AS clube_id
        FROM calendario
        WHERE temporada_id = ?

        UNION

        SELECT clube_fora_id AS clube_id
        FROM calendario
        WHERE temporada_id = ?

    ) AS participantes

    INNER JOIN clubes c
        ON c.id = participantes.clube_id

    LEFT JOIN (
        SELECT
            resultados.clube_id,
            COUNT(*) AS jogos,
            SUM(resultados.pontos) AS pontos,
            SUM(resultados.vitoria) AS vitorias,
            SUM(resultados.empate) AS empates,
            SUM(resultados.derrota) AS derrotas,
            SUM(resultados.gols_pro) AS gols_pro,
            SUM(resultados.gols_contra) AS gols_contra,
            SUM(resultados.gols_pro - resultados.gols_contra) AS saldo_gols

        FROM (
            -- Resultados dos mandantes
            SELECT
                clube_casa_id AS clube_id,
                gols_casa AS gols_pro,
                gols_fora AS gols_contra,

                CASE
                    WHEN gols_casa > gols_fora THEN 3
                    WHEN gols_casa = gols_fora THEN 1
                    ELSE 0
                END AS pontos,

                CASE WHEN gols_casa > gols_fora THEN 1 ELSE 0 END AS vitoria,
                CASE WHEN gols_casa = gols_fora THEN 1 ELSE 0 END AS empate,
                CASE WHEN gols_casa < gols_fora THEN 1 ELSE 0 END AS derrota

            FROM calendario
            WHERE temporada_id = ?
              AND status = 'FINALIZADA'
              AND gols_casa IS NOT NULL
              AND gols_fora IS NOT NULL

            UNION ALL

            -- Resultados dos visitantes
            SELECT
                clube_fora_id AS clube_id,
                gols_fora AS gols_pro,
                gols_casa AS gols_contra,

                CASE
                    WHEN gols_fora > gols_casa THEN 3
                    WHEN gols_fora = gols_casa THEN 1
                    ELSE 0
                END AS pontos,

                CASE WHEN gols_fora > gols_casa THEN 1 ELSE 0 END AS vitoria,
                CASE WHEN gols_fora = gols_casa THEN 1 ELSE 0 END AS empate,
                CASE WHEN gols_fora < gols_casa THEN 1 ELSE 0 END AS derrota

            FROM calendario
            WHERE temporada_id = ?
              AND status = 'FINALIZADA'
              AND gols_casa IS NOT NULL
              AND gols_fora IS NOT NULL

        ) AS resultados

        GROUP BY resultados.clube_id

    ) AS est ON est.clube_id = c.id

    ORDER BY
        pontos DESC,
        vitorias DESC,
        saldo_gols DESC,
        gols_pro DESC,
        c.nome ASC
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $temporadaId,
    $temporadaId,
    $temporadaId,
    $temporadaId
]);

$ranking = $stmt->fetchAll();

// Adiciona a posição de cada clube e converte os números.
foreach ($ranking as $indice => &$clube) {

    $clube['posicao'] = $indice + 1;
    $clube['divisao'] = $divs[$clube['clube_id']];

    $camposNumericos = [
        'clube_id',
        'jogos',
        'vitorias',
        'empates',
        'derrotas',
        'gols_pro',
        'gols_contra',
        'saldo_gols',
        'pontos'
    ];

    foreach ($camposNumericos as $campo) {
        $clube[$campo] = (int) $clube[$campo];
    }
}

unset($clube);

// Converte os dados da temporada.
$temporada['id'] = (int) $temporada['id'];
$temporada['numero'] = (int) $temporada['numero'];
$temporada['ano'] = (int) $temporada['ano'];

responder([
    'sucesso' => true,
    'temporada' => $temporada,
    'total' => count($ranking),
    'ranking' => $ranking
]);
