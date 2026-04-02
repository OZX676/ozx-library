<?php 
require_once 'includes/db.php'; 

// التأكد من وجود رقم الكتاب في الرابط
if(!isset($_GET['id'])) { header("Location: index.php"); exit; }

$id = (int)$_GET['id'];
$res = $conn->query("SELECT * FROM books WHERE id = $id");
$book = $res->fetch_assoc();

if(!$book) { die("الكتاب غير موجود!"); }
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?= $book['title'] ?> | OZX</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Tajawal', sans-serif; background: #F1F5F9; margin: 0; padding: 50px 5%; }
        .container { max-width: 1000px; margin: 0 auto; background: white; border-radius: 20px; overflow: hidden; display: flex; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .image-side { flex: 1; background: #e2e8f0; }
        .image-side img { width: 100%; height: 100%; object-fit: cover; }
        .details-side { flex: 1.2; padding: 40px; }
        .title { font-size: 2.5rem; margin-top: 0; color: #1E293B; }
        .btn-download { display: inline-block; padding: 15px 35px; background: #4F46E5; color: white; text-decoration: none; border-radius: 10px; font-weight: bold; margin-top: 30px; box-shadow: 0 5px 15px rgba(79, 70, 229, 0.3); }
        .back-link { display: block; margin-top: 20px; color: #64748B; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="image-side">
            <img src="<?= !empty($book['image']) ? 'uploads/images/'.$book['image'] : 'https://placehold.co/400x600?text=OZX' ?>">
        </div>
        <div class="details-side">
            <span style="color: #4F46E5; font-weight: bold;"><?= $book['category'] ?></span>
            <h1 class="title"><?= $book['title'] ?></h1>
            <p><strong>بواسطة:</strong> <?= $book['author'] ?></p>
            <hr style="border: 1px solid #F1F5F9;">
            <p style="line-height: 1.8; color: #475569;"><?= nl2br($book['description']) ?></p>
            
            <?php if(!empty($book['pdf'])): ?>
                <a href="uploads/pdfs/<?= $book['pdf'] ?>" target="_blank" class="btn-download">تحميل / قراءة الكتاب PDF</a>
            <?php endif; ?>
            
            <a href="index.php" class="back-link">← العودة للرئيسية</a>
        </div>
    </div>
</body>
</html>