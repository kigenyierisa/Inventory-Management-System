<?php

require_once 'core.php';

$valid['success'] = array('success' => false, 'messages' => array());

$orderId = (int)$_POST['orderId'];

if($orderId) {
	$stmt1 = $connect->prepare("UPDATE orders SET order_status = 2 WHERE order_id = ?");
	$stmt1->bind_param("i", $orderId);

	$stmt2 = $connect->prepare("UPDATE order_item SET order_item_status = 2 WHERE order_id = ?");
	$stmt2->bind_param("i", $orderId);

	if($stmt1->execute() && $stmt2->execute()) {
		$valid['success'] = true;
		$valid['messages'] = "Successfully Removed";
	} else {
		$valid['success'] = false;
		$valid['messages'] = "Error while removing the order";
	}

	$connect->close();

	echo json_encode($valid);
}
