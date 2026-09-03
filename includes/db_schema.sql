-- Digitaload - InsForge PostgreSQL Database Schema

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    insforge_auth_id VARCHAR(255) UNIQUE,
    role VARCHAR(50) DEFAULT 'client',
    name VARCHAR(255),
    email VARCHAR(255) UNIQUE,
    phone VARCHAR(20),
    profile_image_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Partners Table
CREATE TABLE IF NOT EXISTS partners (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    user_id UUID REFERENCES users(id),
    city VARCHAR(100),
    state VARCHAR(100),
    pan_number TEXT,
    aadhaar_number TEXT,
    company_name VARCHAR(255),
    gst_number VARCHAR(100),
    bank_acc_number TEXT,
    bank_ifsc VARCHAR(50),
    account_holder_name VARCHAR(255),
    bio VARCHAR(200),
    is_approved BOOLEAN DEFAULT FALSE,
    requested_changes JSONB,
    badge_tier VARCHAR(50) DEFAULT 'bronze',
    commission_percentage DECIMAL(5,2) DEFAULT 20.00,
    total_approved_clients INT DEFAULT 0
);

-- Clients Table
CREATE TABLE IF NOT EXISTS clients (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    name VARCHAR(255),
    email VARCHAR(255),
    phone VARCHAR(20),
    service_type VARCHAR(255),
    budget_range VARCHAR(100),
    requirements TEXT,
    referred_by_partner_id UUID REFERENCES users(id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    client_id UUID REFERENCES clients(id),
    partner_id UUID REFERENCES users(id),
    service_name VARCHAR(255),
    actual_price DECIMAL(10,2),
    partner_price DECIMAL(10,2),
    status VARCHAR(50) DEFAULT 'Enquiry',
    invoice_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Partner Commissions Table
CREATE TABLE IF NOT EXISTS partner_commissions (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    order_id UUID REFERENCES orders(id),
    partner_id UUID REFERENCES users(id),
    commission_amount DECIMAL(10,2),
    is_payment_claimed BOOLEAN DEFAULT FALSE,
    is_admin_approved BOOLEAN DEFAULT FALSE,
    claimed_at TIMESTAMP
);

-- Default Admin Seeding Query (Email: ak0002711@gmail.com)
INSERT INTO users (insforge_auth_id, role, name, email, phone)
VALUES ('auth-admin-main', 'admin', 'Ashish Sharma (Admin)', 'ak0002711@gmail.com', '+91 9695144087')
ON CONFLICT (email) DO UPDATE SET role = 'admin';
