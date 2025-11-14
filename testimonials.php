<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testimonials - <?= $siteName ?></title>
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
                <h1 class="hero-title">What Our Virtual Pilots Say</h1>
                <p class="hero-subtitle">
                    Hear from real members of our community about their experiences with SkySim UK Flight Hub. From beginners to experienced virtual pilots, discover how we've helped thousands improve their flight simulation skills.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="team-section">
    <div class="container mx-auto px-4">
        <div class="section-header-center">
            <h2 class="section-title-center">Community Feedback</h2>
            <p class="section-subtitle-center">Trusted by over 5,000 virtual aviation enthusiasts</p>
        </div>
        
        <div class="team-grid">
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/michael_thompson_testimonial_1763128816741.jpg?text=Michael+T&font=lato&width=600&height=700" alt="Michael Thompson testimonial" class="team-img">
                    <div class="team-icon yellow-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                </div>
                <h3>Michael Thompson</h3>
                <p class="team-role">Birmingham, UK • MSFS Pilot</p>
                <p class="team-desc">"SkySim UK transformed my MSFS experience. The Heathrow approach guide was incredibly detailed - I went from struggling with basic landings to executing smooth ILS approaches in just two weeks. The community support is outstanding, and the Discord is always buzzing with helpful pilots. Best decision I made for my sim hobby!"</p>
            </div>
            
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/sarah_mitchell_testimonial_1763128821560.jpg?text=Sarah+M&font=lato&width=600&height=700" alt="Sarah Mitchell testimonial" class="team-img">
                    <div class="team-icon purple-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                </div>
                <h3>Sarah Mitchell</h3>
                <p class="team-role">Manchester, UK • X-Plane Beginner</p>
                <p class="team-desc">"As a complete beginner to flight sims, I was overwhelmed at first. SkySim UK's structured tutorials made learning enjoyable and stress-free. The hardware recommendations helped me build my setup without overspending - I got a great Logitech X56 HOTAS within my budget thanks to their honest review. Now I'm confidently flying VFR routes!"</p>
            </div>
            
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/james_williams_testimonial_1763128827887.jpg?text=James+W&font=lato&width=600&height=700" alt="James Williams testimonial" class="team-img">
                    <div class="team-icon lime-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                </div>
                <h3>James Williams</h3>
                <p class="team-role">London, UK • Veteran Simmer</p>
                <p class="team-desc">"I've been flying in sims for years, but SkySim UK took my skills to the next level. The IFR procedures and real-world charts made everything click - now I understand why certain approaches work the way they do. I'm now helping others in the community and even contributing guide updates. This is the gold standard for UK sim resources."</p>
            </div>
            
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/emma_roberts_testimonial_1763128831768.jpg?text=Emma+R&font=lato&width=600&height=700" alt="Emma Roberts testimonial" class="team-img">
                    <div class="team-icon yellow-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                </div>
                <h3>Emma Roberts</h3>
                <p class="team-role">Edinburgh, UK • VFR Enthusiast</p>
                <p class="team-desc">"The Scottish VFR routes are spectacular! SkySim UK's detailed waypoints and scenic recommendations made exploring the Highlands unforgettable. I've flown every route from Edinburgh to Inverness at least three times. The community group flights are a highlight of my week - meeting fellow Scottish pilots has been amazing!"</p>
            </div>
            
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/david_harris_testimonial_1763128836741.jpg?text=David+H&font=lato&width=600&height=700" alt="David Harris testimonial" class="team-img">
                    <div class="team-icon purple-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                </div>
                <h3>David Harris</h3>
                <p class="team-role">Bristol, UK • PPL Holder</p>
                <p class="team-desc">"Real pilot here - I use X-Plane to stay current during winter months when weather grounds me. SkySim UK's procedures are remarkably accurate and closely mirror real operations. It's the closest thing to real flight training available for virtual pilots. I even learned some new technique details here that improved my real-world flying!"</p>
            </div>
            
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/oliver_brown_testimonial_1763128841772.jpg?text=Oliver+B&font=lato&width=600&height=700" alt="Oliver Brown testimonial" class="team-img">
                    <div class="team-icon lime-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                </div>
                <h3>Oliver Brown</h3>
                <p class="team-role">Leeds, UK • Budget Builder</p>
                <p class="team-desc">"The hardware buying guides saved me from making expensive mistakes. I built a great setup on a £300 budget thanks to SkySim UK's honest recommendations. No sponsored nonsense, just real advice from people who've actually tested the gear. My Thrustmaster T16000M and pedals work perfectly for learning IFR flying!"</p>
            </div>
            
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/charlotte_smith_testimonial_1763128846755.jpg?text=Charlotte+S&font=lato&width=600&height=700" alt="Charlotte Smith testimonial" class="team-img">
                    <div class="team-icon yellow-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                </div>
                <h3>Charlotte Smith</h3>
                <p class="team-role">Glasgow, UK • Community Member</p>
                <p class="team-desc">"I love how inclusive this community is. As one of the few women in flight sim circles, I've always felt welcome here. The tutorials are clear and never condescending, and the Discord is friendly and helpful. It's refreshing to find a space where everyone's passion for aviation is what matters most!"</p>
            </div>
            
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/thomas_lewis_testimonial_1763128851726.jpg?text=Thomas+L&font=lato&width=600&height=700" alt="Thomas Lewis testimonial" class="team-img">
                    <div class="team-icon purple-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                </div>
                <h3>Thomas Lewis</h3>
                <p class="team-role">Cardiff, UK • Event Participant</p>
                <p class="team-desc">"The monthly group events are fantastic. Flying in formation over the UK countryside with other enthusiasts creates a sense of camaraderie you don't get flying solo. Last month's Manchester to Edinburgh flight had 60+ participants! The event coordination and ATC simulation were incredibly professional. Highly recommended!"</p>
            </div>
            
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/peter_anderson_testimonial_1763128856814.jpg?text=Peter+A&font=lato&width=600&height=700" alt="Peter Anderson testimonial" class="team-img">
                    <div class="team-icon lime-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                </div>
                <h3>Peter Anderson</h3>
                <p class="team-role">Newcastle, UK • Prepar3D User</p>
                <p class="team-desc">"Switched from FSX to Prepar3D and felt lost until I found SkySim UK. The migration guide and P3D-specific tutorials were exactly what I needed. The video walkthroughs for complex aircraft like the PMDG 737 are professional quality. Worth every minute spent learning here!"</p>
            </div>
            
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/lucy_morrison_testimonial_1763128861554.jpg?text=Lucy+M&font=lato&width=600&height=700" alt="Lucy Morrison testimonial" class="team-img">
                    <div class="team-icon yellow-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                </div>
                <h3>Lucy Morrison</h3>
                <p class="team-role">Southampton, UK • VR Simmer</p>
                <p class="team-desc">"The VR setup guides are outstanding! Got my Quest 3 working perfectly with MSFS thanks to their optimization tips. Flying in VR through London City Airport's steep approach is breathtaking. The performance tweaking section saved me hours of frustration. This site understands VR flying!"</p>
            </div>
            
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/robert_king_testimonial_1763128866901.jpg?text=Robert+K&font=lato&width=600&height=700" alt="Robert King testimonial" class="team-img">
                    <div class="team-icon purple-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                </div>
                <h3>Robert King</h3>
                <p class="team-role">Sheffield, UK • Airline Ops</p>
                <p class="team-desc">"I fly for a virtual airline and SkySim UK's SOP guides have been invaluable. The A320 and 737 procedure documentation is spot-on and mirrors real airline operations. Our VA now recommends this site to all new pilots. Professional-grade content that elevates virtual aviation!"</p>
            </div>
            
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/helen_davies_testimonial_1763128872389.jpg?text=Helen+D&font=lato&width=600&height=700" alt="Helen Davies testimonial" class="team-img">
                    <div class="team-icon lime-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                </div>
                <h3>Helen Davies</h3>
                <p class="team-role">Liverpool, UK • Weather Enthusiast</p>
                <p class="team-desc">"The real weather flying guides are brilliant. Learning to handle crosswinds, low visibility approaches, and system failures in realistic weather has made me a much more capable virtual pilot. The emergency procedures section is comprehensive and easy to follow under pressure!"</p>
            </div>
            
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/andrew_wright_testimonial_1763128876760.jpg?text=Andrew+W&font=lato&width=600&height=700" alt="Andrew Wright testimonial" class="team-img">
                    <div class="team-icon yellow-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                </div>
                <h3>Andrew Wright</h3>
                <p class="team-role">Nottingham, UK • GA Pilot</p>
                <p class="team-desc">"Perfect for general aviation enthusiasts like me. The light aircraft guides for Cessnas and Pipers are detailed without being overwhelming. Love the countryside VFR routes - I've virtually visited airfields I plan to fly to in real life. Great prep tool!"</p>
            </div>
            
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/rebecca_hughes_testimonial_1763128881749.jpg?text=Rebecca+H&font=lato&width=600&height=700" alt="Rebecca Hughes testimonial" class="team-img">
                    <div class="team-icon purple-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                </div>
                <h3>Rebecca Hughes</h3>
                <p class="team-role">Oxford, UK • Flight Instructor</p>
                <p class="team-desc">"As a real-world flight instructor, I recommend SkySim UK to my students who want to practice between lessons. The procedures are accurate and the progression logical. It's a fantastic supplement to actual flight training and helps students understand complex concepts before flying them!"</p>
            </div>
            
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/george_phillips_testimonial_1763128886578.jpg?text=George+P&font=lato&width=600&height=700" alt="George Phillips testimonial" class="team-img">
                    <div class="team-icon lime-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                </div>
                <h3>George Phillips</h3>
                <p class="team-role">Brighton, UK • Career Changer</p>
                <p class="team-desc">"I'm using flight sims to explore whether pilot training is right for me before committing financially. SkySim UK gave me realistic insight into aviation procedures and terminology. After six months here, I've decided to pursue my PPL - this platform confirmed my passion! Can't thank them enough!"</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="about-section">
    <div class="container mx-auto px-4">
        <div class="section-header-center">
            <h2 class="section-title-center">Community By The Numbers</h2>
            <p class="section-subtitle-center">Real metrics from our growing virtual aviation community</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon yellow-stat">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <h4>4.8/5 Average Rating</h4>
                    <p>Based on over 1,200 community reviews and feedback submissions</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon purple-badge">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <div>
                    <h4>95% Satisfaction Rate</h4>
                    <p>Members report significant improvement in their virtual flying skills within first month</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon lime-stat">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <div>
                    <h4>150+ Active Daily Users</h4>
                    <p>Engaged community members participating in forums, events, and group flights every day</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon yellow-stat">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                </div>
                <h3>David Harris</h3>
                <p class="team-role">Bristol, UK</p>
                <p class="team-desc">"Real pilot here - I use X-Plane to stay current during winter months. SkySim UK's procedures are remarkably accurate. It's the closest thing to real flight training available for virtual pilots."</p>
            </div>
            
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/oliver_brown_testimonial_1763128841772.jpg?text=Oliver+B&font=lato&width=600&height=700" alt="Oliver Brown testimonial" class="team-img">
                    <div class="team-icon purple-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                </div>
                <h3>Oliver Brown</h3>
                <p class="team-role">Leeds, UK</p>
                <p class="team-desc">"The hardware buying guides saved me from making expensive mistakes. I built a great setup on a budget thanks to SkySim UK's honest recommendations. No sponsored nonsense, just real advice."</p>
            </div>
            
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/charlotte_smith_testimonial_1763128846755.jpg?text=Charlotte+S&font=lato&width=600&height=700" alt="Charlotte Smith testimonial" class="team-img">
                    <div class="team-icon yellow-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                </div>
                <h3>Charlotte Smith</h3>
                <p class="team-role">Glasgow, UK</p>
                <p class="team-desc">"I love how inclusive this community is. As one of the few women in flight sim circles, I've always felt welcome here. The tutorials are clear, and the Discord is friendly and helpful."</p>
            </div>
            
            <div class="team-card rotate-card">
                <div class="team-image-wrapper">
                    <img src="img/thomas_lewis_testimonial_1763128851726.jpg?text=Thomas+L&font=lato&width=600&height=700" alt="Thomas Lewis testimonial" class="team-img">
                    <div class="team-icon purple-icon">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                </div>
                <h3>Thomas Lewis</h3>
                <p class="team-role">Cardiff, UK</p>
                <p class="team-desc">"The monthly group events are fantastic. Flying in formation over the UK countryside with other enthusiasts creates a sense of camaraderie you don't get flying solo. Highly recommended!"</p>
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
