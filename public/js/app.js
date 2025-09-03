// Mobile Navigation Enhancement
document.addEventListener("DOMContentLoaded", function () {
    // Initialize bottom navigation
    initBottomNavigation();

    // Initialize dropdown menus
    initDropdownMenus();

    // Initialize smooth scrolling
    initSmoothScrolling();

    // Initialize touch gestures
    initTouchGestures();
});

// Bottom Navigation Functions
function initBottomNavigation() {
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll(".fixed.bottom-0 a");

    // Set active state based on current page
    navLinks.forEach((link) => {
        const href = link.getAttribute("href");
        if (
            href === currentPath ||
            (currentPath.includes("/student") && href.includes("/student"))
        ) {
            link.classList.add("text-blue-600");
            link.classList.remove("text-gray-600");
            link.classList.add("active");
        }

        // Add click animation
        link.addEventListener("click", function (e) {
            // Add ripple effect
            addRippleEffect(this, e);

            // Add bounce animation
            this.classList.add("bounce");
            setTimeout(() => {
                this.classList.remove("bounce");
            }, 1000);
        });
    });
}

// Dropdown Menu Functions
function initDropdownMenus() {
    // Desktop user menu
    const userMenuBtn = document.getElementById("userMenuBtn");
    const userMenu = document.getElementById("userMenu");

    if (userMenuBtn && userMenu) {
        let isOpen = false;

        userMenuBtn.addEventListener("click", function (e) {
            e.stopPropagation();
            isOpen = !isOpen;

            if (isOpen) {
                userMenu.classList.add("show");
                userMenuBtn.classList.add("active");
            } else {
                userMenu.classList.remove("show");
                userMenuBtn.classList.remove("active");
            }
        });

        // Close menu when clicking outside
        document.addEventListener("click", function (e) {
            if (
                !userMenuBtn.contains(e.target) &&
                !userMenu.contains(e.target)
            ) {
                isOpen = false;
                userMenu.classList.remove("show");
                userMenuBtn.classList.remove("active");
            }
        });
    }

    // Mobile user menu
    const mobileUserMenuBtn = document.getElementById("mobileUserMenuBtn");
    const mobileUserMenu = document.getElementById("mobileUserMenu");

    if (mobileUserMenuBtn && mobileUserMenu) {
        let isOpen = false;

        mobileUserMenuBtn.addEventListener("click", function (e) {
            e.stopPropagation();
            isOpen = !isOpen;

            if (isOpen) {
                mobileUserMenu.classList.add("show");
                mobileUserMenuBtn.classList.add("active");
            } else {
                mobileUserMenu.classList.remove("show");
                mobileUserMenuBtn.classList.remove("active");
            }
        });

        // Close menu when clicking outside
        document.addEventListener("click", function (e) {
            if (
                !mobileUserMenuBtn.contains(e.target) &&
                !mobileUserMenu.contains(e.target)
            ) {
                isOpen = false;
                mobileUserMenu.classList.remove("show");
                mobileUserMenuBtn.classList.remove("active");
            }
        });
    }
}

// Smooth Scrolling
function initSmoothScrolling() {
    const links = document.querySelectorAll('a[href^="#"]');

    links.forEach((link) => {
        link.addEventListener("click", function (e) {
            e.preventDefault();
            const targetId = this.getAttribute("href");
            const targetElement = document.querySelector(targetId);

            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: "smooth",
                    block: "start",
                });
            }
        });
    });
}

// Touch Gestures
function initTouchGestures() {
    let startY = 0;
    let startX = 0;
    let currentY = 0;
    let currentX = 0;

    // Swipe detection for mobile
    document.addEventListener("touchstart", function (e) {
        startY = e.touches[0].clientY;
        startX = e.touches[0].clientX;
    });

    document.addEventListener("touchmove", function (e) {
        currentY = e.touches[0].clientY;
        currentX = e.touches[0].clientX;
    });

    document.addEventListener("touchend", function (e) {
        const diffY = startY - currentY;
        const diffX = startX - currentX;

        // Swipe up gesture
        if (diffY > 50 && Math.abs(diffX) < 50) {
            // Could be used for showing/hiding bottom nav
            console.log("Swipe up detected");
        }

        // Swipe down gesture
        if (diffY < -50 && Math.abs(diffX) < 50) {
            // Could be used for refreshing content
            console.log("Swipe down detected");
        }
    });
}

// Ripple Effect for Buttons
function addRippleEffect(element, event) {
    const ripple = document.createElement("span");
    const rect = element.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const x = event.clientX - rect.left - size / 2;
    const y = event.clientY - rect.top - size / 2;

    ripple.style.width = ripple.style.height = size + "px";
    ripple.style.left = x + "px";
    ripple.style.top = y + "px";
    ripple.classList.add("ripple");

    element.appendChild(ripple);

    setTimeout(() => {
        ripple.remove();
    }, 600);
}

// Add ripple effect CSS dynamically
function addRippleStyles() {
    const style = document.createElement("style");
    style.textContent = `
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.6);
            transform: scale(0);
            animation: ripple-animation 0.6s linear;
            pointer-events: none;
        }

        @keyframes ripple-animation {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        .fixed.bottom-0 a {
            position: relative;
            overflow: hidden;
        }
    `;
    document.head.appendChild(style);
}

// Performance optimization
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Intersection Observer for animations
function initIntersectionObserver() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: "0px 0px -50px 0px",
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add("fade-in");
            }
        });
    }, observerOptions);

    // Observe elements with animation classes
    const animatedElements = document.querySelectorAll(".card, .btn, .table");
    animatedElements.forEach((el) => {
        observer.observe(el);
    });
}

// Initialize additional features
document.addEventListener("DOMContentLoaded", function () {
    addRippleStyles();
    initIntersectionObserver();

    // Add loading states to forms
    const forms = document.querySelectorAll("form");
    forms.forEach((form) => {
        form.addEventListener("submit", function () {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.classList.add("loading");
                submitBtn.disabled = true;
            }
        });
    });

    // Add hover effects to cards
    const cards = document.querySelectorAll(".card");
    cards.forEach((card) => {
        card.classList.add("hover-lift");
    });

    // Add hover effects to buttons
    const buttons = document.querySelectorAll(".btn");
    buttons.forEach((btn) => {
        btn.classList.add("hover-scale");
    });
});

// Mobile-specific utilities
const MobileUtils = {
    // Check if device is mobile
    isMobile: () => {
        return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(
            navigator.userAgent
        );
    },

    // Check if device supports touch
    isTouchDevice: () => {
        return "ontouchstart" in window || navigator.maxTouchPoints > 0;
    },

    // Get viewport dimensions
    getViewport: () => {
        return {
            width: Math.max(
                document.documentElement.clientWidth || 0,
                window.innerWidth || 0
            ),
            height: Math.max(
                document.documentElement.clientHeight || 0,
                window.innerHeight || 0
            ),
        };
    },

    // Add mobile-specific classes
    addMobileClasses: () => {
        if (MobileUtils.isMobile()) {
            document.body.classList.add("mobile-device");
        }
        if (MobileUtils.isTouchDevice()) {
            document.body.classList.add("touch-device");
        }
    },
};

// Initialize mobile utilities
MobileUtils.addMobileClasses();

// Export for global use
window.MobileUtils = MobileUtils;
