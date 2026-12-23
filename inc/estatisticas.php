<?php
// Gols e assistências por jogador (artilharia do Brasileirão). Só conta partidas da liga (temporada numero > 0).

const EV_PESO_GOL    = ['ATA' => 6.0, 'MEI' => 3.0, 'LAT' => 1.0, 'ZAG' => 0.9, 'GOL' => 0.01];
const EV_PESO_ASSIST = ['ATA' => 3.0, 'MEI' => 5.0, 'LAT' => 3.0, 'ZAG' => 0.5, 'GOL' => 0.05];

/** Cria a tabela se ainda não existir. Chame ANTES de beginTransaction() (DDL faz commit implícito no MySQL). */
function garantirTabelaEventos(PDO $pdo): void {
    static $ok = false;
    if ($ok) return;
    $pdo->exec("CREATE TABLE IF NOT EXISTS `partida_eventos` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `calendario_id` int(11) NOT NULL,
        `temporada_id` int(11) NOT NULL,
        `clube_id` int(11) NOT NULL,
        `jogador_id` int(11) NOT NULL,
        `tipo` enum('GOL','ASSISTENCIA') NOT NULL,
        PRIMARY KEY (`id`),
        KEY `idx_partida` (`calendario_id`),
        KEY `idx_ranking` (`temporada_id`,`tipo`,`jogador_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    $ok = true;
}

function temporadaDeLiga(PDO $pdo, int $temporadaId): bool {
    static $cache = [];
    if (!isset($cache[$temporadaId])) {
        $s = $pdo->prepare('SELECT numero FROM temporadas WHERE id = ?');
        $s->execute([$temporadaId]);
        $cache[$temporadaId] = (int) $s->fetchColumn() > 0;
    }
    return $cache[$temporadaId];
}

/** Quem pode marcar/assistir: o XI salvo (seu clube) ou os melhores do clube (demais). */
function elencoParaEventos(PDO $pdo, int $clubeId, int $meuClubeId, int $equipeId): array {
    static $cache = [];
    $k = "$clubeId:$meuClubeId:$equipeId";
    if (isset($cache[$k])) return $cache[$k];
    $rows = [];
    if ($clubeId === $meuClubeId) {
        $s = $pdo->prepare("SELECT j.id, j.nome, j.posicao, j.forca FROM escalacao_jogadores ej
            INNER JOIN escalacoes e ON e.id = ej.escalacao_id
            INNER JOIN jogadores j ON j.id = ej.jogador_id
            WHERE e.equipe_id = ? AND e.modo = 'CARREIRA' AND e.rodada_id IS NULL");
        $s->execute([$equipeId]);
        $rows = $s->fetchAll();
        if (!$rows) {
            $s = $pdo->prepare("SELECT j.id, j.nome, j.posicao, j.forca FROM elenco el
                INNER JOIN jogadores j ON j.id = el.jogador_id
                WHERE el.equipe_id = ? AND el.ativo = 1 ORDER BY j.forca DESC LIMIT 11");
            $s->execute([$equipeId]);
            $rows = $s->fetchAll();
        }
    } else {
        $s = $pdo->prepare("SELECT id, nome, posicao, forca FROM jogadores WHERE clube_id = ? AND ativo = 1 ORDER BY forca DESC LIMIT 14");
        $s->execute([$clubeId]);
        $rows = $s->fetchAll();
    }
    foreach ($rows as &$r) { $r['id'] = (int) $r['id']; $r['forca'] = (int) $r['forca']; }
    unset($r);
    return $cache[$k] = $rows;
}

function sortearPorPeso(array $elenco, array $pesoPos, ?int $excluirId = null): ?array {
    $pesos = []; $total = 0.0;
    foreach ($elenco as $i => $j) {
        $p = ($pesoPos[$j['posicao']] ?? 0.0) * pow(max($j['forca'], 1) / 80, 3);
        if ($excluirId !== null && $j['id'] === $excluirId) $p = 0.0;
        $pesos[$i] = $p; $total += $p;
    }
    if ($total <= 0) return null;
    $r = mt_rand() / mt_getrandmax() * $total; $ultimo = null;
    foreach ($pesos as $i => $p) {
        if ($p <= 0) continue;
        $ultimo = $i;
        if (($r -= $p) <= 0) return $elenco[$i];
    }
    return $ultimo !== null ? $elenco[$ultimo] : null;
}

/** Sorteia autor e (em ~75% dos gols) assistente de $n gols. */
function sortearGols(array $elenco, int $n): array {
    $out = [];
    for ($i = 0; $i < $n; $i++) {
        $g = sortearPorPeso($elenco, EV_PESO_GOL);
        if (!$g) break;
        $a = (mt_rand(1, 100) <= 75) ? sortearPorPeso($elenco, EV_PESO_ASSIST, $g['id']) : null;
        $out[] = ['jogador_id' => $g['id'], 'jogador' => $g['nome'], 'assistente_id' => $a['id'] ?? null, 'assistente' => $a['nome'] ?? null];
    }
    return $out;
}

/** $porClube = [clube_id => [['jogador_id'=>, 'assistente_id'=>|null], ...]]. Regrava a partida inteira. */
function gravarEventosGols(PDO $pdo, int $calendarioId, int $temporadaId, array $porClube): void {
    $pdo->prepare('DELETE FROM partida_eventos WHERE calendario_id = ?')->execute([$calendarioId]);
    $ins = $pdo->prepare('INSERT INTO partida_eventos (calendario_id, temporada_id, clube_id, jogador_id, tipo) VALUES (?, ?, ?, ?, ?)');
    foreach ($porClube as $clubeId => $lista) {
        foreach ($lista as $g) {
            if (empty($g['jogador_id'])) continue;
            $ins->execute([$calendarioId, $temporadaId, (int) $clubeId, (int) $g['jogador_id'], 'GOL']);
            if (!empty($g['assistente_id'])) $ins->execute([$calendarioId, $temporadaId, (int) $clubeId, (int) $g['assistente_id'], 'ASSISTENCIA']);
        }
    }
}

/** Partida simulada sem narração (simular, nova temporada): sorteia quem fez e grava. Nunca derruba o salvamento do placar. */
function registrarEventosSimulados(PDO $pdo, int $calendarioId, int $temporadaId, int $casaId, int $foraId, int $golsCasa, int $golsFora, int $meuClubeId, int $equipeId): void {
    try {
        if (!temporadaDeLiga($pdo, $temporadaId)) return;
        gravarEventosGols($pdo, $calendarioId, $temporadaId, [
            $casaId => sortearGols(elencoParaEventos($pdo, $casaId, $meuClubeId, $equipeId), $golsCasa),
            $foraId => sortearGols(elencoParaEventos($pdo, $foraId, $meuClubeId, $equipeId), $golsFora),
        ]);
    } catch (Throwable $e) { error_log('[eventos simulados] ' . $e->getMessage()); }
}

/** Partida ao vivo: grava os autores dos gols que foram narrados. */
function registrarEventosNarrados(PDO $pdo, int $calendarioId, int $temporadaId, array $eventos): void {
    try {
        if (!temporadaDeLiga($pdo, $temporadaId)) return;
        $porClube = [];
        foreach ($eventos as $ev) {
            if (($ev['tipo'] ?? '') !== 'GOL' || empty($ev['jogador_id'])) continue;
            $porClube[(int) $ev['clube_id']][] = ['jogador_id' => $ev['jogador_id'], 'assistente_id' => $ev['assistente_id'] ?? null];
        }
        gravarEventosGols($pdo, $calendarioId, $temporadaId, $porClube);
    } catch (Throwable $e) { error_log('[eventos narrados] ' . $e->getMessage()); }
}
