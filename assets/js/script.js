// ================================
// MYORMAWA CUSTOM JAVASCRIPT
// ================================

document.addEventListener("DOMContentLoaded", function () {
  // Initialize AOS (Animate On Scroll)
  if (typeof AOS !== "undefined") {
    AOS.init({
      duration: 1000,
      once: true,
      offset: 100,
      easing: "ease-in-out",
    });
  }

  // Fix untuk masalah warna ungu di bawah
  fixBottomColorIssue();

  // Navbar Scroll Effect
  initNavbarScroll();

  // Smooth Scrolling for Anchor Links
  initSmoothScrolling();

  // Contact Form Handler
  initContactForm();

  // Statistics Counter Animation
  initCounterAnimation();

  // Mobile Menu Handler
  initMobileMenu();

  // Form Validation
  initFormValidation();

  // Loading States
  initLoadingStates();

  // Parallax Effects
  initParallaxEffects();
});

// ================================
// FIX BOTTOM COLOR ISSUE
// ================================
function fixBottomColorIssue() {
  // Remove any existing pseudo-elements that might cause purple background
  const style = document.createElement("style");
  style.textContent = `
    html, body {
      background-color: #ffffff !important;
      min-height: 100vh;
    }
    body::after {
      display: none !important;
    }
  `;
  document.head.appendChild(style);

  // Ensure body height doesn't cause overflow
  document.body.style.overflowX = "hidden";
}

// ================================
// NAVBAR SCROLL EFFECT
// ================================
function initNavbarScroll() {
  const navbar = document.querySelector(".navbar");

  if (!navbar) return;

  window.addEventListener("scroll", function () {
    if (window.scrollY > 50) {
      navbar.classList.add("navbar-scrolled");
      navbar.style.background = "rgba(255, 255, 255, 0.95)";
      navbar.style.backdropFilter = "blur(10px)";
    } else {
      navbar.classList.remove("navbar-scrolled");
      navbar.style.background = "rgba(255, 255, 255, 1)";
      navbar.style.backdropFilter = "none";
    }
  });
}

// ================================
// SMOOTH SCROLLING
// ================================
function initSmoothScrolling() {
  const links = document.querySelectorAll('a[href^="#"]');

  links.forEach((link) => {
    link.addEventListener("click", function (e) {
      const href = this.getAttribute("href");

      if (href === "#") return;

      const target = document.querySelector(href);

      if (target) {
        e.preventDefault();

        const navbarHeight = document.querySelector(".navbar").offsetHeight;
        const targetPosition =
          target.getBoundingClientRect().top +
          window.pageYOffset -
          navbarHeight -
          20;

        window.scrollTo({
          top: targetPosition,
          behavior: "smooth",
        });

        // Update active nav link
        updateActiveNavLink(href);
      }
    });
  });
}

// ================================
// UPDATE ACTIVE NAVIGATION LINK
// ================================
function updateActiveNavLink(activeHref) {
  const navLinks = document.querySelectorAll(".navbar-nav .nav-link");

  navLinks.forEach((link) => {
    link.classList.remove("active");
    if (link.getAttribute("href") === activeHref) {
      link.classList.add("active");
    }
  });
}

// ================================
// CONTACT FORM HANDLER
// ================================
function initContactForm() {
  const contactForm = document.getElementById("contactForm");

  if (!contactForm) return;

  contactForm.addEventListener("submit", function (e) {
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;

    // Show loading state
    submitBtn.disabled = true;
    submitBtn.innerHTML =
      '<span class="spinner-border spinner-border-sm me-2"></span>Mengirim...';

    // Simulate form processing (remove this in production)
    setTimeout(() => {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalText;

      // Show success message (implement your own logic here)
      showNotification("Pesan berhasil dikirim!", "success");
      contactForm.reset();
    }, 2000);
  });
}

// ================================
// STATISTICS COUNTER ANIMATION
// ================================
function initCounterAnimation() {
  const counters = document.querySelectorAll(".stat-number");
  const observerOptions = {
    threshold: 0.7,
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        animateCounter(entry.target);
        observer.unobserve(entry.target);
      }
    });
  }, observerOptions);

  counters.forEach((counter) => {
    observer.observe(counter);
  });
}

function animateCounter(element) {
  const text = element.textContent;
  const hasPlus = text.includes("+");
  const hasPercent = text.includes("%");
  const hasComma = text.includes(",");

  // Extract number from text
  let number = parseInt(text.replace(/[^\d]/g, ""));

  if (isNaN(number)) return;

  const duration = 2000;
  const increment = number / (duration / 16);
  let current = 0;

  const timer = setInterval(() => {
    current += increment;

    if (current >= number) {
      current = number;
      clearInterval(timer);
    }

    let displayValue = Math.floor(current);

    // Add comma formatting for large numbers
    if (hasComma) {
      displayValue = displayValue.toLocaleString();
    }

    if (hasPercent) displayValue += "%";
    if (hasPlus) displayValue += "+";

    element.textContent = displayValue;
  }, 16);
}

