<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}
echo "مرحبا " . $_SESSION['user_name'] . "<br>";
?>
<a href="add_category.php">إضافة فئة</a> | 
<a href="view_categories.php">عرض الفئات</a> | 
<a href="add_news.php">إضافة خبر</a> | 
<a href="view_news.php">عرض الأخبار</a> | 
<a href="deleted_news.php">الأخبار المحذوفة</a> | 
<a href="logout.php">تسجيل الخروج</a>