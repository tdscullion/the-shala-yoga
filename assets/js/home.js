/* ============================================================
   THE SHALA — home.js
   Course carousel · Testimonials carousel · Blog carousel ·
   Newsletter form validation
   ============================================================ */
(function () {
  "use strict";

  /* Generic slider factory */
  function makeSlider(trackId, { swipe = false, controls = null } = {}) {
    var pos = 0;
    var track = document.getElementById(trackId);
    if (!track) return function () {};
    var cards = Array.from(track.children);

    function shift(dir) {
      if (cards.length < 2) {
        if (controls) controls.hidden = true;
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
      if (controls) controls.hidden = maxPos === 0;
      pos = Math.max(0, Math.min(pos + dir, maxPos));
      var offset = pos > 0 && pos === maxPos ? overflow : pos * step;
      track.style.transform = "translateX(-" + offset + "px)";
    }

    window.addEventListener("resize", function () {
      shift(0);
    });

    if (controls) shift(0);

    if (swipe) {
      var viewport = track.parentElement;
      var gesture = null;
      var suppressClickUntil = 0;

      viewport.addEventListener("pointerdown", function (event) {
        suppressClickUntil = 0;
        if (event.pointerType !== "touch") return;
        gesture = event.isPrimary
          ? { id: event.pointerId, x: event.clientX, y: event.clientY, horizontal: false }
          : null;
      });

      viewport.addEventListener("pointermove", function (event) {
        if (!gesture || gesture.id !== event.pointerId || gesture.horizontal) return;
        var dx = Math.abs(event.clientX - gesture.x);
        var dy = Math.abs(event.clientY - gesture.y);
        if (dy >= 12 && dy >= dx) {
          gesture = null;
          return;
        }
        if (dx >= 12 && dx > dy * 1.25) {
          gesture.horizontal = true;
          try {
            viewport.setPointerCapture(event.pointerId);
          } catch (error) {
            if (error.name !== "NotFoundError") throw error;
          }
        }
      });

      viewport.addEventListener("pointerup", function (event) {
        if (!gesture || event.pointerId !== gesture.id) return;
        var dx = event.clientX - gesture.x;
        var dy = event.clientY - gesture.y;
        var horizontal = gesture.horizontal;
        gesture = null;
        if (Math.abs(dx) < 28 || (!horizontal && Math.abs(dx) <= Math.abs(dy) * 1.25)) return;
        suppressClickUntil = performance.now() + 400;
        shift(dx < 0 ? 1 : -1);
      });

      function cancelGesture(event) {
        if (gesture && event.pointerId === gesture.id) gesture = null;
      }

      viewport.addEventListener("pointercancel", cancelGesture);
      viewport.addEventListener("lostpointercapture", function (event) {
        if (event.target === viewport) cancelGesture(event);
      });

      viewport.addEventListener("click", function (event) {
        if (event.detail === 0 || performance.now() >= suppressClickUntil) return;
        suppressClickUntil = 0;
        event.preventDefault();
        event.stopPropagation();
      }, true);
    }

    return shift;
  }

  /* Expose sliders to inline onclick handlers */
  window.shiftCar = makeSlider("carTrack", { swipe: true });
  window.shiftTesti = makeSlider("testiTrack", {
    swipe: true,
    controls: document.getElementById("testiCarouselControls"),
  });
  window.shiftBlog = makeSlider("blogTrack", { swipe: true });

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
