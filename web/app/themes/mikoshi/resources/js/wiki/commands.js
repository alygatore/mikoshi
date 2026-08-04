const initWikiCommands = () => {
  const page = document.querySelector('[data-wiki]');

  if (!page) {
    return;
  }

  const toast = page.querySelector('[data-wiki-toast]');
  const toastMessage = page.querySelector('[data-wiki-toast-message]');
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
    }, 2200);
  };

  page.querySelectorAll('[data-command-copy]').forEach((button) => {
    button.addEventListener('click', async () => {
      const card = button.closest('.mk-command-card');
      const value = card?.querySelector('[data-command-value]')?.textContent?.trim();

      if (!value) {
        return;
      }

      try {
        await navigator.clipboard.writeText(value);
      } catch {
        const input = document.createElement('input');
        input.value = value;
        input.style.position = 'fixed';
        input.style.opacity = '0';
        document.body.appendChild(input);
        input.select();
        document.execCommand('copy');
        input.remove();
      }

      const original = button.textContent;
      button.textContent = 'Copié';
      showToast(`Commande copiée : ${value}`);

      window.setTimeout(() => {
        button.textContent = original;
      }, 1500);
    });
  });
};

document.addEventListener('DOMContentLoaded', initWikiCommands);
