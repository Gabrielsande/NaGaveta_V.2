<?php
// Artilheiros e assistentes do Brasileirão da temporada (GET ?temporada_id=).
require_once __DIR__ . '/resposta.php';

exigirMetodo('GET');
$usuarioId = exigirLogin();

$temporadaId = filter_var($_GET['temporada_id'] ?? null, FILTER_VALIDATE_INT);
if (!$temporadaId || $temporadaId <= 0) erro('ID da temporada inválido.', 400);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/inc/estatisticas.php';

$s = $pdo->prepare("SELECT t.id, t.numero, t.ano FROM temporadas t
    INNER JOIN carreiras c ON c.id = t.carreira_id
    WHERE t.id = ? AND c.usuario_id = ?");
$s->execute([$temporadaId, $usuarioId]);
$temporada = $s->fetch();
if (!$temporada) erro('Temporada não encontrada.', 404);

garantirTabelaEventos($pdo);

// Partidas já finalizadas que ainda não têm autores (jogadas antes da artilharia existir): sorteia agora e grava.
try {
    $s = $pdo->prepare("SELECT c.clube_id, c.equipe_id FROM temporadas t INNER JOIN carreiras c ON c.id = t.carreira_id WHERE t.id = ?");
    $s->execute([$temporadaId]);
    $car = $s->fetch();
    if ($car && temporadaDeLiga($pdo, $temporadaId)) {
        $s = $pdo->prepare("SELECT ca.id, ca.clube_casa_id, ca.clube_fora_id, ca.gols_casa, ca.gols_fora FROM calendario ca
            WHERE ca.temporada_id = ? AND ca.status = 'FINALIZADA' AND (ca.gols_casa > 0 OR ca.gols_fora > 0)
              AND NOT EXISTS (SELECT 1 FROM partida_eventos pe WHERE pe.calendario_id = ca.id)");
        $s->execute([$temporadaId]);
        $pendentes = $s->fetchAll();
        if ($pendentes) {
            $pdo->beginTransaction();
            foreach ($pendentes as $p) {
                registrarEventosSimulados($pdo, (int) $p['id'], $temporadaId, (int) $p['clube_casa_id'], (int) $p['clube_fora_id'],
                    (int) $p['gols_casa'], (int) $p['gols_fora'], (int) $car['clube_id'], (int) $car['equipe_id']);
            }
            $pdo->commit();
        }
    }
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('[estatisticas backfill] ' . $e->getMessage());
}

function topPorTipo(PDO $pdo, int $temporadaId, string $tipo): array {
    $s = $pdo->prepare("SELECT t.jogador_id, j.nome AS jogador, j.posicao, c.id AS clube_id, c.nome AS clube, c.sigla, t.total
        FROM (SELECT jogador_id, MAX(clube_id) AS clube_id, COUNT(*) AS total
              FROM partida_eventos WHERE temporada_id = ? AND tipo = ? GROUP BY jogador_id) t
        INNER JOIN jogadores j ON j.id = t.jogador_id
        INNER JOIN clubes c ON c.id = t.clube_id
        ORDER BY t.total DESC, j.nome ASC
        LIMIT 20");
    $s->execute([$temporadaId, $tipo]);
    $lista = $s->fetchAll();
    $ant = null; $col = 0;
    foreach ($lista as $i => &$x) {
        $x['jogador_id'] = (int) $x['jogador_id'];
        $x['clube_id'] = (int) $x['clube_id'];
        $x['total'] = (int) $x['total'];
        if ($x['total'] !== $ant) { $col = $i + 1; $ant = $x['total']; } // empate = mesma colocação
        $x['colocacao'] = $col;
    }
    unset($x);
    return $lista;
}

responder([
    'sucesso' => true,
    'temporada' => ['id' => (int) $temporada['id'], 'numero' => (int) $temporada['numero'], 'ano' => (int) $temporada['ano']],
    'artilheiros' => topPorTipo($pdo, $temporadaId, 'GOL'),
    'assistentes' => topPorTipo($pdo, $temporadaId, 'ASSISTENCIA'),
]);
