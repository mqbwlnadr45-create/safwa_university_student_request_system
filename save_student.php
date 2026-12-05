<?php
session_start();
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST["fullname"] ?? '');
    $uni_number = trim($_POST["uni_number"] ?? '');
    $phone = trim($_POST["phone"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $address = trim($_POST["address"] ?? '');

    $errors = [];

    // ✅ التحقق من الاسم
    if (empty($fullname)) {
        $errors[] = "الاسم الكامل مطلوب";
    }

    // ✅ التحقق من الرقم الجامعي — 7 أرقام فقط
    if (!preg_match('/^[0-9]{7}$/', $uni_number)) {
        $errors[] = "الرقم الجامعي يجب أن يكون 7 أرقام فقط — بدون مسافات أو أحرف";
    }

    // ✅ التحقق من رقم الهاتف — 10 أرقام فقط
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        $errors[] = "رقم الهاتف يجب أن يكون 10 أرقام فقط — بدون رموز أو مسافات";
    }

    // ✅ التحقق من الإيميل
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "الإيميل غير صالح";
    }

    // ❌ لو فيه أخطاء — ارجع للنموذج وأظهر الأخطاء
    if (!empty($errors)) {
        session_start();
        $_SESSION['errors'] = $errors;
        $_SESSION['old_input'] = $_POST;
        header("Location: home.php"); // أو صفحة التسجيل
        exit;
    }

    // ✅ لا توجد أخطاء — احفظ في قاعدة البيانات
    $stmt = $conn->prepare("INSERT INTO students (fullname, uni_number, phone, email, address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $fullname, $uni_number, $phone, $email, $address);

    if ($stmt->execute()) {
        echo "<script>alert('✅ تم حفظ بيانات الطالب بنجاح!'); window.location.href='home.php';</script>";
    } else {
        echo "<script>alert('❌ حدث خطأ أثناء الحفظ: " . addslashes($conn->error) . "'); history.back();</script>";
    }
}
?>