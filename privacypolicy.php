<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - <?= $siteName ?></title>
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
                <h1 class="hero-title">Privacy Policy</h1>
                <p class="hero-subtitle">Last Updated: January 2025</p>
            </div>
        </div>
    </div>
</section>

<!-- Content -->
<section class="content-section">
    <div class="container mx-auto px-4">
        <div class="content-wrapper">
            <h2>Introduction</h2>
            <p>
                Welcome to SkySim UK Flight Hub ("we," "our," or "us"). We are committed to protecting your privacy and ensuring the security of your personal information. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website and use our services.
            </p>
            
            <h3>1. Information We Collect</h3>
            <p><strong>Personal Information:</strong></p>
            <ul>
                <li>Name, email address, and phone number (when you contact us or register)</li>
                <li>Payment information (processed securely by third-party providers)</li>
                <li>User-generated content (forum posts, comments, reviews)</li>
            </ul>
            
            <p><strong>Automatically Collected Information:</strong></p>
            <ul>
                <li>IP address, browser type, and device information</li>
                <li>Pages visited, time spent on pages, and navigation paths</li>
                <li>Cookies and similar tracking technologies</li>
                <li>Referral source and exit pages</li>
            </ul>
            
            <h3>2. How We Use Your Information</h3>
            <p>We use collected information for the following purposes:</p>
            <ul>
                <li>Providing and improving our services and content</li>
                <li>Responding to inquiries and customer support requests</li>
                <li>Sending newsletters and updates (with your consent)</li>
                <li>Analyzing website usage and optimizing user experience</li>
                <li>Detecting and preventing fraud or security issues</li>
                <li>Complying with legal obligations</li>
            </ul>
            
            <h3>3. Cookies and Tracking Technologies</h3>
            <p>
                We use cookies to enhance your browsing experience. Cookies are small text files stored on your device. You can control cookie preferences through your browser settings. Types of cookies we use:
            </p>
            <ul>
                <li><strong>Essential Cookies:</strong> Required for website functionality</li>
                <li><strong>Analytics Cookies:</strong> Help us understand how visitors use our site</li>
                <li><strong>Advertising Cookies:</strong> Used to deliver relevant advertisements</li>
            </ul>
            
            <h3>4. Data Sharing and Disclosure</h3>
            <p>We may share your information with:</p>
            <ul>
                <li><strong>Service Providers:</strong> Third-party companies that help operate our website (hosting, analytics, email services)</li>
                <li><strong>Advertising Partners:</strong> Google AdSense and other ad networks (with anonymized data)</li>
                <li><strong>Legal Authorities:</strong> When required by law or to protect our rights</li>
            </ul>
            <p>We do not sell your personal information to third parties.</p>
            
            <h3>5. Data Security</h3>
            <p>
                We implement appropriate technical and organizational measures to protect your personal information from unauthorized access, alteration, disclosure, or destruction. However, no internet transmission is completely secure, and we cannot guarantee absolute security.
            </p>
            
            <h3>6. Your Rights (UK GDPR Compliance)</h3>
            <p>Under UK data protection laws, you have the right to:</p>
            <ul>
                <li><strong>Access:</strong> Request copies of your personal data</li>
                <li><strong>Rectification:</strong> Correct inaccurate or incomplete data</li>
                <li><strong>Erasure:</strong> Request deletion of your data ("right to be forgotten")</li>
                <li><strong>Restriction:</strong> Limit how we use your data</li>
                <li><strong>Portability:</strong> Receive your data in a structured format</li>
                <li><strong>Objection:</strong> Object to data processing based on legitimate interests</li>
                <li><strong>Withdraw Consent:</strong> Withdraw consent for marketing communications</li>
            </ul>
            <p>To exercise these rights, contact us at <a href="mailto:<?= $contactEmail ?>" style="color: #6366f1; text-decoration: underline;"><?= $contactEmail ?></a>.</p>
            
            <h3>7. Data Retention</h3>
            <p>
                We retain personal information only as long as necessary to fulfill the purposes outlined in this policy or as required by law. Account data is retained until you request deletion. Analytics data is typically retained for 26 months.
            </p>
            
            <h3>8. Third-Party Links</h3>
            <p>
                Our website may contain links to third-party websites. We are not responsible for the privacy practices of these external sites. We encourage you to review their privacy policies.
            </p>
            
            <h3>9. Children's Privacy</h3>
            <p>
                SkySim UK is intended for users aged 18 and over. We do not knowingly collect information from individuals under 18. If you believe we have collected data from a minor, please contact us immediately.
            </p>
            
            <h3>10. Changes to This Policy</h3>
            <p>
                We may update this Privacy Policy periodically. Changes will be posted on this page with an updated "Last Updated" date. Continued use of our services after changes constitutes acceptance of the updated policy.
            </p>
            
            <h3>11. Contact Information</h3>
            <p>If you have questions or concerns about this Privacy Policy, please contact us:</p>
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
