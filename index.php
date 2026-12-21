<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

ob_start();
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EneryDrinks.se</title>
    <link rel="icon" type="image/png" href="Images/LogoSquare.png">
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body id="body">
    <script src="script.js" defer></script>

    <?php include "header.php"; ?>
    <div id="container">
        <?php include "sidebar.php"; ?>
        <div id="content">
            <?php 
                $page = $_GET['page'] ?? 'home';
                if($page === 'home') {
                    if(isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == true) {
                        echo "<p>Welcome " . htmlspecialchars($_SESSION["username"]) . "</p>";
                        echo '<a href="?page=logout">Log out</a>';
                    } else echo "Welcome! please login";
                } 
                elseif ($page == "login") {
                    include "pages/login.php";
                }
                elseif ($page == "register") {
                    include "pages/register.php";
                }
                elseif ($page == "admin") {
                    if (isset($_SESSION["is_admin"]) && $_SESSION["is_admin"] === true) {
                        include "pages/admin.php";
                    } 
                    else {
                        header("Location: /");
                        exit;
                    }
                } 
                elseif ($page == "account") {
                    include "pages/account.php";
                }
                elseif ($page == "logout") {
                    include "logout.php";
                }
            ?>

            
        </div>
    </div>
</body>
</html>