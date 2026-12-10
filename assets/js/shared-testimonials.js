(function () {
  "use strict";

  const touch = window.matchMedia("(hover: none) and (pointer: coarse)");
  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

  document.querySelectorAll("[data-testimonial-carousel]").forEach(function (carousel) {
    const viewport = carousel.querySelector("[data-testimonial-viewport]");
    const track = carousel.querySelector("[data-testimonial-track]");
    const controls = carousel.querySelector("[data-testimonial-controls]");
    const cards = Array.from(track.children);
    let nativeScroll = touch.matches;
    let position = 0;
    let offsets = [0];

    function nearestSnap() {
      return offsets.reduce(function (closest, offset, index) {
        return Math.abs(offset - viewport.scrollLeft) < Math.abs(offsets[closest] - viewport.scrollLeft)
          ? index
          : closest;
      }, 0);
    }

    function showPosition(animate) {
      const offset = offsets[position];
      if (nativeScroll) {
        viewport.scrollTo({ left: offset, behavior: animate && !reducedMotion.matches ? "smooth" : "instant" });
      } else {
        track.style.transform = "translateX(" + -offset + "px)";
      }
    }

    function measure() {
      const modeChanged = nativeScroll !== touch.matches;
      nativeScroll = touch.matches;
      if (modeChanged) {
        track.style.removeProperty("transform");
        if (!nativeScroll) viewport.scrollLeft = 0;
      }

      const first = cards[0].getBoundingClientRect();
      const last = cards[cards.length - 1].getBoundingClientRect();
      const overflow = nativeScroll
        ? viewport.scrollWidth - viewport.clientWidth
        : last.right - first.left - viewport.clientWidth;

      offsets = [0];
      cards.slice(1).forEach(function (card) {
        const offset = Math.min(card.getBoundingClientRect().left - first.left, overflow);
        if (offset - offsets[offsets.length - 1] > 0.5) offsets.push(offset);
      });
      if (overflow - offsets[offsets.length - 1] > 0.5) offsets.push(overflow);

      controls.hidden = offsets.length === 1;
      if (nativeScroll && !modeChanged) {
        position = nearestSnap();
        return;
      }
      position = Math.min(position, offsets.length - 1);
      showPosition(false);
    }

    controls.querySelectorAll("[data-testimonial-step]").forEach(function (button) {
      button.addEventListener("click", function () {
        const current = nativeScroll ? nearestSnap() : position;
        position = Math.max(0, Math.min(current + Number(button.dataset.testimonialStep), offsets.length - 1));
        showPosition(true);
      });
    });

    viewport.addEventListener("scroll", function () {
      if (nativeScroll && touch.matches) position = nearestSnap();
    }, { passive: true });
    touch.addEventListener("change", measure);
    const resize = new ResizeObserver(measure);
    resize.observe(viewport);
    cards.forEach(function (card) { resize.observe(card); });
    measure();
  });
})();
