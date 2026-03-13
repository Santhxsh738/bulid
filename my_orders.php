<?php
session_start();
include 'db.php';

// Security: Buyer login check
if (!isset($_SESSION['buyer_id'])) {
    header("Location: login.php");
    exit();
}

$buyer_id = $_SESSION['buyer_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders | BUILD STORE</title>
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
        .logo { color: #ffffff; font-weight: 800; font-size: 22px; letter-spacing: 1px; text-decoration: none; }
        .nav-links { display: flex; list-style: none; margin: 0; padding: 0; }
        .nav-links li { margin: 0 15px; }
        .nav-links a { color: #adb5bd; text-decoration: none; font-weight: 600; padding: 10px 0; transition: 0.3s; }
        .nav-links a:hover, .nav-links a.active { color: #ffffff; }

        .logout-btn { background: #dc3545; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 14px; }

        /* Container */
        .container { max-width: 1100px; margin: 60px auto; padding: 0 20px; }
        .order-card {
            background: #ffffff; padding: 30px; border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #eee;
        }
        h2 { margin: 0 0 30px; font-size: 26px; color: #212529; }

        /* Table Design */
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; background: #fcfcfc; border-bottom: 2px solid #eee; color: #9da4ab; text-transform: uppercase; font-size: 12px; letter-spacing: 1px; }
        td { padding: 18px 15px; border-bottom: 1px solid #f1f1f1; font-size: 15px; }
        
        .item-info img { width: 50px; height: 50px; border-radius: 6px; object-fit: cover; margin-right: 15px; vertical-align: middle; }
        
        /* Status Badges */
        .badge { padding: 6px 14px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .Pending { background: #fff3cd; color: #856404; }
        .Shipped { background: #cfe2ff; color: #084298; }
        .Delivered { background: #d1e7dd; color: #0f5132; }

        .empty-msg { text-align: center; padding: 50px; color: #999; }
    </style>
</head>
<body>

<nav class="top-nav">
    <div style="display: flex; align-items: center;">
        <a href="buyer_home.php" class="logo">BUILD STORE</a>
        <ul class="nav-links" style="margin-left: 50px;">
            <li><a href="buyer_home.php">Home</a></li>
            <li><a href="shop.php">Shop Materials</a></li>
            <li><a href="my_orders.php" class="active">My Orders</a></li>
        </ul>
    </div>
    <a href="logout.php" class="logout-btn">Logout</a>
</nav>

<div class="container">
    <div class="order-card">
        <h2>Your Purchase History</h2>
        
        <table>
            <thead>
                <tr>
                    <th>Material</th>
                    <th>Date</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Fetch only this buyer's orders
                $sql = "SELECT orders.*, materials.item_name, materials.image 
                        FROM orders 
                        JOIN materials ON orders.item_id = materials.item_id 
                        WHERE orders.buyer_id = '$buyer_id' 
                        ORDER BY orders.order_id DESC";
                
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $img_path = !empty($row['image']) ? "uploads/" . $row['image'] : "uploads/default.jpg";
                        ?>
                        <tr>
                            <td class="item-info">
                                <img src="<?php echo $img_path; ?>" alt="">
                                <strong><?php echo $row['item_name']; ?></strong>
                            </td>
                            <td><?php echo date('d M Y', strtotime($row['order_date'])); ?></td>
                            <td><?php echo $row['quantity']; ?></td>
                            <td style="font-weight: 700;">₹<?php echo number_format($row['total_amount'], 2); ?></td>
                            <td>
                                <span class="badge <?php echo $row['order_status']; ?>">
                                    <?php echo $row['order_status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='5' class='empty-msg'>You haven't placed any orders yet. <a href='shop.php'>Start Shopping</a></td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>