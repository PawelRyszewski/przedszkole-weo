/* CMS panel: small progressive enhancements. Forms work without it. */
"use strict";
document.documentElement.classList.add("js");

// Phone menu.
const navToggle = document.querySelector("[data-nav-toggle]");
if (navToggle) {
  const sidebar = navToggle.closest(".pt-sidebar");
  navToggle.addEventListener("click", () => {
    const open = navToggle.getAttribute("aria-expanded") !== "true";
    navToggle.setAttribute("aria-expanded", String(open));
    sidebar.classList.toggle("is-open", open);
  });
}

// Destructive actions ask once, with a message from the form itself.
document.addEventListener("submit", (event) => {
  const form = event.target;
  const message = form.getAttribute("data-confirm");
  if (message && !window.confirm(message)) event.preventDefault();
});

// Collapsible groups: links to a group (or a field inside it) and invalid fields open it first.
const openGroups = (element) => {
  for (let group = element && element.closest("details"); group; group = group.parentElement && group.parentElement.closest("details")) {
    group.open = true;
  }
};
const openTarget = (hash) => {
  if (!hash || hash.length < 2) return;
  const target = document.getElementById(decodeURIComponent(hash.slice(1)));
  if (target) openGroups(target);
};
document.addEventListener("click", (event) => {
  const link = event.target.closest('a[href^="#"]');
  if (link) openTarget(link.getAttribute("href"));
});
window.addEventListener("hashchange", () => openTarget(location.hash));
openTarget(location.hash);
document.addEventListener("invalid", (event) => openGroups(event.target), true);

// Address fields follow the title until someone edits them by hand.
const slugify = (text) =>
  text
    .toLowerCase()
    .replace(/ł/g, "l")
    .normalize("NFD")
    .replace(/[\u0300-\u036f]/g, "")
    .replace(/ø/g, "o")
    .replace(/[^a-z0-9]+/g, "-")
    .replace(/^-+|-+$/g, "")
    .slice(0, 160);
const offerIconPicker = document.querySelector("[data-offer-icon-picker]");
if (offerIconPicker) {
  const parent = document.getElementById("parent-id");
  const choice = document.getElementById("offer-icon");
  const preview = offerIconPicker.querySelector("[data-offer-icon-preview]");
  const update = () => {
    const show = parent.selectedOptions[0]?.hasAttribute("data-offer-parent");
    offerIconPicker.hidden = !show;
    choice.disabled = !show;
    preview.src = choice.selectedOptions[0].dataset.iconSrc;
  };
  parent.addEventListener("change", update);
  choice.addEventListener("change", update);
  update();
}

const slugSource = document.querySelector("[data-slug-source]");
const slugTarget = document.querySelector("[data-slug-target]");
if (slugSource && slugTarget) {
  let manual = slugTarget.hasAttribute("data-slug-locked") && slugTarget.value !== "";
  slugTarget.addEventListener("input", () => {
    manual = slugTarget.value !== "";
  });
  slugSource.addEventListener("input", () => {
    if (manual) return;
    slugTarget.value = slugify(slugSource.value);
    slugTarget.dispatchEvent(new Event("slug-change"));
  });
}

// Show the chosen image before it is uploaded; the new hero background also fills the heading preview.
document.querySelectorAll("[data-preview-input]").forEach((input) => {
  const target = document.querySelector(`[data-preview-target="${input.id}"]`);
  const hero = input.id === "hero_background_file" && document.querySelector("[data-hero-preview]");
  const original = hero ? hero.style.getPropertyValue("--hero-image") : "";
  input.addEventListener("change", () => {
    const file = input.files && input.files[0];
    const chosen = file && file.type.startsWith("image/");
    const url = chosen ? URL.createObjectURL(file) : "";
    if (target && chosen) target.src = url;
    if (hero) {
      hero.style.setProperty("--hero-image", chosen ? `url("${url}")` : original);
      const note = hero.querySelector("[data-hero-note]");
      if (note) note.hidden = !chosen;
    }
  });
});

// Photo upload: drag and drop, a list of chosen files and limits checked early.
const dropZone = document.querySelector("[data-drop]");
if (dropZone) {
  const input = dropZone.querySelector("[data-drop-input]");
  const form = dropZone.closest("form");
  const list = form.querySelector("[data-drop-list]");
  const error = form.querySelector("[data-drop-error]");
  const submit = form.querySelector("[data-drop-submit]");
  const maxFiles = 25;
  const maxBytes = 8 * 1024 * 1024;
  const describe = () => {
    const files = Array.from(input.files || []);
    list.replaceChildren();
    const problems = [];
    files.forEach((file) => {
      const item = document.createElement("li");
      const image = document.createElement("img");
      image.alt = "";
      image.src = URL.createObjectURL(file);
      const name = document.createElement("span");
      name.textContent = `${file.name} · ${(file.size / 1048576).toFixed(1)} MB`;
      item.append(image, name);
      if (file.size > maxBytes) {
        item.classList.add("is-invalid");
        problems.push(`${file.name} ma więcej niż 8 MB.`);
      }
      list.append(item);
    });
    if (files.length > maxFiles) problems.unshift(`Wybrano ${files.length} plików. Jednorazowo możesz dodać do 25.`);
    list.hidden = files.length === 0;
    error.hidden = problems.length === 0;
    error.textContent = problems.join(" ");
    submit.disabled = problems.length > 0;
    submit.textContent = files.length ? `Dodaj zdjęcia (${files.length})` : "Dodaj zdjęcia";
  };
  input.addEventListener("change", describe);
  ["dragenter", "dragover"].forEach((name) =>
    dropZone.addEventListener(name, (event) => {
      event.preventDefault();
      dropZone.classList.add("is-over");
    }),
  );
  ["dragleave", "drop"].forEach((name) =>
    dropZone.addEventListener(name, () => dropZone.classList.remove("is-over")),
  );
  dropZone.addEventListener("drop", (event) => {
    event.preventDefault();
    if (event.dataTransfer && event.dataTransfer.files.length) {
      input.files = event.dataTransfer.files;
      describe();
    }
  });
  form.addEventListener("submit", () => {
    submit.disabled = true;
    submit.textContent = "Wysyłanie…";
  });
}

// Live preview of the home page heading while typing.
document.querySelectorAll("[data-preview-field]").forEach((field) => {
  const targets = document.querySelectorAll(`[data-preview="${field.name}"]`);
  if (!targets.length) return;
  field.addEventListener("input", () => {
    targets.forEach((target) => {
      target.innerText = field.value;
    });
  });
});

// Character counters for search texts; Google shortens titles past ~60 and descriptions past ~160 characters.
document.querySelectorAll("[data-counter]").forEach((field) => {
  const limit = Number(field.dataset.counter) || 160;
  const counter = document.createElement("p");
  counter.className = "pt-counter";
  field.after(counter);
  const update = () => {
    const length = field.value.length;
    counter.textContent = `${length} / ${limit} znaków${length > limit ? " · Google może skrócić ten tekst" : ""}`;
    counter.classList.toggle("is-long", length > limit);
  };
  field.addEventListener("input", update);
  update();
});

// The search title copies the page or event name (with the club suffix) until someone writes their own.
// Clearing the field lets it follow the name again.
document.querySelectorAll("[data-follow][data-default-source]").forEach((field) => {
  const source = document.querySelector(field.dataset.defaultSource);
  if (!source) return;
  const auto = () => {
    const text = source.value.trim().replace(/\s+/g, " ");
    return text ? (text + (field.dataset.defaultSuffix || "")).slice(0, 255) : "";
  };
  let follows = field.value === "" || field.value === auto();
  let syncing = false;
  field.addEventListener("input", () => {
    if (!syncing) follows = field.value === "";
  });
  source.addEventListener("input", () => {
    if (!follows) return;
    field.value = auto();
    syncing = true;
    field.dispatchEvent(new Event("input"));
    syncing = false;
  });
});

