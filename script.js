// Main Script for Yemen Hotels - Professional Backend Edition

let hotelsData = [];

document.addEventListener('DOMContentLoaded', async () => {
    // Load Hotels Data first as it's used globally
    await fetchHotels();

    checkAuth();
    initScrollAnimations();
    initHeaderScroll();
    initMobileMenu();

    // Page Specific Logic
    const path = window.location.pathname;
    if (path.includes('rooms.php')) {
        // We let PHP render initial state, but we fetch data for filtering.
        // renderHotels(hotelsData); // Optional: avoid double render on load
        initFilters();
    }

    if (path.includes('hotel-details.php')) {
        initHotelDetails();
    }

    if (path.includes('booking.php')) {
        initBookingForm();
    }

    if (path.includes('login.php')) {
        initLoginForm();
    }

    if (path.includes('register-user.php')) {
        initRegisterUserForm();
    }

    if (path.includes('register-hotel.php')) {
        initRegisterHotelForm();
    }

    if (path.includes('admin.php')) {
        initAdminDashboard();
    }

    if (path.includes('profile.php')) {
        initUserProfile();
    }
});

async function fetchHotels() {
    try {
        const response = await fetch('api/get_hotels.php');
        hotelsData = await response.json();
    } catch (e) {
        console.error("Failed to fetch hotels:", e);
    }
}


// --- Core Functions ---

function initHeaderScroll() {
    const header = document.querySelector('header');
    if (header) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }
}

function initMobileMenu() {
    const mobileBtn = document.querySelector('.mobile-menu-btn');
    const navLinks = document.querySelector('.nav-links');

    if (mobileBtn) {
        mobileBtn.addEventListener('click', () => {
            const isFlex = navLinks.style.display === 'flex';
            navLinks.style.display = isFlex ? 'none' : 'flex';

            if (!isFlex) {
                navLinks.style.flexDirection = 'column';
                navLinks.style.position = 'absolute';
                navLinks.style.top = '80px';
                navLinks.style.right = '0';
                navLinks.style.width = '100%';
                navLinks.style.backgroundColor = 'white';
                navLinks.style.padding = '20px';
                navLinks.style.boxShadow = 'var(--shadow-md)';
            }

            const icon = mobileBtn.querySelector('i');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-times');
        });
    }
}

function initScrollAnimations() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.fade-in-section').forEach(el => observer.observe(el));
}


// --- Profile Logic ---

async function initUserProfile() {
    const userId = sessionStorage.getItem('userId');
    // Name and Email are now rendered via PHP, so strictly we don't need to do it here,
    // but we can keep it for sync if PHP fails or session mismatch.
    const userName = sessionStorage.getItem('userName');

    // If not logged in in JS but on page (PHP check passed), maybe session storage cleared?
    // We trust PHP session check on page load.

    if (userId) {
        // Load Bookings from Backend
        try {
            const response = await fetch(`api/get_bookings.php?userId=${userId}`);
            const userBookings = await response.json();

            const container = document.getElementById('userBookingsList');
            if (!container) return;

            if (userBookings.length === 0) {
                container.innerHTML = `
                    <div style="text-align: center; padding: 40px; color: var(--text-muted);">
                        <i class="fas fa-suitcase" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;"></i>
                        <p>لا توجد حجوزات حتى الآن</p>
                        <a href="rooms.php" class="btn btn-primary" style="margin-top: 15px;">احجز فندقك الأول</a>
                    </div>
                `;
            } else {
                container.innerHTML = userBookings.map(b => `
                    <div class="booking-card">
                        <div class="booking-info">
                            <h4>${b.hotel_name}</h4>
                            <div class="booking-meta">
                                <span><i class="fas fa-calendar"></i> الوصول: ${b.check_in}</span> | 
                                <span><i class="fas fa-moon"></i> المغادرة: ${b.check_out}</span>
                            </div>
                        </div>
                        <div style="text-align: left;">
                            <span class="status-badge status-${b.status.toLowerCase()}" 
                                  style="background: #e2e8f0; color: #475569; padding: 5px 10px; border-radius: 15px; font-size: 0.8rem;">
                                ${b.status === 'Pending' ? 'قيد الانتظار' : b.status === 'Confirmed' ? 'مؤكد' : b.status}
                            </span>
                            <div style="margin-top: 5px; font-size: 0.85rem; color: var(--text-muted);">ID: ${b.id}</div>
                        </div>
                    </div>
                `).join('');
            }
        } catch (e) {
            console.error("Failed to load user bookings", e);
        }
    }
}


