<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام كشف عيوب البنية التحتية</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .upload-area {
            border: 3px dashed #0d6efd;
            border-radius: 20px;
            padding: 60px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: white;
        }
        .upload-area:hover { background: #e8f0fe; }
        .upload-icon { font-size: 60px; }
        .spinner {
            width: 80px;
            height: 80px;
            border: 8px solid #e9ecef;
            border-top: 8px solid #0d6efd;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>
<div class="container py-5" id="mainContent">
    <div class="text-center mb-5">
        <h1 class="fw-bold text-primary">🏗️ نظام كشف عيوب البنية التحتية</h1>
        <p class="text-muted">ارفع صورة لأي منشأة وسيقوم الذكاء الاصطناعي بتحليلها</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-body p-4">
                    <form action="analyze.php" method="POST" enctype="multipart/form-data" onsubmit="showLoading()">
                        <div class="upload-area" onclick="document.getElementById('imageInput').click()">
                            <div class="upload-icon">📸</div>
                            <h4 class="mt-3">اضغط لرفع صورة</h4>
                            <p class="text-muted">PNG, JPG, JPEG مدعومة</p>
                            <input type="file" id="imageInput" name="image" accept="image/*" hidden onchange="previewImage(this)">
                        </div>

                        <div id="preview" class="mt-3 text-center d-none">
                            <img id="previewImg" src="" class="img-fluid rounded" style="max-height:300px">
                        </div>

                        <div class="mt-3">
                            <label class="form-label fw-bold">الموقع (اختياري)</label>
                            <input type="text" name="location" class="form-control" placeholder="مثال: طريق الملك فهد، جدة">
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mt-4 py-3 fs-5">
                            🔍 تحليل الصورة
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- صفحة التحميل -->
<div id="loadingScreen" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:#f0f2f5; z-index:9999; align-items:center; justify-content:center;">
    <div style="background:white; border-radius:20px; padding:50px; text-align:center; box-shadow:0 10px 40px rgba(0,0,0,0.1);">
        <div class="spinner"></div>
        <h3 class="fw-bold text-primary">🔍 جاري تحليل الصورة...</h3>
        <p class="text-muted mt-2">الذكاء الاصطناعي يفحص الصورة، يرجى الانتظار</p>
        <div class="progress mt-3" style="height:8px; border-radius:10px;">
            <div class="progress-bar progress-bar-striped progress-bar-animated w-100"></div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('preview').classList.remove('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function showLoading() {
    const loading = document.getElementById('loadingScreen');
    loading.style.display = 'flex';
}
</script>
</body>
</html>