<?php

require_once 'core.php';

$valid['success'] = array('success' => false, 'messages' => array());

$productId = (int)$_POST['productId'];

if($productId) {
	$stmt = $connect->prepare("UPDATE product SET active = 2, status = 2 WHERE product_id = ?");
	$stmt->bind_param("i", $productId);

	if($stmt->execute()) {
		$valid['success'] = true;
		$valid['messages'] = "Successfully Removed";
	} else {
		$valid['success'] = false;
		$valid['messages'] = "Error while removing the product";
	}

	$connect->close();

	echo json_encode($valid);
}
