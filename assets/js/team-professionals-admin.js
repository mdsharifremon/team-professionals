jQuery(function ($) {
  let frame;

  function refreshPreview($wrap, url) {
    const $preview = $wrap.find(".tp-media-preview");
    if (!url) {
      $preview.html('<div style="width:220px;height:140px;background:#f2f2f2;display:flex;align-items:center;justify-content:center;color:#777;">No modal image</div>');
      return;
    }
    $preview.html(`<img src="${url}" style="max-width:220px;height:auto;display:block;">`);
  }

  $(document).on("click", ".tp-media-select", function (e) {
    e.preventDefault();
    const $wrap = $(this).closest(".tp-media");
    const $input = $wrap.find('input[name="tp_modal_img_id"]');

    if (frame) {
      frame.open();
      frame.off("select");
    }

    frame = wp.media({
      title: "Select Modal Image",
      button: { text: "Use this image" },
      multiple: false
    });

    frame.on("select", function () {
      const attachment = frame.state().get("selection").first().toJSON();
      $input.val(attachment.id);
      refreshPreview($wrap, attachment.sizes?.large?.url || attachment.url);
    });

    frame.open();
  });

  $(document).on("click", ".tp-media-remove", function (e) {
    e.preventDefault();
    const $wrap = $(this).closest(".tp-media");
    $wrap.find('input[name="tp_modal_img_id"]').val("0");
    refreshPreview($wrap, "");
  });
});
