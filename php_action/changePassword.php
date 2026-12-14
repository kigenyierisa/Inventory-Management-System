<?php

require_once 'core.php';

if($_POST) {

	$valid['success'] = array('success' => false, 'messages' => array());

	$currentPassword = $_POST['password'];
	$newPassword     = $_POST['npassword'];
	$conformPassword = $_POST['cpassword'];
	$userId          = (int)$_POST['user_id'];

	$stmt = $connect->prepare("SELECT password FROM users WHERE user_id = ?");
	$stmt->bind_param("i", $userId);
	$stmt->execute();
	$result = $stmt->get_result()->fetch_assoc();

	$stored = $result['password'];

	// Support both legacy md5 and bcrypt hashes
	if(strlen($stored) == 32) {
		$currentValid = (md5($currentPassword) === $stored);
	} else {
		$currentValid = password_verify($currentPassword, $stored);
	}

	if($currentValid) {
		if($newPassword === $conformPassword) {
			$newHash = password_hash($newPassword, PASSWORD_DEFAULT);
			$upStmt = $connect->prepare("UPDATE users SET password = ? WHERE user_id = ?");
			$upStmt->bind_param("si", $newHash, $userId);

			if($upStmt->execute()) {
				$valid['success'] = true;
				$valid['messages'] = "Successfully Updated";
			} else {
				$valid['success'] = false;
				$valid['messages'] = "Error while updating the password";
			}
		} else {
			$valid['success'] = false;
			$valid['messages'] = "New password does not match with Confirm password";
		}
	} else {
		$valid['success'] = false;
		$valid['messages'] = "Current password is incorrect";
	}

	$connect->close();

	echo json_encode($valid);
}
