<?php
include_once 'dbconnect.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';

// Mengubah nama tabel menjadi product_items
$sql = "SELECT * FROM product_items WHERE name LIKE '%$search%'";
$exec = mysqli_query($conn, $sql);

$itemproduct = array();
if ($exec && mysqli_num_rows($exec) > 0) {
    while ($rows = mysqli_fetch_assoc($exec)) {
        $itemproduct[] = $rows;
    }
} 

header('Content-Type: application/json');
echo json_encode($itemproduct);
$conn->close();
?>