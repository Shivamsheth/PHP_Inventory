<?php

/**
 * the user class
 */
class Objects {
	protected $pdo;

	// construct $pdo
	function __construct($pdo) {
		$this->pdo = $pdo;
	}

	// prevent sql injection
	public function escape($var) {
		$var = trim($var);
		$var = htmlspecialchars($var);
		$var = stripcslashes($var);
		return $var;
	}


	public function create($table, $fields = array()) {
		$columns = implode(',', array_keys($fields));
		$values = ":" . implode(', :', array_keys($fields));
		$sql = "INSERT INTO {$table}({$columns}) VALUES($values)";

		if ($stmt = $this->pdo->prepare($sql)) {
			foreach ($fields as $key => $data) {
				$stmt->bindValue(":" . $key, $data);
			}

			$stmt->execute();
			return $this->pdo->lastInsertId();
		}
	}

	public function update($table, $colum_name, $id, $fields = array()) {
		$columns = '';

		$i = 1;
		foreach ($fields as $name => $value) {
			$columns .= "{$name} = :{$name}";
			if ($i < count($fields)) {
				$columns .= ', ';
			}
			$i++;
		}

		$sql = "UPDATE {$table} SET {$columns} WHERE {$colum_name} = {$id}";
		if ($stmt = $this->pdo->prepare($sql)) {
			foreach ($fields as $key => $value) {
				$stmt->bindValue(":" . $key, $value);
			}
			$stmt->execute();
			return $stmt->rowCount();
		}

	} // end of update

	public function delete($table, $array) {
		$sql = "DELETE FROM {$table}";
		$where = " WHERE ";
		foreach ($array as $key => $value) {
			$sql .= "{$where} {$key} = :{$key}";
			$where = " AND ";
		}
		if ($stmt = $this->pdo->prepare($sql)) {
			foreach ($array as $key => $value) {
				$stmt->bindValue(":" . $key, $value);
			}
			$stmt->execute();
		}
	}



// find all data from table
	public function all($table) {
		$stmt = $this->pdo->prepare("SELECT * FROM " . $table . "");
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_OBJ);
	}


	// find a specific data
	public function find($table,$column,$value) {
		$stmt = $this->pdo->prepare("SELECT * FROM " . $table . " WHERE " . $column . " = :value LIMIT 1");
		$stmt->bindParam(":value", $value);
		$stmt->execute();
		return $stmt->fetch(PDO::FETCH_OBJ);
	}
	// findWhere
	public function findWhere($table,$column,$value) {
		$stmt = $this->pdo->prepare("SELECT * FROM " . $table . " WHERE " . $column . " = :value ORDER BY id DESC");
		$stmt->bindParam(":value", $value);
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_OBJ);
	}


// Count row form table
	public function total_count($table) {
		$stmt = $this->pdo->prepare("SELECT * FROM " . $table . " ");
		$stmt->execute();
		$stmt->fetchAll(PDO::FETCH_OBJ);
		$count = $stmt->rowCount();
		return $count;
	}

	public function shortSummery($content,$len)
	{
		$content =  substr($content, 0, $len);
		return $content .= "....";
	}



	public function uploadImage($file,$folderPath)
	{
		$fileName = basename($file['name']);
		$fileTmp  = $file['tmp_name'];
		$fileSize  = $file['size'];
		$error  = $file['error'];

		$ext = explode(".", $fileName);
		$ext = strtolower(end($ext));

		$allowedExt = array('jpg','png','jpeg');

		if (in_array($ext, $allowedExt) === true)
		{
			if ($fileSize <= ( 1024 * 2 ) * 1024)
			{
				$fileRoot = 'img_' . time() . '_' . $fileName;
				move_uploaded_file($fileTmp, $_SERVER["DOCUMENT_ROOT"] . '/client/fiver/drive/admin/upload/' . $folderPath . '/' . $fileRoot);
				return $fileRoot;

			}else{
				$GLOBALS['imageError'] = "This file size is too large";
			}
		}else{
			$GLOBALS['imageError'] = "This file type is not allowed";
		}
	}

	// display the message
	public function message(){
		if (isset($_SESSION['message'])) {
			echo $_SESSION['message'];
			unset($_SESSION['message']);
		}
	}

function convertDate($value=''){
	$originalDate = $value;
	$newDate = date("d M Y", strtotime($originalDate));
	return $newDate;
}

 function convertDateMysql($value=''){
	$originalDate = $value;
	$newDate = date("Y-m-d", strtotime($originalDate));
	return $newDate;
}

