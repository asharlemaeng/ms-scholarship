<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$stmt = $pdo->prepare("SELECT form2_data, form3_data FROM contracts WHERE student_id = ?");
$stmt->execute([$student_id]);
$contract = $stmt->fetch();

// ถ้ายังไม่ทำฟอร์ม 2 ให้เด้งกลับไป
if (empty($contract['form2_data']) || $contract['form2_data'] == 'null') {
    echo "<script>alert('คุณต้องกรอกข้อมูลฉบับที่ 2 ให้เสร็จก่อนครับ'); window.location='student_dashboard.php';</script>";
    exit();
}

$data = $contract['form3_data'] ? json_decode($contract['form3_data'], true) : [];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_form3'])) {
    $payload = [
        'gender' => $_POST['gender'],
        'weight' => $_POST['weight'],
        'height' => $_POST['height'],
        'nationality' => $_POST['nationality'],
        'race' => $_POST['race'],
        'religion' => $_POST['religion'],
        'blood' => $_POST['blood'],
        'shirt_size' => $_POST['shirt_size'],
        'father_name' => $_POST['father_name'],
        'father_age' => $_POST['father_age'],
        'father_job' => $_POST['father_job'],
        'mother_name' => $_POST['mother_name'],
        'mother_age' => $_POST['mother_age'],
        'mother_job' => $_POST['mother_job'],
        'sibling_count' => $_POST['sibling_count'],
        'bnf_name' => $_POST['bnf_name'],
        'bnf_age' => $_POST['bnf_age'],
        'bnf_rel' => $_POST['bnf_rel'],
        'bnf_address' => $_POST['bnf_address']
    ];
    $json_data = json_encode($payload, JSON_UNESCAPED_UNICODE);

    $update = $pdo->prepare("UPDATE contracts SET form3_data = ? WHERE student_id = ?");
    $update->execute([$json_data, $student_id]);

    echo "<script>alert('บันทึกเอกสารฉบับที่ 3 สำเร็จ! สามารถกดยืนยันส่งข้อมูลทั้งหมดได้แล้ว'); window.location='student_dashboard.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>กรอกฟอร์มฉบับที่ 3</title>
    <link href="https://fonts.googleapis.com/css2?family=Niramit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Niramit', sans-serif; background-color: #f4f7fa; }
        .card { border: none; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.06); }
        .section-title { font-weight: bold; border-bottom: 2px solid #e0f2f1; padding-bottom: 5px; margin-bottom: 20px; color: #00897b; }
        .form-label { font-size: 0.95rem; font-weight: 500; color: #444; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark py-3" style="background-color: #00897b;">
    <div class="container d-flex justify-content-between">
        <span class="navbar-brand mb-0 h5 fw-bold text-white"><i class="fa-solid fa-3"></i> คำร้องขอฝึกงานนักเรียน/นักศึกษาทวิภาคี</span>
        <a href="student_dashboard.php" class="btn btn-outline-light btn-sm fw-bold">กลับหน้าหลัก</a>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <form method="POST" action="">
        <div class="card p-4 p-md-5 mx-auto" style="max-width: 900px;">
            <h4 class="text-center fw-bold text-dark mb-4 border p-3 rounded bg-light" style="border-color: #00897b !important; border-width: 2px !important;">
                รายละเอียดประวัติแบบเจาะลึกและการรับสิทธิประโยชน์
            </h4>

            <h5 class="section-title mt-2 text-teal">ข้อมูลทางชีวภาพ</h5>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">เพศ</label>
                    <select class="form-select" name="gender" required>
                        <option value="ชาย" <?= ($data['gender'] ?? '') == 'ชาย' ? 'selected' : '' ?>>ชาย</option>
                        <option value="หญิง" <?= ($data['gender'] ?? '') == 'หญิง' ? 'selected' : '' ?>>หญิง</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">น้ำหนัก (ก.ก.)</label>
                    <input type="number" step="0.1" class="form-control" name="weight" value="<?= $data['weight'] ?? '' ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">ส่วนสูง (ซ.ม.)</label>
                    <input type="number" class="form-control" name="height" value="<?= $data['height'] ?? '' ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label bg-warning bg-opacity-25 px-2 rounded w-100">ไซส์เสื้อ (ตัดเครื่องแบบ)</label>
                    <select class="form-select" name="shirt_size" required>
                        <option value="S">S</option>
                        <option value="M" selected>M</option>
                        <option value="L">L</option>
                        <option value="XL">XL</option>
                        <option value="XXL">XXL</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">เชื้อชาติ</label>
                    <input type="text" class="form-control" name="race" value="<?= $data['race'] ?? 'ไทย' ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">สัญชาติ</label>
                    <input type="text" class="form-control" name="nationality" value="<?= $data['nationality'] ?? 'ไทย' ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">ศาสนา</label>
                    <input type="text" class="form-control" name="religion" value="<?= $data['religion'] ?? 'พุทธ' ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">กรุ๊ปเลือด</label>
                    <select class="form-select" name="blood" required>
                        <option value="O" <?= ($data['blood'] ?? '') == 'O' ? 'selected' : '' ?>>O</option>
                        <option value="A" <?= ($data['blood'] ?? '') == 'A' ? 'selected' : '' ?>>A</option>
                        <option value="B" <?= ($data['blood'] ?? '') == 'B' ? 'selected' : '' ?>>B</option>
                        <option value="AB" <?= ($data['blood'] ?? '') == 'AB' ? 'selected' : '' ?>>AB</option>
                    </select>
                </div>
            </div>

            <h5 class="section-title mt-4">รายละเอียดทางครอบครัว</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">ชื่อ - สกุล บิดา</label>
                    <input type="text" class="form-control" name="father_name" value="<?= $data['father_name'] ?? '' ?>" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">อายุบิดา</label>
                    <input type="number" class="form-control" name="father_age" value="<?= $data['father_age'] ?? '' ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">อาชีพบิดา</label>
                    <input type="text" class="form-control" name="father_job" value="<?= $data['father_job'] ?? '' ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">ชื่อ - สกุล มารดา</label>
                    <input type="text" class="form-control" name="mother_name" value="<?= $data['mother_name'] ?? '' ?>" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">อายุมารดา</label>
                    <input type="number" class="form-control" name="mother_age" value="<?= $data['mother_age'] ?? '' ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">อาชีพมารดา</label>
                    <input type="text" class="form-control" name="mother_job" value="<?= $data['mother_job'] ?? '' ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">จำนวนพี่น้อง (รวมตัวนักเรียน)</label>
                    <input type="number" class="form-control" name="sibling_count" value="<?= $data['sibling_count'] ?? '' ?>" placeholder="เช่น 2 คน" required>
                </div>
            </div>

            <h5 class="section-title mt-4 text-dark pt-3 border-top pb-2"><i class="fa-solid fa-hand-holding-heart text-danger"></i> แบบฟอร์มผู้รับสิทธิประโยชน์ (ทายาท/ฉุกเฉิน)</h5>
            <div class="alert alert-secondary py-2 small mb-3">
                ระบุบุคคลที่จะได้รับผลประโยชน์หรือเงินช่วยเหลือจากทางบริษัท ฯ ในกรณีที่เกิดอุบัติเหตุไม่คาดฝัน
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">ชื่อ-สกุล ผู้รับผลประโยชน์</label>
                    <input type="text" class="form-control" name="bnf_name" value="<?= $data['bnf_name'] ?? '' ?>" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">อายุ</label>
                    <input type="number" class="form-control" name="bnf_age" value="<?= $data['bnf_age'] ?? '' ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">ความเกี่ยวข้อง (สถานะ)</label>
                    <input type="text" class="form-control" name="bnf_rel" value="<?= $data['bnf_rel'] ?? '' ?>" required placeholder="เช่น บิดา, มารดา, พี่ชาย">
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">ที่อยู่ผู้รับประโยชน์</label>
                    <textarea class="form-control" name="bnf_address" rows="2" required placeholder="บ้านเลขที่ หมู่ ถนน ตำบล อำเภอ จังหวัด รหัสไปรษณีย์ ครบถ้วน"><?= $data['bnf_address'] ?? '' ?></textarea>
                </div>
            </div>

            <div class="text-center mt-5">
                <button type="submit" name="save_form3" class="btn btn-info text-white btn-lg px-5 fw-bold w-100 rounded-pill shadow-sm" style="background-color: #00897b; border-color: #00897b;">
                    <i class="fa-solid fa-floppy-disk"></i> บันทึกข้อมูลแบบฟอร์มที่ 3
                </button>
            </div>

        </div>
    </form>
</div>

</body>
</html>
