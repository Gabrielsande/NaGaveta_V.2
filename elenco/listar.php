
<?php

require_once __DIR__ . '/../resposta.php';

exigirMetodo('GET');

$usuarioId = exigirLogin();

$equipeId = filter_var(
    $_GET['equipe_id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$equipeId || $equipeId <= 0) {
    erro('ID da equipe inválido.');
}

require_once __DIR__ . '/../db.php';

$sql = "
    SELECT
        e.id AS elenco_id,
        e.preco_compra,
        e.contratado_em,
        j.id AS jogador_id,
        j.nome AS jogador,
        j.posicao,
        j.forca,
        j.preco_base,
        c.nome AS clube,
        c.sigla AS sigla_clube
    FROM elenco e
    INNER JOIN equipes eq
        ON eq.id = e.equipe_id
    INNER JOIN jogadores j
        ON j.id = e.jogador_id
    LEFT JOIN clubes c
        ON c.id = j.clube_id
    WHERE e.equipe_id = ?
      AND eq.usuario_id = ?
      AND e.ativo = 1
    ORDER BY j.forca DESC, j.nome ASC
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$equipeId, $usuarioId]);

$jogadores = $stmt->fetchAll();

responder([
    'sucesso' => true,
    'equipe_id' => (int) $equipeId,
    'total' => count($jogadores),
    'jogadores' => $jogadores
]);
