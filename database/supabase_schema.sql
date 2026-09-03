-- Digitaload - Supabase PostgreSQL Database Schema
-- Run this SQL in Supabase SQL Editor or via database/import_database.php

-- Enable UUID extension
CREATE EXTENSION IF NOT EXISTS "uuid-ossp";

-- Table 1: users
CREATE TABLE IF NOT EXISTS users (
    id VARCHAR(100) PRIMARY KEY,
    insforge_auth_id VARCHAR(100),
    role VARCHAR(50) DEFAULT 'client',
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(50),
    password_hash TEXT,
    profile_image_url TEXT,
    auth_provider VARCHAR(50) DEFAULT 'email',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table 2: partners
CREATE TABLE IF NOT EXISTS partners (
    id VARCHAR(100) PRIMARY KEY,
    user_id VARCHAR(100) REFERENCES users(id) ON DELETE CASCADE,
    city VARCHAR(100),
    state VARCHAR(100),
    pan_number VARCHAR(100),
    aadhaar_number VARCHAR(100),
    company_name VARCHAR(255),
    gst_number VARCHAR(100),
    bank_acc_number VARCHAR(100),
    bank_ifsc VARCHAR(50),
    bio VARCHAR(255),
    is_approved BOOLEAN DEFAULT FALSE,
    badge_tier VARCHAR(50) DEFAULT 'bronze',
    commission_percentage NUMERIC(5,2) DEFAULT 20.00,
    total_approved_clients INT DEFAULT 0,
    requested_changes JSONB,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table 3: clients
CREATE TABLE IF NOT EXISTS clients (
    id VARCHAR(100) PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    phone VARCHAR(50),
    service_type VARCHAR(100),
    budget_range VARCHAR(100),
    requirements TEXT,
    referred_by_partner_id VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table 4: orders
CREATE TABLE IF NOT EXISTS orders (
    id VARCHAR(100) PRIMARY KEY,
    client_id VARCHAR(100),
    partner_id VARCHAR(100),
    service_name VARCHAR(255),
    actual_price NUMERIC(10,2),
    partner_price NUMERIC(10,2),
    status VARCHAR(50) DEFAULT 'Pending',
    invoice_url TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table 5: partner_commissions
CREATE TABLE IF NOT EXISTS partner_commissions (
    id VARCHAR(100) PRIMARY KEY,
    order_id VARCHAR(100),
    partner_id VARCHAR(100),
    commission_amount NUMERIC(10,2),
    is_payment_claimed BOOLEAN DEFAULT FALSE,
    is_admin_approved BOOLEAN DEFAULT FALSE,
    claimed_at TIMESTAMP
);

-- Table 6: messages
CREATE TABLE IF NOT EXISTS messages (
    id VARCHAR(100) PRIMARY KEY,
    sender_id VARCHAR(100),
    receiver_id VARCHAR(100),
    message_body TEXT,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table 7: resources
CREATE TABLE IF NOT EXISTS resources (
    id VARCHAR(100) PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    content_type VARCHAR(50) DEFAULT 'text',
    content_text TEXT,
    file_url TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table 8: system_settings
CREATE TABLE IF NOT EXISTS system_settings (
    id VARCHAR(100) PRIMARY KEY,
    site_name VARCHAR(255) DEFAULT 'Digitaload',
    support_email VARCHAR(255) DEFAULT 'info@digitaload.in',
    support_phone VARCHAR(50) DEFAULT '+91 9695144087',
    default_currency VARCHAR(10) DEFAULT 'INR',
    gst_rate NUMERIC(5,2) DEFAULT 18.00,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed Default Admin User
INSERT INTO users (id, insforge_auth_id, role, name, email, password_hash, phone)
VALUES (
    'u-admin-main',
    'auth-admin-main',
    'admin',
    'Ashish Kumar (Admin)',
    'ak0002711@gmail.com',
    '$2y$10$E.4aF1W1tT9eL0X7xZ4Y4.kQ5T7H3x9wG8V0N1P2Q3R4S5T6U7V8W',
    '+91 9695144087'
) ON CONFLICT (email) DO NOTHING;
