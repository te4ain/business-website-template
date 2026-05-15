/**
 * Ember & Oak — Main JavaScript
 * Handles: navigation, smooth scroll, form validation, AJAX submission
 */

document.addEventListener('DOMContentLoaded', () => {

    // ---- Navbar scroll effect ----
    const navbar = document.getElementById('navbar');

    const handleScroll = () => {
        if (window.scrollY > 60) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    };

    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();


    // ---- Mobile nav toggle ----
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');

    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => {
            navToggle.classList.toggle('active');
            navLinks.classList.toggle('open');
            document.body.style.overflow = navLinks.classList.contains('open') ? 'hidden' : '';
        });

        // Close mobile nav when a link is clicked
        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navToggle.classList.remove('active');
                navLinks.classList.remove('open');
                document.body.style.overflow = '';
            });
        });
    }


    // ---- Smooth scroll for anchor links ----
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', (e) => {
            e.preventDefault();
            const targetId = anchor.getAttribute('href');
            const target = document.querySelector(targetId);

            if (target) {
                const navHeight = navbar.offsetHeight;
                const targetPosition = target.getBoundingClientRect().top + window.scrollY - navHeight;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });


    // ---- Form validation & submission ----
    const form = document.getElementById('contactForm');
    if (!form) return;

    const fields = {
        name: {
            el: document.getElementById('name'),
            error: document.getElementById('nameError'),
            validate: (val) => {
                if (!val.trim()) return 'Name is required.';
                if (val.trim().length < 2) return 'Name must be at least 2 characters.';
                return '';
            }
        },
        email: {
            el: document.getElementById('email'),
            error: document.getElementById('emailError'),
            validate: (val) => {
                if (!val.trim()) return 'Email is required.';
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(val.trim())) return 'Please enter a valid email.';
                return '';
            }
        },
        message: {
            el: document.getElementById('message'),
            error: document.getElementById('messageError'),
            validate: (val) => {
                if (!val.trim()) return 'Message is required.';
                if (val.trim().length < 10) return 'Message must be at least 10 characters.';
                return '';
            }
        }
    };

    // Real-time validation on blur
    Object.values(fields).forEach(field => {
        field.el.addEventListener('blur', () => {
            const msg = field.validate(field.el.value);
            field.error.textContent = msg;
            field.el.classList.toggle('invalid', !!msg);
        });

        field.el.addEventListener('input', () => {
            if (field.el.classList.contains('invalid')) {
                const msg = field.validate(field.el.value);
                field.error.textContent = msg;
                if (!msg) field.el.classList.remove('invalid');
            }
        });
    });

    // Form submit
    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        // Validate all fields
        let hasErrors = false;
        Object.values(fields).forEach(field => {
            const msg = field.validate(field.el.value);
            field.error.textContent = msg;
            field.el.classList.toggle('invalid', !!msg);
            if (msg) hasErrors = true;
        });

        if (hasErrors) return;

        const submitBtn = form.querySelector('button[type="submit"]');
        const statusEl = document.getElementById('formStatus');
        const originalText = submitBtn.textContent;

        // Loading state
        submitBtn.disabled = true;
        submitBtn.textContent = 'Sending...';
        statusEl.className = 'form-status';
        statusEl.style.display = 'none';

        try {
            const formData = new FormData(form);
            const response = await fetch('contact.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                statusEl.textContent = data.message || 'Message sent successfully!';
                statusEl.className = 'form-status success';
                form.reset();
                Object.values(fields).forEach(f => {
                    f.error.textContent = '';
                    f.el.classList.remove('invalid');
                });
            } else {
                statusEl.textContent = data.message || 'Something went wrong. Please try again.';
                statusEl.className = 'form-status error';
            }
        } catch (err) {
            statusEl.textContent = 'Could not connect to the server. Please try again later.';
            statusEl.className = 'form-status error';
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    });

});
