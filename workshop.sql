SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS workshop;
USE workshop;


CREATE TABLE admins (
  admin_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
);

INSERT INTO admins (name,email,password) VALUES
('ADMIN','admin@gmail.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE cars (
    car_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    car_license_no VARCHAR(50) NOT NULL UNIQUE,
    car_engine_no VARCHAR(50) NOT NULL UNIQUE,
    car_model VARCHAR(100),
    car_year YEAR,         
    car_color VARCHAR(30),  
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);


CREATE TABLE mechanics (
    mechanic_id INT AUTO_INCREMENT PRIMARY KEY,
    mechanic_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    mechanic_image VARCHAR(255), 
    max_daily_slots INT DEFAULT 4,
    payment_per_slot DECIMAL(10,2) DEFAULT 500,
    daily_slot_salary DECIMAL(10,2) DEFAULT 200
);

INSERT INTO mechanics 
(mechanic_name, phone, mechanic_image, max_daily_slots, payment_per_slot, daily_slot_salary) 
VALUES
('Rahim Uddin','01710000001','uploads/mechanics/mecha1.jpg',4,500,200),
('Karim Sheikh','01710000002','uploads/mechanics/mecha2.jpg',4,500,200),
('Jamal Hossain','01710000003','uploads/mechanics/mecha3.jpg',4,500,200),
('Salam Miah','01710000004','uploads/mechanics/mecha4.jpg',4,500,200);

CREATE TABLE appointment_slots (
    slot_id INT AUTO_INCREMENT PRIMARY KEY,
    slot_time VARCHAR(50) NOT NULL
);

INSERT INTO appointment_slots (slot_time) VALUES
('09:00 - 10:00'),
('10:00 - 11:00'),
('11:00 - 12:00'),
('01:00 - 02:00'),
('02:00 - 03:00'),
('03:00 - 04:00');


CREATE TABLE appointments (
    appointment_id INT AUTO_INCREMENT PRIMARY KEY,
    
    user_id INT NOT NULL,
    car_id INT NOT NULL,
    mechanic_id INT NOT NULL,
    slot_id INT NOT NULL,
    
    appointment_date DATE NOT NULL,
    
    service_type ENUM('Regular','Urgent') NOT NULL DEFAULT 'Regular',
    
    service_cost DECIMAL(10,2) NOT NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,


    UNIQUE (mechanic_id, appointment_date, slot_id),


    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (car_id) REFERENCES cars(car_id) ON DELETE CASCADE,
    FOREIGN KEY (mechanic_id) REFERENCES mechanics(mechanic_id) ON DELETE CASCADE,
    FOREIGN KEY (slot_id) REFERENCES appointment_slots(slot_id) ON DELETE CASCADE
);



CREATE TABLE mechanic_shifts (
    shift_id INT AUTO_INCREMENT PRIMARY KEY,
    mechanic_id INT NOT NULL,
    shift_date DATE NOT NULL,
    max_slots INT DEFAULT 4,
    status ENUM('available','off') DEFAULT 'available',
    FOREIGN KEY (mechanic_id) REFERENCES mechanics(mechanic_id),
    UNIQUE KEY unique_shift (mechanic_id, shift_date)
);


-- ============================================
-- QUERY: MECHANIC DAILY SALARY
-- Salary = (Booked Slots * Payment per Slot)
--        + (Total Slots * Daily Slot Salary)
-- ============================================

SELECT 
m.mechanic_name,
a.appointment_date,
COUNT(a.appointment_id) AS booked_slots,
(COUNT(a.appointment_id) * m.payment_per_slot) +
(m.max_daily_slots * m.daily_slot_salary) AS total_daily_salary
FROM mechanics m
LEFT JOIN appointments a
ON m.mechanic_id = a.mechanic_id
GROUP BY m.mechanic_id, a.appointment_date;


SELECT 
m.mechanic_name,
m.max_daily_slots - COUNT(a.appointment_id) AS available_slots
FROM mechanics m
LEFT JOIN appointments a
ON m.mechanic_id = a.mechanic_id
AND a.appointment_date = CURDATE()
GROUP BY m.mechanic_id;

COMMIT;