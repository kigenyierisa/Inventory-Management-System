<?php

require_once 'core.php';

$valid['success'] = array('success' => false, 'messages' => array());

$brandId = (int)$_POST['brandId'];

if($brandId) {
	$stmt = $connect->prepare("UPDATE brands SET brand_status = 2 WHERE brand_id = ?");
	$stmt->bind_param("i", $brandId);

	if($stmt->execute()) {
		$valid['success'] = true;
		$valid['messages'] = "Successfully Removed";
	} else {
		$valid['success'] = false;
		$valid['messages'] = "Error while removing the brand";
	}

	$connect->close();

	echo json_encode($valid);
}
