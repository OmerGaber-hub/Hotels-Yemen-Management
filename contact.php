<?php
$page_title = "تواصل معنا";
include 'includes/header.php';
?>

    <section class="page-hero"
        style="background-image: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.7)), url('https://images.unsplash.com/photo-1557200134-90327ee9fafa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); height: 40vh;">
        <div class="container hero-content">
            <h2 class="fade-in-section">تواصل معنا</h2>
            <p class="fade-in-section delay-100">نحن هنا لمساعدتك في أي وقت</p>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="contact-grid"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px;">

                <div class="contact-info fade-in-section">
                    <div class="section-title" style="text-align: right;">
                        <h2>معلومات الاتصال</h2>
                        <p>يمكنك التواصل معنا عبر القنوات التالية</p>
                    </div>

                    <div class="info-item" style="display: flex; align-items: center; margin-bottom: 20px;">
                        <div class="icon"
                            style="width: 50px; height: 50px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary-color); font-size: 1.2rem; margin-left: 15px;">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 5px;">رقم الهاتف</h4>
                            <p style="color: var(--text-muted);">+967 1 234 567</p>
                        </div>
                    </div>

                    <div class="info-item" style="display: flex; align-items: center; margin-bottom: 20px;">
                        <div class="icon"
                            style="width: 50px; height: 50px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary-color); font-size: 1.2rem; margin-left: 15px;">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 5px;">البريد الإلكتروني</h4>
                            <p style="color: var(--text-muted);">info@yemenhotels.com</p>
                        </div>
                    </div>

                    <div class="info-item" style="display: flex; align-items: center; margin-bottom: 20px;">
                        <div class="icon"
                            style="width: 50px; height: 50px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary-color); font-size: 1.2rem; margin-left: 15px;">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 5px;">الموقع</h4>
                            <p style="color: var(--text-muted);">شارع الستين، صنعاء، اليمن</p>
                        </div>
                    </div>

                    <div class="map-container"
                        style="margin-top: 30px; border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow-md);">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3846.526279932024!2d44.18406331485056!3d15.35202898932709!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1603db8e05000001%3A0x4060000000000000!2sSana&#39;a%2C%20Yemen!5e0!3m2!1sen!2s!4v1625000000000!5m2!1sen!2s"
                            width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>

                <div class="contact-form fade-in-section delay-100">
                    <div class="card glass" style="padding: 30px;">
                        <h3 style="margin-bottom: 20px; color: var(--primary-color);">أرسل لنا رسالة</h3>
                        <form id="contactForm">
                            <div class="form-group">
                                <label for="name">الاسم الكامل</label>
                                <input type="text" id="name" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="email">البريد الإلكتروني</label>
                                <input type="email" id="email" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="subject">الموضوع</label>
                                <input type="text" id="subject" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="message">الرسالة</label>
                                <textarea id="message" rows="5" class="form-control" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">إرسال الرسالة</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <script>
        document.getElementById('contactForm').addEventListener('submit', (e) => {
            e.preventDefault();
            alert('تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.');
            e.target.reset();
        });
    </script>

<?php include 'includes/footer.php'; ?>
