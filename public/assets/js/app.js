/**
 * Sci-Bono TMS - Main JavaScript
 * Application initialization and utilities
 */

(function () {
    'use strict';

    /**
     * Application Object
     */
    const App = {
        /**
         * Initialize application
         */
        init() {
            console.log('Sci-Bono TMS initialized');
            this.initNavigation();
            this.initAlerts();
            this.initSmoothScroll();
        },

        /**
         * Initialize navigation highlighting
         */
        initNavigation() {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link');

            navLinks.forEach(link => {
                const linkPath = new URL(link.href).pathname;

                if (currentPath === linkPath || (linkPath !== '/' && currentPath.startsWith(linkPath))) {
                    link.classList.add('active');
                }
            });
        },

        /**
         * Initialize auto-dismiss alerts
         */
        initAlerts() {
            const alerts = document.querySelectorAll('.alert');

            alerts.forEach(alert => {
                // Auto-dismiss after 5 seconds
                setTimeout(() => {
                    this.fadeOut(alert, 300);
                }, 5000);

                // Add close button if not exists
                if (!alert.querySelector('.alert-close')) {
                    const closeBtn = document.createElement('button');
                    closeBtn.className = 'alert-close';
                    closeBtn.innerHTML = '&times;';
                    closeBtn.style.cssText = 'float: right; background: none; border: none; font-size: 1.5rem; cursor: pointer; padding: 0 0.5rem;';
                    closeBtn.addEventListener('click', () => {
                        this.fadeOut(alert, 200);
                    });
                    alert.insertBefore(closeBtn, alert.firstChild);
                }
            });
        },

        /**
         * Initialize smooth scrolling for anchor links
         */
        initSmoothScroll() {
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    const targetId = this.getAttribute('href').substring(1);

                    if (targetId && document.getElementById(targetId)) {
                        e.preventDefault();
                        document.getElementById(targetId).scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        },

        /**
         * Fade out element
         * @param {HTMLElement} element Element to fade out
         * @param {number} duration Animation duration in ms
         */
        fadeOut(element, duration) {
            element.style.transition = `opacity ${duration}ms ease`;
            element.style.opacity = '0';

            setTimeout(() => {
                element.style.display = 'none';
                element.remove();
            }, duration);
        },

        /**
         * Show notification
         * @param {string} message Notification message
         * @param {string} type Notification type (success, error, warning, info)
         */
        notify(message, type = 'info') {
            const alert = document.createElement('div');
            alert.className = `alert alert-${type}`;
            alert.textContent = message;

            const container = document.querySelector('.main .container');
            container.insertBefore(alert, container.firstChild);

            // Auto-dismiss
            setTimeout(() => {
                this.fadeOut(alert, 300);
            }, 5000);
        },

        /**
         * Make AJAX request
         * @param {string} url Request URL
         * @param {object} options Fetch options
         * @returns {Promise}
         */
        async request(url, options = {}) {
            const defaults = {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            };

            const config = { ...defaults, ...options };

            if (config.body && typeof config.body === 'object') {
                config.body = JSON.stringify(config.body);
            }

            try {
                const response = await fetch(url, config);
                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error?.message || 'Request failed');
                }

                return data;
            } catch (error) {
                console.error('Request error:', error);
                throw error;
            }
        },

        /**
         * Format date to DD/MM/YYYY
         * @param {Date|string} date Date to format
         * @returns {string}
         */
        formatDate(date) {
            const d = new Date(date);
            const day = String(d.getDate()).padStart(2, '0');
            const month = String(d.getMonth() + 1).padStart(2, '0');
            const year = d.getFullYear();

            return `${day}/${month}/${year}`;
        },

        /**
         * Format date time to DD/MM/YYYY HH:MM
         * @param {Date|string} date Date to format
         * @returns {string}
         */
        formatDateTime(date) {
            const d = new Date(date);
            const day = String(d.getDate()).padStart(2, '0');
            const month = String(d.getMonth() + 1).padStart(2, '0');
            const year = d.getFullYear();
            const hours = String(d.getHours()).padStart(2, '0');
            const minutes = String(d.getMinutes()).padStart(2, '0');

            return `${day}/${month}/${year} ${hours}:${minutes}`;
        },

        /**
         * Debounce function
         * @param {Function} func Function to debounce
         * @param {number} wait Wait time in ms
         * @returns {Function}
         */
        debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        },

        /**
         * Throttle function
         * @param {Function} func Function to throttle
         * @param {number} limit Limit in ms
         * @returns {Function}
         */
        throttle(func, limit) {
            let inThrottle;
            return function (...args) {
                if (!inThrottle) {
                    func.apply(this, args);
                    inThrottle = true;
                    setTimeout(() => (inThrottle = false), limit);
                }
            };
        }
    };

    /**
     * Wait for DOM to be ready
     */
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => App.init());
    } else {
        App.init();
    }

    /**
     * Expose App object globally
     */
    window.SciBono = App;
})();
