<?php 

$conn = mysqli_connect("127.0.0.1", "melvin", "engerydrinks.se", "webbshop");

SaveProductInDatabase();

function SaveProductInDatabase() {
    global $conn;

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

        $thumbnailURL = SaveThumbnail();
        if($thumbnailURL === "") return;
        if($name === "") return;

        $query = "INSERT INTO products (name, description, price, stock, category, is_active, thumbnail_rul) VALUES ('$name', '$description', '$price', '$stock', '$category', '$active', '$thumbnailURL')";
        $conn->query($query);
    }
}

function SaveThumbnail() : string {

    $image = $_FILES["thumbnail"];

    $name = $image["name"];
    $tmpName = $image["tmp_name"];
    $size = $image["size"];
    $error = $image["error"];

    $rootDir = $_SERVER['DOCUMENT_ROOT'];
    $targetDir = "$rootDir/uploads/";

    if($error !== UPLOAD_ERR_OK) {
        Echo("Fiel upload failed");
        return "";
    }

    $check = getimagesize($tmpName);
    if(!$check) {
        echo("Only images are allowed");
        return "";
    }

    if ($size > 1024 * 1024) {
        echo("Image is too large");
        return "";
    }

    $targetFile = $targetDir . basename($name);
    $successFullMove = move_uploaded_file($tmpName, $targetFiles);
    if (!$successFullMove) {
        echo("Faile to save images");
        return "";
    }
    return "/uploads/" . basename($name);
}


?>

<a href="?page=logout">Log out</a>
<br>
<form action="admin.php" method="POST" enctype="multipart/from-data">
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