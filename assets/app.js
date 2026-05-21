/**
 * Crypto SuperApp - JavaScript
 * Interactive features: copy, notifications, sidebar, etc
 */

// ==================== Utility Functions ====================

/**
 * Copy text to clipboard
 * @param {string} elementId - ID of element containing text to copy
 * @param {string} text - Text to copy
 */
function copyToClipboard(elementId, text) {
    // Fallback untuk browser lama
    if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(() => {
            showToast('Copied to clipboard!', 'success');
        }).catch(() => {
            fallbackCopy(text);
        });
    } else {
        fallbackCopy(text);
    }
}

/**
 * Fallback copy method untuk browser lama
 * @param {string} text - Text to copy
 */
function fallbackCopy(text) {
    const textArea = document.createElement('textarea');
    textArea.value = text;
    document.body.appendChild(textArea);
    textArea.select();
    
    try {
        document.execCommand('copy');
        showToast('Copied to clipboard!', 'success');
    } catch (err) {
        showToast('Failed to copy', 'error');
    }
    
    document.body.removeChild(textArea);
}

/**
 * Show toast notification
 * @param {string} message - Message to display
 * @param {string} type - Type: success, error, info
 * @param {number} duration - Duration in ms (default: 3000)
 */
function showToast(message, type = 'info', duration = 3000) {
    const toast = document.getElementById('toast');
    const toastMessage = document.getElementById('toast-message');
    const toastIcon = document.getElementById('toast-icon');
    
    // Set icon based on type
    switch(type) {
        case 'success':
            toastIcon.textContent = '✓';
            toastIcon.style.color = '#10b981';
            break;
        case 'error':
            toastIcon.textContent = '✕';
            toastIcon.style.color = '#ef4444';
            break;
        case 'warning':
            toastIcon.textContent = '⚠';
            toastIcon.style.color = '#f59e0b';
            break;
        default:
            toastIcon.textContent = 'ℹ';
            toastIcon.style.color = '#06b6d4';
    }
    
    toastMessage.textContent = message;
    
    // Show toast
    toast.style.transform = 'translateX(0)';
    toast.style.display = 'block';
    
    // Auto hide
    setTimeout(() => {
        toast.style.transform = 'translateX(400px)';
        setTimeout(() => {
            toast.style.display = 'none';
        }, 300);
    }, duration);
}

/**
 * Close toast manually
 */
function closeToast() {
    const toast = document.getElementById('toast');
    toast.style.transform = 'translateX(400px)';
    setTimeout(() => {
        toast.style.display = 'none';
    }, 300);
}

// ==================== Sidebar Functions ====================

/**
 * Toggle sidebar visibility on mobile
 */
function setupSidebarToggle() {
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
        });
        
        // Close sidebar when clicking outside
        document.addEventListener('click', (e) => {
            if (!sidebar.contains(e.target) && e.target !== sidebarToggle) {
                sidebar.classList.add('-translate-x-full');
            }
        });
    }
}

// ==================== Form Validation ====================

/**
 * Validate email
 * @param {string} email - Email to validate
 * @returns {boolean}
 */
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Validate strong password
 * @param {string} password - Password to validate
 * @returns {object} - {valid: boolean, score: number}
 */
