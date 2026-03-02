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

// บันทึกและส่งข้อมูล
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'submit_contract') {
    $form1_data = $_POST['form1_data'];
    $form2_data = $_POST['form2_data'];
    $form3_data = $_POST['form3_data'];
    
    $updateStmt = $pdo->prepare("UPDATE contracts SET form1_data=?, form2_data=?, form3_data=?, is_accepted=1, status='submitted', submitted_at=NOW() WHERE student_id=?");
    $updateStmt->execute([$form1_data, $form2_data, $form3_data, $student_id]);
    
    echo "<script>alert('บันทึกและส่งข้อมูลสัญญาเรียบร้อยแล้ว'); window.location='student_dashboard.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>กรอกข้อมูลสัญญาแบบสมบูรณ์ - ทุน CP All</title>
    <link href="https://fonts.googleapis.com/css2?family=Niramit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Niramit', sans-serif; background-color: #f4f7fa; }
        .step-container { display: flex; justify-content: space-between; position: relative; margin-bottom: 30px; }
        .step-container::before {
            content: ''; position: absolute; background: #e0e0e0; 
            height: 4px; width: 100%; top: 50%; left: 0; transform: translateY(-50%); z-index: 1;
        }
        .step-item {
            position: relative; z-index: 2; background: white; border: 4px solid #e0e0e0;
            border-radius: 50%; width: 45px; height: 45px; display: flex;
            align-items: center; justify-content: center; font-weight: bold; color: #a0a0a0;
            transition: all 0.3s;
        }
        .step-item.active { border-color: #00823b; background: #00823b; color: white; }
        .step-item.completed { border-color: #00823b; background: white; color: #00823b; }
        .step-item span { font-size: 0.8rem; position: absolute; top: 50px; width: 100px; text-align: center; color: #666; خط-weight: normal; }
        .step-item.active span { font-weight: bold; color: #00823b; }
        
        .form-section { display: none; }
        .form-section.active { display: block; animation: fadeIn 0.4s; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        
        .card { border: none; border-radius: 12px; box-shadow: 0 5px 25px rgba(0,0,0,0.06); }
        .section-title { color: #00823b; font-weight: bold; border-bottom: 2px solid #e6fced; padding-bottom: 10px; margin-bottom: 20px; font-size: 1.15rem; }
        .form-label { font-size: 0.95rem; color: #444; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-success py-3">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="navbar-brand mb-0 h5 fw-bold"><i class="fa-solid fa-file-contract text-warning"></i> ระบบบันทึกเอกสารสัญญานักศึกษาทวิภาคี / ฝึกเตรียมเข้าทำงาน</span>
        <a href="student_dashboard.php" class="btn btn-outline-light btn-sm"><i class="fa-solid fa-angle-left"></i> กลับหน้าหลัก</a>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-10">
            
            <div class="card p-4 p-md-5">
                <!-- Step Indicator -->
                <div class="step-container px-3 px-md-5 mb-5 pb-4">
                    <div class="step-item active" id="indicator-1">1<span>ข้อมูลส่วนตัว</span></div>
                    <div class="step-item" id="indicator-2">2<span>ข้อมูลการศึกษา</span></div>
                    <div class="step-item" id="indicator-3">3<span>ครอบครัว&ผู้ติดต่อ</span></div>
                    <div class="step-item" id="indicator-4">4<span>ผู้รับประโยชน์</span></div>
                    <div class="step-item" id="indicator-5"><i class="fa-solid fa-check"></i><span>ยืนยัน</span></div>
                </div>
                
                <h4 class="text-center fw-bold mb-4 text-dark" id="step-title">ส่วนที่ 1 : ประวัติส่วนตัว และ ข้อมูลที่พักอาศัย</h4>

                <form id="contractWizard" action="contract_form.php" method="POST">
                    <input type="hidden" name="action" value="submit_contract">
                    <input type="hidden" name="form1_data" id="form1_json">
                    <input type="hidden" name="form2_data" id="form2_json">
                    <input type="hidden" name="form3_data" id="form3_json">

                    <!-- STEP 1: ข้อมูลส่วนตัว น้ำหนัก ส่วนสูง ที่อยู่ -->
                    <div class="form-section active" id="step-1">
                        <h5 class="section-title">ข้อมูลพื้นฐานผู้เบิกคำร้อง</h5>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold">เพศ</label>
                                <select class="form-select" name="gender" required>
                                    <option value="" selected disabled>เลือกเพศ</option>
                                    <option value="ชาย">ชาย</option>
                                    <option value="หญิง">หญิง</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold">วัน/เดือน/ปีเกิด</label>
                                <input type="date" class="form-control" name="birth_date" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold">น้ำหนัก (กก.)</label>
                                <input type="number" class="form-control" name="weight" step="0.1" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold">ส่วนสูง (ซม.)</label>
                                <input type="number" class="form-control" name="height" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold">สัญชาติ</label>
                                <input type="text" class="form-control" name="nationality" value="ไทย" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold">เชื้อชาติ</label>
                                <input type="text" class="form-control" name="race" value="ไทย" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold">ศาสนา</label>
                                <input type="text" class="form-control" name="religion" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold">หมู่โลหิต (กรุ๊ปเลือด)</label>
                                <select class="form-select" name="blood_type" required>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="O">O</option>
                                    <option value="AB">AB</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">ไซส์เสื้อพนักงาน (สำหรับตัดชุด)</label>
                                <select class="form-select" name="shirt_size" required>
                                    <option value="" selected disabled>-- เลือก Size เสื้อ --</option>
                                    <option value="S">S</option>
                                    <option value="M">M</option>
                                    <option value="L">L</option>
                                    <option value="XL">XL</option>
                                    <option value="2XL">XXL</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">มีโรคประจำตัว/ความพิการหรือไม่?</label>
                                <input type="text" class="form-control" name="disease" placeholder="ไม่มี / หากมีระบุและอาการ">
                            </div>
                        </div>

                        <h5 class="section-title mt-3">ข้อมูลบัตประจำตัวประชาชน</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">เลขประจำตัวประชาชน (13 หลัก)</label>
                                <input type="text" class="form-control" name="id_card" required maxlength="13">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">ออกให้ ณ อำเภอ/เขต</label>
                                <input type="text" class="form-control" name="issued_by_district" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">วันที่ออกบัตร</label>
                                <input type="date" class="form-control" name="id_issue_date" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">วันที่บัตรหมดอายุ</label>
                                <input type="date" class="form-control" name="id_expiry_date" required>
                            </div>
                        </div>

                        <h5 class="section-title mt-3">ที่อยู่ตามทะเบียนบ้าน</h5>
                        <div class="row">
                            <div class="col-md-8 mb-2">
                                <input type="text" class="form-control" name="address_home" placeholder="บ้านเลขที่, หมู่, ซอย, ถนน" required>
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type="text" class="form-control" name="address_home_subdistrict" placeholder="ตำบล/แขวง" required>
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type="text" class="form-control" name="address_home_district" placeholder="อำเภอ/เขต" required>
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type="text" class="form-control" name="address_home_province" placeholder="จังหวัด" required>
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type="text" class="form-control" name="address_home_zip" placeholder="รหัสไปรษณีย์" required>
                            </div>
                        </div>

                        <h5 class="section-title mt-3">ที่พักอาศัยปัจจุบัน (ที่สะดวกเดินทางไปฝึกปฏิบัติงาน)</h5>
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <input type="text" class="form-control" name="address_current" placeholder="บ้านเลขที่, หอพัก, หมู่บ้าน, ซอย, ถนน" required>
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type="text" class="form-control" name="address_cur_subdistrict" placeholder="ตำบล/แขวง" required>
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type="text" class="form-control" name="address_cur_district" placeholder="อำเภอ/เขต" required>
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type="text" class="form-control" name="address_cur_province" placeholder="จังหวัด" required>
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="text" class="form-control" name="tel_home" placeholder="โทรศัพท์บ้าน (ถ้ามี)">
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="text" class="form-control" name="tel_mobile" placeholder="โทรศัพท์มือถือ" required>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 2: ข้อมูลการศึกษา -->
                    <div class="form-section" id="step-2">
                        <h5 class="section-title">ประวัติการศึกษาและการฝึกงาน</h5>
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">วุฒิการศึกษาที่จบแล้ว</label>
                                <div class="d-flex gap-3 mt-1">
                                    <div class="form-check"><input class="form-check-input" type="radio" name="edu_graduated" value="ม.3" id="g1" required><label for="g1">ม.3</label></div>
                                    <div class="form-check"><input class="form-check-input" type="radio" name="edu_graduated" value="ม.6" id="g2"><label for="g2">ม.6</label></div>
                                    <div class="form-check"><input class="form-check-input" type="radio" name="edu_graduated" value="ปวช." id="g3"><label for="g3">ปวช.</label></div>
                                    <div class="form-check"><input class="form-check-input" type="radio" name="edu_graduated" value="ปวส." id="g4"><label for="g4">ปวส.</label></div>
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <input type="text" class="form-control" name="school_graduated" placeholder="ชื่อสถานศึกษาที่จบ" required>
                            </div>
                            
                            <hr class="mt-2 mb-3">
                            
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold text-primary">ปัจจุบันกำลังศึกษาระดับวุฒิ</label>
                                <div class="d-flex gap-3 mt-1 mb-2">
                                    <div class="form-check"><input class="form-check-input" type="radio" name="edu_current" value="ปวช." id="c1" required><label for="c1">ปวช.</label></div>
                                    <div class="form-check"><input class="form-check-input" type="radio" name="edu_current" value="ปวส." id="c2"><label for="c2">ปวส.</label></div>
                                    <div class="form-check"><input class="form-check-input" type="radio" name="edu_current" value="ป.ตรี" id="c3"><label for="c3">ป.ตรี</label></div>
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">ชื่อสถานศึกษา</label>
                                <input type="text" class="form-control" name="school_current" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">สาขาวิชา</label>
                                <input type="text" class="form-control" name="major_current" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">ศูนย์การเรียน (ถ้ามี)</label>
                                <input type="text" class="form-control" name="learning_center">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">ท่านเคยทำงานกับบริษัท ซีพี ออลล์ หรือเซเว่นอีเลฟเว่นมาก่อนหรือไม่?</label>
                                <select class="form-select" name="worked_before" required>
                                    <option value="ไม่เคย">ไม่เคยทำงานมาก่อน</option>
                                    <option value="เคย">เคยทำงานที่บริษัท / เซเว่นอีเลฟเว่น สาขาอื่นๆ</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 3: ข้อมูลครอบครัว และ ผู้ติดต่อ -->
                    <div class="form-section" id="step-3">
                        <h5 class="section-title">รายละเอียดทางครอบครัว (บิดา-มารดา)</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">ชื่อ-สกุล บิดา</label>
                                <input type="text" class="form-control" name="father_name" required>
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label fw-bold">อายุ</label>
                                <input type="number" class="form-control" name="father_age" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">อาชีพ/ตำแหน่ง</label>
                                <input type="text" class="form-control" name="father_job" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <input type="text" class="form-control" name="father_phone" placeholder="โทรศัพท์ติดต่อบิดา" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">ชื่อ-สกุล มารดา</label>
                                <input type="text" class="form-control" name="mother_name" required>
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label fw-bold">อายุ</label>
                                <input type="number" class="form-control" name="mother_age" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">อาชีพ/ตำแหน่ง</label>
                                <input type="text" class="form-control" name="mother_job" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <input type="text" class="form-control" name="mother_phone" placeholder="โทรศัพท์ติดต่อมารดา" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">มีพี่น้องรวมตัวเองจำนวนกี่คน?</label>
                                <input type="number" class="form-control" name="sibling_count" required>
                            </div>
                        </div>

                        <h5 class="section-title mt-3">บุคคลติดต่อกรณีเร่งด่วน / ให้ความยินยอม</h5>
                        <div class="alert alert-secondary py-2"><small>บิดา มารดา หรือ ญาติ ที่บริษัทสามารถติดต่อได้กรณีเร่งด่วน</small></div>
                        <div class="row">
                            <div class="col-md-7 mb-3">
                                <label class="form-label fw-bold">ชื่อ - สกุล ผู้ติดต่อ</label>
                                <input type="text" class="form-control" name="emergency_name" required>
                            </div>
                            <div class="col-md-5 mb-3">
                                <label class="form-label fw-bold">ความสัมพันธ์</label>
                                <select class="form-select" name="emergency_relation" required>
                                    <option value="บิดา">บิดา</option>
                                    <option value="มารดา">มารดา</option>
                                    <option value="พี่/น้อง">พี่/น้องร่วมบิดามารดา</option>
                                    <option value="ญาติ">ญาติ</option>
                                    <option value="ผู้ปกครองดูแล">ผู้ปกครอง/ดูแล</option>
                                </select>
                            </div>
                            <div class="col-md-12 mb-3">
                                <input type="text" class="form-control" name="emergency_address" placeholder="ที่อยู่ หรือ ที่ทำงาน" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <input type="text" class="form-control" name="emergency_phone" placeholder="โทรศัพท์ติดต่อ" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <input type="text" class="form-control" name="emergency_id_card" placeholder="เลขบัตรประชาชน 13 หลัก" required maxlength="13">
                            </div>
                        </div>
                    </div>

                    <!-- STEP 4: ผู้รับประโยชน์จากสวัสดิการ -->
                    <div class="form-section" id="step-4">
                        <h5 class="section-title">แบบกำหนดนามผู้สิทธิประโยชน์ (ทายาท/ผู้รับประโยชน์)</h5>
                        <div class="alert alert-warning mb-4">
                            <i class="fa-solid fa-triangle-exclamation"></i> แบบฟอร์มสิทธิประโยชน์สวัสดิการช่วยเหลือของบริษัท (เช่น เงินทดแทน กรณีเกิดอุบัติเหตุรุนแรงหรือเสียชีวิตจากการทำงาน)
                        </div>
                        
                        <!-- คนที่ 1 -->
                        <div class="p-3 border rounded mb-3 bg-light">
                            <h6><i class="fa-solid fa-user-plus text-success"></i> ลำดับที่ 1 (ตัวหลัก)</h6>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <input type="text" class="form-control" name="bene1_name" placeholder="ชื่อ-สกุล" required>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <input type="number" class="form-control" name="bene1_age" placeholder="อายุ" required>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <input type="text" class="form-control" name="bene1_relation" placeholder="เกี่ยวข้องเป็น" required>
                                </div>
                                <div class="col-md-12 mb-2">
                                    <input type="text" class="form-control" name="bene1_address" placeholder="ที่อยู่ (บ้านเลขที่ ตำบล อำเภอ จังหวัด)" required>
                                </div>
                            </div>
                        </div>

                        <!-- คนที่ 2 -->
                        <div class="p-3 border rounded mb-3">
                            <h6><i class="fa-solid fa-user-plus text-secondary"></i> ลำดับที่ 2 (สำรอง - ไม่จำเป็นต้องระบุ)</h6>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <input type="text" class="form-control" name="bene2_name" placeholder="ชื่อ-สกุล (เว้นว่างได้)">
                                </div>
                                <div class="col-md-2 mb-2">
                                    <input type="number" class="form-control" name="bene2_age" placeholder="อายุ">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <input type="text" class="form-control" name="bene2_relation" placeholder="เกี่ยวข้องเป็น">
                                </div>
                            </div>
                        </div>
                        
                    </div>

                    <!-- STEP 5: ยืนยัน -->
                    <div class="form-section text-center" id="step-5">
                        <div class="bg-white p-4 rounded mb-4 text-start border shadow-sm">
                            <h5 class="fw-bold text-success mb-3"><i class="fa-solid fa-gavel"></i> สัญญาและกฎระเบียบปฏิบัติ</h5>
                            <p class="mb-2">1. ข้าพเจ้าได้รับทราบระเบียบข้อบังคับของบริษัทอย่างเคร่งครัด หากกระทำการทุจริต, ละทิ้งหน้าที่, ทะเลาะวิวาท, หรือเปิดเผยความลับบริษัท ยินยอมให้บริษัทลงโทษหรือบอกเลิกสัญญาได้ทันที</p>
                            <p class="mb-2">2. ข้าพเจ้ายินยอมให้บริษัทหักเงิน 300 บาท จากเบี้ยเลี้ยง/เงินเดือนเพื่อชำระค่าเครื่องแบบ</p>
                            <p class="mb-2">3. ข้าพเจ้ายินยอมให้ บริษัท ซีพี ออลล์ จัดเก็บ ประมวลผล และใช้ข้อมูลส่วนบุคคลตาม พ.ร.บ.คุ้มครองข้อมูลส่วนบุคคล (PDPA)</p>
                            <p class="mb-0 text-danger fw-bold">ข้าพเจ้าขอยืนยันว่า ข้อมูลที่กรอกในแบบฟอร์มข้างต้นครบถ้วน สมบูรณ์ และเป็นความจริงทุกประการ</p>
                        </div>
                        
                        <div class="form-check d-inline-block text-start mb-4 bg-light p-3 rounded border">
                            <input class="form-check-input border-success" type="checkbox" value="1" id="accept_terms" required style="width: 25px; height: 25px; cursor: pointer;">
                            <label class="form-check-label fw-bold fs-5 text-dark ms-2 mt-1" for="accept_terms" style="cursor: pointer;">
                                ข้าพเจ้ายอมรับเงื่อนไขและขอยืนยันส่งข้อมูลเข้าสู่ระบบ
                            </label>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="d-flex justify-content-between mt-4 pb-2 border-top pt-4">
                        <button type="button" class="btn btn-outline-secondary px-4 d-none fw-bold" id="btnPrev" onclick="changeStep(-1)"><i class="fa-solid fa-angle-left"></i> ย้อนกลับ</button>
                        <div class="ms-auto">
                            <button type="button" class="btn btn-success px-5 fw-bold" id="btnNext" onclick="changeStep(1)">ถัดไป <i class="fa-solid fa-angle-right"></i></button>
                            <button type="submit" class="btn btn-primary px-5 fw-bold d-none" id="btnSubmit" style="background-color: #00823b; border-color: #00823b;">
                                <i class="fa-solid fa-cloud-arrow-up"></i> บันทึกข้อมูลทั้งระบบ
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    let currentStep = 1;
    const totalSteps = 5;
    const titles = [
        "ส่วนที่ 1 : ประวัติส่วนตัว และ ข้อมูลที่พักอาศัย",
        "ส่วนที่ 2 : ประวัติและข้อมูลการศึกษา",
        "ส่วนที่ 3 : รายละเอียดทางครอบครัวและผู้ติดต่อฉุกเฉิน",
        "ส่วนที่ 4 : แบบกำหนดผู้รับสิทธิประโยชน์ (กรมธรรม์)",
        "ส่วนที่ 5 : ยืนยันข้อมูลถูกต้องและยอมรับกฎระเบียบ"
    ];

    function changeStep(n) {
        // Validation step
        if (n === 1) {
            let currentForm = document.getElementById(`step-${currentStep}`);
            let inputs = currentForm.querySelectorAll('input[required], select[required]');
            let valid = true;
            inputs.forEach(input => {
                if (!input.value && input.type !== 'radio') {
                    input.classList.add('is-invalid');
                    valid = false;
                } else if (input.type === 'radio') {
                    let radioGroup = document.getElementsByName(input.name);
                    let isChecked = Array.from(radioGroup).some(radio => radio.checked);
                    if (!isChecked) {
                        currentForm.querySelectorAll(`input[name="${input.name}"]`).forEach(r => r.classList.add('is-invalid'));
                        valid = false;
                    } else {
                        currentForm.querySelectorAll(`input[name="${input.name}"]`).forEach(r => r.classList.remove('is-invalid'));
                    }
                } else {
                    input.classList.remove('is-invalid');
                }
            });
            if (!valid) {
                 window.scrollTo({ top: 0, behavior: 'smooth' });
                 return;
            }
        }

        document.getElementById(`step-${currentStep}`).classList.remove('active');
        document.getElementById(`indicator-${currentStep}`).classList.remove('active');
        if(n === 1) document.getElementById(`indicator-${currentStep}`).classList.add('completed');
        else document.getElementById(`indicator-${currentStep}`).classList.remove('completed');

        currentStep += n;

        document.getElementById(`step-${currentStep}`).classList.add('active');
        document.getElementById(`indicator-${currentStep}`).classList.add('active');
        document.getElementById('step-title').innerText = titles[currentStep-1];
        window.scrollTo({ top: 100, behavior: 'smooth' }); 

        const btnPrev = document.getElementById('btnPrev');
        const btnNext = document.getElementById('btnNext');
        const btnSubmit = document.getElementById('btnSubmit');

        if (currentStep === 1) btnPrev.classList.add('d-none');
        else btnPrev.classList.remove('d-none');

        if (currentStep === totalSteps) {
            btnNext.classList.add('d-none');
            btnSubmit.classList.remove('d-none');
            prepareSubmitData(); 
        } else {
            btnNext.classList.remove('d-none');
            btnSubmit.classList.add('d-none');
        }
    }

    // Pack into JSON payload
    function prepareSubmitData() {
        // Pack data from step 1 & 2
        const form1 = {
            gender: document.querySelector('[name="gender"]').value,
            birth_date: document.querySelector('[name="birth_date"]').value,
            weight: document.querySelector('[name="weight"]').value,
            height: document.querySelector('[name="height"]').value,
            nationality: document.querySelector('[name="nationality"]').value,
            race: document.querySelector('[name="race"]').value,
            religion: document.querySelector('[name="religion"]').value,
            blood_type: document.querySelector('[name="blood_type"]').value,
            shirt_size: document.querySelector('[name="shirt_size"]').value,
            disease: document.querySelector('[name="disease"]').value,
            id_card: document.querySelector('[name="id_card"]').value,
            issued_by_district: document.querySelector('[name="issued_by_district"]').value,
            id_issue_date: document.querySelector('[name="id_issue_date"]').value,
            id_expiry_date: document.querySelector('[name="id_expiry_date"]').value,
            address_home: document.querySelector('[name="address_home"]').value,
            address_home_subdistrict: document.querySelector('[name="address_home_subdistrict"]').value,
            address_home_district: document.querySelector('[name="address_home_district"]').value,
            address_home_province: document.querySelector('[name="address_home_province"]').value,
            address_home_zip: document.querySelector('[name="address_home_zip"]').value,
            address_current: document.querySelector('[name="address_current"]').value,
            address_cur_subdistrict: document.querySelector('[name="address_cur_subdistrict"]').value,
            address_cur_district: document.querySelector('[name="address_cur_district"]').value,
            address_cur_province: document.querySelector('[name="address_cur_province"]').value,
            tel_home: document.querySelector('[name="tel_home"]').value,
            tel_mobile: document.querySelector('[name="tel_mobile"]').value
        };
        document.getElementById('form1_json').value = JSON.stringify(form1);

        const form2 = {
            edu_graduated: document.querySelector('input[name="edu_graduated"]:checked').value,
            school_graduated: document.querySelector('[name="school_graduated"]').value,
            edu_current: document.querySelector('input[name="edu_current"]:checked').value,
            school_current: document.querySelector('[name="school_current"]').value,
            major_current: document.querySelector('[name="major_current"]').value,
            learning_center: document.querySelector('[name="learning_center"]').value,
            worked_before: document.querySelector('[name="worked_before"]').value
        };
        document.getElementById('form2_json').value = JSON.stringify(form2);

        // Pack family and emergency and beneficiary  
        const form3 = {
            father_name: document.querySelector('[name="father_name"]').value,
            father_age: document.querySelector('[name="father_age"]').value,
            father_job: document.querySelector('[name="father_job"]').value,
            father_phone: document.querySelector('[name="father_phone"]').value,
            mother_name: document.querySelector('[name="mother_name"]').value,
            mother_age: document.querySelector('[name="mother_age"]').value,
            mother_job: document.querySelector('[name="mother_job"]').value,
            mother_phone: document.querySelector('[name="mother_phone"]').value,
            sibling_count: document.querySelector('[name="sibling_count"]').value,
            emergency_name: document.querySelector('[name="emergency_name"]').value,
            emergency_relation: document.querySelector('[name="emergency_relation"]').value,
            emergency_address: document.querySelector('[name="emergency_address"]').value,
            emergency_phone: document.querySelector('[name="emergency_phone"]').value,
            emergency_id_card: document.querySelector('[name="emergency_id_card"]').value,
            bene1_name: document.querySelector('[name="bene1_name"]').value,
            bene1_age: document.querySelector('[name="bene1_age"]').value,
            bene1_relation: document.querySelector('[name="bene1_relation"]').value,
            bene1_address: document.querySelector('[name="bene1_address"]').value,
            bene2_name: document.querySelector('[name="bene2_name"]').value,
            bene2_relation: document.querySelector('[name="bene2_relation"]').value
        };
        document.getElementById('form3_json').value = JSON.stringify(form3);
    }
</script>

</body>
</html>
