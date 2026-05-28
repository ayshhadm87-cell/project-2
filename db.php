<?php
// بيانات الاتصال بالسيرفر المحلي
$host     = 'localhost';
$dbname   = 'project2_db'; // اسم قاعدة البيانات (سنقوم بإنشائها لاحقاً)
$username = 'root';        // اسم المستخدم الافتراضي في XAMPP
$password = '';            // كلمة المرور الافتراضية تكون فارغة في XAMPP

try {
    // إنشاء اتصال جديد باستخدام PDO
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // تفعيل وضع إظهار الأخطاء للاكتشاف السريع للمشاكل
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // هذه الرسالة للتأكد فقط، سنقوم بإلغائها لاحقاً
    // echo "تم الاتصال بقاعدة البيانات بنجاح!"; 
    
} catch (PDOException $e) {
    // في حال فشل الاتصال، سيطبع السيرفر رسالة الخطأ هنا
    die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}
?>