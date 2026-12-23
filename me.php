
<?php

require_once __DIR__ . '/resposta.php';

exigirMetodo('GET');

// Verifica autenticação
$id = exigirLogin();

// Conecta ao banco
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/inc/admin.php';

// Busca os dados do usuário
$stmt = $pdo->prepare("
    SELECT id, nome, email
    FROM usuarios
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$usuario = $stmt->fetch();

// Verifica se o usuário ainda existe
if (!$usuario) {

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {

        $cookie = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            [
                'expires' => time() - 3600,
                'path' => $cookie['path'],
                'domain' => $cookie['domain'],
                'secure' => $cookie['secure'],
                'httponly' => $cookie['httponly'],
                'samesite' => $cookie['samesite'] ?? 'Lax'
            ]
        );
    }

    session_destroy();

    erro('Não autenticado.', 401);
}

responder([
    'sucesso' => true,
    'usuario' => [
        'id' => (int) $usuario['id'],
        'nome' => $usuario['nome'],
        'email' => $usuario['email'],
        'admin' => strtolower($usuario['email']) === ADMIN_EMAIL
    ]
]);
