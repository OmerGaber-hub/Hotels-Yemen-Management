<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/components.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/pages.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="split-screen">

        <div class="split-image"
            style="background-image: url('https://images.unsplash.com/photo-1582719508461-905c673771fd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
            <div style="position: absolute; bottom: 50px; right: 50px; color: white; z-index: 2; max-width: 500px;">
                <h2 style="font-size: 3rem; margin-bottom: 20px;">مرحباً بعودتك</h2>
                <p style="font-size: 1.2rem; opacity: 0.9;">سجل دخولك لمتابعة حجوزاتك وإدارة حسابك بكل سهولة.</p>
            </div>
        </div>

        <div class="split-form">
            <div class="form-wrapper slide-up-fade">
                <div style="text-align: center; margin-bottom: 30px;">
                    <h1 style="color: var(--primary-color); margin-bottom: 10px;">تسجيل الدخول</h1>
                    <p style="color: var(--text-muted);">أدخل بيانات حسابك للمتابعة</p>
                </div>

                <form id="loginForm">
                    <div class="form-group">
                        <label for="email">البريد الإلكتروني</label>
                        <input type="email" id="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="password">كلمة المرور</label>
                        <input type="password" id="password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block" style="margin-top: 20px;">دخول</button>

                    <div style="margin-top: 30px; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 20px;">
                        <p style="margin-bottom: 10px;">ليس لديك حساب؟</p>
                        <div style="display: flex; gap: 10px; justify-content: center;">
                            <a href="register-user.php" class="btn btn-outline" style="font-size: 0.9rem;">تسجيل مستخدم</a>
                            <a href="register-hotel.php" class="btn btn-outline" style="font-size: 0.9rem;">تسجيل فندق</a>
                        </div>
                    </div>

                    <p style="text-align: center; margin-top: 20px;">
                        <a href="index.php" style="color: var(--text-muted); font-size: 0.9rem;"><i class="fas fa-arrow-right"></i> العودة للرئيسية</a>
                    </p>
                </form>
            </div>
        </div>
    </div>

    <script src="script.js?v=<?php echo time(); ?>"></script>
</body>
</html>
