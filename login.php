<?php
session_start();
if(isset($_GET['logout'])){
    session_destroy();
    header("location:login.php");
    exit;
}
include("connect.php");
$err="";
if($_SERVER["REQUEST_METHOD"]=="POST"){
$usr=$_POST["username"];
$pass=md5($_POST["password"]);
$res=mysqli_query($conn,"SELECT * FROM users WHERE username='$usr' AND password='$pass'");
if(mysqli_num_rows($res)==1){
$row=mysqli_fetch_assoc($res);
$_SESSION["user_id"]=$row["id"];
$_SESSION["username"]=$row["username"];

$stu_res = mysqli_query($conn,"SELECT * FROM students WHERE username = '$usr'");
if(mysqli_num_rows($stu_res) == 1){
    $stu_row = mysqli_fetch_assoc($stu_res);
    $_SESSION["uni_number"] = $stu_row["uni_number"];
}

header("location:home.php");
exit;
}else{$err="بيانات الدخول خاطئة";}
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF‑8">
<title>تسجيل الدخول</title>
<style>
body{font-family:Arial; background:#f2f2f2;}
.login_box{width:420px; margin:60px auto; background:white; padding:30px; border-radius:12px;}
h2{text-align:center; color:#19376d;}
input{width:100%; padding:12px; margin:10px 0; box-sizing:border-box;}
button{width:100%; padding:13px; background:#19376d; color:white; border:none; border-radius:6px; font-size:18px;}
.error{color:red; text-align:center; font-weight:bold;}
</style>
</head>
<body>
<div class="login_box">
<h2>تسجيل الدخول</h2>
<?php if(!empty($err)){ echo "<p class='error'>$err</p>"; } ?>
<form method="POST">
<label>اسم المستخدم</label>
<input type="text" name="username" required>
<label>كلمة المرور</label>
<input type="password" name="password" required>
<button type="submit">دخول</button>
</form>
<p style="text-align:center">ليس لديك حساب؟ <a href="register.php">إنشاء حساب جديد</a></p>
</div>
</body>
</html>