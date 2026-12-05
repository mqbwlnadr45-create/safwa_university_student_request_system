<?php
session_start();
include("connect.php");
$error="";
if($_SERVER["REQUEST_METHOD"]=="POST"){
$user=$_POST["username"];
$pass=md5($_POST["password"]);
$sql="SELECT * FROM admin_user WHERE username='$user' AND password='$pass'";
$res=mysqli_query($conn,$sql);
if(mysqli_num_rows($res)==1){
  $_SESSION["admin_login"]=true;
  header("location:admin_dashboard.php");
}else{
  $error="اسم المستخدم أو كلمة السر للمدير خطأ";
}
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF‑8">
<title>دخول المدير</title>
<style>
.box{width:400px;margin:80px auto;background:white;padding:30px;border‑radius:12px;}
h2{text‑align:center;}
input{width:100%;padding:10px;margin:10px 0;}
button{width:100%;padding:12px;background:#ff9216;color:white;border:none;border‑radius:6px;}
.err{color:red;text‑align:center;}
</style>
</head>
<body>
<div class="box">
<h2>🔑 تسجيل دخول المدير</h2>
<?php if($error!=""){echo "<div class='err'>$error</div>";}?>
<form method="POST">
<label>اسم المستخدم</label>
<input type="text" name="username" required>
<label>كلمة المرور</label>
<input type="password" name="password" required>
<button type="submit">دخول للوحة التحكم</button>
</form>
<a href="login.php">الرجوع لدخول الطالب</a>
</div>
</body>
</html>