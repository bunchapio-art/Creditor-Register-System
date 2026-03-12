<?php
require_once '../config/database.php';
checkAuth();
include '../layout/header.php';
?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h4 class="fw-bold mb-0">รายงานทะเบียนเจ้าหนี้</h4>
        <div class="d-flex gap-2 align-items-center mt-2 mt-md-0">
            <div id="exportBtnsContainer"></div> <!-- ตำแหน่งวางปุ่ม Export & Print -->
            <select id="filterStatus" class="form-select form-select-sm" style="width:160px;">
                <option value="N" selected>รออนุมัติ</option>
                <option value="Y">อนุมัติแล้ว</option>
                <option value="">-- ข้อมูลทั้งหมด --</option>
            </select>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive" style="overflow-x: hidden;"> <!-- ป้องกัน scroll ซ้อน Responsive -->
                <table id="vendorTable" class="table table-hover table-indigo-head w-100 dt-responsive nowrap">
                    <thead>
                        <tr>
                            <th width="5%"></th> <!-- สำหรับไอคอน + ขยายแถว -->
                            <th>รหัส</th>
                            <th>TAX ID</th>
                            <th>ชื่อผู้ประกอบการ</th>
                            <th>ประเภท</th>
                            <th>ที่อยู่</th>
                            <th>จังหวัด</th>
                            <th>รหัสไปรษณีย์</th>
                            <th>โทรศัพท์</th>
                            <th>อีเมล</th>
                            <th>บุคคลติดต่อ</th>
                            <th>วงเงินเครดิต</th>
                            <th>เครดิต (วัน)</th>
                            <th>หมายเหตุ</th>
                            <th>บัญชีงบประมาณ</th>
                            <th>บัญชีรายได้</th>
                            <th class="text-center">สถานะ</th>
                            <th>เครื่องมือ</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../layout/footer.php'; ?>
<script>
$(document).ready(function() {
    let table = $('#vendorTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: {
            details: {
                type: 'column',
                target: 0
            }
        },
        ajax: {
            url: '../api/api_vendor_list.php',
            type: 'POST',
            data: function(d) {
                d.status = $('#filterStatus').val();
            }
        },
        columns: [
            { data: null, defaultContent: '', orderable: false, className: 'dtr-control' }, // 0
            { data: 'AP_CODE' }, // 1
            { data: 'TAX_ID' }, // 2
            { data: 'FULL_NAME' }, // 3
            { data: 'JURISTIC_TEXT', visible: false }, // 4 (ซ่อนค่าเริ่มต้น)
            { data: 'ADDR', visible: false }, // 5
            { data: 'PROVINCE', visible: false }, // 6
            { data: 'ZIP_CODE', visible: false }, // 7
            { data: 'TELEPHONE', visible: false }, // 8
            { data: 'AP_MAIL', visible: false }, // 9
            { data: 'CONTACT_PERSON', visible: false }, // 10
            { data: 'CR_AMT', visible: false }, // 11
            { data: 'CR_TERM', visible: false }, // 12
            { data: 'REMARK', visible: false }, // 13
            { 
                data: 'ACCOUNT_NO_AP', // 14
                render: function(data, type, row) {
                    if(!data) return '-';
                    let info = `ชื่อบัญชี: ${row.ACCOUNT_NAME_AP || '-'}<br>ธนาคาร: ${row.BANK_CODE_AP || '-'}<br>สาขา: ${row.BRANCH_CODE_AP || '-'}`;
                    return `<span class="text-primary fw-bold" style="cursor:help; border-bottom: 1px dashed #3b82f6;" data-bs-toggle="tooltip" data-bs-html="true" data-bs-custom-class="custom-tooltip" title="${info}">${data}</span>`;
                }
            },
            { 
                data: 'ACCOUNT_NO_AP1', // 15
                render: function(data, type, row) {
                    if(!data) return '-';
                    let info = `ชื่อบัญชี: ${row.ACCOUNT_NAME_AP1 || '-'}<br>ธนาคาร: ${row.BANK_CODE_AP1 || '-'}<br>สาขา: ${row.BRANCH_CODE_AP1 || '-'}`;
                    return `<span class="text-primary fw-bold" style="cursor:help; border-bottom: 1px dashed #3b82f6;" data-bs-toggle="tooltip" data-bs-html="true" data-bs-custom-class="custom-tooltip" title="${info}">${data}</span>`;
                }
            },
            { 
                data: 'ACTIVE_YN', // 16
                className: 'text-center',
                render: function(data, type, row) {
                    let checked = data === 'Y' ? 'checked' : '';
                    return `<div class="form-check form-switch d-flex justify-content-center m-0">
                                <input class="form-check-input" type="checkbox" role="switch" ${checked} title="${data === 'Y' ? 'อนุมัติแล้ว' : 'รออนุมัติ'}">
                            </div>`;
                }
            },
            {
                data: null, // 17
                render: function(data, type, row) {
                    return `<button class="btn btn-sm btn-outline-primary" title="ดูรายละเอียด"><i class="ph ph-magnifying-glass"></i></button>`;
                },
                orderable: false
            }
        ],
        dom: '<"row mb-3"<"col-md-6"l><"col-md-6"f>>rt<"row"<"col-md-6"i><"col-md-6"p>>',
        buttons: [
            { extend: 'colvis', text: '<i class="ph ph-columns me-1"></i> เลือกคอลัมน์', className: 'btn btn-sm btn-info fw-bold text-white' },
            { extend: 'excelHtml5', text: '<i class="ph ph-file-xls me-1"></i> Export Excel', className: 'btn btn-sm btn-success fw-bold', exportOptions: { columns: ':visible' } },
            { extend: 'print', text: '<i class="ph ph-printer me-1"></i> Print', className: 'btn btn-sm fw-bold', attr: { style: 'background-color: #3730a3; color: white; border-color: #3730a3;' }, exportOptions: { columns: ':visible' } }
        ],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/th.json'
        },
        drawCallback: function(settings) {
            // Initialize Bootstrap Tooltips after table draw
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        }
    });

    // ย้ายปุ่ม Export ไปไว้ข้างตัวกรองสถานะ
    table.buttons().container().appendTo('#exportBtnsContainer');

    $('#filterStatus').change(function() { table.draw(); });
});
</script>