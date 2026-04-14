<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Confirmation</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <div class="container">
        <h1>Building a Dynamic Form with PHP</h1>
        <p>Michael Johnson</p>
        <p>04/13/2026</p>
        
        <?php
        // Check if form has been submitted
        // This block verifies that the request came from POST method
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Store submitted data in PHP variables   
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $purpose = $_POST['purpose'] ?? '';
            $message = $_POST['message'] ?? '';
            
            // Trim function to remove unnecessary whitespace
            $name = trim($name);
            $email = trim($email);
            $purpose = trim($purpose);
            $message = trim($message);
            
            // Sanitize email input
            // FILTER_SANITIZE_EMAIL removes illegal characters from email
            $email = filter_var($email, FILTER_SANITIZE_EMAIL);
            
            // Validation: Check if any fields are empty
            // Also check min/max length for message field
            $errors = [];
            
            if (empty($name)) {
                $errors[] = "Name is required.";
            }
            
            if (empty($email)) {
                $errors[] = "Email is required.";
            }
            
            if (empty($purpose)) {
                $errors[] = "Purpose of visit is required.";
            }
            
            if (empty($message)) {
                $errors[] = "Message is required.";
            } elseif (strlen($message) < 5) {
                $errors[] = "Message must be at least 5 characters long.";
            } elseif (strlen($message) > 200) {
                $errors[] = "Message cannot exceed 200 characters.";
            }
            
            // Display appropriate message based on validation
            if (!empty($errors)) {
                // ERROR CASE: Display all validation errors
                echo '<div class="error">';
                echo '<strong>Please fix the following errors:</strong><ul>';
                foreach ($errors as $error) {
                    echo '<li>' . htmlspecialchars($error) . '</li>';
                }
                echo '</ul></div>';
            } else {
                // SUCCESS CASE: Create confirmation message
                echo '<div class="success">';
                echo '<strong>Thank you for contacting us!</strong> Your message has been received.';
                echo '</div>';
                
                // Display submitted values
                echo '<div class="confirmation-details">';
                echo '<h2>Submitted Details:</h2>';
                echo '<p><strong>Name:</strong> ' . htmlspecialchars($name) . '</p>';
                echo '<p><strong>Email:</strong> ' . htmlspecialchars($email) . '</p>';
                echo '<p><strong>Purpose of Visit:</strong> ' . htmlspecialchars($purpose) . '</p>';
                echo '<p><strong>Message:</strong> ' . nl2br(htmlspecialchars($message)) . '</p>';
                echo '</div>';
            }
            
        } else {
            // If someone tries to access confirm.php directly without POST
            echo '<div class="error">';
            echo '<strong>Error:</strong> Please submit the form first.';
            echo '</div>';
            echo '<p><a href="index.php">Go back to the form</a></p>';
        }
        ?>
        
        <!-- Link back to the form -->
        <p><a href="index.php">← Back to form</a></p>
    </div>
</body>
</html>