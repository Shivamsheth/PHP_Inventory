<?php
require_once '../init.php';

if(isset($_POST['delete_purchase']) && isset($_POST['id'])) {
    $purchase_id = $_POST['id'];
    
    try {
        // Start transaction
        $pdo->beginTransaction();
        
        // Get purchase details
        $purchase = $obj->find('purchase_products', 'id', $purchase_id);
        if(!$purchase) {
            throw new Exception("Purchase not found");
        }
        
        // Get product details
        $product = $obj->find('products', 'id', $purchase->product_id);
        if(!$product) {
            throw new Exception("Product not found");
        }
        
        // Get supplier details
        $supplier = $obj->find('suppliar', 'id', $purchase->purchase_suppliar);
        if(!$supplier) {
            throw new Exception("Supplier not found");
        }
        
        // Update product quantity
        $new_quantity = $product->quantity - $purchase->purchase_quantity;
        if($new_quantity < 0) {
            throw new Exception("Cannot delete purchase - product quantity would become negative");
        }
        
        $product_update = array(
            'quantity' => $new_quantity
        );
        $obj->update('products', 'id', $product->id, $product_update);
        
        // Update supplier totals
        $new_total_buy = $supplier->total_buy - $purchase->purchase_subtotal;
        $new_total_paid = $supplier->total_paid - $purchase->purchase_paid_bill;
        $new_total_due = $supplier->total_due - $purchase->purchase_due_bill;
        
        $supplier_update = array(
            'total_buy' => $new_total_buy,
            'total_paid' => $new_total_paid,
            'total_due' => $new_total_due
        );
        $obj->update('suppliar', 'id', $supplier->id, $supplier_update);
        
        // Delete purchase payment records
        $stmt = $pdo->prepare("DELETE FROM purchase_payment WHERE suppliar_id = ? AND payment_amount = ? AND payment_date = ?");
        $stmt->execute([$purchase->purchase_suppliar, $purchase->purchase_paid_bill, $purchase->purchase_date]);
        
        // Delete the purchase record
        $obj->delete('purchase_products', 'id', $purchase_id);
        
        // Commit transaction
        $pdo->commit();
        echo "yes";
        
    } catch(Exception $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        echo $e->getMessage();
    }
} else {
    echo "Invalid request";
}
?>