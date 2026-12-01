<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // C-07: Rate limiting - track failed attempts
    if (!isset($_SESSION['attempts'])) {
        $_SESSION['attempts'] = 0;
        $_SESSION['lockout_until'] = 0;
    }
    if (time() < $_SESSION['lockout_until']) {
        $wait = $_SESSION['lockout_until'] - time();
        die("Too many failed attempts. Try again in $wait seconds.");
    }

    // C-01: Prepared statement - username/password sent as data, not as part of SQL text
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // C-04: Verify against the hashed password
        if (password_verify($password, $row['password'])) {
            session_regenerate_id(true); // C-15: new session ID after login
            $_SESSION['username'] = $row['username'];
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['attempts'] = 0;
            header("Location: dashboard.php");
            exit();
        }
    }

    // Failed login
    $_SESSION['attempts']++;
    // C-13: Log the failed attempt
    file_put_contents("/var/log/securevault/security.log", date('Y-m-d H:i:s') . " Failed login attempt for username: $username\n", FILE_APPEND);

    if ($_SESSION['attempts'] >= 5) {
        $_SESSION['lockout_until'] = time() + 900; // 15 minutes
        echo "Too many failed attempts. Locked for 15 minutes.";
    } else {
        echo "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<body>
<h2>Login - SecureVault (Secure)</h2>
<form method="POST">
    Username: <input type="text" name="username"><br><br>
    Password: <input type="password" name="password"><br><br>
    <input type="submit" value="Login">
</form>
</body>
</html>
