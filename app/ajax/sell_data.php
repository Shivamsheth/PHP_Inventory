<?php
require_once '../init.php';

// Set JSON header
header('Content-Type: application/json');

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
   $searchQuery = " AND (id LIKE :id OR 
        invoice_number LIKE :invoice_number OR 
        customer_name LIKE :customer_name OR 
        order_date LIKE :order_date OR 
        paid_amount LIKE :paid_amount OR 
        payment_type LIKE :payment_type ) ";
   $searchArray = array( 
        'id'=>"%$searchValue%", 
        'invoice_number'=>"%$searchValue%",
        'customer_name'=>"%$searchValue%",
        'order_date'=>"%$searchValue%",
        'paid_amount'=>"%$searchValue%",
        'payment_type'=>"%$searchValue%",
   );
}

## Total number of records without filtering
$stmt = $pdo->prepare("SELECT COUNT(*) AS allcount FROM invoice ");
$stmt->execute();
$records = $stmt->fetch();
$totalRecords = $records['allcount'];

## Total number of records with filtering
$stmt = $pdo->prepare("SELECT COUNT(*) AS allcount FROM invoice WHERE 1 ".$searchQuery);
$stmt->execute($searchArray);
$records = $stmt->fetch();
$totalRecordwithFilter = $records['allcount'];

## Fetch records
$stmt = $pdo->prepare("SELECT * FROM invoice WHERE 1 ".$searchQuery." ORDER BY ".$columnName." ".$columnSortOrder." LIMIT ".intval($row).",".intval($rowperpage));

// Bind values
foreach($searchArray as $key=>$search){
   $stmt->bindValue(':'.$key, $search,PDO::PARAM_STR);
}

$stmt->execute();
$empRecords = $stmt->fetchAll();

$data = array();

foreach($empRecords as $row){
    $return_status = isset($row['return_status']) ? $row['return_status'] : '';
    $data[] = array(
        "id"=>$row['invoice_number'],  // Changed from id to invoice_number
        "customer_name"=>$row['customer_name'],
        "order_date"=>date('d M Y', strtotime($row['order_date'])),
        "sub_total"=>number_format($row['sub_total'], 2),
        "prev_due"=>number_format($row['pre_cus_due'], 2),
        "net_total"=>number_format($row['net_total'], 2),
        "paid_amount"=>number_format($row['paid_amount'], 2),
        "due_amount"=>number_format($row['due_amount'], 2),
        "return_status"=>$return_status,
        "payment_type"=>$row['payment_type'],
        "action"=>'
        <div class="btns-group">
            <a href="index.php?page=view_sell&view_id='.$row["id"].'" class="btn btn-primary btn-sm rounded-0" title="View"><i class="fa fa-eye"></i></a>
            <a href="index.php?page=return_sell&reurn_id='.$row["id"].'" class="btn btn-dark btn-sm rounded-0" title="Return"><i class="fa-solid fa-arrow-rotate-left"></i></a>
            <a href="index.php?page=edit_sell&edit_id='.$row["id"].'" class="btn btn-secondary btn-sm rounded-0" title="Edit"><i class="fas fa-edit"></i></a>
            <a href="index.php?page=sell_pay&id='.$row['id'].'" class="btn btn-success btn-sm rounded-0" title="Pay"><i class="fas fa-money-bill"></i></a>
        </div>'
    );
}

## Response
$response = array(
    "draw" => intval($draw),
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($totalRecordwithFilter),
    "data" => $data
);

echo json_encode($response);

