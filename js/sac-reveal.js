/* ==========================================================================
   SAC IIT Kharagpur — Subtle Fade-Up + Unblur Scroll Reveal (js/sac-reveal.js)
   Zero-dependency IntersectionObserver reveal loaded on inner pages via
   navbar.php. Cleans up filter/transform once done so modals and hover states
   stay crisp and unobstructed.
   ========================================================================== */
(function () {
  "use strict";

  if (
    !window.IntersectionObserver ||
    (window.matchMedia &&
      window.matchMedia("(prefers-reduced-motion: reduce)").matches)
  ) {
    return;
  }

  function initReveal() {
    var candidates = [];
    var seen = new Set();

    function shouldSkip(el) {
      if (!el || seen.has(el)) return true;
      if (
        el.closest(
          ".sac-header, .sac-footer, .modal, .reveal-section, .carousel-item:not(.active), .accordion-collapse:not(.show), [data-no-reveal]"
        )
      ) {
        return true;
      }
      // Never hide elements that wrap the navbar, footer, or a fixed modal dialog
      if (el.querySelector(".sac-header, .sac-footer, .modal")) {
        return true;
      }
      return false;
    }

    function add(el) {
      if (shouldSkip(el)) return;
      // Avoid nesting two animated wrappers (blur + opacity would compound)
      var parent = el.parentElement;
      while (parent) {
        if (seen.has(parent)) return;
        parent = parent.parentElement;
      }
      seen.add(el);
      candidates.push(el);
    }

    // Prefer panels & cards; fall back to top-level sections without panels
    var panels = document.querySelectorAll("main .panel, body > section .panel");
    panels.forEach(add);

    var statCards = document.querySelectorAll(".numbers .rect");
    statCards.forEach(add);

    var sectionSelectors =
      "main > section, body > section:not(.section0), [class^='s-'] > .container, .sponsor-section";
    document.querySelectorAll(sectionSelectors).forEach(function (sec) {
      if (sec.querySelector(".panel, .numbers .rect")) return;
      add(sec);
    });

    if (candidates.length === 0) return;

    function revealElement(el, delayMs) {
      if (delayMs > 0) {
        el.style.transitionDelay = delayMs + "ms";
      }
      el.classList.add("is-sac-visible");
      el.addEventListener(
        "transitionend",
        function cleanup(evt) {
          if (evt.target !== el) return;
          if (evt.propertyName === "opacity") {
            el.classList.add("is-sac-settled");
            el.style.transitionDelay = "";
            el.removeEventListener("transitionend", cleanup);
          }
        }
      );
      // Hard fallback so elements can never stay with filter/will-change
      window.setTimeout(function () {
        el.classList.add("is-sac-settled");
        el.style.transitionDelay = "";
      }, 900 + delayMs);
    }

    // Mark candidates ready for reveal
    candidates.forEach(function (el) {
      el.classList.add("sac-reveal");
    });

    var observer = new IntersectionObserver(
      function (entries, obs) {
        var staggerIdx = 0;
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          var el = entry.target;
          obs.unobserve(el);
          var delay = Math.min(staggerIdx * 55, 220);
          staggerIdx++;
          revealElement(el, delay);
        });
      },
      { threshold: 0.05, rootMargin: "0px 0px -20px 0px" }
    );

    candidates.forEach(function (el) {
      observer.observe(el);
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initReveal);
  } else {
    initReveal();
  }
})();
