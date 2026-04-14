<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Building a Dynamic Form with PHP</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <div class="container">
        <h1>Building a Dynamic Form with PHP</h1>
        <p>Michael Johnson</p>
        <p>04/13/2026</p>
        
        <!-- Form using POST method, submits to confirm.php -->
        <form action="confirm.php" method="POST">
            
            <!-- Name field -->
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>
            </div>
            
            <!-- Email field - required with email type validation -->
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <!-- Purpose of visit dropdown selector -->
            <div class="form-group">
                <label for="purpose">What's the purpose of your visit?</label>
                <select id="purpose" name="purpose" required>
                    <option value="">Select an option</option>
                    <option value="billing">Billing</option>
                    <option value="account">Account</option>
                    <option value="troubleshooting">Troubleshooting</option>
                    <option value="other">Other</option>
                </select>
            </div>
            
            <!-- Message textarea with minlength=5 and maxlength=200 -->
            <div class="form-group">
                <label for="message">Message:</label>
                <textarea id="message" name="message" rows="5" 
                          minlength="5" maxlength="200" required></textarea>
                <small>Minimum 5 characters, maximum 200 characters</small>
            </div>
            
            <!-- Submit button -->
            <div class="form-group">
                <input type="submit" value="Submit">
            </div>
        </form>
    </div>
</body>
</html>