// Search settings: the hint follows the page name or text, and the result preview follows the fields.
document.querySelectorAll(".pt-seo-group").forEach((group) => {
  const snippet = group.querySelector(".pt-snippet");
  const pairs = [
    [group.querySelector('[data-seo="title"]'), snippet && snippet.querySelector("[data-snippet-title]")],
    [group.querySelector('[data-seo="description"]'), snippet && snippet.querySelector("[data-snippet-text]")],
  ];
  pairs.forEach(([field, output]) => {
    if (!field) return;
    const source = field.dataset.defaultSource && document.querySelector(field.dataset.defaultSource);
    const show = () => {
      if (output) output.textContent = field.value.trim() || field.placeholder;
    };
    if (source) {
      const follow = () => {
        const text = source.value.trim().replace(/\s+/g, " ");
        if (text) field.placeholder = text.slice(0, 300) + (field.dataset.defaultSuffix || "");
        show();
      };
      source.addEventListener("input", follow);
    }
    field.addEventListener("input", show);
  });
  const address = snippet && snippet.querySelector("[data-snippet-url]");
  const slug = address && address.dataset.source && document.querySelector(address.dataset.source);
  if (slug) {
    const update = () => {
      const parts = `${address.dataset.prefix || ""}/${slug.value.trim()}`.split("/").filter(Boolean);
      address.textContent = [address.dataset.host, ...parts].join(" › ");
    };
    slug.addEventListener("input", update);
    slug.addEventListener("slug-change", update);
  }
});

// Paired text fields grow with their content, so nothing hides on phones.
document.querySelectorAll(".pt-pair textarea, .pt-editor textarea").forEach((area) => {
  const fit = () => {
    area.style.height = "auto";
    area.style.height = `${area.scrollHeight + 2}px`;
  };
  area.addEventListener("input", fit);
  fit();
});

// Background saves (editor images, photo order) send the panel token and expect JSON.
const panelToken = () => {
  const meta = document.querySelector('meta[name="pt-csrf"]');
  return meta ? meta.content : "";
};
const postInBackground = async (body, url = location.pathname + location.search) => {
  body.set("csrf", panelToken());
  const response = await fetch(url, {
    method: "POST",
    body,
    credentials: "same-origin",
    headers: { "X-Cms-Ajax": "1", Accept: "application/json" },
  });
  let data = {};
  try {
    data = await response.json();
  } catch (error) {
    data = {};
  }
  if (!response.ok) throw new Error(data.error || "Nie udało się zapisać. Odśwież stronę i spróbuj ponownie.");
  return data;
};

// Saving other fields should not rewrite HTML normalized by TinyMCE on load.
function omitUnchangedContent(editor) {
  editor.on("init", () => {
    const field = editor.getElement();
    const initial = editor.getContent();
    field.form.addEventListener("formdata", ({formData}) => {
      if (!field.hasAttribute("data-retry") && editor.getContent() === initial) {
        formData.delete(field.name);
      }
    });
  });
}

// Rich text editor for page content (loaded only in the pages section).
// The server keeps only safe markup: headings, lists, tables, links, local images and text alignment.
if (window.tinymce && document.querySelector(".cms-editor")) {
  window.tinymce.init({
    selector: ".cms-editor",
    setup: omitUnchangedContent,
    language: "pl",
    skin: "oxide",
    content_css: "default",
    height: 520,
    menubar: "edit insert format table",
    branding: false,
    elementpath: false,
    plugins: "link lists autolink paste wordcount table image code hr charmap searchreplace fullscreen",
    toolbar:
      "undo redo | formatselect | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist | link image table | blockquote hr charmap | removeformat | searchreplace code fullscreen",
    toolbar_mode: "sliding",
    block_formats: "Akapit=p; Nagłówek=h2; Podtytuł=h3; Mniejszy nagłówek=h4",
    formats: {
      underline: { inline: "u", exact: true },
      strikethrough: { inline: "s", exact: true },
    },
    valid_styles: { "*": "text-align" },
    extended_valid_elements: "iframe[src|title|loading|allowfullscreen]",
    // Tables follow the site styles: no fixed widths, borders or colours stored in the page.
    table_default_attributes: {},
    table_default_styles: {},
    table_appearance_options: false,
    table_advtab: false,
    table_cell_advtab: false,
    table_row_advtab: false,
    table_style_by_css: false,
    table_resize_bars: false,
    table_header_type: "sectionCells",
    object_resizing: "img",
    // Images: pick from disk or paste; the server converts them to WebP (max. 1920 px wide).
    image_title: false,
    image_caption: true,
    image_advtab: false,
    image_uploadtab: true,
    automatic_uploads: true,
    paste_data_images: true,
    images_file_types: "jpg,jpeg,png,webp,avif,svg",
    // The browse button in the image and link dialogs opens the media library.
    file_picker_types: "image file",
    file_picker_callback: (callback, _value, meta) => {
      const isLink = meta.filetype === "file";
      openMediaPicker({ kind: "image", title: isLink ? "Wybierz obraz do podlinkowania" : "Wstaw obraz z biblioteki" }).then((items) => {
        if (items) callback(items[0].url, isLink ? { text: items[0].title || items[0].file } : { alt: items[0].title });
      });
    },
    images_upload_handler: (blobInfo, success, failure) => {
      const body = new FormData();
      body.append("action", "editor_image");
      body.append("media_category", document.querySelector("#editor-upload-category").value);
      body.append("file", blobInfo.blob(), blobInfo.filename());
      postInBackground(body)
        .then((data) => success(data.location))
        .catch((error) => failure(error.message, { remove: true }));
    },
    link_default_target: "",
    link_assume_external_targets: "https",
    target_list: [
      { title: "W tej samej karcie", value: "" },
      { title: "W nowej karcie", value: "_blank" },
    ],
    relative_urls: false,
    convert_urls: false,
    entity_encoding: "raw",
    content_style:
      "body{font-family:system-ui,sans-serif;font-size:16px;line-height:1.6}table{border-collapse:collapse;width:100%}td,th{border:1px solid #4b6278;padding:6px 10px}th{background:#16222e}img{max-width:100%;height:auto}figure{margin:1em 0}figcaption{color:#9db0c0;font-size:14px}",
  });
}

// Gallery: drag photos (by the image) into a new order; it saves at once. Arrows stay for keyboards.
const photoGrid = document.querySelector("[data-sortable-photos]");
if (photoGrid && window.Sortable) {
  const status = document.querySelector("[data-sort-status]");
  const offset = Number(photoGrid.dataset.offset) || 0;
  const say = (text, failed = false) => {
    if (!status) return;
    status.textContent = text;
    status.classList.toggle("is-error", failed);
  };
  // Numbers, arrow states and labels follow the new order without reloading.
  const renumber = () => {
    const total = Number(photoGrid.dataset.total) || 0;
    photoGrid.querySelectorAll("article[data-id]").forEach((card, index) => {
      const position = offset + index + 1;
      const label = card.querySelector(".pt-photo-pos");
      if (label) label.textContent = `#${position}`;
      const [up, down] = card.querySelectorAll('.pt-photo-tools button[aria-label^="Przesuń"]');
      if (up) {
        up.disabled = position === 1;
        up.setAttribute("aria-label", `Przesuń zdjęcie #${position} wcześniej`);
      }
      if (down) {
        down.disabled = position === total;
        down.setAttribute("aria-label", `Przesuń zdjęcie #${position} później`);
      }
    });
  };
  let previous = [];
  const reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  window.Sortable.create(photoGrid, {
    draggable: "article",
    handle: ".pt-photo",
    animation: reduced ? 0 : 160,
    delay: 180,
    delayOnTouchOnly: true,
    // Pointer-based dragging behaves the same with mouse, touch and pen, and never drags the image file itself.
    forceFallback: true,
    fallbackTolerance: 4,
    ghostClass: "is-ghost",
    chosenClass: "is-chosen",
    onStart: () => {
      previous = [...photoGrid.children];
    },
    onEnd: async (event) => {
      if (event.oldIndex === event.newIndex) return;
      renumber();
      const body = new FormData();
      body.append("action", "reorder_photos");
      photoGrid.querySelectorAll("article[data-id]").forEach((card) => body.append("order[]", card.dataset.id));
      say("Zapisuję kolejność…");
      photoGrid.setAttribute("aria-busy", "true");
      try {
        const data = await postInBackground(body);
        if (data.total) photoGrid.dataset.total = data.total;
        renumber();
        say(data.message || "Kolejność zdjęć zapisana.");
      } catch (error) {
        previous.forEach((card) => photoGrid.appendChild(card));
        renumber();
        say(error.message, true);
      } finally {
        photoGrid.removeAttribute("aria-busy");
      }
    },
  });
}

