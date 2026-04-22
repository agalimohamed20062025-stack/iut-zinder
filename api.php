<?php
session_start();
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'login') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (($data['code'] ?? '') === "GI2026") {
        $_SESSION['auth'] = true;
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
}

if ($action === 'list') {
    $dept = $_GET['dept'] ?? 'GI';
    $path = "media/$dept/";
    $files = is_dir($path) ? array_diff(scandir($path), array('.', '..')) : [];
    echo json_encode(['files' => array_values($files), 'path' => $path]);
}

if ($action === 'upload') {
    if (!($_SESSION['auth'] ?? false)) die(json_encode(['success' => false]));
    
    $dept = $_POST['dept'];
    $dir = "media/$dept/";
    if (!file_exists($dir)) mkdir($dir, 0777, true);
    
    $name = time() . "_" . basename($_FILES["file"]["name"]);
    if (move_uploaded_file($_FILES["file"]["tmp_name"], $dir . $name)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
}