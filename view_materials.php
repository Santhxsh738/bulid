<?php
session_start();
include 'db.php';

// Security: Only allow Admin access
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// DELETE LOGIC
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    
    // First, get the image name to delete it from the folder too
    $img_res = mysqli_query($conn, "SELECT image FROM materials WHERE item_id = $id");
    $img_data = mysqli_fetch_assoc($img_res);
    $file_path = "uploads/" . $img_data['image'];

    // Delete from Database
    $sql = "DELETE FROM materials WHERE item_id = $id";
    if (mysqli_query($conn, $sql)) {
        // Delete the physical file from uploads folder
        if (file_exists($file_path) && $img_data['image'] != 'default.jpg') {
            unlink($file_path);
        }
        header("Location: view_materials.php?msg=deleted");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Materials | BUILD STORE</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { margin: 0; background: #f8f9fa; color: #333; }

        .top-nav {
            background: #212529; color: white;
            display: flex; justify-content: space-between; align-items: center;
            padding: 0 40px; height: 70px;
        }
        .logo { color: #ffffff; font-weight: 800; font-size: 22px; text-decoration: none; }
        .nav-links { display: flex; list-style: none; margin: 0; padding: 0; }
        .nav-links li { margin: 0 15px; }
        .nav-links a { color: #adb5bd; text-decoration: none; font-weight: 600; }
        .nav-links a.active { color: #ffffff; }

        .container { max-width: 1200px; margin: 50px auto; padding: 0 20px; }
        .table-card {
            background: #ffffff; padding: 30px; border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #eee;
        }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; background: #fcfcfc; border-bottom: 2px solid #eee; color: #777; font-size: 13px; text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid #f1f1f1; font-size: 15px; }
        
        .thumb { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd; }
        .btn-delete {
            background: #dc3545; color: white; padding: 8px 15px;
            text-decoration: none; border-radius: 5px; font-size: 13px; font-weight: 600;
        }
        .btn-delete:hover { background: #c82333; }
        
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
            <li><a href="view_materials.php" class="active">View Materials</a></li>
            <li><a href="view_orders.php">View Orders</a></li>
            <li><a href="manage_buyers.php">Buyers</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <?php if(isset($_GET['msg'])) echo "<div class='alert'>Material removed successfully!</div>"; ?>

    <div class="table-card">
        <h2>Material Inventory</h2>
        <table>
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Material Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM materials ORDER BY item_id DESC";
                $result = mysqli_query($conn, $sql);
                while($row = mysqli_fetch_assoc($result)) {
                    $img = !empty($row['image']) ? "uploads/".$row['image'] : "uploads/default.jpg";
                ?>
                <tr>
                    <td><img src="<?php echo $img; ?>" class="thumb"></td>
                    <td><strong><?php echo $row['item_name']; ?></strong></td>
                    <td>₹<?php echo number_format($row['price_per_unit'], 2); ?></td>
                    <td><?php echo $row['quantity_available'] . " " . $row['unit']; ?></td>
                    <td>
                        <a href="view_materials.php?delete_id=<?php echo $row['item_id']; ?>" 
                           class="btn-delete" 
                           onclick="return confirm('Are you sure you want to delete this material?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>