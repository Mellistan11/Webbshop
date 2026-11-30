<?php

$conn = mysqli_connect("127.0.0.1", "melvin", "engerydrinks.se", "webbshop");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $result = "INSERT INTO users (email, password) VALUES ('$email', '$password')";
    $conn->query($result);

    if ($result->num_rows > 0) {
        header("Location: index.php");
    }
    else 
    {
        $error = "Wrong username or password.";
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