$(document).ready(function() {
    
    // Initialize DataTables
    $("#sellTable").DataTable({
        processing: true,
        serverSide: true,
        serverMethod: "post",
        ajax: {
            url: "app/ajax/sell_data.php"
        },
        columns: [
            {data: "id"},
            {data: "customer_name"},
            {data: "order_date"},
            {data: "sub_total"},
            {data: "prev_due"},
            {data: "net_total"},
            {data: "paid_amount"},
            {data: "due_amount"},
            {data: "return_status"},
            {data: "payment_type"},
            {data: "action", orderable: false, searchable: false}
        ],
        order: [[2, 'desc']], // Order by order_date descending by default
        responsive: true,
        pageLength: 25
    });

    // Calculate order totals
    function calculateTotals(discountPercent) {
        var subtotal = 0;
        var netTotal = 0;
        var prevDue = parseFloat($("#prev_due").val()) || 0;
        
        // Calculate subtotal from all product prices
        $(".tprice").each(function() {
            subtotal += parseFloat($(this).val()) || 0;
        });
        
        // Calculate discount amount
        var discountAmount = (subtotal * discountPercent) / 100;
        $("#s_discount_amount").val(discountAmount.toFixed(2));
        
        // Calculate net total
        netTotal = subtotal - discountAmount + prevDue;
        
        // Update fields
        $("#subtotal").val(subtotal.toFixed(2));
        $("#netTotal").val(netTotal.toFixed(2));
        
        // Update due bill if paid amount exists
        var paidAmount = parseFloat($("#paidBill").val()) || 0;
        $("#dueBill").val((netTotal - paidAmount).toFixed(2));
    }

    // Add order item row
    function addOrderRow() {
        $.ajax({
            url: "app/ajax/addNewRow.php",
            method: "POST",
            data: { getOrderItem: 1 },
            success: function(response) {
                $("#invoiceItem").append(response);
                $(".select2").select2();
                // Update row numbers
                var number = 0;
                $(".si_number").each(function() {
                    $(this).html(++number);
                });
            }
        });
    }

    // Initial row
    addOrderRow();

    // Add new row button handler
    $("#addNewRowBtn").click(function(e) {
        e.preventDefault();
        addOrderRow();
    });

    // Remove row handler
    $(document).on("click", ".cancelThisItem", function(e) {
        e.preventDefault();
        $(this).closest("tr").remove();
        calculateTotals(0);
    });

    // Product selection handler
    $(document).on("change", ".pid", function(e) {
        var productId = $(this).val();
        var row = $(this).closest("tr");
        
        $.ajax({
            url: "app/ajax/single_sell_item.php",
            method: "POST",
            dataType: "json",
            data: {
                getSellSingleInfo: 1,
                id: productId
            },
            success: function(response) {
                if (!response) {
                    alert("Error: Product not found");
                    return;
                }
                
                row.find(".qaty").val(response.quantity);
                row.find(".oqty").val(1);
                row.find(".price").val(response.sell_price);
                row.find(".pro_name").val(response.product_name);
                
                // Calculate total price
                var qty = parseFloat(row.find(".oqty").val()) || 0;
                var price = parseFloat(response.sell_price) || 0;
                row.find(".tprice").val((qty * price).toFixed(2));
                
                calculateTotals(0);
            },
            error: function(xhr, status, error) {
                alert("Error loading product details: " + error);
            }
        });
    });

    // Handle quantity changes
    $(document).on("keyup", ".oqty", function(e) {
        var input = $(this);
        var row = input.closest("tr");
        var orderQty = parseFloat(input.val()) || 0;
        var availableQty = parseFloat(row.find(".qaty").val()) || 0;
        
        if (orderQty > availableQty) {
            alert("Please enter a valid quantity. Available: " + availableQty);
            input.val(1);
            orderQty = 1;
        }
        
        if (orderQty < 0) {
            alert("Quantity cannot be negative");
            input.val(1);
            orderQty = 1;
        }
        
        // Update total price
        var price = parseFloat(row.find(".price").val()) || 0;
        row.find(".tprice").val((orderQty * price).toFixed(2));
        
        calculateTotals(0);
    });

    // Customer selection handler
    $(document).on("change", "#customer_name", function(e) {
        e.preventDefault();
        var customerId = $(this).val();
        
        if (!customerId) {
            $("#prev_due").val(0);
            calculateTotals(0);
            return;
        }
        
        $.ajax({
            url: "app/ajax/find_customer_due.php",
            method: "POST",
            dataType: "json",
            data: {
                getcusTotalDue: 1,
                id: customerId
            },
            success: function(response) {
                if (response && response.total_due != null) {
                    $("#prev_due").val(parseFloat(response.total_due).toFixed(2));
                } else {
                    $("#prev_due").val(0);
                }
                calculateTotals(0);
            },
            error: function(xhr, status, error) {
                alert("Error loading customer details: " + error);
                $("#prev_due").val(0);
                calculateTotals(0);
            }
        });
    });

    // Handle discount percentage changes
    $("#discount").on("keyup", function(e) {
        e.preventDefault();
        var discountPercent = parseFloat($(this).val()) || 0;
        if (discountPercent < 0 || discountPercent > 100) {
            alert("Please enter a valid discount percentage (0-100)");
            $(this).val(0);
            discountPercent = 0;
        }
        calculateTotals(discountPercent);
    });

    // Handle price changes
    $(document).on("keyup", ".price", function(e) {
        e.preventDefault();
        var row = $(this).closest("tr");
        var price = parseFloat($(this).val()) || 0;
        var qty = parseFloat(row.find(".oqty").val()) || 0;
        
        if (price < 0) {
            alert("Price cannot be negative");
            $(this).val(0);
            price = 0;
        }
        
        row.find(".tprice").val((price * qty).toFixed(2));
        calculateTotals(0);
    });

    // Make sale
    $("#sellBtn").click(function(e) {
        e.preventDefault();
        
        // Validate customer
        var customerName = $("#customer_name").val();
        if (!customerName) {
            alert("Please select a customer");
            return false;
        }
        
        // Validate payment method
        var payMethode = $("#payMethode").val();
        if (!payMethode) {
            alert("Please select a payment method");
            return false;
        }
        
        // Validate products
        if ($("#invoiceItem tr").length === 0) {
            alert("Please add at least one product");
            return false;
        }
        
        // Show loading state
        $("#sellBtn").prop('disabled', true).html('Processing...');
        
        $.ajax({
            url: "app/action/sell.php",
            method: "POST",
            data: $("#sellForm").serialize(),
            success: function(response) {
                try {
                    var invoiceId = parseInt(response);
                    if (invoiceId > 0) {
                        alert("Sale completed successfully!");
                        window.location.href = "index.php?page=view_sell&view_id=" + invoiceId;
                    } else {
                        throw new Error(response);
                    }
                } catch (err) {
                    alert("Error: " + (response || "Failed to complete sale"));
                    $("#sellBtn").prop('disabled', false).html('Make sell');
                }
            },
            error: function(xhr, status, error) {
                alert("Error: " + (xhr.responseText || error || "Failed to process sale"));
                $("#sellBtn").prop('disabled', false).html('Make sell');
            }
        });
    });

    // Edit sale
    $(document).on("click", "#editSellBtn", function(e) {
        e.preventDefault();
        
        if (!confirm("Are you sure you want to edit this sale?")) {
            alert("Edit cancelled - your data is safe");
            return;
        }
        
        var payMethode = $("#payMethode").val();
        if (!payMethode) {
            alert("Please select a payment method");
            return;
        }

        $("#editSellBtn").prop('disabled', true).html('Processing...');
        
        $.ajax({
            url: "app/action/edit_sell.php",
            method: "POST",
            data: $("#editSellForm").serialize(),
            success: function(response) {
                try {
                    var invoiceId = parseInt(response);
                    if (invoiceId > 0) {
                        alert("Sale updated successfully!");
                        window.location.href = "index.php?page=view_sell&view_id=" + invoiceId;
                    } else {
                        throw new Error(response);
                    }
                } catch (err) {
                    alert("Error: " + (response || "Failed to update sale"));
                    $("#editSellBtn").prop('disabled', false).html('Update Sale');
                }
            },
            error: function(xhr, status, error) {
                alert("Error: " + (xhr.responseText || error || "Failed to process update"));
                $("#editSellBtn").prop('disabled', false).html('Update Sale');
            }
        });
    });

    // Handle manual discount amount changes
    $(document).on("keyup", "#s_discount_amount", function(e) {
        e.preventDefault();
        var discountAmount = parseFloat($(this).val()) || 0;
        var subtotal = parseFloat($("#subtotal").val()) || 0;
        
        if (discountAmount < 0) {
            alert("Discount cannot be negative");
            $(this).val(0);
            discountAmount = 0;
        }
        
        if (discountAmount > subtotal) {
            alert("Discount cannot be greater than subtotal");
            $(this).val(0);
            discountAmount = 0;
        }
        
        var netTotal = subtotal - discountAmount;
        $("#netTotal").val(netTotal.toFixed(2));
        
        // Update due bill if paid amount exists
        var paidAmount = parseFloat($("#paidBill").val()) || 0;
        $("#dueBill").val((netTotal - paidAmount).toFixed(2));
    });

    // Handle paid amount changes
    $("#paidBill").on("keyup", function(e) {
        e.preventDefault();
        var paidAmount = parseFloat($(this).val()) || 0;
        var netTotal = parseFloat($("#netTotal").val()) || 0;
        
        if (paidAmount < 0) {
            alert("Paid amount cannot be negative");
            $(this).val(0);
            paidAmount = 0;
        }
        
        $("#dueBill").val((netTotal - paidAmount).toFixed(2));
    });

    // Handle return quantity validation
    $(document).on("keyup", ".returnQty", function(e) {
        var input = $(this);
        var row = input.closest("tr");
        var returnQty = parseFloat(input.val()) || 0;
        var orderQty = parseFloat(row.find(".orderQty").val()) || 0;
        
        if (returnQty > orderQty) {
            alert("Return quantity cannot be greater than order quantity");
            input.val(orderQty);
        }
        
        if (returnQty < 0) {
            alert("Return quantity cannot be negative");
            input.val(0);
        }
    });

    // Handle return sell button
    $("#returnSellBtn").click(function(e) {
        e.preventDefault();
        
        if (!confirm("Are you sure you want to process this return?")) {
            alert("Return cancelled");
            return;
        }
        
        $("#returnSellBtn").prop('disabled', true).html('Processing...');
        
        $.ajax({
            url: "app/action/sell_return.php",
            method: "POST",
            data: $("#returnSell").serialize(),
            success: function(response) {
                if ($.trim(response) === "yes") {
                    alert("Product return completed successfully");
                    location.reload();
                } else {
                    alert("Error: " + (response || "Failed to process return"));
                }
                $("#returnSellBtn").prop('disabled', false).html('Process Return');
            },
            error: function(xhr, status, error) {
                alert("Error: " + (xhr.responseText || error || "Failed to process return"));
                $("#returnSellBtn").prop('disabled', false).html('Process Return');
            }
        });
    });

    // Handle edit add new row button
    $("#EditaddNewRowBtn").click(function(e) {
        e.preventDefault();
        editAddNewRow();
    });
});