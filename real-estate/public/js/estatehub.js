document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm('Delete this property listing? This cannot be undone.')) {
            event.preventDefault();
        }
    });
});

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const targetId = button.getAttribute('data-password-toggle');
        const input = targetId ? document.getElementById(targetId) : null;
        if (!input) {
            return;
        }

        const reveal = input.type === 'password';
        input.type = reveal ? 'text' : 'password';

        const nextLabel = reveal
            ? (button.getAttribute('data-hide-label') || 'Hide password')
            : (button.getAttribute('data-show-label') || 'Show password');

        button.setAttribute('aria-pressed', String(reveal));
        button.setAttribute('aria-label', nextLabel);
        button.setAttribute('title', nextLabel);

        const showIcon = button.querySelector('[data-eye-show]');
        const hideIcon = button.querySelector('[data-eye-hide]');
        if (showIcon) {
            showIcon.classList.toggle('d-none', reveal);
        }
        if (hideIcon) {
            hideIcon.classList.toggle('d-none', !reveal);
        }
    });
});

document.querySelectorAll('[data-match-password]').forEach((confirmInput) => {
    const sourceId = confirmInput.getAttribute('data-match-password');
    const sourceInput = sourceId ? document.getElementById(sourceId) : null;
    if (!sourceInput) {
        return;
    }

    const syncPasswordMatch = () => {
        if (confirmInput.value && confirmInput.value !== sourceInput.value) {
            confirmInput.setCustomValidity('Passwords do not match.');
        } else {
            confirmInput.setCustomValidity('');
        }
    };

    sourceInput.addEventListener('input', syncPasswordMatch);
    confirmInput.addEventListener('input', syncPasswordMatch);
});

document.querySelectorAll('[data-require-non-blank]').forEach((field) => {
    const syncNonBlank = () => {
        if (field.value.length > 0 && field.value.trim().length === 0) {
            field.setCustomValidity('This field cannot be blank.');
        } else {
            field.setCustomValidity('');
        }
    };

    field.addEventListener('input', syncNonBlank);
});
