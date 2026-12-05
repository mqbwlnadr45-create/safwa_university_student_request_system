<?php
session_start();
include("connect.php");
$err = "";
$success = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $fullname = trim(mysqli_real_escape_string($conn, $_POST["fullname"]));
    $uni_number = trim(mysqli_real_escape_string($conn, $_POST["uni_number"]));
    $phone = trim(mysqli_real_escape_string($conn, $_POST["phone"]));
    $address = trim(mysqli_real_escape_string($conn, $_POST["address"]));
    $email = trim(mysqli_real_escape_string($conn, $_POST["email"]));
    $username = trim(mysqli_real_escape_string($conn, $_POST["username"]));
    $password = $_POST["password"];
    $pass_md5 = md5($password);

    // التحقق من طول الرقم الجامعي
    if(strlen($uni_number) != 7 || !is_numeric($uni_number)){
        $err = "❌ الرقم الجامعي لازم يكون 7 أرقام فقط!";
    }
    // التحقق من طول رقم الهاتف
    elseif(strlen($phone) != 10 || !is_numeric($phone)){
        $err = "❌ رقم الهاتف لازم يكون 10 أرقام فقط!";
    }
    else{
        // التأكد من عدم تكرار الرقم الجامعي
        $check_uni = mysqli_query($conn, "SELECT * FROM students WHERE uni_number='$uni_number'");
        if(mysqli_num_rows($check_uni) > 0){
            $err = "❌ هذا الرقم الجامعي مسجل مسبقاً!";
        }
        // التأكد من عدم تكرار اسم المستخدم
        $check_user = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
        if(mysqli_num_rows($check_user) > 0){
            $err = "❌ اسم المستخدم هذا مأخوذ بالفعل اختر اسم اخر!";
        }

        if(empty($err)){
            // اضافة المستخدم الى جدول users
            $sql_users = "INSERT INTO users(username,password) VALUES ('$username','$pass_md5')";
            if(mysqli_query($conn,$sql_users)){
                $new_user_id = mysqli_insert_id($conn);
                // اضافة بيانات الطالب الى جدول students مع نفس اسم المستخدم
                $sql_students = "INSERT INTO students(user_id,fullname,uni_number,phone,address,email,username)
                VALUES ('$new_user_id','$fullname','$uni_number','$phone','$address','$email','$username')";
                if(mysqli_query($conn,$sql_students)){
                    $success = "✅ تم تسجيل الطالب بنجاح ! الان اذهب لتسجيل الدخول";
                }else{
                    $err = "⚠️ خطأ في حفظ بيانات الطالب : ".mysqli_error($conn);
                }
            }else{
                $err = "⚠️ خطأ في حفظ بيانات الدخول : ".mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF‑8">
<title>تسجيل طالب جديد</title>
<style>
body{font-family:Arial,sans-serif;background:#f0f4f8;}
.box{width:450px;margin:40px auto;background:white;padding:30px;border-radius:12px;}
h2{text-align:center;color:#0b2447;}
input{width:100%;padding:12px;margin:8px 0;box-sizing:border-box;border:1px solid #ccc;border-radius:6px;font-size:16px;}
.btn{width:100%;padding:13px;background:#19376d;color:white;border:none;border-radius:6px;font-size:17px;cursor:pointer;}
.error{color:red;text-align:center;font-weight:bold;}
.ok{color:green;text-align:center;font-weight:bold;}
</style>
</head>
<body>
<div class="box">
<h2>تسجيل طالب جديد</h2>
<?php if(!empty($err)){ echo "<p class='error'>$err</p>"; } ?>
<?php if(!empty($success)){ echo "<p class='ok'>$success</p>"; } ?>
<form method="POST" action="register.php">
<label>الاسم الكامل</label>
<input type="text" name="fullname" required>

<label>الرقم الجامعي (7 أرقام)</label>
<input type="text" name="uni_number" required>

<label>رقم الهاتف (10 أرقام)</label>
<input type="text" name="phone" required>

<label>السكن</label>
<input type="text" name="address" required>

<label>البريد الإلكتروني</label>
<input type="email" name="email" required>

<label>اسم المستخدم</label>
<input type="text" name="username" required>

<label>كلمة المرور</label>
<input type="password" name="password" required>

<button class="btn" type="submit">تسجيل جديد</button>
</form>
<p style="text-align:center;margin-top:15px;">لديك حساب بالفعل؟ <a href="login.php">تسجيل الدخول</a></p>
</div>
</body>
</html>