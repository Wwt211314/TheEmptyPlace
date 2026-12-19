<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(404);
    exit;
}

// A shared host can supply a private PHP file. Other deployments can use the environment.
$file = __DIR__ . '/local.php';
$db = is_file($file) ? require $file : [
    'host' => getenv('DB_HOST'),
    'port' => getenv('DB_PORT') ?: 3306,
    'database' => getenv('DB_NAME'),
    'username' => getenv('DB_USER'),
    'password' => getenv('DB_PASSWORD'),
];
foreach (['host', 'database', 'username', 'password'] as $key) {
    if (!is_string($db[$key] ?? null) || $db[$key] === '') {
        stop_page(503, 'The archive is being configured. Please try again later.');
    }
}
$dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
    $db['host'], $db['port'] ?? 3306, $db['database']);
$pdo = new PDO($dsn, $db['username'], $db['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
unset($db, $dsn, $key, $file);
