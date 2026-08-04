// resources/js/pages/coming-soon.js

const initLaunchPage = () => {
  const page = document.querySelector('[data-launch-page]');

  if (!page) {
    return;
  }

  const copyButton = page.querySelector('[data-copy-server]');
  const toast = page.querySelector('[data-launch-toast]');
  const toastMessage = page.querySelector('[data-launch-toast-message]');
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
    const serverIp = copyButton.dataset.serverIpValue;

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

  const launchDateValue = page.dataset.launchDate;

  if (!launchDateValue) {
    return;
  }

  const launchDate = new Date(launchDateValue);

  if (Number.isNaN(launchDate.getTime())) {
    return;
  }

  const days = page.querySelector('[data-countdown-days]');
  const hours = page.querySelector('[data-countdown-hours]');
  const minutes = page.querySelector('[data-countdown-minutes]');
  const seconds = page.querySelector('[data-countdown-seconds]');

  const format = (value) => String(Math.max(0, value)).padStart(2, '0');

  const updateCountdown = () => {
    const remaining = launchDate.getTime() - Date.now();

    if (remaining <= 0) {
      if (days) days.textContent = '00';
      if (hours) hours.textContent = '00';
      if (minutes) minutes.textContent = '00';
      if (seconds) seconds.textContent = '00';
      return;
    }

    const totalSeconds = Math.floor(remaining / 1000);
    const remainingDays = Math.floor(totalSeconds / 86400);
    const remainingHours = Math.floor((totalSeconds % 86400) / 3600);
    const remainingMinutes = Math.floor((totalSeconds % 3600) / 60);
    const remainingSeconds = totalSeconds % 60;

    if (days) days.textContent = format(remainingDays);
    if (hours) hours.textContent = format(remainingHours);
    if (minutes) minutes.textContent = format(remainingMinutes);
    if (seconds) seconds.textContent = format(remainingSeconds);
  };

  updateCountdown();
  window.setInterval(updateCountdown, 1000);
};

document.addEventListener('DOMContentLoaded', initLaunchPage);
