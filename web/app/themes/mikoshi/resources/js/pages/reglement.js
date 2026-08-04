// resources/js/pages/reglement.js

const initRulesPage = () => {
  const page = document.querySelector('[data-rules-page]');

  if (!page) {
    return;
  }

  const cards = [...page.querySelectorAll('[data-rule-card]')];
  const links = [...page.querySelectorAll('[data-rule-link]')];
  const searchInput = page.querySelector('[data-rules-search]');
  const emptyState = page.querySelector('[data-rules-empty]');

  cards.forEach((card) => {
    const toggle = card.querySelector('[data-rule-toggle]');
    const content = card.querySelector('[data-rule-content]');

    if (!toggle || !content) {
      return;
    }

    toggle.addEventListener('click', () => {
      const isExpanded = toggle.getAttribute('aria-expanded') === 'true';

      toggle.setAttribute('aria-expanded', String(!isExpanded));
      content.hidden = isExpanded;
    });
  });

  if (searchInput) {
    searchInput.addEventListener('input', () => {
      const term = searchInput.value.trim().toLocaleLowerCase('fr');
      let visibleCount = 0;

      cards.forEach((card) => {
        const searchableText = (card.dataset.search || '')
          .toLocaleLowerCase('fr');

        const isVisible = !term || searchableText.includes(term);

        card.hidden = !isVisible;

        if (isVisible) {
          visibleCount += 1;
        }
      });

      if (emptyState) {
        emptyState.hidden = visibleCount !== 0;
      }
    });
  }

  const observedCards = cards.filter((card) => card.id);

  if ('IntersectionObserver' in window && observedCards.length > 0) {
    const observer = new IntersectionObserver(
      (entries) => {
        const visibleEntries = entries
          .filter((entry) => entry.isIntersecting)
          .sort((a, b) => b.intersectionRatio - a.intersectionRatio);

        if (visibleEntries.length === 0) {
          return;
        }

        const activeId = visibleEntries[0].target.id;

        links.forEach((link) => {
          link.classList.toggle(
            'is-active',
            link.getAttribute('href') === `#${activeId}`,
          );
        });
      },
      {
        rootMargin: '-20% 0px -65% 0px',
        threshold: [0.1, 0.3, 0.6],
      },
    );

    observedCards.forEach((card) => observer.observe(card));
  }

  links.forEach((link) => {
    link.addEventListener('click', () => {
      links.forEach((item) => item.classList.remove('is-active'));
      link.classList.add('is-active');
    });
  });
};

document.addEventListener('DOMContentLoaded', initRulesPage);
