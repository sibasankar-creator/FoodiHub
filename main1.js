/**
 * FoodiHub Validation Module
 * Comprehensive client-side validation for the Food Delivery project
 */

// ================= CONSTANTS =================
const VALIDATION_RULES = {
    // Username rules
    username: {
        minLength: 3,
        maxLength: 20,
        pattern: /^[a-zA-Z0-9_]+$/,
        message: {
            required: "Username is required",
            minLength: "Username must be at least 3 characters",
            maxLength: "Username must not exceed 20 characters",
            pattern: "Username can only contain letters, numbers and underscores"
        }
    },
    
    // Password rules
    password: {
        minLength: 6,
        maxLength: 50,
        requireUppercase: false,
        requireNumber: false,
        requireSpecial: false,
        message: {
            required: "Password is required",
            minLength: "Password must be at least 6 characters",
            maxLength: "Password must not exceed 50 characters"
        }
    },
    
    // Email rules
    email: {
        pattern: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
        message: {
            required: "Email is required",
            invalid: "Please enter a valid email address"
        }
    },
    
    // Mobile rules
    mobile: {
        pattern: /^[6-9][0-9]{9}$/,
        exactLength: 10,
        message: {
            required: "Mobile number is required",
            invalid: "Please enter a valid 10-digit mobile number",
            invalidStart: "Mobile number must start with 6, 7, 8, or 9"
        }
    },
    
    // Name rules
    name: {
        minLength: 2,
        maxLength: 50,
        pattern: /^[a-zA-Z\s]+$/,
        message: {
            required: "Name is required",
            minLength: "Name must be at least 2 characters",
            maxLength: "Name must not exceed 50 characters",
            pattern: "Name can only contain letters and spaces"
        }
    },
    
    // Pincode rules
    pincode: {
        pattern: /^[1-9][0-9]{5}$/,
        exactLength: 6,
        message: {
            required: "Pincode is required",
            invalid: "Please enter a valid 6-digit pincode"
        }
    },
    
    // Address rules
    address: {
        minLength: 10,
        maxLength: 200,
        message: {
            required: "Address is required",
            minLength: "Address must be at least 10 characters",
            maxLength: "Address must not exceed 200 characters"
        }
    }
};

// ================= UTILITY FUNCTIONS =================

/**
 * Show error message
 */
function showError(elementId, message) {
    const element = document.getElementById(elementId);
    if (element) {
        // Create or update error message
        let errorDiv = element.parentElement.querySelector('.error-message');
        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'error-message';
            errorDiv.style.color = '#e03131';
            errorDiv.style.fontSize = '0.85rem';
            errorDiv.style.marginTop = '5px';
            element.parentElement.appendChild(errorDiv);
        }
        errorDiv.textContent = message;
        element.style.borderColor = '#e03131';
    }
}

/**
 * Clear error message
 */
function clearError(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        const errorDiv = element.parentElement.querySelector('.error-message');
        if (errorDiv) {
            errorDiv.remove();
        }
        element.style.borderColor = '#eee';
    }
}

/**
 * Show input error (for input groups)
 */
function showInputError(inputGroup, message) {
    let errorDiv = inputGroup.querySelector('.error-message');
    if (!errorDiv) {
        errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.style.color = '#e03131';
        errorDiv.style.fontSize = '0.85rem';
        errorDiv.style.marginTop = '5px';
        inputGroup.appendChild(errorDiv);
    }
    errorDiv.textContent = message;
    inputGroup.querySelector('input, textarea').style.borderColor = '#e03131';
}

/**
 * Clear input error
 */
function clearInputError(inputGroup) {
    const errorDiv = inputGroup.querySelector('.error-message');
    if (errorDiv) {
        errorDiv.remove();
    }
    const input = inputGroup.querySelector('input, textarea');
    if (input) {
        input.style.borderColor = '#eee';
    }
}

// ================= VALIDATION FUNCTIONS =================

/**
 * Validate username
 */
function validateUsername(username) {
    const rules = VALIDATION_RULES.username;
    
    if (!username || username.trim() === '') {
        return { valid: false, message: rules.message.required };
    }
    
    if (username.length < rules.minLength) {
        return { valid: false, message: rules.message.minLength };
    }
    
    if (username.length > rules.maxLength) {
        return { valid: false, message: rules.message.maxLength };
    }
    
    if (!rules.pattern.test(username)) {
        return { valid: false, message: rules.message.pattern };
    }
    
    return { valid: true, message: '' };
}

