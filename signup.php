<?php
require 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Input validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email address.";
    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters long.";
    } else {
        try {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
            $stmt->execute(['email' => $email]);
            if ($stmt->fetch()) {
                $message = "Email is already registered.";
            } else {
                // Hash the password before storing
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // Use prepared statement to insert user
                $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (:email, :password)");
                $stmt->execute([
                    'email' => $email,
                    'password' => $hashedPassword
                ]);

                $message = "User signed up successfully!";
                header('refresh:2; url=login.php');
            }
        } catch (Exception $e) {
            // Log the error, show generic message
            error_log($e->getMessage());
            $message = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
</head>
<link rel="stylesheet" type="text/css" href="style.css">
<body>

<form method="POST">
    <h2>Signup</h2>

    <?php if ($message): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

  <label>Email:</label><br>
    <input type="text" name="email" required><br><br>

    <label>Password:</label>
    <input type="password" name="password" required>

    <button type="submit">Signup</button>

    <a href="login.php">Go to Login</a>
</form>

</body>

</html>
