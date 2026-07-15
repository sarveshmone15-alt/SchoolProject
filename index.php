<?php
session_start();
$admin_user = "admin";
$admin_pass = "shanta123";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST['username'] == $admin_user && $_POST['password'] == $admin_pass) {
        $_SESSION['user'] = $_POST['username'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shantadurga HSSC School - Login</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 340px; text-align: center; }
        h2 { color: #0078d4; margin-bottom: 5px; font-size: 22px; }
        h4 { color: #666; margin-top: 0; margin-bottom: 20px; font-weight: normal; }
        input[type="text"], input[type="password"] { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-size: 14px; }
        button { width: 100%; padding: 12px; background-color: #0078d4; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background-color: #005a9e; }
        .error { color: #d83b01; font-size: 14px; margin-bottom: 10px; background: #fde7e9; padding: 8px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Shantadurga HSSC School</h2>
        <h4>Software Portal Login</h4>
        <?php if($error) { echo "<p class='error'>$error</p>"; } ?>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Enter Username" required>
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit">Secure Login</button>
        </form>
    </div>
</body>
</html>
