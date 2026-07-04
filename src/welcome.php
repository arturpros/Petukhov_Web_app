<?php
if (!isset($_COOKIE["logged_in"]) || $_COOKIE["logged_in"] !== "1") {
   header("Location: login.php");
   exit;
}

$username = $_COOKIE["username"] ?? "user";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
</head>
<body>
    <h2>Hello, <?php echo htmlspecialchars($username); ?></h2>
</body>
</html>
