<?php 
require_once '../includes/db.php'; 

// التحقق من الحماية
if(!isset($_SESSION['admin'])) { header("Location: ../login.php"); exit; }

// جلب بيانات الكتاب المراد تعديله
if(!isset($_GET['id'])) { header("Location: index.php"); exit; }
$id = (int)$_GET['id'];
$res = $conn->query("SELECT * FROM books WHERE id = $id");
$book = $res->fetch_assoc();

if(!$book) { die("الكتاب غير موجود!"); }

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $author = $conn->real_escape_string($_POST['author']);
    $category = $conn->real_escape_string($_POST['category']);
    $desc = $conn->real_escape_string($_POST['description']);

    // معالجة تغيير الصورة (إذا اختار المدير صورة جديدة)
    $image_query = "";
    if(!empty($_FILES['image']['name'])) {
        $image_name = time() . '_edit_img.' . pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/images/" . $image_name);
        $image_query = ", image = '$image_name'";
    }

    $sql = "UPDATE books SET title='$title', author='$author', category='$category', description='$desc' $image_query WHERE id=$id";
    
    if($conn->query($sql)) {
        header("Location: index.php?updated=1");
    } else {
        $error = "حدث خطأ أثناء التحديث.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل الكتاب | OZX</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Tajawal', sans-serif; background: #f8fafc; padding: 40px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn-update { width: 100%; padding: 12px; background: #4F46E5; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h2>تعديل بيانات: <?= $book['title'] ?></h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>العنوان</label>
                <input type="text" name="title" value="<?= $book['title'] ?>" required>
            </div>
            <div class="form-group">
                <label>المؤلف</label>
                <input type="text" name="author" value="<?= $book['author'] ?>" required>
            </div>
            <div class="form-group">
                <label>التصنيف</label>
                <input type="text" name="category" value="<?= $book['category'] ?>" required>
            </div>
            <div class="form-group">
                <label>الوصف</label>
                <textarea name="description" rows="5" required><?= $book['description'] ?></textarea>
            </div>
            <div class="form-group">
                <label>تغيير الغلاف (اختياري)</label>
                <input type="file" name="image">
            </div>
            <button type="submit" class="btn-update">حفظ التغييرات</button>
        </form>
        <br><a href="index.php">إلغاء والعودة</a>
    </div>
</body>
</html>