// ================================
// MOBILE MENU HANDLER
// ================================
function initMobileMenu() {
  const navbarToggler = document.querySelector(".navbar-toggler");
  const navbarCollapse = document.querySelector(".navbar-collapse");

  if (!navbarToggler || !navbarCollapse) return;

  // Close mobile menu when clicking on a link
  const navLinks = document.querySelectorAll(".navbar-nav .nav-link");
  navLinks.forEach((link) => {
    link.addEventListener("click", () => {
      if (navbarCollapse.classList.contains("show")) {
        navbarToggler.click();
      }
    });
  });
}

// ================================
// FORM VALIDATION
// ================================
function initFormValidation() {
  const forms = document.querySelectorAll(".needs-validation");

  forms.forEach((form) => {
    form.addEventListener("submit", function (event) {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();

        // Focus on first invalid field
        const firstInvalid = form.querySelector(":invalid");
        if (firstInvalid) {
          firstInvalid.focus();
        }
      }

      form.classList.add("was-validated");
    });

    // Real-time validation
    const inputs = form.querySelectorAll("input, textarea, select");
    inputs.forEach((input) => {
      input.addEventListener("blur", function () {
        if (this.checkValidity()) {
          this.classList.remove("is-invalid");
          this.classList.add("is-valid");
        } else {
          this.classList.remove("is-valid");
          this.classList.add("is-invalid");
        }
      });
    });
  });
}

// ================================
// LOADING STATES
// ================================
function initLoadingStates() {
  const buttons = document.querySelectorAll(".btn[data-loading]");

  buttons.forEach((button) => {
    button.addEventListener("click", function () {
      const loadingText = this.getAttribute("data-loading");

      if (loadingText) {
        const originalText = this.innerHTML;
        this.disabled = true;
        this.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span>${loadingText}`;

        // Reset after 3 seconds (adjust as needed)
        setTimeout(() => {
          this.disabled = false;
          this.innerHTML = originalText;
        }, 3000);
      }
    });
  });
}

// ================================
// PARALLAX EFFECTS
// ================================
function initParallaxEffects() {
  const parallaxElements = document.querySelectorAll("[data-parallax]");

  if (parallaxElements.length === 0) return;

  window.addEventListener("scroll", () => {
    const scrollTop = window.pageYOffset;

    parallaxElements.forEach((element) => {
      const speed = element.getAttribute("data-parallax") || 0.5;
      const yPos = -(scrollTop * speed);
      element.style.transform = `translateY(${yPos}px)`;
    });
  });
}

// ================================
// LOGIN MODAL FUNCTIONS
// ================================
function openLoginModal() {
  const loginModal = new bootstrap.Modal(document.getElementById("loginModal"));
  loginModal.show();
}

// ================================
// UTILITY FUNCTIONS
// ================================

// Show notification
function showNotification(message, type = "info") {
  // Create notification element
  const notification = document.createElement("div");
  notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
  notification.style.cssText = `
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    `;

  notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

  document.body.appendChild(notification);

  // Auto remove after 5 seconds
  setTimeout(() => {
    if (notification.parentNode) {
      notification.remove();
    }
  }, 5000);
}

// Debounce function
function debounce(func, wait, immediate) {
  let timeout;
  return function executedFunction() {
    const context = this;
    const args = arguments;
    const later = function () {
      timeout = null;
      if (!immediate) func.apply(context, args);
    };
    const callNow = immediate && !timeout;
    clearTimeout(timeout);
    timeout = setTimeout(later, wait);
    if (callNow) func.apply(context, args);
  };
}

// Throttle function
function throttle(func, limit) {
  let lastFunc;
  let lastRan;
  return function () {
    const context = this;
    const args = arguments;
    if (!lastRan) {
      func.apply(context, args);
      lastRan = Date.now();
    } else {
      clearTimeout(lastFunc);
      lastFunc = setTimeout(function () {
        if (Date.now() - lastRan >= limit) {
          func.apply(context, args);
          lastRan = Date.now();
        }
      }, limit - (Date.now() - lastRan));
    }
  };
}

// Check if element is in viewport
function isInViewport(element) {
  const rect = element.getBoundingClientRect();
  return (
    rect.top >= 0 &&
    rect.left >= 0 &&
    rect.bottom <=
      (window.innerHeight || document.documentElement.clientHeight) &&
    rect.right <= (window.innerWidth || document.documentElement.clientWidth)
  );
}

// Lazy load images
function initLazyLoading() {
  const images = document.querySelectorAll("img[data-src]");

  if ("IntersectionObserver" in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const img = entry.target;
          img.src = img.dataset.src;
          img.classList.remove("lazy");
          imageObserver.unobserve(img);
        }
      });
    });

    images.forEach((img) => imageObserver.observe(img));
  } else {
    // Fallback for browsers without IntersectionObserver
    images.forEach((img) => {
      img.src = img.dataset.src;
      img.classList.remove("lazy");
    });
  }
}

// Performance monitoring
function logPerformance() {
  if ("performance" in window) {
    window.addEventListener("load", () => {
      const navigation = performance.getEntriesByType("navigation")[0];
      console.log(
        "Page Load Time:",
        navigation.loadEventEnd - navigation.loadEventStart,
        "ms"
      );
      console.log(
        "DOM Content Loaded:",
        navigation.domContentLoadedEventEnd -
          navigation.domContentLoadedEventStart,
        "ms"
      );
    });
  }
}

// Initialize lazy loading and performance monitoring
initLazyLoading();
logPerformance();
