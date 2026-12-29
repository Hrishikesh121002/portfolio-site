(() => {
  "use strict";

  const root = document.documentElement;
  const themeButton = document.getElementById("theme-toggle");
  const progressBar = document.getElementById("scroll-progress");
  const hero = document.querySelector(".hero");
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

  const updateThemeLabel = () => {
    if (!themeButton) return;
    const isDark = root.dataset.theme === "dark";
    themeButton.setAttribute("aria-label", isDark ? "Switch to light mode" : "Switch to dark mode");
  };

  updateThemeLabel();
  themeButton?.addEventListener("click", () => {
    root.dataset.theme = root.dataset.theme === "dark" ? "light" : "dark";
    try {
      localStorage.setItem("portfolio-theme", root.dataset.theme);
    } catch (error) {
      // Storage may be unavailable in private browsing or strict privacy modes.
    }
    updateThemeLabel();
  });

  let scrollFrame = 0;
  const updateScrollEffects = () => {
    scrollFrame = 0;
    const scrollable = document.documentElement.scrollHeight - window.innerHeight;
    const progress = scrollable > 0 ? window.scrollY / scrollable : 0;
    progressBar?.style.setProperty("transform", `scaleX(${Math.min(1, Math.max(0, progress))})`);

    if (hero && !reduceMotion.matches) {
      const parallax = Math.min(92, Math.max(0, window.scrollY * 0.14));
      hero.style.setProperty("--parallax-offset", `${parallax.toFixed(1)}px`);
    }
  };
  const requestScrollUpdate = () => {
    if (!scrollFrame) scrollFrame = window.requestAnimationFrame(updateScrollEffects);
  };
  window.addEventListener("scroll", requestScrollUpdate, { passive: true });
  window.addEventListener("resize", requestScrollUpdate, { passive: true });
  updateScrollEffects();

  const revealElements = [...document.querySelectorAll(".reveal")];
  document.querySelectorAll("[data-stagger]").forEach((group) => {
    [...group.children].forEach((item, index) => {
      item.style.setProperty("--reveal-delay", `${Math.min(index * 90, 270)}ms`);
    });
  });
  document.querySelectorAll(".hero .reveal").forEach((item, index) => {
    item.style.setProperty("--reveal-delay", `${Math.min(index * 72, 288)}ms`);
  });

  const animateSkillBars = (container) => {
    container.querySelectorAll("[data-skill-bar]").forEach((bar) => {
      const level = Number.parseFloat(bar.dataset.level || "100");
      const scale = Math.max(0, Math.min(100, level)) / 100;
      bar.style.setProperty("--skill-scale", String(scale));
      bar.classList.add("is-filled");
    });
  };

  const observerTargets = [
    ...revealElements,
    ...document.querySelectorAll(".section-divider"),
    ...document.querySelectorAll(".skill-meters")
  ];

  if ("IntersectionObserver" in window && !reduceMotion.matches) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const element = entry.target;
        if (element.matches(".reveal")) element.classList.add("is-visible");
        if (element.matches(".section-divider")) element.classList.add("is-visible");
        if (element.matches(".skill-meters")) animateSkillBars(element);
        observer.unobserve(element);
      });
    }, { threshold: 0.14, rootMargin: "0px 0px -28px 0px" });

    observerTargets.forEach((element) => observer.observe(element));
  } else {
    revealElements.forEach((element) => element.classList.add("is-visible"));
    document.querySelectorAll(".section-divider").forEach((element) => element.classList.add("is-visible"));
    document.querySelectorAll(".skill-meters").forEach(animateSkillBars);
  }

  hero?.classList.add("is-active");

  document.querySelectorAll(".navbar-nav .nav-link").forEach((link) => {
    link.addEventListener("click", () => {
      const nav = document.getElementById("nav");
      if (nav?.classList.contains("show") && window.bootstrap?.Collapse) {
        window.bootstrap.Collapse.getOrCreateInstance(nav).hide();
      }
    });
  });
})();
