(() => {
  const toggle = document.querySelector(".mobile-toggle");
  const navigation = document.querySelector("#navrow");

  if (!toggle || !navigation) {
    return;
  }

  toggle.addEventListener("click", () => {
    const expanded = toggle.getAttribute("aria-expanded") !== "true";
    toggle.setAttribute("aria-expanded", String(expanded));
    navigation.classList.toggle("open", expanded);
  });

  navigation.addEventListener("click", (event) => {
    if (event.target.closest("a")) {
      toggle.setAttribute("aria-expanded", "false");
      navigation.classList.remove("open");
    }
  });
})();
