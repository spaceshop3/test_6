<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - <?= $siteName ?></title>
    <link rel="icon" href="./fav.ico" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com/3.3.5"></script>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-gray-50">

<!-- Header -->
<header class="header-main">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between py-4">
            <div class="logo-text">
                <a href="index.php"><?= $siteName ?></a>
            </div>
            
            <nav class="desktop-nav">
                <a href="./about.php">About</a>
                <a href="./testimonials.php">Testimonials</a>
                <a href="./blog.php">Blog</a>
                <a href="./contacts.php">Contacts</a>
            </nav>
            
            <button class="cta-button">Get Started</button>
            
            <button class="burger-menu" id="burgerBtn">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
    
    <div class="mobile-menu" id="mobileMenu">
        <a href="./about.php">About</a>
        <a href="./testimonials.php">Testimonials</a>
        <a href="./blog.php">Blog</a>
        <a href="./contacts.php">Contacts</a>
    </div>
</header>

<!-- Hero Section -->
<section class="hero-section" style="min-height: 50vh;">
    <div class="gradient-shape shape-1"></div>
    <div class="gradient-shape shape-2"></div>
    <div class="gradient-shape shape-3"></div>
    
    <div class="container mx-auto px-4">
        <div class="hero-content">
            <div class="hero-text">
                <h1 class="hero-title">Get In Touch With Us</h1>
                <p class="hero-subtitle">
                    Have questions about virtual aviation? Need technical support? Want to suggest content or report an issue? Our team is here to help you with all your flight simulation needs.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Contacts Section -->
