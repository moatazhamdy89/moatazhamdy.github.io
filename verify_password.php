<?php
header('Content-Type: application/json');
session_start();

$correct_password = 'AE753951$'; // Your plain text password

$input = json_decode(file_get_contents('php://input'), true);
if (!isset($input['password'])) {
    echo json_encode(['valid' => false]);
    exit;
}

// Direct comparison (INSECURE - only for local/testing use)
$result = ($input['password'] === $correct_password);
$_SESSION['authenticated'] = $result;

// Set session to expire when browser closes
$_SESSION['expire_on_close'] = true;

echo json_encode(['valid' => $result]);
?>