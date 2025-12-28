/**
 * مدیریت صفحه مشتریان
 */
class CustomerManager {
    constructor() {
        this.initEventListeners();
        this.initDatePickers();
        this.initFileUploads();
    }

    /**
     * تنظیم شنودگرهای رویداد
     */
    initEventListeners() {
        // مدیریت ارسال فرم
        document.querySelectorAll('form.ajax-form').forEach(form => {
            form.addEventListener('submit', this.handleAjaxSubmit.bind(this));
        });

        // مدیریت حذف
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', this.handleDelete.bind(this));
        });

        // مدیریت جستجو
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('keyup', this.handleSearch.bind(this));
        }

        // مدیریت فیلترها
        document.querySelectorAll('.filter-select').forEach(select => {
            select.addEventListener('change', this.handleFilter.bind(this));
        });
    }

    /**
     * تنظیم date picker
     */
    initDatePickers() {
        // اگر flatpickr وجود دارد
        if (typeof flatpickr !== 'undefined') {
            flatpickr('.date-picker', {
                locale: 'fa',
                enableTime: false,
                dateFormat: 'Y/m/d',
                altInput: true,
                altFormat: 'Y/m/d',
                disableMobile: true
            });

            flatpickr('.datetime-picker', {
                locale: 'fa',
                enableTime: true,
                dateFormat: 'Y/m/d H:i',
                altInput: true,
                altFormat: 'Y/m/d H:i',
                disableMobile: true
            });
        }
    }

    /**
     * مدیریت آپلود فایل
     */
    initFileUploads() {
        const fileUploads = document.querySelectorAll('.file-upload');

        fileUploads.forEach(upload => {
            const input = upload.querySelector('input[type="file"]');
            const preview = upload.querySelector('.file-preview');

            if (input) {
                input.addEventListener('change', (e) => {
                    this.handleFileUpload(e, upload, preview);
                });
            }

            upload.addEventListener('click', () => {
                input?.click();
            });
        });
    }

    /**
     * پردازش آپلود فایل
     */
    handleFileUpload(event, uploadElement, previewElement) {
        const file = event.target.files[0];
        if (!file) return;

        // اعتبارسنجی اندازه فایل (مثلاً 5MB)
        const maxSize = 5 * 1024 * 1024;
        if (file.size > maxSize) {
            this.showToast('حجم فایل نباید بیشتر از 5 مگابایت باشد', 'error');
            event.target.value = '';
            return;
        }

        // اعتبارسنجی نوع فایل
        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf',
            'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        if (!allowedTypes.includes(file.type)) {
            this.showToast('فقط فایل‌های تصویر، PDF و Word مجاز هستند', 'error');
            event.target.value = '';
            return;
        }

        // نمایش پیش‌نمایش
        if (previewElement) {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    previewElement.innerHTML = `
                        <img src="${e.target.result}" alt="Preview"
                             style="max-width: 100%; max-height: 200px; border-radius: 5px;">
                    `;
                };
                reader.readAsDataURL(file);
            } else {
                previewElement.innerHTML = `
                    <div class="file-info">
                        <i class="icon-file" style="font-size: 48px; color: #3b82f6;"></i>
                        <div style="margin-top: 10px;">
                            <strong>${file.name}</strong><br>
                            <small>${this.formatFileSize(file.size)}</small>
                        </div>
                    </div>
                `;
            }
        }

        // تغییر ظاهر آپلودر
        uploadElement.style.borderColor = '#10b981';
        uploadElement.style.backgroundColor = '#f0fdf4';

        this.showToast('فایل با موفقیت انتخاب شد', 'success');
    }

    /**
     * مدیریت ارسال فرم Ajax
     */
    async handleAjaxSubmit(event) {
        event.preventDefault();

        const form = event.target;
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn?.innerHTML;

        // نمایش لودینگ
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <span class="spinner-border spinner-border-sm" role="status"></span>
                در حال پردازش...
            `;
        }

        try {
            const response = await fetch(form.action, {
                method: form.method,
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            const result = await response.json();

            if (response.ok) {
                this.showToast(result.message || 'عملیات با موفقیت انجام شد', 'success');

                // ریدایرکت اگر نیاز باشد
                if (result.redirect) {
                    setTimeout(() => {
                        window.location.href = result.redirect;
                    }, 1500);
                }

                // رفرش صفحه اگر نیاز باشد
                if (result.refresh) {
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                }

                // بستن مودال اگر وجود دارد
                const modal = bootstrap.Modal.getInstance(form.closest('.modal'));
                if (modal) {
                    setTimeout(() => {
                        modal.hide();
                    }, 1000);
                }
            } else {
                throw new Error(result.message || 'خطا در پردازش درخواست');
            }
        } catch (error) {
            this.showToast(error.message, 'error');
            console.error('Error:', error);
        } finally {
            // بازگرداندن دکمه به حالت اول
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        }
    }

    /**
     * مدیریت حذف
     */
    handleDelete(event) {
        event.preventDefault();

        const button = event.currentTarget;
        const url = button.dataset.url;
        const confirmMessage = button.dataset.confirm || 'آیا از حذف این آیتم اطمینان دارید؟';

        if (confirm(confirmMessage)) {
            this.sendDeleteRequest(url);
        }
    }

    /**
     * ارسال درخواست حذف
     */
    async sendDeleteRequest(url) {
        try {
            const response = await fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            const result = await response.json();

            if (response.ok) {
                this.showToast(result.message || 'آیتم با موفقیت حذف شد', 'success');

                // حذف ردیف از جدول
                const row = document.querySelector(`[data-id="${result.id}"]`);
                if (row) {
                    row.remove();
                }

                // رفرش صفحه اگر نیاز باشد
                if (result.refresh) {
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                }
            } else {
                throw new Error(result.message || 'خطا در حذف آیتم');
            }
        } catch (error) {
            this.showToast(error.message, 'error');
        }
    }

    /**
     * مدیریت جستجو
     */
    handleSearch(event) {
        const input = event.target;
        const delay = 500; // تاخیر 500 میلی‌ثانیه

        clearTimeout(this.searchTimeout);

        this.searchTimeout = setTimeout(() => {
            this.submitSearch(input.value);
        }, delay);
    }

    /**
     * ارسال جستجو
     */
    submitSearch(query) {
        const url = new URL(window.location.href);

        if (query) {
            url.searchParams.set('search', query);
        } else {
            url.searchParams.delete('search');
        }

        window.location.href = url.toString();
    }

    /**
     * مدیریت فیلتر
     */
    handleFilter(event) {
        const select = event.target;
        const name = select.name;
        const value = select.value;

        const url = new URL(window.location.href);

        if (value) {
            url.searchParams.set(name, value);
        } else {
            url.searchParams.delete(name);
        }

        // حذف صفحه‌بندی
        url.searchParams.delete('page');

        window.location.href = url.toString();
    }

    /**
     * نمایش نوتیفیکیشن
     */
    showToast(message, type = 'info') {
        // اگر Toast UI وجود دارد
        if (typeof Toast !== 'undefined') {
            const toast = new Toast({
                title: type === 'success' ? 'موفقیت' :
                    type === 'error' ? 'خطا' :
                        type === 'warning' ? 'هشدار' : 'اطلاع',
                message: message,
                type: type,
                duration: 5000
            });

            toast.show();
        } else {
            // پیاده‌سازی ساده
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            toast.innerHTML = `
                <div class="toast-content">
                    <i class="icon-${type === 'success' ? 'check-circle' :
                type === 'error' ? 'alert-circle' :
                    type === 'warning' ? 'alert-triangle' : 'info'}"></i>
                    <span>${message}</span>
                </div>
            `;

            document.body.appendChild(toast);

            // نمایش
            setTimeout(() => {
                toast.classList.add('show');
            }, 10);

            // حذف خودکار
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }, 5000);
        }
    }

    /**
     * فرمت اندازه فایل
     */
    formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';

        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));

        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
}

// راه‌اندازی
document.addEventListener('DOMContentLoaded', () => {
    window.customerManager = new CustomerManager();
});
