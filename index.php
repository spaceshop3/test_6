<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $siteName ?> - Virtual Aviation Excellence</title>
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
            
            <button class="cta-button" onclick="window.location.href='#contacts'">Get Started</button>
            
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
<!-- /Header -->

<!-- Hero Section -->
<section class="hero-section">
    <div class="gradient-shape shape-1"></div>
    <div class="gradient-shape shape-2"></div>
    <div class="gradient-shape shape-3"></div>
    
    <div class="container mx-auto px-4">
        <div class="hero-content">
            <div class="hero-text">
                <h1 class="hero-title">
                    Master the skies: your complete virtual aviation hub for UK airspace excellence
                </h1>
                <p class="hero-subtitle">
                    Comprehensive flight simulator guides, airport procedures, and community resources for Microsoft Flight Simulator, X-Plane, and Prepar3D enthusiasts across the United Kingdom
                </p>
                
                <div class="hero-avatars">
                    <div class="avatar-group">
                        <img src="img/virtual_pilot_community_member_one_1763128766651.jpg?text=P1&width=50&height=50" alt="Virtual pilot community member one" class="avatar-img">
                        <img src="img/virtual_pilot_community_member_one_1763128766651.jpg?text=P2&width=50&height=50" alt="Virtual pilot community member two" class="avatar-img">
                        <img src="img/virtual_pilot_community_member_one_1763128766651.jpg?text=P3&width=50&height=50" alt="Virtual pilot community member three" class="avatar-img">
                        <img src="img/virtual_pilot_community_member_one_1763128766651.jpg?text=P4&width=50&height=50" alt="Virtual pilot community member four" class="avatar-img">
                    </div>
                    <span class="avatar-text">Join 5,000+ virtual pilots mastering UK airspace</span>
                </div>
                
                <div class="hero-buttons">
                    <!-- Added anchor links to buttons for smooth scrolling navigation -->
                    <a href="#services" class="btn-primary">Explore Tutorials</a>
                    <a href="#about" class="btn-secondary">Browse Airports</a>
                </div>
            </div>
            
            <div class="hero-image">
                <img src="img/professional_flight_simulator_cockpit_se_1763128771485.jpg?text=Flight+Simulator+Cockpit&font=lato&width=600&height=700" 
                     alt="Professional flight simulator cockpit setup with realistic controls" 
                     class="main-hero-img">
            </div>
        </div>
        
        <div class="feature-cards-hero">
            <div class="feature-card-small">
                <div class="icon-wrapper yellow-icon">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3>UK Airport Procedures</h3>
                <p>Detailed guides for Heathrow, Gatwick, Manchester and all major UK airports</p>
            </div>
            
            <div class="feature-card-small">
                <div class="icon-wrapper purple-icon">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3>IFR/VFR Flight Plans</h3>
                <p>Create realistic flight plans with approach procedures and scenic routes</p>
            </div>
            
            <div class="feature-card-small">
                <div class="icon-wrapper lime-icon">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                    </svg>
                </div>
                <h3>Hardware Setup Guides</h3>
                <p>Reviews and recommendations for joysticks, yokes, pedals and complete cockpit setups</p>
            </div>
        </div>
    </div>
</section>
<!-- /Hero Section -->

