<?php

require_once 'core.php';

if($_POST) {

	$startDate  = $_POST['startDate'];
	$date       = DateTime::createFromFormat('m/d/Y', $startDate);
	$start_date = $date->format("Y-m-d");

	$endDate  = $_POST['endDate'];
	$format   = DateTime::createFromFormat('m/d/Y', $endDate);
	$end_date = $format->format("Y-m-d");

	$stmt = $connect->prepare("SELECT order_date, client_name, client_contact, grand_total FROM orders WHERE order_date >= ? AND order_date <= ? AND order_status = 1");
	$stmt->bind_param("ss", $start_date, $end_date);
	$stmt->execute();
	$query = $stmt->get_result();

	$table = '<table border="1" cellspacing="0" cellpadding="0" style="width:100%;">
		<tr>
			<th>Order Date</th>
			<th>Client Name</th>
			<th>Contact</th>
			<th>Grand Total</th>
		</tr>';

	$totalAmount = 0;
	while($result = $query->fetch_assoc()) {
		$table .= '<tr>
				<td><center>'.htmlspecialchars($result['order_date']).'</center></td>
				<td><center>'.htmlspecialchars($result['client_name']).'</center></td>
				<td><center>'.htmlspecialchars($result['client_contact']).'</center></td>
				<td><center>'.(float)$result['grand_total'].'</center></td>
			</tr>';
		$totalAmount = $totalAmount + $result['grand_total'];
	}

	$table .= '
		<tr>
			<td colspan="3"><center>Total Amount</center></td>
			<td><center>'.$totalAmount.'</center></td>
		</tr>
	</table>';

	echo $table;

}
