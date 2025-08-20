<?php
include "connection.php";

// Fetch unread notifications
$result = mysqli_query($con, "SELECT * FROM notifications WHERE is_read = FALSE ORDER BY created_at DESC LIMIT 1");

if ($notification = mysqli_fetch_assoc($result)) {
    // Mark notification as read
    mysqli_query($con, "UPDATE notifications SET is_read = TRUE WHERE id = " . $notification['id']);

    // Send response back to AJAX
    echo json_encode([
        'new_notification' => true,
        'message' => $notification['message']
    ]);
} else {
    echo json_encode(['new_notification' => false]);
}
?>
