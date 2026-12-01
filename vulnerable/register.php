<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    // VULNERABLE: plain text password, no validation
    $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', 'student')";
    if (mysqli_query($conn, $sql)) {
        echo "Registered successfully! <a href='login.php'>Login here</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<body>
<h2>Register - SecureVault (Vulnerable)</h2>
<form method="POST">
    Username: <input type="text" name="username"><br><br>
    Password: <input type="text" name="password"><br><br>
    <input type="submit" value="Register">
</form>
</body>
</html>
