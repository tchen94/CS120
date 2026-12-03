// Product Page: Show or hide a product description without leaving the catalog.
document.querySelectorAll("[data-description-toggle]").forEach((button) => {
  const description = document.getElementById(
    button.getAttribute("aria-controls"),
  );
  if (!description) return;
  description.hidden = true;
  button.hidden = false;
  button.addEventListener("click", () => {
    const expanded = button.getAttribute("aria-expanded") === "true";
    button.setAttribute("aria-expanded", String(!expanded));
    button.textContent = expanded ? "More" : "Less";
    description.hidden = expanded;
  });
});

// Homepage: Advance every five seconds, pausing during interaction or in a hidden tab.
document.querySelectorAll("[data-carousel]").forEach((carousel) => {
  const slides = [...carousel.querySelectorAll("[data-slide]")];
  const controls = carousel.querySelector("[data-carousel-controls]");
  if (slides.length < 2 || !controls) return;

  const dots = [...controls.querySelectorAll("[data-go-to]")];
  let currentIndex = 0;
  let transitioning = false;
  let timer = null;
  let hovered = false;
  let focused = false;
  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
  let paused = reducedMotion.matches;
  const rotationButton = controls.querySelector("[data-rotation]");
  const slideContainer = carousel.querySelector(".carousel-slides");

  // Update the automatic rotation timer and ARIA attributes
  // following accessibility best practices.
  function updateRotation() {
    clearInterval(timer);
    timer = null;
    const playing = !paused && !hovered && !focused && !document.hidden;
    slideContainer.setAttribute("aria-live", playing ? "off" : "polite");
    rotationButton.textContent = paused ? "\u25b6" : "\u275a\u275a";
    rotationButton.setAttribute(
      "aria-label",
      paused ? "Start automatic cycling" : "Pause automatic cycling",
    );
    if (playing) {
      timer = setInterval(() => showSlide(currentIndex + 1), 5000);
    }
  }

  // Toggle the automatic rotation when the user clicks the button or interacts with the carousel.
  rotationButton.addEventListener("click", () => {
    paused = !paused;
    updateRotation();
  });
  carousel.addEventListener("mouseenter", () => {
    hovered = true;
    updateRotation();
  });
  carousel.addEventListener("mouseleave", () => {
    hovered = false;
    updateRotation();
  });
  carousel.addEventListener("focusin", () => {
    focused = true;
    updateRotation();
  });
  carousel.addEventListener("focusout", (event) => {
    focused = carousel.contains(event.relatedTarget);
    updateRotation();
  });
  document.addEventListener("visibilitychange", updateRotation);
  reducedMotion.addEventListener("change", (event) => {
    paused = event.matches;
    updateRotation();
  });

  // Show the slide at the given index, wrapping around if necessary.
  function showSlide(index) {
    const nextIndex = (index + slides.length) % slides.length;
    if (transitioning || nextIndex === currentIndex) return;

    const outgoing = slides[currentIndex];
    const incoming = slides[nextIndex];
    const outgoingImage = outgoing.querySelector(".slide-image");
    const incomingImage = incoming.querySelector(".slide-image");
    const outgoingCaption = outgoing.querySelector(".slide-caption");
    // Next/autoplay moves left even when wrapping from last to first.
    const direction = index < currentIndex ? -1 : 1;
    incoming.hidden = false;
    outgoingCaption.hidden = true;
    outgoing.setAttribute("aria-hidden", "true");
    currentIndex = nextIndex;
    dots.forEach((dot, dotIndex) => {
      dot.setAttribute("aria-current", String(dotIndex === currentIndex));
    });

    // Finish the transition, hiding the outgoing slide and showing the caption.
    const finish = () => {
      outgoing.hidden = true;
      outgoingCaption.hidden = false;
      outgoing.removeAttribute("aria-hidden");
      transitioning = false;
    };
    if (reducedMotion.matches || !incomingImage.animate) {
      finish();
      return;
    }

    transitioning = true;
    const options = {
      duration: 550,
      easing: "cubic-bezier(0.22, 0.61, 0.36, 1)",
    };
    const exit = outgoingImage.animate(
      [
        { transform: "translateX(0)" },
        { transform: `translateX(${-direction * 100}%)` },
      ],
      options,
    );
    const enter = incomingImage.animate(
      [
        { transform: `translateX(${direction * 100}%)` },
        { transform: "translateX(0)" },
      ],
      options,
    );
    Promise.allSettled([exit.finished, enter.finished]).then(finish);
  }

  controls.querySelector("[data-previous]").addEventListener("click", () => {
    showSlide(currentIndex - 1);
  });
  controls.querySelector("[data-next]").addEventListener("click", () => {
    showSlide(currentIndex + 1);
  });
  dots.forEach((dot) => {
    dot.addEventListener("click", () => showSlide(Number(dot.dataset.goTo)));
  });
  controls.addEventListener("keydown", (event) => {
    if (event.key === "ArrowLeft" || event.key === "ArrowRight") {
      event.preventDefault();
      showSlide(currentIndex + (event.key === "ArrowLeft" ? -1 : 1));
    }
  });

  controls.hidden = false;
  updateRotation();
});
