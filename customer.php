<?php
include 'dbconnect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name               = $_POST['name'];
    $email              = $_POST['email'];
    $password           = $_POST['password'];
    $confirm            = $_POST['confirm_password'];
    $security_question  = $_POST['security_question']; // Selected security question
    $security_answer    = $_POST['security_answer'];   // User's answer to the security question

    if ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        // Hashing the password and the security answer for security
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $hashed_answer = password_hash($security_answer, PASSWORD_DEFAULT);

        // Check if email already exists in the database
        $sql = "SELECT * FROM customers WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Email already registered.";
        } else {
            // Insert new customer along with the security question and hashed answer
            $sql = "INSERT INTO customers (name, email, password, security_question, security_answer) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssss", $name, $email, $hashed_password, $security_question, $hashed_answer);

            if ($stmt->execute()) {
                $success = "Customer registered successfully!";
            } else {
                $error = "Database error: " . $stmt->error;
            }
        }
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Customer Registration</title>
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

    .right {
        flex: 1;
        max-width: 450px;
        width: 100%;
    }

    .form {
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.1);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.57);
        border-radius: 15px;
        padding: 30px;
        width: 400px;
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
    input[type="password"] {
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
    }

    input:focus {
        border-color: rgb(255, 255, 255);
        box-shadow: 0 0 5px forestgreen;
        outline: none;
        background-color: #ffffff;
    }
    
    select {
    font-size: 13px; /* Adjust this value to your desired font size */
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
        .right {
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
      <h2>Begin Your Wellness Journey with ප්‍රාණPulse!</h2>
      <p>Sign up to explore authentic Ayurvedic remedies, curated just for you. Join our community committed to natural healing and holistic living.</p>
    </div>

    <div class="form">
      <h2>Customer Registration</h2>

      <?php if (isset($error)): ?>
        <p style="color: red; text-align: center;"><?php echo $error; ?></p>
      <?php elseif (isset($success)): ?>
        <p style="color: lightgreen; text-align: center;"><?php echo $success; ?></p>
      <?php endif; ?>

      <form id="registerForm" method="post" action="">

        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <label for="confirm_password">Confirm Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <label for="security_question">Security Question:</label>
        <select id="security_question" name="security_question" required>
            <option value="What was your childhood nickname?">What was your childhood nickname?</option>
            <option value="What is the name of the street you grew up on?">What is the name of the street you grew up on?</option>
            <option value="What was the name of your first pet?">What was the name of your first pet?</option>
        </select>

        <label for="security_answer">Security Answer:</label>
        <input type="text" id="security_answer" name="security_answer" required>

        <button type="submit">Register</button>
        <a href="login.php" class="back-link">Back to Login</a>
      </form>
    </div>
  </div>
</body>
</html>