// Short confirmations for changes saved in the background.
let toastTimer = null;
const announce = (text, failed = false) => {
  let toast = document.querySelector(".pt-toast");
  if (!toast) {
    toast = document.createElement("p");
    toast.className = "pt-toast";
    toast.setAttribute("role", "status");
    document.body.appendChild(toast);
  }
  toast.textContent = text;
  toast.classList.toggle("is-error", failed);
  toast.classList.add("is-visible");
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toast.classList.remove("is-visible"), 4000);
};

// The eye publishes or hides a page, event or question without leaving the list.
const applyVisibility = (form, published) => {
  const button = form.querySelector(".pt-eye");
  button.classList.toggle("is-live", published);
  button.setAttribute("aria-pressed", String(published));
  button.title = published ? "Widoczne na stronie. Kliknij, aby ukryć." : "Ukryte. Kliknij, aby pokazać na stronie.";
  button.querySelector(".pt-eye-text").textContent = published ? "Widoczne na stronie" : "Ukryte";
  const row = form.closest(".pt-row, .pt-version, .pt-menu-item");
  if (!row) return;
  row.classList.toggle("is-hidden", !published);
  row.querySelectorAll("[data-status]").forEach((badge) => {
    badge.textContent = published ? badge.dataset.liveText : badge.dataset.hiddenText;
    badge.classList.toggle("pt-badge-live", published);
    badge.classList.toggle("pt-badge-draft", !published);
  });
  row.querySelectorAll("[data-live-only]").forEach((element) => {
    element.hidden = !published;
  });
};
document.addEventListener("submit", async (event) => {
  const form = event.target.closest("[data-visibility]");
  if (!form || event.defaultPrevented) return;
  event.preventDefault();
  const button = form.querySelector("button");
  button.disabled = true;
  try {
    const data = await postInBackground(new FormData(form));
    applyVisibility(form, Boolean(data.published));
    announce(data.message || "Zapisano.");
  } catch (error) {
    announce(error.message, true);
  } finally {
    button.disabled = false;
  }
});

// FAQ: numbers, arrows and the "home page" badge (first four visible questions) follow the order.
const faqList = document.querySelector("[data-sortable-faq]");
const refreshFaq = () => {
  if (!faqList) return;
  const rows = [...faqList.querySelectorAll("article[data-id]")];
  let visible = 0;
  rows.forEach((row, index) => {
    const number = row.querySelector(".pt-order");
    if (number) number.textContent = String(index + 1);
    const [up, down] = row.querySelectorAll('button[aria-label^="Przesuń"]');
    if (up) up.disabled = index === 0;
    if (down) down.disabled = index === rows.length - 1;
    const live = !row.classList.contains("is-hidden");
    if (live) visible += 1;
    const badge = row.querySelector("[data-home-badge]");
    if (badge) badge.hidden = !(live && visible <= 4);
  });
};
if (faqList) {
  document.addEventListener("click", (event) => {
    if (event.target.closest("[data-visibility]")) setTimeout(refreshFaq, 600);
  });
  // The eye updates the row first; recount when its state attribute changes.
  new MutationObserver(refreshFaq).observe(faqList, { subtree: true, attributes: true, attributeFilter: ["class"] });
}
if (faqList && window.Sortable) {
  let previous = [];
  window.Sortable.create(faqList, {
    draggable: "article",
    handle: ".pt-drag-handle",
    animation: window.matchMedia("(prefers-reduced-motion: reduce)").matches ? 0 : 160,
    forceFallback: true,
    fallbackTolerance: 4,
    delay: 150,
    delayOnTouchOnly: true,
    ghostClass: "is-ghost",
    chosenClass: "is-chosen",
    onStart: () => {
      previous = [...faqList.children];
    },
    onEnd: async (event) => {
      if (event.oldIndex === event.newIndex) return;
      refreshFaq();
      const body = new FormData();
      body.append("action", "reorder_faq");
      faqList.querySelectorAll("article[data-id]").forEach((row) => body.append("order[]", row.dataset.id));
      try {
        const data = await postInBackground(body);
        announce(data.message || "Kolejność pytań zapisana.");
      } catch (error) {
        previous.forEach((row) => faqList.appendChild(row));
        refreshFaq();
        announce(error.message, true);
      }
    },
  });
}

// Media library upload: files go one per request, so the server limit applies to each file,
// not to the whole batch. Every file shows its own result; a fully successful batch reloads the list.
const mediaForm = document.querySelector("[data-media-upload]");
if (mediaForm) {
  const uploader = mediaForm.closest("details");
  const openUploader = () => { if (location.hash === "#upload" && uploader) uploader.open = true; };
  window.addEventListener("hashchange", openUploader);
  openUploader();
}
if (mediaForm && window.FormData && window.fetch) {
  const input = mediaForm.querySelector("[data-media-input]");
  const zone = mediaForm.querySelector("[data-media-drop]");
  const list = mediaForm.querySelector("[data-media-list]");
  const error = mediaForm.querySelector("[data-media-error]");
  const submit = mediaForm.querySelector("[data-media-submit]");
  const maxImage = Number(mediaForm.dataset.maxImage) || 8 * 1048576;
  const maxAudio = Number(mediaForm.dataset.maxAudio) || 20 * 1048576;
  const albumId = mediaForm.elements.id?.value;
  const accepted = albumId ? /\.(svg|png|jpe?g|webp|avif)$/i : /\.(svg|png|jpe?g|webp|avif|mp3|opus)$/i;
  const isAudio = (file) => /\.(mp3|opus)$/i.test(file.name) || file.type.startsWith("audio/");
  let files = [];
  const buttonLabel = submit.textContent;
  const label = (count) => count ? `${buttonLabel} (${count})` : buttonLabel;
  const describe = () => {
    list.replaceChildren();
    const problems = [];
    files.forEach((file) => {
      const item = document.createElement("li");
      let preview;
      if (isAudio(file) || !file.type.startsWith("image/")) {
        preview = document.createElement("span");
        preview.className = "pt-upload-kind";
        preview.textContent = (file.name.split(".").pop() || "").toUpperCase();
      } else {
        preview = document.createElement("img");
        preview.alt = "";
        preview.src = URL.createObjectURL(file);
      }
      const name = document.createElement("span");
      name.className = "pt-upload-name";
      name.textContent = `${file.name} · ${(file.size / 1048576).toFixed(1)} MB`;
      const state = document.createElement("span");
      state.className = "pt-upload-state";
      const limit = isAudio(file) ? maxAudio : maxImage;
      if (!accepted.test(file.name)) {
        item.classList.add("is-invalid");
        state.textContent = "Nieobsługiwany typ";
        problems.push(`${file.name}: wybierz ${albumId ? "obraz" : "zdjęcie lub plik muzyczny"} w obsługiwanym formacie.`);
      } else if (file.size > limit) {
        item.classList.add("is-invalid");
        state.textContent = "Za duży";
        problems.push(`${file.name} ma więcej niż ${Math.round(limit / 1048576)} MB.`);
      }
      item.append(preview, name, state);
      list.append(item);
    });
    if (files.length > 25) problems.unshift(`Wybrano ${files.length} plików. Jednorazowo możesz wgrać do 25.`);
    list.hidden = files.length === 0;
    error.hidden = problems.length === 0;
    error.textContent = problems.join(" ");
    submit.disabled = problems.length > 0;
    submit.textContent = label(files.length);
  };
  input.addEventListener("change", () => {
    files = Array.from(input.files || []);
    describe();
  });
  ["dragenter", "dragover"].forEach((name) =>
    zone.addEventListener(name, (event) => {
      event.preventDefault();
      zone.classList.add("is-over");
    }),
  );
  ["dragleave", "drop"].forEach((name) => zone.addEventListener(name, () => zone.classList.remove("is-over")));
  zone.addEventListener("drop", (event) => {
    event.preventDefault();
    if (event.dataTransfer && event.dataTransfer.files.length) {
      files = Array.from(event.dataTransfer.files);
      try {
        input.files = event.dataTransfer.files;
      } catch (ignored) {
        /* Older browsers: the list above is still sent by the script. */
      }
      describe();
    }
  });
  mediaForm.addEventListener("submit", async (event) => {
    event.preventDefault();
    if (!files.length || submit.disabled) return;
    submit.disabled = true;
    input.disabled = true;
    const items = Array.from(list.children);
    const category = mediaForm.elements.media_category;
    if (category) category.disabled = true;
    const addedUrl = (count) => {
      const url = new URL(mediaForm.getAttribute("action"), location.href);
      url.searchParams.set("added", String(count));
      if (category?.value && category.value !== "0") url.searchParams.set("category", category.value);
      return url;
    };
    let added = 0;
    const failures = [];
    for (let index = 0; index < files.length; index += 1) {
      const state = items[index].querySelector(".pt-upload-state");
      state.textContent = "Wysyłanie…";
      submit.textContent = `Wysyłanie ${index + 1} z ${files.length}…`;
      const body = new FormData();
      body.append("action", mediaForm.elements.action.value);
      body.append("files[]", files[index], files[index].name);
      if (albumId) body.append("id", albumId);
      if (category) body.append("media_category", category.value);
      try {
        await postInBackground(body);
        added += 1;
        items[index].classList.add("is-done");
        state.textContent = "Dodany";
      } catch (problem) {
        items[index].classList.add("is-invalid");
        state.textContent = "Błąd";
        failures.push(problem.message);
      }
    }
    if (!failures.length) {
      location.assign(addedUrl(added));
      return;
    }
    error.hidden = false;
    error.textContent = `${failures.join(" ")} ${added ? `Pozostałe pliki (${added}) są już ${albumId ? "w albumie" : "w bibliotece"}.` : ""}`;
    const reload = document.createElement("a");
    reload.className = "pt-button";
    reload.href = added ? addedUrl(added) : location.href;
    reload.textContent = added ? (albumId ? "Pokaż zdjęcia" : "Pokaż bibliotekę") : "Spróbuj ponownie";
    submit.replaceWith(reload);
    reload.focus();
  });
}

