<?php
session_start();
if(!isset($_SESSION["user_id"])){
    header("location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF‑8">
<title>منصة الخدمات الإلكترونية ‑ كلية الصفوة للعلوم والتقانة</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<!-- الشريط العلوي -->
<header class="header_top">
<h1>منصة الخدمات الإلكترونية ‑ كلية الصفوة للعلوم والتقانة</h1>
<a href="login.php?logout=1" class="logout_btn">🚪 تسجيل خروج</a>
</header>

<!-- الحاوية بالكامل في منتصف الصفحة -->
<div class="center_container">
<div class="grid_2x3">

<!-- 🟦 الصف الأول -->
<div class="box_card">
<div class="icon">👤✏️</div>
<h3>تسجيل طالب جديد</h3>
<button onclick="openModal('modal_register_student')">ابدأ التسجيل</button>
</div>

<div class="box_card">
<div class="icon">🪪</div>
<h3>طلب بطاقة جامعية</h3>
<button onclick="openModal('modal_card')">تقديم الطلب</button>
</div>

<div class="box_card">
<div class="icon">📜</div>
<h3>طلب شهادة</h3>
<button onclick="openModal('modal_cert')">تقديم الطلب</button>
</div>

<!-- 🟩 الصف الثاني -->
<div class="box_card">
<div class="icon">📄</div>
<h3>طلب أورنيك</h3>
<button onclick="openModal('modal_ornik')">تقديم الطلب</button>
</div>

<div class="box_card">
<div class="icon">⏸️</div>
<h3>تجميد ‑ فك تجميد ‑ تمديد الدراسة</h3>
<button onclick="openModal('modal_study')">تقديم الطلب</button>
</div>

<div class="box_card">
<div class="icon">👥</div>
<h3>عرض بيانات الطلاب والطلبات (للمدير)</h3>
<a href="admin_dashboard.php"><button>استعراض + بحث</button></a>
</div>

<!-- 🟨 الصف الثالث — الإضافات الجديدة -->
<div class="box_card">
<div class="icon">📋</div>
<h3>متابعة حالة طلباتي</h3>
<a href="student_tracking.php"><button>عرض الحالة</button></a>
</div>

<div class="box_card">
<div class="icon">💬</div>
<h3>تواصل معنا — المساعدة</h3>
<a href="chatbot.php"><button>ابدأ المحادثة</button></a>
</div>

</div>

<!-- الشريط السفلي للتواصل بنفس عرض الحاوية -->
<div class="footer_box">
<h3>🌐 تواصل مع كلية الصفوة</h3>
<div class="social_links">
<a class="wa" href="https://wa.me/ضع_رقم_الواتساب_هنا">💚 واتساب</a>
<a class="fb" href="https://facebook.com">🔵 فيسبوك</a>
<a class="ig" href="https://instagram.com">🟣 انستجرام</a>
</div>
</div>
</div>

<!-- نافذة تسجيل طالب جديد -->
<div id="modal_register_student" class="modal">
<div class="modal_content">
<span class="close_btn" onclick="closeModal('modal_register_student')">&times;</span>
<h2>تسجيل بيانات الطالب</h2>
<form action="save_student.php" method="POST">
<label>الاسم الكامل:</label>
<input type="text" name="fullname" required>
<label>الرقم الجامعي:</label>
<input type="text" name="uni_number" required>
<label>رقم الهاتف:</label>
<input type="text" name="phone">
<label>الإيميل:</label>
<input type="email" name="email">
<label>مكان السكن:</label>
<input type="text" name="address">
<button type="submit">✅ حفظ البيانات</button>
</form>
</div>
</div>

<!-- نافذة طلب بطاقة جامعية -->
<div id="modal_card" class="modal">
<div class="modal_content">
<span class="close_btn" onclick="closeModal('modal_card')">&times;</span>
<h2>طلب بطاقة جامعية</h2>
<form action="request_card.php" method="POST">
<label>الرقم الجامعي:</label>
<input type="text" name="uni_number" required>
<label>ملاحظات:</label>
<textarea name="details"></textarea>
<button type="submit">✅ إرسال الطلب</button>
</form>
</div>
</div>

<!-- نافذة طلب شهادة -->
<div id="modal_cert" class="modal">
<div class="modal_content">
<span class="close_btn" onclick="closeModal('modal_cert')">&times;</span>
<h2>طلب شهادة</h2>
<form action="request_cert.php" method="POST">
<label>الرقم الجامعي:</label>
<input type="number" step="0.01" name="fee">
<label>ملاحظات:</label>
<textarea name="details"></textarea>
<button type="submit">✅ إرسال الطلب</button>
</form>
</div>
</div>

<!-- نافذة طلب أورنيك -->
<div id="modal_ornik" class="modal">
<div class="modal_content">
<span class="close_btn" onclick="closeModal('modal_ornik')">&times;</span>
<h2>طلب أورنيك</h2>
<form action="request_ornik.php" method="POST">
<label>الرقم الجامعي:</label>
<input type="text" name="uni_number" required>
<label>ملاحظات:</label>
<textarea name="details"></textarea>
<button type="submit">✅ إرسال الطلب</button>
</form>
</div>
</div>

<!-- نافذة تجميد / فك تجميد / تمديد -->
<div id="modal_study" class="modal">
<div class="modal_content">
<span class="close_btn" onclick="closeModal('modal_study')">&times;</span>
<h2>طلب تجميد / فك تجميد / تمديد الدراسة</h2>
<form action="request_study.php" method="POST">
<label>الرقم الجامعي:</label>
<input type="text" name="uni_number" required>
<label>نوع الطلب:</label>
<select name="request_type">
<option>تجميد دراسة</option>
<option>فك تجميد</option>
<option>تمديد دراسة</option>
</select>
<label>ملاحظات:</label>
<textarea name="details"></textarea>
<button type="submit">✅ إرسال الطلب</button>
</form>
</div>
</div>

<script src="script.js"></script>
</body>
</html>