<?php
require_once 'includes/db.php';

$student_id = $_GET['id'] ?? null;
if (!$student_id) {
    die("ไม่พบรหัสนักศึกษา");
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

if (!$student) {
    die("ไม่พบข้อมูลนักศึกษา");
}

// ในการใช้งานจริงควรใช้ mPDF ในการสร้าง PDF ออกมาเป็นเอกสาร
// แต่ในตัวอย่างนี้ เราจะสร้างหน้า HTML สวยๆ แล้วเลียนแบบหน้ากระดาษ A4
// สำหรับให้ผู้ใช้กด Ctrl+P หรือดึงไป Print ได้เลย
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>สัญญา - <?= htmlspecialchars($student['student_code']) ?></title>
    <!-- ใช้ฟอนต์สารบรรณ (Sarabun) ให้ดูเป็นเอกสารทางการ -->
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: #rgb(204,204,204); 
            font-family: 'Sarabun', sans-serif;
            font-size: 16pt; /* ขนาดอักษรมาตรฐานราชการ */
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
        }
        page {
            background: white;
            display: block;
            margin: 2cm auto;
            position: relative;
            box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
            /* ขนาด A4 */
            width: 21cm;
            height: 29.7cm; 
            padding: 2.5cm 2.5cm 2.5cm 3cm; /* บน ขวา ล่าง ซ้าย */
            box-sizing: border-box;
        }
        .header {
            text-align: center;
            font-weight: bold;
            font-size: 20pt;
            margin-bottom: 30px;
        }
        .content {
            line-height: 1.8;
            text-align: justify;
        }
        .signature-block {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            text-align: center;
            width: 45%;
        }
        .dotted-line {
            border-bottom: 1px dotted #000;
            display: inline-block;
            min-width: 150px;
            position: relative;
            top: -4px;
        }
        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background-color: #00823b;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: inherit;
            font-size: 16px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
            z-index: 1000;
        }
        .print-btn:hover { background-color: #006b30; }
        
        @media print {
            body, page {
                margin: 0;
                box-shadow: none;
                background: white;
            }
            .print-btn {
                display: none;
            }
            @page { margin: 0; }
        }
    </style>
</head>
<body>

    <button class="print-btn" onclick="window.print()">🖨️ ปริ้นเอกสารนี้ (Print)</button>

    <page>
        <div class="header">
            สัญญารับทุนการศึกษา "ซีพี ออลล์" (CP All Scholarship)
        </div>
        
        <div class="content">
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;สัญญาฉบับนี้ทำขึ้นเมื่อวันที่ <span class="dotted-line text-center"><?= date('d') ?></span> เดือน <span class="dotted-line text-center"><?= date('F') ?></span> พ.ศ. <span class="dotted-line text-center"><?= date('Y')+543 ?></span>
            ระหว่าง บริษัท ซีพี ออลล์ จำกัด (มหาชน) ต่อไปในสัญญานี้เรียกว่า "ผู้ให้ทุน" ฝ่ายหนึ่ง กับ 
            <br><br>
            ชื่อ-สกุล <b><?= htmlspecialchars($student['prefix_name'] . $student['first_name'] . ' ' . $student['last_name']) ?></b> 
            รหัสนักศึกษา <b><?= htmlspecialchars($student['student_code']) ?></b> 
            เลขประจำตัวประชาชน <b><?= htmlspecialchars($student['id_card']) ?></b> <br>
            คณะ <b><?= htmlspecialchars($student['faculty']) ?></b> 
            สาขาวิชา <b><?= htmlspecialchars($student['major']) ?></b> <br>
            ต่อไปในสัญญานี้เรียกว่า "ผู้รับทุน" อีกฝ่ายหนึ่ง
            <br><br>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;โดยมีผู้ค้ำประกันการรับทุนคือ <b><?= htmlspecialchars($student['parent_name']) ?></b> เลขประจำตัวประชาชน <b><?= htmlspecialchars($student['parent_id_card']) ?></b> เบอร์โทรศัพท์ติดต่อ <b><?= htmlspecialchars($student['phone']) ?></b> ต่อไปในสัญญานี้เรียกว่า "ผู้ค้ำประกัน"
            <br><br>
            <b>ข้อตกลงและเงื่อนไข:</b><br>
            1. ผู้รับทุนต้องรักษาระดับผลการเรียนตามเงื่อนไขที่กำหนดตลอดระยะเวลาที่รับทุน<br>
            2. ผู้รับทุนยินดีปฏิบัติตามกฎระเบียบและข้อบังคับของการรับทุนอย่างเคร่งครัด<br>
            3. หากผู้รับทุนทำผิดเงื่อนไข ผู้รับทุนและผู้ค้ำประกันยินยอมชดใช้เงินทุนคืนเต็มจำนวน
            <br><br><br>
            
            <div class="signature-block">
                <div class="signature-box">
                    ลงชื่อ.........................................................ผู้รับทุน<br>
                    ( <?= htmlspecialchars($student['prefix_name'] . $student['first_name'] . ' ' . $student['last_name']) ?> )<br>
                    วันที่.........../.........../...........
                </div>
                <div class="signature-box">
                    ลงชื่อ.........................................................ผู้ค้ำประกัน<br>
                    ( <?= htmlspecialchars($student['parent_name']) ?> )<br>
                    วันที่.........../.........../...........
                </div>
            </div>
        </div>
    </page>

    <?php 
    // อัปเดตสถานะเป็น printed เมื่อมีการเปิดหน้านี้ (ใช้เบื้องต้น)
    // ในระบบจริงควรมีปุ่ม "ยืนยันการปริ้น" เพื่อเปลี่ยนสถานะชัวร์ๆ
    $updateStmt = $pdo->prepare("UPDATE contracts SET status = 'printed', printed_at = NOW() WHERE student_id = ? AND status = 'pending'");
    $updateStmt->execute([$student_id]);
    ?>

</body>
</html>
