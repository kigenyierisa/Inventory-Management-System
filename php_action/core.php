<?php

session_start();

require_once 'db_connect.php';

if(!$_SESSION['userId']) {
	header('location:'.$store_url);
	exit;
}

// Load role/category into session if not already set
if(!isset($_SESSION['userRole'])) {
	$uid = (int)$_SESSION['userId'];
	$rs = $connect->prepare("SELECT role, category_id FROM users WHERE user_id = ?");
	$rs->bind_param("i", $uid);
	$rs->execute();
	$rd = $rs->get_result()->fetch_assoc();
	$_SESSION['userRole']     = (int)($rd['role'] ?? 1);
	$_SESSION['userCategory'] = (int)($rd['category_id'] ?? 0);
}

function isAdmin() {
	return isset($_SESSION['userRole']) && $_SESSION['userRole'] == 1;
}

function formatCurrency($amount) {
	global $currency;
	return $currency . ' ' . number_format($amount, 2);
}
