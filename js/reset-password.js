/**
 * نظام إعادة تعيين كلمة المرور - JavaScript
 * يوفر التحقق الفوري من كلمة المرور والتفاعل مع النموذج
 */

class PasswordReset {
    constructor() {
        this.passwordInput = document.getElementById('password');
        this.confirmPasswordInput = document.getElementById('confirm_password');
        this.submitBtn = document.getElementById('submit-btn');
        this.passwordStrength = document.getElementById('password-strength');
        this.passwordMatch = document.getElementById('password-match');
        
        this.initializeEventListeners();
        this.checkFormValidity();
    }

    /**
     * تهيئة مستمعي الأحداث
     */
    initializeEventListeners() {
        // التحقق من كلمة المرور أثناء الكتابة
        if (this.passwordInput) {
            this.passwordInput.addEventListener('input', (e) => {
                this.checkPasswordStrength(e.target.value);
                this.checkPasswordMatch();
                this.checkFormValidity();
            });

            this.passwordInput.addEventListener('paste', () => {
                setTimeout(() => {
                    this.checkPasswordStrength(this.passwordInput.value);
                    this.checkPasswordMatch();
                    this.checkFormValidity();
                }, 100);
            });
        }

        // التحقق من تطابق كلمة المرور
        if (this.confirmPasswordInput) {
            this.confirmPasswordInput.addEventListener('input', () => {
                this.checkPasswordMatch();
                this.checkFormValidity();
            });

            this.confirmPasswordInput.addEventListener('paste', () => {
                setTimeout(() => {
                    this.checkPasswordMatch();
                    this.checkFormValidity();
                }, 100);
            });
        }

        // منع إرسال النموذج إذا كانت البيانات غير صالحة
        const form = document.querySelector('.reset-form');
        if (form) {
            form.addEventListener('submit', (e) => {
                if (!this.validateForm()) {
                    e.preventDefault();
                    return false;
                }
                
                // إضافة حالة التحميل للزر
                this.setSubmitButtonLoading(true);
            });
        }

        // التحقق من النموذج عند تحميل الصفحة
        document.addEventListener('DOMContentLoaded', () => {
            this.checkFormValidity();
        });
    }

    /**
     * فحص قوة كلمة المرور
     */
    checkPasswordStrength(password) {
        if (!this.passwordStrength) return;

        const strength = this.calculatePasswordStrength(password);
        
        // إزالة الفئات السابقة
        this.passwordStrength.className = 'password-strength';
        
        if (password.length > 0) {
            this.passwordStrength.classList.add(strength.level);
            
            // إضافة نص التوضيح
            const strengthTexts = {
                'weak': 'ضعيفة',
                'fair': 'متوسطة',
                'good': 'جيدة',
                'strong': 'قوية جداً'
            };
            
            this.passwordStrength.setAttribute('title', `قوة كلمة المرور: ${strengthTexts[strength.level]}`);
        }
    }

    /**
     * حساب قوة كلمة المرور
     */
    calculatePasswordStrength(password) {
        let score = 0;
        const checks = {
            length: password.length >= 8,
            lowercase: /[a-z]/.test(password),
            uppercase: /[A-Z]/.test(password),
            numbers: /\d/.test(password),
            special: /[@$!%*?&]/.test(password),
            longLength: password.length >= 12
        };

        // حساب النقاط
        Object.values(checks).forEach(check => {
            if (check) score++;
        });

        // تحديد المستوى
        if (score <= 2) return { level: 'weak', score };
        if (score <= 3) return { level: 'fair', score };
        if (score <= 4) return { level: 'good', score };
        return { level: 'strong', score };
    }

    /**
     * فحص تطابق كلمة المرور
     */
    checkPasswordMatch() {
        if (!this.passwordMatch || !this.passwordInput || !this.confirmPasswordInput) return;

        const password = this.passwordInput.value;
        const confirmPassword = this.confirmPasswordInput.value;

        // مسح المحتوى السابق
        this.passwordMatch.textContent = '';
        this.passwordMatch.className = 'password-match';

        if (confirmPassword.length > 0) {
            if (password === confirmPassword) {
                this.passwordMatch.textContent = '✓ كلمات المرور متطابقة';
                this.passwordMatch.classList.add('match');
            } else {
                this.passwordMatch.textContent = '✗ كلمات المرور غير متطابقة';
                this.passwordMatch.classList.add('no-match');
            }
        }
    }

