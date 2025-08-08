// Profile Page JavaScript
document.addEventListener('DOMContentLoaded', function() {
    console.log('Profile page loaded');
    initializeTabs();
    initializeFormValidation();
    initializeAvatarUpload();
    initializePasswordStrength();
    initializeAutoHideAlerts();
    
    // Ensure first tab is active by default
    const firstTab = document.querySelector('.side-menu li.active a');
    if (firstTab) {
        const targetTab = firstTab.getAttribute('data-tab');
        const targetContent = document.getElementById(targetTab);
        if (targetContent) {
            targetContent.classList.add('active');
        }
    }
});

// Tab Navigation
function initializeTabs() {
    const tabLinks = document.querySelectorAll('[data-tab]');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetTab = this.getAttribute('data-tab');
            
            // Remove active class from all tabs and links
            tabLinks.forEach(l => l.parentElement.classList.remove('active'));
            tabContents.forEach(content => content.classList.remove('active'));
            
            // Add active class to clicked link and corresponding content
            this.parentElement.classList.add('active');
            document.getElementById(targetTab).classList.add('active');
            
            // Update URL hash without scrolling
            history.pushState(null, null, '#' + targetTab);
        });
    });
    
    // Handle initial hash
    const hash = window.location.hash.substring(1);
    if (hash) {
        const targetLink = document.querySelector(`[data-tab="${hash}"]`);
        if (targetLink) {
            targetLink.click();
        }
    }
}

// Form Validation
function initializeFormValidation() {
    const profileForm = document.getElementById('profileForm');
    const securityForm = document.getElementById('securityForm');
    
    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            if (!validateProfileForm()) {
                e.preventDefault();
            } else {
                showLoading('updateBtn');
            }
        });
        
        // Real-time validation
        const inputs = profileForm.querySelectorAll('input[required], select[required]');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            input.addEventListener('input', function() {
                clearError(this);
            });
        });
    }
    
    if (securityForm) {
        securityForm.addEventListener('submit', function(e) {
            if (!validateSecurityForm()) {
                e.preventDefault();
            } else {
                showLoading(this.querySelector('button[type="submit"]'));
            }
        });
        
        // Real-time validation for security form
        const securityInputs = securityForm.querySelectorAll('input[required]');
        securityInputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            input.addEventListener('input', function() {
                clearError(this);
                if (this.id === 'new_password') {
                    checkPasswordStrength(this.value);
                }
                if (this.id === 'confirm_new_password') {
                    validatePasswordMatch();
                }
            });
        });
    }
}

function validateProfileForm() {
    let isValid = true;
    const requiredFields = ['name', 'email'];
    
    requiredFields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        if (field && !validateField(field)) {
            isValid = false;
        }
    });
    
    return isValid;
}

function validateSecurityForm() {
    let isValid = true;
    const requiredFields = ['current_password', 'new_password', 'confirm_new_password'];
    
    requiredFields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        if (field && !validateField(field)) {
            isValid = false;
        }
    });
    
    return isValid;
}

function validateField(field) {
    const value = field.value.trim();
    const fieldId = field.id;
    let isValid = true;
    
    // Clear previous errors
    clearError(field);
    
    switch(fieldId) {
        case 'name':
            if (!value) {
                showError(fieldId, 'الاسم الكامل مطلوب');
                isValid = false;
            } else if (value.length < 2) {
                showError(fieldId, 'الاسم يجب أن يكون أكثر من حرفين');
                isValid = false;
            } else if (value.length > 100) {
                showError(fieldId, 'الاسم طويل جداً');
                isValid = false;
            }
            break;
            
        case 'email':
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!value) {
                showError(fieldId, 'البريد الإلكتروني مطلوب');
                isValid = false;
            } else if (!emailRegex.test(value)) {
                showError(fieldId, 'البريد الإلكتروني غير صحيح');
                isValid = false;
            }
            break;
            
        case 'phone':
            if (value) {
                const phoneRegex = /^(\+20|20|0)?(10|11|12|15)[0-9]{8}$/;
                if (!phoneRegex.test(value)) {
                    showError(fieldId, 'رقم الهاتف المصري غير صحيح');
                    isValid = false;
                }
            }
            break;
            
        case 'current_password':
        case 'new_password':
            if (!value) {
                showError(fieldId, 'كلمة المرور مطلوبة');
                isValid = false;
            } else if (fieldId === 'new_password' && value.length < 8) {
                showError(fieldId, 'كلمة المرور يجب أن تكون 8 أحرف على الأقل');
                isValid = false;
            } else if (fieldId === 'new_password' && !/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/.test(value)) {
                showError(fieldId, 'كلمة المرور يجب أن تحتوي على حرف كبير وصغير ورقم ورمز خاص');
                isValid = false;
            }
            break;
            
        case 'confirm_new_password':
            const newPassword = document.getElementById('new_password').value;
            if (!value) {
                showError(fieldId, 'تأكيد كلمة المرور مطلوب');
                isValid = false;
            } else if (value !== newPassword) {
                showError(fieldId, 'كلمات المرور غير متطابقة');
                isValid = false;
            }
            break;
    }
    
    return isValid;
}

