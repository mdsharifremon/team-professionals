jQuery(function ($) {
  const $modal = $("#tpModal");
  const $backdrop = $(".tp-backdrop");

  const $img = $modal.find(".tp-modal-img");
  const $title = $modal.find(".tp-modal-title");
  const $bio = $modal.find(".tp-modal-bio");
  const $icons = $modal.find(".tp-modal-icons");

  const cache = new Map(); // id -> jqXHR Promise
  let activeId = null;     // prevent stale responses overwriting UI

  function openModal() {
    $modal.attr("aria-hidden", "false").show();
    $backdrop.prop("hidden", false);
    $("html").addClass("tp-modal-open");
  }

  function closeModal() {
    activeId = null;
    $modal.attr("aria-hidden", "true").hide();
    $backdrop.prop("hidden", true);
    $("html").removeClass("tp-modal-open");
  }

  function escapeAttr(value) {
    return String(value || "")
      .replaceAll("&", "&amp;")
      .replaceAll('"', "&quot;")
      .replaceAll("'", "&#39;")
      .replaceAll("<", "&lt;")
      .replaceAll(">", "&gt;");
  }

  function safeUrl(url) {
    const s = String(url || "").trim();
    if (!s) return "";
    // allow http(s) only for external links
    if (/^https?:\/\//i.test(s)) return s;
    return "";
  }

  function safeEmail(email) {
    const s = String(email || "").trim();
    // minimal sanity check
    if (!s || !s.includes("@")) return "";
    return s;
  }

  function icon(label, cls, href) {
    const safeHref = escapeAttr(href);
    const safeLabel = escapeAttr(label);
    return `<a class="tp-ic ${cls}" href="${safeHref}" target="_blank" rel="noopener" aria-label="${safeLabel}"></a>`;
  }

  function render(data) {
    $title.text(data.title || "");

    // set image last if you want; we preload it anyway
    $img.attr("src", data.image || "").attr("alt", data.name || "");

    $bio.html(data.bio || "");

    const l = data.links || {};
    const parts = [];

    const li = safeUrl(l.linkedin);
    const fb = safeUrl(l.facebook);
    const web = safeUrl(l.website);
    const em = safeEmail(l.email);

    if (li) parts.push(icon("LinkedIn", "tp-li", li));
    if (fb) parts.push(icon("Facebook", "tp-fb", fb));
    if (em) parts.push(`<a class="tp-ic tp-em" href="mailto:${escapeAttr(em)}" aria-label="Email"></a>`);
    if (web) parts.push(icon("Website", "tp-web", web));

    $icons.html(parts.join(""));
  }

  function fetchProfile(id) {
    if (cache.has(id)) return cache.get(id);

    const req = $.ajax({
      url: tpData.ajaxurl,
      type: "POST",
      dataType: "json",
      data: { action: "tp_fetch_professional", id }
    });

    cache.set(id, req);

    // Keep successful responses only, so a failed request is retried next time.
    req.then(
      (res) => { if (!(res && res.success)) cache.delete(id); },
      () => cache.delete(id)
    );

    return req;
  }

  function preloadImage(src) {
    return new Promise((resolve) => {
      const s = String(src || "").trim();
      if (!s) return resolve(false);

      const img = new Image();
      img.onload = () => resolve(true);
      img.onerror = () => resolve(false);
      img.src = s;
    });
  }

  // Prefetch on hover/focus (desktop)
  $(document).on("mouseenter focus", ".tp-open", function () {
    const id = $(this).data("id");
    if (id) fetchProfile(id);
  });

  // Warm-up prefetch for mobile (first few unique IDs)
  setTimeout(() => {
    const ids = [];
    $(".tp-open[data-id]").each(function () {
      const id = $(this).data("id");
      if (id && !ids.includes(id)) ids.push(id);
    });

    ids.slice(0, 6).forEach((id) => {
      fetchProfile(id).done((res) => {
        if (res && res.success && res.data && res.data.image) {
          preloadImage(res.data.image);
        }
      });
    });
  }, 800);

  // Open modal
  $(document).on("click", ".tp-open", function (e) {
    e.preventDefault();

    const id = $(this).data("id");
    if (!id) return;

    activeId = id;

    // Loading state
    $title.text("Loading…");
    $img.attr("src", "").attr("alt", "");
    $icons.empty();
    $bio.empty();

    openModal();

    fetchProfile(id)
      .done(async (res) => {
        // If user already clicked another card, ignore this response
        if (activeId !== id) return;

        if (!(res && res.success && res.data)) {
          $title.text("Error");
          $bio.html("<p>Could not load profile.</p>");
          return;
        }

        const data = res.data;

        // Preload image before rendering (reduces perceived delay)
        if (data.image) {
          await preloadImage(data.image);
          if (activeId !== id) return; // still protect after await
        }

        render(data);
      })
      .fail(() => {
        if (activeId !== id) return;
        $title.text("Error");
        $bio.html("<p>Could not load profile.</p>");
      });
  });

  // Close via X
  $(document).on("click", ".tp-close", function (e) {
    e.preventDefault();
    closeModal();
  });

  // Close via backdrop
  $(document).on("click", ".tp-backdrop", function () {
    closeModal();
  });

  // Close by clicking outside panel (overlay area)
  $(document).on("mousedown touchstart", "#tpModal", function (e) {
    if ($(e.target).closest(".tp-modal-panel").length) return;
    closeModal();
  });

  // ESC close
  $(document).on("keydown", function (e) {
    if (e.key === "Escape" && $modal.attr("aria-hidden") === "false") {
      closeModal();
    }
  });
});
