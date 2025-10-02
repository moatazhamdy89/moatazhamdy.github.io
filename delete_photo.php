<?php
header('Content-Type: application/json');
session_start();

if (empty($_SESSION['authenticated'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (empty($input['filename'])) {
    echo json_encode(['error' => 'Filename required']);
    exit;
}

$file = dirname(__FILE__) . '/uploads/' . basename($input['filename']);
if (file_exists($file)) {
    unlink($file);
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['error' => 'File not found']);
}
?>