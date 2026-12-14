<?php

require_once 'core.php';

$valid['success'] = array('success' => false, 'messages' => array());

if($_POST) {

	$brandName   = $_POST['editBrandName'];
	$brandTel1   = $_POST['editBrandTel1'] ?? '';
	$brandTel2   = $_POST['editBrandTel2'] ?? '';
	$brandStatus = (int)$_POST['editBrandStatus'];
	$brandId     = (int)$_POST['brandId'];

	$stmt = $connect->prepare("UPDATE brands SET brand_name = ?, tel1 = ?, tel2 = ?, brand_active = ? WHERE brand_id = ?");
	$stmt->bind_param("sssii", $brandName, $brandTel1, $brandTel2, $brandStatus, $brandId);

	if($stmt->execute()) {
		$valid['success'] = true;
		$valid['messages'] = "Successfully Updated";
	} else {
		$valid['success'] = false;
		$valid['messages'] = "Error while updating the supplier";
	}

	$connect->close();

	echo json_encode($valid);

}
