<?php

require_once 'core.php';

$valid['success'] = array('success' => false, 'messages' => array());

if($_POST) {
	$orderId          = (int)$_POST['orderId'];
	$orderDate        = date('Y-m-d', strtotime($_POST['orderDate']));
	$clientName       = $_POST['clientName'];
	$clientContact    = $_POST['clientContact'];
	$subTotalValue    = (float)$_POST['subTotalValue'];
	$vatValue         = (float)$_POST['vatValue'];
	$totalAmountValue = (float)$_POST['totalAmountValue'];
	$discount         = (float)$_POST['discount'];
	$grandTotalValue  = (float)$_POST['grandTotalValue'];
	$paid             = (float)$_POST['paid'];
	$dueValue         = (float)$_POST['dueValue'];
	$paymentType      = (int)$_POST['paymentType'];
	$paymentStatus    = (int)$_POST['paymentStatus'];
	$paymentPlace     = (int)$_POST['paymentPlace'];
	$gstn             = $_POST['gstn'];
	$userid           = (int)$_SESSION['userId'];

	$stmt = $connect->prepare("UPDATE orders SET order_date = ?, client_name = ?, client_contact = ?, sub_total = ?, vat = ?, total_amount = ?, discount = ?, grand_total = ?, paid = ?, due = ?, payment_type = ?, payment_status = ?, order_status = 1, user_id = ?, payment_place = ?, gstn = ? WHERE order_id = ?");
	$stmt->bind_param("sssdddddddiiiisi", $orderDate, $clientName, $clientContact, $subTotalValue, $vatValue, $totalAmountValue, $discount, $grandTotalValue, $paid, $dueValue, $paymentType, $paymentStatus, $userid, $paymentPlace, $gstn, $orderId);
	$stmt->execute();

	// Restore product quantities from existing order items
	for($x = 0; $x < count($_POST['productName']); $x++) {
		$productId = (int)$_POST['productName'][$x];

		$qtyStmt = $connect->prepare("SELECT product.quantity FROM product WHERE product.product_id = ?");
		$qtyStmt->bind_param("i", $productId);
		$qtyStmt->execute();
		$qtyResult = $qtyStmt->get_result()->fetch_row();

		$itemStmt = $connect->prepare("SELECT quantity FROM order_item WHERE order_id = ?");
		$itemStmt->bind_param("i", $orderId);
		$itemStmt->execute();
		$itemData = $itemStmt->get_result()->fetch_row();

		if($qtyResult && $itemData) {
			$restoredQty = $qtyResult[0] + $itemData[0];
			$upStmt = $connect->prepare("UPDATE product SET quantity = ? WHERE product_id = ?");
			$upStmt->bind_param("ii", $restoredQty, $productId);
			$upStmt->execute();
		}
	}

	// Remove old order items
	$delStmt = $connect->prepare("DELETE FROM order_item WHERE order_id = ?");
	$delStmt->bind_param("i", $orderId);
	$delStmt->execute();

	// Insert updated order items and deduct stock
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
			$itemStmt->bind_param("iiidd", $orderId, $productId, $qty, $rateVal, $totalVal);
			$itemStmt->execute();
		}
	}

	$valid['success'] = true;
	$valid['messages'] = "Successfully Updated";

	$connect->close();

	echo json_encode($valid);

} // /if $_POST
