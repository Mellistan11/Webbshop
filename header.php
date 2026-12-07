<header id="header">
    <div id="logoHref">
        <a href="/">
            <img id="mainLogo" src="Images/Logo.png" alt="Logo image of the webshop &quot;EnergyDrinks.se&quot;">
        </a>
    </div>

    <div class="headerButtonContainer">
        <a class="iconButton" href="/">
            <img src="Images/Home.png" alt="Home icon">
        </a>
        <a class="headerButton" href="/">Home</a>
    </div>

    <div class="headerButtonContainer">
        <a class="iconButton" href="?page=discounts">
            <img src="Images/Discount.png" alt="Discount icon">
        </a>
        <a class="headerButton" href="?page=discounts">Discounts</a>
    </div>

    <div class="headerButtonContainer">
        <a class="iconButton" href="?page=about-us">
            <img src="Images/About Us.png" alt="About us icon">
        </a>
        <a class="headerButton" href="?page=about-us">About Us</a>
    </div>

    <?php 
        if($page == "admin") {
            include "adminButton.php"; 
            else include "loginButton.php"; 
        }
    ?>

    <div class="headerButtonContainer">
        <a class="iconButton" href="?page=basket">
            <img src="Images/Basket.png" alt="Basket icon">
        </a>
        <a class="headerButton" href="?page=basket">Basket</a>
    </div>
</header>