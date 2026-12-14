var manageProductTable;

$(document).ready(function() {
	$('#navProduct').addClass('active');

	manageProductTable = $('#manageProductTable').DataTable({
		'ajax': 'php_action/fetchProduct.php',
		'order': []
	});

	$("#addProductModalBtn").unbind('click').bind('click', function() {
		$("#submitProductForm")[0].reset();
		$(".text-danger").remove();
		$(".form-group").removeClass('has-error has-success');

		$("#submitProductForm").unbind('submit').bind('submit', function() {
			var productName  = $("#productName").val();
			var quantity     = $("#quantity").val();
			var brandName    = $("#brandName").val();
			var categoryName = $("#categoryName").val();

			$(".text-danger").remove();
			$(".form-group").removeClass('has-error has-success');

			if(!productName) {
				$("#productName").after('<p class="text-danger">Item Name is required</p>');
				$('#productName').closest('.form-group').addClass('has-error');
			} else {
				$('#productName').closest('.form-group').addClass('has-success');
			}

			if(quantity === "") {
				$("#quantity").after('<p class="text-danger">Quantity is required</p>');
				$('#quantity').closest('.form-group').addClass('has-error');
			} else {
				$('#quantity').closest('.form-group').addClass('has-success');
			}

			if(!brandName) {
				$("#brandName").after('<p class="text-danger">Supplier is required</p>');
				$('#brandName').closest('.form-group').addClass('has-error');
			} else {
				$('#brandName').closest('.form-group').addClass('has-success');
			}

			if(!categoryName) {
				$("#categoryName").after('<p class="text-danger">Category is required</p>');
				$('#categoryName').closest('.form-group').addClass('has-error');
			} else {
				$('#categoryName').closest('.form-group').addClass('has-success');
			}

			if(productName && quantity !== "" && brandName && categoryName) {
				$("#createProductBtn").button('loading');
				var form = $(this);
				$.ajax({
					url: form.attr('action'),
					type: form.attr('method'),
					data: form.serialize(),
					dataType: 'json',
					success: function(response) {
						if(response.success) {
							$("#createProductBtn").button('reset');
							$("#submitProductForm")[0].reset();
							$(".text-danger").remove();
							$(".form-group").removeClass('has-error has-success');
							$('#add-product-messages').html('<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Success!</strong> ' + response.messages + '</div>');
							$(".alert-success").delay(500).show(10, function(){ $(this).delay(3000).hide(10, function(){ $(this).remove(); }); });
							manageProductTable.ajax.reload(null, true);
						}
					}
				});
			}
			return false;
		});
	});
});

function editProduct(productId) {
	if(!productId) { alert('Error. Please refresh.'); return; }

	$("#productId").remove();
	$(".text-danger").remove();
	$(".form-group").removeClass('has-error has-success');
	$('.div-loading').removeClass('div-hide');
	$('.div-result').addClass('div-hide');

	$.ajax({
		url: 'php_action/fetchSelectedProduct.php',
		type: 'post',
		data: {productId: productId},
		dataType: 'json',
		success: function(response) {
			$('.div-loading').addClass('div-hide');
			$('.div-result').removeClass('div-hide');

			$('.editProductFooter').append('<input type="hidden" name="productId" id="productId" value="'+response[0]+'">');
			$('#editProductName').val(response[1]);
			$('#editQuantity').val(response[5]);
			$('#editBrandName').val(response[3]);
			$('#editCategoryName').val(response[4]);

			$('#editProductForm').unbind('submit').bind('submit', function() {
				var productName  = $('#editProductName').val();
				var quantity     = $('#editQuantity').val();
				var brandName    = $('#editBrandName').val();
				var categoryName = $('#editCategoryName').val();

				$(".text-danger").remove();
				$(".form-group").removeClass('has-error has-success');

				if(!productName) {
					$('#editProductName').after('<p class="text-danger">Item Name is required</p>');
					$('#editProductName').closest('.form-group').addClass('has-error');
				} else {
					$('#editProductName').closest('.form-group').addClass('has-success');
				}

				if(productName && quantity !== "" && brandName && categoryName) {
					$('#editProductBtn').button('loading');
					var form = $(this);
					$.ajax({
						url: form.attr('action'),
						type: form.attr('method'),
						data: form.serialize(),
						dataType: 'json',
						success: function(response) {
							if(response.success) {
								$('#editProductBtn').button('reset');
								$('.text-danger').remove();
								$('.form-group').removeClass('has-error has-success');
								$('#edit-product-messages').html('<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Success!</strong> ' + response.messages + '</div>');
								$(".alert-success").delay(500).show(10, function(){ $(this).delay(3000).hide(10, function(){ $(this).remove(); }); });
								manageProductTable.ajax.reload(null, true);
							}
						}
					});
				}
				return false;
			});
		}
	});
}

function removeProduct(productId) {
	if(!productId) return;
	$('#removeProductBtn').unbind('click').bind('click', function() {
		$('#removeProductBtn').button('loading');
		$.ajax({
			url: 'php_action/removeProduct.php',
			type: 'post',
			data: {productId: productId},
			dataType: 'json',
			success: function(response) {
				$('#removeProductBtn').button('reset');
				if(response.success) {
					$('#removeProductModal').modal('hide');
					manageProductTable.ajax.reload(null, false);
					$('.remove-messages').html('<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Success!</strong> ' + response.messages + '</div>');
					$(".alert-success").delay(500).show(10, function(){ $(this).delay(3000).hide(10, function(){ $(this).remove(); }); });
				}
			}
		});
		return false;
	});
}
