<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// ดึงข้อมูลเดิมตรวจสอบว่าทำฟอร์ม 1 ไปแล้วหรือยัง
$stmt = $pdo->prepare("SELECT form1_data, form2_data FROM contracts WHERE student_id = ?");
$stmt->execute([$student_id]);
$contract = $stmt->fetch();

// ถ้ายังไม่ทำฟอร์ม 1 ให้เด้งกลับไป
if (empty($contract['form1_data']) || $contract['form1_data'] == 'null') {
    echo "<script>alert('คุณต้องกรอกข้อมูลฉบับที่ 1 ให้เสร็จก่อนครับ'); window.location='student_dashboard.php';</script>";
    exit();
}

$data = $contract['form2_data'] ? json_decode($contract['form2_data'], true) : [];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_form2'])) {
    // บรรจุข้อมูลใส่ JSON
    $payload = [
        'parent_name' => $_POST['parent_name'],
        'parent_relation' => $_POST['parent_relation'],
        'parent_age' => $_POST['parent_age'],
        'parent_id_card' => $_POST['parent_id_card'],
        'parent_phone' => $_POST['parent_phone'],
        'accept_terms' => $_POST['accept_terms'] ? true : false
    ];
    $json_data = json_encode($payload, JSON_UNESCAPED_UNICODE);

    // อัปเดตตาราง
    $update = $pdo->prepare("UPDATE contracts SET form2_data = ? WHERE student_id = ?");
    $update->execute([$json_data, $student_id]);

    echo "<script>alert('บันทึกสมบูรณ์ ปลดล็อคเอกสารฉบับที่ 3 แล้ว!'); window.location='student_dashboard.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>กรอกฟอร์มฉบับที่ 2</title>
    <link href="https://fonts.googleapis.com/css2?family=Niramit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Niramit', sans-serif; background-color: #f4f7fa; }
        .card { border: none; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.06); }
        .section-title { font-weight: bold; border-bottom: 2px solid #e6fced; padding-bottom: 5px; margin-bottom: 20px; color: #00823b; }
        .form-label { font-size: 0.95rem; font-weight: 500; color: #444; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark py-3" style="background-color: #0d6efd;">
    <div class="container d-flex justify-content-between">
        <span class="navbar-brand mb-0 h5 fw-bold text-white"><i class="fa-solid fa-2"></i> สัญญาการฝึกเตรียมเข้าทำงาน</span>
        <a href="student_dashboard.php" class="btn btn-outline-light btn-sm fw-bold">กลับหน้าหลัก</a>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <form method="POST" action="">
        <div class="card p-4 p-md-5 mx-auto" style="max-width: 900px;">
            
            <h4 class="text-center fw-bold text-dark mb-4 border border-primary p-3 rounded bg-light">
                หนังสือสัญญาการฝึกเตรียมเข้าทำงาน (และผู้ให้ความยินยอม)
            </h4>

            <div class="alert alert-secondary py-3 small mb-4">
                <strong><i class="fa-solid fa-circle-info"></i> คำชี้แจง:</strong> 
                ตามข้อกำหนดของกฎหมายแรงงานและนโยบายของเครือเจริญโภคภัณฑ์ นักศึกษาที่จะเข้ารับการฝึกปฏิบัติงาน 
                ในกรณีที่อายุต่ำกว่า 20 ปีบริบูรณ์ จะต้องมี **"ผู้ให้ความยินยอม (บิดา/มารดา/ผู้ปกครอง)"** ร่วมรับทราบ 
                โดยผู้ปกครองต้องมีอายุไม่ต่ำกว่า 20 ปีบริบูรณ์
            </div>

            <h5 class="section-title mt-4 text-primary" style="border-bottom-color: #cfe2ff;">ข้อมูลผู้ให้ความยินยอม (ผู้ปกครอง)</h5>
            <div class="row">
                <div class="col-md-7 mb-3">
                    <label class="form-label">ชื่อ - นามสกุล ผู้ปกครอง</label>
                    <input type="text" class="form-control" name="parent_name" value="<?= $data['parent_name'] ?? '' ?>" required placeholder="นาย/นาง/นางสาว...">
                </div>
                <div class="col-md-5 mb-3">
                    <label class="form-label">ความเกี่ยวข้อง (สถานะ)</label>
                    <select class="form-select" name="parent_relation" required>
                        <option value="บิดา" <?= ($data['parent_relation'] ?? '') == 'บิดา' ? 'selected' : '' ?>>บิดา</option>
                        <option value="มารดา" <?= ($data['parent_relation'] ?? '') == 'มารดา' ? 'selected' : '' ?>>มารดา</option>
                        <option value="เครือญาติ/ผู้ปกครอง" <?= ($data['parent_relation'] ?? '') == 'เครือญาติ/ผู้ปกครอง' ? 'selected' : '' ?>>เครือญาติ/ผู้ปกครอง</option>
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">อายุ (ปี)</label>
                    <input type="number" class="form-control" name="parent_age" value="<?= $data['parent_age'] ?? '' ?>" required min="20" placeholder="ห้ามต่ำกว่า 20">
                </div>
                <div class="col-md-5 mb-3">
                    <label class="form-label text-danger">เลขประจำตัวประชาชน (ผู้ปกครอง)</label>
                    <input type="text" class="form-control border-danger" name="parent_id_card" value="<?= $data['parent_id_card'] ?? '' ?>" required maxlength="13">
                </div>
                <div class="col-md-5 mb-3">
                    <label class="form-label">เบอร์โทรศัพท์ติดต่อฉุกเฉิน</label>
                    <input type="text" class="form-control" name="parent_phone" value="<?= $data['parent_phone'] ?? '' ?>" required>
                </div>
            </div>

            <h5 class="section-title mt-4 border-bottom-0 pb-0 text-dark pt-3 border-top"><i class="fa-solid fa-gavel text-secondary"></i> ข้อตกลงแห่งสัญญา</h5>
            <div class="bg-light p-4 rounded mb-4" style="border-left: 5px solid #0d6efd;">
                <p class="mb-2">1. ผู้รับการฝึก จะต้องปฏิบัติตามกฎระเบียบและข้อบังคับในการทำงานอย่างเคร่งครัด หากฝ่าฝืนยินยอมรับโทษตามระเบียบบริษัท</p>
                <p class="mb-2">2. บริษัทฯ จะให้วันหยุดประจำสัปดาห์ไม่น้อยกว่า 1 วัน และการฝึกงานไม่เกินวันละ 8 ชั่วโมง</p>
                <p class="mb-2">3. กรณีที่ผู้รับการฝึกประสบอุบัติเหตุจากการทำงาน หรือมีความเจ็บป่วย บริษัทฯ จะมีระบบดูแลตามหลักเกณฑ์สวัสดิการของบริษัท</p>
                <p class="mb-0">4. หากฝ่ายใดฝ่ายหนึ่งประพฤติผิดข้อตกลง อีกฝ่ายมีสิทธิ์บอกเลิกสัญญาฉบับนี้ได้ทันที</p>
            </div>

            <div class="form-check bg-light p-3 rounded" style="border: 1px solid #ccc;">
                <input class="form-check-input ms-1" type="checkbox" name="accept_terms" id="accept" required value="1" <?= isset($data['accept_terms']) && $data['accept_terms'] ? 'checked' : '' ?> style="transform: scale(1.5);">
                <label class="form-check-label ms-3 fw-bold text-primary" for="accept">
                    ข้าพเจ้า (และผู้ปกครอง) ได้อ่านทำความเข้าใจและยอมรับเงื่อนไขแห่งสัญญาทั้งหมดแล้ว
                </label>
            </div>

            <div class="text-center mt-5">
                <button type="submit" name="save_form2" class="btn btn-primary btn-lg px-5 fw-bold w-100 rounded-pill shadow-sm">
                    <i class="fa-solid fa-floppy-disk"></i> บันทึกข้อมูลแบบฟอร์มที่ 2
                </button>
                <div class="text-muted small mt-2">เมื่อบันทึกแล้วจะสามารถปลดล็อคแบบฟอร์มสุดท้ายได้</div>
            </div>

        </div>
    </form>
</div>

</body>
</html>
