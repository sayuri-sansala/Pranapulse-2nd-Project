<?php
session_start();
include 'dbconnect.php';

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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="response1.css">
    <title>Your Response</title>
</head>
<body>
<div class="container">
    <h1>Your Response was saved</h1>
    <div class="response">
        <p><strong>Name:</strong> <?php echo htmlspecialchars($response['name']); ?></p>
        <p><strong>Rating:</strong> <?php echo $response['rating']; ?> stars</p>
        <p><strong>Comment:</strong> <?php echo htmlspecialchars($response['comment']); ?></p>
        <?php if ($response['image']): ?>
            <p><strong>Image:</strong></p>
            <img src="<?php echo $response['image']; ?>" alt="Uploaded Image" style="max-width: 100%;">
        <?php endif; ?>
    </div>
    <a href="edit_response.php" class="edit-btn">Edit Response</a>
</div>
</body>
</html>