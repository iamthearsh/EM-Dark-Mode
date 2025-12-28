/**
 * EM Dark Mode - Frontend JavaScript
 * Handles dark mode toggle with localStorage persistence
 */

(function() {
    'use strict';

    const STORAGE_KEY = 'em-dark-mode';
    
    /**
     * Initialize dark mode
     */
    function init() {
        const settings = window.emDarkMode || {};
        const respectSystem = settings.respectSystem === '1';
        const defaultMode = settings.defaultMode || 'light';
        
        // Check stored preference first
        let storedMode = localStorage.getItem(STORAGE_KEY);
        
        if (storedMode) {
            // Use stored preference
            applyMode(storedMode === 'dark');
        } else if (respectSystem && window.matchMedia) {
            // Check system preference
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            applyMode(prefersDark);
            
            // Listen for system preference changes
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e) {
                if (!localStorage.getItem(STORAGE_KEY)) {
                    applyMode(e.matches);
                }
            });
        } else {
            // Use default mode
            applyMode(defaultMode === 'dark');
        }
        
        // Setup toggle button
        setupToggle();
    }
    
    /**
     * Apply dark or light mode
     */
    function applyMode(isDark) {
        if (isDark) {
            document.body.classList.add('em-dark-mode');
        } else {
            document.body.classList.remove('em-dark-mode');
        }
    }
    
    /**
     * Setup toggle button click handler
     */
    function setupToggle() {
        const toggle = document.getElementById('em-dark-mode-toggle');
        
        if (!toggle) {
            return;
        }
        
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            
            const isDark = document.body.classList.toggle('em-dark-mode');
            
            // Store preference
            localStorage.setItem(STORAGE_KEY, isDark ? 'dark' : 'light');
            
            // Dispatch custom event for other scripts to listen
            document.dispatchEvent(new CustomEvent('em-dark-mode-change', {
                detail: { isDark: isDark }
            }));
        });
        
        // Keyboard accessibility
        toggle.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggle.click();
            }
        });
    }
    
    /**
     * Public API
     */
    window.EMDarkMode = {
        /**
         * Enable dark mode
         */
        enable: function() {
            applyMode(true);
            localStorage.setItem(STORAGE_KEY, 'dark');
        },
        
        /**
         * Disable dark mode
         */
        disable: function() {
            applyMode(false);
            localStorage.setItem(STORAGE_KEY, 'light');
        },
        
        /**
         * Toggle dark mode
         */
        toggle: function() {
            const isDark = document.body.classList.toggle('em-dark-mode');
            localStorage.setItem(STORAGE_KEY, isDark ? 'dark' : 'light');
            return isDark;
        },
        
        /**
         * Check if dark mode is active
         */
        isDark: function() {
            return document.body.classList.contains('em-dark-mode');
        },
        
        /**
         * Clear stored preference
         */
        reset: function() {
            localStorage.removeItem(STORAGE_KEY);
        }
    };
    
    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
    
})();
