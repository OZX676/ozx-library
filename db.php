<?php
// بدء الجلسة لتخزين بيانات الدخول
session_start();

// إعدادات الاتصال بالسيرفر المحلي XAMPP
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'ozx_library';

// إنشاء الاتصال باستخدام mysqli
$conn = new mysqli($host, $user, $pass, $dbname);

// التأكد من نجاح الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// ضبط الترميز ليدعم اللغة العربية بشكل صحيح
$conn->set_charset("utf8mb4");

// وظيفة ذكية لإنشاء مجلدات رفع الصور والملفات تلقائياً إذا لم تكن موجودة
$upload_dirs = [
    '../uploads/images', 
    '../uploads/pdfs', 
    'uploads/images', 
    'uploads/pdfs'
];
foreach($upload_dirs as $dir) {
    if(!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}
?>