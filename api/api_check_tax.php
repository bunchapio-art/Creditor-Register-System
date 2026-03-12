<?php
require_once '../config/database.php';
if(isset($_POST['tax_id'])) {
    $tax = $_POST['tax_id'];
    $sql = "SELECT COUNT(AP_CODE) as CNT FROM AP_REQUEST_MEMBER WHERE TAX_ID = :tax";
    $stmt = oci_parse($objConnect, $sql);
    oci_bind_by_name($stmt, ':tax', $tax);
    oci_execute($stmt);
    $row = oci_fetch_assoc($stmt);
    echo json_encode(array('exists' => ($row['CNT'] > 0)));
}
?>