<?php
require_once __DIR__ . '/includes/auth.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Méthode non autorisée.');
}

// Supprimer toutes les variables de session
$_SESSION = [];

// Détruire la session
session_destroy();

// Retourner à la page de connexion
header('Location: login.php');
exit;
