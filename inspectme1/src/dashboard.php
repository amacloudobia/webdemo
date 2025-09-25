<?php
// dashboard.php
if (!isset($_COOKIE['FLAG'])) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h1>Welcome to the Dashboard!</h1>
    <p>Congrats, you've got the flag: </p>
    <a href="index.php">Logout</a>
</body>
</html>