<?php
session_start();
include 'db.php';

// Security: Only allow Admin access
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Logic to delete a buyer
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM buyers WHERE buyer_id = $id");
    header("Location: manage_buyers.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Buyers | BUILD STORE</title>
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
        .logo { color: #ffffff; font-weight: 800; font-size: 22px; letter-spacing: 1px; }
        .nav-links { display: flex; list-style: none; margin: 0; padding: 0; }
        .nav-links li { margin: 0 15px; }
        .nav-links a { color: #adb5bd; text-decoration: none; font-weight: 600; padding: 10px 0; transition: 0.3s; }
        .nav-links a:hover, .nav-links a.active { color: #ffffff; }

        .logout-btn { background: #dc3545; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 14px; }

        /* Main Table Container */
        .container { max-width: 1200px; margin: 50px auto; padding: 0 20px; }
        .table-wrapper {
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border: 1px solid #eee;
        }
        h2 { margin: 10px 0 30px 10px; font-size: 24px; color: #212529; }

        /* Normal Table Styling */
        table { width: 100%; border-collapse: collapse; }
        th { 
            text-align: left; 
            padding: 15px; 
            background-color: #fcfcfc;
            border-bottom: 2px solid #eee; 
            color: #777; 
            font-size: 13px; 
            text-transform: uppercase; 
            letter-spacing: 1px;
        }
        td { padding: 18px 15px; border-bottom: 1px solid #f1f1f1; font-size: 14px; }
        tr:hover { background-color: #f9f9f9; }

        .delete-btn {
            color: #dc3545;
            text-decoration: none;
            font-weight: 600;
            padding: 5px 10px;
            border: 1px solid #dc3545;
            border-radius: 4px;
            font-size: 12px;
            transition: 0.2s;
        }
        .delete-btn:hover { background: #dc3545; color: #fff; }
    </style>
</head>
<body>

<nav class="top-nav">
    <div style="display: flex; align-items: center;">
        <div class="logo">BUILD STORE</div>
        <ul class="nav-links" style="margin-left: 50px;">
            <li><a href="admin_home.php">Home</a></li>
            <li><a href="add_material.php">Add Stock</a></li>
            <li><a href="view_orders.php">View Orders</a></li>
            <li><a href="manage_buyers.php" class="active">Buyers</a></li>
        </ul>
    </div>
    <a href="logout.php" class="logout-btn">Logout</a>
</nav>

<div class="container">
    <div class="table-wrapper">
        <h2>Customer Database</h2>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email Address</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM buyers ORDER BY buyer_id DESC";
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>#{$row['buyer_id']}</td>";
                        echo "<td><strong>{$row['name']}</strong></td>";
                        echo "<td>{$row['email']}</td>";
                        echo "<td>{$row['phone']}</td>";
                        echo "<td>{$row['address']}</td>";
                        echo "<td>
                                <a href='manage_buyers.php?delete_id={$row['buyer_id']}' 
                                   class='delete-btn' 
                                   onclick='return confirm(\"Remove this customer?\")'>Delete</a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center; padding:40px; color:#999;'>No customers registered yet.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>