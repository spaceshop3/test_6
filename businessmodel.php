<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Model - <?= $siteName ?></title>
    <link rel="icon" href="./fav.ico" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com/3.3.5"></script>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .content-section {
            padding: 60px 0;
            background: white;
        }
        .content-section:nth-child(even) {
            background: #f9fafb;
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
        .highlight-text {
            background: linear-gradient(135deg, #ddd6fe 0%, #c4b5fd 100%);
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
            color: #6366f1;
            font-weight: 600;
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
<section class="hero-section" style="min-height: 50vh;">
    <div class="gradient-shape shape-1"></div>
    <div class="gradient-shape shape-2"></div>
    <div class="gradient-shape shape-3"></div>
    
    <div class="container mx-auto px-4">
        <div class="hero-content">
            <div class="hero-text">
                <h1 class="hero-title">Business Model</h1>
                <p class="hero-subtitle">
                    Transparency about how SkySim UK operates and generates revenue to support our free community resources
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Content -->
<section class="content-section">
    <div class="container mx-auto px-4">
        <div class="content-wrapper">
            <h2>How SkySim UK Operates</h2>
            
            <p>
                <span class="highlight-text">SkySim UK Flight Hub</span> is an online resource platform dedicated to the flight simulator gaming community. We provide free educational content, tutorials, hardware reviews, and community forums for virtual aviation enthusiasts across the United Kingdom and internationally.
            </p>
            
            <h3>Our Revenue Model</h3>
            <p>
                To sustain our operations and continue providing high-quality free content, SkySim UK generates revenue through the following methods:
            </p>
            
            <ul>
                <li><strong>Affiliate Marketing:</strong> We partner with hardware manufacturers and software developers to earn commission on recommended products. All recommendations are based on genuine testing and honest reviews.</li>
                <li><strong>Display Advertising:</strong> We display contextual ads from Google AdSense and other advertising networks on our website.</li>
                <li><strong>Sponsored Content:</strong> We occasionally publish sponsored articles and reviews from industry partners, always clearly labeled as sponsored content.</li>
                <li><strong>Premium Memberships:</strong> Optional paid membership tiers provide additional benefits like ad-free browsing, exclusive content, and priority support (while maintaining our core content free).</li>
                <li><strong>Donations:</strong> Community members can voluntarily support SkySim UK through one-time or recurring donations via platforms like Patreon and PayPal.</li>
            </ul>
            
            <h3>Free Content Commitment</h3>
            <p>
                Our core mission remains unchanged: <span class="highlight-text">providing accessible flight simulation education to everyone</span>. The majority of our tutorials, guides, charts, and community resources will always be freely available without paywalls.
            </p>
            
            <h3>Ethical Standards</h3>
            <p>
                We maintain strict editorial independence. Our reviews, recommendations, and tutorials are based on merit and user value, not financial relationships. When we receive products for review or enter affiliate partnerships, we disclose these relationships transparently.
            </p>
            
            <h3>Data and Privacy</h3>
            <p>
                We respect user privacy and comply with UK data protection regulations. Revenue generated through advertising and analytics never compromises user data security. See our <a href="./privacypolicy.php" style="color: #6366f1; text-decoration: underline;">Privacy Policy</a> for complete details.
            </p>
            
            <h3>Community Investment</h3>
            <p>
                All revenue is reinvested into improving SkySim UK:
            </p>
            <ul>
                <li>Hiring expert contributors and content creators</li>
                <li>Upgrading server infrastructure for better performance</li>
                <li>Purchasing hardware for testing and review</li>
                <li>Organizing community events and group flights</li>
                <li>Developing new tools and resources for virtual pilots</li>
            </ul>
            
            <h3>Contact Us</h3>
            <p>
                If you have questions about our business model or partnership opportunities, please contact us at <a href="mailto:<?= $contactEmail ?>" style="color: #6366f1; text-decoration: underline;"><?= $contactEmail ?></a>.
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
