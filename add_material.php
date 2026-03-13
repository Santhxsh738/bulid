<?php
session_start();
include 'db.php';

// Security: Only allow Admin access
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$msg = "";

if (isset($_POST['add_btn'])) {
    $name = mysqli_real_escape_string($conn, $_POST['item_name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $qty = mysqli_real_escape_string($conn, $_POST['qty']);
    $unit = mysqli_real_escape_string($conn, $_POST['unit']);

    // --- Image Upload Logic Starts ---
    $target_dir = "uploads/";

    // Folder illana create pannum
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $original_name = basename($_FILES["material_img"]["name"]);
    $file_name = time() . "_" . $original_name; // Rename for safety
    $target_file = $target_dir . $file_name;
    
    // Check if file is selected
    if(!empty($original_name)) {
        // Try to move the uploaded file
        if (move_uploaded_file($_FILES["material_img"]["tmp_name"], $target_file)) {
            
            // Success: Insert into database
            $sql = "INSERT INTO materials (item_name, price_per_unit, quantity_available, unit, image) 
                    VALUES ('$name', '$price', '$qty', '$unit', '$file_name')";
            
            if (mysqli_query($conn, $sql)) {
                $msg = "<div class='success'>Material & Photo added successfully!</div>";
            } else {
                $msg = "<div class='error'>Database error: " . mysqli_error($conn) . "</div>";
            }
        } else {
            // Failure: Error moving the file
            $msg = "<div class='error'>Upload Failed! Please manually create a folder named 'uploads' in your project folder.</div>";
        }
    } else {
        $msg = "<div class='error'>Please select an image file first.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Material | BUILD STORE</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { margin: 0; background: #f8f9fa; color: #333; }

        /* Top Navigation Bar */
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
        .nav-links a { color: #adb5bd; text-decoration: none; font-weight: 600; padding: 10px 0; }
        .nav-links a:hover, .nav-links a.active { color: #ffffff; }

        .logout-btn { background: #dc3545; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 14px; }

        /* Form Container */
        .container { max-width: 600px; margin: 50px auto; padding: 0 20px; }
        .form-card {
            background: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #eee;
        }
        h2 { margin: 0 0 25px; font-size: 24px; color: #212529; text-align: center; }

        label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; color: #555; }
        input, select { 
            width: 100%; 
            padding: 12px; 
            margin-bottom: 20px; 
            border: 1px solid #ddd; 
            border-radius: 8px; 
            outline: none;
            font-size: 15px;
        }
        input[type="file"] { border: none; padding: 10px 0; cursor: pointer; }

        .add-btn {
            width: 100%;
            padding: 14px;
            background: #212529;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .add-btn:hover { background: #343a40; }

        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 20px; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>

<nav class="top-nav">
    <div style="display: flex; align-items: center;">
        <div class="logo">BUILD STORE</div>
        <ul class="nav-links" style="margin-left: 50px;">
            <li><a href="admin_home.php">Home</a></li>
            <li><a href="add_material.php" class="active">Add Stock</a></li>
            <li><a href="view_orders.php">View Orders</a></li>
            <li><a href="manage_buyers.php">Buyers</a></li>
        </ul>
    </div>
    <a href="logout.php" class="logout-btn">Logout</a>
</nav>

<div class="container">
    <div class="form-card">
        <h2>Add Stock & Image</h2>
        
        <?php echo $msg; ?>

        <form action="add_material.php" method="POST" enctype="multipart/form-data">
            <label>Material Name</label>
            <input type="text" name="item_name" placeholder="e.g. TATA Steel" required>

            <label>Product Photo</label>
            <input type="file" name="material_img" accept="image/*" required>

            <label>Price per Unit (₹)</label>
            <input type="number" step="0.01" name="price" placeholder="0.00" required>

            <div style="display: flex; gap: 20px;">
                <div style="flex: 1;">
                    <label>Quantity</label>
                    <input type="number" name="qty" required>
                </div>
                <div style="flex: 1;">
                    <label>Unit</label>
                    <select name="unit">
                        <option value="Bags">Bags</option>
                        <option value="Tons">Tons</option>
                        <option value="Pieces">Pieces</option>
                        <option value="Kg">Kg</option>
                    </select>
                </div>
            </div>

            <button type="submit" name="add_btn" class="add-btn">Save to Inventory</button>
        </form>
    </div>
</div>

</body>
</html>