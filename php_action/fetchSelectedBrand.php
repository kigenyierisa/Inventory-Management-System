<?php

require_once 'core.php';

$brandId = (int)$_POST['brandId'];

$stmt = $connect->prepare("SELECT brand_id, brand_name, tel1, tel2, brand_active, brand_status FROM brands WHERE brand_id = ?");
$stmt->bind_param("i", $brandId);
$stmt->execute();
$result = $stmt->get_result();

$row = null;
if($result->num_rows > 0) {
	$row = $result->fetch_assoc();
}

$connect->close();

echo json_encode($row);
