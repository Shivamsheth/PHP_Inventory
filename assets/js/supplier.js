$(document).ready(function() {
    // Handle supplier form submission
    $('#adsuppliarForm').submit(function(e) {
        e.preventDefault();
        
        // Get form data
        var formData = $(this).serialize();
        
        // Submit form via AJAX
        $.ajax({
            url: 'app/action/add_suppliar.php',
            method: 'POST',
            data: formData,
            success: function(response) {
                if ($.trim(response) == "yes") {
                    // Show success message
                    $('#cuppliarFormError').html('Supplier added successfully!');
                    $('.memberFormError').removeClass('alert-danger').addClass('alert-success').show();
                    
                    // Reset form
                    $('#adsuppliarForm')[0].reset();
                    
                    // Refresh the table (if using DataTables)
                    if (typeof suppliarTable !== 'undefined') {
                        suppliarTable.ajax.reload();
                    }
                    
                    // Close modal after 2 seconds
                    setTimeout(function() {
                        $('.suppliarModal').modal('hide');
                        $('.memberFormError').hide();
                    }, 2000);
                } else {
                    // Show error message
                    $('#cuppliarFormError').html(response);
                    $('.memberFormError').removeClass('alert-success').addClass('alert-danger').show();
                }
            },
            error: function() {
                // Show error message
                $('#cuppliarFormError').html('An error occurred. Please try again.');
                $('.memberFormError').removeClass('alert-success').addClass('alert-danger').show();
            }
        });
    });

    // Handle supplier delete
    $(document).on('click', '#suppliarDelete_btn', function() {
        var id = $(this).data('id');
        if (confirm('Are you sure you want to delete this supplier?')) {
            $.ajax({
                url: 'app/action/delete_suppliar.php',
                method: 'POST',
                data: { id: id },
                success: function(response) {
                    if ($.trim(response) == "yes") {
                        alert('Supplier deleted successfully!');
                        if (typeof suppliarTable !== 'undefined') {
                            suppliarTable.ajax.reload();
                        }
                    } else {
                        alert('Error deleting supplier: ' + response);
                    }
                },
                error: function() {
                    alert('An error occurred while deleting.');
                }
            });
        }
    });
});