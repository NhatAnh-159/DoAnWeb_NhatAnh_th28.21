<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password, role) VALUES ('$username','$password','user')";
    if ($conn->query($sql)) {
        echo "Đăng ký thành công! <a href='index.php'>Đăng nhập</a>";
    } else {
        echo "Lỗi: " . $conn->error;
    }
}
?>
<form method="post">
    Username: <input type="text" name="username"> <br>
    Password: <input type="password" name="password"> <br>
    <button type="submit">Register</button>
</form>
