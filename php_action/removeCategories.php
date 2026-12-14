<?php

require_once 'core.php';

$valid['success'] = array('success' => false, 'messages' => array());

$categoriesId = (int)$_POST['categoriesId'];

if($categoriesId) {
	$stmt = $connect->prepare("UPDATE categories SET categories_status = 2 WHERE categories_id = ?");
	$stmt->bind_param("i", $categoriesId);

	if($stmt->execute()) {
		$valid['success'] = true;
		$valid['messages'] = "Successfully Removed";
	} else {
		$valid['success'] = false;
		$valid['messages'] = "Error while removing the category";
	}

	$connect->close();

	echo json_encode($valid);
}
