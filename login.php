<?php

$conn = mysqli_connect("127.0.0.1", "melvin", "engerydrinks.se", "webbshop");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $result = $conn->query("SELECT * FROM users WHERE username = '$username' AND password = '$password'");
    $conn->query($result);

    if ($result->num_rows > 0) {
        $_SESSION["username"] = $username;
        header("Location: index.php");
        exit();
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
        <button type="submit">submit</button>
    </form>
    <a href="?page=register">regristera här</a>
</div>