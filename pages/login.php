<?php

$conn = mysqli_connect("127.0.0.1", "melvin", "engerydrinks.se", "webbshop");

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $query = "SELECT username FROM users WHERE email = '$email' AND password = '$password'";
    $results = $conn->query($query);

    if ($results->num_rows > 0) {
        $data = $results->fetch_assoc();
        $_SESSION["logged_in"] = true;
        $_SESSION["username"] = $data["username"];

        $_SESSION["is_admin"] = false;

        if (isset($data["admin"]) && $data["admin"] == 1) $_SESSION["is_admin"] = true;
        
        echo $_SESSION["is_admin"];
        header("Location: /");
        exit;
    } 
    else 
    {
        echo "Wrong username or password";
    }
}

?>

<div id="loginContainer">
    <form method="post">
        <input type="email" name="email" id="emailInput" placeholder="Email">
        <input type="password" name="password" id="PasswordInput" placeholder="Password">
        <button type="submit">Submit</button>
    </form>
    <a href="?page=register">Don't have an account? Register here</a>
</div>