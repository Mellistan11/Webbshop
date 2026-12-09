<?php

$conn = mysqli_connect("127.0.0.1", "melvin", "engerydrinks.se", "webbshop");

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $username = $_POST["username"];
    $password = $_POST["password"];

    $admin = 0;
    if (isset($_POST["is_admin"]) && $_POST["is_admin"] == 1) $admin = 1;

    $query = "INSERT INTO users (email, username, password, admin) VALUES ('$email', '$username', '$password', '$admin')";
    $conn->query($query);
}

?>

<div id="registerContainer">
    <form method="POST">
        <input type="email" name="email" id="emailInput" placeholder="Email">
        <input type="text" name="username" id="usernameInput" placeholder="Username">
        <input type="password" name="password" id="PasswordInput" placeholder="Password">
        <div>
            <span>Admin Access</span>
            <input type="checkbox" name="is_admin" value="true">
        </div>
        <button type="submit">Submit</button>
    </form>
    <a href="?page=login">Already have an account? Log in here</a>
</div>