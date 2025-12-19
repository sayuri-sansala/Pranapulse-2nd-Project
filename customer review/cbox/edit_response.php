<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['response_id'])) {
    header("Location: index.php");
    exit();
}

$response_id = $_SESSION['response_id'];

// Fetch the response from the database
$sql = "SELECT * FROM ratings WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $response_id);
$stmt->execute();
$result = $stmt->get_result();
$response = $result->fetch_assoc();

if (!$response) {
    echo "<script>alert('Response not found.'); window.location.href = 'index.php';</script>";
    exit();
}

// Process form submission for editing
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
    $name = isset($_POST['name']) ? $conn->real_escape_string($_POST['name']) : '';
    $comment = isset($_POST['comment']) ? $conn->real_escape_string($_POST['comment']) : '';

    // Handle Image Upload
    $imagePath = $response['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        $imageName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $imageName;

        // Move uploaded file
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $imagePath = $targetFile;
        }
    }

    // Update the response in the database
    $sql = "UPDATE ratings SET rating = ?, name = ?, comment = ?, image = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssi", $rating, $name, $comment, $imagePath, $response_id);

    if ($stmt->execute()) {
        header("Location: response.php");
        exit();
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">  
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <link rel="stylesheet" href="edit1.css">
    <title>Edit Response</title>
</head>
<body>
<div class="container">
    <h1>Edit Your Response</h1>
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="star-widget">
            <input type="radio" name="rate" id="rate-5" value="5" <?php echo ($response['rating'] == 5) ? 'checked' : ''; ?>>
            <label for="rate-5" class="fas fa-star"></label>
            <input type="radio" name="rate" id="rate-4" value="4" <?php echo ($response['rating'] == 4) ? 'checked' : ''; ?>>
            <label for="rate-4" class="fas fa-star"></label>
            <input type="radio" name="rate" id="rate-3" value="3" <?php echo ($response['rating'] == 3) ? 'checked' : ''; ?>>
            <label for="rate-3" class="fas fa-star"></label>
            <input type="radio" name="rate" id="rate-2" value="2" <?php echo ($response['rating'] == 2) ? 'checked' : ''; ?>>
            <label for="rate-2" class="fas fa-star"></label>
            <input type="radio" name="rate" id="rate-1" value="1" <?php echo ($response['rating'] == 1) ? 'checked' : ''; ?>>
            <label for="rate-1" class="fas fa-star"></label>
        </div>
        <input type="hidden" name="rating" id="rating-value" value="<?php echo $response['rating']; ?>">

        <div class="choose_image">
            <input type="file" name="image" id="image">
        </div>

        <div class="name-box">
            <textarea name="name" placeholder="Enter your Name...."><?php echo htmlspecialchars($response['name']); ?></textarea>
        </div>

        <div class="textarea">
            <textarea name="comment" placeholder="Describe your experience...."><?php echo htmlspecialchars($response['comment']); ?></textarea>
        </div>

        <div class="btn">
            <button type="submit" name="update">Update</button>
        </div>
    </form>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const ratings = document.querySelectorAll(".star-widget input");
        const ratingValueInput = document.getElementById("rating-value");

        ratings.forEach((radio) => {
            radio.addEventListener("change", function () {
                ratingValueInput.value = this.value;
            });
        });
    });
</script>
</body>
</html>