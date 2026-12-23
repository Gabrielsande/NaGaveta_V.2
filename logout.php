
<?php

require_once __DIR__ . '/resposta.php';

exigirMetodo('POST');

iniciarSessao();

// Limpa todos os dados da sessão
$_SESSION = [];

// Remove o cookie da sessão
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

// Destrói a sessão
session_destroy();

responder([
    'sucesso' => true,
    'mensagem' => 'Logout realizado com sucesso.'
]);
