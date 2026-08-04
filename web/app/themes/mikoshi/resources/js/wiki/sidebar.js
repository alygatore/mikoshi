const initWikiSidebar = () => {
  const page = document.querySelector('[data-wiki]');

  if (!page) {
    return;
  }

  const sidebar = page.querySelector('[data-wiki-sidebar]');
  const toggle = page.querySelector('[data-wiki-sidebar-toggle]');
  const overlay = page.querySelector('[data-wiki-overlay]');

  if (!sidebar || !toggle || !overlay) {
    return;
  }

  const setOpen = (open) => {
    sidebar.classList.toggle('is-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    overlay.hidden = !open;
    document.documentElement.classList.toggle('has-wiki-menu-open', open);
  };

  toggle.addEventListener('click', () => {
    setOpen(!sidebar.classList.contains('is-open'));
  });

  overlay.addEventListener('click', () => setOpen(false));

  sidebar.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => setOpen(false));
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      setOpen(false);
    }
  });
};

document.addEventListener('DOMContentLoaded', initWikiSidebar);
