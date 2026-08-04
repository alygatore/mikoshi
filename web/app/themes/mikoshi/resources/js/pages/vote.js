// resources/js/pages/vote.js

const initVotePage = () => {
  const page = document.querySelector('[data-vote-page]');

  if (!page) {
    return;
  }

  const toast = page.querySelector('[data-vote-toast]');
  const toastMessage = page.querySelector('[data-vote-toast-message]');
  const copyServerButton = page.querySelector('[data-copy-server]');
  const voteLinks = page.querySelectorAll('[data-vote-link]');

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
    }, 3200);
  };

  if (copyServerButton) {
    copyServerButton.addEventListener('click', async () => {
      const serverIp = copyServerButton.dataset.serverIp;

      if (!serverIp) {
        return;
      }

      try {
        await navigator.clipboard.writeText(serverIp);
        showToast(`Adresse copiée : ${serverIp}`);
      } catch {
        const temporaryInput = document.createElement('input');

        temporaryInput.value = serverIp;
        temporaryInput.setAttribute('readonly', '');
        temporaryInput.style.position = 'fixed';
        temporaryInput.style.opacity = '0';

        document.body.appendChild(temporaryInput);
        temporaryInput.select();
        document.execCommand('copy');
        temporaryInput.remove();

        showToast(`Adresse copiée : ${serverIp}`);
      }
    });
  }

  voteLinks.forEach((link) => {
    link.addEventListener('click', () => {
      const siteName = link.dataset.voteSite || 'la plateforme';

      showToast(`Ouverture de ${siteName} dans un nouvel onglet.`);
    });
  });
};

document.addEventListener('DOMContentLoaded', initVotePage);
