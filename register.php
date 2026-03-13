<?php
include 'db.php'; // Database connection

$message = "";
$msg_class = "";

if (isset($_POST['register_btn'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    // Hash the password for security
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists
    $check_email = mysqli_query($conn, "SELECT * FROM buyers WHERE email = '$email'");
    
    if (mysqli_num_rows($check_email) > 0) {
        $message = "Email already registered!";
        $msg_class = "error";
    } else {
        $sql = "INSERT INTO buyers (name, email, phone, address, password) 
                VALUES ('$name', '$email', '$phone', '$address', '$password')";

        if (mysqli_query($conn, $sql)) {
            $message = "Registration Successful! <a href='login.php'>Login here</a>";
            $msg_class = "success";
        } else {
            $message = "Error: " . mysqli_error($conn);
            $msg_class = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Construction Materials</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { 
            background: #e9ecef; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            margin: 0; 
            padding: 20px 0;
        }
        .register-box { 
            background: #fff; 
            padding: 30px 40px; 
            border-radius: 12px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
            width: 100%; 
            max-width: 450px; 
        }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        .input-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #666; font-size: 14px; }
        input, textarea { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid #ddd; 
            border-radius: 6px; 
            outline: none; 
            transition: 0.3s;
        }
        input:focus, textarea:focus { border-color: #f39c12; }
        textarea { height: 80px; resize: none; }
        .reg-btn { 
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
            margin-top: 10px;
        }
        .reg-btn:hover { background: #e67e22; }
        .msg { 
            padding: 10px; 
            border-radius: 4px; 
            text-align: center; 
            margin-bottom: 20px; 
            font-size: 14px;
        }
        .error { background: #f8d7da; color: #721c24; }
        .success { background: #d4edda; color: #155724; }
        .footer-links { text-align: center; margin-top: 20px; font-size: 14px; }
        .footer-links a { color: #3498db; text-decoration: none; }
    </style>
</head>
<body>

<div class="register-box">
    <h2>Buyer Registration</h2>

    <?php if($message != ""): ?>
        <div class="msg <?php echo $msg_class; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <form action="register.php" method="POST">
        <div class="input-group">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="Enter your full name" required>
        </div>

        <div class="input-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="input-group">
            <label>Phone Number</label>
            <input type="text" name="phone" placeholder="Enter your mobile number" required>
        </div>

        <div class="input-group">
            <label>Delivery Address</label>
            <textarea name="address" placeholder="Enter your full address" required></textarea>
        </div>
        
        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Create a password" required>
        </div>

        <button type="submit" name="register_btn" class="reg-btn">Create Account</button>
    </form>

    <div class="footer-links">
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</div>

</body>
</html>