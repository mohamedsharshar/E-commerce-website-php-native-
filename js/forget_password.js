/**
 * نظام استرجاع كلمة المرور - JavaScript
 * يوفر التحقق من صحة البريد الإلكتروني والتفاعل مع النموذج
 */

class ForgotPassword {
    constructor() {
        this.emailInput = document.getElementById('email');
        this.submitBtn = document.getElementById('submit-btn');
        this.form = document.querySelector('.forgot-form');
        
        this.initializeEventListeners();
        this.checkFormValidity();
    }

    /**
     * تهيئة مستمعي الأحداث
     */
    initializeEventListeners() {
        // التحقق من البريد الإلكتروني أثناء الكتابة
        if (this.emailInput) {
            this.emailInput.addEventListener('input', (e) => {
                this.validateEmail(e.target.value);
                this.checkFormValidity();
            });

            this.emailInput.addEventListener('blur', (e) => {
                this.validateEmail(e.target.value, true);
            });

            this.emailInput.addEventListener('paste', () => {
                setTimeout(() => {
                    this.validateEmail(this.emailInput.value);
                    this.checkFormValidity();
                }, 100);
            });
        }

        // منع إرسال النموذج إذا كانت البيانات غير صالحة
        if (this.form) {
            this.form.addEventListener('submit', (e) => {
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
     * التحقق من صحة البريد الإلكتروني
     */
    validateEmail(email, showError = false) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const isValid = emailRegex.test(email);
        
        if (this.emailInput) {
            // إزالة الفئات السابقة
            this.emailInput.classList.remove('valid', 'invalid');
            
            if (email.length > 0) {
                if (isValid) {
                    this.emailInput.classList.add('valid');
                    this.removeFieldError('email');
                } else if (showError) {
                    this.emailInput.classList.add('invalid');
                    this.showFieldError('email', 'يرجى إدخال بريد إلكتروني صحيح');
                }
            } else if (showError) {
                this.showFieldError('email', 'البريد الإلكتروني مطلوب');
            }
        }
        
        return isValid;
    }

    /**
     * التحقق من صحة النموذج وتفعيل/تعطيل زر الإرسال
     */
    checkFormValidity() {
        if (!this.submitBtn || !this.emailInput) return;

        const email = this.emailInput.value.trim();
        const isValid = this.validateEmail(email);

        this.submitBtn.disabled = !isValid || email.length === 0;
    }

    /**
     * التحقق النهائي من النموذج قبل الإرسال
     */
    validateForm() {
        const email = this.emailInput?.value.trim() || '';

        // التحقق من وجود البريد الإلكتروني
        if (email.length === 0) {
            this.showError('يرجى إدخال البريد الإلكتروني');
            this.emailInput?.focus();
            return false;
        }

        // التحقق من صحة البريد الإلكتروني
        if (!this.validateEmail(email)) {
            this.showError('يرجى إدخال بريد إلكتروني صحيح');
            this.emailInput?.focus();
            return false;
        }

        return true;
    }

    /**
     * عرض خطأ في حقل معين
     */
    showFieldError(fieldName, message) {
        const field = document.getElementById(fieldName);
        if (!field) return;

        // إزالة الخطأ السابق
        this.removeFieldError(fieldName);

        // إنشاء عنصر الخطأ
        const errorElement = document.createElement('div');
        errorElement.className = 'field-error';
        errorElement.id = `${fieldName}-error`;
        errorElement.textContent = message;

        // إدراج الخطأ بعد الحقل
        const container = field.closest('.form-group');
        if (container) {
            container.appendChild(errorElement);
        }

        // إضافة فئة الخطأ للحقل
        field.classList.add('error');
    }

    /**
     * إزالة خطأ من حقل معين
     */
    removeFieldError(fieldName) {
        const field = document.getElementById(fieldName);
        const errorElement = document.getElementById(`${fieldName}-error`);
        
        if (field) {
            field.classList.remove('error');
        }
        
        if (errorElement) {
            errorElement.remove();
        }
    }

    /**
     * عرض رسالة خطأ عامة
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
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="15" y1="9" x2="9" y2="15"></line>
                        <line x1="9" y1="9" x2="15" y2="15"></line>
                    </svg>
                </div>
                <span></span>
            `;
            
            const form = document.querySelector('.forgot-form');
            if (form) {
                form.insertBefore(alertElement, form.firstChild);
            }
        }

        const messageElement = alertElement.querySelector('span');
        if (messageElement) {
            messageElement.textContent = message;
        }

        // التمرير إلى التنبيه
        alertElement.scrollIntoView({ behavior: 'smooth', block: 'center' });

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
                <span>جاري الإرسال...</span>
            `;
        }
    }
}

/**
 * تبديل الوضع المظلم
 */
function toggleDarkMode() {
    document.body.classList.toggle('dark-mode');
    
    // حفظ التفضيل في التخزين المحلي
    const isDarkMode = document.body.classList.contains('dark-mode');
    localStorage.setItem('darkMode', isDarkMode);
}

/**
 * تحميل تفضيل الوضع المظلم
 */
function loadDarkModePreference() {
    const isDarkMode = localStorage.getItem('darkMode') === 'true';
    if (isDarkMode) {
        document.body.classList.add('dark-mode');
    }
}

/**
 * إضافة الأنماط المطلوبة للحركات والتأثيرات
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
    
    .form-control.valid {
        border-color: var(--success-color);
        box-shadow: 0 0 0 3px rgba(56, 161, 105, 0.1);
    }
    
    .form-control.invalid,
    .form-control.error {
        border-color: var(--danger-color);
        box-shadow: 0 0 0 3px rgba(229, 62, 62, 0.1);
    }
    
    .field-error {
        color: var(--danger-color);
        font-size: 0.875rem;
        margin-top: 0.25rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
        animation: slideInDown 0.3s ease;
    }
    
    .field-error::before {
        content: "⚠";
        font-size: 0.75rem;
    }
    
    /* تحسينات إضافية للتفاعل */
    .input-container:hover .input-icon {
        color: var(--primary-color);
        transform: translateY(-50%) scale(1.1);
    }
    
    .form-control:focus + .input-icon {
        color: var(--primary-color);
    }
    
    /* تأثيرات الزر */
    .forgot-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }
    
    .forgot-btn:hover::before {
        left: 100%;
    }
`;
document.head.appendChild(style);

// تهيئة النظام عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', () => {
    loadDarkModePreference();
    new ForgotPassword();
});

// إضافة مستمع لتغيير حجم النافذة لتحسين التجاوب
window.addEventListener('resize', () => {
    // إعادة حساب الارتفاعات إذا لزم الأمر
    const vh = window.innerHeight * 0.01;
    document.documentElement.style.setProperty('--vh', `${vh}px`);
});

// تشغيل عند التحميل الأولي
window.addEventListener('load', () => {
    const vh = window.innerHeight * 0.01;
    document.documentElement.style.setProperty('--vh', `${vh}px`);
});