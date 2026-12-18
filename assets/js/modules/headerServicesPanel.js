(function () {
  const trigger = document.querySelector('.header__bottom-service[aria-controls="header-services-panel"]');
  const panel = document.getElementById('header-services-panel');

  if (!trigger || !panel) {
    return;
  }

  const tabs = panel.querySelectorAll('.header-services__tab');
  const tabPanels = panel.querySelectorAll('.header-services__panel');

  const closePanel = () => {
    trigger.setAttribute('aria-expanded', 'false');
    trigger.classList.remove('is-active');
    trigger.closest('.header')?.classList.remove('is-services-open');
    panel.hidden = true;
  };

  const openPanel = () => {
    trigger.setAttribute('aria-expanded', 'true');
    trigger.classList.add('is-active');
    trigger.closest('.header')?.classList.add('is-services-open');
    panel.hidden = false;
  };

  const activateTab = (tab) => {
    if (!tab) {
      return;
    }

    const tabIndex = tab.getAttribute('data-tab-index');

    tabs.forEach((item) => {
      const isActive = item === tab;
      item.classList.toggle('is-active', isActive);
      item.setAttribute('aria-selected', isActive ? 'true' : 'false');
    });

    tabPanels.forEach((tabPanel) => {
      const isActive = tabPanel.getAttribute('data-tab-index') === tabIndex;
      tabPanel.classList.toggle('is-active', isActive);
      tabPanel.hidden = !isActive;
    });
  };

  trigger.addEventListener('click', (event) => {
    event.preventDefault();

    if (trigger.getAttribute('aria-expanded') === 'true') {
      closePanel();
      return;
    }

    openPanel();
  });

  const canHover = typeof window.matchMedia === 'function'
    ? window.matchMedia('(hover: hover) and (pointer: fine)')
    : { matches: false };

  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      activateTab(tab);
    });

    tab.addEventListener('pointerenter', (event) => {
      // Desktop: hover. Touch / coarse pointer — только click.
      if (!canHover.matches) {
        return;
      }
      if (event.pointerType && event.pointerType !== 'mouse' && event.pointerType !== 'pen') {
        return;
      }
      activateTab(tab);
    });

    tab.addEventListener('focus', () => {
      activateTab(tab);
    });
  });

  panel.addEventListener('click', (event) => {
    const modalLink = event.target.closest('a[href="#modal"], a[href="#modalUp"]');
    if (modalLink) {
      closePanel();
    }
  });

  document.addEventListener('click', (event) => {
    if (!event.target.closest('.header__bottom-service') && !event.target.closest('#header-services-panel')) {
      closePanel();
    }
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      closePanel();
    }
  });
})();
