<?php
session_start();
include "config.php";

// Xử lý đăng nhập
if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row["password"])) {
            $_SESSION["user_id"] = $row["id"];
            $_SESSION["username"] = $row["username"];
            header("Location: quiz.php");
            exit;
        } else {
            $error = "Sai mật khẩu!";
        }
    } else {
        $error = "Tài khoản không tồn tại!";
    }
}

// Xử lý đăng ký
if (isset($_POST["register"])) {
    $username = $_POST["new_username"];
    $password = password_hash($_POST["new_password"], PASSWORD_BCRYPT);

    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    if ($conn->query($sql)) {
        $success = "Đăng ký thành công, mời đăng nhập!";
    } else {
        $error = "Tên tài khoản đã tồn tại!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập / Đăng ký</title>
    <link rel="stylesheet" href="static/css/form.css">
</head>
<body>
<div class="container">
    <div class="left">
        <img src="static/images/" alt="Hình minh họa" />
    </div>
    <div class="right">
        <div class="form-box">
            <h2 id="form-title">Đăng nhập</h2>

            <?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>
            <?php if (isset($success)) echo "<p style='color:green'>$success</p>"; ?>

            <!-- Form đăng nhập -->
            <form method="post" id="login-form">
                <input type="text" name="username" placeholder="Tên đăng nhập" required>
                <input type="password" name="password" placeholder="Mật khẩu" required>
                <button type="submit" name="login">Đăng nhập</button>
                <p>Chưa có tài khoản? <a href="#" onclick="showRegister()">Đăng ký</a></p>
            </form>

            <!-- Form đăng ký -->
            <form method="post" id="register-form" style="display:none;">
                <input type="text" name="new_username" placeholder="Tên đăng nhập" required>
                <input type="password" name="new_password" placeholder="Mật khẩu" required>
                <button type="submit" name="register">Đăng ký</button>
                <p>Đã có tài khoản? <a href="#" onclick="showLogin()">Đăng nhập</a></p>
            </form>
        </div>
    </div>
</div>

<script>
function showRegister(){
    document.getElementById("login-form").style.display = "none";
    document.getElementById("register-form").style.display = "block";
    document.getElementById("form-title").innerText = "Đăng ký";
}
function showLogin(){
    document.getElementById("login-form").style.display = "block";
    document.getElementById("register-form").style.display = "none";
    document.getElementById("form-title").innerText = "Đăng nhập";
}
</script>
</body>
</html>
