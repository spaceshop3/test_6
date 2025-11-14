<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - <?= $siteName ?></title>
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
                <h1 class="hero-title">Flight Simulation Blog & News</h1>
                <p class="hero-subtitle">
                    Stay updated with the latest virtual aviation news, tutorial releases, simulator updates, and community highlights. Expert insights for UK flight simulator enthusiasts.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Blog Posts Section -->
<section class="cases-section">
    <div class="container mx-auto px-4">
        <div class="section-header-center">
            <h2 class="section-title-center">Latest Articles</h2>
            <p class="section-subtitle-center">Fresh content to enhance your virtual flying experience</p>
        </div>
        
        <div class="cases-grid">
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="../../../img/microsoft_flight_simulator_2024_update_a_1763128706616.jpg?text=MSFS+2024+Update&font=lato&width=600&height=700" alt="Microsoft Flight Simulator 2024 update article" class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon yellow-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3>MSFS 2024: What's New for UK Pilots</h3>
                            <p>Comprehensive breakdown of new features, aircraft, and UK scenery improvements in Microsoft Flight Simulator 2024</p>
                            <small style="display: block; margin-top: 1rem; opacity: 0.8;">Posted January 15, 2025 • 12 min read</small>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>Article Highlights</h4>
                        <ul style="text-align: left; padding-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
                            <li>Enhanced UK photogrammetry for London, Manchester, Edinburgh</li>
                            <li>New weather engine with micro-climate simulation</li>
                            <li>Updated aircraft systems depth including A320neo improvements</li>
                            <li>Performance optimization tips for smooth 60fps flying</li>
                            <li>Comparison with MSFS 2020 feature set</li>
                        </ul>
                        <button class="btn-flip">Read Full Article</button>
                    </div>
                </div>
            </div>
            
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="../../../img/flight_sim_hardware_buying_guide_2025_1763128711388.jpg?text=Hardware+Guide+2025&font=lato&width=600&height=700" alt="Flight sim hardware buying guide 2025" class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon purple-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                                </svg>
                            </div>
                            <h3>Best Flight Sim Hardware for 2025</h3>
                            <p>Expert recommendations for joysticks, yokes, pedals and complete cockpit setups at every budget level</p>
                            <small style="display: block; margin-top: 1rem; opacity: 0.8;">Posted January 10, 2025 • 18 min read</small>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>Guide Contents</h4>
                        <ul style="text-align: left; padding-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
                            <li>Budget options under £200: Best value HOTAS systems</li>
                            <li>Mid-range setups £200-£500: Quality without breaking bank</li>
                            <li>Premium cockpit builds £500+: Professional-grade gear</li>
                            <li>VR headset recommendations: Meta Quest 3 vs HP Reverb G2</li>
                            <li>Stream deck integration for complex aircraft</li>
                        </ul>
                        <button class="btn-flip">Read Full Article</button>
                    </div>
                </div>
            </div>
            
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="../../../img/london_gatwick_approach_procedures_guide_1763128716584.jpg?text=Gatwick+Procedures&font=lato&width=600&height=700" alt="London Gatwick approach procedures guide" class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon lime-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 013.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                                </svg>
                            </div>
                            <h3>Mastering Gatwick Approaches</h3>
                            <p>Step-by-step guide to London Gatwick's ILS and visual approaches with real-world procedures</p>
                            <small style="display: block; margin-top: 1rem; opacity: 0.8;">Posted January 5, 2025 • 15 min read</small>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>Tutorial Includes</h4>
                        <ul style="text-align: left; padding-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
                            <li>Standard arrival routes (STARs) from European entry points</li>
                            <li>ILS 26L/08R procedures with FMC programming</li>
                            <li>Visual approach to runway 26L with circuit patterns</li>
                            <li>ATC communication examples with full phraseology</li>
                            <li>Common mistakes and how to avoid them</li>
                        </ul>
                        <button class="btn-flip">Read Full Article</button>
                    </div>
                </div>
            </div>
            
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="../../../img/x_plane_12_uk_scenery_review_1763128721615.jpg?text=X-Plane+12&font=lato&width=600&height=700" alt="X-Plane 12 UK scenery review" class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon yellow-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                </svg>
                            </div>
                            <h3>X-Plane 12 UK Scenery Review</h3>
                            <p>Best freeware and payware scenery addons for UK airports and regions with installation guides</p>
                            <small style="display: block; margin-top: 1rem; opacity: 0.8;">Posted December 28, 2024 • 14 min read</small>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>Reviews Include</h4>
                        <ul style="text-align: left; padding-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
                            <li>Orbx UK regional scenery: Worth the investment?</li>
                            <li>Freeware UK2000 airports: Quality without cost</li>
                            <li>Mesh and terrain improvements for realistic landscapes</li>
                            <li>Performance impact analysis with FPS comparisons</li>
                            <li>Installation tips and compatibility checks</li>
                        </ul>
                        <button class="btn-flip">Read Full Article</button>
                    </div>
                </div>
            </div>
            
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="../../../img/vfr_navigation_tutorial_for_beginners_1763128726564.jpg?text=VFR+Navigation&font=lato&width=600&height=700" alt="VFR navigation tutorial for beginners" class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon purple-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 013.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                                </svg>
                            </div>
                            <h3>VFR Navigation Basics for Beginners</h3>
                            <p>Learn visual flight rules navigation using landmarks, charts and traditional pilotage techniques</p>
                            <small style="display: block; margin-top: 1rem; opacity: 0.8;">Posted December 20, 2024 • 16 min read</small>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>Lesson Plan</h4>
                        <ul style="text-align: left; padding-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
                            <li>Reading VFR charts effectively: Symbols and scales explained</li>
                            <li>Pilotage and dead reckoning: Classic navigation methods</li>
                            <li>Using VOR navigation aids: Theory and practical use</li>
                            <li>Practice routes over England with landmark identification</li>
                            <li>Wind correction and heading calculations</li>
                        </ul>
                        <button class="btn-flip">Read Full Article</button>
                    </div>
                </div>
            </div>
            
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="../../../img/skysim_uk_community_group_flight_event_1763128731453.jpg?text=Community+Event&font=lato&width=600&height=700" alt="SkySim UK community group flight event" class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon lime-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <h3>January Group Flight Recap</h3>
                            <p>Highlights from our Manchester to Edinburgh group flight with 60+ participants and live ATC</p>
                            <small style="display: block; margin-top: 1rem; opacity: 0.8;">Posted December 15, 2024 • 8 min read</small>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>Event Highlights</h4>
                        <ul style="text-align: left; padding-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
                            <li>60+ pilots participated in coordinated departure</li>
                            <li>Formation flying over Peak District National Park</li>
                            <li>Live ATC coordination with realistic clearances</li>
                            <li>Screenshots and videos shared in community gallery</li>
                            <li>Next event: London City to Paris Charles de Gaulle</li>
                        </ul>
                        <button class="btn-flip">Read Full Article</button>
                    </div>
                </div>
            </div>
            
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="../../../img/ifr_flying_mastery_guide_1763128736732.jpg?text=IFR+Mastery&font=lato&width=600&height=700" alt="IFR flying mastery guide" class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon yellow-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path>
                                </svg>
                            </div>
                            <h3>IFR Flying: From Beginner to Expert</h3>
                            <p>Complete instrument rating guide covering all aspects of instrument flight rules navigation</p>
                            <small style="display: block; margin-top: 1rem; opacity: 0.8;">Posted December 10, 2024 • 22 min read</small>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>Comprehensive Coverage</h4>
                        <ul style="text-align: left; padding-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
                            <li>Understanding instrument approaches: ILS, VOR, RNAV</li>
                            <li>FMC programming for airliner operations</li>
                            <li>Handling holds and procedure turns</li>
                            <li>Low visibility operations and CAT II/III approaches</li>
                            <li>Emergency procedures during IMC conditions</li>
                        </ul>
                        <button class="btn-flip">Read Full Article</button>
                    </div>
                </div>
            </div>
            
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="../../../img/london_heathrow_operations_guide_1763128741656.jpg?text=Heathrow+Operations&font=lato&width=600&height=700" alt="London Heathrow operations guide" class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon purple-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <h3>Flying Into London Heathrow</h3>
                            <p>Europe's busiest airport: Complete guide to Heathrow arrivals, departures and taxi procedures</p>
                            <small style="display: block; margin-top: 1rem; opacity: 0.8;">Posted December 5, 2024 • 19 min read</small>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>Airport Guide</h4>
                        <ul style="text-align: left; padding-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
                            <li>All four arrival routes explained with waypoints</li>
                            <li>Complex ground operations and taxi procedures</li>
                            <li>Departure procedures for all runway configurations</li>
                            <li>ATC communication for non-native English speakers</li>
                            <li>Tips for managing Heathrow's busy traffic</li>
                        </ul>
                        <button class="btn-flip">Read Full Article</button>
                    </div>
                </div>
            </div>
            
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="../../../img/scottish_highlands_vfr_routes_1763128746393.jpg?text=Scottish+Highlands&font=lato&width=600&height=700" alt="Scottish Highlands VFR routes" class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon lime-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 22V12h6v10"></path>
                                </svg>
                            </div>
                            <h3>Scenic Routes: Scottish Highlands</h3>
                            <p>Breathtaking VFR routes through Scotland's most spectacular landscapes and remote airfields</p>
                            <small style="display: block; margin-top: 1rem; opacity: 0.8;">Posted November 28, 2024 • 11 min read</small>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>Route Highlights</h4>
                        <ul style="text-align: left; padding-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
                            <li>Edinburgh to Inverness low-level coastal route</li>
                            <li>Flying over Loch Ness and Ben Nevis</li>
                            <li>Landing at challenging Highland airstrips</li>
                            <li>Weather considerations for mountain flying</li>
                            <li>Photography spots for stunning screenshots</li>
                        </ul>
                        <button class="btn-flip">Read Full Article</button>
                    </div>
                </div>
            </div>
            
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="../../../img/airbus_a320_systems_deep_dive_1763128751626.jpg?text=A320+Systems&font=lato&width=600&height=700" alt="Airbus A320 systems deep dive" class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon yellow-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                </svg>
                            </div>
                            <h3>Airbus A320 Systems Deep Dive</h3>
                            <p>Comprehensive guide to A320 family systems for virtual airline pilots and study-level sim enthusiasts</p>
                            <small style="display: block; margin-top: 1rem; opacity: 0.8;">Posted November 20, 2024 • 25 min read</small>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>Systems Covered</h4>
                        <ul style="text-align: left; padding-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
                            <li>ECAM system and failure management</li>
                            <li>Flight management system programming</li>
                            <li>Autopilot modes and managed/selected operations</li>
                            <li>Hydraulic, electrical, and fuel systems</li>
                            <li>Real-world procedures from type-rated pilots</li>
                        </ul>
                        <button class="btn-flip">Read Full Article</button>
                    </div>
                </div>
            </div>
            
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="../../../img/bad_weather_flying_techniques_1763128756842.jpg?text=Weather+Flying&font=lato&width=600&height=700" alt="Bad weather flying techniques" class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon purple-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path>
                                </svg>
                            </div>
                            <h3>Mastering Bad Weather Operations</h3>
                            <p>Advanced techniques for flying in challenging weather: crosswinds, turbulence, and low visibility</p>
                            <small style="display: block; margin-top: 1rem; opacity: 0.8;">Posted November 15, 2024 • 17 min read</small>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>Weather Techniques</h4>
                        <ul style="text-align: left; padding-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
                            <li>Crosswind landing techniques and maximum limits</li>
                            <li>Flying through turbulence and wind shear</li>
                            <li>Low visibility approaches below minimums</li>
                            <li>Icing conditions and anti-ice systems</li>
                            <li>METAR and TAF interpretation for flight planning</li>
                        </ul>
                        <button class="btn-flip">Read Full Article</button>
                    </div>
                </div>
            </div>
            
            <div class="case-card flip-card">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img src="../../../img/joining_virtual_airlines_guide_1763128761601.jpg?text=Virtual+Airlines&font=lato&width=600&height=700" alt="Joining virtual airlines guide" class="case-img">
                        <div class="case-overlay">
                            <div class="case-icon lime-case">
                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <h3>Getting Started with Virtual Airlines</h3>
                            <p>Complete guide to joining and thriving in virtual airline communities with realistic operations</p>
                            <small style="display: block; margin-top: 1rem; opacity: 0.8;">Posted November 8, 2024 • 13 min read</small>
                        </div>
                    </div>
                    <div class="flip-card-back">
                        <h4>VA Guide Topics</h4>
                        <ul style="text-align: left; padding-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
                            <li>Choosing the right virtual airline for your style</li>
                            <li>Understanding rank progression and flight hours</li>
                            <li>PIREP filing and flight tracking software</li>
                            <li>VA events and scheduled group flights</li>
                            <li>Top 10 UK-based virtual airlines recommended</li>
                        </ul>
                        <button class="btn-flip">Read Full Article</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="about-section">
    <div class="container mx-auto px-4">
        <div class="section-header-center">
            <h2 class="section-title-center">Browse By Category</h2>
            <p class="section-subtitle-center">Find content that matches your interests</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon yellow-stat">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13m0-13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <div>
                    <h4>Tutorials & Guides</h4>
                    <p>Step-by-step instructions for procedures, routes, and techniques</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon purple-badge">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                    </svg>
                </div>
                <div>
                    <h4>Hardware Reviews</h4>
                    <p>Honest reviews and recommendations for flight sim peripherals</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon lime-stat">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                    </svg>
                </div>
                <div>
                    <h4>Simulator News</h4>
                    <p>Latest updates from MSFS, X-Plane, and Prepar3D developers</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon yellow-stat">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div>
                    <h4>Community Highlights</h4>
                    <p>Event recaps, member spotlights, and group flight reports</p>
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
