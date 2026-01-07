<?php
/**
 * Create a notification helper function
 * Include this file in update_order_status.php
 */

function createOrderNotification($conn, $user_id, $order_id, $new_status, $shop_name = '') {
    // Check if user has notifications enabled
    $check_stmt = $conn->prepare("SELECT notifications_enabled FROM users WHERE uid = ?");
    $check_stmt->bind_param("i", $user_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        if (intval($row['notifications_enabled']) !== 1) {
            return false; // User has disabled notifications
        }
    }
    
    // Build notification title and message based on status
    $title = '';
    $message = '';
    
    switch (strtoupper($new_status)) {
        case 'PLACED':
            $title = 'Order Placed!';
            $message = "Your order #$order_id has been placed successfully" . ($shop_name ? " at $shop_name" : "") . ".";
            break;
        case 'PACKING':
            $title = 'Order Being Packed';
            $message = "Your order #$order_id is now being packed and will be ready soon.";
            break;
        case 'READY':
            $title = 'Order Ready!';
            $message = "Your order #$order_id is ready for pickup/delivery.";
            break;
        case 'DELIVERED':
            $title = 'Order Completed!';
            $message = "Your order #$order_id has been delivered. Thank you for shopping with us!";
            break;
        case 'CANCELLED':
            $title = 'Order Cancelled';
            $message = "Your order #$order_id has been cancelled.";
            break;
        default:
            $title = 'Order Update';
            $message = "Your order #$order_id status has been updated to $new_status.";
    }
    
    // Insert notification
    $stmt = $conn->prepare("INSERT INTO notifications (user_id, order_id, title, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $user_id, $order_id, $title, $message);
    
    return $stmt->execute();
}
?>
