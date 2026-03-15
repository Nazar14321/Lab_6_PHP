<?php
header('Content-Type: application/json; charset=utf-8');

$raw = file_get_contents('php://input');
if (!$raw) {
    echo json_encode(['status' => 'error', 'message' => 'empty body']);
    exit;
}

$data = json_decode($raw, true);
if (!is_array($data)) {
    echo json_encode(['status' => 'error', 'message' => 'bad json']);
    exit;
}

$file = __DIR__ . '/events_method2.json';

$all = [];
$counter = 1;

foreach ($data as $item) {
    if (!is_array($item) || !isset($item['type'])) {
        continue;
    }

    $all[] = [
        'id'          => $counter++,  // перенумеровуємо пачку від 1
        'type'        => (string)$item['type'],
        'message'     => isset($item['message']) ? (string)$item['message'] : '',
        'time_client' => isset($item['time']) ? (string)$item['time'] : '',
        'time_server' => date('Y-m-d H:i:s'),
        'method'      => 'batch',
    ];
}

file_put_contents(
    $file,
    json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);

echo json_encode(['status' => 'ok']);
