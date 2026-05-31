<?php
include 'config.php';
if(isset($_POST['add'])){
    $name = $_POST['name'];
    mysqli_query($conn, "INSERT INTO categories (name) VALUES ('$name')");
}
?>
<form method="post">
    اسم الفئة: <input type="text" name="name" required>
    <input type="submit" name="add" value="إضافة">
</form>