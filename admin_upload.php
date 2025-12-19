<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'pranapulsepr';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$uploadSuccess = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];

    // Upload image
    $image = $_FILES['image']['name'];
    $target = "uploads/" . basename($image);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $stmt = $conn->prepare("INSERT INTO beauty_care_products (name, price, image_url) VALUES (?, ?, ?)");
        $stmt->bind_param("sds", $name, $price, $target);
        $stmt->execute();
        $uploadSuccess = true;
    } else {
        echo "Image upload failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Product</title>
</head>
<body>
    <h2>Add Product</h2>
    <?php if ($uploadSuccess): ?>
        <p style="color:green;">Product uploaded successfully!</p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Product Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Price:</label><br>
        <input type="number" name="price" step="0.01" required><br><br>

        <label>Image:</label><br>
        <input type="file" name="image" accept="image/*" required><br><br>

        <input type="submit" value="Upload Product">
    </form>
</body>
</html>
