<?php
// Regras de contrato e empréstimo do elenco.
function custoRenovacaoAno(float $precoBase): float { return max(50.0, round($precoBase * 0.10, 2)); }
function valorEmprestimo(float $precoBase): float { return round($precoBase * 0.15, 2); }

/** Temporada atual (numero, ano) e clube da carreira ativa da equipe. */
function contextoEquipe(PDO $pdo, int $equipeId, int $usuarioId): ?array {
    $s = $pdo->prepare("SELECT c.id, c.clube_id, t.numero, t.ano FROM carreiras c
        INNER JOIN equipes e ON e.id = c.equipe_id
        INNER JOIN temporadas t ON t.carreira_id = c.id
        WHERE c.equipe_id = ? AND e.usuario_id = ? AND c.status = 'ATIVA'
        ORDER BY t.numero DESC LIMIT 1");
    $s->execute([$equipeId, $usuarioId]);
    $r = $s->fetch();
    return $r ? ['carreira_id' => (int) $r['id'], 'clube_id' => (int) $r['clube_id'], 'numero' => (int) $r['numero'], 'ano' => (int) $r['ano']] : null;
}

function tirarDaEscalacao(PDO $pdo, int $equipeId, int $jogadorId): void {
    $pdo->prepare("DELETE ej FROM escalacao_jogadores ej INNER JOIN escalacoes e ON e.id = ej.escalacao_id WHERE e.equipe_id = ? AND ej.jogador_id = ?")
        ->execute([$equipeId, $jogadorId]);
}

/** Um clube que ainda não fez proposta faz uma oferta pelo jogador listado (venda = valor de mercado ±; empréstimo = taxa). */
function gerarProposta(PDO $pdo, int $listagemId, int $equipeId, int $jogadorId, string $tipo): void {
    $s = $pdo->prepare("SELECT clube_id FROM carreiras WHERE equipe_id = ? AND status = 'ATIVA' LIMIT 1");
    $s->execute([$equipeId]);
    $meu = (int) $s->fetchColumn();
    $s = $pdo->prepare("SELECT id FROM clubes WHERE id <> ? AND id NOT IN (SELECT clube_id FROM propostas WHERE listagem_id = ?) ORDER BY RAND() LIMIT 1");
    $s->execute([$meu, $listagemId]);
    $clube = $s->fetchColumn();
    if (!$clube) return;
    $s = $pdo->prepare('SELECT preco_base FROM jogadores WHERE id = ?'); $s->execute([$jogadorId]);
    $base = (float) $s->fetchColumn();
    $base = $tipo === 'VENDA' ? $base : valorEmprestimo($base);
    $valor = round($base * (mt_rand(85, 125) / 100), 2);
    $pdo->prepare('INSERT INTO propostas (listagem_id, clube_id, valor) VALUES (?, ?, ?)')->execute([$listagemId, (int) $clube, $valor]);
}

/** A cada rodada jogada, os jogadores listados podem receber novas propostas (até 3 pendentes cada). */
function gerarPropostasRodada(PDO $pdo, int $equipeId): void {
    $s = $pdo->prepare('SELECT id, jogador_id, tipo FROM listagens WHERE equipe_id = ?');
    $s->execute([$equipeId]);
    foreach ($s->fetchAll() as $l) {
        $n = $pdo->prepare('SELECT COUNT(*) FROM propostas WHERE listagem_id = ?'); $n->execute([$l['id']]);
        if ((int) $n->fetchColumn() < 3 && mt_rand(1, 100) <= 40) gerarProposta($pdo, (int) $l['id'], $equipeId, (int) $l['jogador_id'], $l['tipo']);
    }
}