// Copy a file address (full, with the site domain) to paste it elsewhere.
document.querySelectorAll("[data-copy]").forEach((button) => {
  button.hidden = false;
  button.addEventListener("click", async () => {
    const address = new URL(button.dataset.copy, location.origin).href;
    try {
      await navigator.clipboard.writeText(address);
    } catch (ignored) {
      const field = document.createElement("textarea");
      field.value = address;
      field.setAttribute("readonly", "");
      field.style.position = "fixed";
      field.style.opacity = "0";
      document.body.append(field);
      field.select();
      document.execCommand("copy");
      field.remove();
    }
    announce("Adres pliku skopiowany.");
  });
});

// The "files added" message is shown once; refreshing the page does not repeat it.
if (/[?&]added=/.test(location.search) && window.history.replaceState) {
  const url = new URL(location.href);
  url.searchParams.delete("added");
  history.replaceState(null, "", url.pathname + url.search + url.hash);
}

// The "choose from library" window. openMediaPicker({kind, multiple, format, title}) resolves with
// the chosen files (objects from the library JSON) or null when the window is closed.
const openMediaPicker = (() => {
  const dialog = document.querySelector("[data-picker]");
  if (!dialog || typeof dialog.showModal !== "function") return () => Promise.resolve(null);
  const grid = dialog.querySelector("[data-picker-grid]");
  const search = dialog.querySelector("[data-picker-search]");
  const category = dialog.querySelector("[data-picker-category]");
  const status = dialog.querySelector("[data-picker-status]");
  const more = dialog.querySelector("[data-picker-more]");
  const choose = dialog.querySelector("[data-picker-choose]");
  const count = dialog.querySelector("[data-picker-count]");
  const heading = dialog.querySelector("[data-picker-title]");
  const upload = dialog.querySelector("[data-picker-upload]");
  const audioIcon = dialog.querySelector("[data-picker-icon-audio]");
  let options = {};
  let page = 1;
  let pages = 1;
  let selected = new Map();
  let resolver = null;
  let request = 0;
  let timer = null;
  const size = (bytes) => (bytes >= 1048576 ? `${(bytes / 1048576).toFixed(1).replace(".", ",")} MB` : `${Math.max(1, Math.round(bytes / 1024))} KB`);
  const fits = (item) => !options.format || item.file.toLowerCase().endsWith(`.${options.format}`);
  const refresh = () => {
    const total = selected.size;
    choose.disabled = total === 0;
    choose.textContent = options.multiple ? (total ? `Dodaj (${total})` : "Dodaj") : "Wybierz";
    count.textContent = options.multiple && total ? `Zaznaczono: ${total}` : "";
    grid.querySelectorAll("[data-id]").forEach((button) => button.setAttribute("aria-pressed", String(selected.has(button.dataset.id))));
  };
  const finish = (items) => {
    if (dialog.open) dialog.close();
    if (resolver) resolver(items);
    resolver = null;
  };
  const toggle = (item) => {
    const key = String(item.id);
    if (options.multiple) {
      if (selected.has(key)) selected.delete(key);
      else selected.set(key, item);
    } else {
      selected = new Map([[key, item]]);
    }
    refresh();
  };
  const render = (items) => {
    items.filter(fits).forEach((item) => {
      const button = document.createElement("button");
      button.type = "button";
      button.className = "pt-picker-item";
      button.dataset.id = String(item.id);
      button.setAttribute("aria-pressed", "false");
      const thumb = document.createElement("span");
      thumb.className = "pt-picker-thumb";
      if (item.kind === "image" && item.exists) {
        const image = document.createElement("img");
        image.src = item.thumb || item.url;
        image.alt = "";
        image.loading = "lazy";
        thumb.append(image);
      } else {
        thumb.append(audioIcon.content.cloneNode(true));
      }
      const name = document.createElement("span");
      name.className = "pt-picker-name";
      name.textContent = item.title || item.file;
      const meta = document.createElement("span");
      meta.className = "pt-picker-meta";
      meta.textContent = item.exists ? [item.label, item.width ? `${item.width}×${item.height}` : "", size(item.bytes)].filter(Boolean).join(" · ") : "Brak pliku na serwerze";
      button.append(thumb, name, meta);
      if (!item.exists) button.disabled = true;
      button.addEventListener("click", () => toggle(item));
      // The file a field already uses starts selected.
      if (options.current && item.url === options.current && !selected.size && item.exists) selected.set(String(item.id), item);
      // A double click chooses a single file at once.
      button.addEventListener("dblclick", () => {
        if (options.multiple || !item.exists) return;
        selected = new Map([[String(item.id), item]]);
        finish([item]);
      });
      grid.append(button);
    });
  };
  const load = async (reset) => {
    const ticket = ++request;
    if (reset) {
      page = 1;
      grid.replaceChildren();
    }
    status.textContent = "Wczytywanie…";
    const query = new URLSearchParams({ section: "media", format: "json", type: options.kind, page: String(page) });
    if (category.value !== "") query.set("category", category.value);
    if (search.value.trim()) query.set("q", search.value.trim());
    try {
      const response = await fetch(`/admin/cms?${query}`, { credentials: "same-origin", headers: { Accept: "application/json" } });
      if (!response.ok) throw new Error();
      const data = await response.json();
      if (ticket !== request) return;
      pages = data.pages || 1;
      render(data.items || []);
      refresh();
      more.hidden = page >= pages;
      const shown = grid.children.length;
      status.textContent = shown
        ? `${options.kind === "audio" ? "Pliki muzyczne" : "Obrazy"} w bibliotece: ${data.found}.`
        : search.value.trim()
          ? `Nic nie pasuje do „${search.value.trim()}”.`
          : "Biblioteka nie ma jeszcze takich plików. Wgraj nowy plik powyżej.";
    } catch (problem) {
      if (ticket === request) status.textContent = "Nie udało się wczytać biblioteki. Sprawdź połączenie i spróbuj ponownie.";
    }
  };
  category.addEventListener("change", () => {
    clearTimeout(timer);
    load(true);
  });
  search.addEventListener("input", () => {
    clearTimeout(timer);
    timer = setTimeout(() => load(true), 250);
  });
  more.addEventListener("click", () => {
    page += 1;
    load(false);
  });
  choose.addEventListener("click", () => finish(Array.from(selected.values())));
  dialog.querySelectorAll("[data-picker-cancel]").forEach((button) => button.addEventListener("click", () => finish(null)));
  dialog.addEventListener("cancel", (event) => {
    event.preventDefault();
    finish(null);
  });
  // New files go to the library first, then appear selected at the top of the list.
  upload.addEventListener("change", async () => {
    const files = Array.from(upload.files || []);
    upload.value = "";
    if (!files.length) return;
    const added = [];
    const failures = [];
    const targetCategory = category.value || "0";
    category.disabled = true;
    for (let index = 0; index < files.length; index += 1) {
      status.textContent = `Wysyłanie ${index + 1} z ${files.length}: ${files[index].name}…`;
      const body = new FormData();
      body.append("action", "media_upload");
      body.append("kind", options.kind);
      body.append("media_category", targetCategory);
      body.append("files[]", files[index], files[index].name);
      try {
        const data = await postInBackground(body, "/admin/cms?section=media");
        added.push(...(data.items || []));
      } catch (problem) {
        failures.push(problem.message);
      }
    }
    category.disabled = false;
    search.value = "";
    await load(true);
    const usable = added.filter(fits);
    if (usable.length) {
      if (!options.multiple) selected = new Map();
      (options.multiple ? usable : usable.slice(-1)).forEach((item) => selected.set(String(item.id), item));
      refresh();
    }
    if (failures.length) status.textContent = failures.join(" ");
    else if (added.length && !usable.length) status.textContent = `Plik dodany do biblioteki, ale tu potrzebny jest plik ${options.format.toUpperCase()}.`;
    else if (added.length) status.textContent = added.length === 1 ? "Plik dodany do biblioteki i zaznaczony." : `Pliki dodane do biblioteki i zaznaczone: ${added.length}.`;
  });
  return (settings) =>
    new Promise((resolve) => {
      if (resolver) resolver(null);
      resolver = resolve;
      options = { kind: "image", multiple: false, format: "", title: "", current: "", ...settings };
      heading.textContent = options.title || (options.kind === "audio" ? "Wybierz muzykę z biblioteki" : "Wybierz obraz z biblioteki");
      upload.multiple = Boolean(options.multiple);
      upload.closest("label").hidden = options.upload === false;
      upload.accept = options.kind === "audio" ? (options.format ? `.${options.format}` : "audio/mpeg,audio/ogg,.mp3,.opus") : "image/svg+xml,image/png,image/jpeg,image/webp,image/avif,.svg,.png,.jpg,.jpeg,.webp,.avif";
      selected = new Map();
      search.value = "";
      category.value = options.category || "";
      refresh();
      dialog.showModal();
      search.focus();
      load(true);
    });
})();

