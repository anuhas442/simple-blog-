<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple Blog</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>My Simple Blog</h1>

<?php
$result = mysqli_query($conn, "SELECT * FROM posts ORDER BY id DESC");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<div class='post'>";
    echo "<h2>".$row['title']."</h2>";
    echo "<p>".$row['content']."</p>";
    echo "<small>".$row['created_at']."</small>";
    echo "</div>";
}
?>

</body>
</html>
