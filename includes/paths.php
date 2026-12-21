<?php
// Préfixe URL de l’application, détecté depuis le répertoire servi par le serveur.
$override = getenv('APP_BASE_PATH');
$root = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
$app = realpath(dirname(__DIR__));
$root = $root ? rtrim(str_replace('\\', '/', $root), '/') : '';
$app = $app ? str_replace('\\', '/', $app) : '';
$relative = $root !== '' && str_starts_with(strtolower($app), strtolower($root) . '/')
    ? substr($app, strlen($root)) : '';
define('APP_BASE', $override !== false ? rtrim('/' . trim($override, '/'), '/') : $relative);
