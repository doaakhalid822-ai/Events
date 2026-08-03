<?php
// db.example.php
// ملف مثال لإعدادات الاتصال بقاعدة البيانات
// انسخي هذا الملف وسميه db.php ثم عبّي بياناتك الحقيقية
// ملاحظة: أضيفي db.php إلى ملف .gitignore حتى لا يُرفع على GitHub

$host = "localhost";       // عنوان السيرفر، غالبًا localhost عند التطوير المحلي
$username = "root";        // اسم مستخدم قاعدة البيانات
$password = "";            // كلمة مرور قاعدة البيانات (فارغة افتراضيًا في XAMPP/WAMP)
$dbname = "event_system";  // اسم قاعدة البيانات

// إنشاء الاتصال
$conn = new mysqli($host, $username, $password, $dbname);

// التحقق من نجاح الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}
?>
