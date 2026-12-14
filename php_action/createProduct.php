<?php

require_once 'core.php';

$valid = array('success' => false, 'messages' => '');

if($_POST) {

	$productName  = $_POST['productName'];
	$quantity     = (int)$_POST['quantity'];
	$brandId      = (int)$_POST['brandName'];
	$categoryId   = (int)$_POST['categoryName'];

	// max_quantity = initial quantity on creation
	$stmt = $connect->prepare("INSERT INTO product (product_name, product_image, brand_id, categories_id, quantity, max_quantity, rate, active, status) VALUES (?, '', ?, ?, ?, ?, 0, 1, 1)");
	$stmt->bind_param("siiii", $productName, $brandId, $categoryId, $quantity, $quantity);

	if($stmt->execute()) {
		$valid['success'] = true;
		$valid['messages'] = "Successfully Added";
	} else {
		$valid['messages'] = "Error while adding the item";
	}

	$connect->close();
	echo json_encode($valid);

}
