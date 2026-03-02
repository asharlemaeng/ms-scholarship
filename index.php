<?php 
require_once 'includes/db.php';

// ดึงสถิติ
$stmt = $pdo->query("SELECT status, COUNT(*) as count FROM contracts GROUP BY status");
$stats = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$total_students = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$pending = $stats['pending'] ?? 0;
$scanned = $stats['uploaded'] ?? 0;
$verified = $stats['verified'] ?? 0;

require_once 'includes/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">แดชบอร์ดภาพรวม (Dashboard)</h2>
    <button class="btn btn-primary"><i class="fa-solid fa-file-excel"></i> ส่งออกรายงาน Excel</button>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-white border-start border-primary border-5">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted fw-bold mb-1">นักศึกษาทั้งหมด</h6>
                        <h3 class="mb-0 fw-bold"><?= number_format($total_students) ?> <small class="text-muted fs-6">คน</small></h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                        <i class="fa-solid fa-users text-primary fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-white border-start border-warning border-5">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted fw-bold mb-1">รอปริ้นสัญญา (Pending)</h6>
                        <h3 class="mb-0 fw-bold"><?= number_format($pending) ?> <small class="text-muted fs-6">ฉบับ</small></h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                        <i class="fa-solid fa-print text-warning fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-white border-start border-info border-5">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted fw-bold mb-1">รอตรวจสอบ (Uploaded)</h6>
                        <h3 class="mb-0 fw-bold"><?= number_format($scanned) ?> <small class="text-muted fs-6">ฉบับ</small></h3>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded-circle">
                        <i class="fa-solid fa-file-arrow-up text-info fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-white border-start border-success border-5">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted fw-bold mb-1">ตรวจสอบแล้ว (Verified)</h6>
                        <h3 class="mb-0 fw-bold"><?= number_format($verified) ?> <small class="text-muted fs-6">ฉบับ</small></h3>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                        <i class="fa-solid fa-check-circle text-success fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="fa-solid fa-clock-rotate-left text-primary"></i> รายการอัปโหลดล่าสุด</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>รหัสนักศึกษา</th>
                                <th>ชื่อ - สกุล</th>
                                <th>วันที่อัปโหลด</th>
                                <th>สถานะ</th>
                                <th>จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">ยังไม่มีข้อมูลสัญญาที่ถูกอัปโหลดล่าสุด</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="fa-solid fa-chart-pie text-primary"></i> สัดส่วนสถานะสัญญา</h5>
            </div>
            <div class="card-body d-flex justify-content-center align-items-center">
                <canvas id="statusChart" width="250" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('statusChart').getContext('2d');
    const statusChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['ยังไม่ปริ้น', 'ปริ้นแล้วรออัปโหลด', 'รอตรวจสอบ', 'เสร็จสมบูรณ์'],
            datasets: [{
                data: [
                    <?= $pending ?>, 
                    <?= $stats['printed'] ?? 0 ?>, 
                    <?= $scanned ?>, 
                    <?= $verified ?>
                ],
                backgroundColor: ['#ffc107', '#6c757d', '#0dcaf0', '#198754'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>

<?php require_once 'includes/footer.php'; ?>