// File fields: "choose from library" fills the hidden address; a file from disk replaces it on saving.
document.querySelectorAll("[data-media-field]").forEach((field) => {
  const pick = field.querySelector("[data-media-pick]");
  const value = field.querySelector("[data-media-value]");
  const preview = field.querySelector("[data-media-preview]");
  const fileText = field.querySelector("[data-media-file]");
  const fileInput = field.querySelector("[data-media-upload-input]");
  const clear = field.querySelector("[data-media-clear]");
  const label = field.querySelector(".pt-label");
  const kind = field.dataset.kind;
  if (!document.querySelector("[data-picker]")) return;
  pick.hidden = false;
  field.querySelector("[data-media-or]").hidden = false;
  const changed = (item) => field.dispatchEvent(new CustomEvent("media-change", { bubbles: true, detail: item }));
  const selectItem = (item) => {
    value.value = item.url;
    fileInput.value = "";
    preview.src = kind === "image" ? item.thumb || item.url : item.url;
    preview.hidden = false;
    fileText.textContent = item.title ? `${item.title} (${item.file})` : item.file;
    if (clear) clear.hidden = false;
    changed(item);
  };
  field.addEventListener("media-select", ({detail}) => selectItem(detail));
  pick.addEventListener("click", async () => {
    const items = await openMediaPicker({ kind, category: Number(field.dataset.category) ? field.dataset.category : "", format: field.dataset.format || "", current: value.value, title: label ? `${label.textContent}: wybierz z biblioteki` : "" });
    pick.focus();
    if (items?.length) selectItem(items[0]);
  });
  fileInput.addEventListener("change", () => {
    const file = fileInput.files && fileInput.files[0];
    if (!file) return;
    fileText.textContent = `${file.name} - trafi do biblioteki po zapisaniu.`;
    if (kind === "audio") preview.src = URL.createObjectURL(file);
    preview.hidden = false;
    if (clear) clear.hidden = false;
  });
  if (clear) {
    clear.addEventListener("click", () => {
      value.value = "";
      fileInput.value = "";
      if (preview.dataset.fallback) preview.src = preview.dataset.fallback;
      else preview.removeAttribute("src");
      preview.hidden = !preview.dataset.fallback;
      fileText.textContent = preview.dataset.fallbackLabel || "Nie wybrano pliku.";
      clear.hidden = true;
      changed(null);
      pick.focus();
    });
  }
});

// The home page heading preview follows a background chosen from the library.
document.addEventListener("media-change", (event) => {
  const hero = event.target.querySelector("#hero_background_file") && document.querySelector("[data-hero-preview]");
  if (!hero || !event.detail) return;
  hero.style.setProperty("--hero-image", `url("${event.detail.url}")`);
  const note = hero.querySelector("[data-hero-note]");
  if (note) note.hidden = false;
});

// Gallery: pictures already in the library join the end of the gallery.
const galleryLibrary = document.querySelector("[data-gallery-library]");
const galleryLibraryForm = document.querySelector("[data-gallery-library-form]");
if (galleryLibrary && galleryLibraryForm && document.querySelector("[data-picker]")) {
  galleryLibrary.hidden = false;
  galleryLibrary.addEventListener("click", async () => {
    const items = await openMediaPicker({ kind: "image", multiple: true, upload: false, category: Number(galleryLibrary.dataset.category) ? galleryLibrary.dataset.category : "", title: "Wybierz zdjęcia do albumu" });
    galleryLibrary.focus();
    if (!items?.length) return;
    items.forEach((item) => {
      const input = document.createElement("input");
      input.type = "hidden";
      input.name = "photo_ids[]";
      input.value = String(item.id);
      galleryLibraryForm.append(input);
    });
    galleryLibraryForm.requestSubmit();
  });
}

// Menus: drag an item by its handle to reorder; arrows stay for keyboards and follow the order.
const refreshMenu = (list) => {
  const items = [...list.querySelectorAll("article[data-id]")];
  items.forEach((item, index) => {
    const [up, down] = item.querySelectorAll(".pt-menu-tools button");
    if (up) up.disabled = index === 0;
    if (down) down.disabled = index === items.length - 1;
  });
};
document.querySelectorAll("[data-sortable-menu]").forEach((list) => {
  if (!window.Sortable) return;
  const status = list.parentElement.querySelector("[data-sort-status]");
  let previous = [];
  window.Sortable.create(list, {
    draggable: "article",
    handle: ".pt-menu-grip",
    animation: window.matchMedia("(prefers-reduced-motion: reduce)").matches ? 0 : 160,
    forceFallback: true,
    fallbackTolerance: 4,
    delay: 150,
    delayOnTouchOnly: true,
    ghostClass: "is-ghost",
    chosenClass: "is-chosen",
    onStart: () => {
      previous = [...list.children];
    },
    onEnd: async (event) => {
      if (event.oldIndex === event.newIndex) return;
      refreshMenu(list);
      const body = new FormData();
      body.append("action", "reorder_menu");
      body.append("menu", list.dataset.menu);
      list.querySelectorAll("article[data-id]").forEach((item) => body.append("order[]", item.dataset.id));
      try {
        const data = await postInBackground(body);
        if (status) status.textContent = data.message || "Kolejność zapisana.";
        announce(data.message || "Kolejność zapisana.");
      } catch (error) {
        previous.forEach((item) => list.appendChild(item));
        refreshMenu(list);
        if (status) status.textContent = error.message;
        announce(error.message, true);
      }
    },
  });
});

