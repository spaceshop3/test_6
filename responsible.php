<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsible Gaming - <?= $siteName ?></title>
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
        .warning-box {
            background: #fef3c7;
            border: 2px solid #fde68a;
            padding: 1.5rem;
            border-radius: 12px;
            margin: 2rem 0;
        }
        .warning-box p {
            color: #92400e;
            margin: 0;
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
                <h1 class="hero-title">Responsible Gaming Policy</h1>
                <p class="hero-subtitle">
                    Our commitment to promoting healthy gaming habits and supporting the well-being of our community members
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Content -->
<section class="content-section">
    <div class="container mx-auto px-4">
        <div class="content-wrapper">
            <div class="warning-box">
                <p style="font-weight: 700; font-size: 1.125rem; margin-bottom: 0.5rem;">18+ Only</p>
                <p>SkySim UK Flight Hub is intended for users aged 18 and over. Flight simulation gaming should be enjoyed responsibly as part of a balanced lifestyle.</p>
            </div>
            
            <h2>Our Responsible Gaming Commitment</h2>
            
            <p>
                At <span class="highlight-text">SkySim UK Flight Hub</span>, we believe that flight simulation gaming should be an enjoyable, educational, and balanced hobby. While our content focuses on entertainment and skill development, we recognize the importance of promoting healthy gaming habits.
            </p>
            
            <h3>Balanced Gaming Practices</h3>
            <p>
                We encourage all community members to:
            </p>
            <ul>
                <li><strong>Set Time Limits:</strong> Allocate specific times for flight simulation to ensure it doesn't interfere with work, studies, relationships, or other responsibilities.</li>
                <li><strong>Take Regular Breaks:</strong> Follow the 20-20-20 rule: every 20 minutes, look at something 20 feet away for 20 seconds to reduce eye strain.</li>
                <li><strong>Maintain Physical Activity:</strong> Balance screen time with physical exercise and outdoor activities.</li>
                <li><strong>Monitor Spending:</strong> Be mindful of hardware purchases and software subscriptions. Set budgets for flight sim equipment.</li>
                <li><strong>Prioritize Real-World Obligations:</strong> Flight simulation should enhance your life, not replace important responsibilities.</li>
            </ul>
            
            <h3>Recognizing Unhealthy Patterns</h3>
            <p>
                If you or someone you know experiences any of the following, it may indicate problematic gaming habits:
            </p>
            <ul>
                <li>Neglecting work, school, or family obligations due to gaming</li>
                <li>Feeling irritable or anxious when unable to play</li>
                <li>Losing track of time regularly during gaming sessions</li>
                <li>Experiencing sleep deprivation due to late-night gaming</li>
                <li>Prioritizing gaming over social interactions and relationships</li>
                <li>Spending beyond financial means on gaming equipment or software</li>
            </ul>
            
            <h3>Support Resources</h3>
            <p>
                If you're concerned about your gaming habits or need support, we recommend contacting:
            </p>
            <ul>
                <li><strong>UK Resources:</strong>
                    <ul style="list-style: circle; padding-left: 2rem;">
                        <li><a href="https://www.gambleaware.org/" target="_blank" rel="noopener noreferrer" style="color: #6366f1; text-decoration: underline;">GambleAware UK</a> - Support for gaming-related concerns</li>
                        <li><a href="https://www.nhs.uk/mental-health/" target="_blank" rel="noopener noreferrer" style="color: #6366f1; text-decoration: underline;">NHS Mental Health Services</a> - Professional mental health support</li>
                        <li><a href="https://www.mind.org.uk/" target="_blank" rel="noopener noreferrer" style="color: #6366f1; text-decoration: underline;">Mind</a> - Mental health charity providing advice and support</li>
                    </ul>
                </li>
                <li><strong>International Resources:</strong>
                    <ul style="list-style: circle; padding-left: 2rem;">
                        <li><a href="https://www.gambleaware.com.au/" target="_blank" rel="noopener noreferrer" style="color: #6366f1; text-decoration: underline;">GambleAware Australia</a></li>
                        <li><a href="https://www.samhsa.gov/" target="_blank" rel="noopener noreferrer" style="color: #6366f1; text-decoration: underline;">SAMHSA</a> (USA) - Substance Abuse and Mental Health Services</li>
                    </ul>
                </li>
            </ul>
            
            <h3>Parental Controls and Youth Protection</h3>
            <p>
                While SkySim UK is intended for adults 18+, we recognize that younger individuals may use flight simulators with parental supervision. Parents and guardians should:
            </p>
            <ul>
                <li>Monitor and set limits on screen time</li>
                <li>Use parental control features on gaming platforms</li>
                <li>Supervise online community interactions</li>
                <li>Educate young gamers about healthy gaming habits</li>
                <li>Encourage a balance between virtual and real-world activities</li>
            </ul>
            
            <h3>Community Standards</h3>
            <p>
                Our community forums and Discord server maintain standards that promote healthy engagement:
            </p>
            <ul>
                <li>Respectful communication and mutual support</li>
                <li>No promotion of excessive or compulsive gaming behaviors</li>
                <li>Encouragement of breaks during long group flight events</li>
                <li>Moderation to ensure a positive, supportive environment</li>
            </ul>
            
            <h3>Educational Purpose</h3>
            <p>
                SkySim UK emphasizes the educational value of flight simulation. We promote learning about:
            </p>
            <ul>
                <li>Aviation principles and procedures</li>
                <li>Geography and navigation</li>
                <li>Meteorology and weather systems</li>
                <li>Problem-solving and decision-making skills</li>
            </ul>
            
            <h3>Contact Us</h3>
            <p>
                If you have concerns about content on our platform or wish to discuss responsible gaming practices, please contact us at <a href="mailto:<?= $contactEmail ?>" style="color: #6366f1; text-decoration: underline;"><?= $contactEmail ?></a>.
            </p>
            
            <div class="warning-box" style="margin-top: 3rem;">
                <p><strong>Remember:</strong> Flight simulation is meant to be an enjoyable hobby that enriches your life. If gaming starts to negatively impact your well-being, relationships, or responsibilities, please seek support.</p>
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
