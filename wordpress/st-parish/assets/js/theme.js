/**
 * St. Parish — nav scroll state, mobile menu, reveal-on-scroll.
 */
(function () {
  "use strict";

  var header = document.querySelector("[data-site-header]");
  var toggle = document.querySelector("[data-nav-toggle]");
  var mobileNav = document.querySelector("[data-mobile-nav]");

  function setScrolled() {
    if (!header) return;
    if (window.scrollY > 24 || (header.classList.contains("is-open"))) {
      header.classList.add("is-scrolled");
    } else {
      header.classList.remove("is-scrolled");
    }
  }

  if (header) {
    setScrolled();
    window.addEventListener("scroll", setScrolled, { passive: true });
  }

  if (toggle && header) {
    toggle.addEventListener("click", function () {
      var open = header.classList.toggle("is-open");
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
      document.body.style.overflow = open ? "hidden" : "";
      setScrolled();
    });
  }

  if (mobileNav) {
    mobileNav.addEventListener("click", function (e) {
      if (e.target.closest("a") && header) {
        header.classList.remove("is-open");
        document.body.style.overflow = "";
        if (toggle) toggle.setAttribute("aria-expanded", "false");
        setScrolled();
      }
    });
  }

  var reduce =
    window.matchMedia &&
    window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  if (!reduce && "IntersectionObserver" in window) {
    var reveals = document.querySelectorAll(".reveal");
    var io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            io.unobserve(entry.target);
          }
        });
      },
      { rootMargin: "0px 0px -8% 0px", threshold: 0.12 }
    );
    reveals.forEach(function (el) {
      io.observe(el);
    });
  } else {
    document.querySelectorAll(".reveal").forEach(function (el) {
      el.classList.add("is-visible");
    });
  }
})();
