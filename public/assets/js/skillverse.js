document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-sv-confirm]').forEach(function (element) {
        element.addEventListener('click', function (event) {
            const message = element.getAttribute('data-sv-confirm') || 'Are you sure?';
            if (!window.confirm(message)) event.preventDefault();
        });
    });
});
