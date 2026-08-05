// resources/js/pages/legal.js

const initLegalPages = () => {
  const page = document.querySelector('[data-legal-page]');

  if (!page) {
    return;
  }

  const links = [...page.querySelectorAll('[data-legal-link]')];
  const sections = [...page.querySelectorAll('[data-legal-section]')];
  const printButton = page.querySelector('[data-legal-print]');

  printButton?.addEventListener('click', () => window.print());

  if (!('IntersectionObserver' in window)) {
    return;
  }

  const observer = new IntersectionObserver(
    (entries) => {
      const active = entries
        .filter((entry) => entry.isIntersecting)
        .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];

      if (!active) {
        return;
      }

      links.forEach((link) => {
        link.classList.toggle(
          'is-active',
          link.getAttribute('href') === `#${active.target.id}`,
        );
      });
    },
    {
      rootMargin: '-20% 0px -65% 0px',
      threshold: [0.1, 0.35, 0.6],
    },
  );

  sections.forEach((section) => observer.observe(section));
};

document.addEventListener('DOMContentLoaded', initLegalPages);
