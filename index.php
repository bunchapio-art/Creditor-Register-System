<?php
session_start();
if(isset($_SESSION['user_id'])) { header("Location: pages/dashboard.php"); exit; }
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - UBUFMIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Sarabun', sans-serif; background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: rgba(255, 255, 255, 0.95); border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); padding: 40px; width: 100%; max-width: 400px; }
    </style>
</head>
<body>
    <div class="login-card">
        <h3 class="text-center mb-4 text-primary fw-bold">UBUFMIS</h3>
        <p class="text-center text-muted mb-4">ระบบบริหารจัดการข้อมูลผู้ประกอบการ (เจ้าหนี้)</p>
        <form id="loginForm" action="api/auth.php" method="POST">
            <div class="mb-3">
                <label>รหัสผู้ใช้งาน (User ID)</label>
                <input type="text" name="user_id" class="form-control" required>
            </div>
            <div class="mb-4">
                <label>รหัสผ่าน (Password)</label>
                <input type="password" name="user_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-bold py-2">เข้าสู่ระบบ</button>
        </form>
    </div>
    <script>
        // ตรวจสอบ Error จาก Session
        <?php if(isset($_SESSION['login_error'])): ?>
            Swal.fire({ icon: 'error', title: 'เข้าสู่ระบบล้มเหลว', text: '<?php echo $_SESSION['login_error']; ?>' });
            <?php unset($_SESSION['login_error']); ?>
        <?php endif; ?>
    </script>
</body>
</html>