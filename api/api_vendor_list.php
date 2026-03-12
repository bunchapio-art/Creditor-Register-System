<?php
require_once '../config/database.php';
header('Content-Type: application/json');

$start = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 10;
$search = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';
$status = isset($_POST['status']) ? $_POST['status'] : '';

$where = " WHERE 1=1 ";
// ใช้ Bind Variable ในการค้นหาเพื่อป้องกัน SQL Injection และข้อผิดพลาดจาก Single Quote
if($search != '') {
    $where .= " AND (AP_CODE LIKE '%' || :search_val || '%' OR TAX_ID LIKE '%' || :search_val || '%' OR FIRST_NAME LIKE '%' || :search_val || '%') ";
}
if($status != '') {
    $where .= " AND ACTIVE_YN = :status_val ";
}

// 1. จัดการการเรียงลำดับข้อมูล (Sorting) เมื่อคลิกที่หัวตาราง
// แมป Index ของ Datatable ให้ตรงกับชื่อคอลัมน์ใน Database (คอลัมน์ 0 คือปุ่มขยายแถว)
$columns = array(
    1 => 'AP_CODE',
    2 => 'TAX_ID',
    3 => 'FIRST_NAME',
    4 => 'JURISTIC_YN',
    5 => 'ADDR',
    6 => 'PROVINCE',
    7 => 'ZIP_CODE',
    8 => 'TELEPHONE',
    9 => 'AP_MAIL',
    10 => 'CONTACT_PERSON',
    11 => 'CR_AMT',
    12 => 'CR_TERM',
    13 => 'REMARK',
    14 => 'ACCOUNT_NO_AP',
    15 => 'ACCOUNT_NO_AP1',
    16 => 'ACTIVE_YN'
);

$orderBy = " ORDER BY CR_DATE DESC "; // เรียงตามวันที่สร้างเป็นค่าเริ่มต้น
if(isset($_POST['order'])) {
    $colIndex = intval($_POST['order'][0]['column']);
    $colDir = $_POST['order'][0]['dir'] === 'asc' ? 'ASC' : 'DESC';
    if(isset($columns[$colIndex])) {
        $orderBy = " ORDER BY " . $columns[$colIndex] . " " . $colDir;
    }
}

// 2. นับจำนวนข้อมูลทั้งหมด (recordsTotal) - ข้อมูลดิบก่อน Filter
$sql_total = "SELECT COUNT(*) as TOTAL FROM AP_REQUEST_MEMBER";
$stmt_total = oci_parse($objConnect, $sql_total);
oci_execute($stmt_total);
$row_total = oci_fetch_assoc($stmt_total);
$recordsTotal = intval($row_total['TOTAL']);

// 3. นับจำนวนข้อมูลที่ผ่านการกรองแล้ว (recordsFiltered)
$sql_filtered = "SELECT COUNT(*) as TOTAL FROM AP_REQUEST_MEMBER" . $where;
$stmt_filtered = oci_parse($objConnect, $sql_filtered);
if($search != '') oci_bind_by_name($stmt_filtered, ':search_val', $search);
if($status != '') oci_bind_by_name($stmt_filtered, ':status_val', $status);
oci_execute($stmt_filtered);
$row_filtered = oci_fetch_assoc($stmt_filtered);
$recordsFiltered = intval($row_filtered['TOTAL']);

// 4. ดึงข้อมูล Paginate (Oracle Style: Paginate First, Join Later)
$end = $start + $length;
$sql_data = "
    SELECT * FROM (
        SELECT a.*, ROWNUM rnum FROM (
            SELECT *
            FROM AP_REQUEST_MEMBER 
            $where 
            $orderBy
        ) a WHERE ROWNUM <= :end_row
    ) WHERE rnum > :start_row
";
$stmt_data = oci_parse($objConnect, $sql_data);
if($search != '') oci_bind_by_name($stmt_data, ':search_val', $search);
if($status != '') oci_bind_by_name($stmt_data, ':status_val', $status);
oci_bind_by_name($stmt_data, ':end_row', $end);
oci_bind_by_name($stmt_data, ':start_row', $start);
oci_execute($stmt_data);

$data = array();
while($row = oci_fetch_assoc($stmt_data)) {
    $jur_text = ($row['JURISTIC_YN'] == 'Y') ? 'นิติบุคคล' : (($row['JURISTIC_YN'] == 'N') ? 'บุคคลธรรมดา' : 'อื่นๆ');
    
    // จัดการค่า Null ของตัวเลข
    $cr_amt = isset($row['CR_AMT']) ? number_format($row['CR_AMT'], 2) : '0.00';

    $data[] = array(
        'AP_CODE' => $row['AP_CODE'],
        'TAX_ID' => $row['TAX_ID'],
        'FULL_NAME' => $row['FIRST_NAME'],
        'JURISTIC_TEXT' => $jur_text,
        'ADDR' => $row['ADDR'],
        'PROVINCE' => $row['PROVINCE'],
        'ZIP_CODE' => $row['ZIP_CODE'],
        'TELEPHONE' => $row['TELEPHONE'],
        'AP_MAIL' => $row['AP_MAIL'],
        'CONTACT_PERSON' => $row['CONTACT_PERSON'],
        'CR_AMT' => $cr_amt,
        'CR_TERM' => $row['CR_TERM'],
        'REMARK' => $row['REMARK'],
        'ACTIVE_YN' => $row['ACTIVE_YN'],
        'ACCOUNT_NO_AP' => $row['ACCOUNT_NO_AP'],
        'ACCOUNT_NAME_AP' => $row['ACCOUNT_NAME_AP'],
        'BANK_CODE_AP' => $row['BANK_CODE_AP'],
        'BRANCH_CODE_AP' => $row['BRANCH_CODE_AP'],
        'ACCOUNT_NO_AP1' => $row['ACCOUNT_NO_AP1'],
        'ACCOUNT_NAME_AP1' => $row['ACCOUNT_NAME_AP1'],
        'BANK_CODE_AP1' => $row['BANK_CODE_AP1'],
        'BRANCH_CODE_AP1' => $row['BRANCH_CODE_AP1']
    );
}

// 5. คืนค่ากลับไปให้ Datatable (ต้องเป็นตัวเลข int เพื่อให้ Pagination ทำงานถูกต้อง)
echo json_encode(array(
    "draw" => isset($_POST['draw']) ? intval($_POST['draw']) : 1,
    "recordsTotal" => $recordsTotal,
    "recordsFiltered" => $recordsFiltered,
    "data" => $data
));
?>