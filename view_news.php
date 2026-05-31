<?php
include 'config.php';
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}
$result = mysqli_query($conn, "SELECT news.*, categories.name as category_name, users.name as user_name FROM news 
JOIN categories ON news.category_id=categories.id
JOIN users ON news.user_id=users.id
WHERE news.deleted=0");

echo "<table border='1'><tr><th>عنوان</th><th>الفئة</th><th>التفاصيل</th><th>المستخدم</th><th>صورة</th><th>تعديل</th><th>حذف</th></tr>";
while($row = mysqli_fetch_assoc($result)){
    echo "<tr>";
    echo "<td>".$row['title']."</td>";
    echo "<td>".$row['category_name']."</td>";
    echo "<td>".$row['details']."</td>";
    echo "<td>".$row['user_name']."</td>";
    echo "<td><img src='uploads/".$row['image']."' width='50'></td>";
    echo "<td><a href='edit_news.php?id=".$row['id']."'>تعديل</a></td>";
    echo "<td><a href='delete_news.php?id=".$row['id']."'>حذف</a></td>";
    echo "</tr>";
}
echo "</table>";
?>