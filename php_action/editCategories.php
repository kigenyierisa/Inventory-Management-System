<?php

require_once 'core.php';

$valid['success'] = array('success' => false, 'messages' => array());

if($_POST) {

	$categoriesName   = $_POST['editCategoriesName'];
	$categoriesStatus = (int)$_POST['editCategoriesStatus'];
	$categoriesId     = (int)$_POST['editCategoriesId'];

	$stmt = $connect->prepare("UPDATE categories SET categories_name = ?, categories_active = ? WHERE categories_id = ?");
	$stmt->bind_param("sii", $categoriesName, $categoriesStatus, $categoriesId);

	if($stmt->execute()) {
		$valid['success'] = true;
		$valid['messages'] = "Successfully Updated";
	} else {
		$valid['success'] = false;
		$valid['messages'] = "Error while updating the category";
	}

	$connect->close();

	echo json_encode($valid);

} // /if $_POST
