const initMikoshiHomepage = () => {
  const root = document.querySelector('[data-mikoshi-home]');

  if (!root || root.dataset.initialized === 'true') {
    return;
  }

  root.dataset.initialized = 'true';

  const menuToggle = root.querySelector('[data-menu-toggle]');
  const mobileMenu = root.querySelector('[data-mobile-menu]');
  const toast = root.querySelector('[data-toast]');
  let toastTimer;

  const showToast = (message) => {
    if (!toast) return;

    window.clearTimeout(toastTimer);
    toast.textContent = message;
    toast.classList.add('is-visible');

    toastTimer = window.setTimeout(() => {
      toast.classList.remove('is-visible');
    }, 2400);
  };

  const closeMobileMenu = () => {
    if (!menuToggle || !mobileMenu) return;

    menuToggle.setAttribute('aria-expanded', 'false');
    menuToggle.classList.remove('is-open');
    mobileMenu.hidden = true;
    document.body.classList.remove('mk-menu-open');
  };

  menuToggle?.addEventListener('click', () => {
    const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';

    menuToggle.setAttribute('aria-expanded', String(!isOpen));
    menuToggle.classList.toggle('is-open', !isOpen);
    mobileMenu.hidden = isOpen;
    document.body.classList.toggle('mk-menu-open', !isOpen);
  });

  mobileMenu?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', closeMobileMenu);
  });

  root.querySelectorAll('[data-copy-ip]').forEach((button) => {
    button.addEventListener('click', async () => {
      const ip = button.dataset.copyIp;

      if (!ip) return;

      try {
        await navigator.clipboard.writeText(ip);
        showToast(`Adresse copiée : ${ip}`);
      } catch (error) {
        const textArea = document.createElement('textarea');
        textArea.value = ip;
        textArea.style.position = 'fixed';
        textArea.style.opacity = '0';
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        textArea.remove();
        showToast(`Adresse copiée : ${ip}`);
      }
    });
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      closeMobileMenu();
    }
  });
};

const initServerPopulation = () => {
  const container = document.querySelector(
    '[data-server-population]'
  );

  if (!container) {
    return;
  }

  const endpoint = container.dataset.endpoint;
  const onlineElement = container.querySelector(
    '[data-online-players]'
  );
  const maxElement = container.querySelector(
    '[data-max-players]'
  );
  const statusDot = container.querySelector(
    '.mk-online-dot'
  );

  const updateServerStatus = async () => {
    try {
      const response = await fetch(endpoint, {
        headers: {
          Accept: 'application/json',
        },
      });

      if (!response.ok) {
        throw new Error(
          `Erreur HTTP ${response.status}`
        );
      }

      const data = await response.json();

      onlineElement.textContent = Number.isInteger(
        data.players
      )
        ? data.players
        : 0;

      maxElement.textContent = Number.isInteger(
        data.max_players
      )
        ? data.max_players
        : '—';

      container.classList.toggle(
        'is-offline',
        !data.online
      );

      statusDot?.classList.toggle(
        'is-offline',
        !data.online
      );
    } catch (error) {
      onlineElement.textContent = '—';
      maxElement.textContent = '—';

      container.classList.add('is-offline');
      statusDot?.classList.add('is-offline');

      console.error(
        'Impossible de récupérer le statut Mikoshi :',
        error
      );
    }
  };

  updateServerStatus();

  window.setInterval(
    updateServerStatus,
    60_000
  );
};

document.addEventListener(
  'DOMContentLoaded',
  initServerPopulation
);

document.addEventListener('DOMContentLoaded', initMikoshiHomepage);
document.addEventListener('turbo:load', initMikoshiHomepage);
