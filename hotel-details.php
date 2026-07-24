<?php
require_once 'config/db.php';
$hotel_id = $_GET['id'] ?? null;
$hotel = null;

if ($hotel_id) {
    if ($conn) {
        $stmt = $conn->prepare("SELECT * FROM hotels WHERE id = ?");
        $stmt->execute([$hotel_id]);
        $hotel = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($hotel) {
            $hotel['features'] = json_decode($hotel['features'], true);
        }
    }
}

$page_title = $hotel ? $hotel['name'] : "تفاصيل الفندق";
include 'includes/header.php';
?>
    <style>
        .details-header {
            position: relative;
            height: 60vh;
        }

        .details-header img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .details-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.9));
            padding: 40px 0;
            color: white;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }

        .main-info {
            background: var(--bg-surface);
            padding: 30px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
        }

        .sidebar-info {
            background: var(--bg-surface);
            padding: 30px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            height: fit-content;
            position: sticky;
            top: 100px;
        }

        .feature-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .content-grid {
                grid-template-columns: 1fr;
                margin-top: 20px;
            }
        }
    </style>

    <?php if(!$hotel): ?>
        <div class="container" style="padding: 100px 0; text-align: center;">
            <h2>الفندق غير موجود</h2>
            <a href="rooms.php" class="btn btn-primary">العودة للفنادق</a>
        </div>
    <?php else: ?>
        <div class="details-header">
            <img id="hotelImage" src="<?php echo htmlspecialchars($hotel['image']); ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?>">
            <div class="details-overlay">
                <div class="container">
                    <h1 id="hotelName" style="font-size: 3rem; margin-bottom: 10px;"><?php echo htmlspecialchars($hotel['name']); ?></h1>
                    <p style="font-size: 1.2rem; opacity: 0.9;">
                        <i class="fas fa-map-marker-alt"></i> <span id="hotelLocation"><?php echo htmlspecialchars($hotel['location']); ?></span>
                    </p>
                </div>
            </div>
        </div>

        <div class="container" style="margin-bottom: 60px;">
            <div class="content-grid">
                <div class="main-info fade-in-section">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <h2 class="section-title" style="text-align: right; margin: 0;">نبذة عن الفندق</h2>
                        <div style="font-size: 1.5rem; color: var(--warning); font-weight: bold;">
                            <i class="fas fa-star"></i> <span id="hotelRating"><?php echo htmlspecialchars($hotel['rating']); ?></span>
                        </div>
                    </div>

                    <p id="hotelDescription"
                        style="color: var(--text-muted); line-height: 1.8; font-size: 1.1rem; margin-bottom: 30px;">
                        <?php echo htmlspecialchars($hotel['description']); ?>
                    </p>

                    <h3 style="margin-bottom: 20px;">المميزات والخدمات</h3>
                    <div id="hotelFeatures" class="feature-grid">
                        <?php if(is_array($hotel['features'])): 
                            foreach($hotel['features'] as $f): ?>
                            <div style="display: flex; align-items: center; gap: 10px; background: var(--bg-body); padding: 10px 15px; border-radius: var(--radius);">
                                <i class="fas fa-check-circle" style="color: var(--success);"></i>
                                <span><?php echo htmlspecialchars($f); ?></span>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>

                    <div style="margin-top: 40px;">
                        <h3>الموقع على الخريطة</h3>
                        <div
                            style="margin-top: 20px; border-radius: var(--radius); overflow: hidden; height: 300px; background: #eee;">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1000!2d44.184063!3d15.352028!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTVswzIxJzAuMCJOIDQ0MMWwMTEnMDIuNiJF!5e0!3m2!1sen!2s!4v1625000000000"
                                width="100%" height="100%" style="border:0;" loading="lazy"></iframe>
                        </div>
                    </div>
                </div>

                <div class="sidebar-info fade-in-section delay-100">
                    <div class="price-box"
                        style="text-align: center; margin-bottom: 30px; border-bottom: 1px solid #eee; padding-bottom: 20px;">
                        <p style="color: var(--text-muted);">سعر الليلة يبدأ من</p>
                        <h2 style="color: var(--primary-color); font-size: 2.5rem;">$<span id="hotelPrice"><?php echo htmlspecialchars($hotel['price']); ?></span></h2>
                    </div>

                    <ul style="margin-bottom: 30px; font-size: 0.95rem; color: var(--text-muted);">
                        <li style="margin-bottom: 10px;"><i class="fas fa-check"
                                style="color: var(--success); margin-left: 10px;"></i> تأكيد حجز فوري</li>
                        <li style="margin-bottom: 10px;"><i class="fas fa-check"
                                style="color: var(--success); margin-left: 10px;"></i> خدمة عملاء 24/7</li>
                        <li style="margin-bottom: 10px;"><i class="fas fa-check"
                                style="color: var(--success); margin-left: 10px;"></i> أفضل سعر مضمون</li>
                    </ul>

                    <a id="bookNowBtn" href="booking.php?id=<?php echo $hotel['id']; ?>" class="btn btn-primary btn-block" style="font-size: 1.2rem; padding: 15px;">
                        احجز الآن
                    </a>

                    <div style="text-align: center; margin-top: 15px;">
                        <a href="rooms.php" style="color: var(--text-muted); font-size: 0.9rem;">العودة للقائمة</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

<?php include 'includes/footer.php'; ?>
