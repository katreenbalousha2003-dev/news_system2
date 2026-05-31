<?php
include 'config.php';
session_start();
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($result);

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: dashboard.php");
    } else {
        echo "خطأ في البريد أو كلمة المرور";
    }
}
?>
<form method="post">
    البريد الإلكتروني: <input type="email" name="email" required><br>
    كلمة المرور: <input type="password" name="password" required><br>
    <input type="submit" name="login" value="دخول">
</form>