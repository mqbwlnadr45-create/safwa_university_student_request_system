<?php
session_start();
include __DIR__.'/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}

if (isset($_GET['read_id'])) {
    $stmt = $conn->prepare("UPDATE bot_messages SET is_read = 1 WHERE id = ?");
    $stmt->bind_param("i", $_GET['read_id']);
    $stmt->execute();
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_id'], $_POST['reply_text'])) {
    $stmt = $conn->prepare("UPDATE bot_messages SET reply_text = ?, is_read = 1 WHERE id = ?");
    $stmt->bind_param("si", $_POST['reply_text'], $_POST['reply_id']);
    $stmt->execute();
    $stmt->close();
    header("Location: admin_messages.php");
    exit;
}

$stmt = $conn->query("SELECT m.*, s.full_name FROM bot_messages m 
                      LEFT JOIN students s ON m.student_id = s.id 
                      ORDER BY m.created_at DESC");
$messages = $stmt->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>رسائل الطلاب</title>
    <?php include 'navbar.php'; ?>
    <style>
        * { font-family: Arial, sans-serif; box-sizing: border-box; }
        body { background: #f4f6f9; padding: 20px; }
        .container { max-width: 900px; margin: 20px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #0A2342; text-align: center; margin-bottom: 30px; }
        .unread { background: #fff3cd; border-right: 4px solid #ffc107; }
        .read { background: #f9f9f9; border-right: 4px solid #ddd; }
        .msg-card { border-radius: 6px; padding: 18px; margin-bottom: 12px; }
        .msg-header { display: flex; justify-content: space-between; margin-bottom: 10px; }
        .msg-name { font-weight: bold; color: #0A2342; }
        .msg-date { color: #888; font-size: 13px; }
        .msg-text { background: #f0f4f8; padding: 12px; border-radius: 5px; margin: 8px 0; }
        .reply-box { margin-top: 12px; }
        textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; min-height: 70px; margin-bottom: 8px; }
        button { background: #0A2342; color: white; border: none; padding: 8px 16px; border-radius: 5px; cursor: pointer; }
        button:hover { background: #1E3A5F; }
        .badge { background: #dc3545; color: white; padding: 2px 8px; border-radius: 10px; font-size: 12px; margin-left: 8px; }
        a { display: inline-block; margin-bottom: 20px; color: #0A2342; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <a href="admin_dashboard.php">← العودة للوحة التحكم</a>
        
        <h2>📬 رسائل التواصل من الطلاب
            <?php 
            $unread_count = count(array_filter($messages, fn($m) => !$m['is_read']));
            if ($unread_count > 0): 
            ?>
            <span class="badge"><?= $unread_count ?> جديد</span>
            <?php endif; ?>
        </h2>

        <?php if (count($messages) === 0): ?>
            <p style="text-align: center; color: #666; padding: 30px;">لا يوجد رسائل حتى الآن.</p>
        <?php else: ?>
            <?php foreach ($messages as $msg): ?>
                <div class="msg-card <?= $msg['is_read'] ? 'read' : 'unread' ?>">
                    <div class="msg-header">
                        <span class="msg-name">👤 <?= htmlspecialchars($msg['full_name'] ?: 'طالب مجهول') ?></span>
                        <span class="msg-date"><?= date('Y-m-d H:i', strtotime($msg['created_at'])) ?></span>
                    </div>
                    <div class="msg-text"><?= htmlspecialchars($msg['message_text']) ?></div>
                    
                    <?php if (!empty($msg['reply_text'])): ?>
                        <div class="msg-text" style="background: #e8f5e9;">
                            <strong>الرد:</strong><br>
                            <?= htmlspecialchars($msg['reply_text']) ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (empty($msg['reply_text'])): ?>
                        <div class="reply-box">
                            <form method="POST">
                                <input type="hidden" name="reply_id" value="<?= $msg['id'] ?>">
                                <textarea name="reply_text" placeholder="اكتب رد