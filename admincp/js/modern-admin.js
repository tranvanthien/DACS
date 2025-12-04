/**
 * Modern Admin JavaScript
 * Các hiệu ứng và tương tác hiện đại
 */

(function () {
    'use strict';

    // Chờ DOM load xong
    document.addEventListener('DOMContentLoaded', function () {

        // 1. Smooth scroll cho các anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href !== '#' && document.querySelector(href)) {
                    e.preventDefault();
                    document.querySelector(href).scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // 2. Thêm animation khi scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Áp dụng animation cho các table rows
        document.querySelectorAll('.table tbody tr').forEach((row, index) => {
            row.style.opacity = '0';
            row.style.transform = 'translateY(20px)';
            row.style.transition = `all 0.4s cubic-bezier(0.4, 0, 0.2, 1) ${index * 0.03}s`;
            observer.observe(row);
        });

        // Animation cho cards
        document.querySelectorAll('.card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = `all 0.5s cubic-bezier(0.4, 0, 0.2, 1) ${index * 0.1}s`;
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100);
        });

        // 3. Tooltip cho các buttons (Bootstrap tooltip)
        if (typeof $ !== 'undefined' && $.fn.tooltip) {
            $('[data-toggle="tooltip"]').tooltip({
                trigger: 'hover',
                animation: true,
                delay: { show: 300, hide: 100 }
            });
        }

        // 4. Confirm dialog với style đẹp hơn
        document.querySelectorAll('a[onclick*="confirm"]').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const message = this.getAttribute('onclick').match(/confirm\('(.+?)'\)/)[1];

                if (typeof Swal !== 'undefined') {
                    // Nếu có SweetAlert2
                    Swal.fire({
                        title: 'Xác nhận',
                        text: message,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#f5576c',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Xóa',
                        cancelButtonText: 'Hủy'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = this.href;
                        }
                    });
                } else {
                    // Fallback về confirm thông thường
                    if (confirm(message)) {
                        window.location.href = this.href;
                    }
                }
            });
        });

        // 5. Auto-hide alerts sau 5 giây
        document.querySelectorAll('.alert').forEach(alert => {
            if (!alert.classList.contains('alert-permanent')) {
                setTimeout(() => {
                    alert.style.transition = 'all 0.5s ease';
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-20px)';
                    setTimeout(() => alert.remove(), 500);
                }, 5000);
            }
        });

        // 6. Loading state cho buttons
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function () {
                const submitBtn = this.querySelector('button[type="submit"], input[type="submit"]');
                if (submitBtn && !submitBtn.disabled) {
                    submitBtn.disabled = true;
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<span class="loading"></span> Đang xử lý...';

                    // Reset sau 10 giây để tránh treo
                    setTimeout(() => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                    }, 10000);
                }
            });
        });

        // 7. Highlight active menu item
        const currentPath = window.location.pathname;
        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            if (link.getAttribute('href') && currentPath.includes(link.getAttribute('href'))) {
                link.closest('.nav-item').classList.add('active');
            }
        });

        // 8. Table row hover effect
        document.querySelectorAll('.news-row').forEach(row => {
            row.addEventListener('mouseenter', function () {
                this.style.backgroundColor = '#f8f9fc';
            });
            row.addEventListener('mouseleave', function () {
                this.style.backgroundColor = '';
            });
        });

        // 9. Search input focus effect
        const searchInputs = document.querySelectorAll('input[type="text"][placeholder*="Tìm"]');
        searchInputs.forEach(input => {
            input.addEventListener('focus', function () {
                this.parentElement.style.transform = 'scale(1.02)';
                this.parentElement.style.transition = 'all 0.3s ease';
            });
            input.addEventListener('blur', function () {
                this.parentElement.style.transform = 'scale(1)';
            });
        });

        // 10. Sidebar collapse animation
        const sidebarToggle = document.getElementById('sidebarToggle');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function () {
                document.querySelector('.sidebar').style.transition = 'all 0.3s ease';
            });
        }

        // 10.1. Hover menu - Hiển thị menu con khi rê chuột vào mục cha
        document.querySelectorAll('.sidebar .nav-item').forEach(navItem => {
            const navLink = navItem.querySelector('.nav-link[data-toggle="collapse"]');
            const collapseMenu = navItem.querySelector('.collapse');

            if (navLink && collapseMenu) {
                let hoverTimeout;

                // Khi rê chuột vào mục cha
                navItem.addEventListener('mouseenter', function () {
                    clearTimeout(hoverTimeout);
                    hoverTimeout = setTimeout(() => {
                        // Đóng tất cả menu khác
                        document.querySelectorAll('.sidebar .collapse.show').forEach(otherMenu => {
                            if (otherMenu !== collapseMenu) {
                                $(otherMenu).collapse('hide');
                            }
                        });
                        // Mở menu hiện tại
                        $(collapseMenu).collapse('show');
                    }, 200); // Delay 200ms để tránh mở menu quá nhanh
                });

                // Khi rê chuột ra khỏi mục cha
                navItem.addEventListener('mouseleave', function () {
                    clearTimeout(hoverTimeout);
                    hoverTimeout = setTimeout(() => {
                        $(collapseMenu).collapse('hide');
                    }, 300); // Delay 300ms để người dùng có thời gian di chuyển chuột vào menu con
                });

                // Giữ menu mở khi chuột ở trong menu con
                collapseMenu.addEventListener('mouseenter', function () {
                    clearTimeout(hoverTimeout);
                });

                collapseMenu.addEventListener('mouseleave', function () {
                    hoverTimeout = setTimeout(() => {
                        $(collapseMenu).collapse('hide');
                    }, 200);
                });
            }
        });

        // 11. Image lazy loading
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                            img.removeAttribute('data-src');
                        }
                        observer.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }

        // 12. Copy to clipboard functionality
        document.querySelectorAll('[data-copy]').forEach(element => {
            element.style.cursor = 'pointer';
            element.addEventListener('click', function () {
                const text = this.getAttribute('data-copy') || this.textContent;
                navigator.clipboard.writeText(text).then(() => {
                    // Show tooltip
                    const tooltip = document.createElement('span');
                    tooltip.textContent = 'Đã copy!';
                    tooltip.style.cssText = 'position:absolute;background:#28a745;color:#fff;padding:5px 10px;border-radius:5px;font-size:12px;';
                    this.appendChild(tooltip);
                    setTimeout(() => tooltip.remove(), 2000);
                });
            });
        });

        // 13. Smooth page transitions (chỉ áp dụng cho table links)
        document.querySelectorAll('.table a:not([target="_blank"]):not(.btn)').forEach(link => {
            if (link.href && !link.href.includes('#') && !link.onclick && !link.getAttribute('onclick')) {
                link.addEventListener('click', function (e) {
                    if (!e.ctrlKey && !e.metaKey) {
                        const href = this.href;
                        if (href && href !== 'javascript:void(0)' && href !== 'javascript:;') {
                            e.preventDefault();
                            document.body.style.opacity = '0.9';
                            document.body.style.transition = 'opacity 0.15s ease';
                            setTimeout(() => {
                                window.location.href = href;
                            }, 150);
                        }
                    }
                });
            }
        });

        // 14. Number counter animation (chỉ cho badge trong table)
        document.querySelectorAll('.table .badge-pill').forEach(badge => {
            const text = badge.textContent.trim();
            const icon = badge.querySelector('i');
            const iconHTML = icon ? icon.outerHTML : '';
            const numberText = text.replace(/[^0-9]/g, '');
            const finalValue = parseInt(numberText);

            if (!isNaN(finalValue) && finalValue > 0 && finalValue < 10000) {
                let currentValue = 0;
                const increment = Math.ceil(finalValue / 15);
                const timer = setInterval(() => {
                    currentValue += increment;
                    if (currentValue >= finalValue) {
                        currentValue = finalValue;
                        clearInterval(timer);
                    }
                    if (iconHTML) {
                        badge.innerHTML = iconHTML + ' ' + currentValue;
                    } else {
                        badge.textContent = currentValue;
                    }
                }, 40);
            }
        });

        // 15. Topbar scroll effect - Thay đổi style khi scroll
        let lastScrollTop = 0;
        const topbar = document.querySelector('.topbar');

        if (topbar) {
            window.addEventListener('scroll', function () {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

                if (scrollTop > 50) {
                    topbar.style.boxShadow = '0 6px 30px rgba(0, 0, 0, 0.12)';
                    topbar.style.padding = '0.75rem 1.5rem';
                } else {
                    topbar.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.08)';
                    topbar.style.padding = '1rem 1.5rem';
                }

                // Hide/show topbar khi scroll (optional)
                if (scrollTop > lastScrollTop && scrollTop > 200) {
                    // Scroll down - hide topbar
                    topbar.style.transform = 'translateY(-100%)';
                } else {
                    // Scroll up - show topbar
                    topbar.style.transform = 'translateY(0)';
                }

                lastScrollTop = scrollTop;
            }, { passive: true });
        }

        // 16. Topbar search input animation - Enhanced
        const topbarSearchInputs = document.querySelectorAll('#topbarSearchInput, #topbarSearchInputMobile');

        topbarSearchInputs.forEach(input => {
            if (input) {
                const inputGroup = input.closest('.input-group');
                const searchBtn = inputGroup ? inputGroup.querySelector('.btn-primary') : null;

                // Typing effect với debounce
                let typingTimer;
                input.addEventListener('input', function () {
                    clearTimeout(typingTimer);

                    if (this.value.length > 0) {
                        inputGroup.style.borderColor = 'rgba(102, 126, 234, 0.5)';

                        // Animate search button
                        if (searchBtn) {
                            searchBtn.style.transform = 'scale(1.05)';
                            setTimeout(() => {
                                searchBtn.style.transform = 'scale(1)';
                            }, 200);
                        }
                    } else {
                        inputGroup.style.borderColor = 'rgba(102, 126, 234, 0.1)';
                    }

                    // Debounce effect
                    typingTimer = setTimeout(() => {
                        // Có thể thêm live search suggestions ở đây
                        console.log('Search query:', this.value);
                    }, 500);
                });

                // Focus animation - Smooth scale
                input.addEventListener('focus', function () {
                    if (inputGroup) {
                        inputGroup.style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
                        inputGroup.style.transform = 'translateY(-3px)';

                        // Thêm glow effect
                        inputGroup.style.boxShadow = '0 16px 48px rgba(102, 126, 234, 0.3)';
                    }
                });

                input.addEventListener('blur', function () {
                    if (inputGroup) {
                        inputGroup.style.transform = 'translateY(0)';
                        inputGroup.style.boxShadow = '0 8px 32px rgba(102, 126, 234, 0.12)';

                        if (this.value.length === 0) {
                            inputGroup.style.borderColor = 'rgba(102, 126, 234, 0.1)';
                        }
                    }
                });

                // Enter key animation với validation
                input.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();

                        const keywords = this.value.trim();

                        // Validation
                        if (!keywords) {
                            // Hiển thị thông báo lỗi
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Vui lòng nhập từ khóa',
                                    text: 'Bạn cần nhập từ khóa để tìm kiếm!',
                                    confirmButtonText: 'Đồng ý',
                                    confirmButtonColor: '#667eea',
                                    showClass: {
                                        popup: 'animate__animated animate__fadeInDown animate__faster'
                                    },
                                    hideClass: {
                                        popup: 'animate__animated animate__fadeOutUp animate__faster'
                                    }
                                }).then(() => {
                                    this.focus();
                                });
                            }

                            // Shake animation
                            if (inputGroup) {
                                inputGroup.classList.add('error');
                                inputGroup.style.animation = 'shake 0.5s';
                                setTimeout(() => {
                                    inputGroup.style.animation = '';
                                    inputGroup.classList.remove('error');
                                }, 500);
                            }
                            return;
                        }

                        if (keywords.length < 3) {
                            // Hiển thị thông báo lỗi
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'info',
                                    title: 'Từ khóa quá ngắn',
                                    text: 'Vui lòng nhập ít nhất 3 ký tự để tìm kiếm!',
                                    confirmButtonText: 'Đồng ý',
                                    confirmButtonColor: '#667eea',
                                    showClass: {
                                        popup: 'animate__animated animate__fadeInDown animate__faster'
                                    },
                                    hideClass: {
                                        popup: 'animate__animated animate__fadeOutUp animate__faster'
                                    }
                                }).then(() => {
                                    this.focus();
                                });
                            }

                            // Shake animation
                            if (inputGroup) {
                                inputGroup.classList.add('error');
                                inputGroup.style.animation = 'shake 0.5s';
                                setTimeout(() => {
                                    inputGroup.style.animation = '';
                                    inputGroup.classList.remove('error');
                                }, 500);
                            }
                            return;
                        }

                        // Nếu validation pass, animate button và trigger search
                        if (searchBtn) {
                            searchBtn.classList.add('searching');
                            searchBtn.style.transform = 'scale(0.95)';

                            setTimeout(() => {
                                searchBtn.style.transform = 'scale(1)';
                                // Trigger search
                                searchBtn.click();
                            }, 150);

                            setTimeout(() => {
                                searchBtn.classList.remove('searching');
                            }, 1000);
                        }
                    }
                });

                // Placeholder animation
                const placeholders = [
                    'Tìm kiếm toàn bộ...',
                    'Tìm tin tức...',
                    'Tìm danh mục...',
                    'Tìm nội dung...'
                ];
                let placeholderIndex = 0;

                setInterval(() => {
                    if (document.activeElement !== input && input.value.length === 0) {
                        input.style.transition = 'opacity 0.3s ease';
                        input.style.opacity = '0.5';

                        setTimeout(() => {
                            placeholderIndex = (placeholderIndex + 1) % placeholders.length;
                            input.placeholder = placeholders[placeholderIndex];
                            input.style.opacity = '1';
                        }, 300);
                    }
                }, 5000);
            }
        });

        // Search button click animation
        document.querySelectorAll('#topbarSearchBtn, #topbarSearchBtnMobile').forEach(btn => {
            if (btn) {
                btn.addEventListener('click', function () {
                    // Ripple effect
                    const ripple = document.createElement('span');
                    ripple.style.cssText = `
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.6);
                        width: 20px;
                        height: 20px;
                        animation: ripple 0.6s ease-out;
                        pointer-events: none;
                    `;

                    const rect = this.getBoundingClientRect();
                    ripple.style.left = '50%';
                    ripple.style.top = '50%';
                    ripple.style.transform = 'translate(-50%, -50%)';

                    this.appendChild(ripple);

                    setTimeout(() => ripple.remove(), 600);
                });
            }
        });

        // Add ripple animation to CSS dynamically
        if (!document.getElementById('ripple-animation')) {
            const style = document.createElement('style');
            style.id = 'ripple-animation';
            style.textContent = `
                @keyframes ripple {
                    to {
                        width: 100px;
                        height: 100px;
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
        }

        // 17. User dropdown animation
        const userDropdown = document.getElementById('userDropdown');
        if (userDropdown) {
            userDropdown.addEventListener('click', function () {
                const dropdown = this.nextElementSibling;
                if (dropdown && dropdown.classList.contains('dropdown-menu')) {
                    setTimeout(() => {
                        dropdown.style.animation = 'fadeInDown 0.3s ease';
                    }, 10);
                }
            });
        }

        // 18. Topbar toggle button animation
        const sidebarToggleTop = document.getElementById('sidebarToggleTop');
        if (sidebarToggleTop) {
            sidebarToggleTop.addEventListener('click', function () {
                this.style.transform = 'rotate(90deg) scale(1.1)';
                setTimeout(() => {
                    this.style.transform = 'rotate(0deg) scale(1)';
                }, 300);
            });
        }

        console.log('✨ Modern Admin JS loaded successfully!');
    });

})();
