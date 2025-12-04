<?php 
	require_once '../init.php';


	if (isset($_POST)) {
		$product_name = $_POST['product_name'];
		$product_code = "P".time();
		$brand = $_POST['brand'];
		$p_catagory = $_POST['p_catagory'];
		// find catagory name 
		$p_catagory_name = $obj->find('catagory','id',$p_catagory);
	    $p_catagory_name = $p_catagory_name->name;

		$product_source = $_POST['product_source'];
		$sku = $_POST['sku'];
		$alert_quantity = $_POST['alert_quantity'];
		$user_id = $_SESSION['user_id'];


		if (!empty($product_name) && !empty($brand) && !empty($p_catagory) && !empty($product_source) && 
		    !empty($alert_quantity) && isset($_POST['quantity']) && isset($_POST['buy_price']) && isset($_POST['selling_price'])) {
			
			try {
				// Start transaction
				$pdo->beginTransaction();

				// Product add query 
				$query = array(
					'product_name'	 => $product_name,				
					'product_id'	 => $product_code,				
					'brand_name'	 => $brand,						
					'catagory_id'	 => $p_catagory,						
					'catagory_name'	 => $p_catagory_name,						
					'product_source' => $product_source,				
					'sku' 			 => $sku,					
					'alert_quanttity'=> $alert_quantity,
					'quantity'       => $_POST['quantity'],
					'buy_price'      => $_POST['buy_price'],
					'sell_price'     => $_POST['selling_price'],		
					'added_by' 		 => $user_id,			
				);

				$res = $obj->create('products', $query);
				
				if ($res) {
					$pdo->commit();
					echo "yes";
				} else {
					$pdo->rollBack();
					echo "Failed to add product. Please try again.";
				}
			} catch (Exception $e) {
				$pdo->rollBack();
				echo "An error occurred. Please try again.";
			}
		}else{
			echo "Please filled out all required field";
		}
	}
 ?>