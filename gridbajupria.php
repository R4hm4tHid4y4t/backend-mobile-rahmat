<?php
include_once 'dbconnect.php';

$stat = $conn->prepare("SELECT id, name, price, promo, description, images, stock, vendors, category FROM product_items WHERE category = 'baju pria';");
$stat->execute();
$stat->bind_result($id, $name, $price, $promo, $description, $images, $stock, $vendors, $category);

$arrayproduct = array();
while ($stat->fetch()) {
    $data = array(
        'id' => $id,
        'name' => $name,
        'price' => $price,
        'promo' => $promo,
        'description' => $description,
        'images' => $images,
        'stock' => $stock,
        'vendors' => $vendors,
        'category' => $category
    );
    array_push($arrayproduct, $data);
}

$stat->close();
$conn->close();

echo json_encode($arrayproduct);
?>