// resources/js/pages/boutique.js

const initShopPage = () => {
  const page = document.querySelector('[data-shop-page]');

  if (!page) {
    return;
  }

  const products = [...page.querySelectorAll('[data-shop-product]')];
  const filterButtons = [...page.querySelectorAll('[data-shop-filter]')];
  const searchInput = page.querySelector('[data-shop-search]');
  const emptyState = page.querySelector('[data-shop-empty]');
  const toast = page.querySelector('[data-shop-toast]');
  const toastMessage = page.querySelector('[data-shop-toast-message]');

  let activeCategory = 'all';
  let searchTerm = '';
  let toastTimeout;

  const showToast = (message) => {
    if (!toast || !toastMessage) {
      return;
    }

    window.clearTimeout(toastTimeout);

    toastMessage.textContent = message;
    toast.hidden = false;

    toastTimeout = window.setTimeout(() => {
      toast.hidden = true;
    }, 3000);
  };

  const normalize = (value) =>
    value
      .toLocaleLowerCase('fr')
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '');

  const updateProducts = () => {
    let visibleCount = 0;
    const normalizedTerm = normalize(searchTerm.trim());

    products.forEach((product) => {
      const category = product.dataset.category || '';
      const searchableText = normalize(product.dataset.search || '');

      const categoryMatches =
        activeCategory === 'all' || category === activeCategory;

      const searchMatches =
        !normalizedTerm || searchableText.includes(normalizedTerm);

      const isVisible = categoryMatches && searchMatches;

      product.hidden = !isVisible;

      if (isVisible) {
        visibleCount += 1;
      }
    });

    if (emptyState) {
      emptyState.hidden = visibleCount !== 0;
    }
  };

  filterButtons.forEach((button) => {
    button.addEventListener('click', () => {
      activeCategory = button.dataset.shopFilter || 'all';

      filterButtons.forEach((item) => {
        item.classList.toggle('is-active', item === button);
      });

      updateProducts();
    });
  });

  if (searchInput) {
    searchInput.addEventListener('input', () => {
      searchTerm = searchInput.value;
      updateProducts();
    });
  }

  page.querySelectorAll('.mk-shop-card__button').forEach((link) => {
    link.addEventListener('click', () => {
      const productName = link
        .closest('[data-shop-product]')
        ?.querySelector('h3')
        ?.textContent
        ?.trim();

      if (productName) {
        showToast(`Ouverture du produit : ${productName}`);
      }
    });
  });
};

document.addEventListener('DOMContentLoaded', initShopPage);
