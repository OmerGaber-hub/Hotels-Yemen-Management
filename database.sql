-- Database Structure
CREATE DATABASE IF NOT EXISTS yemen_hotels;
USE yemen_hotels;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Hotels Table
CREATE TABLE IF NOT EXISTS hotels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    location VARCHAR(200) NOT NULL,
    governorate VARCHAR(50) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    rating DECIMAL(2, 1) DEFAULT 0.0,
    image VARCHAR(255),
    features JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bookings Table
CREATE TABLE IF NOT EXISTS bookings (
    id VARCHAR(50) PRIMARY KEY,
    user_id INT,
    hotel_id INT,
    hotel_name VARCHAR(150),
    customer_name VARCHAR(100),
    phone VARCHAR(20),
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    guests INT DEFAULT 1,
    room_type VARCHAR(50),
    total_price DECIMAL(10, 2),
    status ENUM('Pending', 'Confirmed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE SET NULL
);

-- Seed Data for Hotels
INSERT INTO hotels (name, location, governorate, description, price, rating, image, features) VALUES 
('فندق سبأ السياحي', 'صنعاء - التحرير', 'sanaa', 'فندق عريق يقع في قلب العاصمة صنعاء، يتميز بطابعه المعماري الفريد وخدماته الراقية.', 120.00, 4.5, 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/295963328.jpg?k=10abc5e2d677611a9166617066632460e5138166576b50259740523423758362&o=&hp=1', '["واي فاي مجاني", "مسبح", "افطار مجاني", "جيم"]'),
('فندق جولدمور', 'عدن - التواهي', 'aden', 'إطلالة ساحرة على خليج عدن وشواطئها الذهبية، يوفر تجربة إقامة لا تنسى.', 150.00, 4.8, 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/05/e5/22/0c/gold-mohur-hotel-chalets.jpg?w=700&h=-1&s=1', '["إطلالة بحرية", "مطعم فاخر", "خدمة غرف 24 ساعة"]'),
('منتجع سقطرى البيئي', 'سقطرى - حديبو', 'socotra', 'عش تجربة التناغم مع الطبيعة الخلابة في جزيرة الأحلام سقطرى.', 200.00, 4.9, 'https://socotra-eco-tours.com/wp-content/uploads/2023/10/A6301380.jpg', '["رحلات استكشافية", "غوص", "طعام محلي"]'),
('فندق تاج سبأ', 'صنعاء - سيف بن ذي يزن', 'sanaa', 'الرفاهية والفخامة في أرقى أحياء صنعاء، مناسب لرجال الأعمال والعائلات.', 180.00, 4.7, 'https://fastly.4sqi.net/img/general/600x600/52675988_0L0Q_Q0Q_Q0Q_Q0Q_Q0Q_Q0Q_Q0Q_Q0Q.jpg', '["قاعات اجتماعات", "سبا", "موقف سيارات"]'),
('فندق برج السلام', 'صنعاء القديمة', 'sanaa', 'إطلالة بانورامية ساحرة على أحياء صنعاء القديمة، يعكس التراث اليمني الأصيل.', 100.00, 4.6, 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/07/ba/d5/92/burj-al-salam-hotel.jpg?w=700&h=-1&s=1', '["تراثي", "مقهى شعبي", "واي فاي"]');

-- Seed Data for Admin User (Password: 123456)
-- Note: In production, passwords should be hashed using password_hash()
INSERT INTO users (full_name, email, phone, password, role) VALUES 
('المدير العام', 'admin@yemenhotels.com', '777000000', '123456', 'admin');
