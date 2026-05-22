$(function () {
    const $calculator = $("#price-calculator");
    if (!$calculator.length) return;

    const $result = $("#pret-final");

    function calculatePrice() {
        const nights = Number($("#nopti").val()) || 0;
        const roomPrice = Number($("#tip-camera").val()) || 0;
        const breakfast = $("#calc-breakfast").is(":checked") ? 15 : 0;
        const parking = $("#calc-parking").is(":checked") ? 10 : 0;

        const total = nights * (roomPrice + breakfast + parking);

        $result.text(total + " €");
    }

    $calculator.on("input change", "input, select", calculatePrice);
    calculatePrice();
});