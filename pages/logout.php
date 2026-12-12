<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    unset($_SESSION['user']);
    session_regenerate_id(true);
}
header('Location: ../index.php');
exit;
