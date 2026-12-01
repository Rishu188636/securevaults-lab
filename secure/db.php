<?php
$conn = mysqli_connect("localhost", "svapp", "ChangeThisStrongPass1!", "securevault");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
