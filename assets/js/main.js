/**
 * Digitaload - Master JavaScript & Geo-Targeted Dynamic Pricing Engine
 * NO External Libraries (Pure Vanilla JS & CSS)
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // 🌟 MODULE 1: THE VANILLA ANIMATION ENGINE (Guarantees content visibility)
    const revealElements = document.querySelectorAll('.reveal-up, .reveal-left, .reveal-scale');
    
    if ('IntersectionObserver' in window) {
        const observerOptions = { threshold: 0.05, rootMargin: '0px 0px 50px 0px' };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        revealElements.forEach(el => observer.observe(el));
    }

    // Safety fallback: Ensure all reveal elements become visible after 150ms
    setTimeout(() => {
        revealElements.forEach(el => el.classList.add('is-visible'));
    }, 150);

    // 🌐 GEO-TARGETED DYNAMIC PRICING ENGINE (3X USD MULTIPLIER RULE)
    initCurrencyPricingEngine();

    // 🔢 STAT COUNTER ANIMATION ENGINE
    initCounterAnimations();

    // ⚙️ INSTANT EVENT LISTENER FOR ADMIN PANEL TOGGLES
    document.addEventListener('change', (e) => {
        if (e.target && e.target.classList.contains('admin-panel-toggle')) {
            const card = e.target.closest('.pricing-card') || e.target.closest('.glass-card') || e.target.closest('.card');
            if (card) recalculateCardPrice(card);
        }
    });

    // 🔥 BRAND PRO LISTING CALCULATOR EVENT LISTENERS
    const calcBtn = document.getElementById('calculate_listing_btn');
    const listingCount = document.getElementById('listing_count');
    
    if (calcBtn && listingCount) {
        calcBtn.addEventListener('click', (e) => {
            e.preventDefault();
            const brandProCard = document.getElementById('brand-pro-card');
            if (brandProCard) recalculateCardPrice(brandProCard);
        });

        listingCount.addEventListener('input', () => {
            const brandProCard = document.getElementById('brand-pro-card');
            if (brandProCard) recalculateCardPrice(brandProCard);
        });

        document.querySelectorAll('input[name="listing_type"]').forEach(radio => {
            radio.addEventListener('change', () => {
                const brandProCard = document.getElementById('brand-pro-card');
                if (brandProCard) recalculateCardPrice(brandProCard);
            });
        });
    }

});


// 🌐 CURRENCY ENGINE CONFIGURATION
// 1 USD ~ ₹83.3333. For Indian visitors, standard conversion (1x). For International visitors (Out of India), 3x base rate.
const INR_TO_USD_RATE = 1 / 83.3333;

function isUserOutsideIndia() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('geo') === 'intl' || urlParams.get('geo') === 'us') return true;
    if (urlParams.get('geo') === 'in') return false;

    const storedGeo = localStorage.getItem('digitaload_geo_user_country');
    if (storedGeo === 'OUTSIDE_INDIA') return true;
    if (storedGeo === 'INDIA') return false;

    try {
        const tz = Intl.DateTimeFormat().resolvedOptions().timeZone || '';
        if (tz === 'Asia/Kolkata' || tz === 'Asia/Calcutta') return false;
        if (new Date().getTimezoneOffset() === -330) return false;
    } catch(e) {}

    return true; // Default outside India for unknown non-Indian timezones
}

function getCurrentCurrency() {
    return localStorage.getItem('digitaload_currency') || (isUserOutsideIndia() ? 'USD' : 'INR');
}

function getCurrencyMultiplier(currency) {
    const isUSD = (currency === 'USD');
    const isIntl = isUserOutsideIndia();

    if (isIntl) {
        // Out of India visitor -> 3x International Pricing
        return isUSD ? (3 * INR_TO_USD_RATE) : 3;
    } else {
        // India visitor -> 1x Standard Pricing (Standard USD conversion when toggled)
        return isUSD ? INR_TO_USD_RATE : 1;
    }
}

function initCurrencyPricingEngine() {
    const currButtons = document.querySelectorAll('.curr-btn');
    let currentCurrency = getCurrentCurrency();

    currButtons.forEach(btn => {
        if (btn.getAttribute('data-currency') === currentCurrency) {
            btn.classList.add('active');
        } else {
            btn.classList.remove('active');
        }

        btn.addEventListener('click', function() {
            const selectedCurr = this.getAttribute('data-currency');
            localStorage.setItem('digitaload_currency', selectedCurr);

            currButtons.forEach(b => {
                if (b.getAttribute('data-currency') === selectedCurr) {
                    b.classList.add('active');
                } else {
                    b.classList.remove('active');
                }
            });

            applyCurrencyToAllPrices(selectedCurr);
        });
    });

    applyCurrencyToAllPrices(currentCurrency);
}

function applyCurrencyToAllPrices(currency) {
    const isUSD = (currency === 'USD');
    const multiplier = getCurrencyMultiplier(currency);

    document.querySelectorAll('.pricing-card, .glass-card, .card').forEach(card => {
        recalculateCardPrice(card, currency);
    });

    document.querySelectorAll('[data-base-inr]').forEach(el => {
        if (el.closest('.pricing-card') && (el.classList.contains('dynamic-price') || el.classList.contains('original-price'))) {
            return;
        }

        const baseINR = parseFloat(el.getAttribute('data-base-inr'));
        if (isNaN(baseINR)) return;

        let finalVal = baseINR * multiplier;
        let symbol = isUSD ? '$' : '₹';
        let locale = isUSD ? 'en-US' : 'en-IN';
        
        el.innerText = symbol + Math.round(finalVal).toLocaleString(locale);
    });

    document.querySelectorAll('input[name="selected_currency"]').forEach(input => {
        input.value = currency;
    });
}

function recalculateCardPrice(card, forcedCurrency = null) {
    if (!card) return;

    const currency = forcedCurrency || getCurrentCurrency();
    const isUSD = (currency === 'USD');
    const multiplier = getCurrencyMultiplier(currency);
    const symbol = isUSD ? '$' : '₹';
    const locale = isUSD ? 'en-US' : 'en-IN';

    const priceDisplay = card.querySelector('.dynamic-price');
    const originalPriceDisplay = card.querySelector('.original-price');
    const toggle = card.querySelector('.admin-panel-toggle');
    const toggleTextLabel = card.querySelector('.toggle-label-text');
    const ctaButton = card.querySelector('a.btn');

    if (!priceDisplay) return;

    let baseINR = parseFloat(priceDisplay.getAttribute('data-base-inr'));
    if (isNaN(baseINR) && toggle) {
        baseINR = parseFloat(toggle.getAttribute('data-base-price'));
    }
    if (isNaN(baseINR)) return;

    let baseCalculated = baseINR * multiplier;

    const isAdminChecked = toggle ? toggle.checked : false;
    if (isAdminChecked) {
        baseCalculated = baseCalculated * 1.5;
    }

    let extraListingCost = 0;
    if (card.id === 'brand-pro-card' || card.querySelector('#extraListingsInput')) {
        const input = document.getElementById('extraListingsInput') || document.getElementById('listing_count');
        const count = parseInt(input ? input.value : 0) || 0;
        const rateINR = 50;
        const rate = rateINR * multiplier;
        extraListingCost = count * rate;
        const costLabel = document.getElementById('extraCostLabel');
        if (costLabel) {
            costLabel.innerText = count > 0 ? '+' + symbol + Math.round(count * rate).toLocaleString(locale) + ' extra (' + (10 + count) + ' total lists)' : '+' + symbol + '0 extra';
        }
    } else if (card.querySelector('#ecomExtraListingsInput')) {
        const input = document.getElementById('ecomExtraListingsInput');
        const count = parseInt(input ? input.value : 0) || 0;
        const rateINR = 50;
        const rate = rateINR * multiplier;
        extraListingCost = count * rate;
        const costLabel = document.getElementById('ecomExtraCostLabel');
        if (costLabel) {
            costLabel.innerText = count > 0 ? '+' + symbol + Math.round(count * rate).toLocaleString(locale) + ' extra (' + (10 + count) + ' total lists)' : '+' + symbol + '0 extra';
        }
    }

    const finalGrandTotal = baseCalculated + extraListingCost;
    const originalMRP = finalGrandTotal * 1.25;

    priceDisplay.classList.add('price-animate');
    setTimeout(() => priceDisplay.classList.remove('price-animate'), 300);

    priceDisplay.innerText = symbol + Math.round(finalGrandTotal).toLocaleString(locale);

    if (originalPriceDisplay) {
        originalPriceDisplay.innerText = symbol + Math.round(originalMRP).toLocaleString(locale) + ' MRP';
    }

    if (toggleTextLabel) {
        if (isAdminChecked) {
            toggleTextLabel.innerHTML = '<span style="color: #27ae60; font-weight: 700;">✅ Custom Admin Panel Included (+50%)</span>';
        } else {
            toggleTextLabel.innerText = 'Add Custom Admin Panel';
        }
    }

    if (ctaButton) {
        let baseHref = ctaButton.getAttribute('data-base-href') || ctaButton.getAttribute('href');
        if (baseHref) {
            ctaButton.setAttribute('data-base-href', baseHref);
            try {
                let url = new URL(baseHref, window.location.origin);
                if (isAdminChecked) {
                    url.searchParams.set('admin_panel', '1');
                } else {
                    url.searchParams.delete('admin_panel');
                }
                if (card.querySelector('#ecomExtraListingsInput')) {
                    const count = parseInt(document.getElementById('ecomExtraListingsInput').value) || 0;
                    url.searchParams.set('extra_listings', count);
                } else if (card.querySelector('#extraListingsInput')) {
                    const count = parseInt(document.getElementById('extraListingsInput').value) || 0;
                    url.searchParams.set('extra_listings', count);
                }
                ctaButton.setAttribute('href', url.pathname + url.search);
            } catch(e) {}
        }
    }
}

// 💰 PRICING PAGE TAB SWITCHER FUNCTION
function switchPricingTab(tabId, btnElement) {
    document.querySelectorAll('.tab-content-panel').forEach(panel => {
        panel.style.display = 'none';
        panel.classList.remove('active-tab-panel');
    });

    document.querySelectorAll('.tab-switcher-btn').forEach(btn => {
        btn.classList.remove('active');
    });

    const targetPanel = document.getElementById(tabId);
    if (targetPanel) {
        targetPanel.style.display = 'grid';
        setTimeout(() => targetPanel.classList.add('active-tab-panel'), 10);

        targetPanel.querySelectorAll('.pricing-card, .glass-card').forEach(card => {
            recalculateCardPrice(card);
        });
    }

    if (btnElement) {
        btnElement.classList.add('active');
        if (window.innerWidth <= 768) {
            btnElement.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        }
    }
}

// 🗣️ PROOF TABS SWITCHER FUNCTION (Reviews vs Screenshots)
function switchProofTab(tabId, btnElement) {
    document.querySelectorAll('.proof-tab-panel').forEach(panel => {
        panel.style.display = 'none';
        panel.classList.remove('active-tab-panel');
    });

    document.querySelectorAll('.proof-tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });

    const targetPanel = document.getElementById(tabId);
    if (targetPanel) {
        targetPanel.style.display = 'block';
        setTimeout(() => targetPanel.classList.add('active-tab-panel'), 10);
    }

    if (btnElement) {
        btnElement.classList.add('active');
    }
}

// Mobile Navigation Drawer Toggle
function toggleMobileMenu() {
    const overlay = document.getElementById('mobileMenuOverlay');
    const drawer = document.getElementById('mobileMenuDrawer');
    if (overlay && drawer) {
        overlay.classList.toggle('open');
        drawer.classList.toggle('open');
    }
}

// Admin Mobile Sidebar Toggle
function toggleAdminSidebar() {
    const overlay = document.getElementById('adminSidebarOverlay');
    const sidebar = document.querySelector('.admin-sidebar');
    if (overlay) overlay.classList.toggle('open');
    if (sidebar) sidebar.classList.toggle('open');
}

// Multi-Step Partner Form Wizard Navigation
function nextStep(stepNumber) {
    const currentStep = stepNumber - 1;
    const currentPanel = document.getElementById(`step-panel-${currentStep}`);
    if (currentPanel && stepNumber > currentStep) {
        const requiredInputs = currentPanel.querySelectorAll('input[required], select[required]');
        let valid = true;
        requiredInputs.forEach(input => {
            if (!input.checkValidity()) {
                input.reportValidity();
                valid = false;
            }
        });
        if (!valid) return;
    }

    document.querySelectorAll('[id^="step-panel-"]').forEach(panel => {
        panel.style.display = 'none';
    });

    const targetPanel = document.getElementById(`step-panel-${stepNumber}`);
    if (targetPanel) {
        targetPanel.style.display = 'block';
    }

    document.querySelectorAll('[id^="step-indicator-"]').forEach((indicator, index) => {
        if (index + 1 === stepNumber) {
            indicator.classList.add('active', 'active-step');
        } else {
            indicator.classList.remove('active', 'active-step');
        }
    });

    const progressFill = document.getElementById('wizardProgressFill');
    if (progressFill) {
        const percent = stepNumber === 1 ? 33.33 : (stepNumber === 2 ? 66.66 : 100);
        progressFill.style.width = percent + '%';
    }

    const formWrapper = document.getElementById('detailedPartnerForm');
    if (formWrapper && window.innerWidth <= 768) {
        formWrapper.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

function prevStep(stepNumber) {
    nextStep(stepNumber);
}

// 🗣️ CINEMATIC TESTIMONIAL SLIDER
let currentTestimonialIndex = 0;
function showTestimonial(index) {
    const track = document.getElementById('testimonialTrack');
    const dots = document.querySelectorAll('.testimonial-dot:not(.wa-dot)');
    if (!track) return;

    currentTestimonialIndex = index;
    track.style.transform = `translateX(-${index * 100}%)`;

    dots.forEach((dot, idx) => {
        if (idx === index) {
            dot.classList.add('active');
        } else {
            dot.classList.remove('active');
        }
    });
}

// 💬 WHATSAPP CHAT PROOF SLIDER ENGINE
let currentWaChatIndex = 0;
function showWaChatSlide(index) {
    const track = document.getElementById('waChatTrack');
    const dots = document.querySelectorAll('.wa-dot');
    const totalSlides = 5;

    if (index < 0) index = totalSlides - 1;
    if (index >= totalSlides) index = 0;

    currentWaChatIndex = index;

    if (track) {
        track.style.transform = `translateX(-${index * 100}%)`;
    }

    dots.forEach((dot, idx) => {
        if (idx === index) {
            dot.classList.add('active');
        } else {
            dot.classList.remove('active');
        }
    });
}

function slideWaChat(direction) {
    showWaChatSlide(currentWaChatIndex + direction);
}

// ❓ ACCORDION FAQ TOGGLE ENGINE
function toggleAccordion(headerElement) {
    if (!headerElement) return;
    const item = headerElement.closest('.accordion-item') || headerElement.parentElement;
    if (!item) return;

    const isOpen = item.classList.contains('open') || item.classList.contains('active');

    // Close all sibling items
    const parentContainer = item.parentElement;
    if (parentContainer) {
        const siblingItems = parentContainer.querySelectorAll('.accordion-item');
        siblingItems.forEach(sib => {
            sib.classList.remove('open', 'active');
            const sibBody = sib.querySelector('.accordion-body');
            if (sibBody) {
                sibBody.style.display = 'none';
                sibBody.style.maxHeight = null;
            }
        });
    }

    // Toggle current item
    if (!isOpen) {
        item.classList.add('open', 'active');
        const body = item.querySelector('.accordion-body');
        if (body) {
            body.style.display = 'block';
            body.style.maxHeight = body.scrollHeight + 50 + 'px';
        }
    }
}

// 🔢 STAT COUNTER ANIMATION ENGINE
function initCounterAnimations() {
    const counters = document.querySelectorAll('.stat-counter, .counter-number');
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-target') || counter.innerText) || 0;
        counter.innerText = target.toLocaleString();
    });
}

// 🌍 EXPOSE GLOBAL FUNCTIONS TO WINDOW SCOPE
window.initCounterAnimations = initCounterAnimations;
window.switchPricingTab = switchPricingTab;
window.switchProofTab = switchProofTab;
window.toggleMobileMenu = toggleMobileMenu;
window.nextStep = nextStep;
window.prevStep = prevStep;
window.showTestimonial = showTestimonial;
window.toggleAccordion = toggleAccordion;
window.recalculateCardPrice = recalculateCardPrice;
window.recalculateCardPriceMain = recalculateCardPrice;
window.applyCurrencyToAllPrices = applyCurrencyToAllPrices;
window.toggleAdminSidebar = toggleAdminSidebar;
