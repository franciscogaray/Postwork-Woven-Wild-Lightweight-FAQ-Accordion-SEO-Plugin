document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('.ww-faq-question');

    buttons.forEach(button => {
        button.addEventListener('click', () => {
            const isExpanded = button.getAttribute('aria-expanded') === 'true';
            const answer = button.nextElementSibling;

            button.setAttribute('aria-expanded', !isExpanded);
            answer.hidden = isExpanded;
            
            // Toggle icon
            button.querySelector('.ww-faq-icon').textContent = isExpanded ? '+' : '-';
        });
    });
});