<?php

require_once 'core.php';

$userid = (int)$_POST['userid'];

$stmt = $connect->prepare("SELECT user_id, username, role, category_id FROM users WHERE user_id = ?");
$stmt->bind_param("i", $userid);
$stmt->execute();
$result = $stmt->get_result();

$row = null;
if($result->num_rows > 0) {
	$row = $result->fetch_assoc();
}

$connect->close();
echo json_encode($row);
