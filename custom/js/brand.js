var manageBrandTable;

$(document).ready(function() {
	$('#navBrand').addClass('active');

	manageBrandTable = $("#manageBrandTable").DataTable({
		'ajax': 'php_action/fetchBrand.php',
		'order': []
	});

	$("#submitBrandForm").unbind('submit').bind('submit', function() {
		$(".text-danger").remove();
		$('.form-group').removeClass('has-error has-success');

		var brandName   = $("#brandName").val();
		var brandStatus = $("#brandStatus").val();

		if(!brandName) {
			$("#brandName").after('<p class="text-danger">Supplier Name is required</p>');
			$('#brandName').closest('.form-group').addClass('has-error');
		} else {
			$('#brandName').closest('.form-group').addClass('has-success');
		}

		if(!brandStatus) {
			$("#brandStatus").after('<p class="text-danger">Status is required</p>');
			$('#brandStatus').closest('.form-group').addClass('has-error');
		} else {
			$('#brandStatus').closest('.form-group').addClass('has-success');
		}

		if(brandName && brandStatus) {
			$("#createBrandBtn").button('loading');
			$.ajax({
				url: $(this).attr('action'),
				type: $(this).attr('method'),
				data: $(this).serialize(),
				dataType: 'json',
				success: function(response) {
					$("#createBrandBtn").button('reset');
					if(response.success) {
						manageBrandTable.ajax.reload(null, false);
						$("#submitBrandForm")[0].reset();
						$(".text-danger").remove();
						$('.form-group').removeClass('has-error has-success');
						$('#add-brand-messages').html('<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Success!</strong> ' + response.messages + '</div>');
						$(".alert-success").delay(500).show(10, function() { $(this).delay(3000).hide(10, function(){ $(this).remove(); }); });
					}
				}
			});
		}
		return false;
	});
});

function editBrands(brandId) {
	if(!brandId) { alert('Error! Refresh the page.'); return; }

	$('#brandId').remove();
	$('.text-danger').remove();
	$('.form-group').removeClass('has-error has-success');
	$('.modal-loading').removeClass('div-hide');
	$('.edit-brand-result').addClass('div-hide');
	$('.editBrandFooter').addClass('div-hide');

	$.ajax({
		url: 'php_action/fetchSelectedBrand.php',
		type: 'post',
		data: {brandId: brandId},
		dataType: 'json',
		success: function(response) {
			$('.modal-loading').addClass('div-hide');
			$('.edit-brand-result').removeClass('div-hide');
			$('.editBrandFooter').removeClass('div-hide');

			$('#editBrandName').val(response.brand_name);
			$('#editBrandTel1').val(response.tel1 || '');
			$('#editBrandTel2').val(response.tel2 || '');
			$('#editBrandStatus').val(response.brand_active);
			$(".editBrandFooter").after('<input type="hidden" name="brandId" id="brandId" value="'+response.brand_id+'">');

			$('#editBrandForm').unbind('submit').bind('submit', function() {
				$(".text-danger").remove();
				$('.form-group').removeClass('has-error has-success');

				var brandName = $('#editBrandName').val();
				var brandStatus = $('#editBrandStatus').val();

				if(!brandName) {
					$('#editBrandName').after('<p class="text-danger">Supplier Name is required</p>');
					$('#editBrandName').closest('.form-group').addClass('has-error');
				} else {
					$('#editBrandName').closest('.form-group').addClass('has-success');
				}

				if(brandName) {
					$('#editBrandBtn').button('loading');
					$.ajax({
						url: $(this).attr('action'),
						type: $(this).attr('method'),
						data: $(this).serialize(),
						dataType: 'json',
						success: function(response) {
							if(response.success) {
								$('#editBrandBtn').button('reset');
								manageBrandTable.ajax.reload(null, false);
								$(".text-danger").remove();
								$('.form-group').removeClass('has-error has-success');
								$('#edit-brand-messages').html('<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Success!</strong> ' + response.messages + '</div>');
								$(".alert-success").delay(500).show(10, function(){ $(this).delay(3000).hide(10, function(){ $(this).remove(); }); });
							}
						}
					});
				}
				return false;
			});
		}
	});
}

function removeBrands(brandId) {
	if(!brandId) { alert('Error! Refresh the page.'); return; }
	$('#removeBrandId').remove();

	$.ajax({
		url: 'php_action/fetchSelectedBrand.php',
		type: 'post',
		data: {brandId: brandId},
		dataType: 'json',
		success: function(response) {
			$('.removeBrandFooter').after('<input type="hidden" name="removeBrandId" id="removeBrandId" value="'+response.brand_id+'">');

			$('#removeBrandBtn').unbind('click').bind('click', function() {
				$('#removeBrandBtn').button('loading');
				$.ajax({
					url: 'php_action/removeBrand.php',
					type: 'post',
					data: {brandId: brandId},
					dataType: 'json',
					success: function(response) {
						$('#removeBrandBtn').button('reset');
						if(response.success) {
							$('#removeMemberModal').modal('hide');
							manageBrandTable.ajax.reload(null, false);
							$('.remove-messages').html('<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Success!</strong> ' + response.messages + '</div>');
							$(".alert-success").delay(500).show(10, function(){ $(this).delay(3000).hide(10, function(){ $(this).remove(); }); });
						}
					}
				});
			});
		}
	});
}
