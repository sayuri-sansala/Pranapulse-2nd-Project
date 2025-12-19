<?php
// Include the PHPMailer library (change the path if needed)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // If using Composer

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Database connection
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $dbname = 'pranapulse';

    $conn = new mysqli($host, $user, $pass, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Sanitize and collect form data
    $name = $conn->real_escape_string($_POST['name']);
    $address = $conn->real_escape_string($_POST['address']);
    $contact = $conn->real_escape_string($_POST['contact']);
    $supplier_id = (int)$_POST['supplier_id'];
    $product_ids = json_encode($_POST['product_id']);
    $quantities = json_encode($_POST['quantity']);

    // Insert the order into the database
    $sql = "INSERT INTO orders (name, address, contact, supplier_id, product_ids, quantities) 
            VALUES ('$name', '$address', '$contact', '$supplier_id', '$product_ids', '$quantities')";

    if ($conn->query($sql) === TRUE) {
        // Fetch supplier's email
        $supplier_result = $conn->query("SELECT email FROM suppliers WHERE id = $supplier_id");
        $supplier = $supplier_result->fetch_assoc();
        $supplier_email = $supplier['email'];

        // Create the PHPMailer instance
        $mail = new PHPMailer(true);

        try {
            //Server settings
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';  // Set the SMTP server to send through
            $mail->SMTPAuth = true;
            $mail->Username = 'your-email@gmail.com'; // Your Gmail address
            $mail->Password = 'your-email-password'; // Your Gmail password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            //Recipients
            $mail->setFrom('no-reply@yourdomain.com', 'Order System');
            $mail->addAddress($supplier_email); // Supplier's email

            // Content
            $subject = "New Order from $name";
            $message = "Order Details:\n\nName: $name\nAddress: $address\nContact: $contact\n\nProducts Ordered:\n";

            foreach ($_POST['product_id'] as $index => $product_id) {
                $product_name = $conn->query("SELECT name FROM products WHERE id = $product_id")->fetch_assoc()['name'];
                $quantity = $_POST['quantity'][$index];
                $message .= "$product_name - Quantity: $quantity\n";
            }

            $mail->isHTML(false); // Set email format to plain text
            $mail->Subject = $subject;
            $mail->Body    = $message;

            // Send email
            $mail->send();

            // Redirect to a success page
            header('Location: order_confirmation.php');
            exit();
        } catch (Exception $e) {
            echo "Error sending email to supplier: " . $mail->ErrorInfo;
        }
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
