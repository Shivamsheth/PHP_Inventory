<!-- Content Wrapper. Contains page content  -->
<div class="content-wrapper">
 <!-- Main content -->
          <section class="content mt-5">
            <div class="container-fluid">
             <div class="card-header">
                <h3 class="card-title mt-3">Edit purchase Product</h3>
              </div>
              <!-- /.card-header -->
               <div class="row">
                 <div class="col-md-12 col-lg-12 mt-3">
                   <div class="card">
			<?php 
				if (isset($_GET['edit_id'])) {
					$edit_id =  $edit_id = $_GET['edit_id'];
					$purchase_data = $obj->find('purchase_products','id',$edit_id);

					if ($purchase_data) {
						?>
							 <form id="purchaseEditForm">
				<div class="card-header">
                   <div class="row">
                    <div class="col-md-6 col-lg-6">
                     <div class="row">
                       <div class="col-md-9 col-lg-9">
                          <div class="form-group">
                      <label for="p_supliar">Supplier name *</label>
                      <select name="p_supliar" id="p_supliar" class="form-control  select2">
                        <option selected disabled>Select a Supplier </option>
                        <?php 

                        $all_supplier = $obj->all('suppliar');
                      $select_val = $purchase_data->purchase_suppliar;

                      foreach ($all_supplier as $supplier) {
                      if ($select_val == $supplier->id) {
                        $selected = 'selected';
                      }else{
                         $selected = '';
                      }
                      ?>  
                        <option <?php echo $selected;?> value="<?=$supplier->id;?>"><?=$supplier->name;?></option>
                      <?php 
                    }
                          
                         ?>
                      </select>
                    </div>
                       </div>
                       <div class="col-md-3 col-lg-3">
                         <div class="form-group" style="margin-top: 30px;">
                            <label for=""></label>
                            <button type="button" class="btn btn-primary rounded-0" data-toggle="modal" data-target=".suppliarModal"><i class="fas fa-plus"></i> Add new</button>
                          </div>
                       </div>
                     </div>
                    </div>
                    <div class="col-md-6 col-lg-6">
                      <label for="puchar_date">Purchase date *</label>
                      <div class="form-group">
                        <input type="text" class="form-control datepicker" name="puchar_date" id="puchar_date" value="<?=$purchase_data->purchase_date;?>">
                        <input type="text" hidden name="edit_id" value="<?php echo $edit_id; ?>">
                      </div>
                    </div>
                  </div>
                    <div class="row">
                      <div class="col-md-10 col-lg-10">
                        <div class="form-group">
                      <label for="p_product_name">purchas product *</label>
                      <input type="text" name="p_product_name" id="p_product_name" readonly class="form-control" value="<?=$purchase_data->product_name;?>">
                    </div>
                      </div>
                       <div class="col-md-2 col-lg-2">
                       	<div class="form-group">
                       		<input type="text" hidden name="product_id" value="<?=$purchase_data->product_id; ?>">
                       	</div>
                       </div>
                    </div>
                    <div class="row">
                    <div class="cl-md-3 col-lg-3">
                      <?php 
                        $findthis_stock = $obj->find('products','id',$purchase_data->product_id);
                       ?>
                       <div class="form-group">
                      <label for="p_p_quantity">previous Quantity *</label>
                      <input type="number" class="form-control" id="p_p_quantity" name="p_p_quantity" placeholder="stock quantity" readonly value="<?=$findthis_stock->quantity;?>">
                      </div>
                      </div>
                       <div class="cl-md-3 col-lg-3">
                       <div class="form-group">
                      <label for="p_pn_quantity">Purchase quantity *</label>
                      <input type="number" class="form-control" id="p_pn_quantity" name="p_pn_quantity" placeholder="Purchase quantity" value="<?=$purchase_data->purchase_quantity;?>">
                      <input type="text" name="this_buy_qnty" hidden value="<?=$purchase_data->purchase_quantity;?>">
                      </div>
                      </div>
                    <div class="cl-md-3 col-lg-3">
                      <div class="form-group">
                      <label for="p_p_price">Product price *</label>
                      <input type="number" class="form-control" id="p_p_price" name="p_p_price" placeholder="Purchase price" value="<?=$purchase_data->purchase_price;?>">
                      </div>
                      </div>
                    <div class="cl-md-3 col-lg-3">
                      <div class="form-group">
                      <label for="p_p_sell_price">Sell price *</label>
                      <input type="number" class="form-control" id="p_p_sell_price" name="p_p_sell_price" placeholder="Sell price" value="<?=$purchase_data->purchase_sell_price;?>">
                      </div>
                      </div>
                    </div>
                </div>
                <div class="card-body">
                 <div class="row">
                   <div class="col-md-10 offset-md-1">
                      <div class="card" style="background: #f1eaea40;">
                    <div class="card-body">
                      <div class="form-group">
                        <div class="row">
                          <div class="col-md-3">
                            <label for="p_subtotal">Subtoal</label>
                          </div> 
                          <div class="col-md-8">
                            <input type="number" class="form-control form-control-sm" name="p_subtotal" id="p_subtotal" value="<?=$purchase_data->purchase_subtotal;?>">
                        </div>  
                        </div>
                     </div>

                      <div class="form-group">
                       <div class="row">
                         <div class="col-md-3">
                           <label for="p_netTotal">Net Total</label>
                         </div>
                         <div class="col-md-8">
                          <input type="number" class="form-control form-control-sm" name="p_netTotal" id="p_netTotal"  value="<?=$purchase_data->purchase_net_total;?>">
                         </div>
                       </div>
                     </div>
                      <div class="form-group">
                        <div class="row">
                          <div class="col-md-3">
                            <label for="p_paidBill">Paid bill</label>
                          </div>
                          <div class="col-md-8">
                         <input type="number" class="form-control form-control-sm" name="p_paidBill" id="p_paidBill" value="<?=$purchase_data->purchase_paid_bill;?>">
                       </div> 
                        </div>
                      </div>
                      <div class="form-group">
                       <div class="row">
                         <div class="col-md-3">
                           <label for="p_dueBill">Due bill</label>
                         </div>
                         <div class="col-md-8">
                           <input type="number" class="form-control form-control-sm" name="p_dueBill" id="p_dueBill" value="<?=$purchase_data->purchase_due_bill;?>">
                         </div>
                       </div>
                       
                     </div>
                      <div class="form-group">
                       <div class="row">
                         <div class="col-md-3">
                           <label for="p_payMethode">Payment Methode</label>
                         </div>
                         <div class="col-md-8">
                            <select name="p_payMethode" id="p_payMethode" class="form-control form-control-sm select2">
                             <?php 

                        $all_methode = $obj->all('paymethode');
                  		$select_val = $purchase_data->purchase_pamyent_by;

	                    foreach ($all_methode as $payMethode) {
	                    if ($select_val == $payMethode->name) {
	                      $selected = 'selected';
	                    }else{
	                       $selected = '';
	                    }
	                    ?>  
	                      <option <?php echo $selected;?> value="<?=$payMethode->name;?>"><?=$payMethode->name;?></option>
	                    <?php 
	                  }
                          
                         ?>
                       </select>
                         </div>
                       </div>
                     </div>
                      <div class="form-group">
                         <button type="submit" class="btn btn-primary btn-block mt-4 rounded-0" id="purchaseEditBtn">Purchase product </button>
                      </div>
                      </div>
                  </div>
                   </div>
                 </div>
                   
                </div>
              </form>
						<?php 
					}

				}
			 ?>
               

           
         </div>
                  </div>
                 </div>
               </div>
            </div>
            <!-- /.card-body -->
            <!-- /.row -->
            </div><!--/. container-fluid -->
          </section>
          <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->