/**
 * Validate password
 */
function validatePassword(password) {
    const rules = VALIDATION_RULES.password;
    
    if (!password || password === '') {
        return { valid: false, message: rules.message.required };
    }
    
    if (password.length < rules.minLength) {
        return { valid: false, message: rules.message.minLength };
    }
    
    if (password.length > rules.maxLength) {
        return { valid: false, message: rules.message.maxLength };
    }
    
    return { valid: true, message: '' };
}

/**
 * Validate email
 */
function validateEmail(email) {
    const rules = VALIDATION_RULES.email;
    
    if (!email || email.trim() === '') {
        return { valid: false, message: rules.message.required };
    }
    
    if (!rules.pattern.test(email)) {
        return { valid: false, message: rules.message.invalid };
    }
    
    return { valid: true, message: '' };
}

/**
 * Validate mobile number
 */
function validateMobile(mobile) {
    const rules = VALIDATION_RULES.mobile;
    
    if (!mobile || mobile.trim() === '') {
        return { valid: false, message: rules.message.required };
    }
    
    // Remove any non-digit characters
    const cleanedMobile = mobile.replace(/\D/g, '');
    
    if (cleanedMobile.length !== rules.exactLength) {
        return { valid: false, message: rules.message.invalid };
    }
    
    if (!rules.pattern.test(cleanedMobile)) {
        return { valid: false, message: rules.message.invalidStart };
    }
    
    return { valid: true, message: '' };
}

/**
 * Validate name
 */
function validateName(name) {
    const rules = VALIDATION_RULES.name;
    
    if (!name || name.trim() === '') {
        return { valid: false, message: rules.message.required };
    }
    
    if (name.length < rules.minLength) {
        return { valid: false, message: rules.message.minLength };
    }
    
    if (name.length > rules.maxLength) {
        return { valid: false, message: rules.message.maxLength };
    }
    
    if (!rules.pattern.test(name)) {
        return { valid: false, message: rules.message.pattern };
    }
    
    return { valid: true, message: '' };
}

/**
 * Validate pincode
 */
function validatePincode(pincode) {
    const rules = VALIDATION_RULES.pincode;
    
    if (!pincode || pincode.trim() === '') {
        return { valid: false, message: rules.message.required };
    }
    
    // Remove any non-digit characters
    const cleanedPincode = pincode.replace(/\D/g, '');
    
    if (cleanedPincode.length !== rules.exactLength) {
        return { valid: false, message: rules.message.invalid };
    }
    
    if (!rules.pattern.test(cleanedPincode)) {
        return { valid: false, message: rules.message.invalid };
    }
    
    return { valid: true, message: '' };
}

/**
 * Validate address
 */
function validateAddress(address) {
    const rules = VALIDATION_RULES.address;
    
    if (!address || address.trim() === '') {
        return { valid: false, message: rules.message.required };
    }
    
    if (address.length < rules.minLength) {
        return { valid: false, message: rules.message.minLength };
    }
    
    if (address.length > rules.maxLength) {
        return { valid: false, message: rules.message.maxLength };
    }
    
    return { valid: true, message: '' };
}

/**
 * Validate password match
 */
function validatePasswordMatch(password, confirmPassword) {
    if (!confirmPassword || confirmPassword === '') {
        return { valid: false, message: "Please confirm your password" };
    }
    
    if (password !== confirmPassword) {
        return { valid: false, message: "Passwords do not match" };
    }
    
    return { valid: true, message: '' };
}

// ================= FORM VALIDATORS =================

/**
 * Validate login form
 */
function validateLoginForm(form) {
    const user = form.user?.value?.trim() || '';
    const password = form.password?.value || '';
    let isValid = true;
    
    // Clear previous errors
    clearError('user');
    clearError('password');
    
    if (!user) {
        showError('user', "Username or email is required");
        isValid = false;
    }
    
    if (!password) {
        showError('password', "Password is required");
        isValid = false;
    }
    
    return isValid;
}

/**
 * Validate registration form
 */
