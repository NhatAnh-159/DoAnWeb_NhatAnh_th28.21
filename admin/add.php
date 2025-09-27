<?php
include "../config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $question = $_POST["question"];
    $a = $_POST["a"];
    $b = $_POST["b"];
    $c = $_POST["c"];
    $d = $_POST["d"];
    $correct = $_POST["correct"];

    $sql = "INSERT INTO questions (question_text, option_a, option_b, option_c, option_d, correct_answer)
            VALUES ('$question', '$a', '$b', '$c', '$d', '$correct')";

    if ($conn->query($sql)) {
        echo "Thêm câu hỏi thành công! <a href='add.php'>Thêm câu hỏi khác</a>";
    } else {
        echo "Lỗi: " . $conn->error;
    }
}

?>

<h2>Thêm câu hỏi mới</h2>
<form method="post">
    Câu hỏi: <br><textarea name="question" required></textarea><br><br>
    Đáp án A: <input type="text" name="a" required><br>
    Đáp án B: <input type="text" name="b" required><br>
    Đáp án C: <input type="text" name="c" required><br>
    Đáp án D: <input type="text" name="d" required><br>
    Đáp án đúng:
    <select name="correct">
        <option value="A">A</option>
        <option value="B">B</option>
        <option value="C">C</option>
        <option value="D">D</option>
    </select><br><br>
    <button type="submit">Thêm câu hỏi</button>
</form>
