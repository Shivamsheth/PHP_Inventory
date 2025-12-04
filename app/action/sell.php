<?php 
    // Start output buffering to prevent any unwanted output
    ob_start();
    
    require_once '../init.php';
    
    // Set proper headers for JSON response
    header('Content-Type: application/json');
    header('Cache-Control: no-cache, must-revalidate');
    
    // Enable error reporting
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
    
    // Function to send JSON response and exit
    function sendJsonResponse($success, $message, $invoice_id = null) {
        // Clear any buffered output
        if (ob_get_length()) ob_clean();
        
        $response = [
            'success' => $success,
            'message' => $message
        ];
        if ($invoice_id !== null) {
            $response['invoice_id'] = $invoice_id;
        }
        
        error_log('Sending response: ' . json_encode($response));
        echo json_encode($response);
        exit;
    }
    
    try {
        // Enable error logging
        error_log("Starting sale process");
        
        // Validate required fields
        if (!isset($_POST['customer_name']) || !isset($_POST['orderdate'])) {
            throw new Exception("Missing required fields: customer and order date");
        }

        // Validate customer exists
        $customer_name = $_POST['customer_name'];
        error_log("Customer ID: " . $customer_name);
        
        $find_customer = $obj->find('member', 'id', $customer_name);
        if (!$find_customer) {
            throw new Exception("Customer not found");
        }
        $find_customer_name = $find_customer->name;
        error_log("Customer found: " . $find_customer_name);

        // Generate invoice number
        $invoice_number = "S" . time();
        error_log("Generated invoice number: " . $invoice_number);
        
        // Convert date
        $orderdate = $obj->convertDateMysql($_POST['orderdate']);
        error_log("Order date: " . $orderdate);

        // Validate product data
        $total_quantity = $_POST['total_quantity'] ?? [];
        $orderQuantity = $_POST['orderQuantity'] ?? [];
        $price = $_POST['price'] ?? [];
        $totalPrice = $_POST['totalPrice'] ?? [];
        $pro_name = $_POST['pro_name'] ?? [];
        $pid = $_POST['pid'] ?? [];

        error_log("Received product data - PIDs: " . print_r($pid, true));
        error_log("Order quantities: " . print_r($orderQuantity, true));

        if (empty($pid) || empty($orderQuantity)) {
            throw new Exception("No products selected");
        }

        // Validate each product's stock before proceeding
        foreach ($pid as $index => $productId) {
            $stmt = $pdo->prepare("SELECT quantity, product_name FROM products WHERE id = ?");
            $stmt->execute([$productId]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$product) {
                throw new Exception("Product not found: " . ($pro_name[$index] ?? 'Unknown'));
            }
            
            if ($orderQuantity[$index] > $product['quantity']) {
                throw new Exception("Insufficient stock for " . $product['product_name'] . 
                                  " (Available: " . $product['quantity'] . 
                                  ", Requested: " . $orderQuantity[$index] . ")");
            }
        }
        
        error_log("Products count: " . count($pid));

        // Get other fields with defaults
        $subtotal = floatval($_POST['subtotal'] ?? 0);
        $discount = floatval($_POST['s_discount_amount'] ?? 0);
        $prev_due = floatval($_POST['prev_due'] ?? 0);
        $netTotal = floatval($_POST['netTotal'] ?? 0);
        $paidBill = floatval($_POST['paidBill'] ?? 0);
        $dueBill = floatval($_POST['dueBill'] ?? 0);
        $payMethode = $_POST['payMethode'] ?? 'Cash';

        error_log("Sale details - Subtotal: $subtotal, Paid: $paidBill, Due: $dueBill");

        // Store the invoice
        try {
            $result = $obj->storeCustomerOrderInvoice(
                $invoice_number,
                $customer_name,
                $orderdate,
                $find_customer_name,
                $total_quantity,
                $orderQuantity,
                $price,
                $totalPrice,
                $pro_name,
                $pid,
                $subtotal,
                $discount,
                $prev_due,
                $netTotal,
                $paidBill,
                $dueBill,
                $payMethode
            );
            
            if ($result) {
                error_log("Sale completed successfully with invoice ID: " . $result);
                sendJsonResponse(true, 'Sale completed successfully!', $result);
            } else {
                throw new Exception("Database operation failed");
            }
        } catch (Exception $e) {
            error_log("Database Error: " . $e->getMessage());
            throw new Exception("Database error: " . $e->getMessage());
        }
        
    } catch (Exception $e) {
        error_log("Sale Error: " . $e->getMessage());
        http_response_code(500);
        sendJsonResponse(false, $e->getMessage());
    }
 ?>