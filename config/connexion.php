<?php
$local = is_file(__DIR__ . '/local.php') ? require __DIR__ . '/local.php' : [];
$host = getenv('DB_HOST') ?: ($local['host'] ?? 'localhost');
$dbname = getenv('DB_NAME') ?: ($local['database'] ?? 'pharmacie_hospitaliere');
$username = getenv('DB_USER') ?: ($local['user'] ?? 'root');
$password = getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : ($local['password'] ?? '');
$port = getenv('DB_PORT') ?: ($local['port'] ?? 3306);
try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    if (PHP_SAPI === 'cli') { fwrite(STDERR, "Connexion MySQL impossible.\n"); exit(1); }
    http_response_code(503);
    exit('Connexion à la base indisponible. Vérifiez la configuration.');
}
