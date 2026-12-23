
<?php

require_once __DIR__ . '/../resposta.php';

exigirMetodo('GET');

$id = filter_var(
    $_GET['id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id || $id <= 0) {
    erro('ID do jogador inválido.');
}

require_once __DIR__ . '/../db.php';

$sql = "
    SELECT
        j.id,
        j.nome,
        j.posicao,
        j.forca,
        j.status_elenco,
        j.nota_ataque,
        j.nota_passe,
        j.nota_defesa,
        j.nota_goleiro,
        j.preco_base,
        j.ativo,
        c.id AS clube_id,
        c.nome AS clube,
        c.sigla AS sigla_clube
    FROM jogadores j
    INNER JOIN clubes c ON c.id = j.clube_id
    WHERE j.id = ?
      AND j.ativo = 1
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$jogador = $stmt->fetch();

if (!$jogador) {
    erro('Jogador não encontrado ou indisponível.', 404);
}

responder([
    'sucesso' => true,
    'jogador' => $jogador
]);
