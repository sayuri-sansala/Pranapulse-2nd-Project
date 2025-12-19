<?php
session_start();
include 'dbconnect.php'; 

// Fetch all suppliers, including their product types
$sql = "SELECT name, phone, company, product_types FROM suppliers ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Supplier Details</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url('images/supplierd.jpg'); /* Replace with your own background */
            backdrop-filter: blur(5px);
            min-height: 100vh;
            background-size: cover;
            background-position: center;
            margin: 0;
            padding: 0;
        }

        .container {
            background: rgba(255, 255, 255, 0.32);
            backdrop-filter: blur(5px);
            margin: 50px auto;
            padding: 30px;
            border-radius: 12px;
            width: 90%;
            max-width: 900px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .headline {
            text-align: center;
            color:rgb(0, 0, 0);
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 10px;
            padding-top:  20px;
        }

        .description {
            text-align: center;
            font-size: 17px;
            color:rgb(0, 0, 0);
            margin-bottom: 30px;
            font-style: italic;
            padding: 5px;
            font-weight:bold;
        }

        h2 {
            text-align: center;
            color: #2e5939;
            margin-bottom: 30px;
            font-size: 28px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #cde0d0;
            font-size:12px;
        }

        th {
            background-color: #d0e7c8;
            color: #2f4f2f;
        }

        tr:hover {
            background-color: #edf7ed;
        }

        .no-data {
            text-align: center;
            color: #555;
            padding: 20px;
            background: #fff9f9;
            border-radius: 8px;
        }
    </style>
</head>
<body>
        
        <div class="headline">Meet Our Trusted Suppliers</div>
        <div class="description">
            You can contact our suppliers directly and get high-quality products delivered to you with ease.
        </div>
    <div class="container">
        <?php if ($result && $result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Company</th>
                        <th>Product Types</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <?php 
                            // Decode product types from JSON format
                            $product_types = json_decode($row['product_types']);
                            // If product_types is empty or null, set it to 'None'
                            $product_types_display = $product_types ? implode(', ', $product_types) : 'None';
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td><?= htmlspecialchars($row['phone']); ?></td>
                            <td><?= htmlspecialchars($row['company']); ?></td>
                            <td><?= htmlspecialchars($product_types_display); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-data">No suppliers registered yet.</div>
        <?php endif; ?>
    </div>
</body>
</html>
