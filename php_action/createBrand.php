<?php

require_once 'core.php';

$valid['success'] = array('success' => false, 'messages' => array());

if($_POST) {

	$brandName   = $_POST['brandName'];
	$brandTel1   = $_POST['brandTel1'] ?? '';
	$brandTel2   = $_POST['brandTel2'] ?? '';
	$brandStatus = (int)$_POST['brandStatus'];

	$stmt = $connect->prepare("INSERT INTO brands (brand_name, tel1, tel2, brand_active, brand_status) VALUES (?, ?, ?, ?, 1)");
	$stmt->bind_param("sssi", $brandName, $brandTel1, $brandTel2, $brandStatus);

	if($stmt->execute()) {
		$valid['success'] = true;
		$valid['messages'] = "Successfully Added";
	} else {
		$valid['success'] = false;
		$valid['messages'] = "Error while adding the supplier";
	}

	$connect->close();

	echo json_encode($valid);

}
