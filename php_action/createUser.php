<?php

require_once 'core.php';

$valid = array('success' => false, 'messages' => '');

if($_POST) {

	$userName   = $_POST['userName'];
	$upassword  = password_hash($_POST['upassword'], PASSWORD_DEFAULT);
	$uemail     = $_POST['uemail'] ?? '';
	$role       = (int)($_POST['urole'] ?? 1);
	$categoryId = (int)($_POST['ucategory'] ?? 0);

	$stmt = $connect->prepare("INSERT INTO users (username, password, email, role, category_id) VALUES (?, ?, ?, ?, ?)");
	$stmt->bind_param("sssii", $userName, $upassword, $uemail, $role, $categoryId);

	if($stmt->execute()) {
		$valid['success'] = true;
		$valid['messages'] = "Successfully Added";
	} else {
		$valid['messages'] = "Error while adding the user";
	}
}

$connect->close();
echo json_encode($valid);
