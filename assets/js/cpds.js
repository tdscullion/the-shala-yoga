(function () {
  "use strict";

  const buttons = document.querySelectorAll(".f-btn");
  const count = document.getElementById("count");
  const emptyState = document.getElementById("empty-state");
  const sections = [...document.querySelectorAll("[data-filter-results]")].map((container) => ({
    container,
    heading: document.getElementById(container.dataset.filterResults),
    cards: [...container.querySelectorAll(".flagship-card, .card:not(.filler), .od-card")].map((card) => ({
      card,
      tags: (card.dataset.tags || "").trim().split(/\s+/),
    })),
  }));

  function applyFilter(filter) {
    let total = 0;
    sections.forEach(({ container, heading, cards }) => {
      let matches = 0;
      cards.forEach(({ card, tags }) => {
        const visible = filter === "all" || tags.includes(filter);
        card.style.display = visible ? "" : "none";
        if (visible) matches++;
      });

      container.style.display = matches ? "" : "none";
      if (heading) heading.style.display = matches ? "" : "none";
      total += matches;
    });

    buttons.forEach((button) => {
      const selected = button.dataset.filter === filter;
      button.classList.toggle("active", selected);
      button.setAttribute("aria-pressed", String(selected));
    });
    count.textContent = String(total);
    emptyState.classList.toggle("show", total === 0);
  }

  buttons.forEach((button) => {
    button.addEventListener("click", () => {
      applyFilter(button.dataset.filter);
      const target = button.dataset.scroll && document.getElementById(button.dataset.scroll);
      if (target && target.style.display !== "none") {
        target.scrollIntoView({ behavior: "smooth", block: "start" });
      }
    });
  });

  const onDemand = document.getElementById("od-section");
  document.querySelectorAll('a[href$="#od-section"]').forEach((link) => {
    if (link.origin === location.origin && link.pathname === location.pathname) {
      link.addEventListener("click", () => {
        if (onDemand.style.display === "none") applyFilter("ondemand");
      });
    }
  });

  applyFilter("all");
})();
