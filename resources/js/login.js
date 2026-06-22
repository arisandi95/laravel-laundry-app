/**
 * Login Page Entry Point
 * 
 * Entry point for the immersive login experience.
 * Handles lazy-loading Three.js, lifecycle management,
 * mobile detection, and accessibility.
 */

import './../css/login.css';

document.addEventListener('DOMContentLoaded', () => {
    const loadingEl = document.getElementById('login-loading');
    const threeContainer = document.getElementById('three-container');
    const loginForm = document.querySelector('.login-form');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const submitBtn = document.querySelector('.btn-login');

    let bgInstance = null;
    let isDestroyed = false;

    /**
     * Lazy-load and initialize Three.js background
     */
    async function initThreeBackground() {
        if (isDestroyed) return;
        
        try {
            const { initLaundryBackground } = await import(
                /* webpackChunkName: "three-bg" */
                /* webpackPrefetch: true */
                './three/login-background.js'
            );
            
            if (isDestroyed) return;
            
            const instance = initLaundryBackground(threeContainer);
            bgInstance = instance.init();
            
            // Hide loading screen after render
            if (loadingEl) {
                loadingEl.classList.add('hidden');
                // Remove from DOM after transition
                setTimeout(() => {
                    if (loadingEl && loadingEl.parentNode) {
                        loadingEl.parentNode.removeChild(loadingEl);
                    }
                }, 700);
            }
        } catch (err) {
            console.warn('Three.js background failed to load:', err);
            // Graceful fallback: hide loading, show plain dark bg
            if (loadingEl) {
                loadingEl.classList.add('hidden');
                setTimeout(() => {
                    if (loadingEl && loadingEl.parentNode) {
                        loadingEl.parentNode.removeChild(loadingEl);
                    }
                }, 700);
            }
            if (threeContainer) {
                threeContainer.style.display = 'none';
            }
        }
    }

    /**
     * Cleanup Three.js on page navigate away (SPA-like behavior)
     */
    function cleanup() {
        isDestroyed = true;
        if (bgInstance && bgInstance.destroy) {
            bgInstance.destroy();
            bgInstance = null;
        }
    }

    // --- Initialize ---
    // Delay Three.js load slightly to prioritize form rendering
    const loadDelay = window.innerWidth < 768 ? 500 : 100;
    const initTimer = setTimeout(() => {
        initThreeBackground();
    }, loadDelay);

    // --- Form Interaction Enhancements ---

    // Button loading state on submit
    if (loginForm && submitBtn) {
        loginForm.addEventListener('submit', () => {
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
            const textSpan = submitBtn.querySelector('.btn-text');
            if (textSpan) {
                textSpan.textContent = 'Signing in...';
            }
        });
    }

    // Remove error styling on input focus
    [emailInput, passwordInput].forEach(input => {
        if (input) {
            input.addEventListener('focus', () => {
                input.classList.remove('error');
            });
        }
    });

    // Auto-focus email field
    if (emailInput && !emailInput.value) {
        setTimeout(() => emailInput.focus(), 300);
    }

    // --- Cleanup on page unload ---
    window.addEventListener('beforeunload', cleanup);
    
    // Also cleanup when navigating via Livewire/Inertia/Turbolinks
    document.addEventListener('turbolinks:before-visit', cleanup);
    document.addEventListener('livewire:navigating', cleanup);

    // Expose for manual cleanup if needed
    window.__loginCleanup = cleanup;
});