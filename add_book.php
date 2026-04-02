<?php require '../includes/db.php'; 
if(!isset($_SESSION['admin'])) header("Location: ../login.php");

if($_POST) {
    $t = $_POST['title']; $a = $_POST['author']; $c = $_POST['category']; $d = $_POST['desc'];
    $img = time().$_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/images/".$img);
    
    $conn->query("INSERT INTO books (title, author, category, description, image) VALUES ('$t', '$a', '$c', '$d', '$img')");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"><title>إضافة كتاب</title></head>
<body style="font-family: sans-serif; padding: 50px;">
    <form method="POST" enctype="multipart/form-data" style="max-width: 500px; margin: 0 auto;">
        <h2>إضافة كتاب جديد</h2>
        العنوان: <input type="text" name="title" required style="width:100%"><br><br>
        المؤلف: <input type="text" name="author" required style="width:100%"><br><br>
        التصنيف: <input type="text" name="category" required style="width:100%"><br><br>
        الوصف: <textarea name="desc" style="width:100%"></textarea><br><br>
        الصورة: <input type="file" name="image" required><br><br>
        <button type="submit" style="padding:10px 40px; background:blue; color:white;">حفظ الكتاب</button>
    </form>
</body>
</html>