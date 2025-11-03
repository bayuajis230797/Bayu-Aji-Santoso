<?php
require_once __DIR__ . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'auth_helper.php';

// Redirect berdasarkan role
if (isAuthenticated()) {
    redirectByRole();
} else {
    header('Location: /pr/login.php');
    exit();
}

?>

