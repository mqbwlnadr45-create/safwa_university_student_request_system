<?php
date_default_timezone_set('Africa/Khartoum');
session_start();
include("connect.php");

if(!isset($_SESSION["user_id"])){
    header("location:login.php");
    exit;
}

if(isset($_GET['req_id']) && isset($_GET['new_status'])){
    $req_id = mysqli_real_escape_string($conn,$_GET['req_id']);
    $new_status = mysqli_real_escape_string($conn,$_GET['new_status']);
    $now = date("Y‑m‑d H:i:s");

    if($new_status == "قيد المراجعة"){
        $sql_update = "UPDATE student_requests SET status='$new_status', time_reach_admin='$now' WHERE request_id='$req_id'";
    }elseif($new_status == "مقبول" || $new_status == "مرفوض"){
        $sql_update = "UPDATE student_requests SET status='$new_status', time_approved='$now' WHERE request_id='$req_id'";
    }else{
        $sql_update = "UPDATE student_requests SET status='$new_status' WHERE request_id='$req_id'";
    }
    mysqli_query($conn,$sql_update);
    header("location:admin_dashboard.php");
}
?>