<section class="contacts-section">
    <div class="container mx-auto px-4">
        <div class="contacts-wrapper">
            <div class="contact-info">
                <h2 class="contact-title">Connect With Our Virtual Aviation Hub</h2>
                <p class="contact-subtitle">
                    SkySim UK operates as a fully online platform, providing flight simulation resources, tutorials, and community support 24/7. Reach out for guidance, suggestions, or partnership opportunities.
                </p>
                
                <div class="contact-details">
                    <div class="contact-item">
                        <div class="contact-icon yellow-icon">
                            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4>Email</h4>
                            <a href="mailto:<?= $contactEmail ?>"><?= $contactEmail ?></a>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon purple-icon">
                            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4>Phone</h4>
                            <a href="tel:<?= $tel ?>"><?= $tel ?></a>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon lime-icon">
                            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11h6v6H9V11z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4>Address</h4>
                            <p><?= $contactAddress ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="responsible-gaming">
                    <div class="age-badge">18+</div>
                    <div class="gaming-links">
                        <p>For responsible gaming resources:</p>
                        <a href="https://www.gambleaware.org/" target="_blank" rel="noopener noreferrer">GambleAware UK</a>
                        <a href="https://www.gambleaware.com.au/" target="_blank" rel="noopener noreferrer">GambleAware AU</a>
                    </div>
                </div>
            </div>
            
            <div class="contact-form-wrapper">
                <form id="contactForm" action="submit.php" method="POST" novalidate>
                    <h3>Send Us a Message</h3>
                    
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required>
                        <span class="error-msg" id="nameError"></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required>
                        <span class="error-msg" id="emailError"></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Your Message *</label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                        <span class="error-msg" id="messageError"></span>
                    </div>
                    
                    <div class="form-group checkbox-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="policy" id="policy" required>
                            <span>I agree to the <a href="./privacypolicy.php" target="_blank">Privacy Policy</a> and <a href="./termsofservice.php" target="_blank">Terms of Service</a> *</span>
                        </label>
                        <span class="error-msg" id="policyError"></span>
                    </div>
                    
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>
        </div>
        
        <!-- FAQ Section -->
        <section class="about-section" style="padding-top: 0;">
            <div class="container mx-auto px-4">
                <div class="section-header-center">
                    <h2 class="section-title-center">Frequently Asked Questions</h2>
                    <p class="section-subtitle-center">Quick answers to common questions about SkySim UK</p>
                </div>
                
                <div class="about-cards">
                    <div class="info-card">
                        <div class="icon-badge yellow-badge">
                            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3>Is SkySim UK free to use?</h3>
                        <p class="card-desc">Yes! Most of our content is completely free including tutorials, guides, and community access. We offer optional premium membership for exclusive content, but the core resources remain free forever.</p>
                    </div>
                    
                    <div class="info-card">
                        <div class="icon-badge purple-badge">
                            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                        </div>
                        <h3>Which simulators do you support?</h3>
                        <p class="card-desc">We provide content for Microsoft Flight Simulator (2020 & 2024), X-Plane 12, and Prepar3D. Our guides are written to be simulator-agnostic where possible, focusing on real-world procedures that apply to all platforms.</p>
                    </div>
                    
                    <div class="info-card">
                        <div class="icon-badge lime-badge">
                            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <h3>How do I join the community?</h3>
                        <p class="card-desc">Simply create a free account on our website to access forums. For real-time chat, join our Discord server (link in footer). We host weekly group flights and monthly events - everyone's welcome regardless of skill level!</p>
                    </div>
                    
                    <div class="info-card">
                        <div class="icon-badge yellow-badge">
                            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h3>Can I contribute content?</h3>
                        <p class="card-desc">We encourage experienced pilots to share their knowledge. Contact us through this form or Discord if you'd like to write tutorials, create videos, or help with guide updates. Full credit given to all contributors.</p>
                    </div>
                    
                    <div class="info-card">
                        <div class="icon-badge purple-badge">
                            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                            </svg>
                        </div>
                        <h3>Do you offer hardware reviews?</h3>
                        <p class="card-desc">Yes! We regularly test and review flight sim hardware. Our reviews are honest and unbiased - we only recommend products we've personally tested. Check our blog for the latest hardware guides and comparisons.</p>
                    </div>
                    
                    <div class="info-card">
                        <div class="icon-badge lime-badge">
                            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3>How often is content updated?</h3>
                        <p class="card-desc">We publish new blog articles weekly and update existing guides whenever simulators receive major updates or real-world procedures change. Follow us on social media or join Discord for update notifications.</p>
                    </div>
                </div>
            </div>
        </section>
        
        <div class="map-section">
            <h3 class="map-title">Our Location</h3>
            <div class="map-wrapper">
                <iframe
                    src="https://www.google.com/maps?q=<?=urlencode($contactAddress)?>&z=15&output=embed"
                    width="100%"
                    height="420"
                    style="border:0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                ></iframe>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer-main">
    <div class="container mx-auto px-4">
        <div class="footer-content">
            <div class="footer-brand">
                <h3><?= $siteName ?></h3>
                <p>Your trusted UK flight simulation resource hub for virtual aviation excellence and community engagement.</p>
                <div class="footer-contact">
                    <p><strong>Email:</strong> <a href="mailto:<?= $contactEmail ?>"><?= $contactEmail ?></a></p>
                    <p><strong>Phone:</strong> <a href="tel:<?= $tel ?>"><?= $tel ?></a></p>
                    <p><strong>Address:</strong> <?= $contactAddress ?></p>
                </div>
            </div>
            
            <div class="footer-links">
                <div class="footer-col">
                    <h4>Navigation</h4>
                    <a href="./about.php">About</a>
                    <a href="./testimonials.php">Testimonials</a>
                    <a href="./blog.php">Blog</a>
                    <a href="./contacts.php">Contacts</a>
                </div>
                
                <div class="footer-col">
                    <h4>Legal</h4>
                    <a href="./privacypolicy.php">Privacy Policy</a>
                    <a href="./cookiespolicy.php">Cookies Policy</a>
                    <a href="./termsofservice.php">Terms of Service</a>
                </div>
                
                <div class="footer-col">
                    <h4>Resources</h4>
                    <a href="./businessmodel.php">Business Model</a>
                    <a href="./responsible.php">Responsible Gaming</a>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2025 <?= $siteName ?>. All rights reserved. Content for entertainment purposes only.</p>
            <button class="footer-cta">Get Started Today</button>
        </div>
    </div>
</footer>

<!-- Cookie Notice -->
<div class="cookie-notice" id="cookieNotice">
    <div class="cookie-content">
        <p>We use cookies to enhance your browsing experience and analyze site traffic. By continuing to use this website, you consent to our use of cookies.</p>
        <div class="cookie-buttons">
            <a href="./cookiespolicy.php">Learn More</a>
            <button id="acceptCookies">Accept</button>
        </div>
    </div>
</div>

<script src="js/script.js"></script>

</body>
</html>
