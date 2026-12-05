<?php
session_start();
if(!isset($_SESSION["user_id"])){
    header("location:login.php");
    exit;
}
include("connect.php");

$uni_number = $_SESSION["uni_number"];
$amount = $_POST["amount"];
$notes = $_POST["notes"];
$status = "قيد المراجعة";

$sql = "INSERT INTO student_requests(uni_number,request_type,amount,notes,status,request_date)
VALUES ('$uni_number','طلب شهادة','$amount','$notes','$status',NOW())";

if(mysqli_query($conn,$sql)){
    echo "<script>alert('تم إرسال الطلب بنجاح، اذهب لمتابعة حالة طلباتك!'); window.location='home.php';</script>";
}else{
    echo "خطأ في حفظ الطلب: ".mysqli_error($conn);
}
?>