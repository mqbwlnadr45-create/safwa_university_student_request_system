<?php
date_default_timezone_set('Africa/Khartoum');
session_start();
include("connect.php");

$search = "";
if(isset($_GET["search"])){
    $search = mysqli_real_escape_string($conn, $_GET["search"]);
    $sql_student = "SELECT * FROM students WHERE fullname LIKE '%$search%' OR uni_number LIKE '%$search%'";
    $sql_req = "SELECT * FROM student_requests WHERE uni_number LIKE '%$search%' OR request_type LIKE '%$search%'";
}else{
    $sql_student = "SELECT * FROM students";
    $sql_req = "SELECT * FROM student_requests";
}

$res_stu = mysqli_query($conn, $sql_student);
$res_req = mysqli_query($conn, $sql_req);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF‑8">
<title>لوحة المدير</title>
<style>
body{padding:25px;background:#f0f4fc; font-family:Arial, sans-serif;}
.top_bar{background:#254EDB;color:white;padding:18px;display:flex;justify-content:space-between;align-items:center;border-radius:10px;}
.back{background:#ff9216;color:white;padding:8px 14px;text-decoration:none;border-radius:6px;}
.search_box{text-align:center;margin:25px 0;}
.search_box input{padding:10px;width:380px;border-radius:6px;border:1px solid #999;}
.search_box button{padding:10px 16px;background:#254EDB;color:white;border:none;border-radius:6px;cursor:pointer;}
.box_section{background:white;padding:20px;border-radius:12px;margin:25px 0;box-shadow:0 2px 7px #0002;}
table{width:100%;border-collapse:collapse;margin:15px 0;}
th,td{border:1px solid #ddd;padding:12px;text-align:center;}
th{background:#254EDB;color:white;}
h2{margin-bottom:12px;}
.btn-accept{background:#28a745;color:white;padding:5px 10px;text-decoration:none;border-radius:4px;margin:2px;}
.btn-reject{background:#dc3545;color:white;padding:5px 10px;text-decoration:none;border-radius:4px;margin:2px;}
.btn-review{background:#f59e0b;color:white;padding:5px 10px;text-decoration:none;border-radius:4px;margin:2px;}
.status-pending{color:#f59e0b;font-weight:bold;}
.status-accepted{color:#10b981;font-weight:bold;}
.status-rejected{color:#ef4444;font-weight:bold;}
</style>
</head>
<body>

<div class="top_bar">
<h1>📊 لوحة تحكم المدير</h1>
<a class="back" href="home.php">🏠 الرجوع للمنصة</a>
</div>

<?php if(isset($_GET['msg'])): ?>
<div style="background:#d4edda; color:#155724; padding:12px; border-radius:6px; margin:15px 0; text-align:center; font-weight:bold;">
✅ <?php echo $_GET['msg']; ?>
</div>
<?php endif; ?>

<div class="search_box">
<form method="GET">
<input type="text" name="search" placeholder="🔍 ابحث بالرقم الجامعي / اسم / نوع الطلب" value="<?php echo $search;?>">
<button type="submit">بحث</button>
</form>
</div>

<div class="box_section">
<h2>👨‍🎓 بيانات الطلاب المسجلين</h2>
<table>
<tr>
<th>الاسم الكامل</th>
<th>الرقم الجامعي</th>
<th>الهاتف</th>
<th>الإيميل</th>
<th>السكن</th>
</tr>
<?php while($row=mysqli_fetch_assoc($res_stu)){?>
<tr>
<td><?php echo $row["fullname"];?></td>
<td><?php echo $row["uni_number"];?></td>
<td><?php echo $row["phone"];?></td>
<td><?php echo $row["email"];?></td>
<td><?php echo $row["address"];?></td>
</tr>
<?php }?>
</table>
</div>

<div class="box_section">
<h2>📋 جدول الطلبات + الحالة والتواريخ</h2>
<table>
<tr>
<th>الرقم الجامعي</th>
<th>نوع الطلب</th>
<th> ملاحظات</th>
<th>      </th>
<th>وقت إرسال الطلب</th>
<th>وقت وصول للإدارة</th>
<th>وقت البت النهائي</th>
<th>حالة الطلب</th>
<th>الإجراء</th>
</tr>
<?php while($r=mysqli_fetch_assoc($res_req)){?>
<tr>
<td><?php echo $r["uni_number"];?></td>
<td><?php echo $r["request_type"];?></td>
<td><?php echo $r["fee"];?></td>
<td><?php echo $r["details"] ?: '-';?></td>
<td><?php echo (!empty($r['time_student_confirm'])) ? $r['time_student_confirm'] : "لم يسجل بعد" ; ?></td>
<td><?php echo (!empty($r['time_reach_admin'])) ? $r['time_reach_admin'] : "لم يسجل بعد" ; ?></td>
<td><?php echo (!empty($r['time_approved'])) ? $r['time_approved'] : "لم يسجل بعد" ; ?></td>
<td>
    <?php 
    $status = $r["status"] ?? '';
    if($status == 'مقبول'){
        echo '<span class="status-accepted">✅ مقبول</span>';
    } elseif($status == 'مرفوض'){
        echo '<span class="status-rejected">❌ مرفوض</span>';
    } elseif($status == 'قيد المراجعة'){
        echo '<span class="status-pending">⏳ قيد المراجعة</span>';
    } else {
        echo '<span class="status-pending">⏳ جديد</span>';
    }
    ?>
</td>
<td>
    <?php if($status != 'مقبول' && $status != 'مرفوض'): ?>
    <a href="set_review.php?id=<?php echo $r["id"]; ?>" class="btn-review" onclick="return confirm('تحويل الطلب إلى قيد المراجعة؟')">🔍 قيد المراجعة</a>
    <a href="approve_request.php?id=<?php echo $r["id"]; ?>" class="btn-accept" onclick="return confirm('هل تريد قبول الطلب؟')">✅ قبول</a>
    <a href="reject_request.php?id=<?php echo $r["id"]; ?>" class="btn-reject" onclick="return confirm('هل تريد رفض الطلب؟')">❌ رفض</a>
    <?php else: ?>
    <span style="color:#888; font-size:13px;">تمت المعالجة</span>
    <?php endif; ?>
</td>
</tr>
<?php }?>
</table>
</div>

</body>
</html>