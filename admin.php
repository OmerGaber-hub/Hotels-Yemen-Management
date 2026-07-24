<?php
session_start();
require_once 'config/db.php';

// Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$page_title = "لوحة التحكم";

// Fetch Stats
$totalBookings = 0;
$confirmedBookings = 0;
$totalUsers = 0;

try {
    $totalBookings = $conn->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
    $confirmedBookings = $conn->query("SELECT COUNT(*) FROM bookings WHERE status = 'Confirmed'")->fetchColumn();
    $totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
} catch (PDOException $e) {
    //
}

// Fetch Bookings
$bookings = [];
try {
    $stmt = $conn->query("
        SELECT b.*, h.name as hotel_name, u.full_name as customer_name 
        FROM bookings b
        LEFT JOIN hotels h ON b.hotel_id = h.id
        LEFT JOIN users u ON b.user_id = u.id
        ORDER BY b.created_at DESC
    ");
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    //
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - فنادق اليمن</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/components.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

    <div class="admin-layout" id="adminContent">
        <aside class="sidebar">
            <h2>لوحة التحكم</h2>
            <ul>
                <li><a href="#" class="active"><i class="fas fa-calendar-check"></i> الحجوزات</a></li>
                <li><a href="index.php"><i class="fas fa-home"></i> العودة للموقع</a></li>
                <li><a href="api/logout.php"><i class="fas fa-sign-out-alt"></i> تسجيل خروج</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <header class="admin-header">
                <div>
                    <h1 id="adminWelcome">مرحباً بك، <?php echo htmlspecialchars($_SESSION['user_name']); ?></h1>
                    <p style="color: var(--text-muted);">إليك نظرة عامة على نشاط المنصة</p>
                </div>
                <div class="user-profile">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_name']); ?>&background=0284c7&color=fff" alt="Admin"
                        style="width: 40px; height: 40px; border-radius: 50%;">
                </div>
            </header>

            <!-- Stats Overview -->
            <div class="stats-grid"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
                <div class="card" style="padding: 20px; border-right: 4px solid var(--primary-color);">
                    <p style="color: var(--text-muted); font-size: 0.9rem;">إجمالي الحجوزات</p>
                    <h2 id="totalBookings"><?php echo $totalBookings; ?></h2>
                </div>
                <div class="card" style="padding: 20px; border-right: 4px solid var(--success);">
                    <p style="color: var(--text-muted); font-size: 0.9rem;">حجوزات مؤكدة</p>
                    <h2 id="confirmedBookings"><?php echo $confirmedBookings; ?></h2>
                </div>
                <div class="card" style="padding: 20px; border-right: 4px solid var(--warning);">
                    <p style="color: var(--text-muted); font-size: 0.9rem;">إجمالي المستخدمين</p>
                    <h2 id="totalUsers"><?php echo $totalUsers; ?></h2>
                </div>
            </div>

            <div class="table-container fade-in-section">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 style="margin: 0;">سجل الحجوزات الأخيرة</h3>
                    <button class="btn btn-outline btn-sm" onclick="location.reload()"><i class="fas fa-sync"></i>
                        تحديث</button>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>رقم الحجز</th>
                            <th>الفندق</th>
                            <th>اسم العميل</th>
                            <th>تاريخ الوصول</th>
                            <th>الضيوف</th>
                            <th>الحالة</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody id="bookingsTableBody">
                        <?php if (empty($bookings)): ?>
                            <tr><td colspan="7" style="text-align:center;">لا توجد حجوزات حالياً</td></tr>
                        <?php else: ?>
                            <?php foreach($bookings as $b): ?>
                                <tr>
                                    <td><?php echo $b['id']; ?></td>
                                    <td><?php echo htmlspecialchars($b['hotel_name']); ?></td>
                                    <td><?php echo htmlspecialchars($b['customer_name']); ?></td>
                                    <td><?php echo $b['check_in']; ?></td>
                                    <td><?php echo $b['guests']; ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo strtolower($b['status']); ?>">
                                            <?php echo $b['status'] === 'Pending' ? 'قيد الانتظار' : ($b['status'] === 'Confirmed' ? 'مؤكد' : $b['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn-sm btn-outline" onclick='openEditModal(<?php echo json_encode($b); ?>)'>تعديل</button>
                                        <button class="btn-sm btn-danger" onclick="deleteBooking('<?php echo $b['id']; ?>')">حذف</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Edit Booking Modal -->
    <div id="editModal" class="modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4);">
        <div class="modal-content" style="background-color: #fefefe; margin: 10% auto; padding: 20px; border: 1px solid #888; width: 80%; max-width: 500px; border-radius: 10px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="margin: 0;">تعديل الحجز</h2>
                <span onclick="closeEditModal()" style="color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
            </div>
            <form id="editBookingForm">
                <input type="hidden" id="editId">
                <div class="form-group">
                    <label>تاريخ الوصول</label>
                    <input type="date" id="editCheckIn" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>تاريخ المغادرة</label>
                    <input type="date" id="editCheckOut" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>الضيوف</label>
                    <input type="number" id="editGuests" class="form-control" min="1" required>
                </div>
                <div class="form-group">
                    <label>نوع الغرفة</label>
                    <select id="editRoomType" class="form-control">
                        <option value="Single">Single</option>
                        <option value="Double">Double</option>
                        <option value="Suite">Suite</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>الحالة</label>
                    <select id="editStatus" class="form-control">
                        <option value="Pending">Pending</option>
                        <option value="Confirmed">Confirmed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
                <div style="margin-top: 20px; text-align: right;">
                    <button type="button" class="btn btn-outline" onclick="closeEditModal()">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                </div>
            </form>
        </div>
    </div>

    <script src="script.js?v=<?php echo time(); ?>"></script>
    <script>
        const modal = document.getElementById("editModal");

        function openEditModal(booking) {
            document.getElementById('editId').value = booking.id;
            document.getElementById('editCheckIn').value = booking.check_in;
            document.getElementById('editCheckOut').value = booking.check_out;
            document.getElementById('editGuests').value = booking.guests;
            document.getElementById('editRoomType').value = booking.room_type;
            document.getElementById('editStatus').value = booking.status;
            modal.style.display = "block";
        }

        function closeEditModal() {
            modal.style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                closeEditModal();
            }
        }

        document.getElementById('editBookingForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const data = {
                id: document.getElementById('editId').value,
                check_in: document.getElementById('editCheckIn').value,
                check_out: document.getElementById('editCheckOut').value,
                guests: document.getElementById('editGuests').value,
                room_type: document.getElementById('editRoomType').value,
                status: document.getElementById('editStatus').value
            };

            try {
                const res = await fetch('api/update_booking.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await res.json();
                if (result.success) {
                    alert('تم نحديث الحجز بنجاح');
                    location.reload();
                } else {
                    alert('حدث خطأ: ' + result.message);
                }
            } catch (e) {
                console.error(e);
                alert('حدث خطأ في الاتصال');
            }
        });
    </script>
</body>
</html>
