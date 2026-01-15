<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $user_id = mysqli_real_escape_string($conn, $data['user_id']);
    $product_id = mysqli_real_escape_string($conn, $data['product_id']);
    $quantity = isset($data['quantity']) ? (int)$data['quantity'] : 1;
    
    // Validasi input
    if (empty($user_id) || empty($product_id)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Data tidak lengkap'
        ]);
        exit;
    }
    
    // Cek apakah produk sudah ada di cart
    $check_query = "SELECT * FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Update quantity jika sudah ada
        $update_query = "UPDATE cart SET quantity = quantity + $quantity 
                        WHERE user_id = '$user_id' AND product_id = '$product_id'";
        
        if (mysqli_query($conn, $update_query)) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Jumlah produk di keranjang diperbarui'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal memperbarui keranjang'
            ]);
        }
    } else {
        // Insert baru jika belum ada
        $insert_query = "INSERT INTO cart (user_id, product_id, quantity) 
                        VALUES ('$user_id', '$product_id', '$quantity')";
        
        if (mysqli_query($conn, $insert_query)) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Produk ditambahkan ke keranjang'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal menambahkan ke keranjang'
            ]);
        }
    }
    
    mysqli_close($conn);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Method tidak diizinkan'
    ]);
}
?>
