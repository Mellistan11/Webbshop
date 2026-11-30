<?php

$conn = mysqli_connect("127.0.0.1", "melvin", "engerydrinks.se", "webbshop");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $username = $_POST["username"];
    $password = $_POST["password"];

    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $conn->query($query);

    if ($result->num_rows > 0) {
        header("Location: index.php");
    }
    else 
    {
        $error = "Wrong username or password.";
    }
}

?>

<div id="registerContainer">
    <form method="POST">
        <input type="email" name="email" id="emailInput" placeholder="Email">
        <input type="text" name="username" id="usernameInput" placeholder="Username">
        <input type="password" name="password" id="PasswordInput" placeholder="Password">
        <button type="submit">submit</button>
    </form>
    <a href="?page=login">logga in här</a>
</div>