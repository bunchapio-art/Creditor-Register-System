<?php
session_start();

$db_host = "192.168.15.30";
$db_port = "1521";
$db_sid = "ubondb";
$db_user = "ubon";
$db_pass = "ubony2011";
$db_charset = "AL32UTF8";

// รูปแบบ TNS (Transparent Network Substrate)
$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST={$db_host})(PORT={$db_port})))(CONNECT_DATA=(SID={$db_sid})))";

// ทำการเชื่อมต่อ
$objConnect = @oci_connect($db_user, $db_pass, $db, $db_charset);

if (!$objConnect) {
    $e = oci_error();
    // ใน Production ควร log error แทนการแสดงผล
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode(array(
        'status' => 'error',
        'message' => 'Database connection failed: ' . htmlentities($e['message'], ENT_QUOTES)
    ));
    exit;
}

// Function สำหรับตรวจสอบ Auth
function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit;
    }
}
?>