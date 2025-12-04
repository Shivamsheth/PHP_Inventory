<?php 
require_once '../init.php';

if (isset($_POST)) {
    try {
        // Start transaction
        $pdo->beginTransaction();
        
        // Get all required POST data
        $edit_id = $_POST['edit_id'];
        $p_supliar = $_POST['p_supliar'];
        $puchar_date = $obj->convertDateMysql($_POST['puchar_date']);
        $product_id = $_POST['product_id'];
        $p_p_quantity = $_POST['p_p_quantity']; // Previous stock
        $p_pn_quantity = $_POST['p_pn_quantity']; // New purchase quantity
        $this_buy_qnty = $_POST['this_buy_qnty']; // Original purchase quantity
        
        // Calculate quantity changes
        $edit_qty = $this_buy_qnty - $p_pn_quantity;
        $new_quantity = $p_p_quantity - $edit_qty;
        
        // Validate new quantity
        if ($new_quantity < 0) {
            throw new Exception("Error: Final stock quantity would be negative");
        }
        
        $p_p_price = $_POST['p_p_price'];
        $p_p_sell_price = $_POST['p_p_sell_price'];
        $p_subtotal = $_POST['p_subtotal'];
        $p_netTotal = $_POST['p_netTotal'];
        $p_paidBill = $_POST['p_paidBill'];
        $p_dueBill = $_POST['p_dueBill'];
        $p_payMethode = $_POST['p_payMethode'];
        $user = $_SESSION['user_id'];
        
        // Get original purchase to update supplier balance
        $original_purchase = $obj->find('purchase_products', 'id', $edit_id);
        if (!$original_purchase) {
            throw new Exception("Original purchase record not found");
        }
        
        // Get supplier to update totals
        $supplier = $obj->find('suppliar', 'id', $p_supliar);
        if (!$supplier) {
            throw new Exception("Supplier not found");
        }
        
        // Calculate new supplier totals
        $old_total = $original_purchase->purchase_net_total;
        $old_paid = $original_purchase->purchase_paid_bill;
        
        $supplier_total = ($supplier->total_buy - $old_total) + $p_netTotal;
        $supplier_paid = ($supplier->total_paid - $old_paid) + $p_paidBill;
        $supplier_due = $supplier_total - $supplier_paid;
        
        // Update supplier totals
        $supplier_update = array(
            'total_buy' => $supplier_total,
            'total_paid' => $supplier_paid,
            'total_due' => $supplier_due
        );
        $sup_update_res = $obj->update('suppliar', 'id', $p_supliar, $supplier_update);
        if (!$sup_update_res) {
            throw new Exception("Failed to update supplier totals");
        }
        
        // Update purchase record
        $purchase_query = array(
            'purchase_date' => $puchar_date,
            'purchase_suppliar' => $p_supliar,
            'purchase_quantity' => $p_pn_quantity,
            'purchase_price' => $p_p_price,
            'purchase_sell_price' => $p_p_sell_price,
            'purchase_subtotal' => $p_subtotal,
            'purchase_net_total' => $p_netTotal,
            'purchase_paid_bill' => $p_paidBill,
            'purchase_due_bill' => $p_dueBill,
            'purchase_pamyent_by' => $p_payMethode
        );
        $res = $obj->update('purchase_products', 'id', $edit_id, $purchase_query);
        if (!$res) {
            throw new Exception("Failed to update purchase record");
        }
        
        // Update product stock
        $product_update_query = array(
            'quantity' => $new_quantity,
            'buy_price' => $p_p_price,
            'sell_price' => $p_p_sell_price,
            'last_update_at' => $puchar_date
        );
        $product_update_res = $obj->update('products', 'id', $product_id, $product_update_query);
        if (!$product_update_res) {
            throw new Exception("Failed to update product stock");
        }
        
                // Update payment record
        $this_payment = $obj->find('purchase_payment', 'suppliar_id', $p_supliar);
        if ($this_payment) {
            $payment_update = array(
                'payment_amount' => $p_paidBill,
                'payment_type' => $p_payMethode,
                'payment_date' => $puchar_date
            );
            $paymnent_update_res = $obj->update('purchase_payment', 'id', $this_payment->id, $payment_update);
        
        // Commit transaction
        $pdo->commit();
        echo "yes";
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        echo $e->getMessage();
    }
} else {
    echo "Invalid request";
}
?>