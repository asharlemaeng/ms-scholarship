<?php
session_start();
require_once 'includes/db.php';

// ถ้าล็อกอินอยู่แล้วให้เด้งไป Dashboard
if (isset($_SESSION['student_id'])) {
    header("Location: student_dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_code = $_POST['student_code'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM students WHERE student_code = ?");
    $stmt->execute([$student_code]);
    $student = $stmt->fetch();

    if ($student && password_verify($password, $student['password'])) {
        // ล็อกอินสำเร็จ
        $_SESSION['student_id'] = $student['id'];
        $_SESSION['student_code'] = $student['student_code'];
        $_SESSION['student_name'] = $student['first_name'] . ' ' . $student['last_name'];
        
        header("Location: student_dashboard.php");
        exit();
    } else {
        $error = "รหัสนักศึกษา หรือ รหัสผ่าน ไม่ถูกต้อง";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - ทุน CP All</title>
    <link href="https://fonts.googleapis.com/css2?family=Niramit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Niramit', sans-serif; background-color: #f4f7fa; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .btn-cpall { background-color: #00823b; color: white; border-radius: 8px; }
        .btn-cpall:hover { background-color: #006b30; color: white; }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card p-4 p-md-5">
                <div class="text-center mb-4">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/e/e0/CP_All_logo.svg" alt="CP All Logo" height="60" class="mb-3">
                    <h4 class="fw-bold">เข้าสู่ระบบ</h4>
                    <p class="text-muted mb-0">จัดการสัญญานักศึกษาทุน</p>
                </div>

                <?php if(isset($error)): ?>
                    <div class="alert alert-danger bg-danger text-white border-0 shadow-sm py-2">
                        <i class="fa-solid fa-triangle-exclamation"></i> <?= $error ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold">รหัสนักศึกษา</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-user text-muted"></i></span>
                            <input type="text" name="student_code" class="form-control border-start-0 ps-0" required placeholder="รหัสนักศึกษาของคุณ">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted fw-bold">รหัสผ่าน</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-lock text-muted"></i></span>
                            <input type="password" name="password" class="form-control border-start-0 ps-0" required placeholder="****">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-cpall w-100 py-2 fw-bold fs-5">เข้าสู่ระบบ</button>
                    
                    <div class="text-center mt-4 pt-3 border-top">
                        <span class="text-muted">ยังไม่มีบัญชีใช่หรือไม่?</span> <br>
                        <a href="register.php" class="btn btn-outline-success mt-2 rounded-pill px-4">ลงทะเบียนนักศึกษาใหม่</a>
                    </div>
                </form>
            </div>
            
            <div class="text-center mt-4">
                <a href="index.php" class="text-muted text-decoration-none"><i class="fa-solid fa-shield-halved"></i> สำหรับเจ้าหน้าที่ (Staff Login)</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
