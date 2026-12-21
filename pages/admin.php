<?php 

$conn = mysqli_connect("127.0.0.1", "melvin", "engerydrinks.se", "webbshop");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $description = $_POST["description"];
    $price = $_POST["price"];
    $stock = $_POST["stock"];

    $raw_categories = explode(",", $_POST["category"]);
    $clean_categories = array_filter(array_map('trim', $raw_categories));
    $category = !empty($clean_categories) ? "|" . implode("|", $clean_categories) . "|" : "";

    $active = 0;
    if (isset($_POST["is_active"]) && $_POST["is_active"] == 1) $active = 1;

    $query = "INSERT INTO products (name, description, price, stock, category, is_active) VALUES ('$name', '$description', '$price', '$stock', '$category', '$active')";
    $conn->query($query);
}

?>

<a href="?page=logout">Log out</a>
<br>
<form method="POST">
    <input type="text" name="name" id="nameInput" class="adminInput" placeholder="name" required>
    <input type="text" name="description" id="descriptionInput" class="adminInput" placeholder="description" required>
    <input type="decimal" name="price" id="priceInput" class="adminInput" placeholder="price" required>
    <input type="number" name="stock" id="StockInput" class="adminInput" placeholder="stock">
    <input type="text" name="category" id="categoryInput" class="adminInput" placeholder="nocco, monster...">
    <input type="file" name="thumbnail" id="thumbnailInput" required>
    <div>
        <span>Active</span>
        <input type="checkbox" name="is_active" value="true" checked>
    </div>
    <button type="submit">Submit</button>
</form>