function showError(fieldId, message) {
    const field = document.getElementById(fieldId);
    const errorElement = document.getElementById(fieldId + '-error');
    
    if (field) {
        field.classList.add('error');
    }
    
    if (errorElement) {
        errorElement.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + message;
        errorElement.style.display = 'flex';
    }
}

function clearError(field) {
    const fieldId = field.id;
    const errorElement = document.getElementById(fieldId + '-error');
    
    field.classList.remove('error');
    if (errorElement) {
        errorElement.innerHTML = '';
        errorElement.style.display = 'none';
    }
}

// Avatar Upload
function initializeAvatarUpload() {
    const avatarInput = document.getElementById('avatar');
    const avatarPreview = document.getElementById('avatarPreview');
    const currentAvatar = document.getElementById('currentAvatar');
    
    if (avatarInput) {
        avatarInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validate file type
                const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    showAlert('نوع الملف غير مدعوم. يرجى اختيار صورة JPG أو PNG أو GIF', 'error');
                    return;
                }
                
                // Validate file size (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    showAlert('حجم الملف كبير جداً. الحد الأقصى 2MB', 'error');
                    return;
                }
                
                // Preview image
                const reader = new FileReader();
                reader.onload = function(e) {
                    if (avatarPreview) {
                        avatarPreview.src = e.target.result;
                    }
                    if (currentAvatar) {
                        currentAvatar.src = e.target.result;
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }
}

// Password Strength
function initializePasswordStrength() {
    const passwordInput = document.getElementById('new_password');
    const confirmPasswordInput = document.getElementById('confirm_new_password');
    
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            checkPasswordStrength(this.value);
        });
    }
    
    if (confirmPasswordInput) {
        confirmPasswordInput.addEventListener('input', validatePasswordMatch);
    }
}

function checkPasswordStrength(password) {
    const strengthElement = document.getElementById('password-strength');
    if (!strengthElement) return;
    
    let strength = 0;
    let strengthText = '';
    let strengthClass = '';
    
    if (password.length >= 8) strength++;
    if (/[a-z]/.test(password)) strength++;
    if (/[A-Z]/.test(password)) strength++;
    if (/\d/.test(password)) strength++;
    if (/[@$!%*?&]/.test(password)) strength++;
    
    switch(strength) {
        case 0:
        case 1:
            strengthText = 'ضعيفة جداً';
            strengthClass = 'very-weak';
            break;
        case 2:
            strengthText = 'ضعيفة';
            strengthClass = 'weak';
            break;
        case 3:
            strengthText = 'متوسطة';
            strengthClass = 'medium';
            break;
        case 4:
            strengthText = 'قوية';
            strengthClass = 'strong';
            break;
        case 5:
            strengthText = 'قوية جداً';
            strengthClass = 'very-strong';
            break;
    }
    
    strengthElement.innerHTML = `
        <div class="strength-bar">
            <div class="strength-fill ${strengthClass}" style="width: ${(strength/5)*100}%"></div>
        </div>
        <span class="strength-text ${strengthClass}">قوة كلمة المرور: ${strengthText}</span>
    `;
}

function validatePasswordMatch() {
    const password = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('confirm_new_password').value;
    
    if (confirmPassword && password !== confirmPassword) {
        showError('confirm_new_password', 'كلمات المرور غير متطابقة');
    } else if (confirmPassword && password === confirmPassword) {
        clearError(document.getElementById('confirm_new_password'));
    }
}

