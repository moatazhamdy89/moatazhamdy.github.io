<?php
header('Content-Type: application/json');

$target_dir = dirname(__FILE__) . '/uploads/';
if (!is_dir($target_dir)) mkdir($target_dir, 0755);

$output = [];
foreach ($_FILES['photos']['name'] as $i => $name) {
    $tmp_name = $_FILES['photos']['tmp_name'][$i];
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    
    if (in_array($ext, ['jpg','jpeg','png','gif'])) {
        $new_name = uniqid() . '.' . $ext;
        if (move_uploaded_file($tmp_name, $target_dir . $new_name)) {
            $output[] = ['name' => $new_name, 'url' => 'uploads/' . $new_name];
        }
    }
}

echo json_encode(count($output) ? $output : ['error' => 'No valid files']);
?>