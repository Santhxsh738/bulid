<?php
session_start();
include 'db.php'; // Make sure this file exists with your database connection

$error_message = "";

if (isset($_POST['login_btn'])) {
    $user_input = mysqli_real_escape_string($conn, $_POST['email_or_user']);
    $password = $_POST['password'];

    // 1. CHECK ADMIN TABLE (Plain Text - admin/admin)
    $admin_query = "SELECT * FROM users WHERE username = '$user_input' LIMIT 1";
    $admin_res = mysqli_query($conn, $admin_query);

    if (mysqli_num_rows($admin_res) > 0) {
        $admin = mysqli_fetch_assoc($admin_res);
        
        // Plain text check for admin
        if ($password == $admin['password']) {
            $_SESSION['admin_id'] = $admin['user_id'];
            $_SESSION['admin_name'] = $admin['username'];
            header("Location: admin_home.php");
            exit();
        }
    }

    // 2. CHECK BUYER TABLE (Hashed - for registered users)
    $buyer_query = "SELECT * FROM buyers WHERE email = '$user_input' LIMIT 1";
    $buyer_res = mysqli_query($conn, $buyer_query);

    if (mysqli_num_rows($buyer_res) > 0) {
        $buyer = mysqli_fetch_assoc($buyer_res);
        
        // Hashed check for buyers who registered via register.php
        if (password_verify($password, $buyer['password'])) {
            $_SESSION['buyer_id'] = $buyer['buyer_id'];
            $_SESSION['buyer_name'] = $buyer['name'];
            header("Location: buyer_home.php");
            exit();
        }
    }

    $error_message = "Invalid Username or Password!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Construction Materials</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { 
            background: #e9ecef; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .login-box { 
            background: #fff; 
            padding: 40px; 
            border-radius: 12px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
            width: 100%; 
            max-width: 400px; 
        }
        h2 { text-align: center; color: #333; margin-bottom: 25px; border-bottom: 2px solid #f39c12; padding-bottom: 10px; }
        .input-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; color: #666; font-size: 14px; font-weight: bold; }
        input { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ddd; 
            border-radius: 6px; 
            outline: none; 
            transition: 0.3s;
        }
        input:focus { border-color: #f39c12; box-shadow: 0 0 5px rgba(243, 156, 18, 0.3); }
        .login-btn { 
            width: 100%; 
            padding: 12px; 
            background: #f39c12; 
            border: none; 
            color: white; 
            font-size: 16px; 
            font-weight: bold; 
            border-radius: 6px; 
            cursor: pointer; 
            transition: 0.3s;
        }
        .login-btn:hover { background: #e67e22; }
        .error { 
            background: #f8d7da; 
            color: #721c24; 
            padding: 10px; 
            border-radius: 4px; 
            text-align: center; 
            margin-bottom: 20px; 
            font-size: 14px;
        }
        .footer-links { text-align: center; margin-top: 20px; font-size: 14px; }
        .footer-links a { color: #3498db; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="login-box">
    <h2>BuildStore Login</h2>

    <?php if($error_message != ""): ?>
        <div class="error"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <div class="input-group">
            <label>Username / Email</label>
            <input type="text" name="email_or_user" placeholder="admin or your email" required>
        </div>
        
        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required>
        </div>

        <button type="submit" name="login_btn" class="login-btn">LOGIN</button>
    </form>

    <div class="footer-links">
        <p>Buying materials? <a href="register.php">Create Buyer Account</a></p>
    </div>
</div>

</body>
</html>