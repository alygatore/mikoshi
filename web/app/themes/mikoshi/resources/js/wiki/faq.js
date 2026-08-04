const initWikiFaq = () => {
  document.querySelectorAll('[data-faq-toggle]').forEach((button) => {
    const content = button.parentElement?.querySelector('[data-faq-content]');

    if (!content) {
      return;
    }

    button.addEventListener('click', () => {
      const expanded = button.getAttribute('aria-expanded') === 'true';

      button.setAttribute('aria-expanded', String(!expanded));
      content.hidden = expanded;
    });
  });
};

document.addEventListener('DOMContentLoaded', initWikiFaq);
