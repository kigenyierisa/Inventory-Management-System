<?php

require_once 'core.php';

$categoryFilter = "";
if(!isAdmin() && $_SESSION['userCategory'] > 0) {
	$catId = (int)$_SESSION['userCategory'];
	$categoryFilter = " AND product.categories_id = $catId";
}

$sql = "SELECT product.product_id, product.product_name, product.quantity, product.max_quantity,
	brands.brand_name, categories.categories_name
	FROM product
	INNER JOIN brands ON product.brand_id = brands.brand_id
	INNER JOIN categories ON product.categories_id = categories.categories_id
	WHERE product.status = 1$categoryFilter";

$result = $connect->query($sql);

$output = array('data' => array());

if($result->num_rows > 0) {
	while($row = $result->fetch_array()) {
		$productId  = $row[0];
		$qty        = (int)$row[2];
		$maxQty     = (int)$row[3];

		// Percentage-based status label
		if($maxQty > 0) {
			$pct = $qty / $maxQty;
			if($pct < 0.05) {
				$statusLabel = "<label class='label label-danger'>Critically Low</label>";
			} elseif($pct < 0.20) {
				$statusLabel = "<label class='label' style='background-color:#b8860b;color:white;'>Low Stock</label>";
			} else {
				$statusLabel = "<label class='label label-success'>Available</label>";
			}
		} else {
			$statusLabel = "<label class='label label-success'>Available</label>";
		}

		$button = '<div class="btn-group">
		  <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
		    Action <span class="caret"></span>
		  </button>
		  <ul class="dropdown-menu">
		    <li><a data-toggle="modal" data-target="#editProductModal" onclick="editProduct('.$productId.')"><i class="glyphicon glyphicon-edit"></i> Edit</a></li>
		    <li><a data-toggle="modal" data-target="#removeProductModal" onclick="removeProduct('.$productId.')"><i class="glyphicon glyphicon-trash"></i> Remove</a></li>
		  </ul>
		</div>';

		$output['data'][] = array(
			htmlspecialchars($row[1]),
			$qty,
			htmlspecialchars($row[4]),
			htmlspecialchars($row[5]),
			$statusLabel,
			$button
		);
	}
}

$connect->close();
echo json_encode($output);
