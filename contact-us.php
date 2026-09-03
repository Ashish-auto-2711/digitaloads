<?php
define('PAGE_TITLE', 'Contact Us - Get a Quote Within 24 Hours');
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/insforge.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/notification.php';
require_once __DIR__ . '/includes/sheet_logger.php';

$message = '';
$success = false;
$preselectedService = sanitize($_GET['service'] ?? 'Website');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $message = "Security validation failed (CSRF token expired). Please try submitting again.";
    } else {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $service_type = sanitize($_POST['service_type'] ?? 'Website');
    $budget_range = sanitize($_POST['budget_range'] ?? '₹10,000 - ₹25,000');
    $requirements = sanitize($_POST['requirements'] ?? '');

    $clientRecord = [
        'id' => generateUuidV4(),
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'service_type' => $service_type,
        'budget_range' => $budget_range,
        'requirements' => $requirements,
        'created_at' => date('Y-m-d H:i:s')
    ];

    insforge()->insert('clients', [$clientRecord]);
    logToSheet('Leads', [date('Y-m-d H:i:s'), $name, $email, $phone, $requirements, $service_type, 'new']);

    $success = true;
    NotificationSystem::sendAdminAlert("New Contact Inquiry: $name ($email) - $service_type");
    }
}
?>

<section style="padding: 3.5rem 0 5rem 0;">
    <div class="container">
        
        <div class="contact-split-grid">
            
            <!-- Left Column: Text & WhatsApp Chat Bubble -->
            <div class="contact-image-side">
                <div style="position: absolute; top:0; left:0; width:100%; height:100%; background: linear-gradient(to top, rgba(10,10,10,0.94) 25%, rgba(10,10,10,0.45) 100%); z-index: 1;"></div>
                
                <div style="position: relative; z-index: 2;">
                    <!-- Small Orange Vertical Bar Accent -->
                    <div style="display: flex; align-items: center; gap: 0.8rem; margin-bottom: 1.2rem;">
                        <div style="width: 4px; height: 38px; background: var(--primary-accent); border-radius: 2px;"></div>
                        <span class="badge-sticker badge-sales-god" style="margin: 0;">DIRECT INQUIRY</span>
                    </div>

                    <h2 style="font-size: 2.2rem; font-weight: 800; color: #FFFFFF; margin-bottom: 1rem; line-height: 1.25;">
                        Let's discuss your project.<br>Get a quote within 24 hours.
                    </h2>
                    <p style="color: #E0E0E0; font-size: 0.98rem; line-height: 1.6; margin-bottom: 2rem;">
                        Whether you need a custom website, e-commerce engine, or AI chatbot automation, our team is ready to scale your business.
                    </p>

                    <!-- Real WhatsApp Chat Bubble Button -->
                    <div style="margin-bottom: 1.8rem;">
                        <a href="https://wa.me/919695144087?text=Hello%20Digitaload%20Team" target="_blank" class="whatsapp-chat-bubble-btn">
                            💬 Chat on WhatsApp (+91 9695144087)
                        </a>
                    </div>
                    
                    <div style="display: flex; flex-direction: column; gap: 0.6rem; font-size: 0.9rem; color: #FAF9F6;">
                        <div>📞 <strong>Available Hours:</strong> Mon - Sat (10 AM - 7 PM IST)</div>
                        <div>✉️ <strong>Official Email:</strong> info@digitaload.in</div>
                        <div>⚡ <strong>Turnaround:</strong> Instant response during business hours</div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Contact Form (Mobile Inverted Order) -->
            <div class="contact-form-side">
                
                <?php if ($success): ?>
                    <div style="text-align: center; padding: 2rem;">
                        <div style="font-size: 3.5rem; margin-bottom: 0.8rem;">🎉</div>
                        <h3 style="color: var(--text-color); margin-bottom: 0.5rem;">Message Received!</h3>
                        <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6;">
                            Thank you for reaching out to Digitaload. Our technical team will review your project requirements and contact you via phone/WhatsApp within 24 hours.
                        </p>
                    </div>
                <?php else: ?>
                    <h3 style="font-size: 1.6rem; font-weight: 800; color: var(--text-color); margin-bottom: 0.4rem;">Send Us a Message</h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 2rem;">Fill out the details below and we will get back to you immediately.</p>

                    <form action="" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <div class="floating-group">
                            <input type="text" name="name" required class="floating-input" placeholder=" ">
                            <label class="floating-label">FULL NAME *</label>
                        </div>

                        <div class="form-grid-two-col">
                            <div class="floating-group">
                                <input type="email" name="email" required class="floating-input" placeholder=" ">
                                <label class="floating-label">EMAIL ADDRESS *</label>
                            </div>
                            <div class="floating-group">
                                <input type="tel" name="phone" required pattern="[0-9]{10}" class="floating-input" placeholder=" ">
                                <label class="floating-label">PHONE / WHATSAPP *</label>
                            </div>
                        </div>

                        <div class="form-grid-two-col">
                            <div class="floating-group">
                                <select name="service_type" class="floating-input" style="padding-top: 1rem !important;">
                                    <option value="Website" <?php echo ($preselectedService === 'Custom Website' || $preselectedService === 'Website') ? 'selected' : ''; ?>>Custom Website Package</option>
                                    <option value="E-Commerce" <?php echo ($preselectedService === 'E-Commerce') ? 'selected' : ''; ?>>E-Commerce Web Package</option>
                                    <option value="AI Automation" <?php echo (strpos($preselectedService, 'AI') !== false) ? 'selected' : ''; ?>>AI Chatbot Automation</option>
                                    <option value="Brand Basic" <?php echo ($preselectedService === 'Brand Basic') ? 'selected' : ''; ?>>Brand Setup Basic</option>
                                    <option value="Brand Pro" <?php echo ($preselectedService === 'Brand Pro') ? 'selected' : ''; ?>>Brand Setup Pro</option>
                                    <option value="Other">Other Custom Requirement</option>
                                </select>
                                <label class="floating-label" style="top: -0.6rem; font-size: 0.75rem; font-weight: 700; color: var(--primary-accent);">SERVICE REQUIRED *</label>
                            </div>
                            <div class="floating-group">
                                <select name="budget_range" class="floating-input" style="padding-top: 1rem !important;">
                                    <option value="₹10,000 - ₹25,000">₹10,000 - ₹25,000</option>
                                    <option value="₹25,000 - ₹50,000">₹25,000 - ₹50,000</option>
                                    <option value="₹50,000 - ₹1,000,000">₹50,000 - ₹1,00,000</option>
                                    <option value="₹1,000,000+">₹1,00,000+</option>
                                </select>
                                <label class="floating-label" style="top: -0.6rem; font-size: 0.75rem; font-weight: 700; color: var(--primary-accent);">BUDGET RANGE *</label>
                            </div>
                        </div>

                        <div class="floating-group" style="margin-bottom: 1.8rem;">
                            <textarea name="requirements" rows="3" class="floating-input" placeholder=" " required></textarea>
                            <label class="floating-label">PROJECT DETAILS / REQUIREMENTS *</label>
                        </div>

                        <button type="submit" class="sleek-black-btn">Send Message 🚀</button>
                    </form>

                    <div style="margin-top: 1.5rem; text-align: center; font-size: 0.85rem; color: var(--text-muted);">
                        Or reach out directly: <a href="https://wa.me/919695144087?text=Hello%20Digitaload%20Team" target="_blank" style="color: #27ae60; font-weight: 700;">WhatsApp +91 9695144087</a>
                    </div>
                <?php endif; ?>

            </div>

        </div>

    </div>
