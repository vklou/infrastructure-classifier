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

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['image'])) {
    header('Location: index.php');
    exit;
}

$upload_dir = 'C:/xampp/htdocs/infrastructure-classifier/uploads/';
if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

$ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
$filename = uniqid() . '.' . $ext;
$filepath = $upload_dir . $filename;
$filepath_web = 'uploads/' . $filename;
move_uploaded_file($_FILES['image']['tmp_name'], $filepath);

// نتيجة وهمية للتجربة
$defects = [
    ['defect_type' => 'حفرة', 'severity' => 'عالية', 'confidence' => 92, 'recommendation' => 'يجب إصلاح الحفرة فوراً بالأسفلت وتسوية السطح', 'description' => 'حفرة كبيرة في منتصف الطريق تشكل خطراً على المركبات'],
    ['defect_type' => 'تشقق', 'severity' => 'متوسطة', 'confidence' => 85, 'recommendation' => 'معالجة التشققات بمواد الحشو ومنع توسعها', 'description' => 'تشققات متعددة في سطح الطريق تحتاج معالجة عاجلة'],
    ['defect_type' => 'رصيف تالف', 'severity' => 'منخفضة', 'confidence' => 78, 'recommendation' => 'إعادة تبليط الرصيف وتسوية الأجزاء المكسورة', 'description' => 'تلف في بلاط الرصيف يحتاج صيانة دورية'],
    ['defect_type' => 'سليم', 'severity' => 'لا يوجد', 'confidence' => 95, 'recommendation' => 'لا يوجد إجراء مطلوب', 'description' => 'البنية التحتية في حالة جيدة'],
];

$analysis = $defects[array_rand($defects)];

$stmt = $pdo->prepare("INSERT INTO reports (image_path, defect_type, severity, confidence, recommendation, location) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->execute([
    $filepath_web,
    $analysis['defect_type'],
    $analysis['severity'],
    $analysis['confidence'],
    $analysis['recommendation'],
    $_POST['location'] ?? ''
]);

$report_id = $pdo->lastInsertId();

session_start();
$_SESSION['analysis'] = $analysis;
$_SESSION['image_path'] = $filepath_web;
$_SESSION['location'] = $_POST['location'] ?? '';
$_SESSION['report_id'] = $report_id;

header('Location: result.php');
exit;