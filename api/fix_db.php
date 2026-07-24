<?php
header('Content-Type: text/html; charset=utf-8');
require_once '../config/db.php';

echo "<h1>فحص وإصلاح قاعدة البيانات</h1>";

// 1. Check/Create Tables
$queries = [
    "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        phone VARCHAR(20) NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('user', 'admin') DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS hotels (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        location VARCHAR(200) NOT NULL,
        governorate VARCHAR(50) NOT NULL,
        description TEXT,
        price DECIMAL(10, 2) NOT NULL,
        rating DECIMAL(2, 1) DEFAULT 0.0,
        image VARCHAR(255),
        features JSON,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS bookings (
        id VARCHAR(50) PRIMARY KEY,
        user_id INT,
        hotel_id INT,
        hotel_name VARCHAR(150),
        customer_name VARCHAR(100),
        phone VARCHAR(20),
        check_in DATE NOT NULL,
        check_out DATE NOT NULL,
        guests INT DEFAULT 1,
        room_type VARCHAR(50),
        total_price DECIMAL(10, 2),
        status ENUM('Pending', 'Confirmed', 'Cancelled') DEFAULT 'Pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
        FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE SET NULL
    )"
];

foreach ($queries as $sql) {
    try {
        $conn->exec($sql);
        echo "<p style='color: green;'>✔ تم التحقق من جدول (أو إنشاؤه بنجاح)</p>";
    } catch (PDOException $e) {
        echo "<p style='color: red;'>✘ خطأ في الجدول: " . $e->getMessage() . "</p>";
    }
}

// 2. Clear output buffer to ensure JSON responses later don't have issues
// (Not needed here as this is a utility script)

// 3. Check for Admin
try {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE email = 'admin@yemenhotels.com'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $conn->exec("INSERT INTO users (full_name, email, phone, password, role) VALUES 
        ('المدير العام', 'admin@yemenhotels.com', '777000000', '123456', 'admin')");
        echo "<p style='color: green;'>✔ تم إنشاء حساب المدير (admin@yemenhotels.com / 123456)</p>";
    } else {
        echo "<p style='color: blue;'>✔ حساب المدير موجود مسبقاً</p>";
    }
} catch (PDOException $e) {
    echo "<p style='color: red;'>خطأ في حساب المدير: " . $e->getMessage() . "</p>";
}

echo "<h3>✅ القاعدة سليمة الآن. يمكنك إغلاق هذه الصفحة والعودة للموقع.</h3>";
?>
