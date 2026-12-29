<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/session.php";
require_once __DIR__ . "/../includes/functions.php";

header('Content-Type: application/json; charset=utf-8');





try {
    $method = $_SERVER['REQUEST_METHOD'];
    $input = json_decode(file_get_contents('php://input'), true) ?? [];
    $id = $_SESSION['user_id'] ?? null;

    switch ($method) {
        case 'GET':
            echo json_encode([
                'reply' => 'Olá! Em que posso ajudar?',
            ], JSON_UNESCAPED_UNICODE);
            break;

        case 'POST':
           $message = trim((string)($input['message'] ?? ''));


            if ($message === '') {
                http_response_code(400);
                echo json_encode([
                    'reply' => 'Escreve uma mensagem.',
                ], JSON_UNESCAPED_UNICODE);
                break;
            }

            if ($id) {
                insert(
                    $pdo,
                    "INSERT INTO mensagens_chat (utilizador_id, emissor, mensagem)
                     VALUES (:utilizador_id, :emissor, :mensagem)",
                    [
                        ':utilizador_id' => $id,
                        ':emissor'       => 'utilizador',
                        ':mensagem'      => $message,
                    ]
                );
            }
            $message = mb_strtolower($message, 'UTF-8');
            $reply = darMensagemBot($pdo, $message);

            if ($id) {
                insert(
                    $pdo,
                    "INSERT INTO mensagens_chat (utilizador_id, emissor, mensagem)
                     VALUES (:utilizador_id, :emissor, :mensagem)",
                    [
                        ':utilizador_id' => $id,
                        ':emissor'       => 'bot',
                        ':mensagem'      => $reply,
                    ]
                );
            }

            echo json_encode([
                'reply' => $reply,
            ], JSON_UNESCAPED_UNICODE);
            break;

        default:
            http_response_code(405);
            echo json_encode([
                'reply' => 'Método inválido',
            ], JSON_UNESCAPED_UNICODE);
            break;
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'reply' => 'Erro no servidor',
        'error' => $e->getMessage(),
        'file'  => basename($e->getFile()),
        'line'  => $e->getLine(),
    ], JSON_UNESCAPED_UNICODE);
}
