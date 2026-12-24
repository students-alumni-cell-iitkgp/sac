/* ==========================================================================
   SAC IIT Kharagpur — Homepage Carousels & Image Fallback (js/sac-home.js)
   Navbar/theme/mobile menu logic lives in js/sac-navbar.js (shared).
   Vanilla JS, zero dependencies, supports any carousel item count.
   ========================================================================== */

(function () {
  "use strict";

  var CAROUSEL_INTERVAL_MS = 4500;

  function initCarousel(shell) {
    var cards = Array.prototype.slice.call(shell.querySelectorAll(".sac-carousel-card"));
    var dots = Array.prototype.slice.call(shell.querySelectorAll(".sac-carousel-dot"));
    var counter = shell.querySelector("[data-carousel-counter]");
    var prevBtn = shell.querySelector("[data-carousel-prev]");
    var nextBtn = shell.querySelector("[data-carousel-next]");
    var length = cards.length;
    if (length === 0) return;

    var active = 0;
    var paused = false;
    var timerId = null;
    var reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

    function positionFor(index) {
      var offset = (index - active + length) % length;
      if (offset === 0) return "center";
      if (offset === 1) return "right";
      if (offset === length - 1) return "left";
      return "hidden";
    }

    function render() {
      cards.forEach(function (card, index) {
        var pos = positionFor(index);
        var isSide = pos === "left" || pos === "right";
        card.setAttribute("data-position", pos);
        card.setAttribute("tabindex", isSide ? "0" : "-1");
        if (isSide) {
          var title = card.getAttribute("data-card-title") || "item";
          card.setAttribute("role", "button");
          card.setAttribute("aria-label", "Bring " + title + " into focus");
        } else {
          card.removeAttribute("role");
          card.removeAttribute("aria-label");
        }
      });

      dots.forEach(function (dot, index) {
        dot.setAttribute("aria-current", index === active ? "true" : "false");
      });

      if (counter) {
        counter.textContent = (active + 1) + " / " + length;
      }
    }

    function goTo(index) {
      active = ((index % length) + length) % length;
      render();
    }

    function startAutoplay() {
      stopAutoplay();
      if (paused || reducedMotion.matches || length < 2) return;
      timerId = window.setInterval(function () {
        goTo(active + 1);
      }, CAROUSEL_INTERVAL_MS);
    }

    function stopAutoplay() {
      if (timerId !== null) {
        window.clearInterval(timerId);
        timerId = null;
      }
    }

    cards.forEach(function (card, index) {
      card.addEventListener("click", function (event) {
        var pos = card.getAttribute("data-position");
        if (pos === "left" || pos === "right") {
          event.preventDefault();
          goTo(index);
          startAutoplay();
        }
      });

      card.addEventListener("keydown", function (event) {
        var pos = card.getAttribute("data-position");
        if ((pos === "left" || pos === "right") && (event.key === "Enter" || event.key === " ")) {
          event.preventDefault();
          goTo(index);
          startAutoplay();
        }
      });
    });

    if (prevBtn) {
      prevBtn.addEventListener("click", function () {
        goTo(active - 1);
        startAutoplay();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener("click", function () {
        goTo(active + 1);
        startAutoplay();
      });
    }

    dots.forEach(function (dot, index) {
      dot.addEventListener("click", function () {
        goTo(index);
        startAutoplay();
      });
    });

    shell.addEventListener("mouseenter", function () {
      paused = true;
      stopAutoplay();
    });

    shell.addEventListener("mouseleave", function () {
      paused = false;
      startAutoplay();
    });

    shell.addEventListener("focusin", function () {
      paused = true;
      stopAutoplay();
    });

    shell.addEventListener("focusout", function (event) {
      if (!shell.contains(event.relatedTarget)) {
        paused = false;
        startAutoplay();
      }
    });

    render();
    startAutoplay();
  }

  function initImageFallbacks() {
    var images = Array.prototype.slice.call(document.querySelectorAll(".sac-card-img"));
    images.forEach(function (img) {
      function markBroken() {
        var wrapper = img.closest(".sac-card-media");
        if (wrapper) wrapper.classList.add("is-broken");
      }
      if (img.complete && img.naturalWidth === 0) {
        markBroken();
      } else {
        img.addEventListener("error", markBroken);
      }
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    var shells = Array.prototype.slice.call(document.querySelectorAll("[data-carousel]"));
    shells.forEach(initCarousel);
    initImageFallbacks();
  });
})();
