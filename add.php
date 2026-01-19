<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Post</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add New Post</h2>

<form method="post">
    <input type="text" name="title" placeholder="Title" required><br><br>
    <textarea name="content" placeholder="Content" required></textarea><br><br>
    <button type="submit">Save</button>
</form>

<?php
if (isset($_POST["title"])) {
    $title = $_POST["title"];
    $content = $_POST["content"];

    mysqli_query($conn, "INSERT INTO posts (title, content) VALUES ('$title', '$content')");
    echo "Post added!";
}
?>

</body>
</html>
