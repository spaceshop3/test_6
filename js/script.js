// Mobile Menu Toggle
const burgerBtn = document.getElementById('burgerBtn');
const mobileMenu = document.getElementById('mobileMenu');

if (burgerBtn && mobileMenu) {
    burgerBtn.addEventListener('click', () => {
        burgerBtn.classList.toggle('active');
        mobileMenu.classList.toggle('active');
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', (e) => {
        if (!burgerBtn.contains(e.target) && !mobileMenu.contains(e.target)) {
            burgerBtn.classList.remove('active');
            mobileMenu.classList.remove('active');
        }
    });
}

// Expandable Cards
const expandableCards = document.querySelectorAll('.card-expandable');

expandableCards.forEach(card => {
    card.addEventListener('click', () => {
        // Close all other cards
        expandableCards.forEach(otherCard => {
            if (otherCard !== card) {
                otherCard.classList.remove('expanded');
            }
        });
        
        // Toggle current card
        card.classList.toggle('expanded');
    });
});

// Rotate Team Cards on Hover (additional animation)
const teamCards = document.querySelectorAll('.rotate-card');

teamCards.forEach(card => {
    card.addEventListener('mouseenter', () => {
        card.style.transition = 'transform 0.4s ease';
    });
});

// Form Validation
const contactForm = document.getElementById('contactForm');

if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
        let isValid = true;
        
        // Clear previous errors
        document.querySelectorAll('.error-msg').forEach(error => {
            error.classList.remove('active');
        });
        
        // Validate Name
        const nameInput = document.getElementById('name');
        const nameError = document.getElementById('nameError');
        if (nameInput && nameInput.value.trim() === '') {
            nameError.textContent = 'Please enter your name';
            nameError.classList.add('active');
            isValid = false;
        }
        
        // Validate Email
        const emailInput = document.getElementById('email');
        const emailError = document.getElementById('emailError');
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (emailInput && !emailRegex.test(emailInput.value.trim())) {
            emailError.textContent = 'Please enter a valid email address';
            emailError.classList.add('active');
            isValid = false;
        }
        
        // Validate Message
        const messageInput = document.getElementById('message');
        const messageError = document.getElementById('messageError');
        if (messageInput && messageInput.value.trim() === '') {
            messageError.textContent = 'Please enter your message';
            messageError.classList.add('active');
            isValid = false;
        }
        
        // Validate Policy Checkbox
        const policyCheckbox = document.getElementById('policy');
        const policyError = document.getElementById('policyError');
        if (policyCheckbox && !policyCheckbox.checked) {
            policyError.textContent = 'You must agree to the Privacy Policy and Terms of Service';
            policyError.classList.add('active');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            
            // Scroll to first error
            const firstError = document.querySelector('.error-msg.active');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
        
        // If valid, form will submit normally to submit.php
    });
}

// Cookie Notice
const cookieNotice = document.getElementById('cookieNotice');
const acceptCookiesBtn = document.getElementById('acceptCookies');

// Check if cookie consent was already given
if (!localStorage.getItem('cookieConsent')) {
    setTimeout(() => {
        cookieNotice.classList.add('active');
    }, 1000);
}

if (acceptCookiesBtn) {
    acceptCookiesBtn.addEventListener('click', () => {
        localStorage.setItem('cookieConsent', 'true');
        cookieNotice.classList.remove('active');
    });
}

// Smooth Scroll for Internal Anchors
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const targetId = this.getAttribute('href');
        
        if (targetId !== '#' && targetId.length > 1) {
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                e.preventDefault();
                
                // Close mobile menu if open
                if (mobileMenu && mobileMenu.classList.contains('active')) {
                    mobileMenu.classList.remove('active');
                    burgerBtn.classList.remove('active');
                }
                
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }
    });
});

// Parallax Effect for Gradient Shapes
window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const shapes = document.querySelectorAll('.gradient-shape');
    
    shapes.forEach((shape, index) => {
        const speed = 0.5 + (index * 0.1);
        shape.style.transform = `translateY(${scrolled * speed}px)`;
    });
});

// Intersection Observer for Fade-in Animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe elements for animation
document.querySelectorAll('.feature-card-small, .info-card, .case-card, .team-card, .stat-card').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
});

// Add hover sound effect simulation (visual feedback)
const interactiveElements = document.querySelectorAll('.btn-primary, .btn-secondary, .cta-button, .submit-btn, .footer-cta');

interactiveElements.forEach(element => {
    element.addEventListener('mouseenter', () => {
        element.style.transform = 'translateY(-3px) scale(1.02)';
    });
    
    element.addEventListener('mouseleave', () => {
        element.style.transform = 'translateY(0) scale(1)';
    });
});

// Console Welcome Message
console.log('%c🛩️ SkySim UK Flight Hub', 'font-size: 20px; font-weight: bold; color: #6366f1;');
console.log('%cWelcome to the virtual aviation community!', 'font-size: 14px; color: #22c55e;');
console.log('%cFor developer inquiries: support@skysimuk.com', 'font-size: 12px; color: #6b7280;');
