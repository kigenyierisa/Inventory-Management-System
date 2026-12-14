<?php require_once 'php_action/db_connect.php' ?>
<?php require_once 'includes/header.php'; ?>

<div class="row">
	<div class="col-md-12">
		<ol class="breadcrumb">
		  <li><a href="dashboard.php">Home</a></li>
		  <li class="active">Items</li>
		</ol>
		<div class="panel panel-default">
			<div class="panel-heading">
				<div class="page-heading"><i class="glyphicon glyphicon-list"></i> Manage Items</div>
			</div>
			<div class="panel-body">
				<div class="remove-messages"></div>
				<div class="div-action pull pull-right" style="padding-bottom:20px;">
					<button class="btn btn-default button1" data-toggle="modal" id="addProductModalBtn" data-target="#addProductModal">
						<i class="glyphicon glyphicon-plus-sign"></i> Add Item
					</button>
				</div>
				<table class="table" id="manageProductTable">
					<thead>
						<tr>
							<th>Item Name</th>
							<th>Qty Available</th>
							<th>Supplier</th>
							<th>Category</th>
							<th>Status</th>
							<th style="width:15%;">Options</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
	</div>
</div>

<!-- Add Item Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
    	<form class="form-horizontal" id="submitProductForm" action="php_action/createProduct.php" method="POST">
	      <div class="modal-header">
	        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
	        <h4 class="modal-title"><i class="fa fa-plus"></i> Add Item</h4>
	      </div>
	      <div class="modal-body" style="max-height:450px;overflow:auto;">
	      	<div id="add-product-messages"></div>

	        <div class="form-group">
	        	<label class="col-sm-3 control-label">Item Name:</label>
				    <div class="col-sm-9">
				      <input type="text" class="form-control" id="productName" name="productName" placeholder="Item Name" autocomplete="off">
				    </div>
	        </div>

	        <div class="form-group">
	        	<label class="col-sm-3 control-label">Qty Available:</label>
				    <div class="col-sm-9">
				      <input type="number" class="form-control" id="quantity" name="quantity" placeholder="Quantity" autocomplete="off" min="0">
				    </div>
	        </div>

	        <div class="form-group">
	        	<label class="col-sm-3 control-label">Supplier:</label>
				    <div class="col-sm-9">
				      <select class="form-control" id="brandName" name="brandName">
				      	<option value="">~~SELECT~~</option>
				      	<?php
				      	$sql = "SELECT brand_id, brand_name FROM brands WHERE brand_status = 1 AND brand_active = 1";
							$result = $connect->query($sql);
							while($row = $result->fetch_array()) {
								echo "<option value='".$row[0]."'>".htmlspecialchars($row[1])."</option>";
							}
				      	?>
				      </select>
				    </div>
	        </div>

	        <div class="form-group">
	        	<label class="col-sm-3 control-label">Category:</label>
				    <div class="col-sm-9">
				      <select class="form-control" id="categoryName" name="categoryName">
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
	        <button type="submit" class="btn btn-primary" id="createProductBtn" data-loading-text="Loading...">Save Changes</button>
	      </div>
     	</form>
    </div>
  </div>
</div>

<!-- Edit Item Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
	      <div class="modal-header">
	        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
	        <h4 class="modal-title"><i class="fa fa-edit"></i> Edit Item</h4>
	      </div>
	      <div class="modal-body" style="max-height:450px;overflow:auto;">
	      	<div class="div-loading"><i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i></div>
	      	<div class="div-result">
	      		<form class="form-horizontal" id="editProductForm" action="php_action/editProduct.php" method="POST">
	      		<br>
	      		<div id="edit-product-messages"></div>

	      		<div class="form-group">
	        		<label class="col-sm-3 control-label">Item Name:</label>
					    <div class="col-sm-9">
					      <input type="text" class="form-control" id="editProductName" name="editProductName" autocomplete="off">
					    </div>
	        	</div>

	        	<div class="form-group">
	        		<label class="col-sm-3 control-label">Qty Available:</label>
					    <div class="col-sm-9">
					      <input type="number" class="form-control" id="editQuantity" name="editQuantity" autocomplete="off" min="0">
					    </div>
	        	</div>

	        	<div class="form-group">
	        		<label class="col-sm-3 control-label">Supplier:</label>
					    <div class="col-sm-9">
					      <select class="form-control" id="editBrandName" name="editBrandName">
					      	<option value="">~~SELECT~~</option>
					      	<?php
					      	$sql = "SELECT brand_id, brand_name FROM brands WHERE brand_status = 1 AND brand_active = 1";
								$result = $connect->query($sql);
								while($row = $result->fetch_array()) {
									echo "<option value='".$row[0]."'>".htmlspecialchars($row[1])."</option>";
								}
					      	?>
					      </select>
					    </div>
	        	</div>

	        	<div class="form-group">
	        		<label class="col-sm-3 control-label">Category:</label>
					    <div class="col-sm-9">
					      <select class="form-control" id="editCategoryName" name="editCategoryName">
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

	        	<div class="modal-footer editProductFooter">
		        	<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
		        	<button type="submit" class="btn btn-success" id="editProductBtn" data-loading-text="Loading...">Save Changes</button>
		      	</div>
	        	</form>
	      	</div>
	      </div>
    </div>
  </div>
</div>

<!-- Remove Item Modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="removeProductModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        <h4 class="modal-title"><i class="glyphicon glyphicon-trash"></i> Remove Item</h4>
      </div>
      <div class="modal-body">
      	<div class="removeProductMessages"></div>
        <p>Do you really want to remove this item?</p>
      </div>
      <div class="modal-footer removeProductFooter">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-danger" id="removeProductBtn" data-loading-text="Loading...">Remove</button>
      </div>
    </div>
  </div>
</div>

<script src="custom/js/product.js"></script>

<?php require_once 'includes/footer.php'; ?>
