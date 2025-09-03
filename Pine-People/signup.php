<?php
require 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST ["username"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$username, $email, $password]);

    echo "Signup Succesful!";

}
?>
<html>
<form method="post" action="signup.php">
    <input type="text" name="username" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="Submit">Sign Up</button>
</form>







</html>