<?php
require_once("../../include/sessionchecker.php");
require_once 'simple_notifications.php';

header('Content-Type: application/json');

if (!isset($_SESSION['login'])) {
    echo json_encode(array('error' => 'Not authenticated'));
    exit;
}

$user = $_SESSION['login'];
$since = isset($_GET['since']) ? intval($_GET['since']) : 0;

// All users can get notifications (IT users and ticket creators)
// No restriction here, let the notification system handle targeting

$notifications = getNotifications($user, $since);

echo json_encode(array(
    'notifications' => $notifications,
    'timestamp' => time()
));
?>