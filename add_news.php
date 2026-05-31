<?php
include 'config.php';
session_start();
if(isset($_POST['add_news'])){
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $details = $_POST['details'];
    $user_id = $_SESSION['user_id'];

    $image = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$image);

    mysqli_query($conn, "INSERT INTO news (title, category_id, details, image, user_id) VALUES ('$title','$category_id','$details','$image','$user_id')");
}
$categories = mysqli_query($conn, "SELECT * FROM categories");
?>
<form method="post" enctype="multipart/form-data">
    عنوان الخبر: <input type="text" name="title" required><br>
    الفئة: <select name="category_id">
        <?php while($cat = mysqli_fetch_assoc($categories)){ ?>
        <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
        <?php } ?>
    </select><br>
    تفاصيل الخبر:<br>
    <textarea name="details" required></textarea><br>
    صورة الخبر: <input type="file" name="image" required><br>
    <input type="submit" name="add_news" value="إضافة خبر">
</form>