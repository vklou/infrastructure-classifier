<?php
$host = 'localhost';
$dbname = 'infrastructure_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
} catch(PDOException $e) {
    die("خطأ في الاتصال بقاعدة البيانات");
}

$stmt = $pdo->query("SELECT * FROM reports ORDER BY created_at DESC");
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

$severity_color = [
    'عالية' => 'danger',
    'متوسطة' => 'warning',
    'منخفضة' => 'success',
    'لا يوجد' => 'info'
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سجل التقارير</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .report-card { border-radius: 15px; transition: transform 0.2s; }
        .report-card:hover { transform: translateY(-3px); }
        .thumb { width: 80px; height: 80px; object-fit: cover; border-radius: 10px; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold text-primary">📊 سجل التقارير</h1>
        <a href="index.php" class="btn btn-primary">📸 تحليل جديد</a>
    </div>

    <?php if(empty($reports)): ?>
        <div class="text-center py-5">
            <h3 class="text-muted">لا توجد تقارير بعد</h3>
            <a href="index.php" class="btn btn-primary mt-3">ابدأ التحليل</a>
        </div>
    <?php else: ?>
        <!-- إحصائيات -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card shadow text-center p-3">
                    <h2 class="fw-bold text-primary"><?= count($reports) ?></h2>
                    <p class="text-muted mb-0">إجمالي التقارير</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow text-center p-3">
                    <h2 class="fw-bold text-danger"><?= count(array_filter($reports, fn($r) => $r['severity'] == 'عالية')) ?></h2>
                    <p class="text-muted mb-0">خطورة عالية</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow text-center p-3">
                    <h2 class="fw-bold text-warning"><?= count(array_filter($reports, fn($r) => $r['severity'] == 'متوسطة')) ?></h2>
                    <p class="text-muted mb-0">خطورة متوسطة</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow text-center p-3">
                    <h2 class="fw-bold text-success"><?= count(array_filter($reports, fn($r) => $r['severity'] == 'منخفضة')) ?></h2>
                    <p class="text-muted mb-0">خطورة منخفضة</p>
                </div>
            </div>
        </div>

        <!-- التقارير -->
        <div class="row g-3">
            <?php foreach($reports as $report): ?>
            <div class="col-md-6">
                <div class="card shadow report-card">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3">
                            <?php if(file_exists($report['image_path'])): ?>
                                <img src="<?= $report['image_path'] ?>" class="thumb">
                            <?php else: ?>
                                <div class="thumb bg-light d-flex align-items-center justify-content-center">📷</div>
                            <?php endif; ?>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <h6 class="fw-bold mb-1"><?= $report['defect_type'] ?></h6>
                                    <span class="badge bg-<?= $severity_color[$report['severity']] ?? 'secondary' ?>"><?= $report['severity'] ?></span>
                                </div>
                                <p class="text-muted small mb-1"><?= $report['recommendation'] ?></p>
                                <div class="d-flex justify-content-between">
                                    <small class="text-muted">🎯 <?= $report['confidence'] ?>% ثقة</small>
                                    <small class="text-muted"><?= date('Y/m/d', strtotime($report['created_at'])) ?></small>
                                </div>
                                <?php if($report['location']): ?>
                                    <small class="text-muted">📍 <?= htmlspecialchars($report['location']) ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>