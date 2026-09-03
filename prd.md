Project: Digital Road (Agency & Partner Management System)
Stack: PHP (Backend/Rendering), Vanilla JS/CSS (Frontend), InsForge (BaaS/Database/Auth), Hostinger (Hosting & File Storage).

🔧 1. DEVELOPMENT SETUP & INSFORGE INTEGRATION
System mein backend ke liye InsForge use hoga. Project start karne se pehle ye commands run karni hogi:

# Step 1: Login to InsForge
npx @insforge/cli login --user-api-key uak_dPCPgIPiVxVO-rbfN0QdmV2Nf2hzI5cGIdQwHCKPSjY

# Step 2: Link the specific Digital Road project
npx @insforge/cli link --project-id 9b10b005-33e4-4de2-95f0-be2a41e4c0d8



Note: PHP backend InsForge ke REST API ya JS SDK se communicate karega. Physical files (images/PDFs) sirf Hostinger ke public_html/uploads folder mein rahengi, aur database mein sirf unka URL save hoga.

🎨 2. UI/UX & DESIGN SYSTEM (STRICT RULES)
Theme: Light Theme.
Colors (Claude AI Style):
Background: #FAF9F6 (Warm White/Cream)
Primary Accent: #D97757 (Burnt Orange)
Secondary Accent: #E8B94A (Muted Gold)
Text: #1E1E1E (Deep Black/Charcoal)
Cards: #FFFFFF with soft box-shadow: 0 4px 20px rgba(0,0,0,0.05)
Animations: STRICTLY NO external animation libraries (No GSAP, No AOS, No ScrollMagic). Sirf Vanilla CSS @keyframes, transitions, aur light Vanilla JS IntersectionObserver for simple fade-ins to ensure Hostinger fast loading.
Sticky Background Carousel: position: fixed; z-index: -1; use karke ek subtle background banao jisme soft gradient images slow carousel mein badlen (Pure CSS/JS).
Grids: Premium CSS Grids use karo (e.g., display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;).
🗄️ 3. INSFORGE DATABASE SCHEMA (EXACT TABLES & COLUMNS)
Table 1: users (Authentication handled by InsForge Auth)
id (UUID, Primary Key)
insforge_auth_id (String, Linked to InsForge Auth)
role (Enum: 'admin', 'partner', 'client')
name (String)
email (String, Unique)
phone (String)
profile_image_url (String, Hostinger path)
created_at (Timestamp)
Table 2: partners (Partner Specifics)
id (UUID, PK)
user_id (UUID, FK -> users.id)
city (String)
state (String)
pan_number (String, Encrypted)
aadhaar_number (String, Encrypted)
company_name (String, Nullable)
gst_number (String, Nullable)
bank_acc_number (String, Encrypted)
bank_ifsc (String)
bio (String, Max 100 chars)
is_approved (Boolean, Default: false)
requested_changes (JSON, Nullable - stores edit requests waiting for admin approval)
created_at (Timestamp)
Table 3: clients (Leads/Customers)
id (UUID, PK)
name (String)
email (String)
phone (String)
service_type (String)
budget_range (String)
requirements (Text)
referred_by_partner_id (UUID, FK -> users.id, Nullable - NULL means direct client)
created_at (Timestamp)
Table 4: orders (Projects/Services)
id (UUID, PK)
client_id (UUID, FK -> clients.id)
partner_id (UUID, FK -> users.id, Nullable)
service_name (String)
actual_price (Float)
partner_price (Float - 20% off)
status (Enum: 'Enquiry', 'Pending', 'In-Progress', 'Completed')
invoice_url (String, Hostinger path)
created_at (Timestamp)
updated_at (Timestamp)
Table 5: partner_commissions (Offline Payment Tracker)
id (UUID, PK)
order_id (UUID, FK -> orders.id)
partner_id (UUID, FK -> users.id)
commission_amount (Float)
is_payment_claimed (Boolean, Default: false - Partner ticks this)
is_admin_approved (Boolean, Default: false - Admin verifies offline payment and ticks this)
claimed_at (Timestamp)
Table 6: messages (Communication)
id (UUID, PK)
sender_id (UUID, FK -> users.id)
receiver_id (UUID, FK -> users.id)
message_body (Text)
is_read (Boolean, Default: false)
created_at (Timestamp)
💰 4. PRICING STRUCTURE LOGIC
(Prices are placeholders, you will set them in Admin Panel)

Direct Client Price vs Partner Price (20% Off Logic):

Custom Website: Client ₹15,000 | Partner ₹12,000 | Partner Commission: ₹3,000
E-commerce Web: Client ₹25,000 | Partner ₹20,000 | Partner Commission: ₹5,000
(Note: Partner pays ₹12,000 to Digital Road, takes ₹15,000 from client, keeps ₹3,000).
Brand Setup - Basic Plan:

Social Media Reg, GMB, LinkedIn, Logo/Banner, Link-in-Bio Website.
Brand Setup - Pro Plan:

