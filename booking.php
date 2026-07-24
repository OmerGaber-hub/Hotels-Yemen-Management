<?php
$page_title = "حجز فندق";
require_once 'config/db.php';
include 'includes/header.php';

$hotel_name = "";
$hotel_id = $_GET['id'] ?? null;

if (!$hotel_id) {
    header("Location: rooms.php");
    exit;
}

if ($conn) {
    try {
        $stmt = $conn->prepare("SELECT name FROM hotels WHERE id = ?");
        $stmt->execute([$hotel_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $hotel_name = $row['name'];
        }
    } catch (Exception $e) {
        // Silent fail
    }
}
?>
<!DOCTYPE html>


    <div class="split-screen" style="margin-top: 80px;">
        <div class="split-image"
            style="background-image: url('https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
            <div style="position: absolute; bottom: 50px; right: 50px; color: white; z-index: 2; max-width: 500px;">
                <h2 style="font-size: 3rem; margin-bottom: 20px;">رحلة سعيدة</h2>
                <p style="font-size: 1.2rem; opacity: 0.9;">أكمل بيانات الحجز الخاصة بك وسنقوم بتأكيد إقامتك في أقرب وقت ممكن.</p>
            </div>
        </div>

        <div class="split-form">
            <div class="form-wrapper fade-in-section">
                <div style="text-align: center; margin-bottom: 30px;">
                    <h1 style="color: var(--primary-color); margin-bottom: 10px;">إتمام الحجز</h1>
                    <p style="color: var(--text-muted);">يرجى ملء البيانات التالية</p>
                </div>

                <form id="bookingForm">
                    <div class="form-group">
                        <label for="hotelName">اسم الفندق</label>
                        <input type="text" id="hotelName" class="form-control" readonly style="background-color: #f1f5f9;" value="<?php echo htmlspecialchars($hotel_name); ?>">
                    </div>
                    <div class="form-group">
                        <label for="fullName">الاسم الكامل</label>
                        <input type="text" id="fullName" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">رقم الهاتف</label>
                        <input type="tel" id="phone" class="form-control" required>
                    </div>

                    <div style="display: flex; gap: 15px;">
                        <div class="form-group" style="flex: 1;">
                            <label for="checkIn">تاريخ الوصول</label>
                            <input type="date" id="checkIn" class="form-control" required>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label for="checkOut">تاريخ المغادرة</label>
                            <input type="date" id="checkOut" class="form-control" required>
                        </div>
                    </div>

                    <div style="display: flex; gap: 15px;">
                        <div class="form-group" style="flex: 1;">
                            <label for="guests">عدد الضيوف</label>
                            <input type="number" id="guests" class="form-control" min="1" value="1" required>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label for="roomType">نوع الغرفة</label>
                            <select id="roomType" class="form-control">
                                <option value="Single">مفردة</option>
                                <option value="Double">مزدوجة</option>
                                <option value="Suite">جناح</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block" style="margin-top: 20px;">تأكيد الحجز</button>

                    <p style="text-align: center; margin-top: 20px;">
                        <a href="index.php" style="color: var(--text-muted); font-size: 0.9rem;"><i class="fas fa-arrow-right"></i> العودة للرئيسية</a>
                    </p>
                </form>

                <div id="notification" class="hidden"
                    style="margin-top: 20px; padding: 15px; background: #dcfce7; color: #166534; border-radius: var(--radius); text-align: center;">
                    تم استلام طلب الحجز بنجاح!
                </div>
            </div>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>
