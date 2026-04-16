/**
 * Login Page JavaScript
 * Handles form validation, user interactions, and security features
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize login functionality
    const loginForm = document.getElementById('loginForm');
    const usernameInput = document.getElementById('userName');
    const passwordInput = document.getElementById('userPassword');
    const togglePassword = document.getElementById('togglePassword');
    const loginBtn = document.getElementById('loginBtn');
    const btnText = loginBtn.querySelector('.btn-text');
    const btnLoader = loginBtn.querySelector('.btn-loader');

    // Form validation rules
    const validation = {
        username: {
            required: true,
            minLength: 3,
            pattern: /^[a-zA-Z0-9_.-]+$/,
            message: 'Username must be at least 3 characters and contain only letters, numbers, dots, hyphens, and underscores'
        },
        password: {
            required: true,
            minLength: 6,
            message: 'Password must be at least 6 characters long'
        }
    };

    // Password visibility toggle
    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            const icon = this.querySelector('i');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
            
            // Add accessibility
            this.setAttribute('aria-label', type === 'password' ? 'Show password' : 'Hide password');
        });
    }

    // Real-time validation
    function validateField(field, rules) {
        const value = field.value.trim();
        const errors = [];

        // Required validation
        if (rules.required && !value) {
            errors.push(`${field.name} is required`);
        }

        // Minimum length validation
        if (rules.minLength && value.length < rules.minLength) {
            errors.push(`${field.name} must be at least ${rules.minLength} characters`);
        }

        // Pattern validation
        if (rules.pattern && value && !rules.pattern.test(value)) {
            errors.push(rules.message || `Invalid ${field.name} format`);
        }

        return errors;
    }

    // Show field validation error
    function showFieldError(field, errors) {
        const invalidFeedback = field.parentNode.querySelector('.invalid-feedback');
        
        if (errors.length > 0) {
            field.classList.add('is-invalid');
            if (invalidFeedback) {
                invalidFeedback.textContent = errors[0];
            }
            return false;
        } else {
            field.classList.remove('is-invalid');
            field.classList.add('is-valid');
            if (invalidFeedback) {
                invalidFeedback.textContent = '';
            }
            return true;
        }
    }

    // Add event listeners for real-time validation
    if (usernameInput) {
        usernameInput.addEventListener('blur', function() {
            const errors = validateField(this, validation.username);
            showFieldError(this, errors);
        });

        usernameInput.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                const errors = validateField(this, validation.username);
                showFieldError(this, errors);
            }
        });
    }

    if (passwordInput) {
        passwordInput.addEventListener('blur', function() {
            const errors = validateField(this, validation.password);
            showFieldError(this, errors);
        });

        passwordInput.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                const errors = validateField(this, validation.password);
                showFieldError(this, errors);
            }
        });
    }

    // Form submission handling
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate all fields
            let isValid = true;
            
            if (usernameInput) {
                const usernameErrors = validateField(usernameInput, validation.username);
                isValid = showFieldError(usernameInput, usernameErrors) && isValid;
            }
            
            if (passwordInput) {
                const passwordErrors = validateField(passwordInput, validation.password);
                isValid = showFieldError(passwordInput, passwordErrors) && isValid;
            }

            if (!isValid) {
                // Focus on first invalid field
                const firstInvalid = loginForm.querySelector('.is-invalid');
                if (firstInvalid) {
                    firstInvalid.focus();
                }
                return;
            }

            // Show loading state
            showLoadingState(true);

            // Disable visible inputs and button to prevent double-submit
            const inputs = loginForm.querySelectorAll('input:not([type="hidden"]), button');
            inputs.forEach(input => input.disabled = true);

            // Re-enable everything right before submit — disabled fields are
            // excluded from POST data, which would break CSRF and credential checks
            setTimeout(() => {
                inputs.forEach(input => input.disabled = false);
                this.submit();
            }, 500);
        });
    }

    // Loading state management
    function showLoadingState(loading) {
        if (loading) {
            btnText.classList.add('d-none');
            btnLoader.classList.remove('d-none');
            loginBtn.disabled = true;
        } else {
            btnText.classList.remove('d-none');
            btnLoader.classList.add('d-none');
            loginBtn.disabled = false;
        }
    }

    // Add subtle animations
    function addInputAnimations() {
        const inputs = document.querySelectorAll('.form-control');
        
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentNode.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentNode.classList.remove('focused');
            });
        });
    }

    // Initialize animations
    addInputAnimations();

    // Add enter key support for better UX
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && document.activeElement.tagName !== 'BUTTON') {
            const form = document.activeElement.closest('form');
            if (form && form.id === 'loginForm') {
                e.preventDefault();
                loginForm.dispatchEvent(new Event('submit'));
            }
        }
    });

    // Security: Clear form data on page unload
    window.addEventListener('beforeunload', function() {
        if (passwordInput) {
            passwordInput.value = '';
        }
    });

    // Handle auto-fill detection
    function checkAutoFill() {
        const inputs = [usernameInput, passwordInput].filter(Boolean);
        
        inputs.forEach(input => {
            if (input.value) {
                input.classList.add('has-value');
            }
        });
    }

    // Check for auto-fill periodically
    setTimeout(checkAutoFill, 100);
    setTimeout(checkAutoFill, 500);
    setTimeout(checkAutoFill, 1000);

    // Add CSS for enhanced visual feedback
    const style = document.createElement('style');
    style.textContent = `
        .form-floating.focused > .form-control {
            transform: scale(1.02);
            transition: transform 0.2s ease;
        }
        
        .form-control.has-value ~ label {
            color: var(--primary-color);
            transform: scale(0.85) translateY(-0.5rem) translateX(0.15rem);
        }
        
        .login-card {
            animation: slideInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    `;
    document.head.appendChild(style);

});