const header = document.querySelector('.header');
const mobile = window.matchMedia('(max-width: 900px)');

if (header) {
  const menuButton = header.querySelector('.header-menu-toggle');
  const searchButton = header.querySelector('.header-search-toggle');
  const searchInput = header.querySelector('input[type="search"]');
  const setOpen = (kind, open) => {
    const button = kind === 'menu' ? menuButton : searchButton;
    header.classList.toggle(`header--${kind}-open`, open);
    button.classList.toggle('is-open', open);
    button.setAttribute('title', `${open ? 'Закрыть' : 'Открыть'} ${kind === 'menu' ? 'меню' : 'поиск'}`);
  };
  menuButton.addEventListener('click', () => {
    const open = !menuButton.classList.contains('is-open');
    setOpen('search', false);
    setOpen('menu', open);
    if (open) header.querySelector('.nav a')?.focus();
  });
  searchButton.addEventListener('click', () => {
    const open = !searchButton.classList.contains('is-open');
    setOpen('menu', false);
    setOpen('search', open);
    if (open) searchInput.focus();
  });
  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    if (menuButton.classList.contains('is-open')) {
      setOpen('menu', false);
      menuButton.focus();
    }
    if (searchButton.classList.contains('is-open')) {
      setOpen('search', false);
      searchButton.focus();
    }
  });
  document.addEventListener('click', (event) => {
    if (!header.contains(event.target)) {
      setOpen('menu', false);
      setOpen('search', false);
    }
  });
  header.querySelectorAll('.nav a').forEach((link) => {
    link.addEventListener('click', () => setOpen('menu', false));
  });
  mobile.addEventListener('change', () => {
    setOpen('menu', false);
    setOpen('search', false);
  });
}

const tabs = document.querySelector('.cab-tabs');
const revealCurrentTab = () => {
  const active = tabs?.querySelector('.is-current');
  if (active && mobile.matches) tabs.scrollLeft = active.offsetLeft - (tabs.clientWidth - active.offsetWidth) / 2;
  else if (tabs) tabs.scrollLeft = 0;
};
revealCurrentTab();
mobile.addEventListener('change', revealCurrentTab);
