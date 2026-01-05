<?php
header('Content-Type: application/json; charset=utf-8');

// تنظیمات ۱۰۰٪ درست برای XAMPP روی کالی
$host = 'localhost';
$db   = 'نام_دیتابیس_واقعیت';   // بعداً عوض می‌کنیم
$user = 'root';
$pass = '1234';                        // رمز خالیه!

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // اول اینو تست می‌کنیم
    $total = $pdo->query("SELECT SUM(amount) FROM payments WHERE status='paid'")->fetchColumn();
    $total = $total ?: 0;

    echo json_encode([
        "message" => "فروشگاه API فعال است",
        "جمع کل فروش موفق" => number_format($total) . " تومان",
        "دیتابیس" => $db
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    echo json_encode([
        "message" => "دیتابیس وصل شد ولی جدول پیدا نشد",
        "دیتابیس‌های موجود" => "برو به این آدرس لیستشون رو ببین: http://localhost/phpmyadmin",
        "خطا" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
