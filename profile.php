<?php
$page_title = "ملفي الشخصي";
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
    <style>
        .profile-container {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 30px;
            padding: 40px 0;
        }
        .profile-sidebar {
            background: var(--bg-surface);
            padding: 30px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-md);
            text-align: center;
            height: fit-content;
        }
        .profile-avatar {
            width: 100px;
            height: 100px;
            background: var(--primary-light);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: white;
        }
        .profile-name {
            font-size: 1.5rem;
            margin-bottom: 5px;
            color: var(--text-main);
        }
        .profile-email {
            color: var(--text-muted);
            margin-bottom: 20px;
        }
        .profile-content {
            background: var(--bg-surface);
            padding: 30px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-md);
        }
        .content-header {
            border-bottom: 2px solid var(--bg-body);
            padding-bottom: 20px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .booking-card {
            border: 1px solid #e2e8f0;
            border-radius: var(--radius);
            padding: 20px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }
        .booking-card:hover {
            border-color: var(--primary-color);
            box-shadow: var(--shadow-sm);
        }
        .booking-info h4 {
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        .booking-meta {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-top: 5px;
        }
        .booking-meta i {
            margin-left: 5px;
            width: 20px;
            text-align: center;
        }
        @media (max-width: 768px) {
            .profile-container {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="container profile-container" style="margin-top: 80px;">
        <aside class="profile-sidebar fade-in-section">
            <div class="profile-avatar">
                <i class="fas fa-user"></i>
            </div>
            <h2 class="profile-name" id="displayProfileName"><?php echo htmlspecialchars($_SESSION['user_name']); ?></h2>
            <p class="profile-email" id="displayProfileEmail"><?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
            <button onclick="logout()" class="btn btn-outline btn-block"
                style="border-color: var(--danger); color: var(--danger);">
                <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
            </button>
        </aside>

        <main class="profile-content fade-in-section delay-100">
            <div class="content-header">
                <h3><i class="fas fa-calendar-check"></i> حجوزاتي</h3>
            </div>

            <div id="userBookingsList">
                <!-- Bookings will be loaded here via JS (keeping existing logic for now) -->
                <div style="text-align:center; color: #777;">جاري تحميل الحجوزات...</div>
            </div>
        </main>
    </div>

    <script src="script.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            initUserProfile();
        });
        
        function logout() {
            window.location.href = 'api/logout.php';
        }
    </script>
</body>
</html>
