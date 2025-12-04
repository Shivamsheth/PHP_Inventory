<?php
require_once '../init.php';

if(isset($_POST['getProductInfo']) && isset($_POST['id'])) {
    $product_id = $_POST['id'];
    $product = $obj->find('products', 'id', $product_id);
    
    if($product) {
        echo json_encode([
            'quantity' => $product->quantity,
            'buy_price' => $product->buy_price,
            'sell_price' => $product->sell_price
        ]);
    } else {
        echo json_encode(null);
    }
}
?>