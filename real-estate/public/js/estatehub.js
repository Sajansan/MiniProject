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
