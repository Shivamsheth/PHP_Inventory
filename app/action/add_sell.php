<?php
require_once '../init.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $response = ['success' => false, 'message' => '', 'debug' => []];
    
    try {
        // Log incoming request
        $response['debug']['post_data'] = $_POST;
        
        // Validate required fields
        $required_fields = ['customer_name', 'orderdate', 'product_id', 'quantity', 'price', 'subtotal', 'netTotal', 'paidBill', 'dueBill', 'payMethode'];
        $missing_fields = [];
        
        foreach ($required_fields as $field) {
            if (!isset($_POST[$field]) || (is_array($_POST[$field]) && empty($_POST[$field])) || (!is_array($_POST[$field]) && trim($_POST[$field]) === '')) {
                $missing_fields[] = $field;
            }
        }
        
        if (!empty($missing_fields)) {
            throw new Exception("Missing required fields: " . implode(", ", $missing_fields));
        }
        
        // Start transaction
        $pdo->beginTransaction();
        $response['debug']['transaction_started'] = true;
        
        // Generate invoice number
        $date = date('Ymd');
        $stmt = $pdo->prepare("SELECT MAX(CAST(SUBSTRING_INDEX(invoice_number, '-', -1) AS UNSIGNED)) as last_num 
                              FROM invoice 
                              WHERE invoice_number LIKE :pattern");
        $pattern = "INV-$date-%";
        $stmt->execute([':pattern' => $pattern]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $next_num = str_pad(($result['last_num'] ?? 0) + 1, 4, '0', STR_PAD_LEFT);
        $invoice_number = "INV-$date-$next_num";
        
        $response['debug']['invoice_number'] = $invoice_number;
        
        // Validate stock availability
        foreach ($_POST['product_id'] as $key => $product_id) {
            $stmt = $pdo->prepare("SELECT quantity FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$product) {
                throw new Exception("Product not found: ID " . $product_id);
            }
            
            if ($product['quantity'] < $_POST['quantity'][$key]) {
                throw new Exception("Insufficient stock for product ID " . $product_id);
            }
        }
        
        // Insert invoice
        $stmt = $pdo->prepare("INSERT INTO invoice (invoice_number, customer_id, invoice_date, subtotal, net_total, paid_bill, due_bill, payment_method, created_at) 
                              VALUES (:invoice_number, :customer_id, :invoice_date, :subtotal, :net_total, :paid_bill, :due_bill, :payment_method, NOW())");
        
        $stmt->execute([
            ':invoice_number' => $invoice_number,
            ':customer_id' => $_POST['customer_name'],
            ':invoice_date' => $_POST['orderdate'],
            ':subtotal' => $_POST['subtotal'],
            ':net_total' => $_POST['netTotal'],
            ':paid_bill' => $_POST['paidBill'],
            ':due_bill' => $_POST['dueBill'],
            ':payment_method' => $_POST['payMethode']
        ]);
        
        $invoice_id = $pdo->lastInsertId();
        $response['debug']['invoice_id'] = $invoice_id;
        
        // Insert invoice details and update stock
        foreach ($_POST['product_id'] as $key => $product_id) {
            // Insert invoice detail
            $stmt = $pdo->prepare("INSERT INTO invoice_details (invoice_id, product_id, product_name, quantity, price, total_price) 
                                  VALUES (:invoice_id, :product_id, :product_name, :quantity, :price, :total_price)");
            
            $stmt->execute([
                ':invoice_id' => $invoice_id,
                ':product_id' => $product_id,
                ':product_name' => $_POST['product_name'][$key],
                ':quantity' => $_POST['quantity'][$key],
                ':price' => $_POST['price'][$key],
                ':total_price' => $_POST['price'][$key] * $_POST['quantity'][$key]
            ]);
            
            // Update stock
            $stmt = $pdo->prepare("UPDATE products SET quantity = quantity - :sold_qty WHERE id = :product_id");
            $stmt->execute([
                ':sold_qty' => $_POST['quantity'][$key],
                ':product_id' => $product_id
            ]);
        }
        
        // Record payment if amount > 0
        if ($_POST['paidBill'] > 0) {
            $stmt = $pdo->prepare("INSERT INTO sell_payment (invoice_id, customer_id, payment_date, payment_amount, payment_type) 
                                  VALUES (:invoice_id, :customer_id, :payment_date, :payment_amount, :payment_type)");
            
            $stmt->execute([
                ':invoice_id' => $invoice_id,
                ':customer_id' => $_POST['customer_name'],
                ':payment_date' => $_POST['orderdate'],
                ':payment_amount' => $_POST['paidBill'],
                ':payment_type' => $_POST['payMethode']
            ]);
        }
        
        // Update customer records
        $stmt = $pdo->prepare("UPDATE member SET due = due + :new_due WHERE id = :customer_id");
        $stmt->execute([
            ':new_due' => $_POST['dueBill'],
            ':customer_id' => $_POST['customer_name']
        ]);
        
        // All operations successful, commit transaction
        $pdo->commit();
        $response['success'] = true;
        $response['message'] = "Sale completed successfully";
        $response['invoice_id'] = $invoice_id;
        
    } catch (Exception $e) {
        // Rollback transaction on error
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
            $response['debug']['transaction_rolled_back'] = true;
        }
        
        $response['message'] = $e->getMessage();
        $response['debug']['error'] = [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ];
        
        error_log("Sale Error: " . $e->getMessage() . "\n" . $e->getTraceAsString());
    }
    
    echo json_encode($response, JSON_PRETTY_PRINT);
    exit;
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
