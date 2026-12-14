<?php
require_once 'core.php';

$valid['success'] = array('success' => false, 'messages' => array(), 'order_id' => '');

if($_POST) {

	$orderDate       = date('Y-m-d', strtotime($_POST['orderDate']));
	$clientName      = $_POST['clientName'];
	$clientContact   = $_POST['clientContact'];
	$subTotalValue   = (float)$_POST['subTotalValue'];
	$vatValue        = (float)$_POST['vatValue'];
	$totalAmountValue = (float)$_POST['totalAmountValue'];
	$discount        = (float)$_POST['discount'];
	$grandTotalValue = (float)$_POST['grandTotalValue'];
	$paid            = (float)$_POST['paid'];
	$dueValue        = (float)$_POST['dueValue'];
	$paymentType     = (int)$_POST['paymentType'];
	$paymentStatus   = (int)$_POST['paymentStatus'];
	$paymentPlace    = (int)$_POST['paymentPlace'];
	$gstn            = $_POST['gstn'];
	$userid          = (int)$_SESSION['userId'];

	$stmt = $connect->prepare("INSERT INTO orders (order_date, client_name, client_contact, sub_total, vat, total_amount, discount, grand_total, paid, due, payment_type, payment_status, payment_place, gstn, order_status, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?)");
	$stmt->bind_param("sssdddddddiissi", $orderDate, $clientName, $clientContact, $subTotalValue, $vatValue, $totalAmountValue, $discount, $grandTotalValue, $paid, $dueValue, $paymentType, $paymentStatus, $paymentPlace, $gstn, $userid);

	$order_id = 0;
	if($stmt->execute()) {
		$order_id = $connect->insert_id;
		$valid['order_id'] = $order_id;
	}

	for($x = 0; $x < count($_POST['productName']); $x++) {
		$productId = (int)$_POST['productName'][$x];
		$qty       = (int)$_POST['quantity'][$x];
		$rateVal   = (float)$_POST['rateValue'][$x];
		$totalVal  = (float)$_POST['totalValue'][$x];

		$qtyStmt = $connect->prepare("SELECT quantity FROM product WHERE product_id = ?");
		$qtyStmt->bind_param("i", $productId);
		$qtyStmt->execute();
		$qtyResult = $qtyStmt->get_result()->fetch_row();

		if($qtyResult) {
			$newQty = $qtyResult[0] - $qty;

			$upStmt = $connect->prepare("UPDATE product SET quantity = ? WHERE product_id = ?");
			$upStmt->bind_param("ii", $newQty, $productId);
			$upStmt->execute();

			$itemStmt = $connect->prepare("INSERT INTO order_item (order_id, product_id, quantity, rate, total, order_item_status) VALUES (?, ?, ?, ?, ?, 1)");
			$itemStmt->bind_param("iiidd", $order_id, $productId, $qty, $rateVal, $totalVal);
			$itemStmt->execute();
		}
	}

	$valid['success'] = true;
	$valid['messages'] = "Successfully Added";

	$connect->close();

	echo json_encode($valid);

} // /if $_POST
