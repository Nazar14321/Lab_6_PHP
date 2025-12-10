<?php
header('Content-Type: application/json; charset=utf-8');

$raw = file_get_contents('php://input');
if (!$raw) {
    echo json_encode(['status' => 'error', 'message' => 'empty body']);
    exit;
}

$data = json_decode($raw, true);
if (!is_array($data) || !isset($data['type'])) {
    echo json_encode(['status' => 'error', 'message' => 'bad json']);
    exit;
}

$file = __DIR__ . '/events_method1.json';
if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

$all = json_decode(file_get_contents($file), true);
if (!is_array($all)) {
    $all = [];
}

$event = [
    'id'          => isset($data['id']) ? (int)$data['id'] : (count($all) + 1),
    'type'        => (string)$data['type'],
    'message'     => isset($data['message']) ? (string)$data['message'] : '',
    'time_client' => isset($data['time']) ? (string)$data['time'] : '',
    'time_server' => date('Y-m-d H:i:s'),
    'method'      => 'immediate',
];

$all[] = $event;

file_put_contents(
    $file,
    json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);

echo json_encode(['status' => 'ok']);
