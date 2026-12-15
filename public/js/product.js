(function () {
  'use strict';

  // Все потенциально разрушительные формы получают единый браузерный вопрос.
  document.querySelectorAll('[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!window.confirm(form.getAttribute('data-confirm') || 'Продолжить?')) {
        event.preventDefault();
      }
    });
  });

  document.querySelectorAll('[data-toggle-panel]').forEach(function (button) {
    button.addEventListener('click', function () {
      const panel = document.querySelector(button.getAttribute('data-toggle-panel'));
      if (panel) {
        panel.hidden = false;
        panel.classList.toggle('show');
        button.setAttribute('aria-expanded', panel.classList.contains('show') ? 'true' : 'false');
      }
    });
  });

  function rubles(value) {
    return new Intl.NumberFormat('ru-RU', { maximumFractionDigits: 0 }).format(value) + ' ₽';
  }

  // Предварительный итог помогает гостю, но окончательная сумма всегда считается PHP-сервисом.
  function updateCheckout() {
    const accommodationNode = document.querySelector('[data-accommodation-total]');
    const servicesNode = document.querySelector('[data-services-total]');
    const grandNode = document.querySelector('[data-grand-total]');
    if (!accommodationNode || !servicesNode || !grandNode) return;

    let servicesTotal = 0;
    document.querySelectorAll('[data-price]:not(:disabled)').forEach(function (input) {
      servicesTotal += Number(input.dataset.price || 0) * Number(input.dataset.multiplier || 1) * Number(input.value || 0);
    });
    const accommodation = Number(accommodationNode.dataset.accommodationTotal || 0);
    servicesNode.textContent = rubles(servicesTotal);
    grandNode.textContent = rubles(accommodation + servicesTotal);
  }

  document.querySelectorAll('[data-service-toggle]').forEach(function (checkbox) {
    const input = document.getElementById(checkbox.dataset.serviceToggle);
    if (!input) return;
    checkbox.addEventListener('change', function () {
      input.disabled = !checkbox.checked;
      input.value = checkbox.checked ? Math.max(1, Number(input.value || 0)) : 0;
      updateCheckout();
    });
    input.addEventListener('input', updateCheckout);
  });

  updateCheckout();
  const menu = document.querySelector(".menu-button");
  if (menu) {
    const panel = document.getElementById(menu.getAttribute("aria-controls"));
    menu.hidden = false;
    const toggle = open => {
      menu.setAttribute("aria-expanded", String(open));
      panel.classList.toggle("collapsed", !open);
    };
    toggle(false);
    menu.addEventListener("click", () => toggle(menu.getAttribute("aria-expanded") !== "true"));
    document.addEventListener("keydown", event => {
      if (event.key === "Escape" && menu.getAttribute("aria-expanded") === "true") {
        toggle(false);
        menu.focus();
      }
    });
  }
  for (const link of document.querySelectorAll("nav a")) {
    if (link.pathname.replace(/index\.php$/, "") === location.pathname.replace(/index\.php$/, "")) {
      link.setAttribute("aria-current", "page");
      const group = link.closest("details");
      if (group) group.open = true;
    }
  }
  for (const form of document.querySelectorAll("form")) {
    const arrival = form.elements.date_in;
    const departure = form.elements.date_out;
    if (!arrival || !departure) continue;
    function setDepartureLimit() {
      if (!arrival.valueAsDate || !arrival.validity.valid) return;
      const next = arrival.valueAsDate;
      next.setUTCDate(next.getUTCDate() + 1);
      departure.min = next.toISOString().slice(0, 10);
      if (!departure.value || departure.value < departure.min) departure.value = departure.min;
    }
    setDepartureLimit();
    arrival.addEventListener("change", setDepartureLimit);
  }
}());
