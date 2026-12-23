
<?php

// =====================================================
// CONFIGURAÇÃO PADRÃO DA API
// =====================================================

ini_set('display_errors', '0');
ini_set('log_errors', '1');

error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// =====================================================
// RESPOSTAS
// =====================================================

function responder(array $dados, int $status = 200): void
{
    http_response_code($status);

    echo json_encode(
        $dados,
        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
    );

    exit;
}

function erro(string $mensagem, int $status = 400): void
{
    responder([
        'sucesso' => false,
        'erro' => $mensagem
    ], $status);
}

// =====================================================
// VALIDAÇÃO DE MÉTODO HTTP
// =====================================================

function exigirMetodo(string ...$metodos): void
{
    $metodoAtual = $_SERVER['REQUEST_METHOD'] ?? '';

    if (!in_array($metodoAtual, $metodos, true)) {
        header('Allow: ' . implode(', ', $metodos));

        erro('Método não permitido.', 405);
    }
}

// =====================================================
// LEITURA DE DADOS
// =====================================================

function lerEntrada(): array
{
    $bruto = file_get_contents('php://input');

    $tipoConteudo = $_SERVER['CONTENT_TYPE'] ?? '';

    if (
        $bruto !== '' &&
        stripos($tipoConteudo, 'application/json') !== false
    ) {
        $json = json_decode($bruto, true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($json)) {
            erro('JSON inválido ou mal formatado.', 400);
        }

        return $json;
    }

    return $_POST;
}

// =====================================================
// SESSÃO
// =====================================================

function iniciarSessao(): void
{
    if (session_status() === PHP_SESSION_NONE) {

        session_set_cookie_params([
            'httponly' => true,
            'secure' => !empty($_SERVER['HTTPS']) &&
                        $_SERVER['HTTPS'] !== 'off',
            'samesite' => 'Lax',
            'path' => '/'
        ]);

        session_start();
    }
}

// =====================================================
// AUTENTICAÇÃO
// =====================================================

function exigirLogin(): int
{
    iniciarSessao();

    if (
        !isset($_SESSION['usuario_id']) ||
        !is_numeric($_SESSION['usuario_id']) ||
        (int) $_SESSION['usuario_id'] <= 0
    ) {
        erro('Não autenticado.', 401);
    }

    if (is_file(__DIR__ . '/manutencao.flag') && strtolower((string) ($_SESSION['usuario_email'] ?? '')) !== 'adminnagaveta@admin.com') {
        responder(['sucesso' => false, 'erro' => 'O jogo está em manutenção. Volte em breve!', 'manutencao' => true], 503);
    }

    return (int) $_SESSION['usuario_id'];
}

// =====================================================
// TRATAMENTO GLOBAL DE ERROS
// =====================================================

set_error_handler(function (
    int $nivel,
    string $mensagem,
    string $arquivo,
    int $linha
) {

    if (!(error_reporting() & $nivel)) {
        return false;
    }

    throw new ErrorException(
        $mensagem,
        0,
        $nivel,
        $arquivo,
        $linha
    );
});

// =====================================================
// TRATAMENTO DE EXCEÇÕES
// =====================================================

set_exception_handler(function (Throwable $e) {

    error_log(
        '[API] ' .
        $e->getMessage() .
        ' em ' .
        $e->getFile() .
        ':' .
        $e->getLine()
    );

    if (!headers_sent()) {
        http_response_code(500);

        echo json_encode([
            'sucesso' => false,
            'erro' => 'Erro interno do servidor.'
        ], JSON_UNESCAPED_UNICODE);
    }
});

// =====================================================
// TRATAMENTO DE ERROS FATAIS
// =====================================================

register_shutdown_function(function () {

    $erroFatal = error_get_last();

    $tiposFatais = [
        E_ERROR,
        E_PARSE,
        E_CORE_ERROR,
        E_COMPILE_ERROR
    ];

    if (
        $erroFatal &&
        in_array($erroFatal['type'], $tiposFatais, true)
    ) {

        error_log(
            '[API] Erro fatal: ' .
            $erroFatal['message'] .
            ' em ' .
            $erroFatal['file'] .
            ':' .
            $erroFatal['line']
        );

        if (!headers_sent()) {

            http_response_code(500);

            header('Content-Type: application/json; charset=utf-8');

            echo json_encode([
                'sucesso' => false,
                'erro' => 'Erro interno do servidor.'
            ], JSON_UNESCAPED_UNICODE);
        }
    }
});
