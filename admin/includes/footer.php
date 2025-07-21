    <!-- Footer Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    
    <!-- Custom Footer Scripts -->
    <script>
        // تحسين الأداء العام
        document.addEventListener('DOMContentLoaded', function() {
            // تحسين التمرير السلس
            const smoothScrollElements = document.querySelectorAll('a[href^="#"]');
            smoothScrollElements.forEach(element => {
                element.addEventListener('click', function(e) {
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
            
            // تحسين النماذج
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        const originalText = submitBtn.textContent || submitBtn.value;
                        
                        if (submitBtn.tagName === 'BUTTON') {
                            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري المعالجة...';
                        } else {
                            submitBtn.value = 'جاري المعالجة...';
                        }
                        
                        // إعادة تفعيل الزر بعد 5 ثواني في حالة عدم إعادة التوجيه
                        setTimeout(function() {
                            submitBtn.disabled = false;
                            if (submitBtn.tagName === 'BUTTON') {
                                submitBtn.textContent = originalText;
                            } else {
                                submitBtn.value = originalText;
                            }
                        }, 5000);
                    }
                });
            });
            
            // تحسين الجداول
            const tables = document.querySelectorAll('.table-responsive');
            tables.forEach(table => {
                // إضافة مؤشر التمرير للجداول
                const scrollIndicator = document.createElement('div');
                scrollIndicator.className = 'table-scroll-indicator';
                scrollIndicator.innerHTML = '<i class="fas fa-arrows-alt-h"></i> يمكنك التمرير أفقياً';
                scrollIndicator.style.cssText = `
                    position: absolute;
                    top: 10px;
                    left: 10px;
                    background: var(--warning-500);
                    color: white;
                    padding: 5px 10px;
                    border-radius: 4px;
                    font-size: 12px;
                    opacity: 0;
                    transition: opacity 0.3s;
                    pointer-events: none;
                    z-index: 10;
                `;
                
                table.style.position = 'relative';
                table.appendChild(scrollIndicator);
                
                // إظهار المؤشر عند الحاجة
                function checkScrollable() {
                    if (table.scrollWidth > table.clientWidth) {
                        scrollIndicator.style.opacity = '1';
                        setTimeout(() => {
                            scrollIndicator.style.opacity = '0';
                        }, 3000);
                    }
                }
                
                checkScrollable();
                window.addEventListener('resize', checkScrollable);
            });
            
            // تحسين النوافذ المنبثقة
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                modal.addEventListener('shown.bs.modal', function() {
                    const firstInput = modal.querySelector('input, textarea, select');
                    if (firstInput) {
                        firstInput.focus();
                    }
                });
                
                // إضافة تأثير الخلفية المضببة
                modal.addEventListener('show.bs.modal', function() {
                    document.body.style.overflow = 'hidden';
                });
                
                modal.addEventListener('hidden.bs.modal', function() {
                    document.body.style.overflow = '';
                });
            });
            
            // تحسين الإشعارات
            function showNotification(message, type = 'info', duration = 5000) {
                const notification = document.createElement('div');
                notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
                notification.style.cssText = `
                    top: 20px;
                    left: 20px;
                    z-index: 9999;
                    min-width: 300px;
                    box-shadow: var(--shadow-lg);
                    border: none;
                    border-radius: var(--border-radius);
                `;
                
                notification.innerHTML = `
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                
                document.body.appendChild(notification);
                
                // إزالة الإشعار تلقائياً
                setTimeout(function() {
                    if (notification.parentNode) {
                        notification.remove();
                    }
                }, duration);
            }
            
            // إتاحة الدالة عالمياً
            window.showNotification = showNotification;
            
            // تحسين التحقق من الاتصال
            function checkConnection() {
                if (!navigator.onLine) {
                    showNotification('تم فقدان الاتصال بالإنترنت', 'warning');
                }
            }
            
            window.addEventListener('online', function() {
                showNotification('تم استعادة الاتصال بالإنترنت', 'success');
            });
            
            window.addEventListener('offline', checkConnection);
            
            // تحسين الأمان
            document.addEventListener('contextmenu', function(e) {
                // يمكن تعطيل القائمة السياقية في بيئة الإنتاج
                // e.preventDefault();
            });
            
            // منع السحب والإفلات للملفات غير المرغوب فيها
            document.addEventListener('dragover', function(e) {
                e.preventDefault();
            });
            
            document.addEventListener('drop', function(e) {
                e.preventDefault();
            });
            
            // تحسين إمكانية الوصول
            document.addEventListener('keydown', function(e) {
                // تحسين التنقل بلوحة المفاتيح
                if (e.key === 'Tab') {
                    document.body.classList.add('keyboard-navigation');
                }
                
                // اختصارات لوحة المفاتيح
                if (e.ctrlKey || e.metaKey) {
                    switch(e.key) {
                        case 'k':
                            e.preventDefault();
                            // فتح البحث السريع
                            const searchInput = document.querySelector('input[type="search"], .search-input');
                            if (searchInput) {
                                searchInput.focus();
                            }
                            break;
                        case 'h':
                            e.preventDefault();
                            // العودة للرئيسية
                            window.location.href = 'dashboard.php';
                            break;
                    }
                }
                
                // إغلاق النوافذ المنبثقة بمفتاح Escape
                if (e.key === 'Escape') {
                    const openModal = document.querySelector('.modal.show');
                    if (openModal) {
                        const modal = bootstrap.Modal.getInstance(openModal);
                        if (modal) {
                            modal.hide();
                        }
                    }
                }
            });
            
            document.addEventListener('mousedown', function() {
                document.body.classList.remove('keyboard-navigation');
            });
            
            // تحسين الأداء للصور
            const images = document.querySelectorAll('img');
            images.forEach(img => {
                img.addEventListener('error', function() {
                    this.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjQwIiBoZWlnaHQ9IjQwIiBmaWxsPSIjRjNGNEY2Ii8+CjxwYXRoIGQ9Ik0yMCAyOEMyNCA0IDI4IDggMjggMTJDMjggMTYgMjQgMjAgMjAgMjBDMTYgMjAgMTIgMTYgMTIgMTJDMTIgOCAxNiA0IDIwIDRaIiBmaWxsPSIjOUNBM0FGIi8+CjxwYXRoIGQ9Ik0yMCAyOEMyNCAyOCAyOCAyNCAyOCAyMEMyOCAxNiAyNCAxMiAyMCAxMkMxNiAxMiAxMiAxNiAxMiAyMEMxMiAyNCAxNiAyOCAyMCAyOFoiIGZpbGw9IiM2QjcyODAiLz4KPC9zdmc+';
                    this.alt = 'صورة غير متوفرة';
                });
            });
            
            // تحسين التحميل التدريجي
            const lazyImages = document.querySelectorAll('img[data-src]');
            if ('IntersectionObserver' in window) {
                const imageObserver = new IntersectionObserver(function(entries, observer) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            img.src = img.dataset.src;
                            img.classList.remove('lazy');
                            imageObserver.unobserve(img);
                        }
                    });
                });
                
                lazyImages.forEach(function(img) {
                    imageObserver.observe(img);
                });
            }
            
            // تحسين الطباعة
            window.addEventListener('beforeprint', function() {
                // إخفاء العناصر غير المرغوب فيها في الطباعة
                const elementsToHide = document.querySelectorAll('.no-print, .sidebar, .navbar');
                elementsToHide.forEach(el => {
                    el.style.display = 'none';
                });
            });
            
            window.addEventListener('afterprint', function() {
                // إظهار العناصر مرة أخرى بعد الطباعة
                const elementsToShow = document.querySelectorAll('.no-print, .sidebar, .navbar');
                elementsToShow.forEach(el => {
                    el.style.display = '';
                });
            });
            
            // تحسين الذاكرة
            window.addEventListener('beforeunload', function() {
                // تنظيف المستمعات والمؤقتات
                const intervals = window.intervals || [];
                intervals.forEach(clearInterval);
                
                const timeouts = window.timeouts || [];
                timeouts.forEach(clearTimeout);
            });
        });
        
        // دوال مساعدة عامة
        window.utils = {
            // تنسيق الأرقام
            formatNumber: function(num) {
                return new Intl.NumberFormat('ar-EG').format(num);
            },
            
            // تنسيق التاريخ
            formatDate: function(date) {
                return new Intl.DateTimeFormat('ar-EG', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                }).format(new Date(date));
            },
            
            // تنسيق الوقت
            formatTime: function(date) {
                return new Intl.DateTimeFormat('ar-EG', {
                    hour: '2-digit',
                    minute: '2-digit'
                }).format(new Date(date));
            },
            
            // نسخ النص للحافظة
            copyToClipboard: function(text) {
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(text).then(function() {
                        showNotification('تم نسخ النص بنجاح', 'success');
                    });
                } else {
                    // طريقة بديلة للمتصفحات القديمة
                    const textArea = document.createElement('textarea');
                    textArea.value = text;
                    document.body.appendChild(textArea);
                    textArea.select();
                    document.execCommand('copy');
                    document.body.removeChild(textArea);
                    showNotification('تم نسخ النص بنجاح', 'success');
                }
            },
            
            // تأكيد الحذف
            confirmDelete: function(message = 'هل أنت متأكد من الحذف؟') {
                return confirm(message);
            },
            
            // تحميل البيانات بـ AJAX
            loadData: function(url, callback) {
                fetch(url)
                    .then(response => response.json())
                    .then(data => callback(data))
                    .catch(error => {
                        console.error('خطأ في تحميل البيانات:', error);
                        showNotification('حدث خطأ في تحميل البيانات', 'danger');
                    });
            }
        };
        
        // تحسين أداء الرسوم البيانية
        if (typeof Chart !== 'undefined') {
            Chart.defaults.font.family = 'Cairo, sans-serif';
            Chart.defaults.plugins.legend.rtl = true;
            Chart.defaults.plugins.tooltip.rtl = true;
        }
        
        // إعدادات الأمان
        if (typeof $ !== 'undefined') {
            // إعداد CSRF token للطلبات AJAX
            $.ajaxSetup({
                beforeSend: function(xhr, settings) {
                    if (!/^(GET|HEAD|OPTIONS|TRACE)$/i.test(settings.type) && !this.crossDomain) {
                        const token = document.querySelector('meta[name="csrf-token"]');
                        if (token) {
                            xhr.setRequestHeader("X-CSRF-TOKEN", token.getAttribute('content'));
                        }
                    }
                }
            });
        }
        
        // تسجيل الأخطاء
        window.addEventListener('error', function(e) {
            console.error('خطأ JavaScript:', e.error);
            // يمكن إرسال الأخطاء لخدمة التتبع
        });
        
        window.addEventListener('unhandledrejection', function(e) {
            console.error('Promise مرفوض:', e.reason);
            // يمكن إرسال الأخطاء لخدمة التتبع
        });
        
        // تحسين الأداء
        if ('serviceWorker' in navigator) {
            // يمكن تسجيل Service Worker للتخزين المؤقت
            // navigator.serviceWorker.register('/sw.js');
        }
        
        // إحصائيات الاستخدام
        function trackPageView() {
            // يمكن إضافة تتبع Google Analytics أو أدوات أخرى
            console.log('تم عرض الصفحة:', window.location.pathname);
        }
        
        // تشغيل تتبع الصفحة
        trackPageView();
        
        // تحسين SEO
        if (document.querySelector('meta[name="description"]')) {
            // تحديث الوصف ديناميكياً حسب المحتوى
        }
        
    </script>
    
    <!-- Custom Styles for Footer -->
    <style>
        /* تحسينات إضافية للفوتر */
        .keyboard-navigation *:focus {
            outline: 2px solid var(--primary-500) !important;
            outline-offset: 2px !important;
        }
        
        .lazy {
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .lazy.loaded {
            opacity: 1;
        }
        
        .table-scroll-indicator {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 0.7; }
            50% { opacity: 1; }
        }
        
        /* تحسينات الطباعة */
        @media print {
            .no-print,
            .sidebar,
            .navbar,
            .btn,
            .alert {
                display: none !important;
            }
            
            .content {
                margin: 0 !important;
                padding: 0 !important;
            }
            
            .card {
                border: 1px solid #000 !important;
                box-shadow: none !important;
            }
            
            body {
                background: white !important;
                color: black !important;
            }
        }
        
        /* تحسينات إمكانية الوصول */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
        
        /* تحسينات الشاشات عالية الدقة */
        @media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {
            .stat-icon,
            .nav-icon {
                image-rendering: -webkit-optimize-contrast;
                image-rendering: crisp-edges;
            }
        }
    </style>
</body>
</html>

