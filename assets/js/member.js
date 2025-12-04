$(document).ready(function() {
    // Handle member form submission
    $('#adMemberForm').submit(function(e) {
        e.preventDefault();
        
        // Get form data
        var formData = $(this).serialize();
        
        // Submit form via AJAX
        $.ajax({
            url: 'app/action/add_member.php',
            method: 'POST',
            data: formData,
            success: function(response) {
                if ($.trim(response) == "yes") {
                    // Show success message
                    $('#memberFormError').html('Member added successfully!');
                    $('.memberFormError').removeClass('alert-danger').addClass('alert-success').show();
                    
                    // Reset form
                    $('#adMemberForm')[0].reset();
                    
                    // Refresh the table (if using DataTables)
                    if (typeof memberTable !== 'undefined') {
                        memberTable.ajax.reload();
                    }
                    
                    // Close modal after 2 seconds
                    setTimeout(function() {
                        $('.myModal').modal('hide');
                        $('.memberFormError').hide();
                    }, 2000);
                } else {
                    // Show error message
                    $('#memberFormError').html(response);
                    $('.memberFormError').removeClass('alert-success').addClass('alert-danger').show();
                }
            },
            error: function() {
                // Show error message
                $('#memberFormError').html('An error occurred. Please try again.');
                $('.memberFormError').removeClass('alert-success').addClass('alert-danger').show();
            }
        });
    });
});