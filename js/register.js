// Registration Form JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registerForm');
    const submitBtn = document.getElementById('registerBtn');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');
    
    // Form validation
    form.addEventListener('submit', function(e) {
        if (!validateForm()) {
            e.preventDefault();
        } else {
            showLoading();
        }
    });
    
    // Real-time validation
    const inputs = form.querySelectorAll('input[required]');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            clearError(this);
            if (this.id === 'password') {
                checkPasswordStrength(this.value);
            }
            if (this.id === 'confirm_password') {
                validatePasswordMatch();
            }
        });
    });
    
    // Password strength checker
    passwordInput.addEventListener('input', function() {
        checkPasswordStrength(this.value);
    });
    
    // Confirm password validation
    confirmPasswordInput.addEventListener('input', validatePasswordMatch);
});

function validateForm() {
    let isValid = true;
    const requiredFields = ['name', 'email', 'password', 'confirm_password'];
    
    requiredFields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        if (!validateField(field)) {
            isValid = false;
        }
    });
    
    // Check terms agreement
    const termsCheckbox = document.getElementById('terms');
    if (!termsCheckbox.checked) {
        showError('terms', 'يجب الموافقة على الشروط والأحكام');
        isValid = false;
    }
    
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
            
        case 'password':
            if (!value) {
                showError(fieldId, 'كلمة المرور مطلوبة');
                isValid = false;
            } else if (value.length < 8) {
                showError(fieldId, 'كلمة المرور يجب أن تكون 8 أحرف على الأقل');
                isValid = false;
            } else if (!/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/.test(value)) {
                showError(fieldId, 'كلمة المرور يجب أن تحتوي على حرف كبير وصغير ورقم ورمز خاص');
                isValid = false;
            }
            break;
            
        case 'confirm_password':
            const password = document.getElementById('password').value;
            if (!value) {
                showError(fieldId, 'تأكيد كلمة المرور مطلوب');
                isValid = false;
            } else if (value !== password) {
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
    
    field.classList.add('error');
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
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    if (confirmPassword && password !== confirmPassword) {
        showError('confirm_password', 'كلمات المرور غير متطابقة');
    } else if (confirmPassword && password === confirmPassword) {
        clearError(document.getElementById('confirm_password'));
    }
}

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

function showLoading() {
    const btn = document.getElementById('registerBtn');
    btn.classList.add('loading');
    btn.disabled = true;
}

function hideLoading() {
    const btn = document.getElementById('registerBtn');
    btn.classList.remove('loading');
    btn.disabled = false;
}

function socialLogin(provider) {
    // Implement social login logic here
    console.log('Social login with:', provider);
    // You would redirect to OAuth provider or open popup
}

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000);
    });
});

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