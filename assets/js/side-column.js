/**
 * The left side column as a strip of icons (sidebar-rail-steps.css, 701 to
 * 900px): a click on an icon opens the column over the article at that
 * section; Escape, a click outside and the button at the top close it.
 * Printed in the footer by App\SidebarPosition on pages that show the column.
 */
(() => {
  const column = document.querySelector('.alps-has-rail .l-main__content > .c-sidebar');
  const panel = column?.firstElementChild;
  if (!panel) return;

  // The same condition as the styles: a browser that does not know `scripting`
  // shows the full column, and its links must work at the first click.
  const strip = window.matchMedia('(min-width: 701px) and (max-width: 900px) and (scripting: enabled)');
  const widgets = [...panel.querySelectorAll('.c-widget')];
  const toggle = document.createElement('button');
  toggle.type = 'button';
  toggle.className = 'alps-side-toggle';
  toggle.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>';
  panel.prepend(toggle);

  const isOpen = () => column.classList.contains('is-open');

  function set(open) {
    column.classList.toggle('is-open', open);
    const label = open ? 'Suskleisti šoninę juostą' : 'Išskleisti šoninę juostą';
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', label);
    toggle.title = label;
    // The icons have no visible names: show them as tooltips.
    for (const widget of widgets) {
      const name = widget.querySelector('.alps-side__title, .c-block__heading-title')?.textContent.trim();
      if (name && strip.matches && !open) widget.title = name;
      else widget.removeAttribute('title');
    }
  }

  // Before the summary or link under the pointer reacts.
  column.addEventListener('click', (event) => {
    if (!strip.matches) return;
    if (toggle.contains(event.target)) {
      set(!isOpen());
      return;
    }
    const widget = event.target.closest('.c-widget');
    if (isOpen() || !widget) return;
    event.preventDefault();
    event.stopPropagation();
    set(true);
    const section = widget.querySelector('.alps-side');
    if (section) section.open = true;
    panel.scrollTop += widget.getBoundingClientRect().top - panel.getBoundingClientRect().top - 12;
    widget.querySelector('.adv-search__input')?.focus({ preventScroll: true });
  }, true);

  document.addEventListener('click', (event) => {
    if (strip.matches && isOpen() && !column.contains(event.target)) set(false);
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && strip.matches && isOpen()) {
      set(false);
      toggle.focus({ preventScroll: true });
    }
  });
  strip.addEventListener('change', () => set(false));
  set(false);
})();
