/* Core owns the modal, Escape key, focus trap and return focus. */
(() => {
 'use strict';
 const mobile = window.matchMedia('(max-width: 1023px)');
 document.querySelectorAll('.site-primary-nav').forEach((nav, navIndex) => {
  const overlay = nav.querySelector('.wp-block-navigation__responsive-container');
  const dialog = nav.querySelector('.wp-block-navigation__responsive-dialog');
  const close = nav.querySelector('.wp-block-navigation__responsive-container-close');
  if (!overlay || !dialog || !close) return;
  const parents = [...nav.querySelectorAll('.mobile-category.has-child')];
  const setExpanded = (item, expanded) => {
   item.querySelector(':scope > button').setAttribute('aria-expanded', String(expanded));
   item.querySelector(':scope > ul').hidden = !expanded;
   item.classList.toggle('mobile-submenu-open', expanded);
  };
  parents.forEach((item, index) => {
   const button = item.querySelector(':scope > button');
   const submenu = item.querySelector(':scope > ul');
   submenu.id ||= `mobile-submenu-${navIndex}-${index}`;
   button.setAttribute('aria-controls', submenu.id);
   button.addEventListener('click', (event) => {
    if (!mobile.matches || !overlay.classList.contains('is-menu-open')) return;
    event.preventDefault();
    event.stopImmediatePropagation();
    const expanded = button.getAttribute('aria-expanded') !== 'true';
    parents.forEach((parent) => setExpanded(parent, parent === item && expanded));
   }, true);
  });
  const reset = () => {
   parents.forEach((item) => {
    if (mobile.matches) setExpanded(item, false);
    else {
     item.querySelector(':scope > ul').hidden = false;
     item.classList.remove('mobile-submenu-open');
    }
   });
  };
  reset();
  let wasOpen = overlay.classList.contains('is-menu-open');
  new MutationObserver(() => {
   const isOpen = overlay.classList.contains('is-menu-open');
   if (wasOpen !== isOpen) {
    reset();
    if (isOpen && mobile.matches) requestAnimationFrame(() => close.focus());
   }
   wasOpen = isOpen;
  }).observe(overlay, {attributes: true, attributeFilter: ['class']});
  document.addEventListener('keydown', (event) => {
   if (event.key !== 'Tab' || !mobile.matches || !overlay.classList.contains('is-menu-open')) return;
   const focusable = [...dialog.querySelectorAll('a[href], button:not([disabled]), [tabindex="0"]')]
    .filter((element) => element.getClientRects().length && getComputedStyle(element).visibility !== 'hidden');
   if (!focusable.length) return;
   const index = focusable.indexOf(document.activeElement);
   event.preventDefault();
   event.stopImmediatePropagation();
   focusable[(index + (event.shiftKey ? -1 : 1) + focusable.length) % focusable.length].focus();
  }, true);
  overlay.addEventListener('click', (event) => {
   if (mobile.matches && overlay.classList.contains('is-menu-open') && !dialog.contains(event.target)) close.click();
  });
  mobile.addEventListener('change', () => {
   if (!mobile.matches && overlay.classList.contains('is-menu-open')) close.click();
   reset();
  });
 });
})();
