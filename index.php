<?php
$page_title = "الرئيسية";
include 'includes/header.php';
?>

    <section class="hero"
        style="background: url('https://images.unsplash.com/photo-1548013146-72479768bada?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') no-repeat center center/cover;">
        <div class="hero-overlay"></div>
        <div class="container hero-content fade-in-section">
            <h1>اكتشف جمال اليمن <br> وعش تجربة إقامة لا تُنسى</h1>
            <p>نقدم لك أفضل خيارات الإقامة في جميع محافظات الجمهورية اليمنية. من الفنادق الفاخرة إلى المنتجعات الساحرة.
            </p>
            <div class="hero-buttons">
                <a href="rooms.php" class="btn btn-primary">تصفح الفنادق</a>
                <a href="register-hotel.php" class="btn btn-outline" style="color: white; border-color: white;">سجل
                    فندقك معنا</a>
            </div>
        </div>
    </section>

    <section class="features-section section-padding">
        <div class="container">
            <div class="section-title fade-in-section">
                <h2>لماذا تختارنا؟</h2>
                <p>نقدم لك خدمات متميزة تضمن لك رحلة مريحة وآمنة</p>
            </div>
            <div class="features-grid"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <div class="card fade-in-section delay-100" style="padding: 30px; text-align: center;">
                    <div class="icon" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 20px;"><i
                            class="fas fa-hotel"></i></div>
                    <h3>خيارات متنوعة</h3>
                    <p style="color: var(--text-muted);">مجموعة واسعة من الفنادق والمنتجعات تناسب جميع الميزانيات
                        والأذواق في كافة المحافظات.</p>
                </div>
                <div class="card fade-in-section delay-200" style="padding: 30px; text-align: center;">
                    <div class="icon" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 20px;"><i
                            class="fas fa-headset"></i></div>
                    <h3>دعم متواصل</h3>
                    <p style="color: var(--text-muted);">فريق خدمة عملاء متاح على مدار الساعة لمساعدتك في الحجز والإجابة
                        على استفساراتك.</p>
                </div>
                <div class="card fade-in-section delay-300" style="padding: 30px; text-align: center;">
                    <div class="icon" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 20px;"><i
                            class="fas fa-shield-alt"></i></div>
                    <h3>حجز آمن</h3>
                    <p style="color: var(--text-muted);">نظام حجز آمن وموثوق يضمن لك تأكيد حجزك فوراً وبدون أي تعقيدات.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="destinations-section section-padding" style="background-color: var(--bg-white);">
        <div class="container">
            <div class="section-title fade-in-section">
                <h2>وجهات مميزة</h2>
                <p>استكشف أشهر الوجهات السياحية في اليمن</p>
            </div>
            <div class="destinations-grid"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">

                <div class="destination-card fade-in-section"
                    style="position: relative; border-radius: 15px; overflow: hidden; height: 300px; cursor: pointer;">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQjaxOpIChR5LiGwY_6ZcuIL_UaW7lGKAkTrpq2LBl-zSeisRSsVFOCslP0hZ0QnwvD-4k&usqp=CAU"
                        alt="Sanaa" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s;">
                    <div class="overlay"
                        style="position: absolute; bottom: 0; left: 0; width: 100%; background: linear-gradient(transparent, rgba(0,0,0,0.8)); padding: 20px; color: white;">
                        <h3>صنعاء</h3>
                        <p>التاريخ والحضارة</p>
                    </div>
                </div>

                <div class="destination-card fade-in-section delay-100"
                    style="position: relative; border-radius: 15px; overflow: hidden; height: 300px; cursor: pointer;">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcScT_iU8JxY19h6_xbyeRp4-WzNSXlxR1q-oA&s"
                        alt="Aden" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s;">
                    <div class="overlay"
                        style="position: absolute; bottom: 0; left: 0; width: 100%; background: linear-gradient(transparent, rgba(0,0,0,0.8)); padding: 20px; color: white;">
                        <h3>عدن</h3>
                        <p>سحر الشواطئ</p>
                    </div>
                </div>

                <div class="destination-card fade-in-section delay-200"
                    style="position: relative; border-radius: 15px; overflow: hidden; height: 300px; cursor: pointer;">
                    <img src="https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        alt="Socotra" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s;">
                    <div class="overlay"
                        style="position: absolute; bottom: 0; left: 0; width: 100%; background: linear-gradient(transparent, rgba(0,0,0,0.8)); padding: 20px; color: white;">
                        <h3>سقطرى</h3>
                        <p>جنة الأرض</p>
                    </div>
                </div>

                <div class="destination-card fade-in-section delay-300"
                    style="position: relative; border-radius: 15px; overflow: hidden; height: 300px; cursor: pointer;">
                    <img src="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        alt="Ibb" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s;">
                    <div class="overlay"
                        style="position: absolute; bottom: 0; left: 0; width: 100%; background: linear-gradient(transparent, rgba(0,0,0,0.8)); padding: 20px; color: white;">
                        <h3>إب</h3>
                        <p>اللواء الأخضر</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="testimonials-section section-padding">
        <div class="container">
            <div class="section-title fade-in-section">
                <h2>آراء عملائنا</h2>
                <p>ماذا يقول عملاؤنا عن تجربتهم معنا</p>
            </div>
            <div class="testimonials-grid"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <div class="card fade-in-section" style="padding: 30px;">
                    <p style="font-style: italic; color: var(--text-muted); margin-bottom: 20px;">"تجربة رائعة! الموقع
                        سهل الاستخدام والحجز كان سريعاً جداً. الفندق كان مطابقاً للصور والوصف."</p>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="width: 50px; height: 50px; background: #ddd; border-radius: 50%;"></div>
                        <div>
                            <h4 style="margin: 0;">سلمى المجمر</h4>
                            <span style="color: var(--secondary-color); font-size: 0.9rem;"><i class="fas fa-star"></i>
                                5.0</span>
                        </div>
                    </div>
                </div>
                <div class="card fade-in-section delay-100" style="padding: 30px;">
                    <p style="font-style: italic; color: var(--text-muted); margin-bottom: 20px;">"خدمة العملاء ممتازة،
                        ساعدوني في تغيير موعد حجزي بكل سهولة. أنصح بالتعامل معهم."</p>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="width: 50px; height: 50px; background: #ddd; border-radius: 50%;"></div>
                        <div>
                            <h4 style="margin: 0;">غدير الحداد</h4>
                            <span style="color: var(--secondary-color); font-size: 0.9rem;"><i class="fas fa-star"></i>
                                4.8</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section section-padding"
        style="background: linear-gradient(rgba(14, 165, 233, 0.9), rgba(2, 132, 199, 0.9)), url('https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-attachment: fixed; color: white; text-align: center;">
        <div class="container fade-in-section">
            <h2 style="font-size: 2.5rem; margin-bottom: 20px;">هل تمتلك فندقاً؟</h2>
            <p style="font-size: 1.2rem; margin-bottom: 30px; max-width: 600px; margin-left: auto; margin-right: auto;">
                انضم إلى شبكة شركائنا اليوم ووصل إلى آلاف العملاء الباحثين عن إقامة متميزة.</p>
            <a href="register-hotel.php" class="btn btn-outline"
                style="background: white; color: var(--primary-color); border: none; font-size: 1.1rem; padding: 15px 40px;">سجل
                فندقك الآن</a>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
