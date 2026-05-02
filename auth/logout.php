<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Hancurkan session
session_unset();
session_destroy();

// Redirect ke halaman login
header("Location: login.php");
exit;
