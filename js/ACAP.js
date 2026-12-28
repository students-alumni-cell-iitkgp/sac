let nCount = (selector) => {
  const prefersReduced =
    window.matchMedia &&
    window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const duration = 850;

  $(selector).each(function () {
    const $el = $(this);
    const raw = $el.text().trim();
    const target = parseFloat(raw.replace(/,/g, ""));
    if (!Number.isFinite(target) || prefersReduced) {
      return;
    }

    const startTime = performance.now();

    function tick(now) {
      const progress = Math.min((now - startTime) / duration, 1);
      // Fast ease-out cubic so stats feel crisp and responsive
      const eased = 1 - Math.pow(1 - progress, 3);
      const current = Math.round(target * eased);
      $el.text(current);

      if (progress < 1) {
        window.requestAnimationFrame(tick);
      } else {
        $el.text(raw);
      }
    }

    window.requestAnimationFrame(tick);
  });
};

(function () {
  let animated = false;

  function maybeStartCounters() {
    const $numbers = $(".numbers");
    if (animated || !$numbers.length) {
      return;
    }

    const oTop = $numbers.offset().top - window.innerHeight;
    if ($(window).scrollTop() >= oTop) {
      animated = true;
      nCount(".rect > h1");
    }
  }

  function updateStickyNav() {
    const $section2 = $(".section-2");
    const $navbar = $(".navbar");
    if (!$section2.length || !$navbar.length) {
      return;
    }

    const oTop = $section2.offset().top - window.innerHeight;
    $navbar.toggleClass("sticky", $(window).scrollTop() > oTop);
  }

  $(window).on("scroll", function () {
    maybeStartCounters();
    updateStickyNav();
  });

  $(maybeStartCounters);
})();
