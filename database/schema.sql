CREATE DATABASE IF NOT EXISTS income_expense_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE income_expense_db;

-- ตารางผู้ใช้งาน
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ตารางหมวดหมู่รายรับ-รายจ่าย
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    name VARCHAR(80) NOT NULL,
    type ENUM('income', 'expense') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_categories_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ตารางรายการรายรับ-รายจ่าย
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    type ENUM('income', 'expense') NOT NULL,
    amount DECIMAL(12, 2) NOT NULL,
    note VARCHAR(255) NULL,
    transaction_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_transactions_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_transactions_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ข้อมูลหมวดหมู่เริ่มต้น (user_id เป็น NULL เพื่อใช้ร่วมกันเป็นค่าเริ่มต้น)
INSERT INTO categories (user_id, name, type) VALUES
    (NULL, 'เงินเดือน / ค่าแรง', 'income'),
    (NULL, 'รายได้เสริม / ฟรีแลนซ์', 'income'),
    (NULL, 'ค่าอาหารและเครื่องดื่ม', 'expense'),
    (NULL, 'ค่าเดินทาง / น้ำมัน', 'expense'),
    (NULL, 'ของใช้ส่วนตัว', 'expense'),
    (NULL, 'บิล / ค่าสาธารณูปโภค', 'expense');