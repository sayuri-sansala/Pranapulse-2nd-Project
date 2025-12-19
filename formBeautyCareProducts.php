<?php
// Database connection
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'pranapulse';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$success = false;  // <---- Add this line here


// Fetch products
$product_query = "SELECT id,name FROM beauty_care_products";
$product_result = $conn->query($product_query);




// Fetch only suppliers whose product_types include "Herbs"
$supplier_query = "SELECT id, name, company, email 
                   FROM suppliers 
                   WHERE JSON_CONTAINS(product_types, '\" Beauty Care Products\"')";
$supplier_result = $conn->query($supplier_query);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process form submission here, e.g., insert order data into the database

    // Example: after successful insert
    // $success = true;

    // For now, let's just simulate success
    $success = true;
}
?>
<!DOCTYPE html>
<html lang="en">
    <meta charset="UTF-8">
    <title>Product Order Form</title>
    <style>
    body {
    font-family: Arial, sans-serif;
    background: url('images/wall4.jpg') no-repeat center center fixed;
    background-size: cover;
    padding: 20px;
    margin: 0;
}
.quote-box {
  padding: 40px 20px;
  border-radius: 16px;
  text-align: center;
  max-width: 800px;
  margin: 40px auto;
}

.quote-box h1 {
  font-size: 28px;
  color:#ece2b1;
  font-family: 'Georgia', serif;
  line-height: 1.4;
  margin: 0;
}

        h2 {
            text-align: center;
            color: white;
        }

        form {
            background-color: rgba(255, 255, 255, 0.42);
            max-width: 800px;
            margin: 0 auto;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.7);
        }

        label {
            display: block;
            margin-top: 15px;
            font-size:12px;
            color:black;

        }

        input[type="text"],
        input[type="tel"],
        textarea,
        select,
        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            color:black;
            font-size:12px;
        }

        textarea {
            resize: vertical;
        }

        .form-row {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .form-row > div {
            flex: 1;
        }

       
        button[type="button"] {
            margin-top: 20px;
            background-color:rgb(10, 38, 16);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
         input[type="submit"]{
             margin-top: 20px;
            background-color:rgb(51, 195, 82);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
         }
        input[type="submit"]:hover,
        button[type="button"]:hover {
            background-color: #218838;
        }

        button.remove-product-btn {
            background-color:rgb(80, 64, 66);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        button.remove-product-btn:hover {
            background-color: #c82333;
        }

        #successMessage {
    margin-top: 30px;
    padding: 22px 30px;
    background-color: #28a745;
    color: white;
    text-align: center;
    border-radius: 8px;
    font-size: 18px;
    font-weight: 600;
    box-shadow: 0 4px 8px rgba(40, 167, 69, 0.5);
}
    </style>
</head>
<body>
  <div class="quote-box">
    <h1>Balance your body and mind with our natural wellness collection🌿</h1>
  </div>
<h2>Product Order Form</h2>

<form action="" method="post" id="orderForm">
    <label for="name">Your Name:</label>
    <input type="text" id="name" name="name" required>

    <label for="address">Address:</label>
    <textarea id="address" name="address" rows="4" required></textarea>

    <label for="contact">Contact Number:</label>
    <input type="tel" id="contact" name="contact" required>

    <div id="productList">
        <div class="product-entry">
            <label for="product">Select Product:</label>
            <select name="product_id[]" required>
                <option value="">Choose a product</option>
                <?php while ($product = $product_result->fetch_assoc()): ?>
                    <option value="<?= $product['id'] ?>"><?= htmlspecialchars($product['name']) ?></option>
                <?php endwhile; ?>
            </select>

            <label for="quantity">Quantity:</label>
            <input type="number" name="quantity[]" min="1" max="100" required>

            <label for="supplier">Select Supplier:</label>
            <select name="supplier_id[]" required>
                <option value="">Choose a supplier</option>
                <?php while ($supplier = $supplier_result->fetch_assoc()): ?>
                    <option value="<?= $supplier['id'] ?>" data-email="<?= $supplier['email'] ?>">
                        <?= htmlspecialchars($supplier['name'] . ' - ' . $supplier['company']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <button type="button" class="remove-product-btn" onclick="removeProduct(this)">Remove</button>
        </div>
    </div>

    <button type="button" id="addProductBtn" onclick="addProduct()">Add More Products</button>
<br><br>
    <input type="submit" value="Submit Order">
</form>

<?php if ($success): ?>
<div id="successMessage" style="margin-top: 20px; padding: 20px; background-color: #28a745; color: white; text-align: center; border-radius: 4px;">
    Order placed successfully! The supplier will contact you shortly.
</div>
<?php endif; ?>


<script>
    function addProduct() {
        var productList = document.getElementById("productList");
        var newProductEntry = document.createElement("div");
        newProductEntry.classList.add("product-entry");

        newProductEntry.innerHTML = `
            <label for="product">Select Product:</label>
            <select name="product_id[]" required>
                <option value="">-- Choose a product --</option>
                <?php 
                $product_result->data_seek(0); // Reset the pointer of the result set
                while ($product = $product_result->fetch_assoc()) {
                    echo '<option value="' . $product['id'] . '">' . htmlspecialchars($product['name']) . '</option>';
                }
                ?>
            </select>

            <label for="quantity">Quantity:</label>
            <input type="number" name="quantity[]" min="1" max="100" required>

            <label for="supplier">Select Supplier:</label>
            <select name="supplier_id[]" required>
                <option value="">-- Choose a supplier --</option>
                <?php 
                $supplier_result->data_seek(0); // Reset the pointer of the result set
                while ($supplier = $supplier_result->fetch_assoc()) {
                    echo '<option value="' . $supplier['id'] . '" data-email="' . $supplier['email'] . '">' . htmlspecialchars($supplier['name'] . ' - ' . $supplier['company']) . '</option>';
                }
                ?>
            </select>

            <button type="button" class="remove-product-btn" onclick="removeProduct(this)">Remove</button>
        `;

        productList.appendChild(newProductEntry);
    }

    function removeProduct(button) {
        var productEntry = button.closest('.product-entry');
        productEntry.remove();
    }
</script>

</body>
</html>
