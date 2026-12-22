/* The page header image (partials/image-header.blade.php) opens whole in a
   dialog. It closes with Esc, a click anywhere or the close button, and focus
   returns to the header image. Without JavaScript, or with a modifier key,
   the link opens the image itself. Its CSS lives here, not in the embedded
   page-hero.css, which has a tight size budget. */
(function () {
  var style = document.createElement('style');
  style.id = 'alps-page-hero-zoom-css';
  style.textContent = 'a.alps-hero__media{position:relative;display:block;border:0!important;text-decoration:none!important;cursor:zoom-in}a.alps-hero__media:focus-visible{outline:3px solid var(--alps-hero-ink,#fff);outline-offset:-3px}.alps-hero__zoom-icon{position:absolute;right:2.5rem;bottom:0.75rem;width:2.25rem;height:2.25rem;border-radius:50%;background:rgba(0,0,0,0.55) url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%23fff\' stroke-width=\'2\' stroke-linecap=\'round\'%3E%3Ccircle cx=\'10.5\' cy=\'10.5\' r=\'6\'/%3E%3Cpath d=\'M15 15l5 5M10.5 8v5M8 10.5h5\'/%3E%3C/svg%3E") center / 1.25rem no-repeat;opacity:0;}a.alps-hero__media:hover .alps-hero__zoom-icon,a.alps-hero__media:focus-visible .alps-hero__zoom-icon{opacity:1}@media (hover:none){.alps-hero__zoom-icon{opacity:1}}.alps-zoom{width:100vw;height:100vh;margin:0;padding:0;border:0;background:transparent;cursor:zoom-out}.alps-zoom[open]{display:flex;align-items:center;justify-content:center}.alps-zoom::backdrop{background:rgba(0,0,0,0.88)}.alps-zoom__img{display:block;max-width:calc(100vw - 2rem);max-height:calc(100vh - 5rem);width:auto;height:auto;box-shadow:0 0.5rem 2.5rem rgba(0,0,0,0.5)}.alps-zoom__close{position:absolute;top:0.75rem;right:0.75rem;padding:0.5rem 1rem;border:1px solid rgba(255,255,255,0.6);border-radius:999px;background:rgba(0,0,0,0.4);color:#fff;font:inherit;font-size:0.875rem;cursor:pointer}';
  document.head.appendChild(style);
  var dialog;
  function open(link) {
    if (!dialog) {
      dialog = document.createElement('dialog');
      dialog.className = 'alps-zoom';
      dialog.setAttribute('aria-label', 'Padidintas paveikslėlis');
      dialog.innerHTML = '<button type="button" class="alps-zoom__close">Uždaryti</button><img class="alps-zoom__img" alt="" decoding="async">';
      dialog.addEventListener('click', function () { dialog.close(); });
      document.body.appendChild(dialog);
    }
    var img = dialog.querySelector('img');
    img.src = link.href;
    img.alt = link.getAttribute('data-alt') || '';
    dialog.showModal();
  }
  document.addEventListener('click', function (event) {
    var link = event.target.closest && event.target.closest('[data-alps-hero-zoom]');
    if (!link || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
      return;
    }
    if (typeof HTMLDialogElement !== 'function') {
      return;
    }
    event.preventDefault();
    open(link);
  });
})();
