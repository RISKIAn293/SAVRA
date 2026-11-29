<?php
// Redirect to Laravel public folder
$uri = $_SERVER['REQUEST_URI'] ?? '/';
if (!str_contains($uri, '/public')) {
    header('Location: public/');
    exit;
}
require_once __DIR__ . '/public/index.php';
