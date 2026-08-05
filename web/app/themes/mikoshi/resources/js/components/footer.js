// resources/js/components/footer.js

const initFooter = () => {
  const footer = document.querySelector('[data-site-footer]');

  if (!footer) {
    return;
  }

  const copyButton = footer.querySelector('[data-footer-copy-ip]');
  const toast = footer.querySelector('[data-footer-toast]');
  const toastMessage = footer.querySelector('[data-footer-toast-message]');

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
    }, 2600);
  };

  copyButton?.addEventListener('click', async () => {
    const serverIp = copyButton.dataset.serverIp;

    if (!serverIp) {
      return;
    }

    try {
      await navigator.clipboard.writeText(serverIp);
    } catch {
      const input = document.createElement('input');

      input.value = serverIp;
      input.setAttribute('readonly', '');
      input.style.position = 'fixed';
      input.style.opacity = '0';

      document.body.appendChild(input);
      input.select();
      document.execCommand('copy');
      input.remove();
    }

    showToast(`Adresse copiée : ${serverIp}`);
  });
};

document.addEventListener('DOMContentLoaded', initFooter);
