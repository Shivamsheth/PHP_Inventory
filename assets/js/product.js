$(document).ready(function() {
    // Handle product form submission
    $('#addProduct').submit(function(e) {
        e.preventDefault();
        
        // Show loading state
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();
        submitBtn.html('Saving...').prop('disabled', true);
        
        // Get form data
        var formData = $(this).serialize();
        
        // Submit form via AJAX
        $.ajax({
            url: 'app/action/add_product.php',
            method: 'POST',
            data: formData,
            success: function(response) {
                if ($.trim(response) == "yes") {
                    // Show success message
                    $('#addProductError').html('Product added successfully!');
                    $('.addProductError-area').removeClass('alert-danger').addClass('alert-success').show();
                    
                    // Reset form
                    $('#addProduct')[0].reset();
                    
                    // Reset select2 dropdowns
                    $('.select2').val(null).trigger('change');
                    
                    // Scroll to top to show message
                    $('html, body').animate({ scrollTop: 0 }, 'slow');
                } else {
                    // Show error message
                    $('#addProductError').html(response);
                    $('.addProductError-area').removeClass('alert-success').addClass('alert-danger').show();
                    
                    // Scroll to top to show error
                    $('html, body').animate({ scrollTop: 0 }, 'slow');
                }
            },
            error: function() {
                // Show error message
                $('#addProductError').html('An error occurred. Please try again.');
                $('.addProductError-area').removeClass('alert-success').addClass('alert-danger').show();
                
                // Scroll to top to show error
                $('html, body').animate({ scrollTop: 0 }, 'slow');
            },
            complete: function() {
                // Restore button state
                submitBtn.html(originalText).prop('disabled', false);
            }
        });
    });

    // Initialize select2 for dropdowns
    $('.select2').select2({
        width: '100%',
        placeholder: 'Select an option'
    });

    // Form validation
    $('#addProduct').find('input, select').on('change keyup', function() {
        if ($(this).val()) {
            $(this).removeClass('is-invalid');
        }
    });
});