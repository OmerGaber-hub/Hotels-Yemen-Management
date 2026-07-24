    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-col">
                    <h3>فنادق اليمن</h3>
                    <p>بوابتك الأولى لحجز أفضل الفنادق في جميع محافظات الجمهورية اليمنية. نضمن لك تجربة حجز سهلة وآمنة.</p>
                </div>
                <div class="footer-col">
                    <h3>روابط سريعة</h3>
                    <ul>
                        <li><a href="index.php">الرئيسية</a></li>
                        <li><a href="rooms.php">الفنادق</a></li>
                        <li><a href="booking.php">حجز</a></li>
                        <li><a href="contact.php">تواصل معنا</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>تواصل معنا</h3>
                    <ul>
                        <li><i class="fas fa-phone"></i>+967771256056</li>
                        <li><i class="fas fa-envelope"></i> nooralshawsh@gmail.com</li>
                        <li><i class="fas fa-map-marker-alt"></i> اب اليمن</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>جميع الحقوق محفوظة  &copy; <?php echo date("Y"); ?></p>
            </div>
        </div>
    </footer>

    <?php if(isset($_SESSION['user_id'])): ?>
    <script>
        // Sync PHP session to JS session storage to fix lost state issues
        if(!sessionStorage.getItem('userId')) {
            sessionStorage.setItem('userId', '<?php echo $_SESSION['user_id']; ?>');
            sessionStorage.setItem('userName', '<?php echo htmlspecialchars($_SESSION['user_name']); ?>');
            sessionStorage.setItem('userRole', '<?php echo $_SESSION['user_role']; ?>');
        }
    </script>
    <?php endif; ?>
    <script src="script.js?v=<?php echo time(); ?>"></script>
</body>
</html>
