<?php

require_once 'core.php';

$sql = "SELECT users.user_id, users.username, users.role, users.category_id, categories.categories_name
	FROM users
	LEFT JOIN categories ON users.category_id = categories.categories_id";
$result = $connect->query($sql);

$output = array('data' => array());
if($result->num_rows > 0) {
	while($row = $result->fetch_array()) {
		$userid   = $row[0];
		$roleLabel = ($row[2] == 1)
			? "<label class='label label-primary'>Admin</label>"
			: "<label class='label label-default'>Regular</label>";
		$categoryName = $row[4] ? htmlspecialchars($row[4]) : '<span class="text-muted">—</span>';

		$button = '<div class="btn-group">
		  <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
		    Action <span class="caret"></span>
		  </button>
		  <ul class="dropdown-menu">
		    <li><a data-toggle="modal" data-target="#editUserModal" onclick="editUser('.$userid.')"><i class="glyphicon glyphicon-edit"></i> Edit</a></li>
		    <li><a data-toggle="modal" data-target="#removeUserModal" onclick="removeUser('.$userid.')"><i class="glyphicon glyphicon-trash"></i> Remove</a></li>
		  </ul>
		</div>';

		$output['data'][] = array(
			htmlspecialchars($row[1]),
			$roleLabel,
			$categoryName,
			$button
		);
	}
}

$connect->close();
echo json_encode($output);
