<?php

require_once 'core.php';

$valid['success'] = array('success' => false, 'messages' => array());

if($_POST) {
	$orderId       = (int)$_POST['orderId'];
	$payAmount     = (float)$_POST['payAmount'];
	$paymentType   = (int)$_POST['paymentType'];
	$paymentStatus = (int)$_POST['paymentStatus'];
	$paidAmount    = (float)$_POST['paidAmount'];
	$grandTotal    = (float)$_POST['grandTotal'];

	$updatePaidAmount = $payAmount + $paidAmount;
	$updateDue        = $grandTotal - $updatePaidAmount;

	$stmt = $connect->prepare("UPDATE orders SET paid = ?, due = ?, payment_type = ?, payment_status = ? WHERE order_id = ?");
	$stmt->bind_param("ddiii", $updatePaidAmount, $updateDue, $paymentType, $paymentStatus, $orderId);

	if($stmt->execute()) {
		$valid['success'] = true;
		$valid['messages'] = "Successfully Updated";
	} else {
		$valid['success'] = false;
		$valid['messages'] = "Error while updating payment info";
	}

	$connect->close();

	echo json_encode($valid);

} // /if $_POST
