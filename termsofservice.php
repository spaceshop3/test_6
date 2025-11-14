<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms of Service - <?= $siteName ?></title>
    <link rel="icon" href="./fav.ico" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com/3.3.5"></script>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .content-section {
            padding: 60px 0;
            background: white;
        }
        .content-wrapper {
            max-width: 900px;
            margin: 0 auto;
        }
        .content-wrapper h2 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            color: #111827;
        }
        .content-wrapper h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 2rem 0 1rem;
            color: #374151;
        }
        .content-wrapper p {
            font-size: 1.0625rem;
            line-height: 1.8;
            color: #4b5563;
            margin-bottom: 1.25rem;
        }
        .content-wrapper ul {
            list-style: disc;
            padding-left: 2rem;
            margin-bottom: 1.5rem;
        }
        .content-wrapper li {
            font-size: 1.0625rem;
            line-height: 1.8;
            color: #4b5563;
            margin-bottom: 0.5rem;
        }
    </style>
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
<section class="hero-section" style="min-height: 40vh;">
    <div class="gradient-shape shape-1"></div>
    <div class="gradient-shape shape-2"></div>
    <div class="gradient-shape shape-3"></div>
    
    <div class="container mx-auto px-4">
        <div class="hero-content">
            <div class="hero-text">
                <h1 class="hero-title">Terms of Service</h1>
                <p class="hero-subtitle">Last Updated: January 2025</p>
            </div>
        </div>
    </div>
</section>

<!-- Content -->
<section class="content-section">
    <div class="container mx-auto px-4">
        <div class="content-wrapper">
            <h2>Agreement to Terms</h2>
            <p>
                By accessing and using SkySim UK Flight Hub ("the Website"), you agree to be bound by these Terms of Service. If you do not agree to these terms, please do not use our services.
            </p>
            
            <h3>1. Use of Services</h3>
            <p><strong>Eligibility:</strong> You must be at least 18 years old to use this Website. By using our services, you represent that you meet this age requirement.</p>
            
            <p><strong>Permitted Use:</strong> You may use the Website for lawful purposes only. You agree not to:</p>
            <ul>
                <li>Violate any applicable laws or regulations</li>
                <li>Infringe on intellectual property rights</li>
                <li>Transmit harmful code, viruses, or malware</li>
                <li>Harass, abuse, or harm other users</li>
                <li>Attempt to gain unauthorized access to our systems</li>
                <li>Use automated systems (bots, scrapers) without permission</li>
            </ul>
            
            <h3>2. Intellectual Property</h3>
            <p>
                All content on SkySim UK, including text, graphics, logos, images, videos, and software, is the property of SkySim UK or its content suppliers and is protected by UK and international copyright laws.
            </p>
            <p>
                You may not reproduce, distribute, modify, or create derivative works from our content without explicit written permission.
            </p>
            
            <h3>3. User-Generated Content</h3>
            <p>
                When you post content (comments, forum posts, reviews) on our Website, you grant SkySim UK a non-exclusive, royalty-free, worldwide license to use, display, and distribute that content.
            </p>
            <p>You are responsible for the content you post and must ensure it:</p>
            <ul>
                <li>Does not violate any laws or third-party rights</li>
                <li>Is not defamatory, obscene, or offensive</li>
                <li>Does not contain spam or promotional material</li>
                <li>Is accurate and not misleading</li>
            </ul>
            
            <h3>4. Disclaimer of Warranties</h3>
            <p>
                SkySim UK is provided "as is" without warranties of any kind, either express or implied. We do not guarantee that:
            </p>
            <ul>
                <li>The Website will be uninterrupted or error-free</li>
                <li>Content is accurate, complete, or current</li>
                <li>Defects will be corrected</li>
                <li>The Website is free from viruses or harmful components</li>
            </ul>
            
            <h3>5. Limitation of Liability</h3>
            <p>
                To the fullest extent permitted by law, SkySim UK shall not be liable for any indirect, incidental, special, consequential, or punitive damages arising from your use of the Website, including but not limited to:
            </p>
            <ul>
                <li>Loss of data or profits</li>
                <li>Business interruption</li>
                <li>Personal injury or property damage</li>
                <li>Reliance on content provided</li>
            </ul>
            
            <h3>6. External Links</h3>
            <p>
                Our Website may contain links to third-party websites. We are not responsible for the content, privacy practices, or terms of service of external sites. Use of third-party links is at your own risk.
            </p>
            
            <h3>7. Affiliate Disclosure</h3>
            <p>
                SkySim UK participates in affiliate marketing programs. We may earn commissions from purchases made through affiliate links on our Website. This does not affect the price you pay or our editorial independence.
            </p>
            
            <h3>8. Termination</h3>
            <p>
                We reserve the right to terminate or suspend your access to the Website at any time, without notice, for conduct that we believe violates these Terms of Service or is harmful to other users, us, or third parties.
            </p>
            
            <h3>9. Modifications to Terms</h3>
            <p>
                We may revise these Terms of Service at any time. Changes will be posted on this page with an updated "Last Updated" date. Continued use of the Website after changes constitutes acceptance of the revised terms.
            </p>
            
            <h3>10. Governing Law</h3>
            <p>
                These Terms of Service are governed by the laws of England and Wales. Any disputes arising from these terms shall be subject to the exclusive jurisdiction of the courts of England and Wales.
            </p>
            
            <h3>11. Indemnification</h3>
            <p>
                You agree to indemnify and hold harmless SkySim UK, its officers, directors, employees, and agents from any claims, damages, losses, liabilities, and expenses (including legal fees) arising from your use of the Website or violation of these Terms.
            </p>
            
            <h3>12. Severability</h3>
            <p>
                If any provision of these Terms is found to be unenforceable or invalid, that provision shall be limited or eliminated to the minimum extent necessary, and the remaining provisions shall remain in full force and effect.
            </p>
            
            <h3>13. Contact Information</h3>
            <p>
                For questions about these Terms of Service, please contact us:
            </p>
            <p>
                <strong>Email:</strong> <a href="mailto:<?= $contactEmail ?>" style="color: #6366f1; text-decoration: underline;"><?= $contactEmail ?></a><br>
                <strong>Phone:</strong> <?= $tel ?><br>
                <strong>Address:</strong> <?= $contactAddress ?>
            </p>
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