document.querySelectorAll("[data-order-list]").forEach((form) => {
  const list = document.getElementById(form.dataset.orderList);
  const grips = list.querySelectorAll("[data-order-grip]");
  if (!grips.length) return;
  const status = form.querySelector("[data-order-status]");
  const version = form.querySelector("[data-order-version]");
  const report = (message, failed = false) => {
    // On a long list the heading can be several screens away from the moved row.
    if (!status) return announce(message, failed);
    status.classList.toggle("is-error", failed);
    status.textContent = message;
  };
  let saved = [...list.children];
  let sorting;
  let busy = false;
  const beforeMove = () => list.dispatchEvent(new Event("pt-order-before-move"));
  const afterMove = () => list.dispatchEvent(new Event("pt-order-after-move"));

  const refresh = () => {
    [...list.children].forEach((item, index) => {
      item.querySelector('[data-direction="up"]').disabled = busy || index === 0;
      item.querySelector('[data-direction="down"]').disabled = busy || index === list.children.length - 1;
    });
  };
  const save = async (control) => {
    busy = true;
    sorting?.option("disabled", true);
    refresh();
    report("Zapisywanie kolejności…");

    const body = new FormData();
    body.append("action", form.dataset.orderAction);
    body.append(version.name, version.value);
    body.append(form.dataset.orderField, JSON.stringify([...list.children].map(item => item.dataset.orderKey)));
    try {
      const result = await postInBackground(body);
      if (typeof result.version !== "string") {
        throw new Error("Nie udało się potwierdzić zapisu. Odśwież panel i spróbuj ponownie.");
      }
      saved = [...list.children];
      version.value = result.version;
      report(result.message);
    } catch (error) {
      list.replaceChildren(...saved);
      report(error.message, true);
    } finally {
      busy = false;
      sorting?.option("disabled", false);
      refresh();
      afterMove();
      if (control) {
        const nextControl = control.disabled ? control.closest(".pt-order-actions").querySelector("button:enabled") : control;
        nextControl?.focus({ preventScroll: true });
        if (list.id === "staff-order-list") nextControl?.scrollIntoView({ block: "nearest" });
      }
    }
  };

  if (window.Sortable) {
    grips.forEach(handle => { handle.hidden = false; });
    const hint = form.querySelector("[data-order-hint]");
    hint.textContent = hint.dataset.orderHint;
    sorting = window.Sortable.create(list, {
      draggable: "[data-order-key]",
      handle: "[data-order-grip]",
      animation: window.matchMedia("(prefers-reduced-motion: reduce)").matches ? 0 : 160,
      forceFallback: true,
      fallbackTolerance: 4,
      delay: 150,
      delayOnTouchOnly: true,
      ghostClass: "is-ghost",
      onStart: beforeMove,
      onEnd: (event) => {
        if (event.oldIndex !== event.newIndex) save();
        else afterMove();
      },
    });
  }

  form.addEventListener("submit", (event) => {
    const control = event.submitter;
    if (!control?.dataset.direction) return;
    event.preventDefault();
    if (busy) return;
    const row = control.closest("[data-order-key]");
    const peer = control.dataset.direction === "up" ? row.previousElementSibling : row.nextElementSibling;
    if (!peer) return;
    beforeMove();
    if (control.dataset.direction === "up") peer.before(row);
    else peer.after(row);
    save(control);
  });
});

// Adding to a menu: the address is needed only for "own link".
const menuTarget = document.querySelector("[data-menu-target]");
const menuLink = document.querySelector("[data-menu-link]");
if (menuTarget && menuLink) {
  const linkInput = menuLink.querySelector("input[name='link']");
  const sync = () => {
    const isLink = menuTarget.value === "link";
    menuLink.hidden = !isLink;
    linkInput.required = isLink;
  };
  menuTarget.addEventListener("change", () => {
    sync();
    if (menuTarget.value === "link") linkInput.focus();
  });
  sync();
}

const mealEditor = document.querySelector("[data-meal-editor]");
const scheduleEditor = document.querySelector("[data-schedule-editor]");
[[mealEditor, "data-meal-mode"], [scheduleEditor, "data-schedule-mode"]].forEach(([editor, attribute]) => {
  if (!editor) return;
  const updateMode = () => {
    const mode = editor.elements.mode.value;
    editor.querySelectorAll(`[${attribute}]`).forEach((section) => {
      const inactive = section.getAttribute(attribute) !== mode;
      section.hidden = inactive;
      section.disabled = inactive;
    });
  };
  editor.addEventListener("change", (event) => {
    if (event.target.name === "mode") updateMode();
  });
  updateMode();
});

if (scheduleEditor) {
  const rows = scheduleEditor.querySelector("[data-schedule-rows]");
  const template = scheduleEditor.querySelector("[data-schedule-template]");
  const add = scheduleEditor.querySelector("[data-schedule-add]");
  const updateRows = () => {
    Array.from(rows.children).forEach((row, index) => {
      row.querySelector("[data-schedule-row-number]").textContent = index + 1;
      const remove = row.querySelector("[data-schedule-remove]");
      remove.hidden = false;
      remove.setAttribute("aria-label", `Usuń wiersz ${index + 1}`);
      row.querySelectorAll("[data-schedule-cell]").forEach((cell) => {
        cell.name = `rows[${index}][${cell.dataset.scheduleCell}]`;
      });
    });
    add.disabled = rows.childElementCount >= Number(scheduleEditor.dataset.rowLimit);
  };
  add.hidden = false;
  add.addEventListener("click", () => {
    rows.append(template.content.cloneNode(true));
    updateRows();
    rows.lastElementChild.querySelector("textarea").focus();
  });
  rows.addEventListener("click", (event) => {
    if (!event.target.closest("[data-schedule-remove]")) return;
    const row = event.target.closest("[data-schedule-row]");
    const next = row.nextElementSibling || row.previousElementSibling;
    row.remove();
    updateRows();
    (next?.querySelector("textarea") || add).focus();
  });
  updateRows();
}

const mediaPageSize = document.querySelector("[data-media-page-size]");
if (mediaPageSize) {
  mediaPageSize.querySelectorAll("select").forEach(select => {
    select.addEventListener("change", () => mediaPageSize.requestSubmit());
  });
  mediaPageSize.querySelector("button").hidden = true;
}

document.querySelectorAll("#media-bulk, [data-library-selection]").forEach((mediaBulk) => {
  const all = mediaBulk.querySelector("[data-media-select-all]");
  const update = mediaBulk.querySelector("[data-media-selected]");
  const submit = mediaBulk.querySelector("[data-media-bulk-submit]");
  const boxes = Array.from(document.querySelectorAll(`input[type="checkbox"][form="${mediaBulk.id}"]`));
  if (!boxes.length) return;
  mediaBulk.querySelector("[data-media-select-all-label]").hidden = false;
  const refreshSelection = () => {
    const checked = boxes.filter((box) => box.checked).length;
    all.checked = checked === boxes.length;
    all.indeterminate = checked > 0 && checked < boxes.length;
    update.textContent = checked ? `Zaznaczono: ${checked}` : "";
    if (submit) submit.disabled = checked === 0;
  };
  all.addEventListener("change", () => {
    boxes.forEach((box) => { box.checked = all.checked; });
    refreshSelection();
  });
  boxes.forEach((box) => box.addEventListener("change", refreshSelection));
  mediaBulk.addEventListener("formdata", ({formData}) => {
    const inputName = boxes[0].name;
    formData.set(`${inputName.slice(0, -2)}_json`, JSON.stringify(boxes.filter((box) => box.checked).map((box) => box.value)));
    formData.delete(inputName);
  });
  refreshSelection();
});

