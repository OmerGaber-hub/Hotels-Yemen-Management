<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل مستخدم جديد</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/components.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/pages.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="split-screen">
        <div class="split-image"
            style="background-image: url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
            <div style="position: absolute; bottom: 50px; right: 50px; color: white; z-index: 2; max-width: 500px;">
                <h2 style="font-size: 3rem; margin-bottom: 20px;">انضم إلينا</h2>
                <p style="font-size: 1.2rem; opacity: 0.9;">سجل حسابك الآن واستمتع بأفضل العروض والخصومات الحصرية على فنادق اليمن.</p>
            </div>
        </div>

        <div class="split-form">
            <div class="form-wrapper fade-in-section">
                <div style="text-align: center; margin-bottom: 30px;">
                    <h1 style="color: var(--primary-color); margin-bottom: 10px;">إنشاء حساب جديد</h1>
                    <p style="color: var(--text-muted);">أدخل بياناتك للتسجيل في المنصة</p>
                </div>

                <form id="registerUserForm">
                    <div class="form-group">
                        <label for="fullName">الاسم الكامل</label>
                        <input type="text" id="fullName" class="form-control" placeholder="الاسم الرباعي" required>
                    </div>
                    <div class="form-group">
                        <label for="email">البريد الإلكتروني</label>
                        <input type="email" id="email" class="form-control" placeholder="example@email.com" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">رقم الهاتف</label>
                        <input type="tel" id="phone" class="form-control" placeholder="77xxxxxxx" required>
                    </div>
                    <div class="form-group">
                        <label for="password">كلمة المرور</label>
                        <input type="password" id="password" class="form-control" placeholder="********" required>
                    </div>
                    <div class="form-group">
                        <label for="confirmPassword">تأكيد كلمة المرور</label>
                        <input type="password" id="confirmPassword" class="form-control" placeholder="********" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block" style="margin-top: 20px;">تسجيل</button>

                    <p style="text-align: center; margin-top: 20px; color: var(--text-muted);">
                        لديك حساب بالفعل؟ <a href="login.php" style="color: var(--primary-color); font-weight: bold;">تسجيل الدخول</a>
                    </p>
                    <p style="text-align: center; margin-top: 10px;">
                        <a href="index.php" style="color: var(--text-muted); font-size: 0.9rem;"><i class="fas fa-arrow-right"></i> العودة للرئيسية</a>
                    </p>
                </form>
            </div>
        </div>
    </div>

    <script src="script.js?v=<?php echo time(); ?>"></script>
</body>
</html>
