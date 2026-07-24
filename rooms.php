<?php
$page_title = "الغرف والفنادق";
include 'includes/header.php';
require_once 'config/db.php';

// Server-side fetching for initial render
$hotels = [];
try {
    $stmt = $conn->query("SELECT * FROM hotels");
    $hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($hotels as &$hotel) {
        $hotel['features'] = json_decode($hotel['features'], true);
    }
} catch(PDOException $e) {
    // Fail silently or log
}
?>

    <section class="page-hero"
        style="background-image: linear-gradient(rgba(15, 23, 42, 0.6), rgba(15, 23, 42, 0.6)), url('https://images.unsplash.com/photo-1548013146-72479768bada?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
        <div class="container hero-content">
            <h2 class="fade-in-section">اكتشف فنادق اليمن</h2>
            <p class="fade-in-section delay-100">من صنعاء القديمة إلى شواطئ سقطرى الساحرة</p>
        </div>
    </section>

    <section class="filter-section">
        <div class="container">
            <div class="filter-bar glass fade-in-section delay-200">
                <div class="filter-group">
                    <label><i class="fas fa-map-marker-alt"></i> المحافظة</label>
                    <select id="locationFilter" class="form-control">
                        <option value="all">كل المحافظات</option>
                        <option value="sanaa">صنعاء</option>
                        <option value="aden">عدن</option>
                        <option value="taiz">تعز</option>
                        <option value="ibb">إب</option>
                        <option value="hadhramaut">حضرموت</option>
                        <option value="socotra">سقطرى</option>
                        <option value="hodeidah">الحديدة</option>
                        <option value="marib">مأرب</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label><i class="fas fa-star"></i> التصنيف</label>
                    <select id="ratingFilter" class="form-control">
                        <option value="all">الكل</option>
                        <option value="5">5 نجوم</option>
                        <option value="4">4 نجوم</option>
                        <option value="3">3 نجوم</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label><i class="fas fa-search"></i> بحث بالاسم</label>
                    <input type="text" id="searchName" class="form-control" placeholder="اسم الفندق...">
                </div>
                <div class="filter-group">
                    <label><i class="fas fa-sort-amount-down"></i> ترتيب حسب السعر</label>
                    <select id="priceSort" class="form-control">
                        <option value="default">الافتراضي</option>
                        <option value="price-low">الأقل سعراً</option>
                        <option value="price-high">الأعلى سعراً</option>
                    </select>
                </div>
                <button id="searchBtn" class="btn btn-primary" style="align-self: flex-end; height: 50px;">بحث</button>
            </div>
        </div>
    </section>

    <section class="rooms-section section-padding">
        <div class="container">
            <div class="section-title fade-in-section">
                <h2>قائمة الفنادق</h2>
                <p>اختر ما يناسبك من بين أفضل الفنادق في اليمن</p>
            </div>

            <div id="hotelsGrid" class="rooms-grid">
                <?php if(empty($hotels)): ?>
                    <div style="grid-column: 1/-1; text-align: center;">...</div>
                <?php else: ?>
                    <?php foreach($hotels as $index => $hotel): ?>
                        <div class="card room-card fade-in-section" style="transition-delay: <?php echo $index * 0.1; ?>s">
                            <div class="room-image">
                                <img src="<?php echo htmlspecialchars($hotel['image']); ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?>">
                                <span class="price-tag">$<?php echo htmlspecialchars($hotel['price']); ?> / ليلة</span>
                            </div>
                            <div class="room-details">
                                <div class="room-meta">
                                    <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($hotel['location']); ?></span>
                                    <span class="rating"><i class="fas fa-star"></i> <?php echo htmlspecialchars($hotel['rating']); ?></span>
                                </div>
                                <h3><?php echo htmlspecialchars($hotel['name']); ?></h3>
                                <div class="room-features">
                                    <?php 
                                    $feats = is_array($hotel['features']) ? array_slice($hotel['features'], 0, 3) : [];
                                    foreach($feats as $f): 
                                    ?>
                                        <span><i class="fas fa-check"></i> <?php echo htmlspecialchars($f); ?></span>
                                    <?php endforeach; ?>
                                </div>
                                <div style="display: flex; gap: 10px; margin-top: 15px;">
                                    <a href="hotel-details.php?id=<?php echo $hotel['id']; ?>" class="btn btn-outline" style="flex: 1; text-align: center;">التفاصيل</a>
                                    <a href="booking.php?id=<?php echo $hotel['id']; ?>" class="btn btn-primary" style="flex: 1; text-align: center;">احجز</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        </div>
    </section>
    
    <div class="modal-overlay" id="hotelModal">
        <div class="modal-content">
            <button class="close-modal" onclick="closeHotelModal()"><i class="fas fa-times"></i></button>
            <div id="modalBody">
            </div>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>
