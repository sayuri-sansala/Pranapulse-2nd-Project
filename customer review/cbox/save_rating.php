<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="box1.css"> 
    <title>Rating System</title>
</head>
<body>
<div class="container">
    <div class="post">
        <div class="text">thanks for rating us!</div>
        <div class="edit">EDIT</div>
    </div>

    <div class="star-widget">
        <input type="radio" name="rate" id="rate-5" value="5">
        <label for="rate-5" class="fas fa-star"></label>
        <input type="radio" name="rate" id="rate-4" value="4">
        <label for="rate-4" class="fas fa-star"></label>
        <input type="radio" name="rate" id="rate-3" value="3">
        <label for="rate-3" class="fas fa-star"></label>
        <input type="radio" name="rate" id="rate-2" value="2">
        <label for="rate-2" class="fas fa-star"></label>
        <input type="radio" name="rate" id="rate-1" value="1">
        <label for="rate-1" class="fas fa-star"></label>

        <form action="" method="POST" enctype="multipart/form-data">
            <header id="rating-text">Please rate us</header>
            <input type="hidden" name="rating" id="rating-value">

            <div class="choose_image">
                <input type="file" name="image" id="image" placeholder="Choose your image">
            </div>

            <div class="name-box">
                <textarea name="name" placeholder="Enter your Name...."></textarea>
            </div>

            <div class="textarea">
                <textarea name="comment" cols="30" placeholder="Describe your experience...."></textarea>
            </div>

            <div class="btn">
                <button type="submit" name="submit">Post</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const ratings = document.querySelectorAll(".star-widget input");
    const ratingValueInput = document.getElementById("rating-value");
    const header = document.getElementById("rating-text");
    const form = document.querySelector("form");

    // Update hidden input and header when a star is clicked
    ratings.forEach((radio) => {
        radio.addEventListener("change", function () {
            updateRating(this.value);
        });
    });

    // Ensure hidden input is updated before form submission
    form.addEventListener("submit", function (event) {
        const selectedRating = document.querySelector('input[name="rate"]:checked');
        if (selectedRating) {
            updateRating(selectedRating.value);
        } else {
            alert("Please select a rating before submitting.");
            event.preventDefault(); // Prevent form submission if no rating is selected
        }
    });

    // Function to update the hidden input and header
    function updateRating(value) {
        ratingValueInput.value = value; // Update hidden input with the selected rating value
        let text = "";
        switch (value) {
            case "1":
                text = "😡";
                break;
            case "2":
                text = "😞";
                break;
            case "3":
                text = "🙂";
                break;
            case "4":
                text = "😊";
                break;
            case "5":
                text = "❤️";
                break;
        }
        header.textContent = text;
    }
});
</script>

<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    // // Debugging: Print form data
    // echo "<pre>";
    // print_r($_POST);
    // print_r($_FILES);
    // echo "</pre>";

    // Get form data
    $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
    $name = isset($_POST['name']) ? $conn->real_escape_string($_POST['name']) : '';
    $comment = isset($_POST['comment']) ? $conn->real_escape_string($_POST['comment']) : '';

    // Handle Image Upload
    $imagePath = "";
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

    // Insert into database using prepared statements
    $sql = "INSERT INTO ratings (rating, name, comment, image) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $rating, $name, $comment, $imagePath);

    if ($stmt->execute()) {
        echo "<script>alert('Rating submitted successfully!');</script>";
        $_SESSION['response_id'] = $stmt->insert_id;
        // Redirect to the response page
        header("Location: response.php");
        exit();

    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
</body>
</html>