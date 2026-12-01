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

    // C-01: Prepared statement instead of joining text into SQL
    $stmt = $conn->prepare("INSERT INTO comments (author, body) VALUES (?, ?)");
    $stmt->bind_param("ss", $author, $body);
    $stmt->execute();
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
$result = $conn->query("SELECT * FROM comments");
while ($row = $result->fetch_assoc()) {
    // C-03: Output encoding - convert < > & " ' into safe text instead of real HTML
    $safeAuthor = htmlspecialchars($row['author'], ENT_QUOTES, 'UTF-8');
    $safeBody = htmlspecialchars($row['body'], ENT_QUOTES, 'UTF-8');
    echo "<p><b>$safeAuthor:</b> $safeBody</p>";
}
?>
</body>
</html>
