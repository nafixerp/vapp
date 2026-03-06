-- Vyabari / Kuri Management System Database Schema
-- MySQL

CREATE DATABASE IF NOT EXISTS vyabari_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vyabari_db;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    phone VARCHAR(20) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    address TEXT,
    id_proof VARCHAR(50),
    id_number VARCHAR(50),
    profile_image VARCHAR(255),
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Kuri (Chit Fund) groups
CREATE TABLE kuris (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    kuri_code VARCHAR(20) UNIQUE NOT NULL,
    total_amount DECIMAL(12,2) NOT NULL,
    monthly_installment DECIMAL(12,2) NOT NULL,
    total_members INT NOT NULL,
    duration_months INT NOT NULL,
    commission_percent DECIMAL(5,2) DEFAULT 5.00,
    start_date DATE NOT NULL,
    end_date DATE,
    status ENUM('upcoming', 'active', 'completed', 'cancelled') DEFAULT 'upcoming',
    description TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Kuri Members (mapping users to kuri groups)
CREATE TABLE kuri_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kuri_id INT NOT NULL,
    user_id INT NOT NULL,
    ticket_number INT NOT NULL,
    joined_date DATE NOT NULL,
    status ENUM('active', 'won', 'completed', 'withdrawn') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kuri_id) REFERENCES kuris(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id),
    UNIQUE KEY unique_kuri_ticket (kuri_id, ticket_number)
);

-- Kuri Draws / Auctions
CREATE TABLE kuri_draws (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kuri_id INT NOT NULL,
    month_number INT NOT NULL,
    draw_date DATE NOT NULL,
    winner_member_id INT,
    prize_amount DECIMAL(12,2),
    commission_amount DECIMAL(12,2),
    dividend_per_member DECIMAL(12,2),
    draw_method ENUM('auction', 'lottery', 'prearranged') DEFAULT 'auction',
    lowest_bid DECIMAL(12,2),
    status ENUM('scheduled', 'completed', 'cancelled') DEFAULT 'scheduled',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kuri_id) REFERENCES kuris(id) ON DELETE CASCADE,
    FOREIGN KEY (winner_member_id) REFERENCES kuri_members(id)
);

-- Payments / Installments
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kuri_id INT NOT NULL,
    kuri_member_id INT NOT NULL,
    draw_id INT,
    amount DECIMAL(12,2) NOT NULL,
    payment_type ENUM('installment', 'prize_payout', 'refund', 'commission', 'dividend') NOT NULL,
    payment_method ENUM('cash', 'bank_transfer', 'upi', 'cheque', 'online') DEFAULT 'cash',
    payment_date DATE NOT NULL,
    due_date DATE,
    reference_number VARCHAR(50),
    receipt_number VARCHAR(50),
    status ENUM('paid', 'pending', 'overdue', 'partial', 'refunded') DEFAULT 'pending',
    notes TEXT,
    collected_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kuri_id) REFERENCES kuris(id),
    FOREIGN KEY (kuri_member_id) REFERENCES kuri_members(id),
    FOREIGN KEY (draw_id) REFERENCES kuri_draws(id),
    FOREIGN KEY (collected_by) REFERENCES users(id)
);

-- Chart of Accounts (Double Entry Accounting)
CREATE TABLE accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_code VARCHAR(20) UNIQUE NOT NULL,
    account_name VARCHAR(100) NOT NULL,
    account_type ENUM('asset', 'liability', 'income', 'expense', 'equity') NOT NULL,
    parent_id INT,
    description TEXT,
    is_system TINYINT(1) DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES accounts(id)
);

-- Journal Entries (Double Entry Accounting)
CREATE TABLE journal_entries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entry_number VARCHAR(30) UNIQUE NOT NULL,
    entry_date DATE NOT NULL,
    description TEXT NOT NULL,
    reference_type VARCHAR(50),
    reference_id INT,
    total_amount DECIMAL(12,2) NOT NULL,
    status ENUM('posted', 'draft', 'reversed') DEFAULT 'posted',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Journal Items (individual debit/credit lines)
CREATE TABLE journal_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    journal_entry_id INT NOT NULL,
    account_id INT NOT NULL,
    debit DECIMAL(12,2) DEFAULT 0.00,
    credit DECIMAL(12,2) DEFAULT 0.00,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (journal_entry_id) REFERENCES journal_entries(id) ON DELETE CASCADE,
    FOREIGN KEY (account_id) REFERENCES accounts(id)
);

-- Meetings
CREATE TABLE meetings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kuri_id INT,
    title VARCHAR(200) NOT NULL,
    meeting_date DATETIME NOT NULL,
    location VARCHAR(255),
    agenda TEXT,
    status ENUM('scheduled', 'completed', 'cancelled') DEFAULT 'scheduled',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kuri_id) REFERENCES kuris(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Announcements
CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    target ENUM('all', 'admin', 'members') DEFAULT 'all',
    kuri_id INT,
    priority ENUM('low', 'normal', 'high', 'urgent') DEFAULT 'normal',
    status ENUM('active', 'archived') DEFAULT 'active',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kuri_id) REFERENCES kuris(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Notifications
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('payment_due', 'meeting', 'auction_result', 'announcement', 'general') NOT NULL,
    reference_type VARCHAR(50),
    reference_id INT,
    is_read TINYINT(1) DEFAULT 0,
    sent_via ENUM('app', 'sms', 'whatsapp', 'push') DEFAULT 'app',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Audit Log
CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(50),
    entity_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Default Chart of Accounts
INSERT INTO accounts (account_code, account_name, account_type, is_system) VALUES
('1000', 'Cash', 'asset', 1),
('1010', 'Bank Account', 'asset', 1),
('1020', 'UPI Collections', 'asset', 1),
('1100', 'Accounts Receivable', 'asset', 1),
('1200', 'Kuri Fund Pool', 'asset', 1),
('2000', 'Accounts Payable', 'liability', 1),
('2100', 'Member Deposits', 'liability', 1),
('2200', 'Prize Payable', 'liability', 1),
('3000', 'Owner Equity', 'equity', 1),
('3100', 'Retained Earnings', 'equity', 1),
('4000', 'Commission Income', 'income', 1),
('4010', 'Interest Income', 'income', 1),
('4020', 'Dividend Income', 'income', 1),
('5000', 'Prize Expense', 'expense', 1),
('5010', 'Operating Expense', 'expense', 1),
('5020', 'Refund Expense', 'expense', 1);

-- Default Admin User (password: admin123)
INSERT INTO users (name, email, phone, password, role) VALUES
('Administrator', 'admin@vyabari.com', '9999999999', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
