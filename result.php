<?php
session_start();

// Kiểm tra xem có điểm không
if (!isset($_SESSION['score'])) {
    header("Location: quiz.php");
    exit;
}

$score = intval($_SESSION['score']); // Ép kiểu số để an toàn
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết quả Quiz</title>
    <link rel="stylesheet" href="static/css/result.css">
</head>
<body>
<div class="result-container">
    <h2>Kết quả của bạn: <span class="score"><?php echo $score; ?></span> điểm</h2>
    <a href="quiz.php" class="retry-btn">Làm lại</a>
    <a href="index.php" class="logout-btn">Đăng xuất</a>
</div>
</body>
</html>
