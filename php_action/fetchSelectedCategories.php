<?php

require_once 'core.php';

$categoriesId = (int)$_POST['categoriesId'];

$stmt = $connect->prepare("SELECT categories_id, categories_name, categories_active, categories_status FROM categories WHERE categories_id = ?");
$stmt->bind_param("i", $categoriesId);
$stmt->execute();
$result = $stmt->get_result();

$row = null;
if($result->num_rows > 0) {
	$row = $result->fetch_array();
}

$connect->close();

echo json_encode($row);
