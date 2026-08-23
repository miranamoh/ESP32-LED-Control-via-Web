<?php
// control.php
// صفحة تحكم بسيطة تكتب 1 أو 0 في status.txt
// الملف اللي يقرأ منه الـ ESP32

$statusFile = __DIR__ . '/status.txt';

// لما يضغط المستخدم على زر، نحدث الملف
if (isset($_GET['action'])) {
    if ($_GET['action'] === 'on') {
        file_put_contents($statusFile, "1");
    } elseif ($_GET['action'] === 'off') {
        file_put_contents($statusFile, "0");
    }
    // إعادة توجيه لنفس الصفحة بعد الضغط (عشان ما يتكرر الطلب لو عمل رفرش)
    header("Location: control.php");
    exit;
}

// قراءة الحالة الحالية لعرضها
$currentStatus = file_exists($statusFile) ? trim(file_get_contents($statusFile)) : "0";
$statusText = ($currentStatus === "1") ? "مضاءة (ON)" : "مطفأة (OFF)";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>التحكم باللمبة</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 60px;
            background: #f2f2f2;
        }
        h1 { color: #333; }
        .btn {
            display: inline-block;
            padding: 20px 40px;
            margin: 10px;
            font-size: 22px;
            border-radius: 10px;
            border: none;
            color: #fff;
            cursor: pointer;
            text-decoration: none;
        }
        .on  { background: #28a745; }
        .off { background: #dc3545; }
        .status {
            font-size: 20px;
            margin: 20px;
            color: #555;
        }
    </style>
</head>
<body>
    <h1>التحكم باللمبة (LED)</h1>
    <div class="status">الحالة الحالية: <?php echo $statusText; ?></div>
    <a href="?action=on" class="btn on">تشغيل ON</a>
    <a href="?action=off" class="btn off">إطفاء OFF</a>
</body>
</html>
