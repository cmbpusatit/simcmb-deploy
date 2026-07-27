<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/sessioninfo.php");  

$s_user = $_SESSION['login'];  
// echo $s_user;

$s_panggilan = $_SESSION['panggilan'];  
$s_unit = $_SESSION['unit'];    
OpenDb();   

// Role ID untuk IT
$it_role_ids = array('1000');
$is_it_user = in_array($_SESSION['role_id'], $it_role_ids);
// Determine page to load
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$allowed_pages = array('form', 'tampil_data_tabel', 'dashboard');

if (!in_array($page, $allowed_pages)) {
    $page = 'dashboard';
}

// Check permissions
$can_access = false;
if ($page == 'form') {
    $can_access = !in_array($_SESSION['login'], array('developer', 'admin_it'));
} elseif ($page == 'tampil_data_tabel') {
    $can_access = true; // All users can access
} elseif ($page == 'dashboard') {
    $can_access = in_array($_SESSION['login'], array('developer', 'admin_it', 'RachmanS'));
}

if (!$can_access) {
    $page = 'tampil_data_tabel'; // Default fallback
}
?>

<html xmlns="http://www.w3.org/1999/xhtml">   
<head>   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Ticketing IT System</title>   
<link href="../../images/assyifa.jpg" rel="shortcut icon" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script language="JavaScript">
function logout() {
    if (confirm("Anda yakin akan menutup Aplikasi SIM ini?")) {
        document.location.href = "/erp/logout.php";
    }
}
</script>
<style type="text/css">  
:root {
  --status-open: #b8860b;
  --status-waiting: #5f9ea0;
  --status-progress: #6b8e23;
  --status-resolved: #cd5c5c;
  --status-closed: #708090;
  --priority-low: #6b8e23;
  --priority-medium: #b8860b;
  --priority-high: #cd853f;
  --priority-urgent: #cd5c5c;
}
body { background: #f8f9fa; }
.status-open { background-color: rgba(184, 134, 11, 0.1); }
.status-waiting { background-color: rgba(95, 158, 160, 0.1); }
.status-progress { background-color: rgba(107, 142, 35, 0.1); }
.status-resolved { background-color: rgba(205, 92, 92, 0.1); }
.status-closed { background-color: rgba(112, 128, 144, 0.1); }
.text-status-open { color: var(--status-open); }
.text-status-waiting { color: var(--status-waiting); }
.text-status-progress { color: var(--status-progress); }
.text-status-resolved { color: var(--status-resolved); }
.text-status-closed { color: var(--status-closed); }
.text-priority-low { color: var(--priority-low); }
.text-priority-medium { color: var(--priority-medium); }
.text-priority-high { color: var(--priority-high); }
.text-priority-urgent { color: var(--priority-urgent); }
.stat-number { font-size: 2.5rem; font-weight: bold; }
.chart-container { background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.notification-modal .modal-dialog { max-width: 600px; }
.notification-text { font-size: 2.5rem; font-weight: bold; color: #dc3545; text-align: center; }
.notification-image { max-width: 200px; height: auto; display: block; margin: 20px auto; }

/* Priority Colors */
.priority-high, .priority-urgent { background-color: #dc3545 !important; color: white !important; }
.priority-medium { background-color: #ffc107 !important; color: #212529 !important; }
.priority-low { background-color: #198754 !important; color: white !important; }

/* Status Colors */
.status-open { background-color: rgba(184, 134, 11, 0.1); }
.status-waitingpriority { background-color: rgba(95, 158, 160, 0.1); }
.status-inprogress { background-color: rgba(107, 142, 35, 0.1); }
.status-resolved { background-color: rgba(205, 92, 92, 0.1); }
.status-closed { background-color: rgba(112, 128, 144, 0.1); }

/* Table Styling */
.table th { white-space: nowrap; font-size: 0.9em; }
.table td { vertical-align: middle; font-size: 0.85em; }
.badge { font-size: 0.75em; }

/* Filter Card */
.filter-card { background: #f8f9fa; border: 1px solid #dee2e6; }

/* Button Styling */
.btn-back-drc { background-color: #6c757d; border-color: #6c757d; color: white; }
.btn-back-drc:hover { background-color: #5a6268; border-color: #545b62; color: white; }
</style>  
</head>  

<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="main.php">Ticketing IT System</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <?php if (!in_array($_SESSION['login'], array('developer', 'admin_it'))): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $page == 'form' ? 'active' : ''; ?>" href="main.php?page=form">Form</a>
                    </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo $page == 'tampil_data_tabel' ? 'active' : ''; ?>" href="main.php?page=tampil_data_tabel">Tabel</a>
                </li>
                <?php if (in_array($_SESSION['login'], array('developer', 'admin_it', 'RachmanS'))): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $page == 'dashboard' ? 'active' : ''; ?>" href="main.php?page=dashboard">Dashboard</a>
                    </li>
                <?php endif; ?>
            </ul>
            <span class="navbar-text me-3">Welcome, <?php echo $s_user; ?></span>
            <div class="dropdown me-2">
                <button type="button" class="btn btn-primary position-relative" data-bs-toggle="dropdown" aria-expanded="false" id="notificationDropdown">
                    Inbox
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="notificationBadge" style="display: none;">
                        <span id="notificationCount">0</span>
                        <span class="visually-hidden">unread messages</span>
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" style="width: 350px; max-height: 400px; overflow-y: auto;">
                    <li><h6 class="dropdown-header">Notifications</h6></li>
                    <li><hr class="dropdown-divider"></li>
                    <li id="noNotifications" class="dropdown-item-text text-muted text-center py-3">No new notifications</li>
                    <div id="notificationsList"></div>
                    <li><hr class="dropdown-divider"></li>
                    <li><button class="dropdown-item text-center" onclick="testNotification()">Test Notification</button></li>
                    <li><button class="dropdown-item text-center" onclick="clearAllNotifications()">Clear All</button></li>
                </ul>
            </div>
            <button class="btn btn-outline-secondary btn-sm me-2" onclick="closeTicketingTab()">Kembali ke DRC</button>
            <button class="btn btn-outline-light btn-sm" onclick="logout()">Logout</button>
        </div>
    </div>
</nav>

<!-- Content -->
<div class="container-fluid my-4">
    <?php include($page . '/index.php'); ?>
</div>

<!-- Footer -->
<footer class="bg-dark text-light text-center py-3 mt-5">
    <div class="container">
        <p class="mb-0">&copy; <?php echo date('Y'); ?> Ticketing IT System. All rights reserved.</p>
    </div>
</footer>



<!-- Audio for notification -->
<audio id="notificationSound" preload="auto">
    <source src="../../sounds/new-notification-3-398649.mp3" type="audio/mpeg">
    <!-- <source src="../../sounds/notification.wav" type="audio/wav"> -->
</audio>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/notification-config.js"></script>
<script src="js/notifications.js"></script>
<script>
let lastTicketCount = 0;
let hasShownTicketNotification = false;

function checkNewTickets() {
    fetch('check_new_tickets.php')
        .then(response => response.json())
        .then(data => {
            if (data.count > lastTicketCount && lastTicketCount > 0 && !hasShownTicketNotification) {
                showTicketNotification();
                hasShownTicketNotification = true;
                // Reset flag after configured timeout to allow new notifications
                setTimeout(() => {
                    hasShownTicketNotification = false;
                }, NotificationConfig.TICKET_COUNT_RESET_TIMEOUT);
            }
            lastTicketCount = data.count;
        })
        .catch(error => console.error('Error checking tickets:', error));
}

let notifications = [];

function addNotificationToDropdown(message, description = '', timestamp = null) {
    const notification = {
        id: Date.now(),
        message: message,
        description: description,
        timestamp: timestamp || new Date().toLocaleTimeString()
    };
    
    notifications.unshift(notification);
    if (notifications.length > 10) notifications.pop();
    
    updateNotificationDropdown();
    updateNotificationBadge();
}

function updateNotificationDropdown() {
    const list = document.getElementById('notificationsList');
    const noNotif = document.getElementById('noNotifications');
    
    if (notifications.length === 0) {
        noNotif.style.display = 'block';
        list.innerHTML = '';
        return;
    }
    
    noNotif.style.display = 'none';
    list.innerHTML = notifications.map(notif => `
        <li><div class="dropdown-item-text">
            <div class="fw-bold">${notif.message}</div>
            ${notif.description ? `<small class="text-muted">${notif.description}</small><br>` : ''}
            <small class="text-muted">${notif.timestamp}</small>
        </div></li>
        <li><hr class="dropdown-divider"></li>
    `).join('');
}

function updateNotificationBadge() {
    const badge = document.getElementById('notificationBadge');
    const count = document.getElementById('notificationCount');
    
    if (notifications.length > 0) {
        badge.style.display = 'block';
        count.textContent = notifications.length > 99 ? '99+' : notifications.length;
    } else {
        badge.style.display = 'none';
    }
}

function clearAllNotifications() {
    notifications = [];
    updateNotificationDropdown();
    updateNotificationBadge();
}

function showTicketNotification(message = 'Ada tiket baru!', description = 'Tiket baru telah dibuat dan perlu ditangani') {
    ticketNotifications.playSoundNotification();
    addNotificationToDropdown(message, description);
}

// Check for new tickets every 30 seconds
setInterval(checkNewTickets, 30000);

// Initial check
checkNewTickets();

// Initialize polling notifications for all users
ticketNotifications.startPolling();

// Test notification function
function testNotification() {
    console.log('Testing notification manually');
    
    // Enable audio first, then show notification
    ticketNotifications.enableAudio().then(() => {
        console.log('✅ Audio enabled, showing notification with sound');
        showTicketNotification('Tiket baru #123 dibuat', 'Tiket baru telah dibuat oleh Test User');
    }).catch(() => {
        console.log('❌ Audio failed to enable');
        showTicketNotification('Tiket baru #123 dibuat', 'Tiket baru telah dibuat oleh Test User');
    });
}

// Function untuk menutup tab ticketing dan kembali ke DRC
function closeTicketingTab() {
    // Tutup tab saat ini dan kembali ke tab sebelumnya
    window.close();
}

// Listen untuk message dari child window
window.addEventListener('message', function(event) {
    if (event.data === 'closeTicketing') {
        // Tutup tab ticketing dan kembali ke tab main
        window.close();
    }
});
</script>
</body>   
</html>