const normalizeWikiText = (value = '') =>
  value
    .toLocaleLowerCase('fr')
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '');

const initWikiSearch = () => {
  const page = document.querySelector('[data-wiki]');

  if (!page) {
    return;
  }

  const input = page.querySelector('[data-wiki-search]');
  const clearButton = page.querySelector('[data-wiki-search-clear]');
  const summary = page.querySelector('[data-wiki-search-summary]');
  const countElement = page.querySelector('[data-wiki-search-count]');

  if (!input) {
    return;
  }

  const items = [...page.querySelectorAll('[data-wiki-search-item]')];

  const updateSearch = () => {
    const term = normalizeWikiText(input.value.trim());
    let visibleCount = 0;

    items.forEach((item) => {
      const searchable = normalizeWikiText(item.dataset.search || item.textContent);
      const visible = !term || searchable.includes(term);

      item.hidden = !visible;

      if (visible && term) {
        visibleCount += 1;
      }
    });

    if (clearButton) {
      clearButton.hidden = !term;
    }

    if (summary && countElement) {
      summary.hidden = !term;
      countElement.textContent = String(visibleCount);
    }
  };

  input.addEventListener('input', updateSearch);

  clearButton?.addEventListener('click', () => {
    input.value = '';
    input.focus();
    updateSearch();
  });

  document.addEventListener('keydown', (event) => {
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
      event.preventDefault();
      input.focus();
    }

    if (event.key === 'Escape' && document.activeElement === input) {
      input.value = '';
      updateSearch();
      input.blur();
    }
  });
};

document.addEventListener('DOMContentLoaded', initWikiSearch);
