(function () {
  "use strict";

  document.querySelectorAll(".accordion").forEach(function (accordion) {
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
    var height = navigation.offsetHeight;
    var top = parseFloat(getComputedStyle(navigation).top) || 0;
    var padding = parseFloat(getComputedStyle(document.documentElement).scrollPaddingTop) || 0;
    navigation.parentElement.style.setProperty("--student-jump-offset", Math.max(0, top + height + 12 - padding) + "px");
  }

  updateOffset();
  new ResizeObserver(updateOffset).observe(navigation);
})();
