<?php
// تضمين ملف الاتصال بقاعدة البيانات
include 'db.php';

// متغير لمتابعة حالة التسجيل وعرض رسالة للمستخدم
$message = "";

// التحقق مما إذا كان الطالب قد ضغط على زر التسجيل
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // تشفير كلمة المرور لحمايتها في قاعدة البيانات
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        // كتابة أمر الـ SQL لإدخال البيانات
        $sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
        $stmt = $conn->prepare($sql);
        
        // ربط القيم لمنع ثغرات حقن SQL
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        
        // تنفيذ الأمر
        if ($stmt->execute()) {
            $message = "<div style='color: green; text-align: center; margin-bottom: 15px;'>تم تسجيل الطالب بنجاح!</div>";
        }
    } catch (PDOException $e) {
        $message = "<div style='color: red; text-align: center; margin-bottom: 15px;'>خطأ في التسجيل: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مشروع 2 - تسجيل طالب جديد</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 350px; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; margin-top: 10px; }
        button:hover { background-color: #218838; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>تسجيل طالب جديد</h2>
    
    <?php echo $message; ?>

    <form action="register.php" method="POST">
        <input type="text" name="name" placeholder="اسم الطالب الكامل" required>
        <input type="email" name="email" placeholder="البريد الإلكتروني" required>
        <input type="password" name="password" placeholder="كلمة المرور" required>
        <button type="submit" name="register">تسجيل</button>
    </form>
</div>

</body>
</html>