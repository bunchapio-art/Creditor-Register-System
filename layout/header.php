<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UBUFMIS - Creditor Management</title>
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <!-- DataTables Responsive CSS -->
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        body { font-family: 'Sarabun', sans-serif; background-color: #f3f4f6; }
        .sidebar { min-height: 100vh; background: #1e3a8a; color: white; }
        .sidebar a { color: #cbd5e1; text-decoration: none; padding: 10px 20px; display: block; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #3b82f6; color: white; }
        .topbar { background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 15px 20px; }
        /* Form Styling */
        .form-section { background: linear-gradient(to bottom right, #ffffff, #f8fafc); border: 1px solid #e2e8f0; border-radius: 12px; padding: 25px; margin-bottom: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .form-section-title { font-weight: 600; color: #1e3a8a; border-bottom: 2px solid #3b82f6; padding-bottom: 10px; margin-bottom: 20px; }
        /* Segmented Pills */
        .segmented-control { display: flex; background: #e2e8f0; border-radius: 50px; padding: 4px; }
        .segmented-control input[type="radio"] { display: none; }
        .segmented-control label { flex: 1; text-align: center; padding: 8px 16px; border-radius: 50px; cursor: pointer; transition: all 0.3s; color: #475569; font-weight: 500; }
        .segmented-control input[type="radio"]:checked + label { background: #3b82f6; color: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        
        /* --- Datatable UI Improvements --- */
        /* Gradient Thead (Top to Bottom) */
        .table-indigo-head thead { background: linear-gradient(180deg, #1e3a8a 0%, #3b82f6 100%); color: white; }
        
        /* Responsive Custom Icon (Magnifying Glass Plus/Minus) */
        table.dataTable.dtr-inline.collapsed > tbody > tr > td.dtr-control::before, 
        table.dataTable.dtr-inline.collapsed > tbody > tr > th.dtr-control::before {
            content: "";
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 256 256'%3E%3Cpath fill='%233b82f6' d='M229.66,218.34l-50.07-50.06a88.11,88.11,0,1,0-11.31,11.31l50.06,50.07a8,8,0,0,0,11.32-11.32ZM40,112a72,72,0,1,1,72,72A72.08,72.08,0,0,1,40,112Zm104-16H120V80a8,8,0,0,0-16,0V96H88a8,8,0,0,0,0,16h16v16a8,8,0,0,0,16,0V112h16a8,8,0,0,0,0-16Z'/%3E%3C/svg%3E");
            background-size: contain; background-repeat: no-repeat; background-position: center;
            display: inline-block; width: 1.5em; height: 1.5em; background-color: transparent !important; border: none !important; box-shadow: none !important;
            position: absolute; top: 50%; left: 5px; transform: translateY(-50%);
        }
        table.dataTable.dtr-inline.collapsed > tbody > tr.parent > td.dtr-control::before, 
        table.dataTable.dtr-inline.collapsed > tbody > tr.parent > th.dtr-control::before {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 256 256'%3E%3Cpath fill='%23ef4444' d='M229.66,218.34l-50.07-50.06a88.11,88.11,0,1,0-11.31,11.31l50.06,50.07a8,8,0,0,0,11.32-11.32ZM40,112a72,72,0,1,1,72,72A72.08,72.08,0,0,1,40,112Zm104,8H88a8,8,0,0,1,0-16h56a8,8,0,0,1,0,16Z'/%3E%3C/svg%3E");
        }

        /* Toggle Switch Colors */
        .form-switch .form-check-input { width: 3em; height: 1.5em; cursor: pointer; }
        .form-switch .form-check-input:checked { background-color: #15803d; border-color: #15803d; } /* Active: Dark Green */
        .form-switch .form-check-input:not(:checked) { background-color: #475569; border-color: #475569; } /* Wait: Dark Grey */
        
        /* Dark Popover/Tooltip */
        .custom-tooltip { --bs-tooltip-bg: #1e293b; --bs-tooltip-color: #f8fafc; font-size: 0.9rem; text-align: left; }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar col-md-2 d-none d-md-block">
            <h4 class="text-center py-4 fw-bold mb-0 border-bottom border-secondary">UBUFMIS</h4>
            <div class="mt-3">
                <a href="dashboard.php" class="active"><i class="ph ph-squares-four me-2"></i> แดชบอร์ด</a>
                <a href="vendor_form.php"><i class="ph ph-user-plus me-2"></i> บันทึกเจ้าหนี้</a>
                <a href="vendor_list.php"><i class="ph ph-list-dashes me-2"></i> ทะเบียนเจ้าหนี้</a>
                <a href="../api/logout.php" class="text-danger mt-5"><i class="ph ph-sign-out me-2"></i> ออกจากระบบ</a>
            </div>
        </div>
        <!-- Main Content -->
        <div class="flex-grow-1">
            <div class="topbar d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-secondary">ระบบบริหารจัดการข้อมูลผู้ประกอบการ</h5>
                <div class="user-info d-flex align-items-center">
                    <i class="ph ph-user-circle fs-3 me-2"></i>
                    <span><?php echo $_SESSION['user_name']; ?></span>
                </div>
            </div>
            <div class="p-4">