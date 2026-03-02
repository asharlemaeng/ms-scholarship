<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// ดึงข้อมูลเดิมมาแสดงหากมีการบันทึกไว้แล้ว
$stmt = $pdo->prepare("SELECT form1_data FROM contracts WHERE student_id = ?");
$stmt->execute([$student_id]);
$contract = $stmt->fetch();
$data = $contract['form1_data'] ? json_decode($contract['form1_data'], true) : [];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_form1'])) {
    // บรรจุข้อมูลใส่ JSON
    $payload = [
        'write_location' => $_POST['write_location'],
        'write_date' => date('Y-m-d'), // Save date automatically
        'age' => $_POST['age'],
        'id_card' => $_POST['id_card'],
        'issued_by' => $_POST['issued_by'],
        'id_expiry' => $_POST['id_expiry'],
        'address_no' => $_POST['address_no'],
        'address_moo' => $_POST['address_moo'],
        'address_soi' => $_POST['address_soi'],
        'address_road' => $_POST['address_road'],
        'address_subdistrict' => $_POST['address_subdistrict'],
        'address_district' => $_POST['address_district'],
        'address_province' => $_POST['address_province'],
        'address_zipcode' => $_POST['address_zipcode'],
        'phone' => $_POST['phone'],
        'school_name' => $_POST['school_name'],
        'edu_level' => $_POST['edu_level'],
        'faculty' => $_POST['faculty'],
        'major' => $_POST['major']
    ];
    $json_data = json_encode($payload, JSON_UNESCAPED_UNICODE);

    // อัปเดตตาราง
    $update = $pdo->prepare("UPDATE contracts SET form1_data = ? WHERE student_id = ?");
    $update->execute([$json_data, $student_id]);

    echo "<script>alert('บันทึกข้อมูลแบบฟอร์มที่ 1 เรียบร้อยแล้ว'); window.location='student_dashboard.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>กรอกฟอร์มฉบับที่ 1</title>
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

