<?php
require_once '../init.php';

if(isset($_POST['getSupplierTotalDue']) && isset($_POST['id'])) {
    $supplier_id = $_POST['id'];
    $supplier = $obj->find('suppliar', 'id', $supplier_id);
    
    if($supplier) {
        echo json_encode([
            'total_due' => $supplier->total_due
        ]);
    } else {
        echo json_encode(null);
    }
}
?>