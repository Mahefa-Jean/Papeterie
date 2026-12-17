// inscription.js
function validerFormulaireInscription(form) {
    const fullNameInput = form.querySelector('#full_name');
    const emailInput = form.querySelector('#email');
    const addressInput = form.querySelector('#address');
    const phoneInput = form.querySelector('#phone');
    const passwordInput = form.querySelector('#password');
    const confirmInput = form.querySelector('#password_confirm');

    let isValid = true;

    const setError = (input, message) => {
        const errorEl = form.querySelector(`#err-${input.id}`);
        if (message) {
            input.classList.add('is-invalid');
            if (errorEl) errorEl.textContent = message;
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
            if (errorEl) errorEl.textContent = '';
        }
    };

    // 1. Validation nom et prénom
    const fullName = fullNameInput.value.trim();
    const nameParts = fullName.split(/\s+/).filter(Boolean);
    if (fullName.length < 3 || nameParts.length < 2) {
        setError(fullNameInput, 'Indiquez votre prénom et votre nom (au moins 2 mots).');
    } else {
        setError(fullNameInput, '');
    }

    // 2. Validation e-mail
    const email = emailInput.value.trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    if (!emailRegex.test(email)) {
        setError(emailInput, 'Entrez une adresse e-mail valide.');
    } else {
        setError(emailInput, '');
    }

    // 3. Validation adresse
    const address = addressInput.value.trim();
    if (address.length < 4) {
        setError(addressInput, 'Entrez une adresse complète.');
    } else {
        setError(addressInput, '');
    }

    // 4. Validation téléphone (chiffres, espaces, +, -, parenthèses, min. 8 chiffres)
    const phone = phoneInput.value.trim();
    const digitsCount = (phone.match(/\d/g) || []).length;
    const phoneRegex = /^[+\d][\d\s().-]{6,20}$/;
    if (!phoneRegex.test(phone) || digitsCount < 8) {
        setError(phoneInput, 'Entrez un numéro de téléphone valide (au moins 8 chiffres).');
    } else {
        setError(phoneInput, '');
    }

    // 5. Validation mot de passe (long, complexe, lettres + chiffres)
    const password = passwordInput.value;
    const hasLetter = /[A-Za-z]/.test(password);
    const hasNumber = /\d/.test(password);
    if (password.length < 8 || !hasLetter || !hasNumber) {
        setError(
            passwordInput,
            'Le mot de passe doit contenir au moins 8 caractères, des lettres et des chiffres.'
        );
    } else {
        setError(passwordInput, '');
    }

    // 6. Validation confirmation mot de passe
    const confirmPassword = confirmInput.value;
    if (!confirmPassword || confirmPassword !== password) {
        setError(confirmInput, 'La confirmation doit être identique au mot de passe.');
    } else {
        setError(confirmInput, '');
    }

    return isValid;
}

document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('#inscriptionForm');
    if (!form) return;

    form.addEventListener('submit', (event) => {
        if (!validerFormulaireInscription(form)) {
            event.preventDefault();
        }
    });

    form.querySelectorAll('input').forEach((input) => {
        input.addEventListener('input', () => {
            if (input.classList.contains('is-invalid')) {
                validerFormulaireInscription(form);
            }
        });
    });
});