var manageUserTable;

$(document).ready(function() {
	$('#topNavUser').addClass('active');

	manageUserTable = $('#manageUserTable').DataTable({
		'ajax': 'php_action/fetchUser.php',
		'order': []
	});

	// Show/hide category based on role selection (add form)
	$('#urole').change(function() {
		if($(this).val() == '2') {
			$('#categoryGroup').show();
		} else {
			$('#categoryGroup').hide();
			$('#ucategory').val('');
		}
	});

	// Show/hide category based on role selection (edit form)
	$(document).on('change', '#editRole', function() {
		if($(this).val() == '2') {
			$('#editCategoryGroup').show();
		} else {
			$('#editCategoryGroup').hide();
			$('#editCategory').val('');
		}
	});

	$("#addUserModalBtn").unbind('click').bind('click', function() {
		$("#submitUserForm")[0].reset();
		$(".text-danger").remove();
		$(".form-group").removeClass('has-error has-success');
		$('#categoryGroup').hide();

		$("#submitUserForm").unbind('submit').bind('submit', function() {
			var userName  = $("#userName").val();
			var upassword = $("#upassword").val();
			var role      = $("#urole").val();
			var category  = $("#ucategory").val();

			$(".text-danger").remove();
			$(".form-group").removeClass('has-error has-success');

			var valid = true;

			if(!userName) {
				$("#userName").after('<p class="text-danger">Username is required</p>');
				$('#userName').closest('.form-group').addClass('has-error');
				valid = false;
			} else {
				$('#userName').closest('.form-group').addClass('has-success');
			}

			if(!upassword) {
				$("#upassword").after('<p class="text-danger">Password is required</p>');
				$('#upassword').closest('.form-group').addClass('has-error');
				valid = false;
			} else {
				$('#upassword').closest('.form-group').addClass('has-success');
			}

			if(role == '2' && !category) {
				$("#ucategory").after('<p class="text-danger">Category is required for Regular users</p>');
				$('#ucategory').closest('.form-group').addClass('has-error');
				valid = false;
			}

			if(valid) {
				$("#createUserBtn").button('loading');
				$.ajax({
					url: $(this).attr('action'),
					type: $(this).attr('method'),
					data: $(this).serialize(),
					dataType: 'json',
					success: function(response) {
						if(response.success) {
							$("#createUserBtn").button('reset');
							$("#submitUserForm")[0].reset();
							$('#categoryGroup').hide();
							$(".text-danger").remove();
							$(".form-group").removeClass('has-error has-success');
							$('#add-user-messages').html('<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Success!</strong> ' + response.messages + '</div>');
							$(".alert-success").delay(500).show(10, function(){ $(this).delay(3000).hide(10, function(){ $(this).remove(); }); });
							manageUserTable.ajax.reload(null, true);
						}
					}
				});
			}
			return false;
		});
	});
});

function editUser(userid) {
	if(!userid) { alert('Error. Please refresh.'); return; }

	$("#userid").remove();
	$(".text-danger").remove();
	$(".form-group").removeClass('has-error has-success');
	$('.div-loading').removeClass('div-hide');
	$('.div-result').addClass('div-hide');

	$.ajax({
		url: 'php_action/fetchSelectedUser.php',
		type: 'post',
		data: {userid: userid},
		dataType: 'json',
		success: function(response) {
			$('.div-loading').addClass('div-hide');
			$('.div-result').removeClass('div-hide');

			$('.editUserFooter').append('<input type="hidden" name="userid" id="userid" value="'+response.user_id+'">');
			$('#edituserName').val(response.username);
			$('#editPassword').val('');
			$('#editRole').val(response.role || 1).trigger('change');
			$('#editCategory').val(response.category_id || '');

			$('#editUserForm').unbind('submit').bind('submit', function() {
				var username = $('#edituserName').val();
				var role     = $('#editRole').val();
				var category = $('#editCategory').val();

				$(".text-danger").remove();
				$(".form-group").removeClass('has-error has-success');

				var valid = true;
				if(!username) {
					$('#edituserName').after('<p class="text-danger">Username is required</p>');
					$('#edituserName').closest('.form-group').addClass('has-error');
					valid = false;
				}
				if(role == '2' && !category) {
					$('#editCategory').after('<p class="text-danger">Category is required for Regular users</p>');
					$('#editCategory').closest('.form-group').addClass('has-error');
					valid = false;
				}

				if(valid) {
					$('#editUserBtn').button('loading');
					$.ajax({
						url: $(this).attr('action'),
						type: $(this).attr('method'),
						data: $(this).serialize(),
						dataType: 'json',
						success: function(response) {
							if(response.success) {
								$('#editUserBtn').button('reset');
								$(".text-danger").remove();
								$(".form-group").removeClass('has-error has-success');
								$('#edit-user-messages').html('<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Success!</strong> ' + response.messages + '</div>');
								$(".alert-success").delay(500).show(10, function(){ $(this).delay(3000).hide(10, function(){ $(this).remove(); }); });
								manageUserTable.ajax.reload(null, true);
							}
						}
					});
				}
				return false;
			});
		}
	});
}

function removeUser(userid) {
	if(!userid) return;
	$('#removeUserBtn').unbind('click').bind('click', function() {
		$('#removeUserBtn').button('loading');
		$.ajax({
			url: 'php_action/removeUser.php',
			type: 'post',
			data: {userid: userid},
			dataType: 'json',
			success: function(response) {
				$('#removeUserBtn').button('reset');
				if(response.success) {
					$('#removeUserModal').modal('hide');
					manageUserTable.ajax.reload(null, false);
					$('.remove-messages').html('<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Success!</strong> ' + response.messages + '</div>');
					$(".alert-success").delay(500).show(10, function(){ $(this).delay(3000).hide(10, function(){ $(this).remove(); }); });
				}
			}
		});
		return false;
	});
}
