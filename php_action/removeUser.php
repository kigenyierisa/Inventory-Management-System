<?php

require_once 'core.php';

$valid['success'] = array('success' => false, 'messages' => array());

$userid = (int)$_POST['userid'];

if($userid) {
	$stmt = $connect->prepare("DELETE FROM users WHERE user_id = ?");
	$stmt->bind_param("i", $userid);

	if($stmt->execute()) {
		$valid['success'] = true;
		$valid['messages'] = "Successfully Removed";
	} else {
		$valid['success'] = false;
		$valid['messages'] = "Error while removing the user";
	}

	$connect->close();
	echo json_encode($valid);
}
