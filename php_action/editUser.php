<?php

require_once 'core.php';

$valid = array('success' => false, 'messages' => '');

if($_POST) {
	$edituserName  = $_POST['edituserName'];
	$userid        = (int)$_POST['userid'];
	$role          = (int)($_POST['editRole'] ?? 1);
	$categoryId    = (int)($_POST['editCategory'] ?? 0);

	if(!empty($_POST['editPassword'])) {
		$editPassword = password_hash($_POST['editPassword'], PASSWORD_DEFAULT);
		$stmt = $connect->prepare("UPDATE users SET username = ?, password = ?, role = ?, category_id = ? WHERE user_id = ?");
		$stmt->bind_param("ssiii", $edituserName, $editPassword, $role, $categoryId, $userid);
	} else {
		$stmt = $connect->prepare("UPDATE users SET username = ?, role = ?, category_id = ? WHERE user_id = ?");
		$stmt->bind_param("siii", $edituserName, $role, $categoryId, $userid);
	}

	if($stmt->execute()) {
		$valid['success'] = true;
		$valid['messages'] = "Successfully Updated";
	} else {
		$valid['messages'] = "Error while updating user info";
	}
}

$connect->close();
echo json_encode($valid);