if (mealEditor) {
  const template = mealEditor.querySelector("[data-meal-template]");
  const loadTemplate = mealEditor.querySelector("[data-load-meal-template]");
  const catalog = JSON.parse(mealEditor.querySelector("[data-meal-templates]").textContent);
  const previews = Array.from(mealEditor.querySelectorAll("[data-meal-preview-template]"));
  const preview = mealEditor.querySelector("[data-meal-preview]");
  const previewBody = preview.querySelector("[data-meal-preview-body]");
  const elements = mealEditor.elements;
  const types = ["breakfast", "lunch", "snack", "dinner"];
  template.addEventListener("change", () => {
    const selected = previews[template.value];
    loadTemplate.disabled = !selected;
    preview.hidden = !selected;
    preview.open = Boolean(selected);
    previewBody.replaceChildren(...(selected ? [selected.content.cloneNode(true)] : []));
  });
  loadTemplate.addEventListener("click", () => {
    const days = catalog.weeks[template.value];
    if (!days) return;
    const dayFields = mealEditor.querySelectorAll('textarea[name^="meals["], input[name^="fruit_days["]');
    if ((elements.allergens.value || Array.from(dayFields).some((field) => field.value)) &&
        !window.confirm("Zastąpić treść posiłków i informację o alergenach w formularzu?")) return;
    types.forEach((type, column) => {
      elements[`meals[${type}][enabled]`].checked = type !== "dinner";
      days.forEach((row, day) => {
        elements[`meals[${type}][days][${day + 1}]`].value = row[column] || "";
      });
    });
    days.forEach((_row, day) => { elements[`fruit_days[${day + 1}]`].value = "Owoce"; });
    elements.allergens.value = catalog.allergens;
    mealEditor.querySelector("[data-meal-template-status]").textContent =
      "Szablon wczytany. Sprawdź posiłki i alergeny przed zapisaniem.";
  });
}

const imageTemplate = mealEditor?.querySelector("[data-meal-image-template]");
if (imageTemplate) {
  const elements = mealEditor.elements;
  const loadImage = mealEditor.querySelector("[data-load-meal-image-template]");
  const imagePreview = mealEditor.querySelector("[data-meal-image-preview]");
  const templateImage = imagePreview.querySelector("img");
  const mediaField = elements.meal_image.closest("[data-media-field]");
  const imageStatus = mealEditor.querySelector("[data-meal-image-template-status]");
  imageTemplate.addEventListener("change", () => {
    const source = imageTemplate.value;
    loadImage.disabled = !source;
    imagePreview.hidden = !source;
    imagePreview.open = Boolean(source);
    imageStatus.textContent = "";
    if (source) {
      templateImage.alt = `Jadłospis. ${imageTemplate.selectedOptions[0].textContent}`;
      templateImage.src = source;
    } else {
      templateImage.removeAttribute("src");
      templateImage.alt = "";
    }
  });
  loadImage.addEventListener("click", () => {
    const url = imageTemplate.value;
    if (!url) return;
    const title = imageTemplate.selectedOptions[0].textContent;
    mediaField.dispatchEvent(new CustomEvent("media-select", {detail: {url, title, file: url.split("/").at(-1)}}));
    elements.image_alt.value = templateImage.alt;
    imageStatus.textContent = "Grafika wczytana. Ustaw daty obowiązywania i zapisz jadłospis.";
  });
}

const simpleEditorOptions = {
  language: "pl",
  menubar: false,
  branding: false,
  elementpath: false,
  height: 240,
  toolbar_mode: "wrap",
  plugins: "lists link paste",
  toolbar: "undo redo | bold italic | bullist numlist | link unlink | removeformat",
  paste_as_text: true,
  convert_urls: false,
};

const descriptionEditor = document.querySelector("#plan-description, #staff-description");
if (descriptionEditor && window.tinymce) {
  window.tinymce.init({
    ...simpleEditorOptions,
    target: descriptionEditor,
    setup: omitUnchangedContent,
  });
}

// The event date belongs to the text. It never schedules publication of the card.
const noticeDateDialog = document.getElementById("notice-date-dialog");
function editNoticeDate(editor, badge = null) {
  const dialog = noticeDateDialog;
  if (dialog.open) return;
  const bookmark = editor.selection.getBookmark(2, true);
  const input = dialog.querySelector("#notice-event-date");
  const preview = dialog.querySelector(".pt-notice-date-sample");
  const save = dialog.querySelector('[value="save"]');
  save.textContent = badge ? "Zmień datę" : "Wstaw datę";
  dialog.querySelector('[value="remove"]').hidden = !badge;
  // Imported dates have no year. Show their existing labels until a full date is chosen.
  input.value = badge ? badge.dataset.eventDate || "" : input.defaultValue;
  const render = () => {
    const date = input.valueAsDate;
    const valid = date && input.validity.valid;
    const sample = document.createElement("div");
    sample.className = "pcard__date";
    const format = (options) => date.toLocaleDateString("pl-PL", { timeZone: "UTC", ...options });
    if (valid) {
      sample.dataset.eventDate = input.value;
      sample.title = format({ dateStyle: "full" });
    }
    const labels = valid ? [date.getUTCDate(), format({month: "short"}), format({weekday: "long"})] : [];
    for (const [index, tag] of ["strong", "span", "em"].entries()) {
      const part = document.createElement(tag);
      part.textContent = labels[index] ?? badge?.querySelector(tag)?.textContent ?? "";
      sample.append(part);
    }
    preview.replaceChildren(valid || badge ? sample : "Wybierz datę");
  };
  input.oninput = render;
  render();
  dialog.returnValue = "";
  dialog.querySelector(".pt-picker-close").onclick = () => dialog.close("cancel");
  dialog.onclose = () => {
    input.oninput = null;
    dialog.onclose = null;
    const action = dialog.returnValue;
    if (editor.removed) return;
    editor.focus();
    editor.selection.moveToBookmark(bookmark);
    if (action !== "save" && action !== "remove") return;
    editor.undoManager.transact(() => {
      if (badge) editor.selection.select(badge);
      if (action === "remove") {
        editor.execCommand("Delete");
        return;
      }
      editor.insertContent(preview.firstElementChild.outerHTML);
      // TinyMCE selects a noneditable block at the end of a draft. Leave room to type after it.
      const selected = editor.selection.getNode();
      if (selected.matches(".pcard__date")) {
        let next = selected.nextElementSibling;
        if (!next || next.matches('[data-mce-bogus="all"]')) {
          next = editor.dom.create("p", {}, '<br data-mce-bogus="1">');
          selected.after(next);
        }
        editor.selection.setCursorLocation(next, 0);
      }
    });
    editor.nodeChanged();
  };
  dialog.showModal();
}

function setupNoticeDate(editor) {
  if (!noticeDateDialog?.showModal) return;
  editor.on("PreInit", () => {
    editor.parser.addAttributeFilter("class", (nodes) => {
      for (const node of nodes) {
        if (node.attr("class") !== "pcard__date") continue;
        node.attr("aria-hidden", null);
        node.attr("tabindex", "0");
        node.attr("role", "button");
        node.attr("aria-label", "Zmień lub usuń datę wydarzenia");
      }
    });
    editor.serializer.addAttributeFilter("class", (nodes) => {
      for (const node of nodes) {
        if (node.attr("class") !== "pcard__date") continue;
        for (const name of ["tabindex", "role", "aria-label"]) node.attr(name, null);
      }
    });
  });
  editor.ui.registry.addIcon("notice-calendar", '<img src="/utils/vendor/lucide/calendar-days.svg" width="20" height="20" alt="">');
  editor.ui.registry.addButton("noticedate", {
    text: "Wstaw datę",
    icon: "notice-calendar",
    tooltip: "Wstaw datę wydarzenia",
    onAction: () => editNoticeDate(editor),
  });
  editor.on("click tap keydown", (event) => {
    const badge = event.target.closest?.(".pcard__date");
    if (!badge || (event.type === "keydown" && !["Enter", " "].includes(event.key))) return;
    event.preventDefault();
    editNoticeDate(editor, badge);
  });
}

