$(function () {
    $(".expandable > h4").attr("tabindex", "0");

    $(".expandable").on("click keydown", "> h4", function (event) {
        if (event.type === "keydown" && event.key !== "Enter" && event.key !== " ") return;

        event.preventDefault();
        $(this).closest(".expandable").toggleClass("open");
    });
});