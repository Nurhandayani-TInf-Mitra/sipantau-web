// ==============================
// TAMPILKAN / SEMBUNYIKAN PASSWORD
// ==============================

const togglePassword = document.getElementById('togglePassword');
const passwordInput = document.getElementById('password');
const eyeIcon = document.getElementById('eyeIcon');

if (togglePassword) {
    togglePassword.addEventListener('click', function () {

        const passwordTersembunyi =
            passwordInput.type === 'password';

        passwordInput.type =
            passwordTersembunyi ? 'text' : 'password';

        eyeIcon.classList.toggle(
            'bi-eye-fill',
            passwordTersembunyi
        );

        eyeIcon.classList.toggle(
            'bi-eye-slash-fill',
            !passwordTersembunyi
        );

        togglePassword.setAttribute(
            'aria-label',
            passwordTersembunyi
                ? 'Sembunyikan password'
                : 'Tampilkan password'
        );
    });
}


// ==============================
// LUPA PASSWORD
// ==============================

const forgotPassword = document.getElementById('forgotPassword');

if (forgotPassword) {
    forgotPassword.addEventListener('click', function (event) {
        event.preventDefault();
        alert(
            'Untuk mengatur ulang password, silakan hubungi Admin sekolah.'
        );
    });
}