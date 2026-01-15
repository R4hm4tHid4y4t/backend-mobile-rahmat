<?php
// 1. Tampilkan semua error (Hapus baris ini nanti jika sudah selesai produksi)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. Masukkan file koneksi
include_once 'dbconnect.php';

// 3. Cek apakah variabel $conn tersedia dari dbconnect.php
if (!isset($conn)) {
    die("Error: Variabel koneksi (\$conn) tidak ditemukan. Cek file dbconnect.php");
}

// 4. Jalankan Query
$query = "SELECT id, name, price, promo, description, images, stock, vendors, category FROM product_items";
$result = mysqli_query($conn, $query);

// 5. Cek apakah Query berhasil
if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}

// 6. Ambil data dan ubah ke format JSON
$arrayproduct = array();
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data = array(
            'id' => $row['id'],
            'name' => $row['name'],
            'price' => $row['price'],
            'promo' => $row['promo'],
            'description' => $row['description'],
            'images' => $row['images'],
            'stock' => $row['stock'],
            'vendors' => $row['vendors'],
            'category' => $row['category']
        );
        array_push($arrayproduct, $data);
    }
}

// 7. Tampilkan JSON
header('Content-Type: application/json');
echo json_encode($arrayproduct, JSON_PRETTY_PRINT);
?>