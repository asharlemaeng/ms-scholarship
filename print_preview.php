<?php
session_start();
require_once 'includes/db.php';

// สามารถรับ id ผ่าน GET ได้ (ถ้าแอดมินเป็นคนเปิด) หรือถ้าเป็นนักศึกษาก็ดึง id ตัวเอง
$student_id = $_GET['id'] ?? $_SESSION['student_id'] ?? null;

if (!$student_id) {
    die("ไม่พบข้อมูลนักศึกษาสำหรับการพิมพ์");
}

// โหลดฐานข้อมูลหลัก
$stmt = $pdo->prepare("SELECT s.*, c.status, c.form1_data, c.form2_data, c.form3_data 
                        FROM students s 
                        JOIN contracts c ON s.id = c.student_id 
                        WHERE s.id = ?");
$stmt->execute([$student_id]);
$record = $stmt->fetch();

if (!$record) {
    die("ไม่พบข้อมูลเอกสาร");
}

// แปลง JSON ให้เป็น Array
$f1 = json_decode($record['form1_data'], true) ?? [];
$f2 = json_decode($record['form2_data'], true) ?? [];
$f3 = json_decode($record['form3_data'], true) ?? [];

// Helper ฟังก์ชันป้องกันตัวแปรว่าง
function val($arr, $key) {
    return isset($arr[$key]) ? htmlspecialchars($arr[$key]) : '..........';
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Preview สัญญา - <?= htmlspecialchars($record['student_code']) ?></title>
    <!-- ใช้ฟอนต์สารบรรณ (Sarabun) เพื่อความเป็นทางการของเอกสารไทย -->
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #555;
            font-family: 'Sarabun', sans-serif;
            font-size: 15pt;
            margin: 0;
            padding: 20px 0;
            display: flex;
            justify-content: center;
            flex-direction: column;
            align-items: center;
        }
        page {
            background: white;
            display: block;
            margin: 0 auto 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
            /* ขนาด A4 แบบมาตรฐาน */
            width: 210mm;
            height: 297mm;  
            padding: 2.5cm 2.5cm 2.5cm 3cm; /* หน้ากระดาษมีระยะเว้น ซ้าย-ขวา-บน-ล่าง */
            box-sizing: border-box;
            position: relative;
        }
        .header-main { text-align: center; font-weight: bold; font-size: 18pt; margin-bottom: 20px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .content { line-height: 1.8; text-align: justify; }
        .indent { padding-left: 50px; }
        
        .val-disp { border-bottom: 1px dotted #000; min-width: 50px; display: inline-block; text-align: center; color: #000; font-weight: normal; }
        .val-fill { border-bottom: 1px dotted #000; display: inline-block; text-align: center; padding: 0 10px; color: #000; }
        
        .signature-block { width: 100%; display: flex; justify-content: flex-end; margin-top: 50px; }
        .signature-box { text-align: center; min-width: 250px; }
        .sig-line { margin: 15px 0; border-bottom: 1px dotted #000; height: 1px; }
        
        /* แถบเครื่องมือปุ่มสั่งปริ้น */
        .toolbar {
            position: fixed; top: 20px; right: 20px;
            background: rgba(255, 255, 255, 0.9);
            padding: 15px; border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            z-index: 1000;
        }
        .btn-print {
            background-color: #006b30; color: white; border: none;
            padding: 10px 20px; font-size: 16px; font-family: inherit;
            border-radius: 4px; cursor: pointer; font-weight: bold;
        }
        .btn-print:hover { background-color: #004d22; }
        .btn-back { display: block; text-align: center; margin-top: 10px; color: #333; text-decoration: none; font-size: 14px; }

        @media print {
            body { background: white; margin: 0; padding: 0; }
            page { margin: 0; padding: 2cm 2.5cm; box-shadow: none; page-break-after: always; /* ตัดหน้าทุกครั้งที่จบ 1 page */ }
            .toolbar { display: none !important; }
        }
    </style>
</head>
<body>

    <!-- Toolbar สำหรับสั่งปริ้น -->
    <div class="toolbar">
        <button class="btn-print" onclick="window.print()">🖨️ สั่งพิมพ์เอกสารทั้งหมด</button>
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
            <a href="index.php" class="btn-back">⬅ กลับหน้าจัดการสัญญา</a>
        <?php else: ?>
            <a href="student_dashboard.php" class="btn-back">⬅ กลับหน้าแรกนักศึกษา</a>
        <?php endif; ?>
    </div>

    <!-- หน้าที่ 1 : คำร้องขอรับการสนับสนุน -->
    <page>
        <div class="text-right">KSLORM 1117_23 คำร้องขอรับการสนับสนุน v.24</div>
        <div class="header-main mt-5" style="margin-top: 50px;">
            คำร้องขอรับการสนับสนุนการฝึกเตรียมเข้าทำงาน
        </div>
        
        <div class="content mt-4">
            <div class="text-right">
                ทำที่ <span class="val-fill"><?= val($f1, 'write_location') ?></span><br>
                วันที่ <span class="val-fill"><?= date('d') ?></span> เดือน <span class="val-fill"><?= date('m') ?></span> พ.ศ. <span class="val-fill"><?= date('Y')+543 ?></span>
            </div>
            
            <div class="mt-4 indent">
                ข้าพเจ้า <span class="val-fill" style="width: 300px;"><?= htmlspecialchars($record['prefix_name'].$record['first_name'].' '.$record['last_name']) ?></span> 
                อายุ <span class="val-fill" style="width: 50px;"><?= val($f1, 'age') ?></span> ปี<br>
                บัตรประจำตัวประชาชนเลขที่ <span class="val-fill" style="width: 250px;"><?= val($f1, 'id_card') ?></span> 
                ออกโดย <span class="val-fill" style="width: 150px;"><?= val($f1, 'issued_by') ?></span> 
                วันหมดอายุ <span class="val-fill" style="width: 150px;"><?= val($f1, 'id_expiry') ?></span>
                <br>
                อยู่บ้านเลขที่ <span class="val-fill"><?= val($f1, 'address_no') ?></span> หมูที่ <span class="val-fill"><?= val($f1, 'address_moo') ?></span> 
                ตรอก/ซอย <span class="val-fill"><?= val($f1, 'address_soi') ?></span> ถนน <span class="val-fill"><?= val($f1, 'address_road') ?></span> 
                <br>
                ตำบล/แขวง <span class="val-fill"><?= val($f1, 'address_subdistrict') ?></span> อำเภอ/เขต <span class="val-fill"><?= val($f1, 'address_district') ?></span> 
                จังหวัด <span class="val-fill"><?= val($f1, 'address_province') ?></span> รหัสไปรษณีย์ <span class="val-fill"><?= val($f1, 'address_zipcode') ?></span> 
                โทรศัพท์มือถือ <span class="val-fill"><?= val($f1, 'phone') ?></span>
                <br>กำลังศึกษาอยู่ที่สถานศึกษา <span class="val-fill" style="width: 300px;"><?= val($f1, 'school_name') ?></span>
                ระดับ <span class="val-fill" style="width: 150px;"><?= val($f1, 'edu_level') ?></span>
                คณะ <span class="val-fill" style="width: 150px;"><?= val($f1, 'faculty') ?></span> สาขา <span class="val-fill" style="width: 150px;"><?= val($f1, 'major') ?></span>
            </div>
            
            <div class="mt-4 indent">
                บิดา/มารดา/ผู้ปกครอง อายุไม่ต่ำกว่า 20 ปีบริบูรณ์ (“ผู้เสนอขอรับการสนับสนุน”) ของข้าพเจ้า ชื่อ <span class="val-fill" style="width: 300px;"><?= val($f2, 'parent_name') ?></span> 
                ขอรับการสนับสนุนการฝึกเตรียมเข้าทำงาน จากบริษัท ซีพี ออลล์ จำกัด (มหาชน) และบริษัทในกลุ่ม (“บริษัทฯ”) ให้แก่ข้าพเจ้า
            </div>
            
            <div class="mt-4 indent">
                โดยคำร้องฉบับนี้ ข้าพเจ้าขอให้ความยินยอมและรับรองว่าจะดูแลให้ผู้ขอรับการสนับสนุนปฏิบัติตามหลักเกณฑ์ 
                เงื่อนไขการขอรับการสนับสนุนอย่างเคร่งครัด โดยให้ ผู้ขอรับการสนับสนุน ตั้งใจฝึกเตรียมเข้าทำงาน และปฏิบัติตามกฎ 
                ระเบียบของสถานประกอบการอย่างเคร่งครัดทุกประการ
            </div>
        </div>
        
        <div class="signature-block">
            <div class="signature-box">
                ลงชื่อ<div class="sig-line"></div>ผู้ขอรับการฝึกเตรียมเข้าทำงาน<br>
                ( <span class="val-fill" style="min-width: 180px;"><?= htmlspecialchars($record['prefix_name'].$record['first_name'].' '.$record['last_name']) ?></span> )
            </div>
        </div>
    </page>

    <!-- หน้าที่ 2 : สัญญาการฝึกงานและผู้ให้ความยินยอม -->
    <page>
        <div class="text-right">เอกสารสัญญาการปฏิบัติงาน V.66.1</div>
        <div class="header-main mt-5" style="margin-top: 50px;">
            สัญญาการฝึกเตรียมเข้าทำงาน
        </div>
        
        <div class="content mt-3">
            <div class="indent">
                ทำขึ้นระหว่าง บริษัท ซีพี ออลล์ จำกัด (มหาชน) ต่อไปในสัญญานี้เรียกว่า "ผู้อำนวยการฝึก" ฝ่ายหนึ่ง 
                กับ <span class="val-fill" style="width: 250px;"><?= htmlspecialchars($record['prefix_name'].$record['first_name'].' '.$record['last_name']) ?></span>
                อายุ <span class="val-fill" style="width: 40px;"><?= val($f1, 'age') ?></span> ปี 
                บัตรประจำตัวประชาชน <span class="val-fill"><?= val($f1, 'id_card') ?></span> ต่อไปเรียกว่า "ผู้รับการฝึก" อีกฝ่ายหนึ่ง
            </div>

            <div class="indent mt-3">
                <b>ข้อ 1.</b> ผู้ดำเนินการฝึก ตกลงรับผู้รับการฝึกเข้าฝึกปฏิบัติงานในสาขาอาชีพ ภาคบริการ
                <br><b>ข้อ 2.</b> ผู้รับการฝึก จะต้องปฏิบัติตามข้อบังคับ ระเบียบในการฝึก ตามที่สถานประกอบการ หรือผู้ดำเนินการฝึกกำหนดอย่างเคร่งครัด
                <br><b>ข้อ 3.</b> ผู้ดำเนินการฝึกจะต้องจัดวันหยุดประจำสัปดาห์ ไม่น้อยกว่า 1 วันต่อสัปดาห์ และให้ลาตามเหตุสุดวิสัยได้
                <br><b>ข้อ 4.</b> หากผู้รับการฝึกกระทำผิดร้ายแรง หรือผู้ดำเนินการฝึกเล็งเห็นว่าไม่เหมาะสม มีสิทธิ์ยกเลิกสัญญานี้ได้ทันที
            </div>

            <div class="indent mt-4">
                <b>หนังสือให้ความยินยอม (กรณีผู้ฝึกเป็นเยาวชนอายุต่ำกว่า 20 ปี):</b><br>
                ข้าพเจ้า <span class="val-fill" style="width: 250px;"><?= val($f2, 'parent_name') ?></span> 
                อายุ <span class="val-fill" style="width: 50px;"><?= val($f2, 'parent_age') ?></span> ปี 
                บัตรประจำตัวประชาชน <span class="val-fill" style="width: 180px;"><?= val($f2, 'parent_id_card') ?></span><br>
                มีความเกี่ยวข้องเป็น <span class="val-fill" style="width: 150px;"><?= val($f2, 'parent_relation') ?></span> ของผู้รับการฝึก 
                เบอร์โทรศัพท์ติดต่อ <span class="val-fill" style="width: 150px;"><?= val($f2, 'parent_phone') ?></span><br>
                ได้รับทราบระเบียบและเงื่อนไขการเข้าฝึกปฏิบัติงานนี้โดยตลอด ยินยอมอนุญาตให้ 
                <span class="val-fill"><?= htmlspecialchars($record['first_name'].' '.$record['last_name']) ?></span> 
                เข้าดำเนินการฝึกงานตามรายละเอียดในสัญญาทุกประการ
            </div>
            
            <!-- ส่วนลายเซ็นเรียงกัน 3 คน -->
            <div style="display: flex; justify-content: space-between; margin-top: 80px;">
                <div class="signature-box" style="min-width: 30%;">
                    ลงชื่อ<div class="sig-line"></div>ผู้ดำเนินการฝึก / บริษัทฯ
                </div>
                <div class="signature-box" style="min-width: 30%;">
                    ลงชื่อ<div class="sig-line"></div>ผู้รับการฝึก<br>
                    ( <span class="val-fill"><?= htmlspecialchars($record['prefix_name'].$record['first_name'].' '.$record['last_name']) ?></span> )
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; margin-top: 50px;">
                <div class="signature-box" style="min-width: 40%;">
                    ลงชื่อ<div class="sig-line"></div>บิดา/มารดา/ผู้ให้ความยินยอม<br>
                    ( <span class="val-fill"><?= val($f2, 'parent_name') ?></span> )
                </div>
            </div>

        </div>
    </page>

    <!-- หน้าที่ 3 : หนังสือมอบอำนาจสิทธิประโยชน์ & ข้อมูลทางชีวภาพเพิ่มเติม -->
    <page>
        <div class="text-right">HRED. 001</div>
        <div class="header-main mt-5" style="margin-top: 50px; text-decoration: underline;">
            แบบฟอร์มเรื่อง แบบกำหนดนามผู้รับสิทธิประโยชน์ (ทายาท)
        </div>
        
        <div class="content mt-4">
            <div class="indent">
                ข้อมูลทางชีวภาพเพิ่มเติม (ทางการแพทย์/สวัสดิการ):<br>
                หมู่โลหิต: <span class="val-fill"><?= val($f3, 'blood') ?></span> 
                ส่วนสูง: <span class="val-fill"><?= val($f3, 'height') ?> ซม.</span> 
                น้ำหนัก: <span class="val-fill"><?= val($f3, 'weight') ?> กก.</span>
                ขนาดเสื้อ: <span class="val-fill"><?= val($f3, 'shirt_size') ?></span>
                จำนวนพี่น้องรวมผู้ฝึก: <span class="val-fill"><?= val($f3, 'sibling_count') ?> คน</span>
            </div>
            
            <div class="indent mt-4">
                ข้าพเจ้า <span class="val-fill" style="width: 250px;"><?= htmlspecialchars($record['prefix_name'].$record['first_name'].' '.$record['last_name']) ?></span> 
                เลขบัตรประจำตัวประชาชน <span class="val-fill"><?= val($f1, 'id_card') ?></span><br>
                มีความประสงค์ กำหนดสิทธิประโยชน์สวัสดิการช่วยเหลือของบริษัท (เช่น อุบัติเหตุรุนแรง หรือกรณีฉุกเฉินต่างๆ) 
                ให้แก่ผู้รับสิทธิประโยชน์แทน ดังรายละเอียดต่อไปนี้:
            </div>

            <!-- กล่องรายชื่อผู้รับประโยชน์ -->
            <div style="margin: 20px 40px; border: 1px solid #333; padding: 20px;">
                <b>ชื่อ - สกุล ผู้รับผลประโยชน์:</b> <span class="val-fill" style="width: 300px;"><?= val($f3, 'bnf_name') ?></span><br><br>
                <b>อายุ:</b> <span class="val-fill" style="width: 50px;"><?= val($f3, 'bnf_age') ?></span> ปี 
                &nbsp; <b>มีความเกี่ยวข้องผูกพันเป็น:</b> <span class="val-fill" style="width: 150px;"><?= val($f3, 'bnf_rel') ?></span><br><br>
                <b>ที่อยู่ติดต่อ:</b> <span class="val-fill" style="width: 400px;"><?= val($f3, 'bnf_address') ?></span>
            </div>
            
            <div class="indent mt-4">
                กรณีมีการเปลี่ยนแปลงหรือแก้ไขผู้รับผลประโยชน์ ให้ถือว่าบันทึกการแก้ไขฉบับหลังสุดมีผลบังคับใช้เป็นสำคัญ<br>
                หากมีความจำเป็นต้องจ่ายเงินสิทธิสวัสดิการ และไม่สามารถติดต่อผู้รับประโยชน์ภายใน 1 ปีนับแต่วันที่บริษัทมีหนังสือแจ้งให้สิทธิ
                จะถือว่าตกเป็นของทายาทโดยธรรมตามกฎหมาย
            </div>

            <div style="display: flex; justify-content: flex-end; margin-top: 100px;">
                <div class="signature-box" style="min-width: 40%;">
                    ลงชื่อ<div class="sig-line"></div>ผู้ให้สิทธิ์ (นักศึกษาผู้รับมอบ)<br>
                    ( <span class="val-fill"><?= htmlspecialchars($record['prefix_name'].$record['first_name'].' '.$record['last_name']) ?></span> )<br>
                    วันที่ <span class="val-fill"><?= date('d/m') ?>/<?= date('Y')+543 ?></span>
                </div>
            </div>

        </div>
    </page>

</body>
</html>
