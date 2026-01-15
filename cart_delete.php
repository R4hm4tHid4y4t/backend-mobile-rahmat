<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: DELETE, POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] == 'DELETE' || $_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $cart_id = mysqli_real_escape_string($conn, $data['cart_id']);
    
    if (empty($cart_id)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Cart ID tidak ditemukan'
        ]);
        exit;
    }
    
    $delete_query = "DELETE FROM cart WHERE id = '$cart_id'";
    
    if (mysqli_query($conn, $delete_query)) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Produk dihapus dari keranjang'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal menghapus produk'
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
