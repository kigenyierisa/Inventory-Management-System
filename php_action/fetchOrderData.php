<?php

require_once 'core.php';

$orderId = (int)$_POST['orderId'];

$valid = array('order' => array(), 'order_item' => array());

$stmt = $connect->prepare("SELECT orders.order_id, orders.order_date, orders.client_name, orders.client_contact, orders.sub_total, orders.vat, orders.total_amount, orders.discount, orders.grand_total, orders.paid, orders.due, orders.payment_type, orders.payment_status FROM orders WHERE orders.order_id = ?");
$stmt->bind_param("i", $orderId);
$stmt->execute();
$result = $stmt->get_result();

$valid['order'] = $result->fetch_row();

$connect->close();

echo json_encode($valid);
