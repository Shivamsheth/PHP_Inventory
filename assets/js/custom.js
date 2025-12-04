$(document).ready(function() {
    console.log('Document ready - initializing sale functionality');
    console.log('jQuery version:', $.fn.jquery);
    
    // Verify sell button exists
    var sellBtn = $("#sellBtn");
    if (sellBtn.length) {
        console.log('Sell button found');
    } else {
        console.log('Sell button not found in page');
    }
    
    // Check for and display any messages
    var saleMessage = localStorage.getItem('saleMessage');
    if (saleMessage) {
        $("<div>")
            .addClass("alert alert-success alert-dismissible fade show")
            .html(
                saleMessage + 
                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                '<span aria-hidden="true">&times;</span></button>'
            )
            .prependTo("#message-container");
        localStorage.removeItem('saleMessage');
    }
    
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow', function() {
            $(this).remove();
        });
    }, 5000);
    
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

    // Initialize Supplier DataTable
    var suppliarTable;
    if ($("#suppliarTable").length) {
        suppliarTable = $("#suppliarTable").DataTable({
            processing: true,
            serverSide: true,
            serverMethod: "post",
            ajax: {
                url: "app/ajax/suppliar_data.php"
            },
            columns: [
                {data: "suppliar_id"},
                {data: "name"},
                {data: "company"},
                {data: "address"},
                {data: "con_num"},
                {data: "total_buy"},
                {data: "total_paid"},
                {data: "total_due"},
                {data: "action"}
            ]
        });
    }

    // Initialize Staff DataTable
    if ($("#staffTable").length) {
        $("#staffTable").DataTable({
            processing: true,
            serverSide: true,
            serverMethod: "post",
            ajax: {
                url: "app/ajax/staff_data.php"
            },
            columns: [
                {data: "id"},
                {data: "name"},
                {data: "designation"},
                {data: "con_no"},
                {data: "email"},
                {data: "address"},
                {data: "action"}
            ]
        });
    }

    // Initialize Member DataTable
    if ($("#empTable").length) {
        $("#empTable").DataTable({
            processing: true,
            serverSide: true,
            serverMethod: "post",
            ajax: {
                url: "app/ajax/member_data.php"
            },
            columns: [
                {data: "member_id"},
                {data: "name"},
                {data: "company"},
                {data: "address"},
                {data: "con_num"},
                {data: "total_buy"},
                {data: "total_paid"},
                {data: "total_due"},
                {data: "action"}
            ]
        });
    }

    // Initialize Category DataTable
    var catagoryTable;
    if ($("#catagoryTable").length) {
        catagoryTable = $("#catagoryTable").DataTable({
            processing: true,
            serverSide: true,
            serverMethod: "post",
            ajax: {
                url: "app/ajax/catagory_data.php"
            },
            columns: [
                {data: "id"},
                {data: "name"},
                {data: "description"},
                {data: "action"}
            ]
        });
    }

    // Initialize Expense Category DataTable
    var ex_catagoryTable;
    if ($("#ex_catagoryTable").length) {
        ex_catagoryTable = $("#ex_catagoryTable").DataTable({
            processing: true,
            serverSide: true,
            serverMethod: "post",
            ajax: {
                url: "app/ajax/ex_catagory_data.php"
            },
            columns: [
                {data: "id"},
                {data: "name"},
                {data: "description"},
                {data: "action"}
            ]
        });
    }

    // Initialize Product DataTable
    var productTable;
    if ($("#productTable").length) {
        productTable = $("#productTable").DataTable({
            processing: true,
            serverSide: true,
            serverMethod: "post",
            ajax: {
                url: "app/ajax/product_data.php"
            },
            columns: [
                {data: "product_id"},
                {data: "product_name"},
                {data: "brand_name"},
                {data: "catagory_name"},
                {data: "product_source"},
                {data: "quantity"},
                {data: "buy_price"},
                {data: "sell_price"},
                {data: "action"}
            ]
        });
    }

    // Initialize Other Product DataTable
    var otherProductTable;
    if ($("#otherProductTable").length) {
        otherProductTable = $("#otherProductTable").DataTable({
            processing: true,
            serverSide: true,
            serverMethod: "post",
            ajax: {
                url: "app/ajax/factoryProduct_data.php"
            },
            columns: [
                {data: "id"},
                {data: "product_id"},
                {data: "product_name"},
                {data: "brand_name"},
                {data: "catagory_name"},
                {data: "quantity"},
                {data: "product_expense"},
                {data: "sell_price"},
                {data: "action"}
            ]
        });
    }

    // Initialize Purchase DataTable
    var purchaseTable;
    if ($("#purchaseTable").length) {
        purchaseTable = $("#purchaseTable").DataTable({
            processing: true,
            serverSide: true,
            serverMethod: "post",
            ajax: {
                url: "app/ajax/purchase_data.php"
            },
            columns: [
                {data: "id"},
                {data: "product_name"},
                {data: "purchase_date"},
                {data: "purchase_quantity"},
                {data: "purchase_price"},
                {data: "purchase_sell_price"},
                {data: "purchase_net_total"},
                {data: "purchase_due_bill"},
                {data: "return_status"},
                {data: "action"}
            ]
        });
    }

    // Initialize Expense DataTable
    var expenseListTable;
    if ($("#expenseList").length) {
        expenseListTable = $("#expenseList").DataTable({
            processing: true,
            serverSide: true,
            serverMethod: "post",
            ajax: {
                url: "app/ajax/expense_data.php"
            },
            columns: [
                {data: "id"},
                {data: "ex_date"},
                {data: "expense_for"},
                {data: "amount"},
                {data: "expense_cat"},
                {data: "ex_description"},
                {data: "action"}
            ]
        });
    }

    // Initialize Purchase Return DataTable
    var purchaseReturnTable;
    if ($("#purchasereturnTable").length) {
        purchaseReturnTable = $("#purchasereturnTable").DataTable({
            processing: true,
            serverSide: true,
            serverMethod: "post",
            ajax: {
                url: "app/ajax/purchase_return_data.php"
            },
            columns: [
                {data: "id"},
                {data: "sell_id"},
                {data: "suppliar_name"},
                {data: "return_date"},
                {data: "product_name"},
                {data: "return_quantity"},
                {data: "subtotal"},
                {data: "discount"},
                {data: "netTotal"}
            ]
        });
    }

    // Initialize Sell Return DataTable
    var sellReturnTable;
    if ($("#sell_returnList").length) {
        sellReturnTable = $("#sell_returnList").DataTable({
            processing: true,
            serverSide: true,
            serverMethod: "post",
            ajax: {
                url: "app/ajax/sell_return_data.php"
            },
            columns: [
                {data: "id"},
                {data: "customer_name"},
                {data: "invoice_id"},
                {data: "return_date"},
                {data: "amount"}
            ]
        });
    }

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
        console.log('Sell button clicked');
        
        // Validate customer
        var customerName = $("#customer_name").val();
        console.log('Customer name:', customerName);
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
        
        // Collect and validate product data
        var products = [];
        $("#invoiceItem tr").each(function() {
            var $row = $(this);
            var product = {
                id: $row.find(".pid").val(),
                quantity: $row.find(".oqty").val(),
                availableQty: $row.find(".qaty").val(),
                price: $row.find(".price").val(),
                name: $row.find(".pro_name").val()
            };
            if (product.id) {
                products.push(product);
            }
        });
        
        console.log('Products to process:', products);
        
        // Validate quantities
        var quantityError = false;
        products.forEach(function(product) {
            if (parseFloat(product.quantity) > parseFloat(product.availableQty)) {
                alert("Error: Ordered quantity (" + product.quantity + 
                      ") exceeds available stock (" + product.availableQty + 
                      ") for product: " + product.name);
                quantityError = true;
                return false;
            }
        });
        
        if (quantityError) {
            return false;
        }
        
        // Show loading state
        $("#sellBtn").prop('disabled', true).html('Processing...');
        
        var formData = $("#sellForm").serialize();
        console.log('Sending form data:', formData);
        
        $.ajax({
            url: "app/action/sell.php",
            type: "POST",
            dataType: "json",
            data: $("#sellForm").serialize(),
            beforeSend: function() {
                console.log('Starting AJAX request to sell.php');
            },
            success: function(response) {
                console.log('Sale response received:', response);
                
                try {
                    // Parse response if it's a string
                    var data = response;
                    if (typeof response === 'string') {
                        data = JSON.parse(response);
                    }
                    console.log('Parsed data:', data);
                    
                    if (data.success) {
                        // If successful, just redirect to invoice view
                        window.location.href = "index.php?page=view_sell&view_id=" + data.invoice_id;
                    } else {
                        // Only show error if actually failed
                        alert(data.message || "Failed to complete sale");
                        $("#sellBtn").prop('disabled', false).html('Make sell');
                    }
                } catch (err) {
                    console.error('Error:', err);
                    $("#sellBtn").prop('disabled', false).html('Make sell');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX error:', error);
                alert("Error processing sale. Please try again.");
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

    // Handle return quantity validation and calculation
    $(document).on("keyup", ".returnQty", function(e) {
        var input = $(this);
        var row = input.closest("tr");
        var returnQty = parseFloat(input.val()) || 0;
        var orderQty = parseFloat(row.find(".orderQty").val()) || 0;
        
        if (returnQty > orderQty) {
            alert("Return quantity cannot be greater than order quantity");
            input.val(orderQty);
            returnQty = orderQty;
        }
        
        if (returnQty < 0) {
            alert("Return quantity cannot be negative");
            input.val(0);
            returnQty = 0;
        }
        
        // Calculate subtotal and net total
        calculateReturnTotal();
    });
    
    // Calculate return total function
    function calculateReturnTotal() {
        var subtotal = 0;
        
        // Calculate subtotal from all return item rows
        $("#returnSellItem tr").each(function() {
            var returnQty = parseFloat($(this).find(".returnQty").val()) || 0;
            var sellPrice = parseFloat($(this).find(".sellPrice").val()) || 0;
            var rowTotal = returnQty * sellPrice;
            subtotal += rowTotal;
        });
        
        // Update subtotal field
        $("#return_subtotal").val(subtotal.toFixed(2));
        
        // Net total is same as subtotal for return (no discount applied)
        $("#nreturn_etTotal").val(subtotal.toFixed(2));
    }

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

    // Handle purchase return quantity change and calculate total
    $(document).on("keyup", "#p_pn_quantity", function(e) {
        var returnQty = parseFloat($(this).val()) || 0;
        var purchaseQty = parseFloat($("#p_p_quantity").val()) || 0;
        var price = parseFloat($("#p_p_price").val()) || 0;
        
        // Validate return quantity
        if (returnQty > purchaseQty) {
            alert("Return quantity cannot be greater than purchase quantity");
            $(this).val(purchaseQty);
            returnQty = purchaseQty;
        }
        
        if (returnQty < 0) {
            alert("Return quantity cannot be negative");
            $(this).val(0);
            returnQty = 0;
        }
        
        // Calculate subtotal and net total
        var subtotal = returnQty * price;
        $("#p_subtotal").val(subtotal.toFixed(2));
        $("#p_netTotal").val(subtotal.toFixed(2));
    });

    // Handle purchase return button
    $("#purchaserreturnBtn").click(function(e) {
        e.preventDefault();
        
        if (!confirm("Are you sure you want to process this purchase return?")) {
            alert("Return cancelled");
            return;
        }
        
        $("#purchaserreturnBtn").prop('disabled', true).html('Processing...');
        
        $.ajax({
            url: "app/action/purchase_return.php",
            method: "POST",
            data: $("#purchasereturnForm").serialize(),
            success: function(response) {
                if ($.trim(response) === "yes") {
                    alert("Product return completed successfully");
                    location.reload();
                } else {
                    alert("Error: " + (response || "Failed to process return"));
                }
                $("#purchaserreturnBtn").prop('disabled', false).html('return purchase product');
            },
            error: function(xhr, status, error) {
                alert("Error: " + (xhr.responseText || error || "Failed to process return"));
                $("#purchaserreturnBtn").prop('disabled', false).html('return purchase product');
            }
        });
    });

    // Handle edit add new row button
    $("#EditaddNewRowBtn").click(function(e) {
        e.preventDefault();
        editAddNewRow();
    });

    // Handle Category form submission
    $(document).on('submit', '#addCatForm', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        
        $.ajax({
            type: "POST",
            url: "app/action/add_catagory.php",
            data: formData,
            success: function(response) {
                if ($.trim(response) == "yes") {
                    alert("Category added successfully!");
                    $('#addCatForm')[0].reset();
                    $('.catagoryModal').modal('hide');
                    
                    // Refresh the table
                    if (typeof catagoryTable !== 'undefined' && catagoryTable) {
                        catagoryTable.ajax.reload();
                    }
                } else {
                    $('#catWarning').html(response);
                    $('.catWarning-area').removeClass('alert-primary').addClass('alert-danger').show();
                }
            },
            error: function(xhr, status, error) {
                $('#catWarning').html('Error: ' + error);
                $('.catWarning-area').removeClass('alert-primary').addClass('alert-danger').show();
            }
        });
    });

    // Handle Category delete
    $(document).on('click', '#catagoryDelete_btn', function() {
        var id = $(this).data('id');
        if (confirm('Are you sure you want to delete this category?')) {
            $.ajax({
                url: 'app/action/delete_cat.php',
                method: 'POST',
                data: { id: id },
                success: function(response) {
                    if ($.trim(response) == "yes") {
                        alert('Category deleted successfully!');
                        if (typeof catagoryTable !== 'undefined' && catagoryTable) {
                            catagoryTable.ajax.reload();
                        }
                    } else {
                        alert('Error deleting category: ' + response);
                    }
                },
                error: function() {
                    alert('An error occurred while deleting.');
                }
            });
        }
    });

    // Handle Expense Category form submission
    $(document).on('submit', '#addexpenseCat', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        
        $.ajax({
            type: "POST",
            url: "app/action/addexpense_cat.php",
            data: formData,
            success: function(response) {
                if ($.trim(response) == "yes") {
                    alert("Expense category added successfully!");
                    $('#addexpenseCat')[0].reset();
                    $('.expenseCatModal').modal('hide');
                    
                    // Refresh the table
                    if (typeof ex_catagoryTable !== 'undefined' && ex_catagoryTable) {
                        ex_catagoryTable.ajax.reload();
                    }
                } else {
                    alert('Error: ' + response);
                }
            },
            error: function(xhr, status, error) {
                alert('Error: ' + error);
            }
        });
    });

    // Handle Expense Category delete
    $(document).on('click', '#exCatagoryDelete_btn', function() {
        var id = $(this).data('id');
        if (confirm('Are you sure you want to delete this expense category?')) {
            $.ajax({
                url: 'app/action/delete_exCaragroy.php',
                method: 'POST',
                data: { id: id },
                success: function(response) {
                    if ($.trim(response) == "yes") {
                        alert('Expense category deleted successfully!');
                        if (typeof ex_catagoryTable !== 'undefined' && ex_catagoryTable) {
                            ex_catagoryTable.ajax.reload();
                        }
                    } else {
                        alert('Error: ' + response);
                    }
                },
                error: function() {
                    alert('An error occurred while deleting.');
                }
            });
        }
    });
});