<?php
session_start();
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_code = $_POST['student_code'];
    $password = $_POST['password']; // รหัสผ่านดิบ
    $prefix_name = $_POST['prefix_name'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];

    // ตรวจสอบว่ามีข้อมูลกรอกมาครบไหม
    if(!empty($student_code) && !empty($password) && !empty($first_name)) {
        // เข้ารหัสรหัสผ่าน ด้วย bcrypt
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare("INSERT INTO students (student_code, password, prefix_name, first_name, last_name) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$student_code, $hashed_password, $prefix_name, $first_name, $last_name]);
            
            // สร้าง record ใน contracts เป็น draft ทันที
            $student_id = $pdo->lastInsertId();
            $stmt_contract = $pdo->prepare("INSERT INTO contracts (student_id, status) VALUES (?, 'draft')");
            $stmt_contract->execute([$student_id]);

            $success = "ลงทะเบียนเรียบร้อยแล้ว! รหัสผ่านของคุณถูกบันทึกแล้ว";
            // นำทางไปหน้า login ทันทีหรือให้กดเองก็ได้
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = "รหัสนักศึกษานี้มีการลงทะเบียนในระบบแล้ว!";
            } else {
                $error = "เกิดข้อผิดพลาด: " . $e->getMessage();
            }
        }
    } else {
        $error = "กรุณากรอกข้อมูลให้ครบถ้วน";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ลงทะเบียนนักศึกษา - ทุน CP All</title>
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
        <div class="col-md-6 col-lg-5">
            <div class="card p-4 p-md-5">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-success"><i class="fa-solid fa-graduation-cap"></i></h2>
                    <h4 class="fw-bold">ลงทะเบียนนักศึกษา</h4>
                    <p class="text-muted">ระบบจัดการสัญญา ทุนการศึกษา CP All</p>
                </div>

                <?php if(isset($error)): ?>
                    <div class="alert alert-danger bg-danger text-white border-0 shadow-sm"><i class="fa-solid fa-triangle-exclamation"></i> <?= $error ?></div>
                <?php endif; ?>
                
                <?php if(isset($success)): ?>
                    <div class="alert alert-success bg-success text-white border-0 shadow-sm">
                        <i class="fa-solid fa-check-circle"></i> <?= $success ?>
                        <div class="mt-2"><a href="login.php" class="btn btn-light btn-sm w-100 fw-bold">คลิกที่นี่เพื่อเข้าสู่ระบบ</a></div>
                    </div>
                <?php else: ?>

                <form action="register.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold">รหัสนักศึกษา / Username</label>
                        <input type="text" name="student_code" class="form-control" required placeholder="เช่น 671000001">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold">รหัสผ่าน / Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="ตั้งรหัสผ่าน 6 หลักขึ้นไป">
                    </div>
                    <div class="row mb-3">
                        <div class="col-4">
                            <label class="form-label text-muted fw-bold">คำนำหน้า</label>
                            <select name="prefix_name" class="form-select" required>
                                <option value="นาย">นาย</option>
                                <option value="นางสาว">นางสาว</option>
                                <option value="นาง">นาง</option>
                            </select>
                        </div>
                        <div class="col-8">
                            <label class="form-label text-muted fw-bold">ชื่อจริง (ไม่มีนามสกุล)</label>
                            <input type="text" name="first_name" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted fw-bold">นามสกุล</label>
                        <input type="text" name="last_name" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-cpall w-100 py-2 fw-bold fs-5">ลงทะเบียน</button>
                    
                    <div class="text-center mt-4">
                        <span class="text-muted">มีบัญชีอยู่แล้ว?</span> <a href="login.php" class="text-success fw-bold text-decoration-none">เข้าสู่ระบบ</a>
                    </div>
                </form>
                
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
