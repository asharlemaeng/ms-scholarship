<?php
session_start();
require_once 'includes/db.php';

// ถ้าแอดมินล็อกอินอยู่แล้ว ให้เด้งไป Dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && $password == $user['password']) { // Note: Currently storing plain text for admin based on SQL insert (123456)
        // ล็อกอินสำเร็จ
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_user'] = $user['username'];
        $_SESSION['admin_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        
        header("Location: index.php");
        exit();
    } else {
        $error = "ชื่อผู้ใช้ หรือ รหัสผ่าน ไม่ถูกต้อง";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบสำหรับเจ้าหน้าที่ - ทุน CP All</title>
    <link href="https://fonts.googleapis.com/css2?family=Niramit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Niramit', sans-serif; background-color: #212529; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .btn-cpall { background-color: #fca311; color: #000; border-radius: 8px; font-weight: bold; }
        .btn-cpall:hover { background-color: #e59310; color: #000; }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card p-4 p-md-5">
                <div class="text-center mb-4">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/e/e0/CP_All_logo.svg" alt="CP All Logo" height="50" class="mb-3">
                    <h4 class="fw-bold">Staff Login</h4>
                    <p class="text-muted mb-0">เข้าสู่ระบบสำหรับเจ้าหน้าที่จัดการสัญญา</p>
                </div>

                <?php if(isset($error)): ?>
                    <div class="alert alert-danger bg-danger text-white border-0 shadow-sm py-2">
                        <i class="fa-solid fa-triangle-exclamation"></i> <?= $error ?>
                    </div>
                <?php endif; ?>

                <form action="admin_login.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold">ชื่อผู้ใช้ (Username)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-user-shield text-muted"></i></span>
                            <input type="text" name="username" class="form-control border-start-0 ps-0" required placeholder="admin">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted fw-bold">รหัสผ่าน (Password)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-key text-muted"></i></span>
                            <input type="password" name="password" class="form-control border-start-0 ps-0" required placeholder="****">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-cpall w-100 py-2 fs-5">เข้าสู่ระบบจัดการแอดมิน</button>
                    
                    <div class="text-center mt-4 pt-3 border-top">
                        <a href="login.php" class="text-muted text-decoration-none"><i class="fa-solid fa-graduation-cap"></i> สำหรับนักศึกษา (Student Login)</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
