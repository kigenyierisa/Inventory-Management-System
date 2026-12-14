<?php require_once 'php_action/db_connect.php' ?>
<?php require_once 'includes/header.php'; ?>

<?php
$categoryFilter = "";
if(!isAdmin() && $_SESSION['userCategory'] > 0) {
	$catId = (int)$_SESSION['userCategory'];
	$categoryFilter = " AND product.categories_id = $catId";
}

$sql = "SELECT product.product_id, product.product_name, product.quantity, categories.categories_name
	FROM product
	INNER JOIN categories ON product.categories_id = categories.categories_id
	WHERE product.status = 1$categoryFilter
	ORDER BY product.product_name ASC";
$products = $connect->query($sql);
$connect->close();
?>

<div class="row">
	<div class="col-md-12">
		<ol class="breadcrumb">
		  <li><a href="dashboard.php">Home</a></li>
		  <li class="active">Transactions</li>
		</ol>
		<div class="panel panel-default">
			<div class="panel-heading">
				<i class="glyphicon glyphicon-transfer"></i> Inventory Transactions
			</div>
			<div class="panel-body">
				<div id="transaction-messages"></div>

				<form class="form-horizontal" id="transactionForm" action="php_action/processTransaction.php" method="POST">
					<div class="form-group">
						<label class="col-sm-3 control-label">Item:</label>
						<div class="col-sm-9">
							<select class="form-control" id="txProductId" name="productId">
								<option value="">~~SELECT ITEM~~</option>
								<?php while($row = $products->fetch_assoc()): ?>
								<option value="<?php echo $row['product_id']; ?>" data-qty="<?php echo (int)$row['quantity']; ?>">
									<?php echo htmlspecialchars($row['product_name']); ?>
									(<?php echo htmlspecialchars($row['categories_name']); ?>) — <?php echo (int)$row['quantity']; ?> in stock
								</option>
								<?php endwhile; ?>
							</select>
						</div>
					</div>

					<div class="form-group">
						<label class="col-sm-3 control-label">Action:</label>
						<div class="col-sm-9">
							<div class="btn-group" data-toggle="buttons">
								<label class="btn btn-danger active">
									<input type="radio" name="action" value="deduct" checked> <i class="glyphicon glyphicon-arrow-down"></i> Sign Out (Deduct)
								</label>
								<label class="btn btn-success">
									<input type="radio" name="action" value="add"> <i class="glyphicon glyphicon-arrow-up"></i> Add Stock
								</label>
							</div>
						</div>
					</div>

					<div class="form-group">
						<label class="col-sm-3 control-label">Quantity:</label>
						<div class="col-sm-4">
							<input type="number" class="form-control" id="txQty" name="quantity" placeholder="Quantity" min="1" autocomplete="off">
							<small class="text-muted" id="stockHint"></small>
						</div>
					</div>

					<div class="form-group">
						<div class="col-sm-offset-3 col-sm-9">
							<button type="submit" class="btn btn-primary" id="txSubmitBtn" data-loading-text="Processing...">
								<i class="glyphicon glyphicon-ok"></i> Submit Transaction
							</button>
						</div>
					</div>
				</form>

			</div>
		</div>
	</div>
</div>

<script>
$(function() {
	$('#navTransaction').addClass('active');

	$('#txProductId').change(function() {
		var qty = $('option:selected', this).data('qty');
		if(qty !== undefined) {
			$('#stockHint').text('Current stock: ' + qty + ' units');
		} else {
			$('#stockHint').text('');
		}
	});

	$('#transactionForm').unbind('submit').bind('submit', function() {
		var productId = $('#txProductId').val();
		var qty       = parseInt($('#txQty').val());
		var action    = $('input[name="action"]:checked').val();

		$('.text-danger').remove();
		$('.form-group').removeClass('has-error');

		var valid = true;
		if(!productId) {
			$('#txProductId').after('<p class="text-danger">Please select an item</p>');
			$('#txProductId').closest('.form-group').addClass('has-error');
			valid = false;
		}
		if(!qty || qty < 1) {
			$('#txQty').after('<p class="text-danger">Please enter a valid quantity</p>');
			$('#txQty').closest('.form-group').addClass('has-error');
			valid = false;
		}
		if(action == 'deduct' && productId) {
			var currentStock = parseInt($('#txProductId option:selected').data('qty'));
			if(qty > currentStock) {
				$('#txQty').after('<p class="text-danger">Cannot deduct more than current stock (' + currentStock + ')</p>');
				$('#txQty').closest('.form-group').addClass('has-error');
				valid = false;
			}
		}

		if(valid) {
			$('#txSubmitBtn').button('loading');
			$.ajax({
				url: $(this).attr('action'),
				type: $(this).attr('method'),
				data: $(this).serialize(),
				dataType: 'json',
				success: function(response) {
					$('#txSubmitBtn').button('reset');
					if(response.success) {
						$('#transaction-messages').html('<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Done!</strong> ' + response.messages + '</div>');
						$(".alert-success").delay(500).show(10, function(){ $(this).delay(4000).hide(10, function(){ $(this).remove(); }); });
						$('#transactionForm')[0].reset();
						$('#stockHint').text('');
						// Reload page to refresh stock counts
						setTimeout(function(){ location.reload(); }, 1500);
					} else {
						$('#transaction-messages').html('<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Error:</strong> ' + response.messages + '</div>');
					}
				}
			});
		}
		return false;
	});
});
</script>

<?php require_once 'includes/footer.php'; ?>
