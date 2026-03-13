<?php
session_start();
include 'db.php';

// Security: Admin login check
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home | BUILD STORE ADMIN</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { margin: 0; background: #f8f9fa; color: #333; }

        /* Top Navigation */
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
        .logo { color: #ffffff; font-weight: 800; font-size: 22px; letter-spacing: 1px; text-decoration: none; }
        .nav-links { display: flex; list-style: none; margin: 0; padding: 0; }
        .nav-links li { margin: 0 15px; }
        .nav-links a { color: #adb5bd; text-decoration: none; font-weight: 600; padding: 10px 0; transition: 0.3s; }
        .nav-links a:hover, .nav-links a.active { color: #ffffff; }

        .logout-btn { background: #dc3545; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 14px; }

        /* Main Content */
        .container { max-width: 1200px; margin: 60px auto; padding: 0 20px; }
        .welcome-section { margin-bottom: 40px; }
        .welcome-section h1 { margin: 0; font-size: 28px; color: #212529; }
        
        /* Stats Grid */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        .stat-card {
            background: #ffffff; 
            padding: 50px 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            text-align: center;
            border: 1px solid #eee;
            transition: 0.3s;
        }
        .stat-card:hover { transform: translateY(-8px); box-shadow: 0 12px 25px rgba(0,0,0,0.1); }
        .stat-val { font-size: 54px; font-weight: 800; color: #212529; margin-top: 10px; }
        .stat-label { color: #9da4ab; text-transform: uppercase; font-size: 13px; font-weight: 700; letter-spacing: 2px; }
    </style>
</head>
<body>

<nav class="top-nav">
    <div style="display: flex; align-items: center;">
        <a href="admin_home.php" class="logo">BUILD STORE</a>
        <ul class="nav-links" style="margin-left: 50px;">
            <li><a href="admin_home.php" class="active">Home</a></li>
            <li><a href="add_material.php">Add Stock</a></li>
            <li><a href="view_materials.php">View Materials</a></li>
            <li><a href="view_orders.php">View Orders</a></li>
            <li><a href="manage_buyers.php">Buyers</a></li>
        </ul>
    </div>
    <a href="logout.php" class="logout-btn">Logout</a>
</nav>

<div class="container">
    <div class="welcome-section">
        <h1>Welcome Back, Admin</h1>
        <p>Overview of your construction business performance.</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Materials</div>
            <div class="stat-val"><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT * FROM materials")); ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Registered Buyers</div>
            <div class="stat-val"><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT * FROM buyers")); ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Pending Orders</div>
            <div class="stat-val"><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders WHERE order_status='Pending'")); ?></div>
        </div>
    </div>
</div>

</body>
</html>