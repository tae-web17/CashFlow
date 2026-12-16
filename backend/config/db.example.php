<?php
// ตัวอย่างไฟล์เชื่อมต่อฐานข้อมูล - ก๊อปปี้ไฟล์นี้เป็น db.php แล้วแก้ค่าตามเครื่องของตัวเอง

$host = 'localhost';
$dbname = 'income_expense_db'; // เปลี่ยนเป็นชื่อฐานข้อมูลที่ทีมตกลงกัน
$username = 'root';
$password = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    die('เชื่อมต่อฐานข้อมูลไม่สำเร็จ: ' . $e->getMessage());
}