<?php
require_once '../init.php';

## Read value
$draw = isset($_POST['draw']) ? $_POST['draw'] : 1;
$row = isset($_POST['start']) ? $_POST['start'] : 0;
$rowperpage = isset($_POST['length']) ? $_POST['length'] : 10; // Rows display per page
$columnIndex = isset($_POST['order'][0]['column']) ? $_POST['order'][0]['column'] : 0; // Column index
$columnName = isset($_POST['columns'][$columnIndex]['data']) ? $_POST['columns'][$columnIndex]['data'] : 'id'; // Column name
$columnSortOrder = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'asc'; // asc or desc
$searchValue = isset($_POST['search']['value']) ? $_POST['search']['value'] : ''; // Search value

$searchArray = array();

## Search 
$searchQuery = " ";
if($searchValue != ''){
   $searchQuery = " AND (id LIKE :id or 
        product_name LIKE :product_name OR 
        purchase_date LIKE :purchase_date OR 
        purchase_suppliar  LIKE :purchase_suppliar   OR 
        purchase_price LIKE :purchase_price ) ";
   $searchArray = array( 
        'id'=>"%$searchValue%", 
        'product_name'=>"%$searchValue%",
        'purchase_date'=>"%$searchValue%",
        'purchase_suppliar'=>"%$searchValue%",
        'purchase_price'=>"%$searchValue%"
   );
}

## Total number of records without filtering
$stmt = $pdo->prepare("SELECT COUNT(*) AS allcount FROM purchase_products");
$stmt->execute();
$records = $stmt->fetch();
$totalRecords = $records['allcount'];

## Total number of records with filtering
$stmt = $pdo->prepare("SELECT COUNT(*) AS allcount FROM purchase_products WHERE 1 ".$searchQuery);
$stmt->execute($searchArray);
$records = $stmt->fetch();
$totalRecordwithFilter = $records['allcount'];

## Fetch records
$stmt = $pdo->prepare("SELECT * FROM purchase_products WHERE 1 ".$searchQuery." ORDER BY ".$columnName." ".$columnSortOrder." LIMIT ".intval($row).",".intval($rowperpage));

// Bind values
foreach($searchArray as $key=>$search){
   $stmt->bindValue(':'.$key, $search,PDO::PARAM_STR);
}

$stmt->execute();
$empRecords = $stmt->fetchAll();

$data = array();

foreach($empRecords as $row){
   $data[] = array(
      "id"=>$row['id'],
      "product_name"=>$row['product_name'],
      "purchase_date"=>$row['purchase_date'],
      "purchase_quantity"=>$row['purchase_quantity'],
      "purchase_price"=>$row['purchase_price'],
      "purchase_sell_price"=>$row['purchase_sell_price'],
      "purchase_net_total"=>$row['purchase_net_total'],
      "purchase_due_bill"=>$row['purchase_due_bill'],
      "return_status"=>$row['return_status'],
      "action"=>'
          <div class="btn-group">
            <button type="button" class="btn btn-primary btn-sm rounded-0 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Action
            </button>
            <div class="dropdown-menu dropdown-menu-right">
              <a href="index.php?page=purchase_view&&view_id='.$row['id'].'" class="dropdown-item" type="button">view purchase</a>
              <a href="index.php?page=purchase_pay&&id='.$row['id'].'" class="dropdown-item" type="button">Pay now</a>
              <a href="index.php?page=purchase_return&&return_id='.$row['id'].'" class="dropdown-item" type="button">return product</a>
              
             </div>
          </div>
      ',
   );
}

## Response
$response = array(
   "draw" => intval($draw),
   "iTotalRecords" => $totalRecords,
   "iTotalDisplayRecords" => $totalRecordwithFilter,
   "aaData" => $data
);

echo json_encode($response);