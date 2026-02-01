/**
 * Cap Éloquence Theme JS
 * - Reveal on scroll
 * - Smooth scroll anchors
 * - Mobile menu toggle
 * - Mobile dropdown accordion (click to open/close)
 * - Desktop dropdown toggle
 * - Footer year
 * - Floating scroll buttons (top/bottom)
 */
(function () {
  "use strict";

  // -----------------------------
  // 1) Reveal on scroll
  // -----------------------------
  const revealEls = Array.from(document.querySelectorAll(".ce-reveal"));

  if ("IntersectionObserver" in window && revealEls.length) {
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: "0px 0px -10% 0px" }
    );

    revealEls.forEach((el) => io.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add("is-visible"));
  }

  // -----------------------------
  // Helpers
  // -----------------------------
  function getHeaderOffset() {
    const header = document.querySelector(".ce-site-header");
    if (!header) return 90;
    const rect = header.getBoundingClientRect();
    return Math.max(70, Math.round(rect.height + 14));
  }

  function scrollToTarget(hash) {
    if (!hash || hash.length < 2) return false;

    const id = hash.replace("#", "");
    const target = document.getElementById(id);
    if (!target) return false;

    const offset = getHeaderOffset();
    const top = target.getBoundingClientRect().top + window.pageYOffset - offset;

    window.scrollTo({ top, behavior: "smooth" });

    target.setAttribute("tabindex", "-1");
    target.focus({ preventScroll: true });

    return true;
  }

  function getAnchorHashFromHref(href) {
    if (!href) return null;
    if (href.startsWith("#")) return href;

    try {
      const url = new URL(href, window.location.origin);
      if (url.origin !== window.location.origin) return null;
      if (url.hash && url.hash.length > 1) return url.hash;
      return null;
    } catch (e) {
      return null;
    }
  }

  function isSameDocumentAnchor(href) {
    try {
      const url = new URL(href, window.location.origin);
      return (
        url.origin === window.location.origin &&
        url.pathname === window.location.pathname &&
        url.hash &&
        url.hash.length > 1
      );
    } catch (e) {
      return href && href.startsWith("#");
    }
  }

  // -----------------------------
  // 2) Mobile menu toggle
  // -----------------------------
  const toggleBtn = document.querySelector(".ce-nav-toggle");
  const mobileMenu = document.querySelector(".ce-mobile-menu");

  function closeMobileMenu() {
    if (!toggleBtn || !mobileMenu) return;
    mobileMenu.hidden = true;
    toggleBtn.setAttribute("aria-expanded", "false");
    document.documentElement.classList.remove("ce-mobile-open");
  }

  function openMobileMenu() {
    if (!toggleBtn || !mobileMenu) return;
    mobileMenu.hidden = false;
    toggleBtn.setAttribute("aria-expanded", "true");
    document.documentElement.classList.add("ce-mobile-open");
  }

  if (toggleBtn && mobileMenu) {
    closeMobileMenu();

    toggleBtn.addEventListener("click", () => {
      const expanded = toggleBtn.getAttribute("aria-expanded") === "true";
      if (expanded) closeMobileMenu();
      else openMobileMenu();
    });

    // Click on any link closes
    mobileMenu.addEventListener("click", (e) => {
      const a = e.target.closest("a[href]");
      if (!a) return;
      closeMobileMenu();
    });

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") closeMobileMenu();
    });

    document.addEventListener("click", (e) => {
      const isOpen = toggleBtn.getAttribute("aria-expanded") === "true";
      if (!isOpen) return;
      const insideMenu = mobileMenu.contains(e.target);
      const insideBtn = toggleBtn.contains(e.target);
      if (!insideMenu && !insideBtn) closeMobileMenu();
    });
  }

  // -----------------------------
  // 3) Mobile accordion (click to open/close)
  // -----------------------------
  function initMobileAccordion() {
    if (!mobileMenu) return;

    const groups = Array.from(mobileMenu.querySelectorAll(".ce-m-dd"));
    if (!groups.length) return;

    // ensure panels are closed by default
    groups.forEach((g) => {
      const btn = g.querySelector(".ce-m-dd-btn");
      const panel = g.querySelector(".ce-m-dd-panel");
      if (!btn || !panel) return;

      btn.setAttribute("aria-expanded", "false");
      panel.hidden = true;

      btn.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();

        const isOpen = btn.getAttribute("aria-expanded") === "true";

        // Close others (better UX)
        groups.forEach((other) => {
          const ob = other.querySelector(".ce-m-dd-btn");
          const op = other.querySelector(".ce-m-dd-panel");
          if (!ob || !op) return;
          ob.setAttribute("aria-expanded", "false");
          op.hidden = true;
        });

        // Toggle current
        if (!isOpen) {
          btn.setAttribute("aria-expanded", "true");
          panel.hidden = false;
        } else {
          btn.setAttribute("aria-expanded", "false");
          panel.hidden = true;
        }
      });
    });
  }
  initMobileAccordion();

  // -----------------------------
  // 4) Desktop dropdown (click to open/close)
  // -----------------------------
  function initDesktopDropdowns() {
    const dds = Array.from(document.querySelectorAll(".ce-nav-dd"));
    if (!dds.length) return;

    function closeAll() {
      dds.forEach((dd) => {
        dd.classList.remove("is-open");
        const b = dd.querySelector(".ce-dd-btn");
        if (b) b.setAttribute("aria-expanded", "false");
      });
    }

    dds.forEach((dd) => {
      const btn = dd.querySelector(".ce-dd-btn");
      if (!btn) return;

      btn.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();

        const isOpen = dd.classList.contains("is-open");
        closeAll();

        if (!isOpen) {
          dd.classList.add("is-open");
          btn.setAttribute("aria-expanded", "true");
        }
      });
    });

    document.addEventListener("click", () => closeAll());
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") closeAll();
    });
  }
  initDesktopDropdowns();

  // -----------------------------
  // 5) Anchor behavior
  // -----------------------------
  document.addEventListener("click", (e) => {
    const a = e.target.closest("a[href]");
    if (!a) return;

    const href = a.getAttribute("href") || "";
    const hash = getAnchorHashFromHref(href);
    if (!hash) return;

    const HOME = (window.CE_HOME_URL || window.location.origin + "/").replace(/\/+$/, "") + "/";
    const here = window.location.origin + window.location.pathname;

    const onHome =
      here === HOME ||
      window.location.pathname === "/" ||
      window.location.pathname === "" ||
      (window.location.pathname.endsWith("/") && (window.location.origin + window.location.pathname) === HOME);

    // If NOT on homepage, redirect to homepage + hash
    if (!onHome) {
      e.preventDefault();
      closeMobileMenu();
      window.location.href = HOME + hash;
      return;
    }

    // Same doc smooth scroll
    const sameDoc = isSameDocumentAnchor("#" + hash.replace("#", ""));
    if (!sameDoc) return;

    const ok = scrollToTarget(hash);
    if (!ok) return;

    closeMobileMenu();
    e.preventDefault();
    history.pushState(null, "", hash);
  });

  // -----------------------------
  // 6) Floating scroll buttons (top/bottom)
  // -----------------------------
  function ensureScrollFab() {
    if (document.querySelector(".ce-scroll-fab")) return;

    const wrap = document.createElement("div");
    wrap.className = "ce-scroll-fab";
    wrap.innerHTML = `
      <button class="ce-fab-btn ce-fab-up" type="button" aria-label="Aller en haut">↑</button>
      <button class="ce-fab-btn ce-fab-down" type="button" aria-label="Aller en bas">↓</button>
    `;
    document.body.appendChild(wrap);

    const up = wrap.querySelector(".ce-fab-up");
    const down = wrap.querySelector(".ce-fab-down");

    up.addEventListener("click", () => {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });

    down.addEventListener("click", () => {
      const bottom = Math.max(
        document.body.scrollHeight,
        document.documentElement.scrollHeight
      );
      window.scrollTo({ top: bottom, behavior: "smooth" });
    });

    function updateFab() {
      const y = window.scrollY || document.documentElement.scrollTop || 0;
      // show after a bit of scroll
      wrap.classList.toggle("is-visible", y > 240);
    }

    updateFab();
    window.addEventListener("scroll", updateFab, { passive: true });
  }

  // -----------------------------
  // On load: hash + year + FAB
  // -----------------------------
  window.addEventListener("load", () => {
    if (window.location.hash && window.location.hash.length > 1) {
      setTimeout(() => scrollToTarget(window.location.hash), 80);
    }

    const y = document.querySelector(".ce-year");
    if (y) y.textContent = String(new Date().getFullYear());

    ensureScrollFab();
  });

})();
