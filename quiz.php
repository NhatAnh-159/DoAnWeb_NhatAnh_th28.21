<?php
session_start();
include "config.php";

$sql = "SELECT * FROM questions ORDER BY id LIMIT 10";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bài Quiz</title>
    <link rel="stylesheet" href="static/css/quiz.css"> 
</head>
<body>
<div class="quiz-container">
    <form method="post" action="submit.php">
    <?php
    $qno = 1;
    while ($row = $result->fetch_assoc()) {
    ?>
        <div class="question-block">
            <p class="question-number"><?php echo str_pad($qno, 2, '0', STR_PAD_LEFT); ?></p>
            
            <p class="question-text"><?php echo $row['question_text']; ?></p>

            <div class="options-container">
                <?php
                // Lấy các tùy chọn
                $options = [
                    'A' => $row['option_a'],
                    'B' => $row['option_b'],
                    'C' => $row['option_c'],
                    'D' => $row['option_d']
                ];

                foreach ($options as $value => $text) {
                ?>
                <label class="option-label">
                    <input type="radio" name="q<?php echo $row['id']; ?>" value="<?php echo $value; ?>">
                    <span class="option-text"><?php echo $text; ?></span>
                </label>
                <?php
                }
                ?>
            </div>
        </div>
    <?php
        $qno++;
        if ($qno > 10) break; 
    }
    ?>
    <button type="submit" class="submit-button">Next</button>
    </form>
</div>
</body>
</html>