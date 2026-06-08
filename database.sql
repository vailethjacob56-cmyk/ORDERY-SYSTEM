-- Mgahawa wa Mtaani Database Schema
CREATE DATABASE IF NOT EXISTS mgahawa_system;
USE mgahawa_system;

CREATE TABLE IF NOT EXISTS foods (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    price INT NOT NULL,
    description TEXT
);

CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_name VARCHAR(255) NOT NULL,
    food_id INT NOT NULL,
    quantity INT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    order_date DATETIME NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'Pending',
    FOREIGN KEY(food_id) REFERENCES foods(id)
);

-- Insert food items
INSERT IGNORE INTO foods (name, price, description) VALUES
('Ugali na Maharage', 1500, 'Ngano za kawaida na maharage ya mchuzi ya kitamu.'),
('Wali na Nyama', 3000, 'Wali mweupe na nyama ya kitoweo yenye viungo vya asili.'),
('Chipsi Mayai', 3000, 'Chipsi za mtaani zenye mayai ya kukaanga - chakula cha kawaida.'),
('Pilau', 2000, 'Pilau tajiri ya mdalasini na karafuu kama ya sehemu nyingi za Tanzania.'),
('Kuku', 3000, 'Kuku wa nazi wa kienyeji uliopikwa kwa viungo vya kitanzania.'),
('Mchemsho wa Samaki', 2500, 'Samaki wa baharini kwa mchuzi wa nazi na limau.'),
('Sambusa', 200, 'Sambusa moto yenye nyama au mboga, maarufu kwa iftar na vinywaji.'),
('Vitumbua', 200, 'Vitumbua laini vya mkate wa nazi, kitafunwa cha asubuhi.'),
('Chai na Mandazi', 1000, 'Chai moto ya tangawizi kwa pamoja na mandazi laini.'),
('Soda', 1000, 'Kinywaji baridi cha kuchangia mlo wako.'),
('Ndizi Kaanga', 1200, 'Ndizi zilizopikwa kwa mafuta kidogo, kitafunwa tamu.'),
('Biriani', 3500, 'Biriani ya tamu na viungo vya kitanzania.'),
('Msafara', 2500, 'Msafara wa nyama na wali, chakula cha mzunguko wa mtandao.'),
('Mshikaki', 1800, 'Mshikaki wa nyama ya kuchoma kwa mchuzi wa tangawizi.'),
('Mchuzi wa Ndizi', 2200, 'Mchuzi wa ndizi ya nazi na nyama, maarufu kwa udders.'),
('Kachumbari', 900, 'Saladi ya nyanya, vitunguu na pilipili kwa ladha kali.'),
('Matoke', 1400, 'Matoke yaliyonywa kwa viungo vya kienyeji.');

-- Insert admin users
INSERT IGNORE INTO users (username, password_hash) VALUES
('14325132/T.24', '$2y$10$Z1PU8L7HKz5VN3L7L0L7L.K8N5K9L0L8L9M0M1M2M3M4M5M6M7M8M9N0'),
('12345678/T.90', '$2y$10$X0X1X2X3X4X5X6X7X8X9Y0Y1Y2Y3Y4Y5Y6Y7Y8Y9Z0Z1Z2Z3Z4Z5Z6Z7'),
('98452177/T.31', '$2y$10$A1A2A3A4A5A6A7A8A9B0B1B2B3B4B5B6B7B8B9C0C1C2C3C4C5C6C7');

-- Insert sample orders
INSERT IGNORE INTO orders (customer_name, food_id, quantity, phone, address, order_date, status) VALUES
('Ali', 1, 2, '0710000001', 'Mtaa A, Jiji', '2026-06-01 12:00:00', 'Pending'),
('Asha', 4, 1, '0710000002', 'Mtaa B, Jiji', '2026-06-02 14:30:00', 'Delivered'),
('Juma', 2, 3, '0710000003', 'Mtaa C, Jiji', '2026-06-03 18:15:00', 'Pending'),
('Fatuma', 7, 5, '0710000004', 'Mtaa D, Jiji', '2026-06-04 11:20:00', 'Pending'),
('Hassan', 12, 2, '0710000005', 'Mtaa E, Jiji', '2026-06-04 13:45:00', 'Delivered'),
('Morris', 10, 1, '0710000006', 'Mtaa F, Jiji', '2026-06-05 09:10:00', 'Pending');
