document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('sinauLoginForm');
    const loginInput = document.getElementById('login');
    const passwordInput = document.getElementById('password');
    const togglePasswordBtn = document.getElementById('togglePasswordBtn');
    const togglePasswordIcon = document.getElementById('togglePasswordIcon');
    const submitBtn = document.getElementById('loginSubmitBtn');
    const submitBtnText = document.getElementById('loginSubmitText');
    const submitBtnSpinner = document.getElementById('loginSubmitSpinner');

    if (togglePasswordBtn && passwordInput && togglePasswordIcon) {
        togglePasswordBtn.addEventListener('click', () => {
            const isHidden = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isHidden ? 'text' : 'password');
            togglePasswordBtn.setAttribute('aria-pressed', String(isHidden));
            togglePasswordBtn.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
            );

            togglePasswordIcon.classList.toggle('bi-eye', !isHidden);
            togglePasswordIcon.classList.toggle('bi-eye-slash', isHidden);
        });
    }

    if (loginForm) {
        loginForm.addEventListener('submit', (event) => {
            const hasLoginValue = loginInput && loginInput.value.trim() !== '';
            const hasPasswordValue = passwordInput && passwordInput.value !== '';

            if (!hasLoginValue || !hasPasswordValue || !loginForm.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                loginForm.classList.add('was-validated');

                if (!hasLoginValue && loginInput) {
                    loginInput.focus();
                } else if (!hasPasswordValue && passwordInput) {
                    passwordInput.focus();
                }
                return;
            }

            if (submitBtn) {
                submitBtn.disabled = true;
            }
            if (submitBtnSpinner) {
                submitBtnSpinner.classList.remove('d-none');
            }
            if (submitBtnText) {
                submitBtnText.textContent = 'MEMPROSES...';
            }
        });
    }
});
