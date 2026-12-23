<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('POST');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/admin.php';
$eu = exigirAdmin($pdo);
$d = lerEntrada();
$acao = (string) ($d['acao'] ?? '');
$senha = (string) ($d['senha'] ?? '');
$validaSenha = function () use ($senha) {
    if (strlen($senha) < 6) erro('A senha deve ter no mínimo 6 caracteres.');
    if (strlen($senha) > 72) erro('A senha deve ter no máximo 72 caracteres.');
};

if ($acao === 'criar') {
    $nome = trim((string) ($d['nome'] ?? '')); $email = strtolower(trim((string) ($d['email'] ?? '')));
    if ($nome === '' || mb_strlen($nome) > 100) erro('Informe um nome (até 100 caracteres).');
    if (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) erro('E-mail inválido.');
    $validaSenha();
    try {
        $pdo->prepare("INSERT INTO usuarios (nome, email, senha_hash) VALUES (?,?,?)")->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT)]);
    } catch (PDOException $e) {
        if (($e->errorInfo[1] ?? 0) === 1062) erro('E-mail já cadastrado.', 409);
        throw $e;
    }
    admTabelas($pdo); admLog($pdo, 'admin', "Criou o usuário $nome ($email)");
    responder(['sucesso' => true, 'mensagem' => 'Usuário criado.'], 201);
}

$id = filter_var($d['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) erro('Usuário inválido.');
$s = $pdo->prepare("SELECT email FROM usuarios WHERE id = ?"); $s->execute([$id]);
$email = $s->fetchColumn();
if ($email === false) erro('Usuário não encontrado.', 404);

if ($acao === 'senha') {
    $validaSenha();
    $pdo->prepare("UPDATE usuarios SET senha_hash = ? WHERE id = ?")->execute([password_hash($senha, PASSWORD_DEFAULT), $id]);
    admTabelas($pdo); admLog($pdo, 'admin', "Trocou a senha de $email");
    responder(['sucesso' => true, 'mensagem' => 'Senha alterada.']);
}
if ($acao === 'excluir') {
    if ($id === $eu || strtolower($email) === ADMIN_EMAIL) erro('A conta admin não pode ser excluída.', 409);
    $ids = function (string $sql) use ($pdo, $id): string {
        $q = $pdo->prepare($sql); $q->execute([$id]);
        $l = array_map('intval', $q->fetchAll(PDO::FETCH_COLUMN));
        return $l ? implode(',', $l) : '0';
    };
    try {
        $E = $ids("SELECT id FROM equipes WHERE usuario_id = ?");
        $C = $ids("SELECT id FROM carreiras WHERE usuario_id = ?");
        $T = $pdo->query("SELECT id FROM temporadas WHERE carreira_id IN ($C)")->fetchAll(PDO::FETCH_COLUMN);
        $T = $T ? implode(',', array_map('intval', $T)) : '0';
        $P = $pdo->query("SELECT id FROM copas WHERE temporada_id IN ($T)")->fetchAll(PDO::FETCH_COLUMN);
        $P = $P ? implode(',', array_map('intval', $P)) : '0';
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
        $pdo->beginTransaction();
        $del = function (string $sql, array $p = []) use ($pdo) {
            try { $q = $pdo->prepare($sql); $q->execute($p); }
            catch (PDOException $e) { if ($e->getCode() !== '42S02') throw $e; } // tabela inexistente: ignora
        };
        $del("DELETE FROM lances WHERE usuario_id = ? OR leilao_id IN (SELECT id FROM leiloes WHERE usuario_lider_id = ? OR proximo_usuario_id = ?)", [$id, $id, $id]);
        $del("DELETE FROM leiloes WHERE usuario_lider_id = ? OR proximo_usuario_id = ?", [$id, $id]);
        $del("DELETE FROM salas_online_configuracoes WHERE usuario_id = ?", [$id]);
        $del("DELETE FROM salas_online_jogadores WHERE usuario_id = ?", [$id]);
        $del("DELETE FROM salas_online WHERE criador_id = ?", [$id]);
        $del("DELETE FROM ligas_online WHERE criador_id = ?", [$id]);
        foreach ([
            "DELETE FROM liga_participantes WHERE equipe_id IN ($E)",
            "DELETE FROM partidas_online WHERE equipe_casa_id IN ($E) OR equipe_fora_id IN ($E)",
            "DELETE FROM escalacao_jogadores WHERE escalacao_id IN (SELECT id FROM escalacoes WHERE equipe_id IN ($E))",
            "DELETE FROM escalacao_banco WHERE escalacao_id IN (SELECT id FROM escalacoes WHERE equipe_id IN ($E))",
            "DELETE FROM escalacoes WHERE equipe_id IN ($E)",
            "DELETE FROM propostas WHERE listagem_id IN (SELECT id FROM listagens WHERE equipe_id IN ($E))",
            "DELETE FROM listagens WHERE equipe_id IN ($E)",
            "DELETE FROM emprestimos WHERE equipe_id IN ($E)",
            "DELETE FROM elenco WHERE equipe_id IN ($E)",
            "DELETE FROM partida_eventos WHERE temporada_id IN ($T)",
            "DELETE FROM copa_confrontos WHERE copa_id IN ($P)",
            "DELETE FROM copa_participantes WHERE copa_id IN ($P)",
            "DELETE FROM copas WHERE temporada_id IN ($T)",
            "DELETE FROM classificacao WHERE temporada_id IN ($T)",
            "DELETE FROM diretoria_objetivos WHERE carreira_id IN ($C)",
            "DELETE FROM calendario WHERE temporada_id IN ($T)",
            "DELETE FROM diretoria_clube WHERE carreira_id IN ($C)",
            "DELETE FROM diretoria_msgs WHERE carreira_id IN ($C)",
            "DELETE FROM diretoria_mensagens WHERE carreira_id IN ($C)",
            "DELETE FROM diretoria_financas WHERE carreira_id IN ($C)",
            "DELETE FROM diretoria WHERE carreira_id IN ($C)",
            "DELETE FROM temporadas WHERE carreira_id IN ($C)",
        ] as $q) $del($q);
        $del("DELETE FROM carreiras WHERE usuario_id = ?", [$id]);
        $del("DELETE FROM equipes WHERE usuario_id = ?", [$id]);
        $del("DELETE FROM tecnico_titulos WHERE usuario_id = ?", [$id]);
        $del("DELETE FROM tecnico_recusas WHERE usuario_id = ?", [$id]);
        $del("DELETE FROM usuarios WHERE id = ?", [$id]);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        error_log('[admin excluir] ' . $e->getMessage());
        erro('Não foi possível excluir: ' . $e->getMessage(), 500);
    } finally {
        try { $pdo->exec("SET FOREIGN_KEY_CHECKS = 1"); } catch (Throwable $e) {}
    }
    admTabelas($pdo); admLog($pdo, 'exclusao', "Excluiu o usuário $email");
    responder(['sucesso' => true, 'mensagem' => 'Usuário excluído.']);
}
erro('Ação inválida.');
