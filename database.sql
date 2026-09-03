-- ==========================================================================
-- Digitaload Production Database Schema & Seed Data
-- InsForge BaaS Backend (PostgreSQL)
-- Project ID: 9b10b005-33e4-4de2-95f0-be2a41e4c0d8
-- Endpoint: https://9b10b005-33e4-4de2-95f0-be2a41e4c0d8.insforge.app
-- ==========================================================================

-- Enable UUID extension if supported
CREATE EXTENSION IF NOT EXISTS "uuid-ossp";

-- ==========================================================================
-- 1. TABLE DEFINITIONS (DDL)
-- ==========================================================================

-- 1.1 USERS TABLE
CREATE TABLE IF NOT EXISTS users (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    insforge_auth_id VARCHAR(255) UNIQUE,
    role VARCHAR(50) DEFAULT 'client', -- 'admin', 'partner', 'client'
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255),
    phone VARCHAR(50),
    profile_image_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 1.2 PARTNERS TABLE
CREATE TABLE IF NOT EXISTS partners (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    user_id UUID REFERENCES users(id) ON DELETE CASCADE,
    city VARCHAR(100),
    state VARCHAR(100),
    pan_number VARCHAR(100),
    aadhaar_number VARCHAR(100),
    bank_account_name VARCHAR(255),
    bank_account_number VARCHAR(100),
    bank_ifsc VARCHAR(50),
    badge_tier VARCHAR(50) DEFAULT 'bronze', -- 'bronze', 'premium', 'diamond', 'sales_god'
    agency_name VARCHAR(255),
    total_sales INT DEFAULT 0,
    is_approved BOOLEAN DEFAULT TRUE,
    bio TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ⚠️ Column Migration Guarantee for Pre-existing Partners Table
ALTER TABLE partners ADD COLUMN IF NOT EXISTS user_id UUID REFERENCES users(id) ON DELETE CASCADE;
ALTER TABLE partners ADD COLUMN IF NOT EXISTS city VARCHAR(100);
ALTER TABLE partners ADD COLUMN IF NOT EXISTS state VARCHAR(100);
ALTER TABLE partners ADD COLUMN IF NOT EXISTS pan_number VARCHAR(100);
ALTER TABLE partners ADD COLUMN IF NOT EXISTS aadhaar_number VARCHAR(100);
ALTER TABLE partners ADD COLUMN IF NOT EXISTS bank_account_name VARCHAR(255);
ALTER TABLE partners ADD COLUMN IF NOT EXISTS bank_account_number VARCHAR(100);
ALTER TABLE partners ADD COLUMN IF NOT EXISTS bank_ifsc VARCHAR(50);
ALTER TABLE partners ADD COLUMN IF NOT EXISTS badge_tier VARCHAR(50) DEFAULT 'bronze';
ALTER TABLE partners ADD COLUMN IF NOT EXISTS agency_name VARCHAR(255);
ALTER TABLE partners ADD COLUMN IF NOT EXISTS total_sales INT DEFAULT 0;
ALTER TABLE partners ADD COLUMN IF NOT EXISTS is_approved BOOLEAN DEFAULT TRUE;
ALTER TABLE partners ADD COLUMN IF NOT EXISTS bio TEXT;
ALTER TABLE partners ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

-- 1.3 SERVICES & PACKAGES TABLE
CREATE TABLE IF NOT EXISTS services (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    slug VARCHAR(100) UNIQUE NOT NULL,
    category VARCHAR(100) NOT NULL, -- 'web_apps', 'ai_automation', 'brand_social'
    title VARCHAR(255) NOT NULL,
    description TEXT,
    base_price_inr DECIMAL(12, 2) NOT NULL,
    base_price_usd DECIMAL(12, 2) NOT NULL,
    mrp_inr DECIMAL(12, 2) NOT NULL,
    mrp_usd DECIMAL(12, 2) NOT NULL,
    delivery_days INT DEFAULT 5,
    badge_text VARCHAR(100),
    badge_type VARCHAR(50) DEFAULT 'premium',
    features_json JSONB,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 1.4 CLIENTS TABLE
CREATE TABLE IF NOT EXISTS clients (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    partner_id UUID REFERENCES partners(id) ON DELETE SET NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    service_interested VARCHAR(255),
    selected_currency VARCHAR(10) DEFAULT 'INR', -- 'INR', 'USD'
    quoted_price DECIMAL(12, 2) DEFAULT 0.00,
    status VARCHAR(50) DEFAULT 'new', -- 'new', 'contacted', 'converted', 'closed'
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 1.5 ORDERS TABLE
CREATE TABLE IF NOT EXISTS orders (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    client_id UUID REFERENCES clients(id) ON DELETE CASCADE,
    partner_id UUID REFERENCES partners(id) ON DELETE SET NULL,
    service_name VARCHAR(255) NOT NULL,
    base_price DECIMAL(12, 2) NOT NULL,
    admin_panel_included BOOLEAN DEFAULT FALSE,
    listing_count INT DEFAULT 0,
    listing_type VARCHAR(50) DEFAULT 'with_plan', -- 'with_plan', 'without_plan'
    selected_currency VARCHAR(10) DEFAULT 'INR', -- 'INR', 'USD'
    quoted_price DECIMAL(12, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending', -- 'pending', 'in_progress', 'completed', 'cancelled'
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 1.6 PARTNER COMMISSIONS TABLE
CREATE TABLE IF NOT EXISTS partner_commissions (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    partner_id UUID REFERENCES partners(id) ON DELETE CASCADE,
    order_id UUID REFERENCES orders(id) ON DELETE CASCADE,
    commission_rate DECIMAL(5, 2) NOT NULL, -- e.g. 20.00, 25.00, 30.00, 35.00
    commission_amount DECIMAL(12, 2) NOT NULL,
    selected_currency VARCHAR(10) DEFAULT 'INR', -- 'INR', 'USD'
    payout_status VARCHAR(50) DEFAULT 'unpaid', -- 'unpaid', 'processing', 'paid'
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 1.7 MESSAGES TABLE
CREATE TABLE IF NOT EXISTS messages (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    subject VARCHAR(255),
    message TEXT NOT NULL,
    selected_currency VARCHAR(10) DEFAULT 'INR',
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 1.8 DOWNLOADABLE RESOURCES TABLE
CREATE TABLE IF NOT EXISTS resources (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL, -- 'proposal_template', 'sales_deck', 'brand_assets'
    file_url VARCHAR(500) NOT NULL,
    file_size_mb DECIMAL(5, 2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==========================================================================
-- 2. SEED DATA INSERTION (EXHAUSTIVE PROD DATA)
-- ==========================================================================

-- 2.1 USERS & ADMIN ACCOUNTS
INSERT INTO users (id, insforge_auth_id, role, name, email, password_hash, phone, profile_image_url)
VALUES 
('a0eebc99-9c0b-4ef8-bb6d-6bb9bd380a11', 'auth_admin_001', 'admin', 'Ashish Sharma', 'admin@digitaload.in', '$2y$10$e8.ZlE9fCg.h.1wA7uF2c.J3bQ2X5kZ8yG8Q7W6E5R4T3Y2U1I0O', '+91 9695144087', 'https://i.ibb.co/jPcjpQcB/Chat-GPT-Image-Jul-11-2026-04-58-36-PM-1.png'),
('b0eebc99-9c0b-4ef8-bb6d-6bb9bd380a22', 'auth_partner_001', 'partner', 'Rajesh Gupta', 'rajesh.gupta@example.com', '$2y$10$e8.ZlE9fCg.h.1wA7uF2c.J3bQ2X5kZ8yG8Q7W6E5R4T3Y2U1I0O', '+91 9876543210', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=300&q=80'),
('c0eebc99-9c0b-4ef8-bb6d-6bb9bd380a33', 'auth_partner_002', 'partner', 'Meera Patel', 'meera.patel@example.com', '$2y$10$e8.ZlE9fCg.h.1wA7uF2c.J3bQ2X5kZ8yG8Q7W6E5R4T3Y2U1I0O', '+91 9876543211', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80'),
('d0eebc99-9c0b-4ef8-bb6d-6bb9bd380a44', 'auth_partner_003', 'partner', 'Amit Sharma', 'amit.sharma@example.com', '$2y$10$e8.ZlE9fCg.h.1wA7uF2c.J3bQ2X5kZ8yG8Q7W6E5R4T3Y2U1I0O', '+91 9876543212', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80'),
('e0eebc99-9c0b-4ef8-bb6d-6bb9bd380a55', 'auth_partner_004', 'partner', 'Priya Singh', 'priya.singh@example.com', '$2y$10$e8.ZlE9fCg.h.1wA7uF2c.J3bQ2X5kZ8yG8Q7W6E5R4T3Y2U1I0O', '+91 9876543213', 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=300&q=80')
ON CONFLICT (email) DO UPDATE SET 
    name = EXCLUDED.name,
    role = EXCLUDED.role,
    phone = EXCLUDED.phone;

-- 2.2 PARTNERS PROFILES
INSERT INTO partners (id, user_id, city, state, pan_number, aadhaar_number, bank_account_name, bank_account_number, bank_ifsc, badge_tier, agency_name, total_sales, is_approved, bio)
VALUES 
('f0eebc99-9c0b-4ef8-bb6d-6bb9bd380a66', 'b0eebc99-9c0b-4ef8-bb6d-6bb9bd380a22', 'Delhi', 'Delhi', 'ABCDE1234F', '123456789012', 'Rajesh Gupta', '918273645019', 'SBIN0001234', 'sales_god', 'Gupta Digital Media', 42, TRUE, 'Top 1% Sales God Partner specializing in D2C e-commerce growth & brand transformations.'),
('f1eebc99-9c0b-4ef8-bb6d-6bb9bd380a77', 'c0eebc99-9c0b-4ef8-bb6d-6bb9bd380a33', 'Mumbai', 'Maharashtra', 'FGHIJ5678K', '987654321098', 'Meera Patel', '102938475601', 'HDFC0005678', 'diamond', 'Patel Tech Solutions', 28, TRUE, 'Diamond Tier Partner driving AI chatbot & WhatsApp workflow automation for SMBs.'),
('f2eebc99-9c0b-4ef8-bb6d-6bb9bd380a88', 'd0eebc99-9c0b-4ef8-bb6d-6bb9bd380a44', 'Bengaluru', 'Karnataka', 'KLMNO9012P', '456789012345', 'Amit Sharma', '564738291023', 'ICIC0009012', 'premium', 'Sharma Marketing', 15, TRUE, 'Premium Partner focused on high-speed custom website builds for local retail brands.'),
('f3eebc99-9c0b-4ef8-bb6d-6bb9bd380b00', 'e0eebc99-9c0b-4ef8-bb6d-6bb9bd380a55', 'Lucknow', 'Uttar Pradesh', 'PQRST3456U', '678901234567', 'Priya Singh', '786950413289', 'UTIB0003456', 'bronze', 'Singh Digital', 6, TRUE, 'Bronze Partner helping startups launch Amazon/Flipkart listings & legal setups.')
ON CONFLICT (id) DO NOTHING;

-- 2.3 SERVICES CATALOG
INSERT INTO services (id, slug, category, title, description, base_price_inr, base_price_usd, mrp_inr, mrp_usd, delivery_days, badge_text, badge_type, features_json)
VALUES 
('a1000000-0000-0000-0000-000000000001', 'starter-website', 'web_apps', 'Starter Website', 'Single page high-speed portfolio or landing page with 1 year Hostinger SSD hosting.', 9999.00, 360.00, 12499.00, 450.00, 5, 'STARTER', 'bronze', '["1 Year Free Hosting on Hostinger SSD", "1-Page High-Speed Mobile First Design", "Contact Form & WhatsApp Widget integration", "Sub-second page load & Free SSL"]'),
('a1000000-0000-0000-0000-000000000002', 'custom-website-package', 'web_apps', 'Custom Website Package', 'Up to 5 custom pages engineered for Hostinger SSD servers with zero framework bloat.', 16999.00, 612.00, 21248.00, 765.00, 5, 'POPULAR', 'premium', '["1 Year Free Hosting on Hostinger SSD", "Up to 5 Custom Pages", "Sub-second page load speed & Free SSL Certificate", "Pure CSS/Vanilla JS zero-bloat mobile design"]'),
('a1000000-0000-0000-0000-000000000003', 'ecommerce-web-package', 'web_apps', 'E-Commerce Web Package', 'Full online store with Razorpay/Cashfree gateway & automated WhatsApp order alerts.', 27999.00, 1008.00, 34998.00, 1260.00, 5, 'BEST VALUE', 'sales_god', '["Full E-Commerce Store with Product Catalog", "Razorpay / Cashfree Payment Gateway Integration", "Automated WhatsApp Order Notification Alert", "Sub-second checkout speed & Free SSL"]'),
('a1000000-0000-0000-0000-000000000004', 'ai-whatsapp-bot', 'ai_automation', 'AI WhatsApp & Web Bot', '24/7 Intelligent lead capture & support bot trained on your business FAQs.', 19999.00, 720.00, 24998.00, 900.00, 7, 'AI BOT', 'sales_god', '["Trained on your business knowledge base & FAQs", "WhatsApp Cloud API & Website Widget integration", "Automatic CRM & Google Sheet lead logging", "24/7 Instant customer query resolution"]'),
('a1000000-0000-0000-0000-000000000005', 'ai-voice-calling-agent', 'ai_automation', 'AI Voice Calling Agent', 'Human-like conversational AI for automated outbound lead calls & appointment booking.', 45000.00, 1620.00, 56250.00, 2025.00, 7, 'VOICE AI', 'sales_god', '["Natural sounding human conversational voice AI", "Automated lead qualification & appointment booking", "Call transcription & sentiment analysis", "Direct Integration with Twilio / Exotel telephony"]'),
('a1000000-0000-0000-0000-000000000006', 'brand-setup-basic', 'brand_social', 'Brand Setup - Basic', 'Logo creation, GMB listing, Instagram/FB pages & custom mobile Link-in-Bio.', 9999.00, 360.00, 12499.00, 450.00, 5, 'STARTER KIT', 'bronze', '["Professional Brand Logo & Vector Asset Creation", "Google My Business (GMB) Verification & Listing", "Instagram, Facebook & LinkedIn Business Pages", "Custom Mobile Link-in-Bio Landing Page"]'),
('a1000000-0000-0000-0000-000000000007', 'brand-setup-pro', 'brand_social', 'Brand Setup - Pro', 'Everything in Basic Kit + Amazon/Flipkart setup, MSME legal reg & 1-page website.', 49999.00, 1800.00, 62498.00, 2250.00, 7, 'ENTERPRISE KIT', 'sales_god', '["Everything in Basic Kit + Amazon/Flipkart setup", "Legal Documentation (MSME Reg & Shop Est License)", "Payment Gateway & Business Bank Integration", "1-Page High-Speed Lead Generation Website"]')
ON CONFLICT (slug) DO NOTHING;

-- 2.4 CLIENT INQUIRIES & ORDERS
INSERT INTO clients (id, partner_id, name, email, phone, service_interested, selected_currency, quoted_price, status, notes)
VALUES 
('c1000000-0000-0000-0000-000000000001', 'f0eebc99-9c0b-4ef8-bb6d-6bb9bd380a66', 'Vram D2C Apparel', 'contact@vram.in', '+91 9988776655', 'E-Commerce Web Package', 'INR', 27999.00, 'converted', 'Client requested dark theme design & Razorpay integration.'),
('c1000000-0000-0000-0000-000000000002', 'f1eebc99-9c0b-4ef8-bb6d-6bb9bd380a77', 'Apex Dental Care', 'dr.apex@dental.org', '+91 9123456789', 'AI WhatsApp & Web Bot', 'INR', 19999.00, 'converted', 'Automated appointment booking chatbot.'),
('c1000000-0000-0000-0000-000000000003', 'f2eebc99-9c0b-4ef8-bb6d-6bb9bd380a88', 'Global US Logistics', 'ops@uslogistics.com', '+1 555 019 2831', 'Custom Website Package', 'USD', 612.00, 'converted', 'US Client billed in USD via PayPal.')
ON CONFLICT (id) DO NOTHING;

-- 2.5 DOWNLOADABLE PARTNER RESOURCES
INSERT INTO resources (id, title, category, file_url, file_size_mb)
VALUES 
('b2000000-0000-0000-0000-000000000001', 'Digitaload Client Pitch Deck 2026', 'sales_deck', 'https://digitaload.in/downloads/digitaload_pitch_deck.pdf', 4.50),
('b2000000-0000-0000-0000-000000000002', 'Custom Website Proposal Contract Template', 'proposal_template', 'https://digitaload.in/downloads/client_proposal_template.docx', 1.20),
('b2000000-0000-0000-0000-000000000003', 'High-Res Brand Logo & Badge Assets Kit', 'brand_assets', 'https://digitaload.in/downloads/digitaload_brand_kit.zip', 12.80)
ON CONFLICT (id) DO NOTHING;
