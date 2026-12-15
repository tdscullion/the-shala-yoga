/* ============================================================
   THE SHALA — faq.js
   Accordion open/close
   ============================================================ */
(function () {
  "use strict";

  document.querySelectorAll("#main-content .accordion").forEach(function (accordion) {
    accordion.addEventListener("click", function (event) {
      var trigger = event.target.closest(".acc-trigger");
      if (!trigger || trigger.closest(".accordion") !== accordion) return;

      var opening = trigger.getAttribute("aria-expanded") === "false";
      accordion.querySelectorAll(".acc-trigger").forEach(function (button) {
        var open = button === trigger && opening;
        button.setAttribute("aria-expanded", String(open));
        button.closest(".acc-item").classList.toggle("open", open);
        document.getElementById(button.getAttribute("aria-controls")).hidden = !open;
      });
    });
  });

  var navigation = document.querySelector("#main-content > .page-jumpnav");
  if (!navigation) return;

  function updateOffset() {
    var top = parseFloat(getComputedStyle(navigation).top) || 0;
    var scrollPadding = parseFloat(getComputedStyle(document.documentElement).scrollPaddingTop) || 0;
    var offset = Math.max(0, top + navigation.offsetHeight + 12 - scrollPadding);
    navigation.parentElement.style.setProperty("--faq-jump-offset", offset + "px");
  }

  updateOffset();
  if ("ResizeObserver" in window) new ResizeObserver(updateOffset).observe(navigation);
  else window.addEventListener("resize", updateOffset);
})();
