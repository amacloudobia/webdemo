<?php
// src/index.php
// Define the flag
$flag = "cyberstars{c00ki3s_4r3_gr34t}";

// Handle login
if (isset($_POST['username']) && isset($_POST['password'])) {
    if ($_POST['username'] === 'admin' && $_POST['password'] === 'password') {
        // Use rawurlencode to preserve readability in the cookie
        setcookie("FLAG", $flag, time() + (86400 * 30), "/", "", false, true); // HttpOnly flag for security
        // Redirect to dashboard
        header('Location: dashboard.php');
        exit;
    } else {
        $message = "Invalid credentials. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f8ff; margin: 0; padding: 0; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .container { text-align: center; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); }
        h1 { color: #333; } p { color: #555; }
        .form-group { margin: 15px 0; }
        input { width: 80%; padding: 10px; margin: 5px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { padding: 10px 20px; background-color: #007bff; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        .message { margin-top: 15px; color: red; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to our Student Portal!</h1>
        <p>Please login to access your course content</p>
        <form method="POST" action="">
            <div class="form-group">
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit">Login</button>
        </form>
        <!-- user:admin pass:password -->
        <?php if (isset($message)) : ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
    </div>
</body>
</html>
