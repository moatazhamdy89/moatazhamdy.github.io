<?php
header('Content-Type: application/json');
session_start();

if (empty($_SESSION['authenticated'])) {
    echo json_encode([]);
    exit;
}

$photos = [];
$dir = dirname(__FILE__) . '/uploads/';

if (is_dir($dir)) {
    foreach (scandir($dir) as $file) {
        if ($file[0] !== '.') {
            $photos[] = ['name' => $file, 'url' => 'uploads/' . $file];
        }
    }
}

echo json_encode($photos);
?>