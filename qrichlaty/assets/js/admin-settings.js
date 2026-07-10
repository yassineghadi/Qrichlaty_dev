(function ($) {
  "use strict";

  $("[data-media-control]").each(function () {
    const control = $(this);
    const input = control.find("[data-media-id]");
    const preview = control.find("[data-media-preview]");
    const remove = control.find("[data-media-remove]");
    let frame;

    control.find("[data-media-select]").on("click", function (event) {
      event.preventDefault();

      if (frame) {
        frame.open();
        return;
      }

      frame = wp.media({
        title: "Choisir une image",
        button: { text: "Utiliser cette image" },
        library: { type: "image" },
        multiple: false,
      });

      frame.on("select", function () {
        const attachment = frame.state().get("selection").first().toJSON();
        const source = attachment.sizes && attachment.sizes.medium
          ? attachment.sizes.medium.url
          : attachment.url;

        input.val(attachment.id);
        preview.html($("<img>", {
          src: source,
          alt: "",
          css: { display: "block", maxWidth: "100%", height: "auto" },
        }));
        remove.prop("hidden", false);
      });

      frame.open();
    });

    remove.on("click", function (event) {
      event.preventDefault();
      input.val("");
      preview.empty();
      remove.prop("hidden", true);
    });
  });
})(jQuery);

