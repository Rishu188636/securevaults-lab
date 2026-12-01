<?php
session_start();
include 'db.php';
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $body = $_POST['comment'];
    $author = $_SESSION['username'];
    $sql = "INSERT INTO comments (author, body) VALUES ('$author', '$body')";
    mysqli_query($conn, $sql);
}
?>
<!DOCTYPE html>
<html>
<body>
<h2>Comments</h2>
<form method="POST">
    <input type="text" name="comment" placeholder="Write a comment">
    <input type="submit" value="Post">
</form>
<hr>
<?php
$result = mysqli_query($conn, "SELECT * FROM comments");
while ($row = mysqli_fetch_assoc($result)) {
    // VULNERABLE: comment printed with no encoding
    echo "<p><b>" . $row['author'] . ":</b> " . $row['body'] . "</p>";
}
?>
</body>
</html>