<script>
$(document).ready(function() {
    // Handle form submission
    $("#purchaseEditForm").on('submit', function(e) {
        e.preventDefault();
        
        // Disable submit button
        $("#purchaseEditBtn").prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');
        
        // Get form data
        var formData = $(this).serialize();
        
        $.ajax({
            url: 'app/action/edit_purchase.php',
            type: 'POST',
            data: formData,
            success: function(response) {
                if(response.trim() === 'yes') {
                    alert('Purchase updated successfully!');
                    window.location.href = 'index.php?page=buy_list';
                } else {
                    alert('Error: ' + response);
                    $("#purchaseEditBtn").prop('disabled', false).html('Update Purchase');
                }
            },
            error: function(xhr, status, error) {
                alert('Error updating purchase: ' + error);
                $("#purchaseEditBtn").prop('disabled', false).html('Update Purchase');
            }
        });
    });
    // Function to calculate totals
    function calculateTotals() {
        var quantity = parseFloat($("#p_pn_quantity").val()) || 0;
        var price = parseFloat($("#p_p_price").val()) || 0;
        
        // Calculate subtotal
        var subtotal = quantity * price;
        $("#p_subtotal").val(subtotal.toFixed(2));
        
        // Net total is same as subtotal since no discount
        $("#p_netTotal").val(subtotal.toFixed(2));
        
        // Calculate due amount
        var paidAmount = parseFloat($("#p_paidBill").val()) || 0;
        var dueAmount = subtotal - paidAmount;
        $("#p_dueBill").val(dueAmount.toFixed(2));
    }
    
    // Calculate on quantity change
    $("#p_pn_quantity").on('input', calculateTotals);
    
    // Calculate on price change
    $("#p_p_price").on('input', calculateTotals);
    
    // Calculate on paid amount change
    $("#p_paidBill").on('input', calculateTotals);
    
    // Initial calculation
    calculateTotals();
});
</script>