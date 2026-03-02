<?php
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['scanFile']) && isset($_POST['contract_id'])) {
    
    $contract_id = $_POST['contract_id'];
    
    // ตั้งค่าโฟลเดอร์สำหรับเก็บไฟล์สแกน
    $upload_dir = 'uploads/scans/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file = $_FILES['scanFile'];
    $file_name = $file['name'];
    $file_tmp = $file['tmp_name'];
    $file_size = $file['size'];
    $file_error = $file['error'];

    // ตรวจสอบชนิดไฟล์
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed_ext = ['pdf', 'jpg', 'jpeg', 'png'];

    if (in_array($file_ext, $allowed_ext)) {
        if ($file_error === 0) {
            if ($file_size < 10000000) { // จำกัดขนาดไฟล์ไม่เกิน 10MB
                
                // สร้างชื่อไฟล์ใหม่เพื่อป้องกันไฟล์ซ้ำ
                $new_file_name = "contract_" . $contract_id . "_" . time() . "." . $file_ext;
                $file_destination = $upload_dir . $new_file_name;

                if (move_uploaded_file($file_tmp, $file_destination)) {
                    // อัปเดตฐานข้อมูล
                    $sql = "UPDATE contracts 
                            SET scanned_file = ?, status = 'uploaded', uploaded_at = NOW() 
                            WHERE id = ?";
                    $stmt = $pdo->prepare($sql);
                    
                    if ($stmt->execute([$file_destination, $contract_id])) {
                        // อัปโหลดและอัปเดตข้อมูลสำเร็จ
                        echo "<script>
                                alert('อัปโหลดไฟล์สแกนสัญญาสำเร็จ!');
                                window.location.href = 'students.php';
                              </script>";
                        exit();
                    } else {
                        echo "เกิดข้อผิดพลาดในการอัปเดตฐานข้อมูล";
                    }
                } else {
                    echo "เกิดข้อผิดพลาดในการอัปโหลดไฟล์";
                }
            } else {
                echo "ไฟล์มีขนาดใหญ่เกินไป (จำกัดไม่เกิน 10MB)";
            }
        } else {
            echo "เกิดข้อผิดพลาดในการรับไฟล์";
        }
    } else {
        echo "รองรับเฉพาะไฟล์ PDF, JPG, JPEG, PNG เท่านั้น";
    }
} else {
    header("Location: students.php");
    exit();
}
?>
