<?php
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";

    if ($conn->exec($sql)) {
        $message = "The user has registered";
    } else {
        $message = "error: ";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration</title>
</head>
<body>
    <h2>Registration<h2>

    <form method="POST">
        <p>Login:</p>
        <input type="text" name="username" required>

        <p>Password:</p>
        <input type="text" name="password" required>


        <br><br>
        <button type="submit">Register</button>
    </form>

    <p><?php echo $message; ?></p>

    <a href="login.php">Go to login</a>
</body>
</html>