function validateRegisterForm(form) {
    const name = form.name?.value?.trim() || '';
    const email = form.email?.value?.trim() || '';
    const username = form.username?.value?.trim() || '';
    const mobile = form.mobile?.value?.trim() || '';
    const password = form.password?.value || '';
    const confirmPassword = form.confirm_password?.value || '';
    const address = form.address?.value?.trim() || '';
    const pincode = form.pincode?.value?.trim() || '';
    let isValid = true;
    
    // Clear all previous errors
    const fields = ['name', 'email', 'username', 'mobile', 'password', 'confirm_password', 'address', 'pincode'];
    fields.forEach(field => clearError(field));
    
    // Validate name
    const nameResult = validateName(name);
    if (!nameResult.valid) {
        showError('name', nameResult.message);
        isValid = false;
    }
    
    // Validate email
    const emailResult = validateEmail(email);
    if (!emailResult.valid) {
        showError('email', emailResult.message);
        isValid = false;
    }
    
    // Validate username
    const usernameResult = validateUsername(username);
    if (!usernameResult.valid) {
        showError('username', usernameResult.message);
        isValid = false;
    }
    
    // Validate mobile
    const mobileResult = validateMobile(mobile);
    if (!mobileResult.valid) {
        showError('mobile', mobileResult.message);
        isValid = false;
    }
    
    // Validate password
    const passwordResult = validatePassword(password);
    if (!passwordResult.valid) {
        showError('password', passwordResult.message);
        isValid = false;
    }
    
    // Validate password match
    const matchResult = validatePasswordMatch(password, confirmPassword);
    if (!matchResult.valid) {
        showError('confirm_password', matchResult.message);
        isValid = false;
    }
    
    // Validate address
    const addressResult = validateAddress(address);
    if (!addressResult.valid) {
        showError('address', addressResult.message);
        isValid = false;
    }
    
    // Validate pincode
    const pincodeResult = validatePincode(pincode);
    if (!pincodeResult.valid) {
        showError('pincode', pincodeResult.message);
        isValid = false;
    }
    
    return isValid;
}

/**
 * Validate checkout form
 */
function validateCheckoutForm(form) {
    const name = form.name?.value?.trim() || '';
    const email = form.email?.value?.trim() || '';
    const phone = form.phone?.value?.trim() || '';
    const address = form.address?.value?.trim() || '';
    const payment = form.payment?.value || '';
    let isValid = true;
    
    // Clear previous errors
    clearError('name');
    clearError('email');
    clearError('phone');
    clearError('address');
    
    // Validate name
    const nameResult = validateName(name);
    if (!nameResult.valid) {
        showError('name', nameResult.message);
        isValid = false;
    }
    
    // Validate email
    const emailResult = validateEmail(email);
    if (!emailResult.valid) {
        showError('email', emailResult.message);
        isValid = false;
    }
    
    // Validate phone
    const phoneResult = validateMobile(phone);
    if (!phoneResult.valid) {
        showError('phone', phoneResult.message);
        isValid = false;
    }
    
    // Validate address
    const addressResult = validateAddress(address);
    if (!addressResult.valid) {
        showError('address', addressResult.message);
        isValid = false;
    }
    
    // Validate payment method
    if (!payment) {
        alert('Please select a payment method');
        isValid = false;
    }
    
    return isValid;
}

/**
 * Validate profile form
 */
function validateProfileForm(form) {
    const name = form.name?.value?.trim() || '';
    const email = form.email?.value?.trim() || '';
    const mobile = form.mobile?.value?.trim() || '';
    const address = form.address?.value?.trim() || '';
    const pincode = form.pincode?.value?.trim() || '';
    let isValid = true;
    
    // Clear previous errors
    clearError('name');
    clearError('email');
    clearError('mobile');
    clearError('address');
    clearError('pincode');
    
    // Validate name
    const nameResult = validateName(name);
    if (!nameResult.valid) {
        showError('name', nameResult.message);
        isValid = false;
    }
    
    // Validate email
    const emailResult = validateEmail(email);
    if (!emailResult.valid) {
        showError('email', emailResult.message);
        isValid = false;
    }
    
    // Validate mobile
    const mobileResult = validateMobile(mobile);
    if (!mobileResult.valid) {
        showError('mobile', mobileResult.message);
        isValid = false;
    }
    
    // Validate address
    const addressResult = validateAddress(address);
    if (!addressResult.valid) {
        showError('address', addressResult.message);
        isValid = false;
    }
    
    // Validate pincode
    const pincodeResult = validatePincode(pincode);
    if (!pincodeResult.valid) {
        showError('pincode', pincodeResult.message);
        isValid = false;
    }
    
    return isValid;
}

