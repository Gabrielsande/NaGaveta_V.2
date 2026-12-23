
<?php

require_once __DIR__ . '/../resposta.php';

exigirMetodo('GET');

$usuarioId = exigirLogin();

$temporadaId = filter_var(
    $_GET['temporada_id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$temporadaId || $temporadaId <= 0) {
    erro('ID da temporada inválido.');
}

require_once __DIR__ . '/../db.php';

// Confere a propriedade da temporada.
$stmt = $pdo->prepare("
    SELECT t.id
    FROM temporadas t
    INNER JOIN carreiras c ON c.id = t.carreira_id
    WHERE t.id = ?
      AND c.usuario_id = ?
");

$stmt->execute([$temporadaId, $usuarioId]);

if (!$stmt->fetch()) {
    erro('Temporada não encontrada.', 404);
}

// Busca as partidas.
$stmt = $pdo->prepare("
    SELECT
        ca.id,
        ca.temporada_id,
        ca.rodada,
        ca.data_hora,
        ca.local_partida,
        ca.gols_casa,
        ca.gols_fora,
        ca.status,
        casa.id AS clube_casa_id,
        casa.nome AS clube_casa,
        casa.sigla AS sigla_casa,
        fora.id AS clube_fora_id,
        fora.nome AS clube_fora,
        fora.sigla AS sigla_fora
    FROM calendario ca
    INNER JOIN clubes casa
        ON casa.id = ca.clube_casa_id
    INNER JOIN clubes fora
        ON fora.id = ca.clube_fora_id
    WHERE ca.temporada_id = ?
    ORDER BY ca.rodada ASC, ca.data_hora ASC
");

$stmt->execute([$temporadaId]);

$partidas = $stmt->fetchAll();

foreach ($partidas as &$partida) {
    $partida['id'] = (int) $partida['id'];
    $partida['temporada_id'] = (int) $partida['temporada_id'];
    $partida['rodada'] = (int) $partida['rodada'];
    $partida['clube_casa_id'] = (int) $partida['clube_casa_id'];
    $partida['clube_fora_id'] = (int) $partida['clube_fora_id'];

    $partida['gols_casa'] = $partida['gols_casa'] !== null
        ? (int) $partida['gols_casa']
        : null;

    $partida['gols_fora'] = $partida['gols_fora'] !== null
        ? (int) $partida['gols_fora']
        : null;
}
unset($partida);

responder([
    'sucesso' => true,
    'total' => count($partidas),
    'partidas' => $partidas
]);
