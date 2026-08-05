// resources/js/components/cookies.js

const COOKIE_STORAGE_KEY = 'mikoshi_cookie_consent';
const COOKIE_CHOICE_MAX_AGE = 1000 * 60 * 60 * 24 * 183;

const readCookieChoice = () => {
  try {
    const value = JSON.parse(localStorage.getItem(COOKIE_STORAGE_KEY));

    if (!value || typeof value.savedAt !== 'number') {
      return null;
    }

    if (Date.now() - value.savedAt > COOKIE_CHOICE_MAX_AGE) {
      localStorage.removeItem(COOKIE_STORAGE_KEY);
      return null;
    }

    return value;
  } catch {
    return null;
  }
};

const initCookieManager = () => {
  const banner = document.querySelector('[data-cookie-banner]');
  const settings = document.querySelector('[data-cookie-settings]');

  if (!banner || !settings) {
    return;
  }

  const analyticsInput = settings.querySelector(
    '[data-cookie-category="analytics"]',
  );
  const externalInput = settings.querySelector(
    '[data-cookie-category="external"]',
  );

  const dispatchConsent = (choice) => {
    window.dispatchEvent(
      new CustomEvent('mikoshi:consent-updated', {
        detail: choice,
      }),
    );
  };

  const persist = ({ analytics = false, external = false }) => {
    const choice = {
      necessary: true,
      analytics,
      external,
      savedAt: Date.now(),
    };

    localStorage.setItem(COOKIE_STORAGE_KEY, JSON.stringify(choice));
    banner.hidden = true;
    settings.hidden = true;
    document.documentElement.classList.remove('has-cookie-dialog');

    dispatchConsent(choice);
  };

  const openSettings = () => {
    const current = readCookieChoice();

    if (analyticsInput) {
      analyticsInput.checked = Boolean(current?.analytics);
    }

    if (externalInput) {
      externalInput.checked = Boolean(current?.external);
    }

    settings.hidden = false;
    banner.hidden = true;
    document.documentElement.classList.add('has-cookie-dialog');
  };

  const closeSettings = () => {
    settings.hidden = true;
    document.documentElement.classList.remove('has-cookie-dialog');
  };

  document.querySelectorAll('[data-cookie-settings-open]').forEach((button) => {
    button.addEventListener('click', openSettings);
  });

  settings.querySelectorAll('[data-cookie-settings-close]').forEach((button) => {
    button.addEventListener('click', closeSettings);
  });

  document.querySelectorAll('[data-cookie-accept]').forEach((button) => {
    button.addEventListener('click', () => {
      persist({ analytics: true, external: true });
    });
  });

  document.querySelectorAll('[data-cookie-reject]').forEach((button) => {
    button.addEventListener('click', () => {
      persist({ analytics: false, external: false });
    });
  });

  document.querySelectorAll('[data-cookie-customize]').forEach((button) => {
    button.addEventListener('click', openSettings);
  });

  document.querySelectorAll('[data-cookie-save]').forEach((button) => {
    button.addEventListener('click', () => {
      persist({
        analytics: Boolean(analyticsInput?.checked),
        external: Boolean(externalInput?.checked),
      });
    });
  });

  const current = readCookieChoice();

  if (current) {
    dispatchConsent(current);
  } else {
    banner.hidden = false;
  }
};

document.addEventListener('DOMContentLoaded', initCookieManager);
