<?php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    $password = $_POST['user_password'];

    $sql = "SELECT USER_ID, USER_NAME FROM SU_USER WHERE USER_ID = :user_id AND USER_PASSWORD = :pass";
    $stmt = oci_parse($objConnect, $sql);
    oci_bind_by_name($stmt, ':user_id', $user_id);
    oci_bind_by_name($stmt, ':pass', $password);
    oci_execute($stmt);

    if ($row = oci_fetch_assoc($stmt)) {
        $_SESSION['user_id'] = $row['USER_ID'];
        $_SESSION['user_name'] = $row['USER_NAME'];
        // กำหนดสิทธิ์จำลอง (สามารถปรับแก้ให้ดึงจาก DB ได้)
        $_SESSION['role'] = ($row['USER_ID'] == 'admin') ? 'STAFF' : 'USER';
        
        header("Location: ../pages/dashboard.php");
    } else {
        $_SESSION['login_error'] = "รหัสผู้ใช้งานหรือรหัสผ่านไม่ถูกต้อง";
        header("Location: ../index.php");
    }
}
?>