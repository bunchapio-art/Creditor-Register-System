<?php
require_once '../config/database.php';
header('Content-Type: application/json');

$type = isset($_GET['type']) ? $_GET['type'] : '';
$data = array();

if($type == 'prename') {
    $sql = "SELECT PREN_CODE AS ID, PRENAME AS TEXT FROM DB_PRENAME ORDER BY PRENAME ASC";
    $stmt = oci_parse($objConnect, $sql);
    oci_execute($stmt);
    while($row = oci_fetch_assoc($stmt)) { $data[] = $row; }
} 
else if($type == 'bank') {
    $sql = "SELECT BANK_CODE AS ID, BANK_NAME AS TEXT FROM DB_BANK ORDER BY BANK_CODE ASC";
    $stmt = oci_parse($objConnect, $sql);
    oci_execute($stmt);
    while($row = oci_fetch_assoc($stmt)) { $data[] = $row; }
}
else if($type == 'branch') {
    $bank_code = $_GET['bank_code'];
    $sql = "SELECT BRANCH_CODE AS ID, BRANCH_NAME AS TEXT FROM DB_BRANCH WHERE BANK_CODE = :bank ORDER BY BRANCH_NAME ASC";
    $stmt = oci_parse($objConnect, $sql);
    oci_bind_by_name($stmt, ':bank', $bank_code);
    oci_execute($stmt);
    while($row = oci_fetch_assoc($stmt)) { $data[] = $row; }
}

echo json_encode($data);
?>