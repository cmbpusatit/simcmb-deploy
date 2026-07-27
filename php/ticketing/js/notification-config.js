// Konfigurasi sistem notifikasi
const NotificationConfig = {
    // Interval polling dalam milidetik (default: 3 detik)
    POLLING_INTERVAL: 3000,
    
    // Durasi cache notifikasi yang sudah ditampilkan (default: 30 menit)
    CACHE_CLEANUP_INTERVAL: 1800000, // 30 menit
    
    // Durasi timeout untuk reset flag notifikasi ticket count (default: 5 menit)
    TICKET_COUNT_RESET_TIMEOUT: 300000, // 5 menit
    
    // Durasi cleanup notifikasi lama di backend (default: 1 jam)
    BACKEND_CLEANUP_DURATION: 3600, // 1 jam dalam detik
    
    // Durasi tampil browser notification (default: 5 detik)
    BROWSER_NOTIFICATION_DURATION: 5000
};