<?php
// Simple notification system using file-based storage
function sendNotification($type, $ticket_id, $message, $user = '', $targets = array()) {
    if (empty($targets)) {
        $targets = array('RachmanS', 'developer', 'admin_it');
    }
    
    $notification = array(
        'id' => uniqid(),
        'type' => $type,
        'ticket_id' => $ticket_id,
        'message' => $message,
        'user' => $user,
        'timestamp' => time(),
        'targets' => $targets
    );
    
    $file = __DIR__ . '/notifications.json';
    $notifications = array();
    
    if (file_exists($file)) {
        $notifications = json_decode(file_get_contents($file), true) ?: array();
    }
    
    $notifications[] = $notification;
    
    // Keep only last 50 notifications
    if (count($notifications) > 50) {
        $notifications = array_slice($notifications, -50);
    }
    
    file_put_contents($file, json_encode($notifications));
}

function getNotifications($user, $since = 0) {
    $file = __DIR__ . '/notifications.json';
    
    if (!file_exists($file)) {
        return array();
    }
    
    $notifications = json_decode(file_get_contents($file), true) ?: array();
    $result = array();
    $currentTime = time();
    
    // Clean up notifications older than 1 hour
    $cleanedNotifications = array();
    foreach ($notifications as $notification) {
        if (($currentTime - $notification['timestamp']) < 3600) { // 1 hour
            $cleanedNotifications[] = $notification;
        }
    }
    
    // Save cleaned notifications back to file if any were removed
    if (count($cleanedNotifications) < count($notifications)) {
        file_put_contents($file, json_encode($cleanedNotifications));
    }
    
    // Get notifications for user
    foreach ($cleanedNotifications as $notification) {
        if ($notification['timestamp'] > $since && 
            in_array($user, $notification['targets'])) {
            $result[] = $notification;
        }
    }
    
    return $result;
}

function notifyNewTicket($ticket_id, $user_name) {
    sendNotification('new_ticket', $ticket_id, "Tiket baru #$ticket_id dibuat oleh $user_name", $user_name);
}

function notifyTicketTaken($ticket_id, $it_name) {
    sendNotification('ticket_taken', $ticket_id, "Tiket #$ticket_id telah diambil oleh $it_name", $it_name);
}

function notifyTicketResolved($ticket_id, $it_name, $user_creator = '') {
    // Notify IT users
    sendNotification('ticket_resolved', $ticket_id, "Tiket #$ticket_id telah diselesaikan oleh $it_name", $it_name);
    
    // Notify ticket creator
    if ($user_creator) {
        sendNotification('ticket_resolved_user', $ticket_id, "Tiket #$ticket_id Anda telah diselesaikan oleh $it_name", $it_name, array($user_creator));
    }
}

function notifyTicketClosed($ticket_id, $user_name, $it_name) {
    sendNotification('ticket_closed', $ticket_id, "Tiket #$ticket_id telah ditutup oleh $user_name", $user_name);
}

function notifyTicketReopened($ticket_id, $user_name, $it_name) {
    // Notify IT that ticket was reopened
    sendNotification('ticket_reopened', $ticket_id, "Tiket #$ticket_id dibuka kembali oleh $user_name", $user_name);
    
    // Notify the IT handler specifically
    if ($it_name) {
        sendNotification('ticket_reopened_it', $ticket_id, "Tiket #$ticket_id yang Anda tangani dibuka kembali", $user_name, array($it_name));
    }
}

function notifyPrioritySet($ticket_id, $priority, $admin_name) {
    sendNotification('priority_set', $ticket_id, "Tiket #$ticket_id prioritas diset ke $priority oleh $admin_name", $admin_name);
}
?>