<nav class="navbar navbar-dark bg-success py-3">
    <div class="container d-flex justify-content-between">
        <span class="navbar-brand mb-0 h5 fw-bold"><i class="fa-solid fa-1"></i> คำร้องขอรับการสนับสนุนการฝึกเตรียมเข้าทำงาน</span>
        <a href="student_dashboard.php" class="btn btn-outline-light btn-sm fw-bold">กลับหน้าหลัก</a>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <form method="POST" action="">
        <div class="card p-4 p-md-5 mx-auto" style="max-width: 900px;">
            
            <h4 class="text-center fw-bold text-dark mb-4 border border-success p-3 rounded bg-light">
                หนังสือขอรับการฝึกเตรียมเข้าทำงาน (ผู้รับทุน)
            </h4>

            <div class="alert alert-info py-2 small mb-4">
                <i class="fa-solid fa-info-circle"></i> โปรดกรอกข้อมูลให้ตรงตามความเป็นจริงและเตรียมบัตรประชาชนของคุณเพื่ออ้างอิงข้อมูล
            </div>

            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label">ทำที่ (สถานที่เขียนคำร้อง)</label>
                    <input type="text" class="form-control border-success" name="write_location" value="<?= $data['write_location'] ?? '' ?>" placeholder="เช่น มหาวิทยาลัยราชภัฏ..." required>
                </div>
            </div>

            <h5 class="section-title mt-4">1. ข้อมูลส่วนตัว (อ้างอิงตามบัตรประชาชน)</h5>
            <div class="row">
                <div class="col-md-2 mb-3">
                    <label class="form-label">อายุ (ปี)</label>
                    <input type="number" class="form-control" name="age" value="<?= $data['age'] ?? '' ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-danger">บัตรประจำตัวประชาชนเลขที่</label>
                    <input type="text" class="form-control border-danger" name="id_card" value="<?= $data['id_card'] ?? '' ?>" required maxlength="13">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">ออกโดย (เช่น อำเภอเมือง, ภูมิลำเนา)</label>
                    <input type="text" class="form-control" name="issued_by" value="<?= $data['issued_by'] ?? '' ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">วันหมดอายุบัตรประชาชน</label>
                    <input type="date" class="form-control" name="id_expiry" value="<?= $data['id_expiry'] ?? '' ?>" required>
                </div>
            </div>

            <h5 class="section-title mt-4">2. ที่อยู่สำหรับติดต่อ (ตามบัตรประชาชน)</h5>
            <div class="row">
                <div class="col-md-3 mb-2">
                    <label class="form-label">บ้านเลขที่</label>
                    <input type="text" class="form-control" name="address_no" value="<?= $data['address_no'] ?? '' ?>" required>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="form-label">หมู่ที่</label>
                    <input type="text" class="form-control" name="address_moo" value="<?= $data['address_moo'] ?? '' ?>">
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label">ตรอก/ซอย</label>
                    <input type="text" class="form-control" name="address_soi" value="<?= $data['address_soi'] ?? '' ?>">
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label">ถนน</label>
                    <input type="text" class="form-control" name="address_road" value="<?= $data['address_road'] ?? '' ?>">
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label">ตำบล/แขวง</label>
                    <input type="text" class="form-control" name="address_subdistrict" value="<?= $data['address_subdistrict'] ?? '' ?>" required>
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">อำเภอ/เขต</label>
                    <input type="text" class="form-control" name="address_district" value="<?= $data['address_district'] ?? '' ?>" required>
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">จังหวัด</label>
                    <input type="text" class="form-control" name="address_province" value="<?= $data['address_province'] ?? '' ?>" required>
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">รหัสไปรษณีย์</label>
                    <input type="text" class="form-control" name="address_zipcode" value="<?= $data['address_zipcode'] ?? '' ?>" required maxlength="5">
                </div>
                <div class="col-md-6 mb-2 mt-2">
                    <label class="form-label">โทรศัพท์มือถือที่ติดต่อได้</label>
                    <input type="text" class="form-control" name="phone" value="<?= $data['phone'] ?? '' ?>" required>
                </div>
            </div>

            <h5 class="section-title mt-4">3. สถานะกำลังศึกษาอยู่</h5>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label">กำลังศึกษาอยู่ที่สถานศึกษา (ชื่อเต็ม ไม่ย่อ)</label>
                    <input type="text" class="form-control" name="school_name" value="<?= $data['school_name'] ?? '' ?>" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">ระดับการศึกษา</label>
                    <div class="d-flex flex-wrap gap-4 mt-1 bg-light p-3 border rounded">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="edu_level" value="ปวช." id="edu1" <?= ($data['edu_level'] ?? '') == 'ปวช.' ? 'checked' : '' ?> required>
                            <label class="form-check-label" for="edu1">ปวช.</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="edu_level" value="ปวส." id="edu2" <?= ($data['edu_level'] ?? '') == 'ปวส.' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="edu2">ปวส.</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="edu_level" value="ปริญญาตรี 2 ปี" id="edu3" <?= ($data['edu_level'] ?? '') == 'ปริญญาตรี 2 ปี' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="edu3">ปริญญาตรี 2 ปี</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="edu_level" value="ปริญญาตรี 4 ปี" id="edu4" <?= ($data['edu_level'] ?? '') == 'ปริญญาตรี 4 ปี' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="edu4">ปริญญาตรี 4 ปี</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">คณะ</label>
                    <input type="text" class="form-control" name="faculty" value="<?= $data['faculty'] ?? '' ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">สาขาวิชา</label>
                    <input type="text" class="form-control" name="major" value="<?= $data['major'] ?? '' ?>" required>
                </div>
            </div>

            <div class="text-center mt-5">
                <button type="submit" name="save_form1" class="btn btn-success btn-lg px-5 fw-bold w-100 rounded-pill shadow-sm" style="background-color: #00823b; border-color: #00823b;">
                    <i class="fa-solid fa-floppy-disk"></i> บันทึกข้อมูลแบบฟอร์มที่ 1
                </button>
                <div class="text-muted small mt-2">เมื่อบันทึกแล้วจะสามารถปลดล็อคแบบฟอร์มที่ 2 ได้</div>
            </div>

        </div>
    </form>
</div>

</body>
</html>
