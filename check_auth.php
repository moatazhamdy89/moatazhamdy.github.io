<?php
header('Content-Type: application/json');
session_start();

// Check if session should expire when browser closes
if (isset($_SESSION['expire_on_close'])) {
    // Session will expire when browser closes
    $authenticated = isset($_SESSION['authenticated']) && $_SESSION['authenticated'];
} else {
    $authenticated = false;
}

echo json_encode(['authenticated' => $authenticated]);
?>