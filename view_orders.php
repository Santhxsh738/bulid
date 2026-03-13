<?php
session_start();
include 'db.php';

// Security: Only allow Admin access
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Order Status Update Logic
if (isset($_GET['order_id']) && isset($_GET['status'])) {
    $order_id = (int)$_GET['order_id'];
    $new_status = mysqli_real_escape_string($conn, $_GET['status']);
    
    $update_sql = "UPDATE orders SET order_status = '$new_status' WHERE order_id = $order_id";
    if (mysqli_query($conn, $update_sql)) {
        header("Location: view_orders.php?msg=Status Updated Successfully");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Orders | BUILD STORE ADMIN</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { margin: 0; background: #f8f9fa; color: #333; }

        /* Top Navigation */
        .top-nav {
            background: #212529; color: white;
            display: flex; justify-content: space-between; align-items: center;
            padding: 0 40px; height: 70px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .logo { color: #ffffff; font-weight: 800; font-size: 22px; letter-spacing: 1px; text-decoration: none; }
        .nav-links { display: flex; list-style: none; margin: 0; padding: 0; }
        .nav-links li { margin: 0 15px; }
        .nav-links a { color: #adb5bd; text-decoration: none; font-weight: 600; padding: 10px 0; transition: 0.3s; }
        .nav-links a:hover, .nav-links a.active { color: #ffffff; }

        .logout-btn { background: #dc3545; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 14px; }

        /* Container & Card */
        .container { max-width: 1300px; margin: 50px auto; padding: 0 20px; }
        .table-card {
            background: #ffffff; padding: 30px; border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #eee;
        }
        h2 { margin: 0 0 30px; font-size: 26px; color: #212529; }

        /* Table Styling */
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; background: #fcfcfc; border-bottom: 2px solid #eee; color: #777; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; }
        td { padding: 15px; border-bottom: 1px solid #f1f1f1; font-size: 14px; vertical-align: top; }
        tr:hover { background: #fafafa; }

        /* Address & Contact Styling */
        .info-box { font-size: 13px; color: #555; line-height: 1.6; }
        .info-box strong { color: #212529; display: block; margin-bottom: 4px; font-size: 15px; }
        .contact-pill { display: inline-block; background: #eee; padding: 2px 8px; border-radius: 4px; margin-top: 4px; font-weight: 600; font-size: 11px; }

        /* Status Badges */
        .badge { padding: 6px 14px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; display: inline-block; }
        .Pending { background: #fff3cd; color: #856404; }
        .Shipped { background: #cfe2ff; color: #084298; }
        .Delivered { background: #d1e7dd; color: #0f5132; }

        /* Action Buttons */
        .actions a {
            text-decoration: none; font-size: 11px; font-weight: 700; 
            margin-right: 5px; color: #212529; border: 1px solid #ddd; 
            padding: 5px 10px; border-radius: 4px; transition: 0.2s;
            display: inline-block; margin-bottom: 5px;
        }
        .actions a:hover { background: #212529; color: #fff; border-color: #212529; }
        
        .alert { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
    </style>
</head>
<body>

<nav class="top-nav">
    <div style="display: flex; align-items: center;">
        <a href="admin_home.php" class="logo">BUILD STORE</a>
        <ul class="nav-links" style="margin-left: 50px;">
            <li><a href="admin_home.php">Home</a></li>
            <li><a href="add_material.php">Add Stock</a></li>
            <li><a href="view_materials.php">View Materials</a></li>
            <li><a href="view_orders.php" class="active">View Orders</a></li>
            <li><a href="manage_buyers.php">Buyers</a></li>
        </ul>
    </div>
    <a href="logout.php" class="logout-btn">Logout</a>
</nav>

<div class="container">
    <?php if(isset($_GET['msg'])) echo "<div class='alert'>{$_GET['msg']}</div>"; ?>

    <div class="table-card">
        <h2>Active Customer Orders</h2>
        <table>
            <thead>
                <tr>
                    <th>Order Details</th>
                    <th>Customer & Delivery</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Update Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Fetch orders with buyer and material info
                $sql = "SELECT orders.*, buyers.name as b_name, materials.item_name as m_name 
                        FROM orders 
                        JOIN buyers ON orders.buyer_id = buyers.buyer_id 
                        JOIN materials ON orders.item_id = materials.item_id 
                        ORDER BY orders.order_id DESC";
                
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <tr>
                            <td>
                                <strong>#ORD-<?php echo $row['order_id']; ?></strong><br>
                                <span style="color:#666; font-size:13px;"><?php echo $row['m_name']; ?> (x<?php echo $row['quantity']; ?>)</span><br>
                                <small style="color:#999;"><?php echo date('d M Y, h:i A', strtotime($row['order_date'])); ?></small>
                            </td>
                            <td class="info-box">
                                <strong><?php echo $row['b_name']; ?></strong>
                                <span class="contact-pill">📞 <?php echo $row['contact_phone']; ?></span><br>
                                <div style="margin-top:5px; max-width: 300px;">📍 <?php echo $row['delivery_address']; ?></div>
                            </td>
                            <td style="font-weight: 700; font-size: 16px;">
                                ₹<?php echo number_format($row['total_amount'], 2); ?>
                            </td>
                            <td>
                                <span class="badge <?php echo $row['order_status']; ?>">
                                    <?php echo $row['order_status']; ?>
                                </span>
                            </td>
                            <td class="actions">
                                <a href="view_orders.php?order_id=<?php echo $row['order_id']; ?>&status=Pending">Pending</a>
                                <a href="view_orders.php?order_id=<?php echo $row['order_id']; ?>&status=Shipped">Shipped</a>
                                <a href="view_orders.php?order_id=<?php echo $row['order_id']; ?>&status=Delivered">Delivered</a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center; padding:50px; color:#999;'>No orders found in the system.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>