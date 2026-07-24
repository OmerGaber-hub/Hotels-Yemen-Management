<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فنادق اليمن <?php echo isset($page_title) ? " - $page_title" : ""; ?></title>
    <link rel="stylesheet" href="css/main.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/components.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/layout.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/pages.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="CSS/Normalize.css">  
    <link rel="preconnect" href="https://fonts.gstatic.com">  
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container header-container">
            <div class="logo">
                <a href="index.php" style="text-decoration: none; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-hotel" style="font-size: 2rem; color: var(--primary-color);"></i>
                    <h1 style="margin: 0; font-size: 1.8rem;"><span style="color: var(--primary-color);">فنادق اليمن</span></h1>
                </a>
            </div>
            <nav>
                <ul class="nav-links">
                    <li><a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">الرئيسية</a></li>
                    <li><a href="rooms.php" class="<?php echo $current_page == 'rooms.php' ? 'active' : ''; ?>">الفنادق</a></li>
                    <li><a href="booking.php" class="<?php echo $current_page == 'booking.php' ? 'active' : ''; ?>">حجز</a></li>
                    <li><a href="contact.php" class="<?php echo $current_page == 'contact.php' ? 'active' : ''; ?>">تواصل معنا</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="profile.php" class="<?php echo $current_page == 'profile.php' ? 'active' : ''; ?>">ملفي الشخصي</a></li>
                        <li><a href="api/logout.php" class="btn btn-outline">تسجيل الخروج</a></li>
                    <?php else: ?>
                        <li><a href="login.php" class="btn btn-outline">تسجيل الدخول</a></li>
                    <?php endif; ?>
                </ul>
                <button class="mobile-menu-btn"><i class="fas fa-bars"></i></button>
            </nav>
        </div>
    </header>
