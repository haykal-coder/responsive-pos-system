<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    $pin_user = isset($input['pin']) ? trim($input['pin']) : '';

    $pin_owner = "1104"; 

    if ($pin_user === $pin_owner) {
        echo json_encode([
            'status' => 'success',
            'pesan' => 'Akses diizinkan'
        ]);
    } else {
        echo json_encode([
            'status' => 'error', 
            'pesan' => 'PIN salah, akses ditolak!'
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode([
        'status' => 'error', 
        'pesan' => 'Metode tidak diizinkan'
    ]);
}
?>