<!-- About Section -->
<section class="about-section" id="about">
    <div class="container mx-auto px-4">
        <div class="section-header">
            <h2 class="section-title">
                Your passion for virtual aviation - 
                <span class="highlight-box">we provide the expertise and community</span>
            </h2>
            <p class="section-subtitle">
                SkySim UK is more than a resource hub. We're a dedicated community of flight simulation enthusiasts committed to authentic virtual flying experiences across UK airspace and beyond.
            </p>
        </div>
        
        <div class="about-content">
            <div class="about-cards">
                <div class="info-card card-expandable" data-expand="card1">
                    <div class="icon-badge yellow-badge">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253a1.724 1.724 0 00-2.573 1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c.94-1.543-.826-3.31-2.37-2.37a1.724 1.724 0 002.572 1.065z"></path>
                        </svg>
                    </div>
                    <h3>Over 10 Years Experience</h3>
                    <p class="card-desc">Our team combines real aviation knowledge with deep flight sim expertise. We've been building tutorial content since the early days of FSX and have evolved with every major simulator release.</p>
                    <div class="card-expanded-content">
                        <p>From military aviation veterans to commercial pilot trainees, our contributors bring authentic procedural knowledge to the virtual cockpit, ensuring accuracy in every guide we publish.</p>
                    </div>
                </div>
                
                <div class="info-card card-expandable" data-expand="card2">
                    <div class="icon-badge purple-badge">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                        </svg>
                    </div>
                    <h3>Proven Methodology</h3>
                    <p class="card-desc">Our tutorials minimize jargon, maximize clarity, and prioritize real-world procedures adapted for simulation. We test every route, checklist, and configuration ourselves before publication.</p>
                    <div class="card-expanded-content">
                        <p>Using structured learning paths from basic VFR to complex IFR operations, we ensure progression that builds confidence and competence at every stage of your virtual flying journey.</p>
                    </div>
                </div>
            </div>
            
            <div class="about-image-large">
                <div class="image-card">
                    <img src="img/flight_simulation_instructor_reviewing_a_1763128776457.jpg?text=Virtual+Aviation+Expert&font=lato&width=600&height=700" 
                         alt="Flight simulation instructor reviewing airport procedures and charts" 
                         class="about-main-img">
                    <div class="image-overlay">
                        <h4>Expert Guidance in Video</h4>
                        <p>Watch detailed walkthroughs of complex procedures</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon yellow-stat">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <h4>Precision Solutions</h4>
                <p>Accurate navigation charts, frequencies, and procedures for every UK airport scenario you'll encounter in simulation</p>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon lime-stat">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <h4>Cost Optimization</h4>
                <p>Smart hardware recommendations that deliver maximum immersion without excessive spending on unnecessary equipment</p>
            </div>
        </div>
    </div>
</section>
<!-- /About Section -->

<!-- Cases Section -->
<section class="cases-section" id="services">
    <div class="container mx-auto px-4">
        <div class="section-header-center">
            <h2 class="section-title-center">Featured Flight Scenarios & Tutorials</h2>
            <p class="section-subtitle-center">Explore our most popular guides covering diverse UK aviation experiences</p>
        </div>
        
        <div class="cases-grid">
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="img/london_heathrow_airport_final_approach_w_1763128781842.jpg?text=London+Heathrow+Approach&font=lato&width=600&height=700" 
                             alt="London Heathrow airport final approach with runway lights at dusk" 
                             class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon yellow-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <h3>Heathrow Landing Challenge</h3>
                            <p>Master the complex approach procedures into one of the world's busiest airports</p>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>What You'll Learn</h4>
                        <ul>
                            <li>ILS approach setup and execution</li>
                            <li>ATC communication protocols</li>
                            <li>Wind correction techniques</li>
                            <li>Go-around procedures</li>
                        </ul>
                        <button class="btn-flip" onclick="window.location.href='#contacts'">Start Tutorial</button>
                    </div>
                </div>
            </div>
            
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="img/scottish_highlands_scenic_flight_over_mo_1763128786880.jpg?text=Scottish+Highlands+Tour&font=lato&width=600&height=700" 
                             alt="Scottish Highlands scenic flight over mountains and lochs" 
                             class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon purple-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <h3>Scottish VFR Adventure</h3>
                            <p>Breathtaking visual flight routes through the Highlands and Islands</p>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>Route Highlights</h4>
                        <ul>
                            <li>Isle of Skye coastal flyby</li>
                            <li>Ben Nevis mountain navigation</li>
                            <li>Remote airstrip landings</li>
                            <li>Weather system navigation</li>
                        </ul>
                        <button class="btn-flip" onclick="window.location.href='#contacts'">Explore Route</button>
                    </div>
                </div>
            </div>
            
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="img/complete_cockpit_setup_with_multiple_mon_1763128791766.jpg?text=Full+Flight+Simulation&font=lato&width=600&height=700" 
                             alt="Complete cockpit setup with multiple monitor displays showing flight instruments" 
                             class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon lime-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                                </svg>
                            </div>
                            <h3>Complete Flight Procedures</h3>
                            <p>Full airline-style operations from cold start to shutdown</p>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>Full Checklist Coverage</h4>
                        <ul>
                            <li>Pre-flight inspection procedures</li>
                            <li>Startup and taxi operations</li>
                            <li>Cruise flight management</li>
                            <li>Landing and parking protocols</li>
                        </ul>
                        <button class="btn-flip" onclick="window.location.href='#contacts'">View Checklist</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /Cases Section -->

