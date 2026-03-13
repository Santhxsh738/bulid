<?php
session_start();
include 'db.php';

// Security: If not logged in as a Buyer, go to login
if (!isset($_SESSION['buyer_id'])) {
    header("Location: login.php");
    exit();
}

$buyer_id = $_SESSION['buyer_id'];
$buyer_name = $_SESSION['buyer_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home | BUILD STORE</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { margin: 0; background: #f8f9fa; color: #333; }

        /* Clean Top Navigation */
        .top-nav {
            background: #212529; 
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 40px;
            height: 70px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .logo {
            color: #ffffff; 
            font-weight: 800;
            font-size: 22px;
            letter-spacing: 1px;
            text-decoration: none;
        }
        .nav-links { display: flex; list-style: none; margin: 0; padding: 0; }
        .nav-links li { margin: 0 15px; }
        .nav-links a {
            color: #adb5bd;
            text-decoration: none;
            font-weight: 600;
            padding: 10px 0;
            transition: 0.3s;
        }
        .nav-links a:hover, .nav-links a.active { 
            color: #ffffff; 
        }

        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        /* Hero / Welcome Section */
        .container { max-width: 1200px; margin: 60px auto; padding: 0 20px; }
        .welcome-card {
            background: #ffffff;
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            text-align: center;
            border: 1px solid #eee;
        }
        .welcome-card h1 { margin: 0; font-size: 32px; color: #212529; }
        .welcome-card p { color: #6c757d; margin: 15px 0 30px; font-size: 18px; }

        /* Action Buttons */
        .action-btns { display: flex; justify-content: center; gap: 20px; }
        .btn {
            padding: 15px 35px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.3s;
        }
        .btn-primary { background: #212529; color: white; }
        .btn-primary:hover { background: #343a40; }
        .btn-outline { border: 2px solid #212529; color: #212529; }
        .btn-outline:hover { background: #f8f9fa; }

        /* Personal Stats Area */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 50px;
        }
        .stat-box {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .stat-box h3 { font-size: 14px; color: #9da4ab; text-transform: uppercase; letter-spacing: 1px; margin: 0; }
        .stat-box p { font-size: 36px; font-weight: 800; color: #212529; margin: 10px 0 0; }
    </style>
</head>
<body>

<nav class="top-nav">
    <div style="display: flex; align-items: center;">
        <a href="buyer_home.php" class="logo">BUILD STORE</a>
        <ul class="nav-links" style="margin-left: 50px;">
            <li><a href="buyer_home.php" class="active">Home</a></li>
            <li><a href="shop.php">Shop Materials</a></li>
            <li><a href="my_orders.php">My Orders</a></li>
        </ul>
    </div>
    <div>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="welcome-card">
        <h1>Hello, <?php echo $buyer_name; ?>!</h1>
        <p>Your one-stop destination for high-quality building materials.</p>
        
        <div class="action-btns">
            <a href="shop.php" class="btn btn-primary">Start Shopping</a>
            <a href="my_orders.php" class="btn btn-outline">View My Orders</a>
        </div>
    </div>

    <div class="stats-row">
        <div class="stat-box">
            <h3>Your Total Orders</h3>
            <?php 
                $count_orders = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders WHERE buyer_id = '$buyer_id'"));
                echo "<p>$count_orders</p>";
            ?>
        </div>
        <div class="stat-box">
            <h3>Pending Deliveries</h3>
            <?php 
                $count_pending = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders WHERE buyer_id = '$buyer_id' AND order_status = 'Pending'"));
                echo "<p>$count_pending</p>";
            ?>
        </div>
        <div class="stat-box">
            <h3>Account Status</h3>
            <p style="font-size: 24px; color: #28a745;">Active</p>
        </div>
    </div>
</div>

</body>
</html>