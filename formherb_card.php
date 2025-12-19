<?php include 'dbconnect.php'; ?>

<?php
// Get the product type from URL query
$type = isset($_GET['type']) ? $_GET['type'] : 'herb'; // default to 'herb'

// Define table names based on type
$allowedTypes = ['herb', 'oil', 'tea', 'beauty_care_products'];
$tableMap = [
    'herb' => 'herbs_card',
    'oil' => 'oil_card',
    'tea' => 'tea_card',
    'beauty_care_products' => 'beauty_care_card'
];

if (!in_array($type, $allowedTypes)) {
    die("Invalid product type.");
}
$tableName = $tableMap[$type];
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body {
    background: #f9f9f9;
    padding: 40px 20px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  .form-container {
    max-width: 500px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
  }
</style>

<div class="form-container">
  <?php
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $name = $_POST['name'];
      $price = $_POST['price'];

      $image = $_FILES['image'];
      $uniqueName = time() . '_' . basename($image['name']);
      $imagePath = 'uploads/' . $uniqueName;

      if (move_uploaded_file($image['tmp_name'], $imagePath)) {
          $stmt = $conn->prepare("INSERT INTO $tableName (name, price, image_url) VALUES (?, ?, ?)");
          $stmt->bind_param("sds", $name, $price, $imagePath);
          $stmt->execute();
          $stmt->close();
          echo '<div class="alert alert-success">Product added successfully! <a href="ProductHerbs.php">View Products</a></div>';
      } else {
          echo '<div class="alert alert-danger">Image upload failed.</div>';
      }
  }
  ?>

  <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
    <div class="mb-3">
      <label for="name" class="form-label">Product Name</label>
      <input type="text" class="form-control" id="name" name="name" placeholder="Enter product name" required>
      <div class="invalid-feedback">Please enter a product name.</div>
    </div>

    <div class="mb-3">
      <label for="price" class="form-label">Price (Rs.)</label>
      <input type="number" step="0.01" class="form-control" id="price" name="price" placeholder="Enter price" required>
      <div class="invalid-feedback">Please enter a valid price.</div>
    </div>

    <div class="mb-4">
      <label for="image" class="form-label">Product Image</label>
      <input class="form-control" type="file" id="image" name="image" accept="image/*" required>
      <div class="invalid-feedback">Please upload a product image.</div>
    </div>

    <button type="submit" class="btn btn-success w-100">Add Product</button>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  (() => {
    'use strict'
    const forms = document.querySelectorAll('.needs-validation')
    Array.from(forms).forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add('was-validated')
      }, false)
    })
  })()
</script>
