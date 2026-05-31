<?php
include 'config.php';
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); }

$id = $_GET['id'];
$news = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM news WHERE id=$id"));

$categories = mysqli_query($conn, "SELECT * FROM categories");

if(isset($_POST['update'])){
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $details = $_POST['details'];
    $image = $news['image'];

    if($_FILES['image']['name'] != ''){
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$image);
    }

    mysqli_query($conn, "UPDATE news SET title='$title', category_id='$category_id', details='$details', image='$image' WHERE id=$id");
    header("Location: view_news.php");
}
?>
<form method="post" enctype="multipart/form-data">
    عنوان الخبر: <input type="text" name="title" value="<?php echo $news['title']; ?>" required><br>
    الفئة: <select name="category_id">
        <?php while($cat = mysqli_fetch_assoc($categories)){ ?>
        <option value="<?php echo $cat['id']; ?>" <?php if($cat['id']==$news['category_id']) echo "selected"; ?>>
            <?php echo $cat['name']; ?>
        </option>
        <?php } ?>
    </select><br>
    تفاصيل الخبر:<br>
    <textarea name="details" required><?php echo $news['details']; ?></textarea><br>
    صورة الخبر: <input type="file" name="image"><br>
    <img src='uploads/<?php echo $news['image']; ?>' width='100'><br>
    <input type="submit" name="update" value="تحديث">
</form>