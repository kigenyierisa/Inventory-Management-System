<?php require_once 'php_action/db_connect.php' ?>
<?php require_once 'includes/header.php'; ?>

<div class="row">
	<div class="col-md-12">
		<ol class="breadcrumb">
		  <li><a href="dashboard.php">Home</a></li>
		  <li class="active">Manage Users</li>
		</ol>
		<div class="panel panel-default">
			<div class="panel-heading">
				<div class="page-heading"><i class="glyphicon glyphicon-users"></i> Manage Users</div>
			</div>
			<div class="panel-body">
				<div class="remove-messages"></div>
				<div class="div-action pull pull-right" style="padding-bottom:20px;">
					<button class="btn btn-default button1" data-toggle="modal" id="addUserModalBtn" data-target="#addUserModal">
						<i class="glyphicon glyphicon-plus-sign"></i> Add User
					</button>
				</div>
				<table class="table" id="manageUserTable">
					<thead>
						<tr>
							<th>Username</th>
							<th>Role</th>
							<th>Category</th>
							<th style="width:15%;">Options</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
	</div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
    	<form class="form-horizontal" id="submitUserForm" action="php_action/createUser.php" method="POST">
	      <div class="modal-header">
	        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
	        <h4 class="modal-title"><i class="fa fa-plus"></i> Add User</h4>
	      </div>
	      <div class="modal-body" style="max-height:450px;overflow:auto;">
	      	<div id="add-user-messages"></div>

	        <div class="form-group">
	        	<label class="col-sm-3 control-label">Username:</label>
				    <div class="col-sm-9">
				      <input type="text" class="form-control" id="userName" name="userName" placeholder="Username" autocomplete="off">
				    </div>
	        </div>

	        <div class="form-group">
	        	<label class="col-sm-3 control-label">Password:</label>
				    <div class="col-sm-9">
				      <input type="password" class="form-control" id="upassword" name="upassword" placeholder="Password" autocomplete="off">
				    </div>
	        </div>

	        <div class="form-group">
	        	<label class="col-sm-3 control-label">Email:</label>
				    <div class="col-sm-9">
				      <input type="email" class="form-control" id="uemail" name="uemail" placeholder="Email (optional)" autocomplete="off">
				    </div>
	        </div>

	        <div class="form-group">
	        	<label class="col-sm-3 control-label">Role:</label>
				    <div class="col-sm-9">
				      <select class="form-control" id="urole" name="urole">
				      	<option value="1">Admin</option>
				      	<option value="2">Regular User</option>
				      </select>
				    </div>
	        </div>

	        <div class="form-group" id="categoryGroup" style="display:none;">
	        	<label class="col-sm-3 control-label">Category:</label>
				    <div class="col-sm-9">
				      <select class="form-control" id="ucategory" name="ucategory">
				      	<option value="">~~SELECT~~</option>
				      	<?php
				      	$sql = "SELECT categories_id, categories_name FROM categories WHERE categories_status = 1 AND categories_active = 1";
							$result = $connect->query($sql);
							while($row = $result->fetch_array()) {
								echo "<option value='".$row[0]."'>".htmlspecialchars($row[1])."</option>";
							}
				      	?>
				      </select>
				    </div>
	        </div>

	      </div>
	      <div class="modal-footer">
	        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
	        <button type="submit" class="btn btn-primary" id="createUserBtn" data-loading-text="Loading...">Save Changes</button>
	      </div>
     	</form>
    </div>
  </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        <h4 class="modal-title"><i class="fa fa-edit"></i> Edit User</h4>
      </div>
      <div class="modal-body" style="max-height:450px;overflow:auto;">
      	<div class="div-loading"><i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i></div>
      	<div class="div-result">
      		<form class="form-horizontal" id="editUserForm" action="php_action/editUser.php" method="POST">
      		<br>
      		<div id="edit-user-messages"></div>

      		<div class="form-group">
	        	<label class="col-sm-3 control-label">Username:</label>
				    <div class="col-sm-9">
				      <input type="text" class="form-control" id="edituserName" name="edituserName" autocomplete="off">
				    </div>
	        </div>

	        <div class="form-group">
	        	<label class="col-sm-3 control-label">Password:</label>
				    <div class="col-sm-9">
				      <input type="password" class="form-control" id="editPassword" name="editPassword" placeholder="Leave blank to keep current" autocomplete="off">
				    </div>
	        </div>

	        <div class="form-group">
	        	<label class="col-sm-3 control-label">Role:</label>
				    <div class="col-sm-9">
				      <select class="form-control" id="editRole" name="editRole">
				      	<option value="1">Admin</option>
				      	<option value="2">Regular User</option>
				      </select>
				    </div>
	        </div>

	        <div class="form-group" id="editCategoryGroup" style="display:none;">
	        	<label class="col-sm-3 control-label">Category:</label>
				    <div class="col-sm-9">
				      <select class="form-control" id="editCategory" name="editCategory">
				      	<option value="">~~SELECT~~</option>
				      	<?php
				      	$sql = "SELECT categories_id, categories_name FROM categories WHERE categories_status = 1 AND categories_active = 1";
							$result = $connect->query($sql);
							while($row = $result->fetch_array()) {
								echo "<option value='".$row[0]."'>".htmlspecialchars($row[1])."</option>";
							}
				      	?>
				      </select>
				    </div>
	        </div>

	        <div class="modal-footer editUserFooter">
	        	<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
	        	<button type="submit" class="btn btn-success" id="editUserBtn" data-loading-text="Loading...">Save Changes</button>
	        </div>
      		</form>
      	</div>
      </div>
    </div>
  </div>
</div>

<!-- Remove User Modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="removeUserModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        <h4 class="modal-title"><i class="glyphicon glyphicon-trash"></i> Remove User</h4>
      </div>
      <div class="modal-body">
      	<div class="removeUserMessages"></div>
        <p>Do you really want to remove this user?</p>
      </div>
      <div class="modal-footer removeUserFooter">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-danger" id="removeUserBtn" data-loading-text="Loading...">Remove</button>
      </div>
    </div>
  </div>
</div>

<script src="custom/js/user.js"></script>

<?php require_once 'includes/footer.php'; ?>