/**
 * Validate change password form
 */
function validateChangePasswordForm(form) {
    const currentPassword = form.current_password?.value || '';
    const newPassword = form.new_password?.value || '';
    const confirmPassword = form.confirm_password?.value || '';
    let isValid = true;
    
    // Clear previous errors
    clearError('current_password');
    clearError('new_password');
    clearError('confirm_password');
    
    // Validate current password
    if (!currentPassword) {
        showError('current_password', "Current password is required");
        isValid = false;
    }
    
    // Validate new password
    const passwordResult = validatePassword(newPassword);
    if (!passwordResult.valid) {
        showError('new_password', passwordResult.message);
        isValid = false;
    }
    
    // Validate password match
    const matchResult = validatePasswordMatch(newPassword, confirmPassword);
    if (!matchResult.valid) {
        showError('confirm_password', matchResult.message);
        isValid = false;
    }
    
    return isValid;
}

// ================= REAL-TIME VALIDATION =================

/**
 * Add real-time validation to input fields
 */
function addRealTimeValidation() {
    // Username validation on blur
    const usernameInput = document.getElementById('username');
    if (usernameInput) {
        usernameInput.addEventListener('blur', function() {
            const result = validateUsername(this.value);
            if (!result.valid) {
                showError('username', result.message);
            } else {
                clearError('username');
            }
        });
    }
    
    // Email validation on blur
    const emailInput = document.getElementById('email');
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            const result = validateEmail(this.value);
            if (!result.valid) {
                showError('email', result.message);
            } else {
                clearError('email');
            }
        });
    }
    
    // Mobile validation on blur
    const mobileInput = document.getElementById('mobile');
    if (mobileInput) {
        mobileInput.addEventListener('blur', function() {
            const result = validateMobile(this.value);
            if (!result.valid) {
                showError('mobile', result.message);
            } else {
                clearError('mobile');
            }
        });
        
        // Format mobile input
        mobileInput.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').slice(0, 10);
        });
    }
    
    // Name validation on blur
    const nameInput = document.getElementById('name');
    if (nameInput) {
        nameInput.addEventListener('blur', function() {
            const result = validateName(this.value);
            if (!result.valid) {
                showError('name', result.message);
            } else {
                clearError('name');
            }
        });
    }
    
    // Pincode validation on blur
    const pincodeInput = document.getElementById('pincode');
    if (pincodeInput) {
        pincodeInput.addEventListener('blur', function() {
            const result = validatePincode(this.value);
            if (!result.valid) {
                showError('pincode', result.message);
            } else {
                clearError('pincode');
            }
        });
        
        // Format pincode input
        pincodeInput.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').slice(0, 6);
        });
    }
    
    // Password validation on blur
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        passwordInput.addEventListener('blur', function() {
            const result = validatePassword(this.value);
            if (!result.valid) {
                showError('password', result.message);
            } else {
                clearError('password');
            }
        });
    }
    
    // Confirm password validation on blur
    const confirmPasswordInput = document.getElementById('confirm_password');
    const passwordInputForCompare = document.getElementById('password');
    if (confirmPasswordInput && passwordInputForCompare) {
        confirmPasswordInput.addEventListener('blur', function() {
            const result = validatePasswordMatch(passwordInputForCompare.value, this.value);
            if (!result.valid) {
                showError('confirm_password', result.message);
            } else {
                clearError('confirm_password');
            }
        });
    }
    
    // Phone validation on checkout
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('blur', function() {
            const result = validateMobile(this.value);
            if (!result.valid) {
                showError('phone', result.message);
            } else {
                clearError('phone');
            }
        });
        
        phoneInput.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').slice(0, 10);
        });
    }
}

// ================= PASSWORD STRENGTH =================

/**
 * Calculate password strength
 */
function getPasswordStrength(password) {
    let strength = 0;
    let feedback = [];
    
    if (password.length >= 6) {
        strength += 1;
    } else {
        feedback.push("At least 6 characters");
    }
    
    if (password.length >= 8) {
        strength += 1;
    }
    
    if (/[A-Z]/.test(password)) {
        strength += 1;
    } else {
        feedback.push("Add uppercase letter");
    }
    
    if (/[0-9]/.test(password)) {
        strength += 1;
    } else {
        feedback.push("Add number");
    }
    
    if (/[^A-Za-z0-9]/.test(password)) {
        strength += 1;
    } else {
        feedback.push("Add special character");
    }
    
    const labels = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong'];
    const label = labels[Math.min(strength, 4)];
    
    return {
        strength: strength,
        label: label,
        feedback: feedback
    };
}

