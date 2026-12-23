
<?php

require_once __DIR__ . '/resposta.php';

exigirMetodo('POST');

$in = lerEntrada();

$email = strtolower(trim((string) ($in['email'] ?? '')));
$senha = (string) ($in['senha'] ?? '');

if ($email === '' || $senha === '') {
    erro('Informe e-mail e senha.');
}

if (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    erro('E-mail ou senha incorretos.', 401);
}

if (strlen($senha) > 72) {
    erro('E-mail ou senha incorretos.', 401);
}

// Banco de dados
require_once __DIR__ . '/db.php';

$stmt = $pdo->prepare("
    SELECT id, nome, email, senha_hash
    FROM usuarios
    WHERE email = ?
    LIMIT 1
");

$stmt->execute([$email]);

$usuario = $stmt->fetch();

if (
    !$usuario ||
    !password_verify($senha, $usuario['senha_hash'])
) {
    erro('E-mail ou senha incorretos.', 401);
}

// Inicia sessão e renova o identificador
iniciarSessao();

session_regenerate_id(true);

$_SESSION['usuario_id'] = (int) $usuario['id'];
$_SESSION['usuario_nome'] = $usuario['nome'];
$_SESSION['usuario_email'] = $usuario['email'];

require_once __DIR__ . '/inc/admin.php';
if (is_file(__DIR__ . '/manutencao.flag') && strtolower($usuario['email']) !== ADMIN_EMAIL) {
    $_SESSION = [];
    responder(['sucesso' => false, 'erro' => 'O jogo está em manutenção. Volte em breve!', 'manutencao' => true], 503);
}
try { admTabelas($pdo); $pdo->prepare("INSERT INTO acessos (usuario_id) VALUES (?)")->execute([(int) $usuario['id']]); } catch (Throwable $e) {}

responder([
    'sucesso' => true,
    'mensagem' => 'Login realizado com sucesso.',
    'usuario' => [
        'id' => (int) $usuario['id'],
        'nome' => $usuario['nome'],
        'email' => $usuario['email']
    ]
]);
