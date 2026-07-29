(function () {
  "use strict";

  const cards = Array.from(document.querySelectorAll("[data-video-card]"));
  if (!cards.length) return;

  const track = (event, details = {}) => {
    if (!Array.isArray(window.dataLayer)) return;
    window.dataLayer.push({ event, ...details });
  };

  const resetCard = (card) => {
    card.classList.remove("is-playing");
    const button = card.querySelector("[data-video-play]");
    if (button) button.setAttribute("aria-label", button.dataset.labelPlay || "Lire la vidéo");
  };

  cards.forEach((card, index) => {
    const video = card.querySelector("video");
    const button = card.querySelector("[data-video-play]");
    if (!video || !button) return;

    button.addEventListener("click", async () => {
      if (!video.paused) {
        video.pause();
        return;
      }

      cards.forEach((otherCard) => {
        const otherVideo = otherCard.querySelector("video");
        if (otherVideo && otherVideo !== video && !otherVideo.paused) otherVideo.pause();
      });

      try {
        await video.play();
        track("product_video_played", { position: index + 1, caption: card.dataset.videoCaption || "" });
      } catch {
        resetCard(card);
      }
    });

    video.addEventListener("play", () => {
      card.classList.add("is-playing");
      button.setAttribute("aria-label", button.dataset.labelPause || "Mettre la vidéo en pause");
    });
    video.addEventListener("pause", () => resetCard(card));
    video.addEventListener("ended", () => {
      video.currentTime = 0;
      resetCard(card);
    });
  });
})();
