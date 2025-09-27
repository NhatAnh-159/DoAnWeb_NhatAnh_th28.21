<?php
session_start();
include "config.php";

// Kiểm tra đăng nhập
if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$score = 0;

// Lấy câu hỏi (ví dụ 10 câu)
$sql = "SELECT id, correct_answer FROM questions LIMIT 10";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    $qid = "q" . $row["id"];
    if (isset($_POST[$qid]) && $_POST[$qid] === $row["correct_answer"]) {
        $score++;
    }
}

// Lưu kết quả bằng prepared statement
$stmt = $conn->prepare("INSERT INTO results (user_id, score, date) VALUES (?, ?, NOW())");
$stmt->bind_param("ii", $user_id, $score);
$stmt->execute();
$stmt->close();

// Lưu điểm vào session thay vì GET
$_SESSION["score"] = $score;

header("Location: result.php");
exit;
?>
