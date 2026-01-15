<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] == 'GET' || $_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = isset($_GET['user_id']) ? mysqli_real_escape_string($conn, $_GET['user_id']) : 
                (isset($_POST['user_id']) ? mysqli_real_escape_string($conn, $_POST['user_id']) : '');
    
    if (empty($user_id)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'User ID tidak ditemukan'
        ]);
        exit;
    }
    
    $query = "SELECT c.id, c.quantity, c.created_at,
                     p.id as product_id, p.name, p.price, p.promo, 
                     p.images, p.stock, p.vendors
              FROM cart c
              INNER JOIN product_items p ON c.product_id = p.id
              WHERE c.user_id = '$user_id'
              ORDER BY c.created_at DESC";
    
    $result = mysqli_query($conn, $query);
    
    if ($result) {
        $cart_items = array();
        $total_price = 0;
        
        while ($row = mysqli_fetch_assoc($result)) {
            $item_price = $row['promo'] > 0 ? $row['promo'] : $row['price'];
            $subtotal = $item_price * $row['quantity'];
            $total_price += $subtotal;
            
            $row['subtotal'] = $subtotal;
            $cart_items[] = $row;
        }
        
        echo json_encode([
            'status' => 'success',
            'data' => $cart_items,
            'total_items' => count($cart_items),
            'total_price' => $total_price
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal mengambil data keranjang'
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
