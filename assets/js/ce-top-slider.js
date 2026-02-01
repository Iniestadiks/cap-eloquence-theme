(() => {
  const sliders = document.querySelectorAll(".ce-top-slider");
  if (!sliders.length) return;

  sliders.forEach((slider) => {
    const slides = Array.from(slider.querySelectorAll(".ce-slide"));
    const btnPrev = slider.querySelector(".ce-prev");
    const btnNext = slider.querySelector(".ce-next");
    const dotsWrap = slider.querySelector(".ce-slider-dots");

    if (!slides.length) return;

    let index = 0;
    let timer = null;

    // ✅ plus rapide par défaut (2.8s)
    const interval = parseInt(slider.getAttribute("data-interval") || "2800", 10);
    const autoplay = slider.getAttribute("data-autoplay") !== "false"; // true par défaut

    // dots
    let dots = [];
    if (dotsWrap) {
      dotsWrap.innerHTML = "";
      dots = slides.map((_, i) => {
        const d = document.createElement("span");
        d.className = "ce-slider-dot" + (i === 0 ? " is-active" : "");
        d.setAttribute("role", "button");
        d.setAttribute("aria-label", `Aller à la photo ${i + 1}`);
        d.addEventListener("click", () => goTo(i, true));
        dotsWrap.appendChild(d);
        return d;
      });
    }

    const setActive = (i) => {
      slides.forEach((s, n) => s.classList.toggle("is-active", n === i));
      dots.forEach((d, n) => d.classList.toggle("is-active", n === i));
    };

    const goTo = (i, userAction = false) => {
      index = (i + slides.length) % slides.length;
      setActive(index);
      if (userAction) restart();
    };

    const next = () => goTo(index + 1);
    const prev = () => goTo(index - 1);

    const stop = () => {
      if (timer) clearInterval(timer);
      timer = null;
    };

    const start = () => {
      if (!autoplay) return;
      stop();
      timer = setInterval(next, interval);
    };

    const restart = () => {
      stop();
      start();
    };

    btnNext && btnNext.addEventListener("click", () => goTo(index + 1, true));
    btnPrev && btnPrev.addEventListener("click", () => goTo(index - 1, true));

    // pause au hover (desktop)
    slider.addEventListener("mouseenter", stop);
    slider.addEventListener("mouseleave", start);

    // swipe mobile
    let startX = 0;
    let dx = 0;

    slider.addEventListener(
      "touchstart",
      (e) => {
        startX = e.touches[0].clientX;
        dx = 0;
        stop();
      },
      { passive: true }
    );

    slider.addEventListener(
      "touchmove",
      (e) => {
        dx = e.touches[0].clientX - startX;
      },
      { passive: true }
    );

    slider.addEventListener("touchend", () => {
      if (Math.abs(dx) > 40) {
        dx < 0 ? next() : prev();
      }
      start();
    });

    // clavier (bonus)
    slider.setAttribute("tabindex", "0");
    slider.addEventListener("keydown", (e) => {
      if (e.key === "ArrowRight") goTo(index + 1, true);
      if (e.key === "ArrowLeft") goTo(index - 1, true);
    });

    // init
    setActive(0);
    start();
  });
})();
