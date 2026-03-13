<?php
session_start();
include 'db.php';

if (!isset($_SESSION['buyer_id'])) { header("Location: login.php"); exit(); }

if (isset($_POST['item_id']) && isset($_POST['qty'])) {
    $buyer_id = $_SESSION['buyer_id'];
    $item_id = mysqli_real_escape_string($conn, $_POST['item_id']);
    $qty = (int)$_POST['qty'];
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    // Get material info
    $res = mysqli_query($conn, "SELECT price_per_unit, quantity_available FROM materials WHERE item_id = '$item_id'");
    $item = mysqli_fetch_assoc($res);

    if ($item && $item['quantity_available'] >= $qty) {
        $total = $item['price_per_unit'] * $qty;
        
        $sql = "INSERT INTO orders (buyer_id, item_id, quantity, total_amount, order_status, delivery_address, contact_phone) 
                VALUES ('$buyer_id', '$item_id', '$qty', '$total', 'Pending', '$address', '$phone')";

        if (mysqli_query($conn, $sql)) {
            // Deduct stock
            mysqli_query($conn, "UPDATE materials SET quantity_available = quantity_available - $qty WHERE item_id = '$item_id'");
            echo "<script>alert('Order Placed Successfully!'); window.location.href='my_orders.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Insufficient stock!'); window.location.href='shop.php';</script>";
    }
}
?>