<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookies Policy - <?= $siteName ?></title>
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
        .cookie-table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.5rem 0;
        }
        .cookie-table th,
        .cookie-table td {
            padding: 0.75rem;
            border: 1px solid #e5e7eb;
            text-align: left;
        }
        .cookie-table th {
            background: #f3f4f6;
            font-weight: 700;
            color: #374151;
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
                <h1 class="hero-title">Cookies Policy</h1>
                <p class="hero-subtitle">Last Updated: January 2025</p>
            </div>
        </div>
    </div>
</section>

<!-- Content -->
<section class="content-section">
    <div class="container mx-auto px-4">
        <div class="content-wrapper">
            <h2>What Are Cookies?</h2>
            <p>
                Cookies are small text files stored on your device (computer, tablet, or mobile) when you visit a website. They help websites remember your preferences, improve functionality, and provide a personalized browsing experience.
            </p>
            
            <h3>How We Use Cookies</h3>
            <p>
                SkySim UK Flight Hub uses cookies to:
            </p>
            <ul>
                <li>Remember your preferences and settings</li>
                <li>Analyze website traffic and user behavior</li>
                <li>Provide personalized content and recommendations</li>
                <li>Enable social media features</li>
                <li>Deliver relevant advertisements</li>
                <li>Detect and prevent fraud</li>
            </ul>
            
            <h3>Types of Cookies We Use</h3>
            
            <table class="cookie-table">
                <thead>
                    <tr>
                        <th>Cookie Type</th>
                        <th>Purpose</th>
                        <th>Duration</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Essential Cookies</strong></td>
                        <td>Required for website functionality (login, navigation, security)</td>
                        <td>Session / Persistent</td>
                    </tr>
                    <tr>
                        <td><strong>Performance Cookies</strong></td>
                        <td>Collect anonymous data on website usage and performance</td>
                        <td>Up to 2 years</td>
                    </tr>
                    <tr>
                        <td><strong>Functionality Cookies</strong></td>
                        <td>Remember your preferences (language, region, theme)</td>
                        <td>Up to 1 year</td>
                    </tr>
                    <tr>
                        <td><strong>Advertising Cookies</strong></td>
                        <td>Deliver relevant ads based on browsing behavior</td>
                        <td>Up to 2 years</td>
                    </tr>
                    <tr>
                        <td><strong>Analytics Cookies</strong></td>
                        <td>Help us understand how visitors interact with our content</td>
                        <td>Up to 26 months</td>
                    </tr>
                </tbody>
            </table>
            
            <h3>Third-Party Cookies</h3>
            <p>We use third-party services that may set their own cookies:</p>
            <ul>
                <li><strong>Google Analytics:</strong> Tracks website usage statistics</li>
                <li><strong>Google AdSense:</strong> Delivers personalized advertisements</li>
                <li><strong>Social Media Platforms:</strong> Enable social sharing features</li>
            </ul>
            <p>These third parties have their own privacy policies governing cookie use.</p>
            
            <h3>Managing Cookies</h3>
            <p>You can control and manage cookies through your browser settings. Most browsers allow you to:</p>
            <ul>
                <li>View and delete existing cookies</li>
                <li>Block third-party cookies</li>
                <li>Block all cookies (may affect website functionality)</li>
                <li>Set preferences for specific websites</li>
            </ul>
            
            <p><strong>Browser-Specific Cookie Management:</strong></p>
            <ul>
                <li><strong>Google Chrome:</strong> Settings > Privacy and Security > Cookies</li>
                <li><strong>Mozilla Firefox:</strong> Settings > Privacy & Security > Cookies and Site Data</li>
                <li><strong>Safari:</strong> Preferences > Privacy > Manage Website Data</li>
                <li><strong>Microsoft Edge:</strong> Settings > Cookies and Site Permissions</li>
            </ul>
            
            <h3>Cookie Consent</h3>
            <p>
                When you first visit SkySim UK, you'll see a cookie notice banner. By clicking "Accept" or continuing to browse, you consent to our use of cookies as described in this policy. You can withdraw consent at any time by adjusting your browser settings.
            </p>
            
            <h3>Do Not Track Signals</h3>
            <p>
                Some browsers include a "Do Not Track" (DNT) feature. Currently, there is no industry standard for responding to DNT signals. We do not alter our data collection practices when we detect DNT signals from your browser.
            </p>
            
            <h3>Updates to This Policy</h3>
            <p>
                We may update this Cookies Policy periodically to reflect changes in technology or legal requirements. Please review this page regularly for updates.
            </p>
            
            <h3>Contact Us</h3>
            <p>If you have questions about our use of cookies, please contact us:</p>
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
