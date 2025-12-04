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
   $searchQuery = " AND (sell_id LIKE :sell_id or 
        suppliar_name LIKE :suppliar_name OR 
        return_date LIKE :return_date OR 
        product_name  LIKE :product_name   OR 
        return_quantity LIKE :return_quantity ) ";
   $searchArray = array( 
        'sell_id'=>"%$searchValue%", 
        'suppliar_name'=>"%$searchValue%",
        'return_date'=>"%$searchValue%",
        'product_name'=>"%$searchValue%",
        'return_quantity'=>"%$searchValue%"
   );
}

## Total number of records without filtering
$stmt = $pdo->prepare("SELECT COUNT(*) AS allcount FROM purchase_return ");
$stmt->execute();
$records = $stmt->fetch();
$totalRecords = $records['allcount'];

## Total number of records with filtering
$stmt = $pdo->prepare("SELECT COUNT(*) AS allcount FROM purchase_return WHERE 1 ".$searchQuery);
$stmt->execute($searchArray);
$records = $stmt->fetch();
$totalRecordwithFilter = $records['allcount'];

## Fetch records
$stmt = $pdo->prepare("SELECT * FROM purchase_return WHERE 1 ".$searchQuery." ORDER BY ".$columnName." ".$columnSortOrder." LIMIT ".intval($row).",".intval($rowperpage));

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
      "sell_id"=>$row['sell_id'],
      "suppliar_name"=>$row['suppliar_name'],
      "return_date"=>$row['return_date'],
      "product_name"=>$row['product_name'],
      "return_quantity"=>$row['return_quantity'],
      "subtotal"=>$row['subtotal'],
      "discount"=>$row['discount'],
      "netTotal"=>$row['netTotal'],
      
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