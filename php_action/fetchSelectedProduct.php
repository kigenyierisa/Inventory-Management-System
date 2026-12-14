<?php

require_once 'core.php';

$productId = (int)$_POST['productId'];

$stmt = $connect->prepare("SELECT product_id, product_name, product_image, brand_id, categories_id, quantity, rate, active, status FROM product WHERE product_id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result();

$row = null;
if($result->num_rows > 0) {
	$row = $result->fetch_array();
}

$connect->close();

echo json_encode($row);
