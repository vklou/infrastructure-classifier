<?php
session_start();

if (!isset($_SESSION['analysis'])) {
    header('Location: index.php');
    exit;
}

$analysis = $_SESSION['analysis'];
$image_path = $_SESSION['image_path'];
$location = $_SESSION['location'];
$report_id = $_SESSION['report_id'];

$severity_color = [
    'عالية' => 'danger',
    'متوسطة' => 'warning',
    'منخفضة' => 'success',
    'لا يوجد' => 'info'
];

$color = $severity_color[$analysis['severity']] ?? 'secondary';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نتيجة التحليل</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .result-card { border-radius: 20px; }
        .confidence-bar { height: 25px; border-radius: 10px; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="text-center mb-4">
        <h1 class="fw-bold text-primary">🔍 نتيجة التحليل</h1>
        <p class="text-muted">تقرير رقم #<?= $report_id ?></p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">

            <!-- الصورة -->
            <div class="card shadow result-card mb-4">
                <div class="card-body text-center p-3">
                    <img src="<?= $image_path ?>" class="img-fluid rounded" style="max-height:350px">
                    <?php if($location): ?>
                        <p class="mt-2 text-muted">📍 <?= htmlspecialchars($location) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- النتيجة -->
            <div class="card shadow result-card mb-4">
                <div class="card-body p-4">
                    <div class="row text-center mb-4">
                        <div class="col-6">
                            <h6 class="text-muted">نوع العيب</h6>
                            <h4 class="fw-bold text-primary"><?= $analysis['defect_type'] ?></h4>
                        </div>
                        <div class="col-6">
                            <h6 class="text-muted">درجة الخطورة</h6>
                            <span class="badge bg-<?= $color ?> fs-5 px-3 py-2"><?= $analysis['severity'] ?></span>
                        </div>
                    </div>

                    <!-- نسبة الثقة -->
                    <h6 class="text-muted mb-2">نسبة الثقة: <?= $analysis['confidence'] ?>%</h6>
                    <div class="progress confidence-bar mb-4">
                        <div class="progress-bar bg-<?= $color ?>" style="width: <?= $analysis['confidence'] ?>%"></div>
                    </div>

                    <!-- الوصف -->
                    <div class="alert alert-light">
                        <h6 class="fw-bold">📋 الوصف:</h6>
                        <p class="mb-0"><?= $analysis['description'] ?></p>
                    </div>

                    <!-- التوصية -->
                    <div class="alert alert-primary">
                        <h6 class="fw-bold">🔧 التوصية:</h6>
                        <p class="mb-0"><?= $analysis['recommendation'] ?></p>
                    </div>
                </div>
            </div>

            <!-- الأزرار -->
            <div class="row g-3">
                <div class="col-6">
                    <a href="index.php" class="btn btn-outline-primary w-100 py-3">
                        📸 تحليل صورة جديدة
                    </a>
                </div>
                <div class="col-6">
                    <a href="history.php" class="btn btn-primary w-100 py-3">
                        📊 سجل التقارير
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>