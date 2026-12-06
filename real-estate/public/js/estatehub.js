document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm('Delete this property listing? This cannot be undone.')) {
            event.preventDefault();
        }
    });
});
