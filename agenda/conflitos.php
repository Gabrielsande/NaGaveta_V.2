
<?php

class AgendaException extends RuntimeException
{
    public int $httpStatus;

    public function __construct(string $mensagem, int $status)
    {
        parent::__construct($mensagem);
        $this->httpStatus = $status;
    }
}

function bloquearEVerificarConflito(
    PDO $pdo,
    int $clubeCasa,
    int $clubeFora,
    string $dataHora,
    ?int $ignorarPartidaId = null
): void {

    if (
        $clubeCasa <= 0 ||
        $clubeFora <= 0 ||
        $clubeCasa === $clubeFora
    ) {
        throw new AgendaException('Clubes inválidos.', 400);
    }

    // Bloqueia os clubes em ordem crescente.
    $clubes = [$clubeCasa, $clubeFora];
    sort($clubes);

    $stmt = $pdo->prepare("
        SELECT id
        FROM clubes
        WHERE id IN (?, ?)
        ORDER BY id
        FOR UPDATE
    ");

    $stmt->execute($clubes);

    if (count($stmt->fetchAll()) !== 2) {
        throw new AgendaException(
            'Um ou mais clubes não foram encontrados.',
            404
        );
    }

    $sql = "
        SELECT id
        FROM calendario
        WHERE data_hora = ?
          AND (
              clube_casa_id IN (?, ?)
              OR clube_fora_id IN (?, ?)
          )
    ";

    $parametros = [
        $dataHora,
        $clubeCasa,
        $clubeFora,
        $clubeCasa,
        $clubeFora
    ];

    if ($ignorarPartidaId !== null) {
        $sql .= " AND id <> ?";
        $parametros[] = $ignorarPartidaId;
    }

    $sql .= " LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parametros);

    if ($stmt->fetch()) {
        throw new AgendaException(
            'Um dos clubes já possui partida marcada nesse horário.',
            409
        );
    }
}
