<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
sessao();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
    $_SESSION = [];
    session_destroy();
}
header('Location: login.php');
