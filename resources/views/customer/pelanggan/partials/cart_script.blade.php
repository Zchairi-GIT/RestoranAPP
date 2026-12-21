<script>
    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        const bgClass = type === 'success' ? 'bg-green-500' : 'bg-red-500';
        const iconClass = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        
        toast.className = `fixed top-24 right-5 z-[100] ${bgClass} text-white px-6 py-3 rounded-xl shadow-2xl font-bold flex items-center gap-3 transform translate-x-full opacity-0 transition-all duration-300 border-2 border-white`;
        toast.innerHTML = `<i class="fas ${iconClass} text-lg"></i> <span>${message}</span>`;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.classList.remove('translate-x-full', 'opacity-0');
        }, 10);
        
        setTimeout(() => {
            toast.classList.add('translate-x-full', 'opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    function bindAjaxCartForms() {
        const forms = document.querySelectorAll('.ajax-cart-form');
        forms.forEach(form => {
            // Prevent multiple bindings
            if(form.dataset.ajaxBound) return;
            form.dataset.ajaxBound = true;

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                // Cek jika form butuh konfirmasi
                if (form.dataset.confirm && !confirm(form.dataset.confirm)) {
                    return; // Batalkan AJAX jika user klik Cancel
                }

                const btn = form.querySelector('button[type="submit"]');
                const originalIcon = btn.innerHTML;
                
                // Show loading spinner
                btn.innerHTML = '<i class="fas fa-spinner fa-spin text-xs"></i>';
                btn.disabled = true;

                const formData = new FormData(form);
                
                fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': formData.get('_token')
                    }
                })
                .then(async response => {
                    const data = await response.json();
                    if (!response.ok) {
                        throw data;
                    }
                    return data;
                })
                .then(data => {
                    if(data.success) {
                        // Update drawer HTML
                        document.getElementById('cartDrawer').innerHTML = data.cartDrawerHtml;
                        
                        // Update cart badge
                        const badgeContainer = document.getElementById('cartBadgeContainer');
                        if (badgeContainer) {
                            if (data.cartCount > 0) {
                                badgeContainer.innerHTML = `<span class="absolute top-0 right-0 -mt-1 -mr-1 bg-red-500 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full border-2 border-white shadow-sm">${data.cartCount}</span>`;
                            } else {
                                badgeContainer.innerHTML = '';
                            }
                        }

                        // Rebind the forms inside the newly rendered drawer
                        bindAjaxCartForms();

                        // Tandai bahwa keranjang telah berubah via AJAX
                        window.cartChanged = true;

                        // Show Toast Notification if backend sent a message
                        if (data.message) {
                            showToast(data.message, 'success');
                        }
                    }
                })
                .catch(error => {
                    if (error && error.message) {
                        showToast(error.message, 'error');
                    } else {
                        console.error('Error:', error);
                    }
                })
                .finally(() => {
                    // Restore button if it still exists in the DOM
                    if(document.body.contains(btn)) {
                        btn.innerHTML = originalIcon;
                        btn.disabled = false;
                    }
                });
            });
        });
    }

    document.addEventListener("DOMContentLoaded", function() {
        bindAjaxCartForms();
    });
</script>
