<?php 
require_once '../includes/db.php'; 

// التحقق من أن المدير مسجل دخول
if(!isset($_SESSION['admin'])) { header("Location: ../login.php"); exit; }

// جلب الكتب لعرضها في جدول
$books = $conn->query("SELECT * FROM books ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم | OZX</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Tajawal', sans-serif; background: #f1f5f9; padding: 40px; }
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: right; border-bottom: 1px solid #f1f5f9; }
        th { background: #f8fafc; color: #64748B; }
        .btn-add { background: #4F46E5; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <h1>إدارة المكتبة (OZX)</h1>
            <div>
                <a href="add_book.php" class="btn-add">إضافة كتاب جديد +</a>
                <a href="../index.php" style="margin-right:15px; color:red;">خروج للموقع</a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>العنوان</th>
                    <th>المؤلف</th>
                    <th>التصنيف</th>
                    <th>تاريخ الإضافة</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $books->fetch_assoc()): ?>
                <tr>
                    <td><strong><?= $row['title'] ?></strong></td>
                    <td><?= $row['author'] ?></td>
                    <td><?= $row['category'] ?></td>
                    <td><?= date('Y-m-d', strtotime($row['created_at'])) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>