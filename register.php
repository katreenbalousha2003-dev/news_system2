<?php
include 'config.php';
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name','$email','$password')";
    if(mysqli_query($conn, $sql)){
        header("Location: login.php");
    } else {
        echo "خطأ: " . mysqli_error($conn);
    }
}
?>
<form method="post">
    الاسم: <input type="text" name="name" required><br>
    البريد الإلكتروني: <input type="email" name="email" required><br>
    كلمة المرور: <input type="password" name="password" required><br>
    <input type="submit" name="register" value="تسجيل">
</form>