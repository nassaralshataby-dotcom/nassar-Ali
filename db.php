<?php
$conn = new mysqli("localhost", "root", "", "shatibi_db");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// التأكد من وجود مجلد الرفع
if (!file_exists('uploads')) {
    mkdir('uploads', 0777, true);
}
?>