// --- Hotel Details Logic ---

function initHotelDetails() {
    // PHP renders contents now, but we might do dynamic updates or interactions?
    // The previous JS rendered everything from 'hotelsData'.
    // If we want to support 'Dynamic' purely, we rely on PHP.
    // However, keeping JS for handling 'book now' URL params or similar is fine.

    // Check if elements are empty (if PHP failed), then fallback to JS?
    // For now, let's assume PHP did its job.
    // But providing the 'Booking Link' logic is still useful if not done by PHP.

    const urlParams = new URLSearchParams(window.location.search);
    const hotelId = urlParams.get('id');
    const hotel = hotelsData.find(h => h.id === hotelId);

    if (hotel) {
        // Optionally update dynamic things if needed
        // e.g. Book button link is already set by PHP.
    }
}

// --- Modified Filters ---

function initFilters() {
    const locationFilter = document.getElementById('locationFilter');
    const ratingFilter = document.getElementById('ratingFilter');
    const priceSort = document.getElementById('priceSort');
    const searchInput = document.getElementById('searchName');
    const searchBtn = document.getElementById('searchBtn');

    if (searchBtn) {
        searchBtn.addEventListener('click', () => {
            const loc = locationFilter ? locationFilter.value : 'all';
            const rate = ratingFilter ? ratingFilter.value : 'all';
            const sort = priceSort ? priceSort.value : 'default';
            const search = searchInput ? searchInput.value.toLowerCase() : '';

            let filtered = hotelsData.filter(h => {
                const matchLoc = loc === 'all' || h.governorate === loc;
                const matchRate = rate === 'all' || h.rating >= parseFloat(rate);
                const matchName = h.name.toLowerCase().includes(search) || (h.description && h.description.toLowerCase().includes(search));
                return matchLoc && matchRate && matchName;
            });

            // Sorting
            if (sort === 'price-low') {
                filtered.sort((a, b) => a.price - b.price);
            } else if (sort === 'price-high') {
                filtered.sort((a, b) => b.price - a.price);
            }

            renderHotels(filtered);
        });
    }
}


// --- Updated Render Hotels ---

function renderHotels(hotels) {
    const grid = document.getElementById('hotelsGrid');
    if (!grid) return;

    if (hotels.length === 0) {
        grid.innerHTML = '<div style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--text-muted);">عذراً، لم نجد فنادق تطابق بحثك</div>';
        return;
    }

    grid.innerHTML = hotels.map((hotel, index) => `
        <div class="card room-card fade-in-section visible" style="transition-delay: ${index * 0.1}s">
            <div class="room-image">
                <img src="${hotel.image}" alt="${hotel.name}">
                <span class="price-tag">$${hotel.price} / ليلة</span>
            </div>
            <div class="room-details">
                <div class="room-meta">
                    <span><i class="fas fa-map-marker-alt"></i> ${hotel.location}</span>
                    <span class="rating"><i class="fas fa-star"></i> ${hotel.rating}</span>
                </div>
                <h3>${hotel.name}</h3>
                <div class="room-features">
                    ${hotel.features ? hotel.features.slice(0, 3).map(f => `<span><i class="fas fa-check"></i> ${f}</span>`).join('') : ''}
                </div>
                <div style="display: flex; gap: 10px; margin-top: 15px;">
                    <a href="hotel-details.php?id=${hotel.id}" class="btn btn-outline" style="flex: 1; text-align: center;">التفاصيل</a>
                    <a href="booking.php?id=${hotel.id}" class="btn btn-primary" style="flex: 1; text-align: center;">احجز</a>
                </div>
            </div>
        </div>
    `).join('');

    // initScrollAnimations(); // Re-init if needed
}

// --- Auth Check ---

function checkAuth() {
    const role = sessionStorage.getItem('userRole');
    const userName = sessionStorage.getItem('userName');
    const loginLink = document.querySelector('a[href="login.php"]'); // Updated selector

    // If PHP managed the header, we might not need this JS manipulation,
    // BUT modifying the button text to show name is a nice touch if PHP didn't do it (e.g. cached page).
    // Our PHP header DOES do it. So this might result in double logic or valid fallback.

    // For now, let's keep it to support the 'Logout' link creation dynamic if needed.

    if (role && loginLink) {
        // Find parent li to replace content
        // Or just modify the link
        // loginLink.innerHTML = `<i class="fas fa-user-circle"></i> ${userName}`;

        // if (role === 'admin') loginLink.href = 'admin.php';
        // else loginLink.href = 'profile.php';

        // Since PHP handles this now, we can disable this part or keep it for 'Client Side' updates after login without reload.
        // But typically we reload after login.
    }
}

