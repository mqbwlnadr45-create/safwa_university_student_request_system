<?php
session_start();
if(!isset($_SESSION["user_id"])){
    header("location: login.php");
    exit;
}
include("connect.php");

$user_id = $_SESSION["user_id"];
$bot_reply = "";

if($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["student_message"])){
    $student_msg = trim(mb_strtolower($_POST["student_message"]));
    $student_msg_sql = mysqli_real_escape_string($conn,$_POST["student_message"]);

    // الردود الجاهزة للبوت
    if(strpos($student_msg,"مواعيد الدراسة") !== false || strpos($student_msg,"الدوام") !== false || strpos($student_msg,"الدراسة") !== false){
        $bot_reply = "📚 مواعيد الدراسة بالكلية: من الساعة الثامنة صباحاً حتى الساعة الثانية ظهراً، من الأحد إلى الخميس، ويكون عطلة يومي الجمعة والسبت.";
    }elseif(strpos($student_msg,"امتحان") !== false || strpos($student_msg,"الامتحانات") !== false){
        $bot_reply = "📝 بخصوص مواعيد الامتحانات: سوف يتم نشر الجدول النهائي للامتحانات قريباً على منصة الكلية، تابع الإعلانات وسوف نقوم بإشعارك فور صدوره.";
    }elseif(strpos($student_msg,"نتيجة") !== false || strpos($student_msg,"النتائج") !== false){
        $bot_reply = "📄 مواعيد إصدار النتائج: النتائج سوف تظهر بعد انتهاء فترة التصحيح مباشرة، وسوف يتم الإعلان عن الموعد الدقيق من قبل إدارة الكلية.";
    }else{
        $bot_reply = "💬 شكراً على استفسارك، سوف يقوم فريق الإدارة بالاطلاع على رسالتك والرد عليك في أقرب وقت ممكن إن شاء الله.";
    }

    $bot_reply_sql = mysqli_real_escape_string($conn,$bot_reply);
    mysqli_query($conn,"INSERT INTO bot_messages (user_id, student_message, bot_reply) VALUES ('$user_id','$student_msg_sql','$bot_reply_sql')");
}

// جلب كل رسائل الطالب
$my_messages = mysqli_query($conn,"SELECT * FROM bot_messages WHERE user_id='$user_id' ORDER BY created_at ASC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>المحادثة مع الدعم الفني</title>
<style>
body{font-family:Arial;max-width:700px;margin:20px auto;padding:15px;}
.chat_box{border:1px solid #ccc;padding:15px;height:450px;overflow-y:scroll;margin-bottom:15px;border-radius:12px;}
.student_msg{background:#b3d9ff;padding:10px;border-radius:8px;margin:8px 0;text-align:right;}
.bot_msg{background:#dddddd;padding:10px;border-radius:8px;margin:8px 0;text-align:right;}
.admin_msg{background:#81c784;padding:10px;border-radius:8px;margin:8px 0;text-align:right;font-weight:bold;}
textarea{width:100%;padding:10px;box-sizing:border-box;border-radius:8px;}
button{padding:10px 25px;margin-top:8px;cursor:pointer;}
a{display:block;margin:15px 0;}
</style>
</head>
<body>
<h2>💬 المحادثة مع الدعم الفني</h2>
<a href="home.php">🔙 الرجوع للصفحة الرئيسية</a>
<div class="chat_box">
<?php while($row = mysqli_fetch_assoc($my_messages)){ ?>
    <div class="student_msg">👨‍🎓 رسالتي: <?php echo $row["student_message"]; ?></div>
    <div class="bot_msg">🤖 رد البوت: <?php echo $row["bot_reply"]; ?></div>
    <?php if(!empty($row["admin_reply"])){ ?>
        <div class="admin_msg">✅ رد الإدارة: <?php echo $row["admin_reply"]; ?></div>
    <?php } ?>
<?php } ?>
</div>
<form method="POST">
<textarea name="student_message" rows="4" placeholder="اكتب استفسارك هنا: مثلاً مواعيد الدراسة ، مواعيد الامتحانات ، مواعيد النتائج" required></textarea>
<button type="submit">📩 إرسال الرسالة</button>
</form>
</body>
</html>