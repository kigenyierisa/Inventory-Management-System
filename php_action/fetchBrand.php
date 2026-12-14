<?php

require_once 'core.php';

$sql = "SELECT brand_id, brand_name, tel1, tel2, brand_active, brand_status FROM brands WHERE brand_status = 1";
$result = $connect->query($sql);

$output = array('data' => array());

if($result->num_rows > 0) {
	while($row = $result->fetch_array()) {
		$brandId = $row[0];
		$activeBrands = ($row[4] == 1)
			? "<label class='label label-success'>Available</label>"
			: "<label class='label label-danger'>Not Available</label>";

		$button = '<div class="btn-group">
		  <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
		    Action <span class="caret"></span>
		  </button>
		  <ul class="dropdown-menu">
		    <li><a data-toggle="modal" data-target="#editBrandModel" onclick="editBrands('.$brandId.')"><i class="glyphicon glyphicon-edit"></i> Edit</a></li>
		    <li><a data-toggle="modal" data-target="#removeMemberModal" onclick="removeBrands('.$brandId.')"><i class="glyphicon glyphicon-trash"></i> Remove</a></li>
		  </ul>
		</div>';

		$output['data'][] = array(
			htmlspecialchars($row[1]),
			htmlspecialchars($row[2] ?? ''),
			htmlspecialchars($row[3] ?? ''),
			$activeBrands,
			$button
		);
	}
}

$connect->close();

echo json_encode($output);
