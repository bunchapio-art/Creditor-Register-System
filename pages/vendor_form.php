<?php
require_once '../config/database.php';
checkAuth();
include '../layout/header.php';
?>
<div class="container-fluid">
    <h4 class="mb-4 fw-bold">บันทึกข้อมูลเจ้าหนี้ใหม่</h4>
    <form id="frmVendor">
        <!-- ส่วนที่ 1: ข้อมูลทั่วไป -->
        <div class="form-section">
            <h5 class="form-section-title"><i class="ph ph-identification-card me-2"></i>ส่วนที่ 1: ข้อมูลทั่วไป</h5>
            <div class="row g-3">
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">ประเภทผู้ประกอบการ</label>
                    <div class="segmented-control w-50">
                        <input type="radio" id="type_jur" name="juristic_yn" value="Y" checked>
                        <label for="type_jur">นิติบุคคล</label>
                        <input type="radio" id="type_per" name="juristic_yn" value="N">
                        <label for="type_per">บุคคลธรรมดา</label>
                        <input type="radio" id="type_oth" name="juristic_yn" value="O">
                        <label for="type_oth">อื่นๆ</label>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">เลขประจำตัวผู้เสียภาษี / บัตรประชาชน <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="tax_id" id="tax_id" required maxlength="13">
                    <small id="tax_status" class="form-text"></small>
                </div>
                <div class="col-md-3">
                    <label class="form-label">คำนำหน้าชื่อ</label>
                    <select class="form-select select2-prename" name="prename_code" id="prename_code"></select>
                </div>
                <div class="col-md-5">
                    <label class="form-label">ชื่อผู้ประกอบการ <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="first_name" required>
                </div>
                
                <div class="col-md-12">
                    <label class="form-label">ที่อยู่</label>
                    <input type="text" class="form-control" name="addr">
                </div>
                <div class="col-md-4">
                    <label class="form-label">โทรศัพท์</label>
                    <input type="text" class="form-control" name="telephone">
                </div>
                <div class="col-md-4">
                    <label class="form-label">อีเมล (E-Mail)</label>
                    <input type="email" class="form-control" name="ap_mail">
                </div>
            </div>
        </div>

        <!-- ส่วนที่ 2: บัญชีธนาคาร (Dynamic Accounts) -->
        <div class="form-section">
            <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2" style="border-color:#3b82f6 !important;">
                <h5 class="form-section-title border-0 mb-0"><i class="ph ph-bank me-2"></i>ส่วนที่ 2: ข้อมูลบัญชีธนาคาร</h5>
                <button type="button" class="btn btn-sm btn-outline-primary fw-bold" id="btnAddAccount">
                    <i class="ph ph-plus-circle me-1"></i> เพิ่มบัญชีธนาคาร
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="tblAccounts">
                    <thead class="table-light">
                        <tr>
                            <th width="25%">ธนาคาร</th>
                            <th width="25%">สาขา</th>
                            <th width="20%">เลขที่บัญชี</th>
                            <th width="25%">ชื่อบัญชี</th>
                            <th width="5%" class="text-center">ลบ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- แถวจะถูกเพิ่มด้วย JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>

        <div class="text-end mb-5">
            <button type="button" class="btn btn-secondary me-2"><i class="ph ph-x me-1"></i>ยกเลิก</button>
            <button type="submit" class="btn btn-success fw-bold px-4"><i class="ph ph-floppy-disk me-1"></i>บันทึกข้อมูล</button>
        </div>
    </form>
</div>

<!-- Template สำหรับเพิ่มแถวบัญชี (ซ่อนไว้) -->
<script type="text/template" id="accountRowTemplate">
    <tr>
        <td><select class="form-select sel-bank" name="acc_bank_code[]" required><option value="">-- เลือกธนาคาร --</option></select></td>
        <td><select class="form-select sel-branch" name="acc_branch_code[]" required><option value="">-- เลือกสาขา --</option></select></td>
        <td><input type="text" class="form-control" name="acc_number[]" required maxlength="15"></td>
        <td><input type="text" class="form-control" name="acc_name[]" required></td>
        <td class="text-center"><button type="button" class="btn btn-sm btn-danger btn-remove-acc"><i class="ph ph-trash"></i></button></td>
    </tr>
