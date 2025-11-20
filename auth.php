<?php
session_start();

// === KONFIGURASI ADMIN (GANTI SESUAI KEBUTUHAN) ===
$ADMIN_USERNAME = 'admin'; // Ganti sesuai keinginan
$ADMIN_PASSWORD = 'smk123'; // Ganti dengan password aman

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $username = $input['username'] ?? '';
    $password = $input['password'] ?? '';

    if ($username === $ADMIN_USERNAME && $password === $ADMIN_PASSWORD) {
        $_SESSION['logged_in'] = true;
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}
?>