<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark"><!-- Dashboard v2 --></h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Catagory</li>
            </ol>
            </div><!-- /.col -->
            </div><!-- /.row -->
            </div><!-- /.container-fluid -->
          </div>
          <!-- /.content-header -->
          <!-- Main content -->
          <section class="content">
            <div class="container-fluid">
                 <div class="card">
            <div class="card-body">
                  <!-- /.card-header -->
                  
                     <div class="calculation-area">

                      <div class="row">
                           <div class="col-12 col-sm-6 col-md-4">
                          <div class="info-box bg-success">
                            <div class="info-box-content">
                              <span class="info-box-text">Total Total Sell</span>
                              <span class="info-box-number"> 
                                <?php 
                                  $stmt = $pdo->prepare("SELECT SUM(`purchase_subtotal`) FROM `purchase_products`");
                                  $stmt->execute();
                                  $res = $stmt->fetch(PDO::FETCH_NUM) ;

                                  echo $res[0];

                                ?>
                                </span>
                            </div>
                             <span class="info-box-icon"><i class="material-symbols-outlined">sell</i></span>
                            <!-- /.info-box-content -->
                          </div>
                          <!-- /.info-box -->
                        </div>

                   <div class="col-12 col-sm-6 col-md-4">
                          <div class="info-box bg-danger">
             
                            <div class="info-box-content">
                              <span class="info-box-text">Total Paid Amount</span>
                              <span class="info-box-number"> 
                                <?php 
                                  $stmt = $pdo->prepare("SELECT SUM(`paid_amount`) FROM `invoice`");
                                  $stmt->execute();
                                  $res = $stmt->fetch(PDO::FETCH_NUM);

                                  echo $res[0];

                                ?>
                                </span>
                            </div>
                              <span class="info-box-icon">

                                <i class="material-symbols-outlined">paid</i></span>
                            <!-- /.info-box-content -->
                          </div>
                          <!-- /.info-box -->
                        </div>

                         <div class="col-12 col-sm-6 col-md-4">
                          <div class="info-box bg-info">
                         
                            <div class="info-box-content">
                              <span class="info-box-text">Total Due Amount</span>
                              <span class="info-box-number"> 
                                <?php 
                                  $stmt = $pdo->prepare("SELECT SUM(`due_amount`) FROM `invoice`");
                                  $stmt->execute();
                                  $res = $stmt->fetch(PDO::FETCH_NUM);

                                  echo $res[0];

                                ?>
                                </span>
                            </div>
                             <span class="info-box-icon "><i  class="material-symbols-outlined">money</i></span>
                            <!-- /.info-box-content -->
                          </div>
                          <!-- /.info-box -->
                        </div>
                          <!-- /.info-box -->
                        </div>
                    </div>
                  </div>
                </div>
            
<div class="card">
            <div class="card-body">
                     <div class="card-header">
                    <h3 class="card-title"><b>Total Product List</b></h3>
                    <a href="index.php?page=add_product" target="_blank" class="btn btn-primary btn-sm float-right rounded-0" ><i class="fas fa-plus"></i> New Product</a>
                  </div>
                  
                    <div class="table-responsive">
                      <table id="purchaseTable" class="table table-bordered table-striped">
                        <thead>
                          <tr>
                            <th>Id</th>
                            <th>Product name</th>
                            <th>Purchase date</th>
                            <th>Purchase Quantity</th>
                            <th>Purchase price</th>
                            <th>Sell price</th>
                            <th>Net Total</th>
                            <th>Due Bill</th>
                            <th>Return Status</th>
                            <th style="min-width:60px">Update</th>
                            <th style="min-width:60px">Delete</th>
                          </tr>
                        </thead>
                      </table>

<script type="text/javascript">
$(document).ready(function() {
    var purchaseTable = $('#purchaseTable').DataTable({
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
            {"data": "purchase_quantity"},
            {"data": "purchase_price"},
            {"data": "purchase_sell_price"},
            {"data": "purchase_net_total"},
            {"data": "purchase_due_bill"},
            {"data": "return_status"},
            {
                "data": null,
                "orderable": false,
                "searchable": false,
                "className": "text-center",
                "render": function(data, type, row) {
                    return '<a href="index.php?page=purchase_edit&edit_id=' + row.id + '" class="btn btn-warning btn-sm">Update</a>';
                }
            },
            {
                "data": null,
                "orderable": false,
                "searchable": false,
                "className": "text-center",
                "render": function(data, type, row) {
                    return '<button onclick="deletePurchase(' + row.id + ')" class="btn btn-danger btn-sm">Delete</button>';
                }
            }
        ],
        "order": [[2, "desc"]],
        "pageLength": 25,
        "responsive": true,
        "autoWidth": false
    });

    // Function to handle purchase deletion
    window.deletePurchase = function(id) {
        if (confirm("Are you sure you want to delete this purchase?")) {
            var button = $('button[onclick="deletePurchase(' + id + ')"]');
            button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Deleting...');

            $.ajax({
                url: 'app/action/delete_purchase.php',
                type: 'POST',
                data: {
                    delete_purchase: 1,
                    id: id
                },
                success: function(response) {
                    if (response.trim() === 'yes') {
                        // Show success message
                        var alertDiv = '<div class="alert alert-success alert-dismissible fade show">' +
                                     '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                                     '<strong>Success!</strong> Purchase deleted successfully!' +
                                     '</div>';
                        $('.content').first().prepend(alertDiv);
                        
                        // Refresh the table
                        purchaseTable.ajax.reload(null, false);
                        
                        // Auto dismiss alert after 3 seconds
                        setTimeout(function() {
                            $('.alert').fadeOut('slow', function() { $(this).remove(); });
                        }, 3000);
                    } else {
                        // Show error message
                        var alertDiv = '<div class="alert alert-danger alert-dismissible fade show">' +
                                     '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                                     '<strong>Error!</strong> ' + response +
                                     '</div>';
                        $('.content').first().prepend(alertDiv);
                        button.prop('disabled', false).html('Delete');
                    }
                },
                error: function(xhr, status, error) {
                    // Show error message
                    var alertDiv = '<div class="alert alert-danger alert-dismissible fade show">' +
                                 '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                                 '<strong>Error!</strong> Failed to delete purchase: ' + error +
                                 '</div>';
                    $('.content').first().prepend(alertDiv);
                    button.prop('disabled', false).html('Delete');
                }
            });
        }
    };
});
</script>
</script>
                    </div>
                  </div>
                  <!-- /.card-body -->
                </div>
                  <!-- /.card-body -->
                </div>
          </section>
          