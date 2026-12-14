<?php

require_once 'core.php';

$valid = array('success' => false, 'messages' => '');

if($_POST) {
	$productId    = (int)$_POST['productId'];
	$productName  = $_POST['editProductName'];
	$quantity     = (int)$_POST['editQuantity'];
	$brandId      = (int)$_POST['editBrandName'];
	$categoryId   = (int)$_POST['editCategoryName'];

	// If new quantity > current max_quantity, update max_quantity too
	$stmt = $connect->prepare("UPDATE product SET product_name = ?, brand_id = ?, categories_id = ?, quantity = ?, max_quantity = GREATEST(max_quantity, ?), active = 1, status = 1 WHERE product_id = ?");
	$stmt->bind_param("siiiii", $productName, $brandId, $categoryId, $quantity, $quantity, $productId);

	if($stmt->execute()) {
		$valid['success'] = true;
		$valid['messages'] = "Successfully Updated";
	} else {
		$valid['messages'] = "Error while updating item info";
	}
}

$connect->close();
echo json_encode($valid);
