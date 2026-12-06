document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm('Delete this property listing? This cannot be undone.')) {
            event.preventDefault();
        }
    });
});

const propertyImage = document.querySelector('#property_image[data-max-bytes]');

if (propertyImage) {
    const limit = Number(propertyImage.dataset.maxBytes);
    const maxMegabytes = (limit / 1048576).toFixed(2);

    propertyImage.addEventListener('change', () => {
        const image = propertyImage.files[0];
        const error = image && image.size > limit
            ? 'Choose an image up to ' + maxMegabytes + ' MB on this server.'
            : '';

        propertyImage.setCustomValidity(error);
        if (error) {
            propertyImage.reportValidity();
        }
    });
}
