/* ============================================================
   THE SHALA — course.js
   Individual course page template
   Gallery lightbox · Testimonials carousel ·
   Accordion · Sticky booking bar ·
   Related courses scroll · Express Interest form
   ============================================================ */
(function () {
  "use strict";

  /* ── GALLERY LIGHTBOX ──────────────────────────────────────
     TODO WordPress: pass image array via wp_localize_script()
     from the ACF gallery field on the course CPT.
  ─────────────────────────────────────────────────────────── */
  // var galleryImgs = [
  //   {
  //     src: "assets/images/course-kids-yoga-1.jpg",
  //     alt: "Charli Van Ness — lead teacher",
  //   },
  //   {
  //     src: "assets/images/course-kids-yoga-2.jpg",
  //     alt: "Kids yoga in practice",
  //   },
  //   { src: "assets/images/course-kids-yoga-3.jpg", alt: "Kids yoga class" },
  //   { src: "assets/images/course-kids-yoga-4.jpg", alt: "Kids yoga training" },
  //   { src: "assets/images/course-kids-yoga-5.jpg", alt: "Kula Kids group" },
  // ];
  var galleryImgs = window.courseGalleryImgs || [];

  var currentImg = 0;
  var lightbox = document.getElementById("lightbox");
  var lightboxImg = document.getElementById("lightboxImg");
  var lightboxCounter = document.getElementById("lightboxCounter");

  // function openLightbox(idx) {
  //   currentImg = idx;
  //   lightboxImg.src = galleryImgs[idx].src;
  //   lightboxImg.alt = galleryImgs[idx].alt;
  //   lightboxCounter.textContent = idx + 1 + " / " + galleryImgs.length;
  //   lightbox.classList.add("open");
  //   document.body.style.overflow = "hidden";
  // }
  function openLightbox(idx) {
    if (!galleryImgs.length || !galleryImgs[idx] || !lightbox || !lightboxImg) {
      return;
    }

    currentImg = idx;
    lightboxImg.src = galleryImgs[idx].src;
    lightboxImg.alt = galleryImgs[idx].alt || "";
    lightboxCounter.textContent = idx + 1 + " / " + galleryImgs.length;
    lightbox.classList.add("open");
    document.body.style.overflow = "hidden";
  }

  function closeLightbox() {
    if (!lightbox) {
      return;
    }

    lightbox.classList.remove("open");
    document.body.style.overflow = "";
  }

  function closeLightboxOnBg(e) {
    if (e.target === lightbox) {
      closeLightbox();
    }
  }

  // function shiftLightbox(dir) {
  //   currentImg = (currentImg + dir + galleryImgs.length) % galleryImgs.length;
  //   lightboxImg.src = galleryImgs[currentImg].src;
  //   lightboxImg.alt = galleryImgs[currentImg].alt;
  //   lightboxCounter.textContent = currentImg + 1 + " / " + galleryImgs.length;
  // }
  function shiftLightbox(dir) {
    if (!galleryImgs.length || !lightboxImg) {
      return;
    }

    currentImg = (currentImg + dir + galleryImgs.length) % galleryImgs.length;
    lightboxImg.src = galleryImgs[currentImg].src;
    lightboxImg.alt = galleryImgs[currentImg].alt || "";
    lightboxCounter.textContent = currentImg + 1 + " / " + galleryImgs.length;
  }

  document.addEventListener("keydown", function (e) {
    if (!lightbox || !lightbox.classList.contains("open")) {
      return;
    }
    if (e.key === "Escape") {
      closeLightbox();
    }
    if (e.key === "ArrowRight") {
      shiftLightbox(1);
    }
    if (e.key === "ArrowLeft") {
      shiftLightbox(-1);
    }
  });

  window.openLightbox = openLightbox;
  window.closeLightbox = closeLightbox;
  window.closeLightboxOnBg = closeLightboxOnBg;
  window.shiftLightbox = shiftLightbox;

  /* ── EXPRESS INTEREST FORM ───────────────────────────────────
     TODO WordPress: wire to CF7 or WPForms.
  ─────────────────────────────────────────────────────────── */
  function handleInterestSubmit(btn) {
    var name = document.getElementById("int-name").value.trim();
    var email = document.getElementById("int-email").value.trim();

    if (!name || !email) {
      btn.textContent = "Please fill in your name and email \u2191";
      btn.style.background = "var(--charcoal-plum)";
      setTimeout(function () {
        btn.textContent = "Register My Interest \u2192";
        btn.style.background = "";
      }, 2500);
      return;
    }

    btn.textContent = "Thank you \u2013 we\u2019ll be in touch soon \u2713";
    btn.style.background = "#2d7a47";
    btn.disabled = true;
  }

  window.handleInterestSubmit = handleInterestSubmit;

  /* ── ACCORDION ─────────────────────────────────────────────
     Single-open: close all, then open clicked item.
  ─────────────────────────────────────────────────────────── */
  function toggleAcc(trigger) {
    var body = trigger.nextElementSibling;
    var isOpen = trigger.classList.contains("open");

    document.querySelectorAll(".acc-trigger").forEach(function (t) {
      t.classList.remove("open");
      t.nextElementSibling.classList.remove("open");
    });

    if (!isOpen) {
      trigger.classList.add("open");
      body.classList.add("open");
    }
  }

  window.toggleAcc = toggleAcc;

  /* ── STICKY BOOKING BAR ─────────────────────────────────────
     Desktop: shows after course header (#top) scrolls out.
     Mobile:  shows after .side-col scrolls out of view.
  ─────────────────────────────────────────────────────────── */
  var hero = document.getElementById("top");
  var sideCol = document.querySelector(".side-col");
  // The Yoga Philosophy Club template uses its own hero observer.
  var bar = document.querySelector("#main-content #bookingBar");

  function isMobile() {
    return window.matchMedia("(max-width:900px)").matches;
  }

  function updateBar() {
    var target = isMobile() && sideCol ? sideCol : hero;
    if (!target || !bar) {
      return;
    }
    var rect = target.getBoundingClientRect();
    var scrolledPast = rect.bottom < 80;
    bar.classList.toggle("visible", scrolledPast);
  }

  if (bar) {
    updateBar();
    window.addEventListener("scroll", updateBar, { passive: true });
    window.addEventListener("resize", updateBar);
  }

  /* ── TESTIMONIALS CAROUSEL ────────────────────────────────── */
  var touchCarousel = window.matchMedia("(hover: none) and (pointer: coarse)");

  function makeTestimonialSlider() {
    var track = document.getElementById("testiTrack");
    if (!track) return function () {};
    var viewport = track.parentElement;
    var controls = document.getElementById("courseTestimonialArrows");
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

    updateLayout();

    return shift;
  }

  window.shiftTesti = makeTestimonialSlider();

  /* ── RELATED COURSES — arrow-driven scroll ───────────────── */
  function shiftRelated(dir) {
    var grid = document.getElementById("relatedGrid");
    if (!grid) {
      return;
    }
    var card = grid.querySelector(".rc");
    if (!card) {
      return;
    }
    var step = card.offsetWidth + 12;
    grid.scrollBy({ left: dir * step, behavior: "smooth" });
  }

  window.shiftRelated = shiftRelated;
})();