window.logout = function () {
    sessionStorage.clear();
    window.location.href = 'api/logout.php';
}


// --- Admin Dashboard Logic ---

async function initAdminDashboard() {
    const userRole = sessionStorage.getItem('userRole');
    // PHP protects the page, so this is just extra safety.

    // Fetch bookings for Actions (Confirm/Delete) is still useful via JS
    // BUT we already rendered them via PHP.
    // So we don't need to fetch and render again unless we want live updates.
    // For now, let's DISABLE the auto-fetch in JS to avoid overwriting PHP table.
    // We only need the Action functions.
}

window.confirmBooking = async function (id) {
    try {
        const res = await fetch('api/update_booking.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: id, status: 'Confirmed' })
        });
        const result = await res.json();
        if (result.success) location.reload(); // Reload to see PHP update
    } catch (e) {
        console.error("Failed to confirm booking", e);
    }
}

window.deleteBooking = async function (id) {
    if (confirm('هل أنت متأكد من حذف هذا الحجز؟')) {
        try {
            const res = await fetch(`api/delete_booking.php?id=${id}`);
            const result = await res.json();
            if (result.success) location.reload(); // Reload to see PHP update
        } catch (e) {
            console.error("Failed to delete booking", e);
        }
    }
}


// --- Booking Form Logic ---

function initBookingForm() {
    const form = document.getElementById('bookingForm');
    if (!form) return;

    const hotelInput = document.getElementById('hotelName');
    const checkInInput = document.getElementById('checkIn');
    const checkOutInput = document.getElementById('checkOut');
    const roomTypeInput = document.getElementById('roomType');

    // Get hotel ID from URL
    const urlParams = new URLSearchParams(window.location.search);
    const hotelId = urlParams.get('id');
    let currentHotel = null;

    if (hotelId) {
        // Wait for hotelsData if empty
        if (hotelsData.length === 0) {
            // Retry or fetch single? 
            // Since fetchHotels is called at start, it should be there soon.
            setTimeout(() => {
                currentHotel = hotelsData.find(h => h.id === hotelId);
                if (currentHotel) hotelInput.value = currentHotel.name;
            }, 500);
        } else {
            currentHotel = hotelsData.find(h => h.id === hotelId);
            if (currentHotel) hotelInput.value = currentHotel.name;
        }
    }

    // Price Display
    const submitBtn = form.querySelector('button[type="submit"]');
    const priceDisplay = document.createElement('div');
    priceDisplay.id = 'priceCalculation';
    priceDisplay.style.cssText = `background: #f0f9ff; padding: 15px; border-radius: var(--radius); margin-bottom: 20px; border: 1px solid #bae6fd; display: none;`;
    submitBtn.parentNode.insertBefore(priceDisplay, submitBtn);

    const updateSummary = () => {
        if (!currentHotel && hotelId) currentHotel = hotelsData.find(h => h.id === hotelId);
        if (!currentHotel) return;

        const checkIn = new Date(checkInInput.value);
        const checkOut = new Date(checkOutInput.value);
        if (checkInInput.value && checkOutInput.value && checkOut > checkIn) {
            const nights = Math.ceil(Math.abs(checkOut - checkIn) / (1000 * 60 * 60 * 24));
            let mult = 1;
            if (roomTypeInput.value === 'Double') mult = 1.5;
            if (roomTypeInput.value === 'Suite') mult = 2.5;
            const finalPrice = currentHotel.price * nights * mult;
            priceDisplay.style.display = 'block';
            priceDisplay.innerHTML = `
                <div style="display: flex; justify-content: space-between; margin-bottom: 5px;"><span>الليالي:</span> <strong>${nights}</strong></div>
                <div style="display: flex; justify-content: space-between; font-weight: bold; color: var(--primary-color);"><span>الإجمالي:</span> <span>$${finalPrice}</span></div>
            `;
            priceDisplay.dataset.total = finalPrice;
        } else {
            priceDisplay.style.display = 'none';
        }
    };

    [checkInInput, checkOutInput, roomTypeInput].forEach(el => el.addEventListener('change', updateSummary));

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        // Use session check from PHP if possible, otherwise rely on JS check
        // We will send the request anyway, as PHP calculates pricing/userId securely now.

        const bookingData = {
            hotelId: hotelId,
            hotelName: hotelInput.value,
            fullName: document.getElementById('fullName').value,
            phone: document.getElementById('phone').value,
            checkIn: checkInInput.value,
            checkOut: checkOutInput.value,
            guests: document.getElementById('guests').value,
            roomType: roomTypeInput.value,
            totalPrice: priceDisplay.dataset.total
        };

        const userId = sessionStorage.getItem('userId');
        if (userId) bookingData.userId = userId;

        try {
            const res = await fetch('api/book.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(bookingData)
            });

            let result;
            try {
                result = await res.json();
            } catch (err) {
                console.error("Non-JSON response:", await res.text());
                throw new Error("استجابة غير صالحة من الخادم");
            }

            if (result.success) {
                const notification = document.getElementById('notification');
                if (notification) {
                    notification.classList.remove('hidden');
                    notification.scrollIntoView({ behavior: 'smooth' });
                }

                // Disable button
                const btn = form.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.textContent = 'جاري التحويل...';
                }

                setTimeout(() => {
                    window.location.href = 'profile.php';
                }, 1500);
            } else {
                alert('فشل الحجز: ' + (result.message || 'خطأ غير معروف'));
                if (result.message === 'User not logged in') {
                    alert("يبدو أن جلسة العمل انتهت. يرجى تسجيل الدخول مرة أخرى.");
                    window.location.href = 'login.php';
                }
            }
        } catch (e) {
            console.error("Booking error", e);
            alert('حدث خطأ تقني أثناء الحجز:\n' + e.message);
        }
    });
}


