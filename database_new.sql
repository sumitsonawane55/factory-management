
-- Factory Management System Database Schema
-- Version: 3.0

CREATE DATABASE IF NOT EXISTS factory_management;
USE factory_management;

-- 1. Admins Table (Access Control)
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Customers Table (Dual role auth)
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Inventory/Products Table
CREATE TABLE IF NOT EXISTS inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    description TEXT,
    sku VARCHAR(50) UNIQUE NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 0,
    category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Pending', 'In Production', 'Shipped', 'Delivered', 'Cancelled') DEFAULT 'Pending',
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES inventory(id) ON DELETE CASCADE
);

-- 5. Employees Table
CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    role VARCHAR(50) NOT NULL,
    shift ENUM('Day', 'Night', 'Swing') NOT NULL DEFAULT 'Day',
    salary DECIMAL(10, 2) NOT NULL,
    status ENUM('Active', 'On Leave', 'Terminated') DEFAULT 'Active',
    hire_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. Inquiries Table
CREATE TABLE IF NOT EXISTS inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==========================================
-- SEED DATA
-- ==========================================

-- Seed Admin (password: admin123)
INSERT INTO admins (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Seed Inventory (Industrial Electronics/Parts)
INSERT INTO inventory (product_name, description, sku, price, stock_quantity, category) VALUES 
('High-Torque Motor', 'Industrial grade 3-phase AC motor for heavy machinery.', 'MOT-001', 1200.00, 50, 'Motors'),
('Pressure Valve V2', 'Safety valve with digital readout and auto-shutoff.', 'VAL-002', 450.00, 120, 'Valves'),
('Control Board X5', 'Programmable logic controller for assembly lines.', 'PLC-003', 890.00, 30, 'Electronics'),
('Steel Housing', 'Custom forged steel casing for generator sets.', 'HOU-004', 3200.00, 15, 'Fabrication');

-- Seed Employees
INSERT INTO employees (name, role, shift, salary, hire_date) VALUES 
('Robert Smith', 'Production Manager', 'Day', 4500.00, '2022-01-15'),
('Lisa Wong', 'Quality Inspector', 'Day', 3200.00, '2023-03-10'),
('Marcus Brown', 'Technician', 'Night', 2800.00, '2023-06-05'),
('Sarah Jenkins', 'Safety Officer', 'Swing', 3800.00, '2021-11-20');

-- Sample Customer (password: customer123)
INSERT INTO customers (full_name, email, password, phone, address) VALUES 
('Heavy Dynamics Corp', 'procurement@heavydynamics.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '555-0102', '123 Industrial Dr, Metro City');
