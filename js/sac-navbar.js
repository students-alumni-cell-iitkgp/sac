/* ==========================================================================
   SAC IIT Kharagpur — Unified Navbar Script (js/sac-navbar.js)
   Vanilla JS, zero dependencies, zero page-fade/sliding animations.
   Handles: Light/Dark theme persistence, desktop dropdowns, mobile drawer.
   ========================================================================== */

(function () {
  "use strict";

  var THEME_KEY = "sac-theme";

  function initThemeToggle() {
    var root = document.documentElement;
    var toggle = document.getElementById("sacThemeToggle");

    function applyTheme(theme) {
      var normalized = theme === "light" ? "light" : "dark";
      root.setAttribute("data-theme", normalized);
      root.style.colorScheme = normalized;
      if (document.body) {
        document.body.setAttribute("data-theme", normalized);
      }

      if (toggle) {
        var isDark = normalized === "dark";
        var nextLabel = "Switch to " + (isDark ? "light" : "dark") + " theme";
        toggle.setAttribute("aria-pressed", String(isDark));
        toggle.setAttribute("aria-label", nextLabel);
        toggle.setAttribute("title", nextLabel);
      }

      try {
        window.localStorage.setItem(THEME_KEY, normalized);
      } catch (e) {
        /* Storage unavailable in restricted browser contexts */
      }
    }

    var saved = null;
    try {
      saved = window.localStorage.getItem(THEME_KEY);
    } catch (e) {}

    var initial = (saved === "light" || saved === "dark")
      ? saved
      : (root.getAttribute("data-theme") || "light");
    applyTheme(initial);

    if (toggle) {
      toggle.addEventListener("click", function () {
        var current = root.getAttribute("data-theme") === "light" ? "light" : "dark";
        applyTheme(current === "dark" ? "light" : "dark");
      });
    }
  }

  function initDesktopDropdowns() {
    var items = Array.prototype.slice.call(document.querySelectorAll(".sac-nav-item[data-dropdown]"));
    if (!items.length) return;

    function closeAll(exceptItem) {
      items.forEach(function (item) {
        if (item === exceptItem) return;
        item.classList.remove("is-open");
        var btn = item.querySelector(".sac-nav-trigger");
        if (btn) btn.setAttribute("aria-expanded", "false");
      });
    }

    items.forEach(function (item) {
      var trigger = item.querySelector(".sac-nav-trigger");
      if (!trigger) return;

      trigger.addEventListener("click", function (event) {
        event.preventDefault();
        event.stopPropagation();
        var isOpen = item.classList.contains("is-open");
        closeAll(item);
        if (!isOpen) {
          item.classList.add("is-open");
          trigger.setAttribute("aria-expanded", "true");
        } else {
          item.classList.remove("is-open");
          trigger.setAttribute("aria-expanded", "false");
        }
      });

      item.addEventListener("focusout", function (event) {
        if (!item.contains(event.relatedTarget)) {
          item.classList.remove("is-open");
          trigger.setAttribute("aria-expanded", "false");
        }
      });
    });

    document.addEventListener("click", function (event) {
      if (!event.target.closest(".sac-nav-item[data-dropdown]")) {
        closeAll(null);
      }
    });

    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape") {
        closeAll(null);
      }
    });
  }

  function initMobileNav() {
    var menuBtn = document.getElementById("sacMobileMenuBtn");
    var drawer = document.getElementById("sacMobileNav");
    if (!menuBtn || !drawer) return;

    function setOpen(open) {
      drawer.hidden = !open;
      drawer.classList.toggle("is-open", open);
      menuBtn.setAttribute("aria-expanded", String(open));
      drawer.setAttribute("aria-hidden", String(!open));
    }

    setOpen(false);

    menuBtn.addEventListener("click", function () {
      setOpen(menuBtn.getAttribute("aria-expanded") !== "true");
    });

    var triggers = Array.prototype.slice.call(drawer.querySelectorAll(".sac-mobile-trigger"));
    triggers.forEach(function (trigger) {
      trigger.addEventListener("click", function () {
        var panelId = trigger.getAttribute("aria-controls");
        var panel = panelId ? document.getElementById(panelId) : null;
        if (!panel) return;
        var expanded = trigger.getAttribute("aria-expanded") === "true";
        trigger.setAttribute("aria-expanded", String(!expanded));
        panel.classList.toggle("is-open", !expanded);
      });
    });

    var desktopMq = window.matchMedia("(min-width: 1024px)");
    function handleResize(e) {
      if (e.matches) setOpen(false);
    }
    if (desktopMq.addEventListener) {
      desktopMq.addEventListener("change", handleResize);
    } else if (desktopMq.addListener) {
      desktopMq.addListener(handleResize);
    }

    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape" && drawer.classList.contains("is-open")) {
        setOpen(false);
        menuBtn.focus();
      }
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    initThemeToggle();
    initDesktopDropdowns();
    initMobileNav();
  });
})();
