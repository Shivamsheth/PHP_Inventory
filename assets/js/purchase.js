$(document).ready(function() {
    // Initialize select2
    $('.select2').select2();
    
    // Initialize datepicker with today's date
    $('.datepicker').datepicker({
        format: 'dd-mm-yyyy',
        autoclose: true
    }).datepicker('setDate', new Date());
    // Calculate subtotal when quantity or price changes
    function calculateSubtotal() {
        var quantity = parseFloat($("#p_pn_quantity").val()) || 0;
        var price = parseFloat($("#p_p_price").val()) || 0;
        var subtotal = quantity * price;
        
        $("#p_subtotal").val(subtotal.toFixed(2));
        
        // Update net total
        var prevDue = parseFloat($("#supliar_prev_total_due").val()) || 0;
        var netTotal = subtotal + prevDue;
        $("#p_netTotal").val(netTotal.toFixed(2));
        
        // Update due bill if paid amount exists
        var paidAmount = parseFloat($("#p_paidBill").val()) || 0;
        $("#p_dueBill").val((netTotal - paidAmount).toFixed(2));
    }

    // Calculate on quantity change
    $("#p_pn_quantity").on('keyup', function() {
        calculateSubtotal();
    });

    // Calculate on price change
    $("#p_p_price").on('keyup', function() {
        calculateSubtotal();
    });

    // Calculate on paid bill change
    $("#p_paidBill").on('keyup', function() {
        var netTotal = parseFloat($("#p_netTotal").val()) || 0;
        var paidAmount = parseFloat($(this).val()) || 0;
        
        if (paidAmount < 0) {
            alert("Paid amount cannot be negative");
            $(this).val(0);
            paidAmount = 0;
        }
        
        $("#p_dueBill").val((netTotal - paidAmount).toFixed(2));
    });

    // Handle supplier selection
    $("#p_supliar").on('change', function() {
        var supplierId = $(this).val();
        
        $.ajax({
            url: "app/ajax/find_supplier_due.php",
            method: "POST",
            dataType: "json",
            data: {
                getSupplierTotalDue: 1,
                id: supplierId
            },
            success: function(response) {
                if (response && response.total_due != null) {
                    $("#supliar_prev_total_due").val(parseFloat(response.total_due).toFixed(2));
                } else {
                    $("#supliar_prev_total_due").val(0);
                }
                calculateSubtotal();
            },
            error: function(xhr, status, error) {
                alert("Error loading supplier details: " + error);
                $("#supliar_prev_total_due").val(0);
                calculateSubtotal();
            }
        });
    });

    // Handle product selection
    $("#p_product_name").on('change', function() {
        var productId = $(this).val();
        
        $.ajax({
            url: "app/ajax/single_product_info.php",
            method: "POST",
            dataType: "json",
            data: {
                getProductInfo: 1,
                id: productId
            },
            success: function(response) {
                if (!response) {
                    alert("Error: Product not found");
                    return;
                }
                
                $("#p_p_quantity").val(response.quantity);
                $("#p_p_price").val(response.buy_price);
                $("#p_p_sell_price").val(response.sell_price);
                calculateSubtotal();
            },
            error: function(xhr, status, error) {
                alert("Error loading product details: " + error);
            }
        });
    });

    // Handle form submission
    $("#addByproductForm").on('submit', function(e) {
        e.preventDefault();
        
        // Validation
        var supplier = $("#p_supliar").val();
        if (!supplier) {
            alert("Please select a supplier");
            return false;
        }
        
        var purchaseDate = $("#puchar_date").val();
        if (!purchaseDate) {
            alert("Please select a purchase date");
            return false;
        }
        
        var product = $("#p_product_name").val();
        if (!product) {
            alert("Please select a product");
            return false;
        }
        
        var quantity = parseFloat($("#p_pn_quantity").val());
        if (!quantity || quantity <= 0) {
            alert("Please enter a valid quantity");
            return false;
        }
        
        var price = parseFloat($("#p_p_price").val());
        if (!price || price <= 0) {
            alert("Please enter a valid purchase price");
            return false;
        }
        
        var sellPrice = parseFloat($("#p_p_sell_price").val());
        if (!sellPrice || sellPrice <= 0) {
            alert("Please enter a valid selling price");
            return false;
        }
        
        var paymentMethod = $("#p_payMethode").val();
        if (!paymentMethod) {
            alert("Please select a payment method");
            return false;
        }
        
        // Disable submit button
        $("#addByproductBtn").prop('disabled', true).html('Processing...');
        
        $.ajax({
            url: "app/action/buy_product.php",
            method: "POST",
            data: $(this).serialize(),
            success: function(response) {
                if (response.trim() === "yes") {
                    alert("Purchase completed successfully");
                    window.location.reload();
                } else {
                    alert("Error: " + (response || "Failed to complete purchase"));
                }
                $("#addByproductBtn").prop('disabled', false).html('Purchase product');
            },
            error: function(xhr, status, error) {
                alert("Error: " + (xhr.responseText || error || "Failed to process purchase"));
                $("#addByproductBtn").prop('disabled', false).html('Purchase product');
            }
        });
    });
});