// --- Auth Pages Logic ---

function initLoginForm() {
    const form = document.getElementById('loginForm');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        try {
            const res = await fetch('api/login.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email, password })
            });

            // Clean response in case of PHP warnings/notices mixed with JSON
            const textHTML = await res.text();
            const jsonStart = textHTML.indexOf('{');
            const jsonEnd = textHTML.lastIndexOf('}');

            if (jsonStart === -1 || jsonEnd === -1) {
                console.error("Invalid response format:", textHTML);
                throw new Error("استجابة غير صالحة من الخادم");
            }

            const cleanerJson = textHTML.substring(jsonStart, jsonEnd + 1);

            let result;
            try {
                result = JSON.parse(cleanerJson);
            } catch (e) {
                console.error("JSON Parse Error:", e);
                throw new Error("فشل معالجة بيانات الدخول");
            }

            if (result.success) {
                sessionStorage.setItem('userId', result.user.id);
                sessionStorage.setItem('userRole', result.user.role);
                sessionStorage.setItem('userName', result.user.full_name);
                window.location.href = result.user.role === 'admin' ? 'admin.php' : 'index.php';
            } else {
                alert(result.message);
            }
        } catch (e) {
            console.error("Login error", e);
            alert("حدث خطأ في الاتصال: " + e.message);
        }
    });
}

function initRegisterUserForm() {
    const form = document.getElementById('registerUserForm');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const password = document.getElementById('password').value;
        const confirm = document.getElementById('confirmPassword').value;

        if (password !== confirm) {
            alert('كلمات المرور غير متطابقة!');
            return;
        }

        const userData = {
            fullName: document.getElementById('fullName').value,
            email: document.getElementById('email').value,
            phone: document.getElementById('phone').value,
            password: password
        };

        try {
            const res = await fetch('api/register.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(userData)
            });

            const text = await res.text();

            let result;
            try {
                // Try to extract JSON from potentially messy output
                const jsonStart = text.indexOf('{');
                const jsonEnd = text.lastIndexOf('}');
                if (jsonStart !== -1 && jsonEnd !== -1) {
                    result = JSON.parse(text.substring(jsonStart, jsonEnd + 1));
                } else {
                    throw new Error('Invalid response format');
                }
            } catch (err) {
                console.error("Server Error:", text);
                alert('حدث خطأ في الخادم: ' + text.substring(0, 100)); // Show snippet
                return;
            }

            if (result.success) {
                alert('تم إنشاء الحساب بنجاح! سيتم توجيهك لصفحة الدخول.');
                window.location.href = 'login.php';
            } else {
                alert('فشل التسجيل: ' + result.message);
            }
        } catch (e) {
            console.error("Registration error", e);
            alert('خطأ في الاتصال: ' + e.message);
        }
    });
}

function initRegisterHotelForm() {
    const form = document.getElementById('registerHotelForm');
    if (!form) return;

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        alert('تم إرسال طلب الانضمام بنجاح! سنتواصل معك قريباً.');
        window.location.href = 'index.php';
    });
}
