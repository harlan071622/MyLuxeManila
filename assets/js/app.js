document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-demo-action="inquire"]').forEach((button) => {
        button.addEventListener('click', () => {
            const originalLabel = button.textContent;
            button.textContent = 'Inquiry noted';
            button.classList.add('button--lime');
            button.classList.remove('button--dark');

            window.setTimeout(() => {
                button.textContent = originalLabel;
                button.classList.remove('button--lime');
                button.classList.add('button--dark');
            }, 2200);
        });
    });
});