// Password Toggle
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const eyeIcon = document.getElementById(fieldId + '-eye');
    
    if (field.type === 'password') {
        field.type = 'text';
        eyeIcon.classList.remove('fa-eye');
        eyeIcon.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        eyeIcon.classList.remove('fa-eye-slash');
        eyeIcon.classList.add('fa-eye');
    }
}

// Loading States
function showLoading(buttonId) {
    const btn = typeof buttonId === 'string' ? document.getElementById(buttonId) : buttonId;
    if (btn) {
        btn.classList.add('loading');
        btn.disabled = true;
    }
}

function hideLoading(buttonId) {
    const btn = typeof buttonId === 'string' ? document.getElementById(buttonId) : buttonId;
    if (btn) {
        btn.classList.remove('loading');
        btn.disabled = false;
    }
}

// Alert System
function showAlert(message, type = 'info') {
    const alertContainer = document.getElementById('alert-container');
    if (!alertContainer) return;
    
    const alertElement = document.createElement('div');
    alertElement.className = `alert alert-${type}`;
    
    const icon = type === 'success' ? 'check-circle' : 
                 type === 'error' ? 'exclamation-circle' : 
                 'info-circle';
    
    alertElement.innerHTML = `
        <i class="fas fa-${icon}"></i>
        ${message}
    `;
    
    alertContainer.appendChild(alertElement);
    
    // Auto-hide after 5 seconds
    setTimeout(() => {
        alertElement.style.opacity = '0';
        setTimeout(() => {
            alertElement.remove();
        }, 300);
    }, 5000);
}

// Auto-hide alerts
function initializeAutoHideAlerts() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000);
    });
}

// Phone number formatting for Egyptian numbers
document.getElementById('phone')?.addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    
    if (value.startsWith('20')) {
        value = '+' + value;
    } else if (value.startsWith('10') || value.startsWith('11') || value.startsWith('12') || value.startsWith('15')) {
        if (value.length === 10) {
            value = '+20' + value;
        }
    } else if (value.startsWith('010') || value.startsWith('011') || value.startsWith('012') || value.startsWith('015')) {
        value = '+20' + value.substring(1);
    }
    
    e.target.value = value;
});

// Smooth scrolling for anchor links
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

// Handle form reset
document.addEventListener('reset', function(e) {
    const form = e.target;
    setTimeout(() => {
        // Clear all error states
        form.querySelectorAll('.error').forEach(field => {
            field.classList.remove('error');
        });
        form.querySelectorAll('.error-message').forEach(error => {
            error.style.display = 'none';
            error.innerHTML = '';
        });
        
        // Reset password strength indicator
        const strengthElement = document.getElementById('password-strength');
        if (strengthElement) {
            strengthElement.innerHTML = '';
        }
    }, 10);
});

// Keyboard navigation for tabs
document.addEventListener('keydown', function(e) {
    if (e.key === 'Tab' && e.ctrlKey) {
        e.preventDefault();
        const activeTab = document.querySelector('.side-menu li.active');
        const allTabs = document.querySelectorAll('.side-menu li:not(.divider)');
        const currentIndex = Array.from(allTabs).indexOf(activeTab);
        
        let nextIndex;
        if (e.shiftKey) {
            nextIndex = currentIndex > 0 ? currentIndex - 1 : allTabs.length - 1;
        } else {
            nextIndex = currentIndex < allTabs.length - 1 ? currentIndex + 1 : 0;
        }
        
        const nextTab = allTabs[nextIndex];
        const nextLink = nextTab.querySelector('a[data-tab]');
        if (nextLink) {
            nextLink.click();
        }
    }
});

// Handle window resize
window.addEventListener('resize', function() {
    // Adjust layout for mobile
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');
    
    if (window.innerWidth <= 1024) {
        sidebar.style.position = 'relative';
        sidebar.style.width = '100%';
        sidebar.style.height = 'auto';
        mainContent.style.marginRight = '0';
    } else {
        sidebar.style.position = 'fixed';
        sidebar.style.width = '320px';
        sidebar.style.height = '100vh';
        mainContent.style.marginRight = '320px';
    }
});

// Initialize on load
window.addEventListener('load', function() {
    // Trigger resize handler
    window.dispatchEvent(new Event('resize'));
    
    // Focus first input in active form
    const activeTab = document.querySelector('.tab-content.active');
    if (activeTab) {
        const firstInput = activeTab.querySelector('input:not([type="hidden"]):not([type="file"])');
        if (firstInput) {
            firstInput.focus();
        }
    }
});