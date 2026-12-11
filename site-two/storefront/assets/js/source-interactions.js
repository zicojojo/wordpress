/* Native controls for the source's review and brand strips. */
document.addEventListener('DOMContentLoaded', () => {
 const brands = document.querySelector('.brand-track');
 if (brands && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
  setInterval(() => {
   const first = brands.firstElementChild;
   if (first) brands.append(first);
  }, 5000);
 }
 const track = document.querySelector('#ar-track');
 if (track) {
  const cards = [...track.children];
  let index = 0;
  const update = () => {
   const visible = innerWidth <= 480 ? 1 : innerWidth <= 750 ? 2 : 3;
   index = Math.max(0, Math.min(index, cards.length - visible));
   track.style.transform = `translateX(-${index * (cards[0].getBoundingClientRect().width + 17)}px)`;
   const count = document.querySelector('#ar-count');
   if (count) count.textContent = `Showing ${index + 1}–${index + visible} of ${cards.length} reviews`;
  };
  document.querySelector('#ar-prev')?.addEventListener('click', () => {index--; update();});
  document.querySelector('#ar-next')?.addEventListener('click', () => {index++; update();});
  addEventListener('resize', update); update();
 }
});
