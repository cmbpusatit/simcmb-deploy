class TicketNotifications {
    constructor() {
        this.lastCheck = Math.floor(Date.now() / 1000); // Start from current time
        this.polling = false;
        this.audioEnabled = false;
        this.shownNotifications = new Set(); // Track shown notifications
        this.init();
    }

    init() {
        this.requestNotificationPermission();
        this.enableAudioOnInteraction();
    }
    
    enableAudioOnInteraction() {
        // This will be called manually when needed
    }
    
    enableAudio() {
        if (this.audioEnabled) return Promise.resolve();
        
        return new Promise((resolve, reject) => {
            try {
                // Use Web Audio API to unlock audio
                const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                const oscillator = audioContext.createOscillator();
                const gainNode = audioContext.createGain();
                
                oscillator.connect(gainNode);
                gainNode.connect(audioContext.destination);
                
                oscillator.frequency.value = 440;
                oscillator.type = 'sine';
                gainNode.gain.setValueAtTime(0, audioContext.currentTime);
                
                oscillator.start(audioContext.currentTime);
                oscillator.stop(audioContext.currentTime + 0.1);
                
                this.audioEnabled = true;
                console.log('✅ Audio enabled successfully');
                resolve();
            } catch (e) {
                console.log('❌ Failed to enable audio:', e);
                reject(e);
            }
        });
    }

    requestNotificationPermission() {
        if ('Notification' in window && Notification.permission === 'default') {
            Notification.requestPermission();
        }
    }

    startPolling() {
        if (this.polling) return;
        this.polling = true;
        this.pollNotifications();
        
        // Clean up shown notifications cache periodically
        setInterval(() => {
            this.shownNotifications.clear();
            console.log('🧹 Cleared shown notifications cache');
        }, NotificationConfig.CACHE_CLEANUP_INTERVAL);
    }

    pollNotifications() {
        if (!this.polling) return;
        
        console.log('Polling for notifications since:', this.lastCheck);
        
        fetch(`get_notifications.php?since=${this.lastCheck}`)
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Received data:', data);
                if (data.error) {
                    console.log('Authentication error, continuing polling...');
                    this.lastCheck = Math.floor(Date.now() / 1000);
                } else if (data.notifications && data.notifications.length > 0) {
                    console.log('Processing', data.notifications.length, 'notifications');
                    data.notifications.forEach(notification => {
                        // Only show notification if not already shown
                        if (!this.shownNotifications.has(notification.id)) {
                            this.handleNotification(notification);
                            this.shownNotifications.add(notification.id);
                        }
                    });
                    this.lastCheck = data.timestamp;
                } else {
                    this.lastCheck = data.timestamp || Math.floor(Date.now() / 1000);
                }
                
                setTimeout(() => this.pollNotifications(), NotificationConfig.POLLING_INTERVAL);
            })
            .catch(error => {
                console.error('Polling error:', error);
                setTimeout(() => this.pollNotifications(), NotificationConfig.POLLING_INTERVAL + 2000);
            });
    }

    handleNotification(data) {
        this.showBrowserNotification(data.message, data);
        this.playSoundNotification();
        this.showInPageNotification(data);
    }

    showBrowserNotification(message, data) {
        if ('Notification' in window && Notification.permission === 'granted') {
            const notification = new Notification('Ticketing IT System', {
                body: message,
                icon: '/erp/images/assyifa.jpg',
                tag: 'ticket-' + data.ticket_id,
                requireInteraction: false // Don't require user interaction
            });

            notification.onclick = () => {
                window.focus();
                notification.close();
            };

            setTimeout(() => notification.close(), NotificationConfig.BROWSER_NOTIFICATION_DURATION);
        }
    }

    playSoundNotification() {
        if (!this.audioEnabled) {
            console.log('🔊 Audio not enabled yet, showing visual notification only');
            return;
        }
        
        console.log('🔊 Attempting to play notification sound...');
        
        // Try multiple methods in sequence
        this.tryPlayAudio()
            .catch(() => {
                console.log('🔊 First method failed, trying beep...');
                return this.playBeepSound();
            })
            .catch(() => {
                console.log('🔊 All audio methods failed');
            });
    }
    
    tryPlayAudio() {
        return new Promise((resolve, reject) => {
            // Try existing audio element first
            const existingAudio = document.getElementById('notificationSound');
            if (existingAudio) {
                console.log('🔊 Using existing audio element');
                existingAudio.currentTime = 0;
                existingAudio.volume = 1.0;
                existingAudio.play().then(() => {
                    console.log('🔊 Existing audio played successfully!');
                    resolve();
                }).catch(e => {
                    console.log('🔊 Existing audio failed:', e);
                    // Try creating new audio
                    const audio = new Audio('../../sounds/new-notification-3-398649.mp3');
                    audio.volume = 1.0;
                    audio.play().then(() => {
                        console.log('🔊 New audio played successfully!');
                        resolve();
                    }).catch(reject);
                });
            } else {
                console.log('🔊 No existing audio element, creating new one');
                const audio = new Audio('../../sounds/new-notification-3-398649.mp3');
                audio.volume = 1.0;
                audio.play().then(() => {
                    console.log('🔊 New audio played successfully!');
                    resolve();
                }).catch(reject);
            }
        });
    }

    playAudioFile(src) {
        return new Promise((resolve, reject) => {
            const audio = new Audio(src);
            audio.oncanplaythrough = () => {
                audio.play().then(resolve).catch(reject);
            };
            audio.onerror = reject;
            audio.load();
        });
    }

    playBeepSound() {
        return new Promise((resolve, reject) => {
            try {
                // Create beep sound using Web Audio API
                const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                const oscillator = audioContext.createOscillator();
                const gainNode = audioContext.createGain();
                
                oscillator.connect(gainNode);
                gainNode.connect(audioContext.destination);
                
                oscillator.frequency.value = 1000;
                oscillator.type = 'square';
                
                gainNode.gain.setValueAtTime(0.8, audioContext.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 1.0);
                
                oscillator.start(audioContext.currentTime);
                oscillator.stop(audioContext.currentTime + 1.0);
                
                setTimeout(resolve, 1000);
            } catch (error) {
                reject(error);
            }
        });
    }

    showInPageNotification(data) {
        if (typeof addNotificationToDropdown === 'function') {
            addNotificationToDropdown(data.message || 'Ada update ticket!', data.description || '');
        }
    }
}

const ticketNotifications = new TicketNotifications();