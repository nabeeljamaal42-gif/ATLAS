// Atlas Hotel Arusha - JavaScript Functions

// Smooth Scrolling
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Sticky Navbar Effects
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Booking Form Handling
document.getElementById('bookingForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const successDiv = document.getElementById('successMessage');
    const errorDiv = document.getElementById('errorMessage');
    const successText = document.getElementById('successText');
    const errorText = document.getElementById('errorText');
    const submitBtn = this.querySelector('button[type="submit"]');

    // Reset messages
    successDiv.classList.add('hidden');
    errorDiv.classList.add('hidden');

    if (window.location.protocol === 'file:') {
        errorDiv.classList.remove('hidden');
        errorText.textContent = 'Please open the website through http://localhost/atlashotelarusha/ instead of opening the HTML file directly.';
        return;
    }

    // Add loading state
    submitBtn.disabled = true;
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="loading mr-2"></span>Processing...';

    const endpoint = this.action || '/atlashotelarusha/php/bookings.php';
    const url = endpoint.startsWith('http') ? endpoint : window.location.origin + endpoint;

    try {
        const response = await fetch(url, {
            method: 'POST',
            body: formData
        });

        const contentType = response.headers.get('Content-Type') || '';
        let data;

        if (contentType.includes('application/json')) {
            data = await response.json();
        } else {
            const text = await response.text();
            throw new Error('Unexpected server response: ' + text);
        }

        if (!response.ok) {
            throw new Error(data.message || 'Server error. Please try again.');
        }

        if (data.success) {
            successDiv.classList.remove('hidden');
            successText.textContent = data.message;
            document.getElementById('bookingForm').reset();
            
            // Scroll to message
            successDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });

            // Hide message after 5 seconds
            setTimeout(() => {
                successDiv.classList.add('hidden');
            }, 5000);
        } else {
            errorDiv.classList.remove('hidden');
            errorText.textContent = data.message || 'Unable to complete booking.';
        }
    } catch (error) {
        errorDiv.classList.remove('hidden');
        errorText.textContent = error.message || 'An error occurred. Please try again.';
        console.error('Error:', error);
    } finally {
        // Restore button state
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
});

// Set minimum check-in date to today
document.querySelector('input[name="checkin_date"]').setAttribute('min', new Date().toISOString().split('T')[0]);

// Update minimum checkout date when check-in changes
document.querySelector('input[name="checkin_date"]').addEventListener('change', function() {
    const checkoutInput = document.querySelector('input[name="checkout_date"]');
    checkoutInput.setAttribute('min', this.value);
    if (checkoutInput.value < this.value) {
        checkoutInput.value = this.value;
    }
});

// Animate elements on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.animation = 'fadeIn 0.8s ease-out forwards';
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

// Observe all sections and cards
document.querySelectorAll('section, .room-card, .testimonial-card').forEach(el => {
    observer.observe(el);
});

// Price Calculator (Optional Feature)
function updatePrice() {
    const roomType = document.querySelector('input[name="room_type"]').value;
    const checkin = new Date(document.querySelector('input[name="checkin_date"]').value);
    const checkout = new Date(document.querySelector('input[name="checkout_date"]').value);
    
    const nights = Math.ceil((checkout - checkin) / (1000 * 60 * 60 * 24));
    
    const prices = {
        'Single Room': 66752,
        'Double Room': 67860,
        'Twin Room': 113750
    };
    
    const pricePerNight = prices[roomType] || 0;
    const totalPrice = pricePerNight * nights;
    
    return {
        pricePerNight,
        nights,
        totalPrice
    };
}

// Mobile Menu Toggle
function createMobileMenu() {
    const navbar = document.querySelector('nav');
    const mobileMenuBtn = document.createElement('button');
    mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
    mobileMenuBtn.className = 'md:hidden text-gray-700 text-2xl';
    mobileMenuBtn.id = 'mobileMenuBtn';
    
    // Insert before logo
    const logo = document.querySelector('nav .flex.items-center.space-x-2');
    logo.parentNode.insertBefore(mobileMenuBtn, logo);
}

// Lazy Loading for Images
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });

    document.querySelectorAll('img[data-src]').forEach(img => {
        imageObserver.observe(img);
    });
}

// Utility Functions
function formatCurrency(value) {
    return new Intl.NumberFormat('en-TZ', {
        style: 'currency',
        currency: 'TZS'
    }).format(value);
}

function formatDate(date) {
    return new Intl.DateTimeFormat('en-TZ').format(new Date(date));
}

// Initialize on document ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('Atlas Hotel Arusha Website Loaded Successfully');
    
    // Add keyboard shortcuts
    document.addEventListener('keydown', function(event) {
        // Ctrl+1 or Cmd+1 to focus booking form
        if ((event.ctrlKey || event.metaKey) && event.key === '1') {
            document.getElementById('bookingForm').focus();
        }
    });
});

// Contact Form Handler (if needed)
function handleContactForm(e) {
    if (e) {
        e.preventDefault();
    }
    // Contact form handling logic here
}

// Analytics tracking (add your tracking code here)
function trackEvent(eventName, eventData) {
    console.log('Event tracked:', eventName, eventData);
    // Add your analytics tracking here (Google Analytics, etc.)
}

// Export functions for external use
window.AtlasHotel = {
    updatePrice,
    formatCurrency,
    formatDate,
    handleContactForm,
    trackEvent
};