/**
 * Update password strength indicator
 */
function updatePasswordStrength(passwordInputId, strengthIndicatorId) {
    const passwordInput = document.getElementById(passwordInputId);
    const strengthIndicator = document.getElementById(strengthIndicatorId);
    
    if (passwordInput && strengthIndicator) {
        passwordInput.addEventListener('input', function() {
            const result = getPasswordStrength(this.value);
            
            const colors = ['#e03131', '#f08c00', '#fab005', '#74b816', '#2f9e44'];
            const color = colors[Math.min(result.strength, 4)];
            
            strengthIndicator.innerHTML = `
                <div style="margin-top: 5px;">
                    <div style="height: 4px; background: #eee; border-radius: 2px;">
                        <div style="height: 100%; width: ${result.strength * 20}%; background: ${color}; border-radius: 2px; transition: 0.3s;"></div>
                    </div>
                    <div style="font-size: 0.75rem; color: ${color}; margin-top: 3px;">
                        Password strength: ${result.label}
                    </div>
                </div>
            `;
        });
    }
}

// ================= SANITIZATION =================

/**
 * Sanitize input to prevent XSS
 */
function sanitizeInput(input) {
    if (typeof input !== 'string') return '';
    
    return input
        .replace(/&/g, '&amp;')
        .replace(/</g, '<')
        .replace(/>/g, '>')
        .replace(/"/g, '"')
        .replace(/'/g, '&#x27;')
        .replace(/\//g, '&#x2F;');
}

/**
 * Validate file upload
 */
function validateFileUpload(fileInput, options = {}) {
    const maxSize = options.maxSize || 2 * 1024 * 1024; // 2MB default
    const allowedTypes = options.allowedTypes || ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    
    const file = fileInput.files[0];
    
    if (!file) {
        return { valid: false, message: "Please select a file" };
    }
    
    if (!allowedTypes.includes(file.type)) {
        return { valid: false, message: "Invalid file type. Allowed: JPEG, PNG, GIF, WebP" };
    }
    
    if (file.size > maxSize) {
        const maxSizeMB = (maxSize / (1024 * 1024)).toFixed(0);
        return { valid: false, message: `File size must be less than ${maxSizeMB}MB` };
    }
    
    return { valid: true, message: '' };
}

// ================= CART VALIDATION =================

/**
 * Validate cart item quantity
 */
function validateQuantity(quantity, max = 99) {
    const qty = parseInt(quantity);
    
    if (isNaN(qty) || qty < 1) {
        return { valid: false, message: "Quantity must be at least 1" };
    }
    
    if (qty > max) {
        return { valid: false, message: `Quantity cannot exceed ${max}` };
    }
    
    return { valid: true, message: '' };
}

// ================= INITIALIZATION =================

// Initialize on DOM ready
document.addEventListener('DOMContentLoaded', function() {
    addRealTimeValidation();
    
    // Add form submission handlers
    const loginForm = document.querySelector('form[action*="login"]');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            if (!validateLoginForm(this)) {
                e.preventDefault();
            }
        });
    }
    
    const registerForm = document.querySelector('form[method="POST"]');
    if (registerForm && registerForm.querySelector('input[name="register"]')) {
        registerForm.addEventListener('submit', function(e) {
            if (!validateRegisterForm(this)) {
                e.preventDefault();
            }
        });
    }
    
    const checkoutForm = document.querySelector('.checkout-left form');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            if (!validateCheckoutForm(this)) {
                e.preventDefault();
            }
        });
    }
});

// Export functions for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        VALIDATION_RULES,
        validateUsername,
        validatePassword,
        validateEmail,
        validateMobile,
        validateName,
        validatePincode,
        validateAddress,
        validatePasswordMatch,
        validateLoginForm,
        validateRegisterForm,
        validateCheckoutForm,
        validateProfileForm,
        validateChangePasswordForm,
        getPasswordStrength,
        sanitizeInput,
        validateFileUpload,
        validateQuantity,
        showError,
        clearError
    };
}