document.querySelectorAll("[data-notice-editor]").forEach((area) => {
  const form = area.form;
  const details = form.closest("details");
  const icon = form.querySelector("[data-notice-icon]");
  const preview = form.querySelector("[data-notice-icon-preview]");
  const templatePreview = form.querySelector("[data-notice-template-preview]");
  const openPreview = form.querySelector("[data-open-notice-preview]");
  const frame = form.querySelector("[data-notice-preview-frame]");
  let richText = null;
  let loaded = false;
  const resizePreview = () => {
    const body = frame.contentDocument?.body;
    if (templatePreview.open && body) frame.style.height = `${Math.ceil(body.getBoundingClientRect().height) + 2}px`;
  };
  const loadPreview = () => {
    loaded = true;
    frame.srcdoc = `<!doctype html><html lang="pl"><meta charset="utf-8">
        <link rel="stylesheet" href="/utils/css/base.css">
        <link rel="stylesheet" href="/utils/css/layers.css">
        <link rel="stylesheet" href="/utils/css/style.css?v=7">
        <link rel="stylesheet" href="/utils/css/site.css?v=20">
        <link rel="stylesheet" href="/utils/css/notice-date.css?v=1">
        <style>
          body{margin:0;padding:clamp(.65rem,3vw,1.25rem);min-height:0;background:transparent;overflow-wrap:anywhere}
          .parents-grid{justify-content:center}
          .parents-grid>.pcard{flex:0 1 min(100%,24rem)}
          .parents-grid>.pcard--wide{flex-basis:100%}
          .parents-grid>.pcard--activities{flex-basis:min(100%,34rem)}
          .parents-strip{margin:0}
          [hidden]{display:none!important}
        </style>
        <div id="preview-stage"><article id="preview-card">
          <div class="pcard__tag pcard__tag--icon" id="preview-icon"><img class="icon" alt="" width="24" height="24"></div>
          <div id="preview-copy" class="notice-copy"><h3 id="preview-title"></h3><div id="preview-content" class="notice-copy"></div></div>
        </article></div></html>`;
  };
  const updatePreview = () => {
    const doc = frame.contentDocument;
    const card = doc?.getElementById("preview-card");
    if (!card || !templatePreview.open) return;
    const choice = form.elements.notice_layout.value;
    const variant = choice === "auto" ? frame.dataset.defaultVariant : choice;
    doc.getElementById("preview-stage").className = variant === "banner" ? "" : "parents-grid";
    card.className = variant === "banner" ? "parents-strip" : `pcard pcard--${variant}`;
    const chosenIcon = icon.value === "auto" ? frame.dataset.defaultIcon : icon.value;
    const mark = doc.getElementById("preview-icon");
    mark.hidden = !chosenIcon || chosenIcon === "none";
    mark.className = variant === "banner" ? "" : "pcard__tag pcard__tag--icon";
    if (!mark.hidden) mark.querySelector("img").src = `/utils/vendor/lucide/${chosenIcon}.svg`;
    const copy = doc.getElementById("preview-copy");
    const title = doc.getElementById("preview-title");
    const content = doc.getElementById("preview-content");
    title.textContent = form.elements.notice_title.value.trim() || "Tytuł karty";
    if (variant === "banner") copy.prepend(title);
    else card.insertBefore(title, copy);

    const draft = document.createElement("template");
    draft.innerHTML = richText ? richText.getContent() : area.value;
    // Keep the text formatting of the draft without activating links or loading embedded resources.
    draft.content.querySelectorAll("script,style,svg,iframe,object,embed,template").forEach((node) => node.remove());
    draft.content.querySelectorAll("*").forEach((node) => {
      if (!node.matches("p,div,br,b,strong,i,em,u,ul,ol,li,a,h2,h3,h4,blockquote,span")) {
        node.replaceWith(...node.childNodes);
        return;
      }
      const classes = Array.from(node.classList).filter(name => ["pcard__date", "pcard__body", "pcard__lead", "pcard__note", "activity-list", "activity", "activity__by", "facts", "chip-list"].includes(name));
      Array.from(node.attributes).forEach(({name}) => node.removeAttribute(name));
      if (classes.length) node.className = classes.join(" ");
    });
    content.replaceChildren(draft.content.textContent.trim() ? draft.content : "Tutaj pojawi się treść karty.");
    resizePreview();
  };
  if (openPreview && typeof templatePreview.showModal === "function") {
    const closePreview = templatePreview.querySelector("[data-close-notice-preview]");
    openPreview.hidden = false;
    openPreview.addEventListener("click", () => {
      templatePreview.showModal();
      if (!loaded) loadPreview();
      else updatePreview();
    });
    closePreview.addEventListener("click", () => templatePreview.close());
    templatePreview.addEventListener("close", () => openPreview.focus({preventScroll: true}));
    frame.addEventListener("load", () => {
      const body = frame.contentDocument?.body;
      if (body && window.ResizeObserver) new ResizeObserver(resizePreview).observe(body);
      updatePreview();
    });
  }
  icon.addEventListener("change", () => {
    preview.hidden = ["auto", "none"].includes(icon.value);
    if (!preview.hidden) preview.src = `/utils/vendor/lucide/${icon.value}.svg`;
  });

  if (!window.tinymce) return;
  let initialContent;
  const start = () => {
    if (!details.open || window.tinymce.get(area.id)) return;
    window.tinymce.init({
      ...simpleEditorOptions,
      target: area,
      height: 330,
      plugins: simpleEditorOptions.plugins + " noneditable",
      noneditable_noneditable_class: "pcard__date",
      extended_valid_elements: "span[class|style]",
      content_css: ["default", "/utils/css/notice-date.css?v=1"],
      toolbar: "noticedate | " + simpleEditorOptions.toolbar,
      setup(editor) {
        setupNoticeDate(editor);
        editor.on("init", () => {
          richText = editor;
          initialContent ??= editor.getContent();
        });
      },
    });
  };
  form.addEventListener("submit", () => {
    if (initialContent !== undefined) {
      form.elements.notice_content_edited.value = (richText?.getContent() ?? area.value) === initialContent ? "0" : "1";
    }
    richText?.save();
  }, {capture: true});
  const noticeList = area.closest("#notice-order-list");
  // Moving an iframe in the DOM reloads it. Keep the draft in its textarea until the move is done.
  noticeList?.addEventListener("pt-order-before-move", () => {
    richText?.save();
    window.tinymce.get(area.id)?.remove();
    richText = null;
  });
  noticeList?.addEventListener("pt-order-after-move", start);
  details.addEventListener("toggle", start);
  start();
});

const newsEditor = document.querySelector("[data-home-news]");
if (newsEditor) {
  const search = newsEditor.querySelector("[data-news-search]");
  const items = Array.from(newsEditor.querySelectorAll(".pt-news-choice"));
  const count = newsEditor.querySelector("[data-news-count]");
  const empty = newsEditor.querySelector("[data-news-empty]");
  const normalize = (text) => text.toLocaleLowerCase("pl").normalize("NFD").replace(/\p{Diacritic}/gu, "").replaceAll("ł", "l");
  const searchable = items.map((item) => normalize(item.textContent));
  const update = () => {
    const mode = newsEditor.elements.news_mode.value;
    newsEditor.querySelectorAll("[data-news-mode]").forEach((section) => { section.hidden = section.dataset.newsMode !== mode; });
    const query = normalize(search.value.trim());
    let shown = 0;
    let selected = 0;
    items.forEach((item, index) => {
      item.hidden = !searchable[index].includes(query);
      if (!item.hidden) shown += 1;
      if (item.querySelector("input").checked) selected += 1;
    });
    count.textContent = `Wybrane artykuły: ${selected}`;
    empty.hidden = shown > 0;
  };
  search.addEventListener("input", update);
  newsEditor.addEventListener("change", update);
  update();
}
