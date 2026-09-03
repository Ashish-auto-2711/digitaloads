-- InsForge PostgreSQL Clean Database Schema Migration
-- Project: Digitaload (https://zgigtcw5.us-east.insforge.app)

-- 1. USERS TABLE
CREATE TABLE IF NOT EXISTS users (
    id VARCHAR(64) PRIMARY KEY,
    insforge_auth_id VARCHAR(128),
    role VARCHAR(20) DEFAULT 'client',
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password_hash TEXT NOT NULL,
    phone VARCHAR(30),
    auth_provider VARCHAR(20) DEFAULT 'email',
    profile_image_url TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. PARTNERS TABLE
CREATE TABLE IF NOT EXISTS partners (
    id VARCHAR(64) PRIMARY KEY,
    user_id VARCHAR(64),
    city VARCHAR(100),
    state VARCHAR(100),
    company_name VARCHAR(150),
    gst_number VARCHAR(50),
    pan_number TEXT,
    aadhaar_number TEXT,
    bank_acc_number TEXT,
    bank_ifsc VARCHAR(30),
    bio TEXT,
    is_approved BOOLEAN DEFAULT FALSE,
    requested_changes TEXT,
    badge_tier VARCHAR(30) DEFAULT 'bronze',
    commission_percentage NUMERIC(5,2) DEFAULT 20.00,
    total_approved_clients INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. CLIENTS TABLE
CREATE TABLE IF NOT EXISTS clients (
    id VARCHAR(64) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30),
    company_name VARCHAR(150),
    gstin VARCHAR(50),
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    pincode VARCHAR(20),
    service_type VARCHAR(100),
    budget_range VARCHAR(50),
    requirements TEXT,
    status VARCHAR(30) DEFAULT 'new_lead',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. ORDERS TABLE
CREATE TABLE IF NOT EXISTS orders (
    id VARCHAR(64) PRIMARY KEY,
    client_id VARCHAR(64),
    partner_id VARCHAR(64),
    service_name VARCHAR(150) NOT NULL,
    subtotal NUMERIC(12,2) DEFAULT 0.00,
    gst_amount NUMERIC(12,2) DEFAULT 0.00,
    actual_price NUMERIC(12,2) NOT NULL,
    payment_method VARCHAR(100),
    status VARCHAR(50) DEFAULT 'Pending Verification',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. PARTNER COMMISSIONS TABLE
CREATE TABLE IF NOT EXISTS partner_commissions (
    id VARCHAR(64) PRIMARY KEY,
    partner_id VARCHAR(64),
    order_id VARCHAR(64),
    commission_amount NUMERIC(12,2) NOT NULL,
    is_payment_claimed BOOLEAN DEFAULT FALSE,
    is_admin_approved BOOLEAN DEFAULT FALSE,
    status VARCHAR(30) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. MESSAGES TABLE
CREATE TABLE IF NOT EXISTS messages (
    id VARCHAR(64) PRIMARY KEY,
    sender_id VARCHAR(64) NOT NULL,
    receiver_id VARCHAR(64) NOT NULL,
    message_body TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 7. RESOURCES TABLE
CREATE TABLE IF NOT EXISTS resources (
    id VARCHAR(64) PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    content_type VARCHAR(30) DEFAULT 'text',
    content_text TEXT,
    file_url TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 8. NOTIFICATIONS TABLE
CREATE TABLE IF NOT EXISTS notifications (
    id VARCHAR(64) PRIMARY KEY,
    user_id VARCHAR(64),
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 9. INVOICES TABLE
CREATE TABLE IF NOT EXISTS invoices (
    id VARCHAR(64) PRIMARY KEY,
    order_id VARCHAR(64),
    client_id VARCHAR(64),
    subtotal NUMERIC(12,2) NOT NULL,
    gst_amount NUMERIC(12,2) NOT NULL,
    grand_total NUMERIC(12,2) NOT NULL,
    status VARCHAR(30) DEFAULT 'issued',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 10. SYSTEM SETTINGS TABLE
CREATE TABLE IF NOT EXISTS system_settings (
    id VARCHAR(64) PRIMARY KEY,
    site_name VARCHAR(100) DEFAULT 'Digitaload',
    support_email VARCHAR(150),
    support_phone VARCHAR(50),
    default_currency VARCHAR(10) DEFAULT 'INR',
    gst_rate NUMERIC(5,2) DEFAULT 18.00,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 11. INITIAL MAIN ADMIN USER SEED
INSERT INTO users (id, insforge_auth_id, role, name, email, password_hash, phone)
VALUES ('u-admin-main', 'auth-admin-main', 'admin', 'Ashish Sharma (Admin)', 'ak0002711@gmail.com', '$2y$10$aPCPefJChNlZcMjA176q/OWxVMsOw5xDkkjwGM4PZhY9xdAH6Vvwy', '+91 9695144087')
ON CONFLICT (email) DO NOTHING;