    /**
     * التحقق من صحة النموذج وتفعيل/تعطيل زر الإرسال
     */
    checkFormValidity() {
        if (!this.submitBtn || !this.passwordInput || !this.confirmPasswordInput) return;

        const password = this.passwordInput.value;
        const confirmPassword = this.confirmPasswordInput.value;
        const strength = this.calculatePasswordStrength(password);
        
        const isValid = 
            password.length >= 8 &&
            password === confirmPassword &&
            strength.score >= 3 && // على الأقل متوسطة
            /[a-z]/.test(password) &&
            /[A-Z]/.test(password) &&
            /\d/.test(password) &&
            /[@$!%*?&]/.test(password);

        this.submitBtn.disabled = !isValid;
    }

    /**
     * التحقق النهائي من النموذج قبل الإرسال
     */
    validateForm() {
        const password = this.passwordInput?.value || '';
        const confirmPassword = this.confirmPasswordInput?.value || '';

        // التحقق من طول كلمة المرور
        if (password.length < 8) {
            this.showError('كلمة المرور يجب أن تكون 8 أحرف على الأقل');
            return false;
        }

        // التحقق من تعقيد كلمة المرور
        if (!this.isPasswordComplex(password)) {
            this.showError('كلمة المرور يجب أن تحتوي على حرف كبير وصغير ورقم ورمز خاص');
            return false;
        }

        // التحقق من تطابق كلمات المرور
        if (password !== confirmPassword) {
            this.showError('كلمات المرور غير متطابقة');
            return false;
        }

        return true;
    }

    /**
     * التحقق من تعقيد كلمة المرور
     */
    isPasswordComplex(password) {
        return /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/.test(password);
    }

    /**
     * عرض رسالة خطأ
     */
    showError(message) {
        // إنشاء أو تحديث عنصر التنبيه
        let alertElement = document.querySelector('.alert-error');
        
        if (!alertElement) {
            alertElement = document.createElement('div');
            alertElement.className = 'alert alert-error';
            alertElement.setAttribute('role', 'alert');
            alertElement.innerHTML = `
                <div class="alert-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <triangle points="7.86 2 16.14 2 22 13.86 22 22.14 16.14 22 7.86 22 2 16.14 2 7.86"></triangle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                </div>
                <span></span>
            `;
            
            const form = document.querySelector('.reset-form');
            if (form) {
                form.insertBefore(alertElement, form.firstChild);
            }
        }

        const messageElement = alertElement.querySelector('span');
        if (messageElement) {
            messageElement.textContent = message;
        }

        // إزالة التنبيه بعد 5 ثواني
        setTimeout(() => {
            if (alertElement.parentNode) {
                alertElement.remove();
            }
        }, 5000);
    }

    /**
     * تعيين حالة التحميل للزر
     */
    setSubmitButtonLoading(isLoading) {
        if (!this.submitBtn) return;

        if (isLoading) {
            this.submitBtn.disabled = true;
            this.submitBtn.innerHTML = `
                <svg class="btn-icon animate-spin" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 12a9 9 0 11-6.219-8.56"/>
                </svg>
                <span>جاري المعالجة...</span>
            `;
        }
    }
}

/**
 * تبديل رؤية كلمة المرور
 */
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const button = input?.nextElementSibling;
    const icon = button?.querySelector('.eye-icon');

    if (!input || !icon) return;

    const isPassword = input.type === 'password';
    
    input.type = isPassword ? 'text' : 'password';
    
    // تحديث الأيقونة
    if (isPassword) {
        // أيقونة العين المغلقة
        icon.innerHTML = `
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
            <circle cx="12" cy="12" r="3"></circle>
            <path d="M21 4L4 21"></path>
        `;
    } else {
        // أيقونة العين المفتوحة
        icon.innerHTML = `
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
            <circle cx="12" cy="12" r="3"></circle>
        `;
    }

    // التركيز على الحقل
    input.focus();
}

/**
 * إضافة الأنماط المطلوبة لحركة التحميل
 */
const style = document.createElement('style');
style.textContent = `
    .animate-spin {
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(360deg);
        }
    }
`;
document.head.appendChild(style);

// تهيئة النظام عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', () => {
    new PasswordReset();
});