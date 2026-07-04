<?php
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT id, username, password FROM users WHERE username = '$username' AND password = '$password'LIMIT 1";

    $result = $conn->query($sql);
    $row = $result ? $result->fetchArray(SQLITE3_ASSOC) : false;

    if ($row) {
        setcookie("logged_in", "1", time() + 3600, "/");
        setcookie("username", $row["username"], time() + 3600, "/");

        header("Location: welcome.php");
        exit;
    } else  {
        $message = "invalid username or password";
    }
}
?>


<!DOCTYPE html>
<html lang ="en">
<head>
    <meta charset="UTF-8">
    <title>Authorization</title>
</head>
<body>
    <h2>Authorization</h2>

    <form method="POST">
        <p>Login:</p>
        <input type="text" name="username" required>

        <p>Password:</p>
        <input type="text" name="password" required>

        <br><br>
        <button type="submit">Log in</button>
    </form>

    <p><?php echo $message; ?></p>

    <a href="register.php">Registration</a>
</body>
</html>


