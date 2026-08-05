const initErrorPage = () => {
  const page = document.querySelector('[data-error-page]');
  if (!page) return;

  const backButton = page.querySelector('[data-error-back]');
  const copyButton = page.querySelector('[data-copy-server]');
  const toast = page.querySelector('[data-error-toast]');
  const toastMessage = page.querySelector('[data-error-toast-message]');
  let timeout;

  const showToast = (message) => {
    if (!toast || !toastMessage) return;
    window.clearTimeout(timeout);
    toastMessage.textContent = message;
    toast.hidden = false;
    timeout = window.setTimeout(() => { toast.hidden = true; }, 2600);
  };

  backButton?.addEventListener('click', () => {
    if (window.history.length > 1) window.history.back();
    else window.location.assign('/');
  });

  copyButton?.addEventListener('click', async () => {
    const serverIp = copyButton.dataset.serverIp;
    if (!serverIp) return;

    try {
      await navigator.clipboard.writeText(serverIp);
    } catch {
      const input = document.createElement('input');
      input.value = serverIp;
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

document.addEventListener('DOMContentLoaded', initErrorPage);