Everything in Basic + Seller Acc (Amazon, Flipkart, etc.), Udemy, Documents (MSME, Shop Est.), Payment Gateway, 1-Page Basic Website.
🖥️ 5. ADMIN PANEL BREAKDOWN (A to Z Customizable)
Access: /admin (Only role='admin' can enter)

Sidebar Navigation:

Dashboard: Total Clients, Total Partners, Pending Approvals, Revenue Graph.
Manage Partners:
Table: Name, Email, Phone, Status (Pending/Approved).
Actions: View Details, Approve, Reject.
Edit Request Panel: If partner requests detail change, admin sees old vs new data here. "Accept" or "Reject" button.
All Clients & Orders (Unified View):
Table: Client Name, Service, Referred By (Partner Name or "Direct"), Payment Status (Unclaimed/Claimed/Approved), Order Status.
Critical Feature: Admin can filter by Partner (e.g., "Show only Partner X's clients").
Payment Approvals:
List of orders where is_payment_claimed = true but is_admin_approved = false.
Admin verifies via WhatsApp outside. If ok, clicks "Approve Payment". This triggers commission in Partner's dashboard.
Invoices: Button to generate & download PDF (Using native PHP library like FPDF/TCPDF - no external JS).
Content Manager: Edit Home page text, Services list, Blog posts.
Team Page Settings: Toggle "Show on Website" for approved partners.
🤝 6. PARTNER DASHBOARD BREAKDOWN
Access: /partner-dashboard

Profile Tab:
View current details.
"Request Edit" button -> Opens form. Submitting does NOT update DB, saves in requested_changes JSON for Admin to approve.
Add Client Tab:
Form: Name, Email, Phone, Service (Dropdown), Budget, Requirements.
On submit, creates entry in clients table with referred_by_partner_id.
My Clients Tab:
Table: Client Name, Service, Order Status.
Payment Claim Checkbox: Partner checks this when client pays them offline. (Updates is_payment_claimed = true).
Earnings Tab:
Total Commission.
Pending Commission (is_payment_claimed=true, is_admin_approved=false).
Approved Commission (is_admin_approved=true).
Messages Tab: Chat interface to talk to Admin.
👤 7. CLIENT DASHBOARD BREAKDOWN
Access: /client-dashboard

My Orders Tab: Table showing Service Name, Status (Pending/In-Progress/Completed).
Invoices Tab: List of generated PDF invoices to download.
Messages Tab: Chat with Admin.
🌐 8. FRONTEND PAGE-BY-PAGE UI STRUCTURE
A. Home Page (index.php)
Sticky BG Carousel: Subtle moving abstract gradients behind content.
Navbar: Logo, Home, Services, Brand Setup, Partner Program, Our Team, Login/Signup Buttons.
Hero Section: H1: "Premium Digital Services & AI Automation", H2: Subtext, CTA: "Get Started", "Join Partner Program". (Simple CSS fade-in animation).
Services Grid (Premium): 3 Cards (Web, App, AI). Hover effect: Slight translateY(-5px) and shadow increase.
Brand Setup Section: Two columns comparing Basic vs Pro plans.
Testimonials: Vanilla JS slider (no library).
Footer: Sitemap links, Social Icons, Copyright.
B. Partner Program Page (partner-program.php)
Intro Section: Benefits of joining.
How It Works: 3-Step process with premium icons.
Registration Form: Multi-step form (Vanilla JS).
Step 1: Basic Details (Name, Email, Phone, City).
Step 2: Business Details (Company, GST, PAN, Aadhaar).
Step 3: Bank Details (Acc No, IFSC).
On Submit: Creates user in InsForge Auth, adds to users (role=partner) and partners (is_approved=false) tables. Redirects to "Awaiting Approval" page.
C. Our Partner Team Page (our-team.php)
Top: Founder Profile Card (Large, centered).
Grid Section: CSS Grid layout of approved partners (is_approved=true).
Card Design: Profile Image (Round), Name, Short Bio (100 chars). Subtle hover scale effect.
D. Service Pages (e.g., web-development.php)
Header: Service Name.
Sub-services Grid: Portfolio Web, E-commerce Web, Custom Web.
CTA Button: "Enquire Now / Get Custom Quote" -> Opens Modal or redirects to Login -> Client Dashboard.
⚙️ 9. NOTIFICATION SYSTEM (PHP + InsForge Triggers/Webhooks)
Since InsForge handles DB, PHP will listen to changes or trigger emails on actions:

New Enquiry/Partner Signup: PHP sends WhatsApp msg via API & Email to Admin.
Status Update: Admin changes order status -> PHP sends Email to Client & Partner (if referred).
Commission Approved: Admin approves payment -> PHP triggers Email to Partner.
🛡️ 10. HOSTING & PERFORMANCE RULES
No Node.js on Server: Since Hostinger is shared/static PHP, do NOT run npm install for frontend. Only use the InsForge CLI locally or via GitHub actions if needed, OR use InsForge's REST API directly via PHP cURL.
No Heavy Libraries: Bootstrap is okay, but writing custom CSS is better for that "Premium Claude AI" look. Absolutely no React/Vue/Angular.
Image Optimization: Before uploading via PHP script, compress images using PHP GD library to save Hostinger space.
Security: Use InsForge JWT tokens for session management via secure, HttpOnly cookies.



