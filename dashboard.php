<?php
session_start();
require 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_email = '';
$user_id = $_SESSION['user_id'];

// Use prepared statement
$stmt = $pdo->prepare("SELECT email FROM users WHERE id = :id");
$stmt->execute(['id' => $user_id]);
$user = $stmt->fetch();

if ($user) {
    $user_email = $user['email'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<link rel="stylesheet" type="text/css" href="style.css">
<body>

<h1>Welcome to my site</h1>
<?php if ($user_email): ?>
    <p>Logged In User: <?php echo htmlspecialchars($user_email); ?></p>
    <a href="logout.php"><button>Logout</button></a>
<?php else: ?>
    <a href="login.php"><button>Login</button></a>
<?php endif; ?>

</body>
</html>
