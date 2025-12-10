<?php
header('Content-Type: application/json; charset=utf-8');

$files = [
    __DIR__ . '/events_method1.json',
    __DIR__ . '/events_method2.json',
];

$result = [];

foreach ($files as $file) {
    if (!file_exists($file)) {
        continue;
    }
    $data = json_decode(file_get_contents($file), true);
    if (is_array($data)) {
        $result = array_merge($result, $data);
    }
}

echo json_encode($result, JSON_UNESCAPED_UNICODE);
