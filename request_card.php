<?php
$host="localhost";
$dbuser="root";
$dbpass="";
$dbname="safwa_university_db";
$conn=mysqli_connect($host,$dbuser,$dbpass,$dbname);
if(!$conn){die(mysqli_connect_error());}

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $uni_number = trim($_POST["uni_number"]);
    $details = trim($_POST["details"]);
    $request_type="طلب بطاقة جامعية";

    if(empty($uni_number)){
        echo "<script>alert('الرقم الجامعي مطلوب!');history.back();</script>";
        exit;
    }

    $uni_safe=mysqli_real_escape_string($conn,$uni_number);
    $det_safe=mysqli_real_escape_string($conn,$details);
    $type_safe=mysqli_real_escape_string($conn,$request_type);

    $sql="INSERT INTO student_requests(uni_number,request_type,fee,details)
    VALUES('$uni_safe','$type_safe','0','$det_safe')";

    if(mysqli_query($conn,$sql)){
        echo "<script>alert('✅ تم إرسال طلب البطاقة!');location.href='index.html';</script>";
    }else{
        echo "<script>alert('❌ خطأ: ".mysqli_error($conn)."');history.back();</script>";
    }
}
mysqli_close($conn);
?>