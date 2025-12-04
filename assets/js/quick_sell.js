$(document).ready(function() {
    // Initialize select2 for dropdowns
    $('.select2').select2({
        width: '100%',
        placeholder: 'Select an option'
    });
    
    // Initialize datepicker with proper format
    $('.datepicker').datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true,
        todayHighlight: true
    }).datepicker("setDate", new Date());
    
    // Handle adding new invoice row
    $('#addNewRowBtn').click(function() {
        addInvoiceRow();
    });
    
    // Handle form submission
    $('#sellForm').submit(function(e) {
        e.preventDefault();
        
        // Show loading state
        const submitBtn = $('#sellBtn');
        const originalText = submitBtn.html();
        submitBtn.html('Processing...').prop('disabled', true);
        
        // Clear previous messages
        $('#errorMessage, #successMessage').hide();
        
        // Detailed validation
        let valid = true;
        let errors = [];
        
        // Basic field validation
        if (!$('#customer_name').val()) {
            errors.push('Please select a customer');
            valid = false;
        }
        
        if (!$('#orderdate').val()) {
            errors.push('Please select order date');
            valid = false;
        }
        
        if (!$('#payMethode').val()) {
            errors.push('Please select a payment method');
            valid = false;
        }
        
        // Product rows validation
        const rows = $('#invoiceItem tr');
        if (rows.length === 0) {
            errors.push('Please add at least one product');
            valid = false;
        }
        
        rows.each(function(index) {
            const $row = $(this);
            const productId = $row.find('select[name="product_id[]"]').val();
            const quantity = parseFloat($row.find('input[name="quantity[]"]').val());
            const availableQty = parseFloat($row.find('.stock-qty').val());
            
            if (!productId) {
                errors.push(`Row ${index + 1}: Please select a product`);
                valid = false;
            }
            
            if (!quantity || quantity <= 0) {
                errors.push(`Row ${index + 1}: Please enter a valid quantity`);
                valid = false;
            }
            
            if (quantity > availableQty) {
                errors.push(`Row ${index + 1}: Quantity (${quantity}) exceeds available stock (${availableQty})`);
                valid = false;
            }
        });
        
        // Amount validation
        const netTotal = parseFloat($('#netTotal').val()) || 0;
        const paidBill = parseFloat($('#paidBill').val()) || 0;
        
        if (paidBill > netTotal) {
            errors.push('Paid amount cannot be greater than net total');
            valid = false;
        }
        
        if (!valid) {
            $('#errorMessage').html(errors.join('<br>')).show();
            submitBtn.html(originalText).prop('disabled', false);
            return;
        }
        
        // Prepare form data
        const formData = $(this).serialize();
        console.log('Submitting form data:', formData);
        
        // Submit form via AJAX
        $.ajax({
            url: 'app/action/add_sell.php',
            method: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                console.log('Server response:', response);
                
                if (response.success) {
                    $('#successMessage').html('Sale completed successfully!').show();
                    resetForm();
                } else {
                    $('#errorMessage').html(response.message).show();
                }
            },
            error: function(xhr, status, error) {
                console.error('Ajax error:', {xhr, status, error});
                $('#errorMessage').html('A technical error occurred. Please try again.').show();
            },
            complete: function() {
                submitBtn.html(originalText).prop('disabled', false);
            }
        });
    });
    
    // Calculate totals when quantities or prices change
    $(document).on('change keyup', '.calc-trigger', function() {
        calculateTotals();
    });
    
    // Update due amount when paid amount changes
    $('#paidBill').on('change keyup', function() {
        const netTotal = parseFloat($('#netTotal').val()) || 0;
        const paidBill = parseFloat($(this).val()) || 0;
        
        if (paidBill > netTotal) {
            alert('Paid amount cannot exceed net total');
            $(this).val(netTotal);
            $('#dueBill').val('0.00');
        } else {
            $('#dueBill').val((netTotal - paidBill).toFixed(2));
        }
    });
    
    // Load customer previous due
    $('#customer_name').on('change', function() {
        const customerId = $(this).val();
        if (customerId) {
            $.ajax({
                url: 'app/ajax/get_customer_due.php',
                method: 'POST',
                data: { customer_id: customerId },
                dataType: 'json',
                success: function(response) {
                    if (response.due) {
                        $('#prev_due').val(response.due);
                        calculateTotals();
                    }
                }
            });
        }
    });
});

function addInvoiceRow() {
    $.ajax({
        url: 'app/ajax/get_products.php',
        method: 'GET',
        dataType: 'json',
        success: function(products) {
            const rowCount = $('#invoiceItem tr').length;
            let html = `
                <tr>
                    <td>${rowCount + 1}</td>
                    <td>
                        <select name="product_id[]" class="form-control select2 product-select" required>
                            <option value="">Select Product</option>
                            ${products.map(p => `
                                <option value="${p.id}" 
                                        data-quantity="${p.quantity}" 
                                        data-price="${p.price}">
                                    ${p.name}
                                </option>
                            `).join('')}
                        </select>
                    </td>
                    <td><input type="number" class="form-control stock-qty" readonly></td>
                    <td><input type="number" name="price[]" class="form-control price-input calc-trigger" readonly></td>
                    <td><input type="number" name="quantity[]" min="1" class="form-control qty-input calc-trigger" required></td>
                    <td><input type="number" name="total_price[]" class="form-control total-price" readonly></td>
                    <td><input type="text" name="product_name[]" class="form-control product-name" readonly></td>
                    <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-times"></i></button></td>
                </tr>
            `;
            
            $('#invoiceItem').append(html);
            
            // Initialize select2 for the new row
            const $select = $('#invoiceItem tr:last-child .select2');
            $select.select2();
            
            // Handle product selection
            $select.on('change', function() {
                const option = $(this).find('option:selected');
                const row = $(this).closest('tr');
                
                row.find('.stock-qty').val(option.data('quantity'));
                row.find('.price-input').val(option.data('price'));
                row.find('.product-name').val(option.text());
                
                calculateTotals();
            });
        },
        error: function() {
            alert('Error loading products. Please try again.');
        }
    });
}

function calculateTotals() {
    let subtotal = 0;
    
    // Calculate row totals
    $('#invoiceItem tr').each(function() {
        const price = parseFloat($(this).find('.price-input').val()) || 0;
        const quantity = parseFloat($(this).find('.qty-input').val()) || 0;
        const total = price * quantity;
        
        $(this).find('.total-price').val(total.toFixed(2));
        subtotal += total;
    });
    
    // Update totals
    $('#subtotal').val(subtotal.toFixed(2));
    
    const prevDue = parseFloat($('#prev_due').val()) || 0;
    const netTotal = subtotal + prevDue;
    
    $('#netTotal').val(netTotal.toFixed(2));
    
    // Update due amount
    const paidBill = parseFloat($('#paidBill').val()) || 0;
    $('#dueBill').val((netTotal - paidBill).toFixed(2));
}

function resetForm() {
    // Reset main form
    $('#sellForm')[0].reset();
    
    // Clear invoice items
    $('#invoiceItem').empty();
    
    // Reset select2 dropdowns
    $('.select2').val(null).trigger('change');
    
    // Reset datepicker
    $('#orderdate').datepicker('setDate', new Date());
    
    // Clear calculated values
    $('#subtotal, #prev_due, #netTotal, #paidBill, #dueBill').val('0.00');
    
    // Clear messages
    $('#errorMessage, #successMessage').hide();
}

// Handle row removal
$(document).on('click', '.remove-row', function() {
    $(this).closest('tr').remove();
    calculateTotals();
});
