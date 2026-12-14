<?php require_once 'includes/header.php'; ?>

<div class="row">
	<div class="col-md-12">

		<ol class="breadcrumb">
		  <li><a href="dashboard.php">Home</a></li>
		  <li class="active">Suppliers</li>
		</ol>

		<div class="panel panel-default">
			<div class="panel-heading">
				<div class="page-heading"> <i class="glyphicon glyphicon-edit"></i> Manage Suppliers</div>
			</div>
			<div class="panel-body">

				<div class="remove-messages"></div>

				<div class="div-action pull pull-right" style="padding-bottom:20px;">
					<button class="btn btn-default button1" data-toggle="modal" data-target="#addBrandModel"> <i class="glyphicon glyphicon-plus-sign"></i> Add Supplier </button>
				</div>

				<table class="table" id="manageBrandTable">
					<thead>
						<tr>
							<th>Supplier Name</th>
							<th>Tel 1</th>
							<th>Tel 2</th>
							<th>Status</th>
							<th style="width:15%;">Options</th>
						</tr>
					</thead>
				</table>

			</div>
		</div>
	</div>
</div>

<!-- Add Supplier Modal -->
<div class="modal fade" id="addBrandModel" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
    	<form class="form-horizontal" id="submitBrandForm" action="php_action/createBrand.php" method="POST">
	      <div class="modal-header">
	        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
	        <h4 class="modal-title"><i class="fa fa-plus"></i> Add Supplier</h4>
	      </div>
	      <div class="modal-body">
	      	<div id="add-brand-messages"></div>

	        <div class="form-group">
	        	<label class="col-sm-3 control-label">Name:</label>
				    <div class="col-sm-9">
				      <input type="text" class="form-control" id="brandName" name="brandName" placeholder="Supplier Name" autocomplete="off">
				    </div>
	        </div>
	        <div class="form-group">
	        	<label class="col-sm-3 control-label">Tel 1:</label>
				    <div class="col-sm-9">
				      <input type="text" class="form-control" id="brandTel1" name="brandTel1" placeholder="Phone Number 1" autocomplete="off">
				    </div>
	        </div>
	        <div class="form-group">
	        	<label class="col-sm-3 control-label">Tel 2:</label>
				    <div class="col-sm-9">
				      <input type="text" class="form-control" id="brandTel2" name="brandTel2" placeholder="Phone Number 2" autocomplete="off">
				    </div>
	        </div>
	        <div class="form-group">
	        	<label class="col-sm-3 control-label">Status:</label>
				    <div class="col-sm-9">
				      <select class="form-control" id="brandStatus" name="brandStatus">
				      	<option value="">~~SELECT~~</option>
				      	<option value="1">Available</option>
				      	<option value="2">Not Available</option>
				      </select>
				    </div>
	        </div>
	      </div>
	      <div class="modal-footer">
	        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
	        <button type="submit" class="btn btn-primary" id="createBrandBtn" data-loading-text="Loading...">Save Changes</button>
	      </div>
     	</form>
    </div>
  </div>
</div>

<!-- Edit Supplier Modal -->
<div class="modal fade" id="editBrandModel" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
    	<form class="form-horizontal" id="editBrandForm" action="php_action/editBrand.php" method="POST">
	      <div class="modal-header">
	        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
	        <h4 class="modal-title"><i class="fa fa-edit"></i> Edit Supplier</h4>
	      </div>
	      <div class="modal-body">
	      	<div id="edit-brand-messages"></div>
	      	<div class="modal-loading div-hide" style="width:50px;margin:auto;padding:50px;">
					<i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i>
				</div>
		      <div class="edit-brand-result">
		      	<div class="form-group">
		        	<label class="col-sm-3 control-label">Name:</label>
					    <div class="col-sm-9">
					      <input type="text" class="form-control" id="editBrandName" name="editBrandName" autocomplete="off">
					    </div>
		        </div>
		        <div class="form-group">
		        	<label class="col-sm-3 control-label">Tel 1:</label>
					    <div class="col-sm-9">
					      <input type="text" class="form-control" id="editBrandTel1" name="editBrandTel1" autocomplete="off">
					    </div>
		        </div>
		        <div class="form-group">
		        	<label class="col-sm-3 control-label">Tel 2:</label>
					    <div class="col-sm-9">
					      <input type="text" class="form-control" id="editBrandTel2" name="editBrandTel2" autocomplete="off">
					    </div>
		        </div>
		        <div class="form-group">
		        	<label class="col-sm-3 control-label">Status:</label>
					    <div class="col-sm-9">
					      <select class="form-control" id="editBrandStatus" name="editBrandStatus">
					      	<option value="">~~SELECT~~</option>
					      	<option value="1">Available</option>
					      	<option value="2">Not Available</option>
					      </select>
					    </div>
		        </div>
		      </div>
	      </div>
	      <div class="modal-footer editBrandFooter">
	        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
	        <button type="submit" class="btn btn-success" id="editBrandBtn" data-loading-text="Loading...">Save Changes</button>
	      </div>
     	</form>
    </div>
  </div>
</div>

<!-- Remove Supplier Modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="removeMemberModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        <h4 class="modal-title"><i class="glyphicon glyphicon-trash"></i> Remove Supplier</h4>
      </div>
      <div class="modal-body"><p>Do you really want to remove?</p></div>
      <div class="modal-footer removeBrandFooter">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-danger" id="removeBrandBtn" data-loading-text="Loading...">Remove</button>
      </div>
    </div>
  </div>
</div>

<script src="custom/js/brand.js"></script>

<?php require_once 'includes/footer.php'; ?>