// Sell invoice create function
public function storeCustomerOrderInvoice($invoice_number, $customer_name, $orderdate, $find_customer_name, $total_quantity, $orderQuantity, $price, $totalPrice, $pro_name, $pid, $subtotal, $discount, $prev_due, $netTotal, $paidBill, $dueBill, $payMethode) {
        error_log("Starting sale transaction for invoice: " . $invoice_number);
    try {
        $this->pdo->beginTransaction();

        // Insert main invoice
        $sql = "INSERT INTO invoice (
            invoice_number, customer_id, customer_name, order_date, 
            sub_total, discount, pre_cus_due, net_total, 
            paid_amount, due_amount, payment_type
        ) VALUES (
            :invoice_number, :customer_id, :customer_name, :order_date,
            :sub_total, :discount, :pre_cus_due, :net_total,
            :paid_amount, :due_amount, :payment_type
        )";

        // Convert values to proper types to prevent SQL errors
        $stmt = $this->pdo->prepare($sql);
        $params = [
            ':invoice_number' => $invoice_number,
            ':customer_id' => (int)$customer_name,
            ':customer_name' => $find_customer_name,
            ':order_date' => $orderdate,
            ':sub_total' => (float)$subtotal,
            ':discount' => (float)$discount,
            ':pre_cus_due' => (float)$prev_due,
            ':net_total' => (float)$netTotal,
            ':paid_amount' => (float)$paidBill,
            ':due_amount' => (float)$dueBill,
            ':payment_type' => $payMethode
        ];
        error_log("Executing invoice insert with params: " . print_r($params, true));
        $stmt->execute($params);

        $invoice_no = $this->pdo->lastInsertId();

        if (!$invoice_no) {
            throw new Exception("Failed to create invoice");
        }

        // Process each product in the order
        for ($i = 0; $i < count($pid); $i++) {
            error_log("Processing product: " . $pro_name[$i] . " (ID: " . $pid[$i] . ")");
            
            // Verify and update stock
            $stmt = $this->pdo->prepare("SELECT quantity FROM products WHERE id = :pid FOR UPDATE");
            $stmt->execute([':pid' => $pid[$i]]);
            $current_stock = $stmt->fetchColumn();
            
            error_log("Current stock for product " . $pid[$i] . ": " . $current_stock);
            error_log("Order quantity: " . $orderQuantity[$i]);
            
            // Convert to integers to ensure proper calculation
            $current_stock = intval($current_stock);
            $order_qty = intval($orderQuantity[$i]);
            
            $remain_quantity = $current_stock - $order_qty;
            error_log("Remaining quantity will be: " . $remain_quantity);
            
            if ($remain_quantity < 0) {
                throw new Exception("Insufficient stock for product: " . $pro_name[$i] . " (Available: " . $current_stock . ", Requested: " . $order_qty . ")");
            }

            // Update product stock
            $update_stmt = $this->pdo->prepare("UPDATE products SET quantity = :new_qty WHERE id = :pid");
            $params = [
                ':new_qty' => $remain_quantity,
                ':pid' => $pid[$i]
            ];
            error_log("Updating stock with params: " . print_r($params, true));
            
            $result = $update_stmt->execute($params);
            if (!$result) {
                error_log("Failed to update stock for product " . $pid[$i]);
                throw new Exception("Failed to update stock for product: " . $pro_name[$i]);
            }
            
            error_log("Stock updated successfully for product " . $pid[$i]);

            // Add invoice detail
            $stmt = $this->pdo->prepare("INSERT INTO invoice_details (
                invoice_no, pid, product_name, price, quantity
            ) VALUES (
                :invoice_no, :pid, :product_name, :price, :quantity
            )");

            $detail_params = [
                ':invoice_no' => $invoice_no,
                ':pid' => $pid[$i],
                ':product_name' => $pro_name[$i],
                ':price' => $price[$i],
                ':quantity' => $orderQuantity[$i]
            ];
            error_log("Adding invoice detail with params: " . print_r($detail_params, true));
            
            try {
                $stmt->execute($detail_params);
            } catch (PDOException $e) {
                error_log("Error adding invoice detail: " . $e->getMessage());
                throw new Exception("Failed to add invoice detail: " . $e->getMessage());
            }
        }

        // Record payment if amount is greater than 0
        if ($paidBill > 0) {
            // Looking at schema, sell_payment table has these columns:
            // id, customer_id, payment_date, payment_amount, payment_type, pay_description, added_by
            $payment_query = [
                'customer_id' => $customer_name,
                'payment_date' => $orderdate,
                'payment_amount' => $paidBill,
                'payment_type' => $payMethode,
                'added_by' => $_SESSION['user_id'] ?? 1,
                'pay_description' => '' // Required empty string
            ];
            error_log("Adding payment record with: " . print_r($payment_query, true));
            try {
                $this->create('sell_payment', $payment_query);
            } catch (PDOException $e) {
                error_log("Error adding payment record: " . $e->getMessage());
                throw new Exception("Failed to add payment record: " . $e->getMessage());
            }
        }

        // Update customer records
        $stmt = $this->pdo->prepare("UPDATE member SET 
            total_buy = total_buy + :subtotal,
            total_paid = total_paid + :paid_amount,
            total_due = total_due + :due_amount
            WHERE id = :customer_id");

        $stmt->execute([
            ':subtotal' => $subtotal,
            ':paid_amount' => $paidBill,
            ':due_amount' => $dueBill,
            ':customer_id' => $customer_name
        ]);

        $this->pdo->commit();
        return $invoice_no;
    } catch (Exception $e) {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
        error_log("Sale Error: " . $e->getMessage());
        throw $e;
    }
}


} //end of class

?>
