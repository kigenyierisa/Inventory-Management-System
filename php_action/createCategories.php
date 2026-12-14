<?php

require_once 'core.php';

$valid['success'] = array('success' => false, 'messages' => array());

if($_POST) {

	$categoriesName   = $_POST['categoriesName'];
	$categoriesStatus = (int)$_POST['categoriesStatus'];

	$stmt = $connect->prepare("INSERT INTO categories (categories_name, categories_active, categories_status) VALUES (?, ?, 1)");
	$stmt->bind_param("si", $categoriesName, $categoriesStatus);

	if($stmt->execute()) {
		$valid['success'] = true;
		$valid['messages'] = "Successfully Added";
	} else {
		$valid['success'] = false;
		$valid['messages'] = "Error while adding the category";
	}

	$connect->close();

	echo json_encode($valid);

} // /if $_POST
