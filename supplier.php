<?php
include 'dbconnect.php';

// Helper function for escaping output
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name              = trim($_POST['name']);
    $email             = trim($_POST['email']);
    $phone             = trim($_POST['phone']);
    $password          = $_POST['password'];
    $confirm           = $_POST['confirm_password'];
    $company           = trim($_POST['company'] ?? ''); // Fix: Prevent undefined index
    $security_question = trim($_POST['security_question']);
    $security_answer   = trim($_POST['security_answer']);

    // Get the selected product types (as an array)
    $product_types = $_POST['product_types'] ?? [];

    // Validate inputs
    if (empty($name) || empty($email) || empty($phone) || empty($password) || empty($confirm) || empty($security_answer) || empty($security_question)) {
        $error = "❌ All fields except company name are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "❌ Invalid email format.";
    } elseif (strlen($password) < 6) {
        $error = "❌ Password must be at least 6 characters.";
    } elseif ($password !== $confirm) {
        $error = "❌ Passwords do not match.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Check if email already exists
        $check_sql = "SELECT * FROM suppliers WHERE email = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "❌ Email already registered.";
        } else {
            // Serialize product types to JSON for storing in the database
            $product_types_str = !empty($product_types) ? json_encode($product_types) : null;

            // ✅ Insert supplier with company field and product types
            $insert_sql = "INSERT INTO suppliers (name, email, phone, company, password, security_question, security_answer, product_types) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_sql);
            $stmt->bind_param("ssssssss", $name, $email, $phone, $company, $hashed_password, $security_question, $security_answer, $product_types_str);

            if ($stmt->execute()) {
                $success = "✅ Supplier registered successfully!";
                $_POST = []; // Clear form
            } else {
                $error = "❌ Database error: " . $stmt->error;
            }
        }
        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Supplier Registration</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background-image: url("images/reg.jpg");
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
      min-height: 100vh;
      position: relative;
      color: #fff;
    }

    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.4);
      z-index: -1;
    }

    .container {
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 60px 20px;
      gap: 40px;
      max-width: 1200px;
      margin: auto;
      flex-wrap: wrap;
    }

    .description {
      flex: 1;
      text-align: justify;
      color: #fff;
      padding: 88px;
    }

    .description h2 {
      font-size: 32px;
      margin-bottom: 20px;
      padding: 10px;
    }

    .description p {
      font-size: 16px;
      line-height: 1.6;
      max-width: 500px;
      padding: 10px;
    }

    .form {
      backdrop-filter: blur(10px);
      background: rgba(255, 255, 255, 0.1);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.57);
      border-radius: 15px;
      padding: 30px;
      width: 450px;
    }

    .form h2 {
      margin-bottom: 20px;
      font-size: 24px;
      text-align: center;
      color: #fff;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: 500;
      color: #fff;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"],
    input[type="tel"] {
      width: 100%;
      padding: 10px 12px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    input:focus {
      border-color: #fff;
      box-shadow: 0 0 5px forestgreen;
      outline: none;
      background-color: #ffffff;
    }

    select {
      font-size: 13px;
      padding: 10px 12px;
      margin-bottom: 20px;
      width: 100%;
      border-radius: 6px;
    }
    input[type="checkbox"] {
    margin-right: 10px;
}

/* Fieldset styling for product types */
fieldset {
    border: 2px solid #254222;
    border-radius: 8px;
    padding: 20px;
    margin: 20px 0;
    background-color: none;
}

legend {
    font-size: 18px;
    color: #254222;
    font-weight: bold;
}
    button {
      width: 100%;
      padding: 12px;
      background-color: #254222;
      border: none;
      border-radius: 6px;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background-color: rgba(236, 226, 177, 0.5);
      color: #254222;
    }

    .message {
      text-align: center;
      font-weight: bold;
      margin-bottom: 15px;
    }

    .back-link {
      display: block;
      margin-top: 15px;
      text-align: center;
      color: #fff;
      text-decoration: none;
      font-size: 14px;
    }

    .back-link:hover {
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column;
        align-items: center;
        text-align: center;
      }

      .description,
      .form {
        width: 100%;
      }

      .description h2,
      .description p {
        text-align: center;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="description">
      <h2>Partner with ප්‍රාණPulse!</h2>
      <p>Join us in spreading the power of Ayurveda. Register as a supplier to showcase your products, reach conscious customers, and grow with a trusted Ayurvedic marketplace.</p>
    </div>

    <div class="form">
      <h2>Supplier Registration</h2>

      <?php if (isset($error)): ?>
        <p class="message" style="color: red;"><?php echo $error; ?></p>
      <?php elseif (isset($success)): ?>
        <p class="message" style="color: lightgreen;"><?php echo $success; ?></p>
      <?php endif; ?>

      <form method="post" action="">
        <input type="hidden" name="user_type" value="supplier">

        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="<?php echo e($_POST['name'] ?? ''); ?>" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo e($_POST['email'] ?? ''); ?>" required>

        <label for="phone">Phone:</label>
        <input type="tel" id="phone" name="phone" value="<?php echo e($_POST['phone'] ?? ''); ?>" pattern="[0-9]{10}" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <label for="confirm_password">Confirm Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <label for="company">Company Name (if any):</label>
        <input type="text" id="company" name="company" value="<?php echo e($_POST['company'] ?? ''); ?>">

         <label for="security_question">Security Question:</label>
        <select id="security_question" name="security_question" required>
            <option value="What was your childhood nickname?">What was your childhood nickname?</option>
            <option value="What is the name of the street you grew up on?">What is the name of the street you grew up on?</option>
            <option value="What was the name of your first pet?">What was the name of your first pet?</option>
        </select>

        <label for="security_answer">Security Answer:</label>
        <input type="text" id="security_answer" name="security_answer" value="<?php echo $_POST['security_answer'] ?? ''; ?>" required>
 
         <!-- New question for product types -->
    <fieldset>
        <legend>What type of products do you have? (You can select more than one)</legend>
        
        <label>
            <input type="checkbox" name="product_types[]" value="Herbs"> Herbs
        </label>
        <br>
        
        <label>
            <input type="checkbox" name="product_types[]" value="Herbal tea"> Herbal tea
        </label>
        <br>
        
        <label>
            <input type="checkbox" name="product_types[]" value="Natural oils"> Natural Oils
        </label>
        <br>
        
        <label>
            <input type="checkbox" name="product_types[]" value="Beauty Care Products"> Beauty Care Products
        </label>
        <br>
    </fieldset>
        <button type="submit">Register</button>
        <a href="login.php" class="back-link">← Back to Login</a>
      </form>
    </div>
  </div>
</body>
</html>
