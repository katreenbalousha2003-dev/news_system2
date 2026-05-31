<?php
include 'config.php';
$result = mysqli_query($conn, "SELECT * FROM categories");
echo "<table border='1'><tr><th>ID</th><th>الاسم</th></tr>";
while($row = mysqli_fetch_assoc($result)){
    echo "<tr><td>".$row['id']."</td><td>".$row['name']."</td></tr>";
}
echo "</table>";
?>