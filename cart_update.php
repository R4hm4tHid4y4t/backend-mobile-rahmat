<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, PUT');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' || $_SERVER['REQUEST_METHOD'] == 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $cart_id = mysqli_real_escape_string($conn, $data['cart_id']);
    $quantity = (int)$data['quantity'];
    
    if (empty($cart_id) || $quantity < 1) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Data tidak valid'
        ]);
        exit;
    }
    
    $update_query = "UPDATE cart SET quantity = $quantity WHERE id = '$cart_id'";
    
    if (mysqli_query($conn, $update_query)) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Jumlah produk diperbarui'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal memperbarui jumlah produk'
        ]);
    }
    
    mysqli_close($conn);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Method tidak diizinkan'
    ]);
}
?>
