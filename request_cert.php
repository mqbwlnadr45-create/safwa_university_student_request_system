<?php
session_start();
if(!isset($_SESSION["user_id"])){
    header("location:login.php");
    exit;
}
include("connect.php");

$uni_number = $_SESSION["uni_number"];
$fee = $_POST["fee"];
$details = $_POST["details"];
$status = "قيد المراجعة";

$sql = "INSERT INTO student_requests(uni_number,request_type,fee,details,status,submission_date)
VALUES ('$uni_number','طلب شهادة','$fee','$details','$status',NOW())";

if(mysqli_query($conn,$sql)){
    echo "<script>alert('تم إرسال طلب الشهادة بنجاح!'); window.location='home.php';</script>";
}else{
    echo "خطأ في حفظ الطلب: ".mysqli_error($conn);
}
?>