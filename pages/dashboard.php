<?php
require_once '../config/database.php';
checkAuth();
include '../layout/header.php';

// ดึงสถิติเบื้องต้น
$stats = array('total' => 0, 'pending' => 0, 'approved' => 0);
$sql = "SELECT ACTIVE_YN, COUNT(*) as CNT FROM AP_REQUEST_MEMBER GROUP BY ACTIVE_YN";
$stmt = oci_parse($objConnect, $sql);
oci_execute($stmt);
while ($row = oci_fetch_assoc($stmt)) {
    $stats['total'] += $row['CNT'];
    if($row['ACTIVE_YN'] == 'Y') $stats['approved'] += $row['CNT'];
    else $stats['pending'] += $row['CNT'];
}
?>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-primary text-white h-100">
            <div class="card-body d-flex align-items-center">
                <div class="fs-1 me-3"><i class="ph ph-users"></i></div>
                <div>
                    <h6 class="mb-1">เจ้าหนี้ทั้งหมด (ราย)</h6>
                    <h2 class="mb-0 fw-bold"><?php echo number_format($stats['total']); ?></h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-warning text-dark h-100">
            <div class="card-body d-flex align-items-center">
                <div class="fs-1 me-3"><i class="ph ph-clock"></i></div>
                <div>
                    <h6 class="mb-1">รออนุมัติ (ราย)</h6>
                    <h2 class="mb-0 fw-bold"><?php echo number_format($stats['pending']); ?></h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-success text-white h-100">
            <div class="card-body d-flex align-items-center">
                <div class="fs-1 me-3"><i class="ph ph-check-circle"></i></div>
                <div>
                    <h6 class="mb-1">อนุมัติแล้ว (ราย)</h6>
                    <h2 class="mb-0 fw-bold"><?php echo number_format($stats['approved']); ?></h2>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../layout/footer.php'; ?>