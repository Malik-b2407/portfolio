function getFirstVisibleNavigable(container = window, margin = 10) {
  const navigables = document.querySelectorAll('.navigable');

  for (const el of navigables) {
    const rect = el.getBoundingClientRect();

    const containerRect = container === window
      ? { top: 0, bottom: window.innerHeight }
      : container.getBoundingClientRect();

    const visibleTop = containerRect.top + margin;
    const visibleBottom = containerRect.bottom - margin;

    // élément visible (partiellement)
    const isVisible =
      rect.bottom > visibleTop &&
      rect.top < visibleBottom;

    if (isVisible) {
      return el;
    }
  }

  return null;
}


document.addEventListener('DOMContentLoaded', () => {

    const main = document.getElementById('main');
    const currentId = document.getElementById('current-id');
    const currentIdText = currentId.querySelector('span');
    const sidebarLinks = document.querySelectorAll('#sidebar a');
    let lastVisibleId = null;

    main.addEventListener('scroll', () => {
    const firstVisible = getFirstVisibleNavigable(main);

    if (firstVisible) {
        const id = firstVisible.id;

        if (id && id !== lastVisibleId) {
            history.replaceState(null, null, `#${id}`);
            currentIdText.textContent = id;
            currentId.href = `#${id}`;
            currentId.classList.add('active');
            lastVisibleId = id;
            sidebarLinks.forEach(link => link.classList.remove('view'));
            document.querySelector("#sidebar a[href='#" + id + "']").classList.add('view');
        }
    } else {
        currentId.classList.remove('active');
        currentIdText.textContent = '';

        lastVisibleId = null;
    }
    });
});