</section>

<!-- 📍 OFFICE ADDRESS, OPERATING HOURS & GOOGLE MAP SECTION -->
<section style="padding: 3rem 0 5rem 0; background: #FAF9F6; border-top: 1px solid var(--border-color);">
    <div class="container">
        
        <div style="text-align: center; margin-bottom: 2.5rem;">
            <span class="badge-sticker badge-premium" style="margin-bottom: 0.5rem;">GLOBAL HEADQUARTERS</span>
            <h2 style="font-size: 2rem; font-weight: 800; color: var(--text-color); margin-bottom: 0.3rem;">
                Visit Our Corporate Office
            </h2>
            <p style="color: var(--text-muted); font-size: 0.95rem;">
                We welcome client visits for project consultations, strategy discussions, and partner onboarding.
            </p>
        </div>

        <div class="contact-info-map-grid">
            
            <!-- Left Box: Address, Operating Hours & Contact Credentials -->
            <div class="glass-card" style="background: #FFFFFF; border-radius: 20px; padding: 2.2rem; border: 1px solid var(--border-color); display: flex; flex-direction: column; justify-content: space-between; text-align: left !important;">
                
                <div style="text-align: left !important;">
                    <h3 style="font-size: 1.3rem; color: var(--text-color); margin-bottom: 1.4rem; display: flex; align-items: center; gap: 0.6rem; text-align: left !important;">
                        🏢 Digitaload Corporate HQ
                    </h3>

                    <!-- Street Address -->
                    <div style="display: flex; gap: 1rem; margin-bottom: 1.4rem; align-items: flex-start; text-align: left !important;">
                        <div style="font-size: 1.4rem; color: var(--primary-accent); flex-shrink: 0; line-height: 1.2;">📍</div>
                        <div style="text-align: left !important;">
                            <strong style="color: var(--text-color); font-size: 0.95rem; display: block; margin-bottom: 0.2rem; text-align: left !important;">Office Address:</strong>
                            <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0; line-height: 1.5; text-align: left !important;">
                                Digitaload Tech Infra Center, Vibhuti Khand, Gomti Nagar,<br>
                                Lucknow, Uttar Pradesh 226010, India
                            </p>
                        </div>
                    </div>

                    <!-- Operating Hours -->
                    <div style="display: flex; gap: 1rem; margin-bottom: 1.4rem; align-items: flex-start; text-align: left !important;">
                        <div style="font-size: 1.4rem; color: #27ae60; flex-shrink: 0; line-height: 1.2;">🕒</div>
                        <div style="text-align: left !important;">
                            <strong style="color: var(--text-color); font-size: 0.95rem; display: block; margin-bottom: 0.2rem; text-align: left !important;">Operating Hours:</strong>
                            <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0; line-height: 1.5; text-align: left !important;">
                                <strong>Monday - Saturday:</strong> 9:00 AM – 8:00 PM IST<br>
                                <span style="color: var(--secondary-accent); font-size: 0.85rem;">Sunday: Closed for Cloud Maintenance &amp; Upgrades</span>
                            </p>
                        </div>
                    </div>

                    <!-- Direct Connect Credentials -->
                    <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem; align-items: flex-start; text-align: left !important;">
                        <div style="font-size: 1.4rem; color: var(--secondary-accent); flex-shrink: 0; line-height: 1.2;">📞</div>
                        <div style="text-align: left !important;">
                            <strong style="color: var(--text-color); font-size: 0.95rem; display: block; margin-bottom: 0.2rem; text-align: left !important;">Direct Helpline &amp; WhatsApp:</strong>
                            <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0; text-align: left !important;">
                                Phone: <strong>+91 9695144087</strong><br>
                                Email: <strong>info@digitaload.in</strong>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div style="display: flex; gap: 0.8rem; flex-wrap: wrap; justify-content: flex-start;">
                    <a href="https://wa.me/919695144087?text=Hello%20Digitaload%20Team%2C%20I%20want%20to%20visit%20your%20office" target="_blank" class="btn btn-primary btn-sm" style="background: #27ae60; border-color: #27ae60; padding: 0.7rem 1.2rem; font-weight: 700;">
                        💬 Schedule Office Visit
                    </a>
                    <a href="tel:+919695144087" class="btn btn-outline btn-sm" style="padding: 0.7rem 1.2rem; font-weight: 700;">
                        📞 Call Desk
                    </a>
                </div>

            </div>

            <!-- Right Box: Embedded Google Map iFrame -->
            <div class="glass-card" style="background: #FFFFFF; border-radius: 20px; overflow: hidden; border: 1px solid var(--border-color); min-height: 380px;">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3559.877074712411!2d81.0020153!3d26.8756627!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399be29a00000001%3A0x6b801a61301e74f!2sVibhuti%20Khand%2C%20Gomti%20Nagar%2C%20Lucknow%2C%20Uttar%20Pradesh%20226010!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" 
                    width="100%" 
                    height="100%" 
                    style="border:0; min-height: 380px; width: 100%; border-radius: 20px;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

        </div>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
