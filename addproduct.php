<?php
include 'dbconnect.php';

// Menerima input data
$name = $_POST['name'];
$price = $_POST['price'];
$promo = $_POST['promo'];
$description = $_POST['description'];
$images = $_POST['image']; // Di postman/form key-nya 'image', tapi masuk ke DB 'images'
$stock = isset($_POST['stock']) ? $_POST['stock'] : 0; // Default 0 jika tidak diisi
$vendors = isset($_POST['vendors']) ? $_POST['vendors'] : '-';
$category = isset($_POST['category']) ? $_POST['category'] : 'electronic'; // Default electronic

// Validasi data
if(!$name || !$price || !$description || !$images ){
    echo json_encode(array('message'=> 'Semua data utama harus diisi'));
} else {
    // Query insert disesuaikan dengan tabel product_items
    $query = "INSERT INTO product_items (name, price, promo, description, images, stock, vendors, category)
              VALUES ('$name', '$price', '$promo', '$description', '$images', '$stock', '$vendors', '$category')";
    
    $execute = mysqli_query($conn, $query);
    
    if($execute){
        echo json_encode(array('message'=> 'Product baru berhasil ditambahkan'));
    } else {
        echo json_encode(array('message'=> 'Product baru gagal ditambahkan: ' . mysqli_error($conn)));
    }
}
?>