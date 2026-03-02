<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$stmt = $pdo->prepare("SELECT * FROM contracts WHERE student_id = ?");
$stmt->execute([$student_id]);
$contract = $stmt->fetch();

// เช็คสถานะแต่ละแบบฟอร์ม
$has_form1 = !empty($contract['form1_data']) && $contract['form1_data'] != 'null';
$has_form2 = !empty($contract['form2_data']) && $contract['form2_data'] != 'null';
$has_form3 = !empty($contract['form3_data']) && $contract['form3_data'] != 'null';
$all_completed = $has_form1 && $has_form2 && $has_form3;

// เวลากดส่งข้อมูลจริงๆ
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_all'])) {
    if ($all_completed) {
        $updateStmt = $pdo->prepare("UPDATE contracts SET is_accepted=1, status='submitted', submitted_at=NOW() WHERE student_id=?");
        $updateStmt->execute([$student_id]);
        echo "<script>alert('ส่งข้อมูลแบบฟอร์มสัญญาทั้ง 3 ฉบับเรียบร้อยแล้ว!'); window.location='student_dashboard.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>นักศึกษา - ระบบจัดการสัญญา</title>
    <link href="https://fonts.googleapis.com/css2?family=Niramit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Niramit', sans-serif; background-color: #f4f7fa; }
        .navbar { background-color: #00823b !important; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .doc-item { border: 1px solid #e0e0e0; border-radius: 10px; padding: 20px; margin-bottom: 20px; transition: all 0.3s; background: white;}
        .doc-item:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.08); border-color: #00823b; }
        .status-icon { font-size: 2rem; }
        .locked { opacity: 0.6; pointer-events: none; background-color: #f8f9fa; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="student_dashboard.php"><i class="fa-solid fa-graduation-cap"></i> ระบบจัดการสัญญา ทุน CP All</a>
        <div class="d-flex text-white align-items-center">
            <span class="me-3"><i class="fa-solid fa-user-circle"></i> <?= $_SESSION['student_name'] ?></span>
            <a href="logout.php" class="btn btn-sm btn-outline-light"><i class="fa-solid fa-sign-out"></i> ออกจากระบบ</a>
        </div>
    </div>
</nav>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-9">
            
            <?php if ($contract['status'] == 'draft' || $contract['status'] == 'rejected'): ?>
            <div class="card mb-4 border-top border-5 border-success">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3"><i class="fa-solid fa-list-check text-warning"></i> รายการเอกสารที่ต้องกรอกข้อมูล</h4>
                    <p class="text-muted">กรุณากรอกข้อมูลในเอกสารแต่ละฉบับให้ครบถ้วนตามลำดับ เมื่อกรอกข้อมูลครบทั้ง 3 ฉบับแล้ว จึงจะสามารถส่งข้อมูลให้เจ้าหน้าที่ตรวจสอบได้</p>
                    
                    <?php if($contract['status'] == 'rejected'): ?>
                        <div class="alert alert-danger mb-4"><i class="fa-solid fa-triangle-exclamation"></i> ข้อมูลของคุณถูกส่งกลับมาแก้ไข กรุณาตรวจสอบและอัปเดตข้อมูลให้ถูกต้อง</div>
                    <?php endif; ?>

                    <!-- ฉบับที่ 1 -->
                    <div class="doc-item d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="status-icon me-4 <?= $has_form1 ? 'text-success' : 'text-secondary' ?>">
                                <?= $has_form1 ? '<i class="fa-solid fa-circle-check"></i>' : '<i class="fa-solid fa-file-lines"></i>' ?>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-dark">ฉบับที่ 1 : คำร้องขอรับการสนับสนุนการฝึกเตรียมเข้าทำงาน</h5>
                                <div class="text-muted small">ข้อมูลส่วนตัว, ที่อยู่, ข้อมูลการศึกษา และ สิทธิ์ผู้ปกครอง</div>
                            </div>
                        </div>
                        <div>
                            <a href="form1.php" class="btn <?= $has_form1 ? 'btn-outline-success' : 'btn-success' ?> px-4 fw-bold rounded-pill">
                                <?= $has_form1 ? '<i class="fa-solid fa-pen"></i> แก้ไขข้อมูล' : 'กรอกข้อมูล <i class="fa-solid fa-angle-right"></i>' ?>
                            </a>
                        </div>
                    </div>

                    <!-- ฉบับที่ 2 -->
                    <div class="doc-item d-flex align-items-center justify-content-between <?= !$has_form1 ? 'locked' : '' ?>">
                        <div class="d-flex align-items-center">
                            <div class="status-icon me-4 <?= $has_form2 ? 'text-success' : 'text-secondary' ?>">
                                <?= $has_form2 ? '<i class="fa-solid fa-circle-check"></i>' : ($has_form1 ? '<i class="fa-solid fa-file-signature"></i>' : '<i class="fa-solid fa-lock"></i>') ?>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-dark">ฉบับที่ 2 : สัญญาการฝึกเตรียมเข้าทำงาน</h5>
                                <div class="text-muted small">บันทึกข้อตกลงในการเข้าร่วมการฝึกงาน</div>
                            </div>
                        </div>
                        <div>
                            <a href="form2.php" class="btn <?= $has_form2 ? 'btn-outline-success' : 'btn-primary' ?> px-4 fw-bold rounded-pill">
                                <?= $has_form2 ? '<i class="fa-solid fa-pen"></i> แก้ไขข้อมูล' : 'กรอกข้อมูล <i class="fa-solid fa-angle-right"></i>' ?>
                            </a>
                        </div>
                    </div>

                    <!-- ฉบับที่ 3 -->
                    <div class="doc-item d-flex align-items-center justify-content-between <?= !$has_form2 ? 'locked' : '' ?>">
                        <div class="d-flex align-items-center">
                            <div class="status-icon me-4 <?= $has_form3 ? 'text-success' : 'text-secondary' ?>">
                                <?= $has_form3 ? '<i class="fa-solid fa-circle-check"></i>' : ($has_form2 ? '<i class="fa-solid fa-file-invoice"></i>' : '<i class="fa-solid fa-lock"></i>') ?>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-dark">ฉบับที่ 3 : คำร้องขอฝึกงานนักเรียน/นักศึกษาทวิภาคี</h5>
                                <div class="text-muted small">ประวัติครอบครัวแบบละเอียด และแบบฟอร์มผู้รับสิทธิประโยชน์</div>
                            </div>
                        </div>
                        <div>
                            <a href="form3.php" class="btn <?= $has_form3 ? 'btn-outline-success' : 'btn-info text-dark' ?> px-4 fw-bold rounded-pill">
                                <?= $has_form3 ? '<i class="fa-solid fa-pen"></i> แก้ไขข้อมูล' : 'กรอกข้อมูล <i class="fa-solid fa-angle-right"></i>' ?>
                            </a>
                        </div>
                    </div>

                    <!-- ปุ่มยืนยันทั้งหมด -->
                    <?php if($all_completed): ?>
                    <form method="POST" action="" class="mt-4 pt-3 border-top text-center" onsubmit="return confirm('คุณตรวจสอบข้อมูลทั้งหมดเรียบร้อยแล้ว และต้องการส่งข้อมูลเข้าสู่ระบบใช่หรือไม่?');">
                        <div class="alert alert-success fs-5">
                            <i class="fa-solid fa-check-double"></i> คุณกรอกฟอร์มครบทั้ง 3 ฉบับแล้ว!
                        </div>
                        <button type="submit" name="submit_all" class="btn btn-success btn-lg px-5 fw-bold rounded-pill shadow-sm">
                            <i class="fa-solid fa-paper-plane"></i> ยืนยันและส่งข้อมูลสัญญาทั้งหมด
                        </button>
                    </form>
                    <?php endif; ?>

                </div>
            </div>

            <?php elseif($contract['status'] == 'submitted'): ?>
            <!-- หน้าต่างกรณีส่งสำเร็จแล้ว -->
            <div class="card border-top border-5 border-primary">
                <div class="card-body p-5 text-center">
                    <h1 class="text-primary mb-3"><i class="fa-solid fa-hourglass-half display-1"></i></h1>
                    <h3 class="fw-bold">ส่งข้อมูลสัญญาเรียบร้อยแล้ว</h3>
                    <p class="text-muted fs-5 mt-3">ระบบได้รับข้อมูลฟอร์มสัญญาทั้ง 3 ฉบับของคุณเรียบร้อยแล้ว<br>กรุณารอเจ้าหน้าที่ตรวจสอบความถูกต้อง หากพบข้อผิดพลาดเจ้าหน้าที่จะตีกลับมาให้แก้ไข</p>
                    <div class="badge bg-primary fs-5 py-2 px-4 rounded-pill mt-3">สถานะ : รอเจ้าหน้าที่ตรวจสอบ (Submitted)</div>
                </div>
            </div>

            <?php elseif($contract['status'] == 'approved'): ?>
            <div class="card border-top border-5 border-success">
                <div class="card-body p-5 text-center">
                    <h1 class="text-success mb-3"><i class="fa-solid fa-circle-check display-1"></i></h1>
                    <h3 class="fw-bold">เอกสารตรวจสอบผ่านแล้ว</h3>
                    <p class="text-muted mt-3">เจ้าหน้าที่ได้ตรวจสอบและอนุมัติสัญญาของคุณเรียบร้อยแล้ว</p>
                    <div class="badge bg-success fs-5 py-2 px-4 rounded-pill mt-3 mb-4">สถานะ : สมบูรณ์ (Approved)</div>
                    <br>
                    <a href="print_preview.php" target="_blank" class="btn btn-outline-success fw-bold"><i class="fa-solid fa-print"></i> พิมพ์สัญญาสำหรับเซ็น (PDF)</a>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
