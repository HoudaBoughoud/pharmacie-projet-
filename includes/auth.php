<?php
declare(strict_types=1);
require_once __DIR__ . '/paths.php';
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
    session_start();
}
function csrfToken(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrfField(): string {
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') . '">';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf']) || !is_string($_POST['csrf']) || !hash_equals(csrfToken(), $_POST['csrf'])) {
        http_response_code(403);
        exit('Formulaire expiré. Rechargez la page.');
    }
}
function verifierConnexion(): void {
    if (empty($_SESSION['id_utilisateur'])) {
        header('Location: ' . APP_BASE . '/login.php');
        exit;
    }
    global $pdo;
    require_once __DIR__ . '/../config/connexion.php';
    $stmt = $pdo->prepare('SELECT nom, email, role, actif FROM utilisateur WHERE id_utilisateur = ?');
    $stmt->execute([$_SESSION['id_utilisateur']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user || !$user['actif']) {
        $_SESSION = [];
        session_destroy();
        header('Location: ' . APP_BASE . '/login.php');
        exit;
    }
    $_SESSION['nom'] = $user['nom'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
}
function verifierRole(array $rolesAutorises): void {
    verifierConnexion();
    if (!in_array($_SESSION['role'] ?? '', $rolesAutorises, true)) {
        http_response_code(403);
        exit('Accès refusé.');
    }
}
