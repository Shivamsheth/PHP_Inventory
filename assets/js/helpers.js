function resetSellForm() {
    // Clear form
    $('#sellForm')[0].reset();
    
    // Clear invoice items
    $('#invoiceItem').empty();
    
    // Reset select2 dropdowns
    $('.select2').val(null).trigger('change');
    
    // Reset datepicker to today
    $('#orderdate').datepicker('setDate', new Date());
    
    // Clear all calculated values
    $('#subtotal, #netTotal, #paidBill, #dueBill, #prev_due').val('0.00');
    
    // Hide any error/success messages
    $('#errorMessage, #successMessage').hide();
}