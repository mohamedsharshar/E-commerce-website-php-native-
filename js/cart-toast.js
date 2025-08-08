// Cart Toast Notifications
document.addEventListener('DOMContentLoaded', function() {
    // إظهار رسائل النجاح والخطأ
    showCartMessages();
    
    // إضافة event listeners لأزرار إضافة للسلة
    initializeAddToCartButtons();
});

function showCartMessages() {
    // إظهار رسائل النجاح
    const successMessages = document.querySelectorAll('.alert-success');
    successMessages.forEach(message => {
        showToast(message.textContent.trim(), 'success');
        setTimeout(() => {
            message.style.opacity = '0';
            setTimeout(() => message.remove(), 300);
        }, 3000);
    });
    
    // إظهار رسائل الخطأ
    const errorMessages = document.querySelectorAll('.alert-danger');
    errorMessages.forEach(message => {
        showToast(message.textContent.trim(), 'error');
        setTimeout(() => {
            message.style.opacity = '0';
            setTimeout(() => message.remove(), 300);
        }, 5000);
    });
}

function initializeAddToCartButtons() {
    const addToCartButtons = document.querySelectorAll('.add-to-cart-btn, form[action*="add_to_cart.php"]');
    
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            // إظهار toast مؤقت أثناء الإرسال
            showToast('جاري إضافة المنتج للسلة...', 'info');
        });
    });
}

function showToast(message, type = 'info') {
    // إنشاء toast container إذا لم يكن موجود
    let toastContainer = document.getElementById('toastContainer');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toastContainer';
        toastContainer.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 350px;
        `;
        document.body.appendChild(toastContainer);
    }
    
    // إنشاء toast element
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.style.cssText = `
        background: ${getToastColor(type)};
        color: white;
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transform: translateX(100%);
        transition: transform 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
        font-family: 'Cairo', sans-serif;
        font-size: 14px;
    `;
    
    // إضافة الأيقونة
    const icon = document.createElement('i');
    icon.className = getToastIcon(type);
    toast.appendChild(icon);
    
    // إضافة النص
    const text = document.createElement('span');
    text.textContent = message;
    toast.appendChild(text);
    
    // إضافة زر الإغلاق
    const closeBtn = document.createElement('button');
    closeBtn.innerHTML = '&times;';
    closeBtn.style.cssText = `
        background: none;
        border: none;
        color: white;
        font-size: 18px;
        cursor: pointer;
        margin-right: auto;
        padding: 0;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    `;
    closeBtn.addEventListener('click', () => removeToast(toast));
    toast.appendChild(closeBtn);
    
    // إضافة toast للصفحة
    toastContainer.appendChild(toast);
    
    // إظهار toast
    setTimeout(() => {
        toast.style.transform = 'translateX(0)';
    }, 100);
    
    // إزالة تلقائية بعد 4 ثواني
    setTimeout(() => {
        removeToast(toast);
    }, 4000);
}

function removeToast(toast) {
    toast.style.transform = 'translateX(100%)';
    setTimeout(() => {
        if (toast.parentNode) {
            toast.parentNode.removeChild(toast);
        }
    }, 300);
}

function getToastColor(type) {
    switch(type) {
        case 'success':
            return '#10b981';
        case 'error':
            return '#ef4444';
        case 'warning':
            return '#f59e0b';
        case 'info':
        default:
            return '#3b82f6';
    }
}

function getToastIcon(type) {
    switch(type) {
        case 'success':
            return 'fas fa-check-circle';
        case 'error':
            return 'fas fa-exclamation-circle';
        case 'warning':
            return 'fas fa-exclamation-triangle';
        case 'info':
        default:
            return 'fas fa-info-circle';
    }
}

// دالة لإظهار toast من أي مكان في التطبيق
window.showCartToast = showToast;
