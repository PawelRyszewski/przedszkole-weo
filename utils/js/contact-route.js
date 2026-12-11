const routePlanner = document.querySelector("[data-contact-route]");

if (routePlanner) {
  const form = routePlanner.querySelector("form");
  const frame = routePlanner.querySelector("iframe");
  const mapLink = routePlanner.querySelector("[data-contact-route-link]");
  const status = routePlanner.querySelector("[data-contact-route-status]");
  const origin = form.elements.origin;
  const destination = form.elements.destination;

  for (const field of [origin, destination]) {
    field.addEventListener("input", () => field.setCustomValidity(""));
  }

  form.addEventListener("submit", (event) => {
    event.preventDefault();
    const start = origin.value.trim();
    const end = destination.value.trim();
    origin.setCustomValidity(start ? "" : "Wpisz adres wyjazdu.");
    destination.setCustomValidity(end ? "" : "Wpisz adres docelowy.");
    if (!form.reportValidity()) return;

    const embed = new URL("https://maps.google.com/maps");
    embed.search = new URLSearchParams({
      saddr: start,
      daddr: end,
      dirflg: "d",
      hl: "pl",
      output: "embed",
    });

    const directions = new URL(form.action);
    directions.search = new URLSearchParams({
      api: "1",
      origin: start,
      destination: end,
      travelmode: "driving",
    });
    frame.src = embed.href;
    mapLink.href = directions.href;
    status.textContent = "Adresy przekazano do Map Google.";
    frame.parentElement.focus();
  });
}