<!-- Team Section -->
<section class="team-section" id="team">
    <div class="container mx-auto px-4">
        <div class="section-header-center">
            <h2 class="section-title-center">Meet Our Virtual Aviation Experts</h2>
            <p class="section-subtitle-center">Experienced pilots and sim enthusiasts dedicated to your flight training success</p>
        </div>
        
        <div class="team-grid">
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/james_harrison_chief_flight_instructor_a_1763128796487.jpg?text=James+Harrison&font=lato&width=600&height=700" 
                         alt="James Harrison chief flight instructor and tutorial creator" 
                         class="team-img">
                    <div class="team-icon yellow-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                </div>
                <h3>James Harrison</h3>
                <p class="team-role">Chief Flight Instructor</p>
                <p class="team-desc">Former RAF pilot with 15 years real-world aviation experience. Specializes in advanced IFR procedures and military flight operations in simulation.</p>
            </div>
            
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/sarah_mitchell_hardware_specialist_and_e_1763128801732.jpg?text=Sarah+Mitchell&font=lato&width=600&height=700" 
                         alt="Sarah Mitchell hardware specialist and equipment reviewer" 
                         class="team-img">
                    <div class="team-icon purple-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                </div>
                <h3>Sarah Mitchell</h3>
                <p class="team-role">Hardware Specialist</p>
                <p class="team-desc">Technology expert reviewing flight sim peripherals. Tests and recommends joysticks, yokes, rudder pedals, and complete cockpit solutions for all budgets.</p>
            </div>
            
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/david_thompson_community_manager_and_eve_1763128806539.jpg?text=David+Thompson&font=lato&width=600&height=700" 
                         alt="David Thompson community manager and event coordinator" 
                         class="team-img">
                    <div class="team-icon lime-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                </div>
                <h3>David Thompson</h3>
                <p class="team-role">Community Manager</p>
                <p class="team-desc">Coordinates group flights and virtual events. Builds connections between UK-based flight sim enthusiasts and manages our growing online community.</p>
            </div>
            
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/emily_roberts_content_creator_and_video__1763128811792.jpg?text=Emily+Roberts&font=lato&width=600&height=700" 
                         alt="Emily Roberts content creator and video producer" 
                         class="team-img">
                    <div class="team-icon yellow-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
                <h3>Emily Roberts</h3>
                <p class="team-role">Content Creator</p>
                <p class="team-desc">Video tutorial producer creating engaging visual guides. Specializes in beginner-friendly content that makes complex aviation concepts accessible to everyone.</p>
            </div>
        </div>
    </div>
</section>
<!-- /Team Section -->

<!-- Contacts Section -->
<section class="contacts-section" id="contacts">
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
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
<!-- /Contacts Section -->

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
            <button class="footer-cta" onclick="window.location.href='#contacts'">Get Started Today</button>
        </div>
    </div>
</footer>
<!-- /Footer -->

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
<!-- /Cookie Notice -->

<script src="js/script.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const internalAnchors = document.querySelectorAll('a[href^="#"]');
  internalAnchors.forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const target = anchor.getAttribute('href');
      const onMainPage = window.location.pathname.endsWith('index.php') || window.location.pathname === '/';
      if (!onMainPage) {
        e.preventDefault();
        window.location.href = 'index.php' + target;
      }
    });
  });
});
</script>

</body>
</html>
