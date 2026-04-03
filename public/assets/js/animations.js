(() => {
  const items = document.querySelectorAll(".animate-fade-up");
  if (!("IntersectionObserver" in window) || items.length === 0) {
    items.forEach((el) => el.classList.add("in-view"));
    return;
  }

  items.forEach((el) => {
    const delay = el.getAttribute("data-delay");
    if (delay) {
      el.style.setProperty("--delay", delay);
    }
  });

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("in-view");
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.2 }
  );

  items.forEach((el) => observer.observe(el));
})();

(() => {
  const header = document.querySelector(".site-header");
  const toggle = document.querySelector(".nav-toggle");
  const nav = document.getElementById("primary-nav");
  const overlay = document.querySelector(".nav-overlay");
  if (!header || !toggle || !nav) {
    return;
  }

  const setExpanded = (isOpen) => {
    toggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
  };

  const closeMenu = () => {
    header.classList.remove("nav-open");
    setExpanded(false);
  };

  toggle.addEventListener("click", () => {
    const isOpen = header.classList.toggle("nav-open");
    setExpanded(isOpen);
  });

  nav.addEventListener("click", (event) => {
    const target = event.target;
    if (target && target.matches("a")) {
      closeMenu();
    }
  });

  if (overlay) {
    overlay.addEventListener("click", closeMenu);
  }

  document.addEventListener("click", (event) => {
    if (!header.classList.contains("nav-open")) {
      return;
    }
    const target = event.target;
    if (!target) {
      return;
    }
    if (nav.contains(target) || toggle.contains(target)) {
      return;
    }
    closeMenu();
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
      closeMenu();
    }
  });

  let touchStartX = 0;
  let touchStartY = 0;
  document.addEventListener(
    "touchstart",
    (event) => {
      if (!header.classList.contains("nav-open")) {
        return;
      }
      const touch = event.touches[0];
      if (!touch) {
        return;
      }
      touchStartX = touch.clientX;
      touchStartY = touch.clientY;
    },
    { passive: true }
  );

  document.addEventListener(
    "touchend",
    (event) => {
      if (!header.classList.contains("nav-open")) {
        return;
      }
      const touch = event.changedTouches[0];
      if (!touch) {
        return;
      }
      const deltaX = touch.clientX - touchStartX;
      const deltaY = touch.clientY - touchStartY;
      const distance = Math.hypot(deltaX, deltaY);
      if (distance > 70) {
        closeMenu();
      }
    },
    { passive: true }
  );

  window.addEventListener("resize", () => {
    if (window.innerWidth > 720) {
      closeMenu();
    }
  });
})();
