$(document).ready(function() {
    var purchaseTable = $("#purchaseTable").DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "app/ajax/purchase_data.php",
            "type": "POST"
        },
        "columns": [
            {"data": "id"},
            {"data": "product_name"},
            {"data": "purchase_date"},
            {"data": "quantity"},
            {"data": "purchase_price"},
            {"data": "purchase_sell_price"},
            {"data": "purchase_subtotal"},
            {"data": "purchase_due_bill"},
            {"data": "return_status"},
            {
                "data": null,
                "render": function(data, type, row) {
                    return '<div class="btn-group">' +
                        '<a href="index.php?page=purchase_view&view_id=' + row.id + '" class="btn btn-info btn-sm" title="View"><i class="fas fa-eye"></i></a> ' +
                        '<a href="index.php?page=purchase_edit&edit_id=' + row.id + '" class="btn btn-primary btn-sm" title="Edit"><i class="fas fa-edit"></i></a> ' +
                        '<button type="button" class="btn btn-danger btn-sm delete-purchase" data-id="' + row.id + '" title="Delete"><i class="fas fa-trash"></i></button>' +
                        '</div>';
                }
            }
        ],
        "order": [[2, 'desc']], // Order by purchase date descending
        "pageLength": 25
    });

    // Handle delete button click
    $('#purchaseTable tbody').on('click', '.delete-purchase', function() {
        var button = $(this);
        var purchaseId = button.data('id');

        if(confirm('Are you sure you want to delete this purchase?')) {
            // Disable the button to prevent double-click
            button.prop('disabled', true);

            $.ajax({
                url: 'app/action/delete_purchase.php',
                type: 'POST',
                data: {
                    delete_purchase: 1,
                    id: purchaseId
                },
                success: function(response) {
                    if(response.trim() === 'yes') {
                        alert('Purchase deleted successfully!');
                        purchaseTable.ajax.reload(null, false);
                    } else {
                        alert('Error: ' + response);
                        button.prop('disabled', false);
                    }
                },
                error: function(xhr, status, error) {
                    alert('Error deleting purchase: ' + error);
                    button.prop('disabled', false);
                }
            });
        }
    });
});