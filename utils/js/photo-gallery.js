import PhotoSwipeLightbox from "../vendor/photoswipe/photoswipe-lightbox.esm.min.js";

const gallery = document.querySelector("[data-photo-gallery]");
const sizes = JSON.parse(document.querySelector("#photo-gallery-sizes").textContent);
const links = new Set();

gallery.querySelectorAll("img").forEach((image) => {
  let link = image.closest("a");
  const url = link ? link.getAttribute("href") : image.getAttribute("src");
  if (!Object.hasOwn(sizes, url) || links.has(link)) return;

  if (!link) {
    link = document.createElement("a");
    link.href = url;
    image.before(link);
    link.append(image);
  }
  links.add(link);
  link.dataset.pswpWidth = sizes[url][0];
  link.dataset.pswpHeight = sizes[url][1];
  link.setAttribute("aria-haspopup", "dialog");
  if (!link.textContent.trim()) {
    link.setAttribute("aria-label", image.alt.trim() ? `Powiększ: ${image.alt}` : `Powiększ zdjęcie ${links.size}`);
  }
});

const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
const lightbox = new PhotoSwipeLightbox({
  gallery,
  children: "a[data-pswp-width]",
  pswpModule: () => import("../vendor/photoswipe/photoswipe.esm.min.js"),
  closeTitle: "Zamknij podgląd zdjęcia",
  zoomTitle: "Zmień powiększenie",
  arrowPrevTitle: "Poprzednie zdjęcie",
  arrowNextTitle: "Następne zdjęcie",
  errorMsg: "Nie udało się wczytać zdjęcia.",
  indexIndicatorSep: " / ",
  showHideAnimationType: reducedMotion ? "none" : "zoom",
});
lightbox.init();
