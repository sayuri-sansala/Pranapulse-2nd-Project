<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Product Catalog</title>
    <link rel="stylesheet" href="productstyles.css" />
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
</head>
<body>
    <?php include 'dbconnect.php'; ?>
    <!-- Navbar -->
    <header>
        <a href="#" class="logo">
            <img src="images/new-logo1.png" alt="Logo" />
        </a>

        <i class='bx bx-menu' id="menu-icon"></i>

        <ul class="navbar">
            <li><a href="#Home">HOME</a></li>
            <li><a href="#account">ACCOUNT</a></li>
            <li><a href="#game-currency">GAME CURRENCY</a></li>
            <li><a href="#account-boosting">ACCOUNT BOOSTING</a></li>
            <li><a href="#item-skin">ITEM & SKIN</a></li>
            <li><a href="#about-us">About Us</a></li>
            <li><a href="#customer-review">Reviews</a></li>
        </ul>

        <div class="search-box" id="search-box">
            <input type="search" placeholder="Search here..." />
        </div>
    </header>
    <div class="category" id="category4">
    
        </div>

    <!-- Main Content -->
   <main>
    <div class="product-grid">
            <?php
            $result = $conn->query("SELECT * FROM beauty_care_product_card");
            while ($row = $result->fetch_assoc()) {
                echo "<div class='product'>";
                echo "<img src='" . $row['image_url'] . "' alt='" . htmlspecialchars($row['name']) . "' />";
                echo "<h2 class='product-title'>" . htmlspecialchars($row['name']) . "</h2>";
                echo "<p class='product-price'>Rs " . number_format($row['price'], 2) . "</p>";
                echo "</div>";
            }
            ?>
            </div>
    </div>
</main>

    <div style="text-align: center; margin-top: 40px;">
       <button onclick="window.location.href='formBeautyCareProducts.php';" style="
            padding: 12px 24px;
            font-size: 16px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: background-color 0.3s ease, transform 0.2s ease;
            text-align: center;
            width: 100%;
                align-items: center;
            ">
            Order Now!
    </button>
    </div>
    <!-- Footer -->
     <footer class="footer">

        <div class="footer-container">
            <!-- Logo Section -->
            <div class="footer-section">
                <ul>
                    <li><img src="images/new.png" alt="prana Logo" class="logo"></li>
                    <li class="name"> <p>ප්‍රාණPULSE</p></li>
                </ul>
            </div>

            <!-- About Section -->
            
            <div class="footer-section">

               
                <h3>ABOUT</h3>
                <pre>

                </pre>
                <ul>
                    <li><a href="contact.php">Contact Us</a></li>
                    <li><a href="About.html">About Us</a></li>
                </ul>
            </div>

            <!-- pranapulse Section -->
            <div class="footer-section">
                <h3>ප්‍රාණPULSE</h3>
                <pre>

                </pre>
                <ul>
                    <li><a href="#">Products</a></li>
                    <li><a href="#">Order</a></li>
                    <li><a href="supplier.php">Suppliers</a></li>
                    <li><a href="save_rating.php">Reviews</a></li>
                </ul>
            </div>
           
            <!-- Address Section -->
            <div class="footer-section">
                <h3>ADDRESSES</h3>
                <pre>

                </pre>
                <ul>
                    <li>+947 742 9453</li>
                    <li><a href="https://mail.google.com/mail/u/5/#inbox ">pranapulselk@gmail.com</a></li> 
                    <pre>

                    </pre>
                </ul>
               
                    <h3>FOLLOWUS</h3>
                  
                    <div class="social-icons">
                        <a href="#"><img src="images/icons8-facebook-48.png" alt="Facebook"></a>
                        <a href="#"><img src="images/icons8-telegram-48 (1).png.crdownload" alt="Twitter"></a>                     
                    </div>
            
            </div>

                <!-- Copyright Section -->
            <div class="footerBottom">
                <p>Copyright &copy;2025:Designed by <span class="designer">ප්‍රාණPULSE</span></p>
            </div>
      

        </div>
    </footer>

    <!-- Script -->
    <script src="productjs.js"></script>
</body>
</html>