🆕 ADDENDUM TO PRD: RESOURCES, GAMIFICATION & LEADERBOARD
🗄️ 1. UPDATED DATABASE SCHEMA (InsForge)
New Table: resources

id (UUID, Primary Key)
title (String) - e.g., "How to close your first client"
description (Text, Nullable)
content_type (Enum: 'text', 'pdf', 'doc')
content_text (Text, Nullable) - Agar type text hai toh yahan data save hoga.
file_url (String, Nullable) - Agar pdf/doc hai toh Hostinger ka path.
created_at (Timestamp)
Update in partners Table (Add these columns):

badge_tier (Enum: 'bronze', 'premium', 'diamond', 'sales_god', Default: 'bronze')
commission_percentage (Float, Default: 20.00) - Ye dynamically badhega badge ke sath.
total_approved_clients (Integer, Default: 0) - Admin payment approve karne pe +1 hoga.
💼 2. ADMIN PANEL UPDATES
New Sidebar Tab: "Resource Manager"

Upload Form:
Title (Input)
Type (Dropdown: Text / PDF / Document)
If Text selected -> Rich Text Area (Basic HTML formatting allowed).
If PDF/Doc selected -> File Upload button (Only pdf/doc/docx allowed, PHP validation).
Resource List: Table showing Title, Type, Date. Actions: View, Delete.
New Sidebar Tab: "Partner Badges & Levels"

Auto-Logic Defined (Admin ko bas dikhayega):
Bronze Partner: 0 to 9 Sales | Commission: 20% (Default)
Premium Partner: 10 to 49 Sales | Commission: 25%
Diamond Partner: 50 to 99 Sales | Commission: 30%
Sales God: 100+ Sales | Commission: 35% (Ya jo tu fix kare)
Manual Override: Admin ke paas ek dropdown hoga kisi bhi partner ke saath toh manually unka badge upgrade/downgrade karne ke liye (Agar kisi special case mein manual intervention chahiye).
🤝 3. PARTNER DASHBOARD UPDATES
New Sidebar Tab: "Learning Hub" (Resource Viewer)

UI Layout: Grid of cards (Premium CSS grid).
Card Design: Resource Title, small description, and an "Open" button.
In-Browser Viewer (Crucial Requirement):
Jab partner "Open" pe click karega, ek modal (ya new tab) open hoga.
If PDF/DOC: Iske liye hum PHP mein file ko base64 encode karke HTML5 <iframe src="data:application/pdf;base64,<?php echo $base64_data; ?>"> use karenge. Isse file browser ke andar hi open hogi, kisi external software ki zarurat nahi padegi aur download bhi nahi hogi easily (secure).
If Text: Ek clean, readable modal open hoga jisme text properly formatted hoga.
New Sidebar Tab: "Leaderboard & My Rank"

Top Section (Your Stats): Partner ka apna badge (with icon/image), Total Sales, Current Commission %, Next Level tak kitne clients aur chahiye (Progress bar).
Leaderboard Table:
Rank (#1, #2, #3...)
Partner Name
Badge Icon (Bronze 🥉, Premium 🥈, Diamond 💎, Sales God 👑)
Total Closed Sales
Highlight: Jo partner logged in hai, uski row ko alag color se highlight karna hai (e.g., light orange background) taaki usko apna rank dikh jaye.
🎨 4. GAMIFICATION UI/UX DESIGN
Badge Display Logic:

On "Our Team" Page: Partner ke profile image ke corner pe uska current badge chhota sa sticker ki tarah lagega (CSS position: absolute se).
Badge Graphics:
Bronze: Simple metallic circle.
Premium: Silver/Gold glowing circle.
Diamond: Blue/Purple glowing diamond shape.
Sales God: Golden crown ya fire effect (Lightweight CSS glow/shadow use karke, no heavy gifs).
Commission Visibility: Partner dashboard ke top pe ek sticky bar jisme bada bada dikhega: "Current Level: DIAMOND 💎 | Earning: 30% Commission per sale!" - Isse motivation high rahegi.
⚙️ 5. BACKEND LOGIC FLOW (PHP + InsForge)
How Commission Percentage Changes Dynamically:

Client order karta hai, Partner payment claim karta hai.
Admin "Approve Payment" karta hai.
PHP script InsForge mein query marega: UPDATE partners SET total_approved_clients = total_approved_clients + 1 WHERE id = 'partner_id'
PHP phir check karega:
IF total_approved_clients >= 100 -> Update badge_tier to 'sales_god' and commission_percentage to 35.
ELSE IF total_approved_clients >= 50 -> Update to 'diamond' and 30%.
ELSE IF total_approved_clients >= 10 -> Update to 'premium' and 25%.
Agar badge change hua, toh turant Partner ko WhatsApp/Email notification jayega: "Badhai ho! Aap ab Diamond Partner ban gaye hoon! Ab aapka commission 30% ho gaya hai."
