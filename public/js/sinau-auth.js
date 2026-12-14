document.addEventListener('DOMContentLoaded', () => {
    const toggleButtons = document.querySelectorAll('[data-toggle-password]');

    toggleButtons.forEach((btn) => {
        const targetId = btn.getAttribute('data-toggle-password');
        const input = targetId ? document.getElementById(targetId) : null;
        const icon = btn.querySelector('i');

        if (!input || !icon) {
            return;
        }

        btn.addEventListener('click', () => {
            const isHidden = input.getAttribute('type') === 'password';
            input.setAttribute('type', isHidden ? 'text' : 'password');
            btn.setAttribute('aria-pressed', String(isHidden));
            btn.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
            );

            icon.classList.toggle('bi-eye', !isHidden);
            icon.classList.toggle('bi-eye-slash', isHidden);
        });
    });

    // Fallback support untuk tombol toggle password lama di login
    const legacyToggleBtn = document.getElementById('togglePasswordBtn');
    if (legacyToggleBtn && !legacyToggleBtn.hasAttribute('data-toggle-password')) {
        const passwordInput = document.getElementById('password');
        const togglePasswordIcon = document.getElementById('togglePasswordIcon');

        if (passwordInput && togglePasswordIcon) {
            legacyToggleBtn.addEventListener('click', () => {
                const isHidden = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isHidden ? 'text' : 'password');
                legacyToggleBtn.setAttribute('aria-pressed', String(isHidden));
                legacyToggleBtn.setAttribute(
                    'aria-label',
                    isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
                );

                togglePasswordIcon.classList.toggle('bi-eye', !isHidden);
                togglePasswordIcon.classList.toggle('bi-eye-slash', isHidden);
            });
        }
    }

    const authForms = document.querySelectorAll('form[data-sinau-auth-form], #sinauLoginForm');

    authForms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            const requiredInputs = form.querySelectorAll('input[required]');
            let firstInvalid = null;

            requiredInputs.forEach((input) => {
                if (input.value.trim() === '' && !firstInvalid) {
                    firstInvalid = input;
                }
            });

            if (firstInvalid || !form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                form.classList.add('was-validated');

                if (firstInvalid) {
                    firstInvalid.focus();
                } else {
                    const invalidEl = form.querySelector(':invalid');
                    if (invalidEl) {
                        invalidEl.focus();
                    }
                }
                return;
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            const spinner = submitBtn ? submitBtn.querySelector('.spinner-border') : null;
            const textEl = submitBtn ? submitBtn.querySelector('[data-loading-text]') : null;

            if (submitBtn) {
                submitBtn.disabled = true;
            }
            if (spinner) {
                spinner.classList.remove('d-none');
            }
            if (textEl) {
                textEl.textContent = textEl.getAttribute('data-loading-text') || 'MEMPROSES...';
            } else {
                const legacyText = document.getElementById('loginSubmitText');
                if (legacyText && form.id === 'sinauLoginForm') {
                    legacyText.textContent = 'MEMPROSES...';
                }
            }
        });
    });

    // Interaktif buka/tutup Sidebar Desktop pada Dashboard
    const desktopSidebar = document.getElementById('desktopSidebar');
    const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
    const sidebarStorageKey = 'sinau_sidebar_collapsed';

    if (desktopSidebar && sidebarToggleBtn) {
        const applySidebarState = (collapsed) => {
            desktopSidebar.classList.toggle('is-collapsed', collapsed);
            sidebarToggleBtn.setAttribute('aria-expanded', String(!collapsed));
            sidebarToggleBtn.setAttribute(
                'title',
                collapsed ? 'Buka sidebar navigasi' : 'Tutup sidebar navigasi'
            );
        };

        try {
            const savedState = localStorage.getItem(sidebarStorageKey) === 'true';
            applySidebarState(savedState);
        } catch (e) {
            // Abaikan jika localStorage tidak tersedia
        }

        sidebarToggleBtn.addEventListener('click', () => {
            const nextCollapsed = !desktopSidebar.classList.contains('is-collapsed');
            applySidebarState(nextCollapsed);
            try {
                localStorage.setItem(sidebarStorageKey, String(nextCollapsed));
            } catch (e) {
                // Abaikan jika localStorage tidak tersedia
            }
        });
    }
});
