<?php
session_start();
include("connect.php");
$err="";
if($_SERVER["REQUEST_METHOD"]=="POST"){
$name=$_POST["fullname"];
$usr=$_POST["username"];
$pass=md5($_POST["password"]);
$chk=mysqli_query($conn,"SELECT * FROM users WHERE username='$usr'");
if(mysqli_num_rows($chk)>0){$err="اسم المستخدم موجود مسبقاً";}
else{
mysqli_query($conn,"INSERT INTO users(fullname,username,password) VALUES('$name','$usr','$pass')");
echo "<script>alert('تم إنشاء الحساب، اذهب لتسجيل الدخول');location.href='login.php';</script>";
}
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF‑8">
<title>تسجيل حساب جديد</title>
<style>
.box{width:420px;margin:70px auto;background:#fff;padding:25px;border‑radius:12px;}
input{width:100%;padding:10px;margin:8px 0;}
button{width:100%;padding:12px;background:#165DFF;color:white;border:none;border‑radius:6px;}
.error{color:red;text‑align:center;}
</style>
</head>
<body>
<div class="box">
<h2>📝 إنشاء حساب طالب جديد</h2>
<?php if($err!=""){echo "<div class='error'>$err</div>";}?>
<form method="POST">
<label>الاسم الكامل</label>
<input type="text" name="fullname" required>
<label>اسم المستخدم</label>
<input type="text" name="username" required>
<label>كلمة المرور</label>
<input type="password" name="password" required>
<button type="submit">تسجيل</button>
</form>
<a href="login.php">لدي حساب بالفعل؟ سجل دخول</a>
</div>
</body>
</html>