function validatePassword(password) {
    let score = 0;
    
    if (password.length >= 8) score++;
    if (password.length >= 12) score++;
    if (/[a-z]/.test(password)) score++;
    if (/[A-Z]/.test(password)) score++;
    if (/[0-9]/.test(password)) score++;
    if (/[!@#$%^&*()_+\-=\[\]{}|;:,.<>?]/.test(password)) score++;
    
    return {
        valid: score >= 4,
        score: score
    };
}

// ==================== Number Formatting ====================

/**
 * Format large numbers
 * @param {number} num - Number to format
 * @returns {string}
 */
function formatNumber(num) {
    return num.toLocaleString('en-US');
}

/**
 * Format bytes to readable size
 * @param {number} bytes - Bytes to format
 * @returns {string}
 */
function formatBytes(bytes) {
    if (bytes === 0) return '0 Bytes';
    
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}

// ==================== String Utilities ====================

/**
 * Sanitize string (XSS prevention)
 * @param {string} str - String to sanitize
 * @returns {string}
 */
function sanitizeString(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

/**
 * Generate random string
 * @param {number} length - Length of string
 * @param {string} charset - Character set to use
 * @returns {string}
 */
function generateRandomString(length, charset = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') {
    let result = '';
    for (let i = 0; i < length; i++) {
        result += charset.charAt(Math.floor(Math.random() * charset.length));
    }
    return result;
}

// ==================== Hex/Binary Conversion ====================

/**
 * Convert text to hex
 * @param {string} text - Text to convert
 * @returns {string}
 */
function textToHex(text) {
    let result = '';
    for (let i = 0; i < text.length; i++) {
        result += text.charCodeAt(i).toString(16).padStart(2, '0');
    }
    return result;
}

/**
 * Convert hex to text
 * @param {string} hex - Hex string to convert
 * @returns {string}
 */
function hexToText(hex) {
    let result = '';
    for (let i = 0; i < hex.length; i += 2) {
        result += String.fromCharCode(parseInt(hex.substr(i, 2), 16));
    }
    return result;
}

/**
 * Convert text to binary
 * @param {string} text - Text to convert
 * @returns {string}
 */
function textToBinary(text) {
    let result = '';
    for (let i = 0; i < text.length; i++) {
        result += text.charCodeAt(i).toString(2).padStart(8, '0');
    }
    return result;
}

/**
 * Convert binary to text
 * @param {string} binary - Binary string to convert
 * @returns {string}
 */
function binaryToText(binary) {
    return binary.split(/(.{8})/).filter(Boolean).map(byte => {
        return String.fromCharCode(parseInt(byte, 2));
    }).join('');
}

// ==================== DOM Helpers ====================

/**
 * Get all elements by selector
 * @param {string} selector - CSS selector
 * @returns {NodeList}
 */
function $$(selector) {
    return document.querySelectorAll(selector);
}

/**
 * Get single element by selector
 * @param {string} selector - CSS selector
 * @returns {Element}
 */
function $(selector) {
    return document.querySelector(selector);
}

/**
 * Add class to element
 * @param {Element} el - Element
 * @param {string} className - Class name
 */
function addClass(el, className) {
    el.classList.add(className);
}

/**
 * Remove class from element
 * @param {Element} el - Element
 * @param {string} className - Class name
 */
function removeClass(el, className) {
    el.classList.remove(className);
}

/**
 * Toggle class on element
 * @param {Element} el - Element
 * @param {string} className - Class name
 */
function toggleClass(el, className) {
    el.classList.toggle(className);
}

// ==================== Local Storage Helpers ====================

/**
 * Save to localStorage
 * @param {string} key - Key
 * @param {*} value - Value (will be JSON stringified)
 */
function saveToStorage(key, value) {
    try {
        localStorage.setItem(key, JSON.stringify(value));
        return true;
    } catch (e) {
        console.error('Storage error:', e);
        return false;
    }
}

/**
 * Load from localStorage
 * @param {string} key - Key
 * @param {*} defaultValue - Default value if key not found
 * @returns {*}
 */
function loadFromStorage(key, defaultValue = null) {
    try {
        const value = localStorage.getItem(key);
        return value ? JSON.parse(value) : defaultValue;
    } catch (e) {
        console.error('Storage error:', e);
        return defaultValue;
    }
}

/**
 * Remove from localStorage
 * @param {string} key - Key
 */
function removeFromStorage(key) {
    try {
        localStorage.removeItem(key);
    } catch (e) {
        console.error('Storage error:', e);
    }
}

// ==================== Performance Monitoring ====================

/**
 * Measure function execution time
 * @param {Function} fn - Function to measure
 * @returns {number} - Execution time in ms
 */
function measurePerformance(fn) {
    const start = performance.now();
    fn();
    const end = performance.now();
    return end - start;
}

/**
 * Debounce function execution
 * @param {Function} fn - Function to debounce
 * @param {number} delay - Delay in ms
 * @returns {Function}
 */
function debounce(fn, delay = 300) {
    let timeoutId = null;
    return function(...args) {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => fn.apply(this, args), delay);
    };
}

/**
 * Throttle function execution
 * @param {Function} fn - Function to throttle
 * @param {number} limit - Limit in ms
 * @returns {Function}
 */
function throttle(fn, limit = 100) {
    let lastRun = 0;
    return function(...args) {
        const now = Date.now();
        if (now - lastRun >= limit) {
            fn.apply(this, args);
            lastRun = now;
        }
    };
}

// ==================== Page Initialization ====================

/**
 * Initialize when DOM is ready
 */
document.addEventListener('DOMContentLoaded', () => {
    console.log('🚀 Crypto SuperApp initialized');
    
    // Setup sidebar toggle
    setupSidebarToggle();
    
    // Add fade-in to content
    document.querySelectorAll('main').forEach(el => {
        el.classList.add('fade-in');
    });
    
    // Add scroll animation to elements
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-up');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('.glass').forEach(el => {
        observer.observe(el);
    });
});

// ==================== Export for Console ====================

// Log available utilities
console.log('%cCrypto SuperApp Utilities Available:', 'color: #06b6d4; font-weight: bold; font-size: 14px;');
console.log('%ccopyToClipboard, showToast, sanitizeString, textToHex, hexToText', 'color: #8b5cf6;');
console.log('%cUse these functions in console or your scripts', 'color: #06b6d4; font-style: italic;');

// Health check
console.log('%c✓ System ready', 'color: #10b981; font-weight: bold;');
