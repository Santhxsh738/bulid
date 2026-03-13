<?php
session_start();
include 'db.php';
if (!isset($_SESSION['buyer_id'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shop | BUILD STORE</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { margin: 0; background: #f8f9fa; color: #333; }

        /* Navigation */
        .top-nav { background: #212529; color: white; display: flex; justify-content: space-between; align-items: center; padding: 0 40px; height: 70px; }
        .logo { color: #ffffff; font-weight: 800; font-size: 22px; text-decoration: none; }
        .nav-links { display: flex; list-style: none; }
        .nav-links li { margin: 0 15px; }
        .nav-links a { color: #adb5bd; text-decoration: none; font-weight: 600; }
        .nav-links a.active { color: #ffffff; }

        /* Product Grid */
        .container { max-width: 1200px; margin: 50px auto; padding: 0 20px; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; }
        .product-card { background: #fff; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #eee; text-align: center; transition: 0.3s; }
        .product-card:hover { transform: translateY(-8px); }
        .product-img { width: 100%; height: 200px; object-fit: cover; }
        .product-info { padding: 20px; }
        .buy-btn { width: 100%; padding: 12px; background: #212529; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; }

        /* --- MODERN MODAL STYLES --- */
        .modal {
            display: none; 
            position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.6); backdrop-filter: blur(5px);
        }
        .modal-content {
            background-color: #fff; margin: 10% auto; padding: 30px;
            border-radius: 15px; width: 400px; box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            position: relative; animation: slideDown 0.3s ease;
        }
        @keyframes slideDown { from { transform: translateY(-50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        
        .close-btn { position: absolute; right: 20px; top: 15px; font-size: 24px; cursor: pointer; color: #888; }
        .modal h3 { margin-top: 0; color: #212529; }
        
        .modal-form label { display: block; margin: 15px 0 5px; font-weight: 600; font-size: 14px; text-align: left; }
        .modal-form input, .modal-form textarea {
            width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 15px;
        }
        .confirm-btn { width: 100%; padding: 14px; background: #212529; color: white; border: none; border-radius: 8px; font-weight: bold; margin-top: 20px; cursor: pointer; }
    </style>
</head>
<body>

<nav class="top-nav">
    <div style="display: flex; align-items: center;">
        <a href="buyer_home.php" class="logo">BUILD STORE</a>
        <ul class="nav-links" style="margin-left: 50px;">
            <li><a href="buyer_home.php">Home</a></li>
            <li><a href="shop.php" class="active">Shop</a></li>
            <li><a href="my_orders.php">My Orders</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <div class="product-grid">
        <?php
        $sql = "SELECT * FROM materials WHERE quantity_available > 0 ORDER BY item_id DESC";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            $img = !empty($row['image']) ? "uploads/".$row['image'] : "uploads/default.jpg";
        ?>
        <div class="product-card">
            <img src="<?php echo $img; ?>" class="product-img">
            <div class="product-info">
                <div style="font-size: 18px; font-weight: 700;"><?php echo $row['item_name']; ?></div>
                <div style="color:#28a745; font-weight: 800; font-size: 20px; margin: 10px 0;">₹<?php echo number_format($row['price_per_unit'], 2); ?></div>
                <button onclick="openModal(<?php echo $row['item_id']; ?>, '<?php echo $row['item_name']; ?>')" class="buy-btn">Order Now</button>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<div id="orderModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <h3 id="modal_title">Order Material</h3>
        <p id="item_display" style="color: #666; font-size: 14px;"></p>
        
        <form action="place_order_logic.php" method="POST" class="modal-form">
            <input type="hidden" name="item_id" id="modal_item_id">
            
            <label>Quantity</label>
            <input type="number" name="qty" placeholder="Enter quantity" required min="1">
            
            <label>Contact Phone</label>
            <input type="text" name="phone" placeholder="Your phone number" required>
            
            <label>Delivery Address</label>
            <textarea name="address" rows="3" placeholder="Enter full address" required></textarea>
            
            <button type="submit" name="buy_now" class="confirm-btn">Confirm Order</button>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById("orderModal");

    function openModal(id, name) {
        document.getElementById("modal_item_id").value = id;
        document.getElementById("item_display").innerText = "Ordering: " + name;
        modal.style.display = "block";
    }

    function closeModal() {
        modal.style.display = "none";
    }

    // Close modal if user clicks outside of it
    window.onclick = function(event) {
        if (event.target == modal) {
            closeModal();
        }
    }
</script>

</body>
</html>