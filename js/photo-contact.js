jQuery(function ($) {
    $(document).on("click", 'a[href="#contact"]', function () {
        const reference = $(this).attr("data-reference") || "";
        
        $('#contact-modal input[name="photo-reference"]')
            .val(reference)
            .trigger("change");
    });
});