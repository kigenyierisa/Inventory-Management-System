<?php

require_once 'core.php';

$valid = array('success' => false, 'messages' => '');

if($_POST) {
	$productId = (int)$_POST['productId'];
	$qty       = (int)$_POST['quantity'];
	$action    = $_POST['action']; // 'add' or 'deduct'
	$userId    = (int)$_SESSION['userId'];

	if(!in_array($action, ['add', 'deduct']) || $qty < 1 || !$productId) {
		$valid['messages'] = "Invalid transaction data";
		echo json_encode($valid);
		exit;
	}

	// Get current product info
	$stmt = $connect->prepare("SELECT product_name, quantity, max_quantity FROM product WHERE product_id = ? AND status = 1");
	$stmt->bind_param("i", $productId);
	$stmt->execute();
	$product = $stmt->get_result()->fetch_assoc();

	if(!$product) {
		$valid['messages'] = "Item not found";
		echo json_encode($valid);
		exit;
	}

	$currentQty = (int)$product['quantity'];
	$maxQty     = (int)$product['max_quantity'];

	if($action == 'deduct') {
		if($qty > $currentQty) {
			$valid['messages'] = "Cannot deduct $qty — only $currentQty in stock";
			echo json_encode($valid);
			exit;
		}
		$newQty = $currentQty - $qty;
	} else {
		$newQty = $currentQty + $qty;
		// Update max_quantity if stock goes higher
		if($newQty > $maxQty) {
			$maxQty = $newQty;
		}
	}

	// Update product quantity
	$upStmt = $connect->prepare("UPDATE product SET quantity = ?, max_quantity = ? WHERE product_id = ?");
	$upStmt->bind_param("iii", $newQty, $maxQty, $productId);

	if($upStmt->execute()) {
		// Log the activity
		$logStmt = $connect->prepare("INSERT INTO activity_log (user_id, product_id, product_name, action_type, quantity) VALUES (?, ?, ?, ?, ?)");
		$logStmt->bind_param("iissi", $userId, $productId, $product['product_name'], $action, $qty);
		$logStmt->execute();

		$verb = ($action == 'deduct') ? "signed out" : "added";
		$valid['success'] = true;
		$valid['messages'] = "Successfully $verb $qty unit(s) of " . htmlspecialchars($product['product_name']) . ". New stock: $newQty";
	} else {
		$valid['messages'] = "Error processing transaction";
	}
}

$connect->close();
echo json_encode($valid);