</script>

<?php include '../layout/footer.php'; ?>
<script>
$(document).ready(function() {
    // 1. Load Prename
    $.get('../api/api_get_options.php?type=prename', function(data) {
        let opts = '<option value="">-- เลือก --</option>';
        data.forEach(item => { opts += `<option value="${item.ID}">${item.TEXT}</option>`; });
        $('#prename_code').html(opts).select2({ theme: 'bootstrap-5' });
    });

    // 2. Real-time TAX ID Validation
    $('#tax_id').on('blur', function() {
        let tax = $(this).val();
        if(tax.length > 0) {
            $.post('../api/api_check_tax.php', { tax_id: tax }, function(res) {
                if(res.exists) {
                    $('#tax_status').html('<span class="text-danger"><i class="ph ph-warning-circle"></i> เลขประจำตัวนี้มีในระบบแล้ว!</span>');
                    Swal.fire('แจ้งเตือน', 'เลขประจำตัวนี้มีในระบบแล้ว', 'warning');
                    $('#tax_id').addClass('is-invalid');
                } else {
                    $('#tax_status').html('<span class="text-success"><i class="ph ph-check-circle"></i> สามารถใช้งานได้</span>');
                    $('#tax_id').removeClass('is-invalid').addClass('is-valid');
                }
            }, 'json');
        }
    });

    // 3. Dynamic Bank Accounts
    let loadBanks = function(selectObj) {
        $.get('../api/api_get_options.php?type=bank', function(data) {
            let opts = '<option value="">-- เลือก --</option>';
            data.forEach(item => { opts += `<option value="${item.ID}">${item.TEXT}</option>`; });
            selectObj.html(opts);
        });
    };

    $('#btnAddAccount').click(function() {
        let template = $('#accountRowTemplate').html();
        let newRow = $(template);
        $('#tblAccounts tbody').append(newRow);
        
        let bankSel = newRow.find('.sel-bank');
        let branchSel = newRow.find('.sel-branch');
        
        loadBanks(bankSel);
        bankSel.select2({ theme: 'bootstrap-5' });
        branchSel.select2({ theme: 'bootstrap-5' });

        // Cascading Bank -> Branch
        bankSel.on('change', function() {
            let bank_code = $(this).val();
            branchSel.html('<option value="">กำลังโหลด...</option>');
            $.get('../api/api_get_options.php?type=branch&bank_code=' + bank_code, function(data) {
                let opts = '<option value="">-- เลือกสาขา --</option>';
                data.forEach(item => { opts += `<option value="${item.ID}">${item.TEXT}</option>`; });
                branchSel.html(opts);
            });
        });
    });

    // ลบแถวบัญชี
    $(document).on('click', '.btn-remove-acc', function() {
        $(this).closest('tr').remove();
    });

    // เริ่มต้นแสดง 1 แถวเสมอ
    $('#btnAddAccount').trigger('click');

    // 4. Submit Form
    $('#frmVendor').on('submit', function(e) {
        e.preventDefault();
        
        if($('#tblAccounts tbody tr').length === 0) {
            Swal.fire('แจ้งเตือน', 'กรุณาระบุบัญชีธนาคารอย่างน้อย 1 บัญชี', 'warning');
            return;
        }

        Swal.fire({
            title: 'ยืนยันการบันทึก?',
            text: "โปรดตรวจสอบข้อมูลให้ถูกต้องก่อนบันทึก",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'บันทึก',
            cancelButtonText: 'ยกเลิก'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '../api/api_vendor.php?action=save',
                    type: 'POST',
                    data: $('#frmVendor').serialize(),
                    dataType: 'json',
                    success: function(res) {
                        if(res.status == 'success') {
                            Swal.fire('สำเร็จ!', res.message, 'success').then(() => {
                                window.location.href = 'vendor_list.php';
                            });
                        } else {
                            Swal.fire('ผิดพลาด', res.message, 'error');
                        }
                    }
                });
            }
        });
    });
});
</script>