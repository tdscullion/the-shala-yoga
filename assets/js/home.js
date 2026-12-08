/* ============================================================
   THE SHALA — home.js
   Course carousel · Testimonials carousel · Blog carousel ·
   Newsletter form validation
   ============================================================ */
(function () {
  "use strict";

  var touchCarousel = window.matchMedia("(hover: none) and (pointer: coarse)");

  /* Generic slider factory */
  function makeSlider(trackId, controls = null) {
    var track = document.getElementById(trackId);
    if (!track) return function () {};
    var viewport = track.parentElement;
    var cards = Array.from(track.children);
    var pos = 0;
    var nativeScroll = touchCarousel.matches;
    var offsets = [0];

    function updateControls(maxPos) {
      if (controls) controls.hidden = maxPos === 0;
    }

    function snapOffsets() {
      if (cards.length < 2) return [0];
      var firstLeft = cards[0].getBoundingClientRect().left;
      var maxScroll = viewport.scrollWidth - viewport.clientWidth;
      var offsets = [0];

      cards.slice(1).forEach(function (card) {
        var offset = Math.min(card.getBoundingClientRect().left - firstLeft, maxScroll);
        if (offset - offsets[offsets.length - 1] > 0.5) offsets.push(offset);
      });

      return offsets;
    }

    function nearestSnap() {
      var scrollLeft = viewport.scrollLeft;
      return offsets.reduce(function (closest, offset, index) {
        return Math.abs(offset - scrollLeft) < Math.abs(offsets[closest] - scrollLeft)
          ? index
          : closest;
      }, 0);
    }

    function shift(dir) {
      if (nativeScroll) {
        var maxSnap = offsets.length - 1;
        updateControls(maxSnap);
        pos = Math.max(0, Math.min(nearestSnap() + dir, maxSnap));
        if (dir) viewport.scrollTo({ left: offsets[pos], behavior: "smooth" });
        return;
      }

      if (cards.length < 2) {
        updateControls(0);
        return;
      }
      var first = cards[0].getBoundingClientRect();
      var last = cards[cards.length - 1].getBoundingClientRect();
      var gap = parseFloat(getComputedStyle(track).columnGap) || 0;
      var step = first.width + gap;
      if (!step) return;
      var overflow = Math.max(0, last.right - first.left - track.clientWidth);
      var maxPos = Math.min(
        cards.length - 1,
        Math.ceil(Math.max(0, overflow - 0.5) / step),
      );
      updateControls(maxPos);
      pos = Math.max(0, Math.min(pos + dir, maxPos));
      var offset = pos > 0 && pos === maxPos ? overflow : pos * step;
      track.style.transform = "translateX(-" + offset + "px)";
    }

    function updateLayout() {
      var modeChanged = nativeScroll !== touchCarousel.matches;
      nativeScroll = touchCarousel.matches;
      if (nativeScroll) {
        offsets = snapOffsets();
        if (modeChanged) {
          track.style.removeProperty("transform");
          viewport.scrollLeft = offsets[Math.min(pos, offsets.length - 1)];
        }
      } else if (modeChanged) {
        viewport.scrollLeft = 0;
      }
      shift(0);
    }

    viewport.addEventListener("scroll", function () {
      if (nativeScroll && touchCarousel.matches) pos = nearestSnap();
    }, { passive: true });
    window.addEventListener("resize", updateLayout);
    touchCarousel.addEventListener("change", updateLayout);

    if (nativeScroll || controls) updateLayout();

    return shift;
  }

  /* Expose sliders to inline onclick handlers */
  window.shiftCar = makeSlider("carTrack");
  window.shiftTesti = makeSlider("testiTrack", document.getElementById("testiCarouselControls"));
  window.shiftBlog = makeSlider("blogTrack");

  /* Newsletter form */
  window.handleNL = function (btn) {
    var name = document.getElementById("nlName").value.trim();
    var email = document.getElementById("nlEmail").value.trim();
    if (!name) {
      btn.textContent = "Enter your name";
      btn.style.background = "var(--charcoal-plum)";
      setTimeout(function () {
        btn.textContent = "Subscribe";
        btn.style.background = "";
      }, 2500);
      return;
    }
    if (!email || !email.includes("@")) {
      btn.textContent = "Enter valid email";
      btn.style.background = "var(--charcoal-plum)";
      setTimeout(function () {
        btn.textContent = "Subscribe";
        btn.style.background = "";
      }, 2500);
      return;
    }
    btn.textContent = "Thank you ✓";
    btn.style.background = "#2d7a47";
    btn.disabled = true;
  };
})();
