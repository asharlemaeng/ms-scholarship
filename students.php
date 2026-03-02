<?php 
require_once 'includes/db.php';

// ดึงข้อมูลนักศึกษาและสถานะสัญญา
$sql = "SELECT s.*, c.status, c.id as contract_id, c.form1_data, c.form2_data 
        FROM students s 
        LEFT JOIN contracts c ON s.id = c.student_id
        ORDER BY s.student_code ASC";
$stmt = $pdo->query($sql);
$students = $stmt->fetchAll();

require_once 'includes/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">จัดการสัญญา (Manage Contracts)</h2>
        <p class="text-muted mb-0">รายชื่อนักศึกษาสำหรับการปริ้นสัญญาและอัปโหลดสแกน</p>
    </div>
    <div>
        <div class="input-group">
            <input type="text" class="form-control" placeholder="ค้นหารหัสนักศึกษา, ชื่อ...">
            <button class="btn btn-outline-secondary bg-white" type="button"><i class="fa-solid fa-search"></i></button>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">รหัสนักศึกษา</th>
                        <th>ชื่อ - สกุล</th>
                        <th>คณะ / สาขา</th>
                        <th>ผู้ปกครอง</th>
                        <th>สถานะสัญญา</th>
                        <th class="text-center pr-4">จัดการ (Action)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($students as $student): ?>
                        <?php 
                            $f1 = json_decode($student['form1_data'] ?? '', true) ?? [];
                            $f2 = json_decode($student['form2_data'] ?? '', true) ?? [];
                            $faculty = $f1['faculty'] ?? '-';
                            $major = $f1['major'] ?? '-';
                            $parent_name = $f2['parent_name'] ?? '-';

                            // กำหนดสีและข้อความของ Badge ตามสถานะ
                            $statusText = 'รอสร้างสัญญา';
                            $badgeClass = 'bg-secondary';
                            
                            if($student['status'] == 'pending') {
                                $statusText = 'รอปริ้น (Pending)';
                                $badgeClass = 'bg-warning text-dark';
                            } elseif($student['status'] == 'printed') {
                                $statusText = 'รอสแกน (Printed)';
                                $badgeClass = 'bg-primary';
                            } elseif($student['status'] == 'uploaded') {
                                $statusText = 'รอตรวจสอบ (Uploaded)';
                                $badgeClass = 'bg-info text-dark';
                            } elseif($student['status'] == 'verified') {
                                $statusText = 'สมบูรณ์ (Verified)';
                                $badgeClass = 'bg-success';
                            } elseif($student['status'] == 'rejected') {
                                $statusText = 'ต้องแก้ไข (Rejected)';
                                $badgeClass = 'bg-danger';
                            }
                        ?>
                    <tr>
                        <td class="ps-4 fw-bold text-primary"><?= htmlspecialchars($student['student_code']) ?></td>
                        <td><?= htmlspecialchars($student['prefix_name'] . $student['first_name'] . ' ' . $student['last_name']) ?></td>
                        <td>
                            <div class="small fw-bold"><?= htmlspecialchars($faculty) ?></div>
                            <div class="small text-muted"><?= htmlspecialchars($major) ?></div>
                        </td>
                        <td><?= htmlspecialchars($parent_name) ?></td>
                        <td>
                            <span class="badge status-badge <?= $badgeClass ?>"><?= $statusText ?></span>
                        </td>
                        <td class="text-center pe-4">
                            <!-- ปุ่มปริ้นสัญญา: เปิดในหน้าใหม่ -->
                            <a href="print_preview.php?id=<?= $student['id'] ?>" target="_blank" class="btn btn-sm btn-outline-primary" title="ปริ้นสัญญา">
                                <i class="fa-solid fa-print"></i>
                            </a>
                            
                            <!-- ปุ่มอัปโหลดไฟล์สแกน -->
                            <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#uploadModal<?= $student['id'] ?>" title="อัปโหลดสแกน">
                                <i class="fa-solid fa-file-arrow-up"></i>
                            </button>

                            <!-- Modal สำหรับอัปโหลด -->
                            <div class="modal fade text-start" id="uploadModal<?= $student['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">อัปโหลดสัญญาสแกน - <?= htmlspecialchars($student['student_code']) ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="upload_scan.php" method="POST" enctype="multipart/form-data">
                                                <input type="hidden" name="contract_id" value="<?= $student['contract_id'] ?>">
                                                <div class="mb-3">
                                                    <label for="scanFile" class="form-label">เลือกไฟล์สัญญา (PDF หรือ JPG/PNG)</label>
                                                    <input class="form-control" type="file" id="scanFile" name="scanFile" accept=".pdf,.jpg,.jpeg,.png" required>
                                                </div>
                                                <button type="submit" class="btn btn-success w-100"><i class="fa-solid fa-cloud-arrow-up"></i> บันทึกไฟล์อัปโหลด</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
