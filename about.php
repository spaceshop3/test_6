<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - <?= $siteName ?></title>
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
<section class="hero-section">
    <div class="gradient-shape shape-1"></div>
    <div class="gradient-shape shape-2"></div>
    <div class="gradient-shape shape-3"></div>
    
    <div class="container mx-auto px-4">
        <div class="hero-content">
            <div class="hero-text">
                <h1 class="hero-title">About SkySim UK Flight Hub</h1>
                <p class="hero-subtitle">
                    We're a passionate community of virtual aviation enthusiasts dedicated to helping flight simulator pilots master UK airspace and beyond. From beginners to advanced simmers, we provide comprehensive resources for an authentic flying experience.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Mission Section -->
<section class="about-section">
    <div class="container mx-auto px-4">
        <div class="section-header">
            <h2 class="section-title">
                Our Mission: 
                <span class="highlight-box">Elevate your virtual aviation experience</span>
            </h2>
            <p class="section-subtitle">
                SkySim UK was founded by real-world pilots and dedicated flight sim enthusiasts who wanted to create a comprehensive resource hub for virtual aviation in the UK. We bridge the gap between arcade flying and professional simulation.
            </p>
        </div>
        
        <div class="about-content">
            <div class="about-cards">
                <div class="info-card">
                    <div class="icon-badge yellow-badge">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h3>Comprehensive Knowledge Base</h3>
                    <p class="card-desc">From basic VFR circuits to complex IFR approaches, we cover every aspect of virtual flying. Our tutorials are written by experienced pilots who understand both real-world and simulation nuances. Each guide is verified for accuracy and updated regularly to reflect simulator patches and real-world procedure changes.</p>
                </div>
                
                <div class="info-card">
                    <div class="icon-badge purple-badge">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3>Thriving Community</h3>
                    <p class="card-desc">Join over 5,000 virtual pilots who share flight plans, organize group flights, and support each other's learning journey. Our community forums and Discord server are active 24/7. Whether you're stuck on a complex approach or want to find flying partners, our members are always ready to help.</p>
                </div>
                
                <div class="info-card">
                    <div class="icon-badge lime-badge">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                        </svg>
                    </div>
                    <h3>Verified Content Quality</h3>
                    <p class="card-desc">Every guide, chart, and procedure is thoroughly tested and verified. We update our content regularly to reflect changes in real-world procedures and simulator updates. Our quality assurance team includes licensed pilots and experienced virtual aviators who ensure accuracy.</p>
                </div>
                
                <div class="info-card">
                    <div class="icon-badge yellow-badge">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3>Video Tutorials Library</h3>
                    <p class="card-desc">Access over 100 professional video tutorials covering everything from startup procedures to emergency situations. Our high-quality videos include cockpit views, instrument close-ups, and detailed explanations that make complex procedures easy to understand and replicate.</p>
                </div>
                
                <div class="info-card">
                    <div class="icon-badge purple-badge">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                        </svg>
                    </div>
                    <h3>Hardware Expertise</h3>
                    <p class="card-desc">Get unbiased hardware recommendations from our equipment experts. We test and review the latest flight simulation gear including HOTAS systems, rudder pedals, flight panels, and VR headsets. No sponsored content - just honest advice to help you build your dream cockpit.</p>
                </div>
                
                <div class="info-card">
                    <div class="icon-badge lime-badge">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3>Weekly Group Events</h3>
                    <p class="card-desc">Participate in organized group flights every week, from casual scenic tours to realistic airline operations with full ATC procedures. Our events cater to all skill levels and include formation flying, virtual airline operations, and special event recreations like historic flights.</p>
                </div>
            </div>
            
            <div class="about-image-large">
                <div class="image-card">
                    <img src="../../../img/skysim_uk_team_members_1763128671699.jpg?text=Our+Team&font=lato&width=600&height=700" alt="SkySim UK team members" class="about-main-img">
                </div>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon yellow-stat">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <div>
                    <h4>5,000+ Active Pilots</h4>
                    <p>Growing community of virtual aviation enthusiasts from across the UK and internationally. New members join daily to enhance their simulation experience.</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon purple-badge">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div>
                    <h4>200+ Detailed Guides</h4>
                    <p>Comprehensive tutorials covering airports, routes, procedures, and hardware recommendations. Each guide includes charts, screenshots, and step-by-step instructions.</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon lime-stat">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div>
                    <h4>100+ Video Tutorials</h4>
                    <p>Step-by-step video guides showing exact procedures for challenging approaches and operations. HD quality with cockpit audio and detailed commentary.</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon yellow-stat">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <h4>10+ Years Experience</h4>
                    <p>Established in 2015, providing trusted flight simulation guidance for over a decade. Recognized as a leading UK virtual aviation resource by the community.</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon purple-badge">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 013.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                    </svg>
                </div>
                <div>
                    <h4>50+ UK Airports Covered</h4>
                    <p>Detailed charts and procedures for every major UK airport from Heathrow to Edinburgh. Includes regional airfields and military bases for variety.</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon lime-stat">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                    </svg>
                </div>
                <div>
                    <h4>24/7 Community Support</h4>
                    <p>Active Discord server and forums where members help each other anytime. Moderators and experienced pilots available to answer questions quickly.</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon yellow-stat">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                    </svg>
                </div>
                <div>
                    <h4>4.8/5 Average Rating</h4>
                    <p>Based on over 1,200 reviews from satisfied community members. Consistently rated as one of the best UK flight simulation resources available.</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon purple-badge">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                    </svg>
                </div>
                <div>
                    <h4>Global Reach</h4>
                    <p>Members from 40+ countries worldwide. While focused on UK airspace, our guides help international pilots understand British aviation procedures.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="cases-section">
    <div class="container mx-auto px-4">
        <div class="section-header-center">
            <h2 class="section-title-center">Our Core Values</h2>
            <p class="section-subtitle-center">What drives us to create the best virtual aviation resources</p>
        </div>
        
        <div class="cases-grid">
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="../../../img/authentic_flight_procedures_1763128676332.jpg?text=Authenticity&font=lato&width=600&height=700" alt="Authentic flight procedures" class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon yellow-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3>Authenticity</h3>
                            <p>Real-world procedures adapted for simulation accuracy</p>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>Why Authenticity Matters</h4>
                        <p>We consult real pilots, reference official charts, and verify every procedure to ensure you're learning genuine aviation skills that translate to realistic simulation experiences. Our content mirrors real-world operations as closely as possible.</p>
                    </div>
                </div>
            </div>
            
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="../../../img/aviation_community_1763128681728.jpg?text=Community&font=lato&width=600&height=700" alt="Aviation community" class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon purple-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <h3>Community First</h3>
                            <p>Building connections between virtual pilots worldwide</p>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>Community Focus</h4>
                        <p>Aviation is better together. We foster a welcoming environment where beginners feel supported and experts share knowledge freely through events, group flights, and forums. Everyone from newcomers to veteran simmers finds their place here.</p>
                    </div>
                </div>
            </div>
            
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="../../../img/flight_training_education_1763128686589.jpg?text=Education&font=lato&width=600&height=700" alt="Flight training education" class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon lime-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                            <h3>Education Focus</h3>
                            <p>Clear, structured learning paths for all skill levels</p>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>Learning Excellence</h4>
                        <p>We break down complex aviation concepts into digestible lessons. Progressive skill building ensures you master fundamentals before advancing to challenging procedures. Our curriculum is designed by educators with aviation backgrounds.</p>
                    </div>
                </div>
            </div>
            
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="../../../img/innovation_in_flight_simulation_1763128691572.jpg?text=Innovation&font=lato&width=600&height=700" alt="Innovation in flight simulation" class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon yellow-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <h3>Innovation</h3>
                            <p>Embracing new technology and simulation advances</p>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>Forward Thinking</h4>
                        <p>We stay ahead of the curve by testing the latest simulators, hardware, and techniques. From VR integration to AI-powered ATC, we explore innovations that enhance realism and provide early guidance to our community.</p>
                    </div>
                </div>
            </div>
            
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="../../../img/transparent_operations_1763128696321.jpg?text=Transparency&font=lato&width=600&height=700" alt="Transparent operations" class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon purple-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </div>
                            <h3>Transparency</h3>
                            <p>Honest reviews and unbiased recommendations</p>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>Trust Through Honesty</h4>
                        <p>No hidden agendas or sponsored content. Our hardware reviews, software recommendations, and guides are based purely on testing and community feedback. We clearly disclose any partnerships and prioritize your interests.</p>
                    </div>
                </div>
            </div>
            
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="../../../img/accessible_learning_1763128701355.jpg?text=Accessibility&font=lato&width=600&height=700" alt="Accessible learning" class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon lime-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"></path>
                                </svg>
                            </div>
                            <h3>Accessibility</h3>
                            <p>Making virtual aviation approachable for everyone</p>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>Open To All</h4>
                        <p>Flight simulation should be enjoyable for everyone regardless of budget, experience, or background. We provide free resources, budget-friendly hardware guides, and beginner-friendly tutorials to ensure no one is left behind.</p>
                    </div>
                </div>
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
