<?php
// Stand-in for the IQ Son API, run with PHP's built-in server.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$auth = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
$body = json_decode((string) file_get_contents('php://input'), true) ?: [];
function out(int $status, array $data): void
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
if ($auth !== 'Bearer good-key') {
    out(401, ['error' => ['message' => 'This API key is not valid.', 'code' => 'invalid_api_key']]);
}
if ($path === '/models') {
    out(200, ['data' => [['id' => 'm-one', 'name' => 'Model One', 'tools' => true]]]);
}
if ($path === '/chat/completions') {
    $model = $body['model'] ?? '';
    if ($model === 'poor') {
        out(402, ['error' => ['message' => 'Not enough balance.', 'code' => 'insufficient_balance']]);
    }
    $messages = $body['messages'] ?? [];
    $roles = implode(',', array_map(static fn ($m) => $m['role'] ?? '?', $messages));
    $first = $messages[0]['content'] ?? '';
    $last = end($messages)['content'] ?? '';
    $text = 'echo:' . $last . '|roles=' . $roles . '|first=' . $first . '|model=' . $model . '|t=' . ($body['temperature'] ?? '-');
    header('Content-Type: text/event-stream');
    foreach (mb_str_split($text, 4) as $piece) {
        echo 'data: ' . json_encode(['choices' => [['delta' => ['content' => $piece]]]]) . "\n\n";
        flush();
        if (isset($_SERVER['IQSON_FAKE_SLOW']) || getenv('IQSON_FAKE_SLOW')) {
            usleep(60000);
        }
    }
    if ($model === 'breaks') {
        echo 'data: ' . json_encode(['error' => ['message' => 'Model stopped.', 'code' => 'model_error']]) . "\n\n";
    }
    echo "data: [DONE]\n\n";
    exit;
}
out(404, ['error' => ['message' => 'Not found.', 'code' => 'not_found']]);
