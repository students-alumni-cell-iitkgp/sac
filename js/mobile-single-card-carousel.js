(function () {
  "use strict";

  const mobileViewport = window.matchMedia("(max-width: 767.98px)");
  const carousels = Array.from(document.querySelectorAll("[data-mobile-card-selector]"));

  function containsCardContent(column) {
    return column.querySelector("img, iframe, video, .card, .testimonial-card")
      && column.querySelector("h2, h3, h4, h5, h6, .card, .testimonial-card");
  }

  function makeIdsUnique(slide, suffix) {
    const idMap = new Map();
    Array.from(slide.querySelectorAll("[id]")).forEach((element, index) => {
      const oldId = element.id;
      const newId = `${oldId}-mobile-${suffix}-${index + 1}`;
      idMap.set(oldId, newId);
      element.id = newId;
    });

    Array.from(slide.querySelectorAll("*")).forEach((element) => {
      ["href", "data-target"].forEach((attribute) => {
        const value = element.getAttribute(attribute);
        if (value && value.startsWith("#") && idMap.has(value.slice(1))) {
          element.setAttribute(attribute, `#${idMap.get(value.slice(1))}`);
        }
      });

      ["aria-controls", "aria-labelledby", "for"].forEach((attribute) => {
        const value = element.getAttribute(attribute);
        if (value) {
          element.setAttribute(
            attribute,
            value.split(/\s+/).map((id) => idMap.get(id) || id).join(" ")
          );
        }
      });
    });
  }

  carousels.forEach((carousel) => {
    const inner = carousel.querySelector(".carousel-inner");
    const selector = carousel.getAttribute("data-mobile-card-selector");
    if (!inner || !selector || !carousel.id) {
      throw new Error("A mobile single-card carousel needs an id, selector, and carousel inner.");
    }

    const originalSlides = Array.from(inner.children, (slide) => slide.cloneNode(true));
    const indicators = carousel.querySelector(".carousel-indicators");
    const indicatorTemplate = indicators && indicators.firstElementChild
      ? indicators.firstElementChild.cloneNode(true)
      : null;
    let mobileSlideGroups = [];
    let mobileMode = false;
    let touchStartPoint = null;

    function updateIndicators(slideCount, activeIndex) {
      if (!indicators || !indicatorTemplate) {
        return;
      }

      const updatedIndicators = Array.from({ length: slideCount }, (_, index) => {
        const indicator = indicatorTemplate.cloneNode(true);
        indicator.setAttribute("data-slide-to", String(index));
        indicator.setAttribute("aria-label", `Slide ${index + 1}`);
        indicator.classList.toggle("active", index === activeIndex);
        return indicator;
      });
      indicators.replaceChildren(...updatedIndicators);
    }

    function createMobileSlides() {
      const slides = [];
      const groups = [];

      originalSlides.forEach((sourceSlide, groupIndex) => {
        const columns = Array.from(sourceSlide.querySelectorAll(selector));
        const cards = columns.filter(containsCardContent);

        if (cards.length === 0) {
          slides.push(sourceSlide.cloneNode(true));
          groups.push(groupIndex);
          return;
        }

        cards.forEach((card) => {
          const slide = sourceSlide.cloneNode(true);
          const slideColumns = Array.from(slide.querySelectorAll(selector));
          const selectedIndex = columns.indexOf(card);
          const selectedColumn = slideColumns[selectedIndex];

          slideColumns.forEach((column, index) => {
            if (index !== selectedIndex) {
              column.remove();
            }
          });

          if (!selectedColumn) {
            throw new Error(`Could not find a mobile card column in carousel ${carousel.id}.`);
          }

          selectedColumn.style.flex = "0 0 100%";
          selectedColumn.style.maxWidth = "100%";
          selectedColumn.style.width = "100%";
          selectedColumn.parentElement.classList.add("justify-content-center");
          slides.push(slide);
          groups.push(groupIndex);
        });
      });

      return { slides, groups };
    }

    function render(useMobileSlides) {
      const currentSlides = Array.from(inner.children);
      const currentIndex = currentSlides.findIndex((slide) => slide.classList.contains("active"));
      const currentGroup = mobileMode
        ? (mobileSlideGroups[currentIndex] || 0)
        : Math.max(currentIndex, 0);

      let slides;
      let groups;
      if (useMobileSlides) {
        ({ slides, groups } = createMobileSlides());
      } else {
        slides = originalSlides.map((slide) => slide.cloneNode(true));
        groups = slides.map((_, index) => index);
      }

      const activeIndex = useMobileSlides
        ? Math.max(groups.indexOf(currentGroup), 0)
        : Math.min(currentGroup, slides.length - 1);

      slides.forEach((slide, index) => {
        slide.classList.toggle("active", index === activeIndex);
        if (useMobileSlides) {
          makeIdsUnique(slide, `${carousel.id}-${index + 1}`);
        }
      });

      window.jQuery(carousel).carousel("pause");
      window.jQuery(carousel).carousel("dispose");
      inner.replaceChildren(...slides);
      updateIndicators(slides.length, activeIndex);
      window.jQuery(carousel).carousel();

      mobileSlideGroups = useMobileSlides ? groups : [];
      mobileMode = useMobileSlides;
    }

    function syncViewport() {
      if (mobileViewport.matches !== mobileMode) {
        render(mobileViewport.matches);
      }
    }

    carousel.addEventListener("touchstart", (event) => {
      if (!mobileMode || event.touches.length !== 1) {
        touchStartPoint = null;
        return;
      }

      touchStartPoint = {
        x: event.touches[0].clientX,
        y: event.touches[0].clientY
      };
    }, { passive: true });

    carousel.addEventListener("touchend", (event) => {
      if (!mobileMode || !touchStartPoint || event.changedTouches.length !== 1) {
        touchStartPoint = null;
        return;
      }

      const deltaX = touchStartPoint.x - event.changedTouches[0].clientX;
      const deltaY = touchStartPoint.y - event.changedTouches[0].clientY;
      touchStartPoint = null;

      if (Math.abs(deltaX) >= 40 && Math.abs(deltaX) > Math.abs(deltaY)) {
        window.jQuery(carousel).carousel(deltaX > 0 ? "next" : "prev");
      }
    }, { passive: true });

    carousel.addEventListener("touchcancel", () => {
      touchStartPoint = null;
    }, { passive: true });

    if (mobileViewport.matches) {
      render(true);
    }

    if (mobileViewport.addEventListener) {
      mobileViewport.addEventListener("change", syncViewport);
    } else {
      mobileViewport.addListener(syncViewport);
    }
  });
})();
