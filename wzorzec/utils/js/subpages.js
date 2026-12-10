// Progressive enhancement: the complete locality index remains available without scripts.
(() => {
  const search = document.querySelector('[data-location-search]');
  if (!search) return;
  const input = search.querySelector('input');
  const cards = Array.from(document.querySelectorAll('[data-location]'));
  const count = search.querySelector('[data-location-count]');
  const empty = document.querySelector('[data-location-empty]');
  const normalize = value => value.toLocaleLowerCase('pl').normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/ł/g, 'l').trim();
  const update = () => {
    const query = normalize(input.value);
    cards.forEach(card => { card.hidden = !normalize(card.dataset.location).includes(query); });
    const visible = cards.filter(card => !card.hidden).length;
    count.textContent = `Miejscowości: ${visible} z ${cards.length}`;
    empty.hidden = visible !== 0;
  };
  search.hidden = false;
  input.addEventListener('input', update);
  update();
})();
