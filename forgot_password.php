<?php
session_start();
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    if (empty($email)) {
        $error = "Please enter your email address.";
    } else {
        // Check if the email exists in our database
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            // Generate a secure random token and an expiration time (1 hour from now)
            $resetToken = bin2hex(random_bytes(32));
            $resetExpires = date('Y-m-d H:i:s', strtotime('+1 hour'));

            // Update the user record with the token and expiration
            $updateQuery = "UPDATE users SET reset_token = ?, reset_expires = ? WHERE email = ?";
            $stmt = $pdo->prepare($updateQuery);
            $stmt->execute([$resetToken, $resetExpires, $email]);

            // Construct the reset link (Assuming local development environment)
            // Note: In production, this link would be sent via email using a library like PHPMailer.
            $resetLink = "http://localhost/dashboard_project/reset_password.php?token=" . $resetToken;
            
            $success_message = "A password reset link has been generated. <br> 
                                [For Development Testing: <a href='$resetLink'>Click here to reset password</a>]";
        } else {
            // For security reasons, we do not explicitly say "Email not found" to prevent email enumeration attacks
            $success_message = "If an account with that email exists, a reset link has been generated.";
        }
    }
}
?>

<!-- HTML Form would go here -->