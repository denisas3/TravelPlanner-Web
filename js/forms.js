$(function () {
    initRegisterForm();
    initPropertyForm();
    initContactForm();
});

function markInvalid($element, isValid) {
    $element.toggleClass("invalid", !isValid);
}

function validateField(selector, testFunction) {
    const $field = $(selector);
    const isValid = testFunction($field.val());
    markInvalid($field, isValid);
    return isValid;
}

function initRegisterForm() {
    const $form = $("#register-form");
    if (!$form.length) return;

    $form.on("submit", function (event) {
        const validations = [
            validateField("#name", value => /^[A-Za-zĂÂÎȘȚăâîșț -]{2,30}$/.test($.trim(value))),
            validateField("#surname", value => /^[A-Za-zĂÂÎȘȚăâîșț -]{2,30}$/.test($.trim(value))),
            validateField("#password", value => value.length >= 6),
            validateField("#phone", value => /^\d{10}$/.test($.trim(value)) || $.trim(value) === ""),
            validateField("#birth", value => value !== "")
        ];

        if ($.inArray(false, validations) !== -1) {
            event.preventDefault();
        }
    });

    $form.on("input change", "input, select, textarea", function () {
        $(this).removeClass("invalid");
    });
}

function initPropertyForm() {
    const $form = $("#property-form");
    if (!$form.length) return;

    const $judet = $("#judet");
    const $localitate = $("#localitate");
    const $type = $("#type");
    const $rooms = $("#rooms");
    const $pool = $("#pool");

    $judet.on("change", function () {
        const selectedCounty = $(this).val();

        const options = $.map(judeteOrase[selectedCounty] || [], function (oras) {
            return $("<option>", { value: oras, text: oras });
        });

        $localitate
            .empty()
            .append($("<option>", { value: "", text: "Selectează localitatea" }))
            .append(options)
            .removeClass("invalid");
    });

    $type.on("change", function () {
        const limits = {
            hotel: 100,
            apartment: 10,
            villa: 20
        };

        const selectedType = $(this).val();

        $rooms.attr("max", limits[selectedType] || 30);

        $pool.prop({
            checked: selectedType === "apartment" ? false : $pool.prop("checked"),
            disabled: selectedType === "apartment"
        });
    }).trigger("change");

    $form.on("submit", function (event) {
        const roomsValue = Number($rooms.val());
        const maxRooms = Number($rooms.attr("max"));

        const validations = [
            validateField("#property_name", value => $.trim(value).length >= 3),
            validateField("#email", value => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($.trim(value))),
            validateField("#rooms", () => Number.isInteger(roomsValue) && roomsValue > 0 && roomsValue <= maxRooms),
            validateField("#judet", value => value !== ""),
            validateField("#localitate", value => value !== "")
        ];

        if ($.inArray(false, validations) !== -1) {
            event.preventDefault();
        }
    });

    $form.on("input change", "input, select, textarea", function () {
        $(this).removeClass("invalid");
    });
}

function initContactForm() {
    const $form = $("#contact-form");
    if (!$form.length) return;

    $form.on("submit", function (event) {
        const validations = [
            validateField("#nume-contact", value => $.trim(value).length >= 3),
            validateField("#email-contact", value => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($.trim(value))),
            validateField("#subiect", value => $.trim(value).length >= 5),
            validateField("#mesaj", value => $.trim(value).length >= 10)
        ];

        if ($.inArray(false, validations) !== -1) {
            event.preventDefault();
        }
    });

    $form.on("input change", "input, select, textarea", function () {
        $(this).removeClass("invalid");
    });
}