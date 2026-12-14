document.addEventListener("DOMContentLoaded", () => {
  window.scrollTo(0, 0);

  setTimeout(() => {
    window.scrollTo(0, 0);
  }, 500);

  setTimeout(() => {
    window.scrollTo(0, 0);
  }, 1500);

  setTimeout(() => {
    window.scrollTo(0, 0);
  }, 3000);

  const snowContainer = document.querySelector(".christmas-snow");
  if (!snowContainer) return;

  // Respect accessibility preferences
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    return;
  }

  const snowCount = window.innerWidth < 768 ? 20 : 35;

  for (let i = 0; i < snowCount; i++) {
    const snowflake = document.createElement("span");

    snowflake.className = "christmas-snowflake";
    snowflake.textContent = "❄";

    snowflake.style.left = Math.random() * 100 + "%";
    snowflake.style.animationDuration = 8 + Math.random() * 12 + "s";

    snowflake.style.animationDelay = -(Math.random() * 20) + "s";

    snowflake.style.fontSize = 8 + Math.random() * 12 + "px";

    snowflake.style.opacity = 0.3 + Math.random() * 0.5;

    snowContainer.appendChild(snowflake);
  }
});
