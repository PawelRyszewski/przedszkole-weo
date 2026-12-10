(() => {
  const page = document.querySelector('.pb-site');
  const urgent = page?.querySelector('#pilne');
  if (!urgent) return;

  function openUrgent() {
    if (window.location.hash === '#pilne') urgent.open = true;
  }

  page.addEventListener('click', (event) => {
    if (event.target.closest?.('a[href="#pilne"]')) urgent.open = true;
  });
  window.addEventListener('hashchange', openUrgent);
  openUrgent();
})();
