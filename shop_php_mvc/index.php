<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/ProductController.php';

$controller = new ProductController($pdo);
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->store();
        }
        header('Location: index.php');
        exit;

    case 'delete':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->destroy();
        }
        header('Location: index.php');
        exit;

    default:
        $controller->index();
}
