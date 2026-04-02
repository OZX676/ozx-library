<?php 
require_once 'includes/db.php'; 

// إذا كان المدير مسجلاً للدخول بالفعل، يتم توجيهه تلقائياً للوحة التحكم
if(isset($_SESSION['admin'])) {
    header("Location: admin/index.php");
    exit;
}

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password']; 

    // الاستعلام عن بيانات المدير (البريد: admin@ozx.com | الباسورد: 123456)
    $result = $conn->query("SELECT * FROM admin WHERE email='$email' AND password='$password'");
    
    if($result->num_rows > 0) {
        $_SESSION['admin'] = $email;
        header("Location: admin/index.php");
        exit;
    } else {
        $error = "بيانات الدخول غير صحيحة، يرجى المحاولة مرة أخرى.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول | OZX Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Tajawal', sans-serif; background: linear-gradient(135deg, #f1f5f9 0%, #cbd5e1 100%); height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; }
        .login-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; }
        .form-group { text-align: right; margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #475569; }
        input { width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 10px; font-family: inherit; box-sizing: border-box; outline: none; }
        input:focus { border-color: #4F46E5; }
        button { width: 100%; padding: 14px; background: #4F46E5; color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; font-size: 1rem; transition: 0.3s; }
        button:hover { background: #4338CA; }
        .error { color: #ef4444; background: #fee2e2; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2 style="color: #1e293b;">دخول لوحة الإدارة</h2>
        <p style="color: #64748b; margin-bottom: 30px;">يرجى إدخال بيانات الاعتماد للوصول</p>
        
        <?php if($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>البريد الإلكتروني</label>
                <input type="email" name="email" required placeholder="admin@ozx.com">
            </div>
            <div class="form-group">
                <label>كلمة المرور</label>
                <input type="password" name="password" required placeholder="******">
            </div>
            <button type="submit">تسجيل الدخول</button>
        </form>
        <a href="index.php" style="display:block; margin-top: 20px; color: #64748b; text-decoration: none;">← العودة للموقع</a>
    </div>
</body>
</html>