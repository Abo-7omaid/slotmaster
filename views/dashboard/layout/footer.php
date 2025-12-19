            </div> <!-- End page-content -->
        </main> <!-- End main-content -->
    </div> <!-- End dashboard-container -->

    <!-- Notification Sound -->
    <audio id="notificationSound" preload="auto">
        <source src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" type="audio/mpeg">
    </audio>

    <script>
        let lastUnreadCount = 0;
        const sound = document.getElementById('notificationSound');

        function checkNotifications() {
            fetch('../../api/check_notifications.php')
                .then(response => response.json())
                .then(data => {
                    const currentCount = parseInt(data.unread);
                    
                    // If count increased, play sound
                    if (currentCount > lastUnreadCount && lastUnreadCount !== 0) {
                        sound.play().catch(e => console.log("Audio play failed:", e));
                        
                        // Optional: Show browser notification
                        if (Notification.permission === "granted") {
                            new Notification("New Booking!", { body: "You have a new appointment." });
                        }
                    }
                    
                    lastUnreadCount = currentCount;
                    
                    // Update badge if it exists
                    const badge = document.querySelector('.fa-bell + span');
                    if (badge) {
                        badge.textContent = currentCount > 9 ? '9+' : currentCount;
                        if (currentCount === 0) badge.style.display = 'none';
                        else badge.style.display = 'flex';
                    }
                });
        }

        // Request browser permission
        if (Notification.permission !== "denied") {
            Notification.requestPermission();
        }

        // Check every 10 seconds
        setInterval(checkNotifications, 10000);
        
        // Initial check
        checkNotifications();

        // Mobile Sidebar Toggle
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const sidebarToggle = document.getElementById('sidebarToggle');

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.add('active');
                sidebarOverlay.classList.add('active');
            });
        }

        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', () => {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
            });
        }
    </script>
</body>
</html>
