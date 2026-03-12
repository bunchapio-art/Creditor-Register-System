<?php
require_once '../config/database.php';
header('Content-Type: application/json');

if($_GET['action'] == 'save' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    // กำหนดรหัส AP_CODE อัตโนมัติ (YYMMDD + รันนิ่ง 4 หลัก)
    // สำหรับ Oracle ควรใช้ Sequence แต่จำลองด้วย PHP เพื่อความง่ายในตัวอย่าง
    $prefix = date('ymd');
    $sql_id = "SELECT MAX(SUBSTR(AP_CODE, 7, 4)) AS MAXID FROM AP_REQUEST_MEMBER WHERE AP_CODE LIKE :pref";
    $stmt_id = oci_parse($objConnect, $sql_id);
    $bind_pref = $prefix . '%';
    oci_bind_by_name($stmt_id, ':pref', $bind_pref);
    oci_execute($stmt_id);
    $row_id = oci_fetch_assoc($stmt_id);
    $next_id = sprintf("%04d", intval($row_id['MAXID']) + 1);
    $ap_code = $prefix . $next_id;

    // เตรียมตัวแปร
    $tax_id = $_POST['tax_id'];
    $juristic_yn = $_POST['juristic_yn'];
    $prename = $_POST['prename_code'];
    $fname = $_POST['first_name'];
    $addr = $_POST['addr'];
    $tel = $_POST['telephone'];
    $mail = $_POST['ap_mail'];
    $cr_by = $_SESSION['user_id'];

    // เริ่ม Transaction (ห้าม Commit อัตโนมัติ)
    $sql_main = "INSERT INTO AP_REQUEST_MEMBER (AP_CODE, REQUEST_DATE, JURISTIC_YN, TAX_ID, PRENAME_CODE, FIRST_NAME, ADDR, TELEPHONE, AP_MAIL, ACTIVE_YN, CR_BY, CR_DATE) 
                 VALUES (:ap_code, SYSDATE, :jur, :tax, :pren, :fname, :addr, :tel, :mail, 'N', :crby, SYSDATE)";
    
    $stmt_main = oci_parse($objConnect, $sql_main);
    oci_bind_by_name($stmt_main, ':ap_code', $ap_code);
    oci_bind_by_name($stmt_main, ':jur', $juristic_yn);
    oci_bind_by_name($stmt_main, ':tax', $tax_id);
    oci_bind_by_name($stmt_main, ':pren', $prename);
    oci_bind_by_name($stmt_main, ':fname', $fname);
    oci_bind_by_name($stmt_main, ':addr', $addr);
    oci_bind_by_name($stmt_main, ':tel', $tel);
    oci_bind_by_name($stmt_main, ':mail', $mail);
    oci_bind_by_name($stmt_main, ':crby', $cr_by);

    $is_main_ok = oci_execute($stmt_main, OCI_NO_AUTO_COMMIT); // <--- สำคัญมาก

    if($is_main_ok) {
        // Insert Accounts
        $acc_banks = $_POST['acc_bank_code'];
        $acc_branchs = $_POST['acc_branch_code'];
        $acc_nums = $_POST['acc_number'];
        $acc_names = $_POST['acc_name'];
        
        $is_acc_ok = true;
        for($i=0; $i<count($acc_banks); $i++) {
            if(empty($acc_banks[$i])) continue;
            
            $sql_acc = "INSERT INTO AP_REQUEST_MEMBER_ACCOUNT (AP_CODE, BANK_CODE, BRANCH_CODE, ACCOUNT_NUMBER, ACCOUNT_NAME, ACTIVE_YN, CR_BY, CR_DATE) 
                        VALUES (:ap_code, :bank, :branch, :acc_no, :acc_name, 'Y', :crby, SYSDATE)";
            $stmt_acc = oci_parse($objConnect, $sql_acc);
            oci_bind_by_name($stmt_acc, ':ap_code', $ap_code);
            oci_bind_by_name($stmt_acc, ':bank', $acc_banks[$i]);
            oci_bind_by_name($stmt_acc, ':branch', $acc_branchs[$i]);
            oci_bind_by_name($stmt_acc, ':acc_no', $acc_nums[$i]);
            oci_bind_by_name($stmt_acc, ':acc_name', $acc_names[$i]);
            oci_bind_by_name($stmt_acc, ':crby', $cr_by);

            if(!oci_execute($stmt_acc, OCI_NO_AUTO_COMMIT)) {
                $is_acc_ok = false;
                break;
            }
        }

        // ประเมินผล
        if($is_acc_ok) {
            oci_commit($objConnect);
            echo json_encode(array('status' => 'success', 'message' => 'บันทึกข้อมูลสำเร็จ รหัสอ้างอิง: '.$ap_code));
        } else {
            oci_rollback($objConnect);
            echo json_encode(array('status' => 'error', 'message' => 'บันทึกข้อมูลบัญชีล้มเหลว ระบบได้ทำการ Rollback ข้อมูลแล้ว'));
        }
    } else {
        oci_rollback($objConnect);
        echo json_encode(array('status' => 'error', 'message' => 'บันทึกข้อมูลหลักล้มเหลว'));
    }
}
?>