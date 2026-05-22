$(function () {
    initSortableTable();
    initVerticalTable();
});

function normalizeCellValue(value) {
    const cleanValue = $.trim(String(value)).replace("€", "");
    const numericValue = parseFloat(cleanValue);
    return isNaN(numericValue) ? cleanValue.toLocaleLowerCase("ro-RO") : numericValue;
}

function compareValues(a, b, direction) {
    if ($.isNumeric(a) && $.isNumeric(b)) {
        return (a - b) * direction;
    }

    return String(a).localeCompare(String(b), "ro-RO") * direction;
}

function initSortableTable() {
    const $table = $("#sejur-table");
    if (!$table.length) return;

    const $tbody = $table.find("tbody");
    const sortState = { index: null, direction: 1 };

    if (typeof sejururiData !== "undefined") {
        const rows = $.map(sejururiData, function (sejur) {
            return $("<tr>")
                .append($("<td>").text(sejur.hotel))
                .append($("<td>").text(sejur.oras))
                .append($("<td>").text(sejur.tip))
                .append($("<td>").text(sejur.pret))
                .append($("<td>").text(sejur.rating));
        });

        $tbody.empty().append(rows);
    }

    $table.find("thead th").each(function (index) {
        $(this).attr("title", "Click pentru sortare").addClass("sortable-header");

        $(this).on("click", function () {
            const $header = $(this);
            const rows = $tbody.find("tr").get();

            sortState.direction = sortState.index === index ? sortState.direction * -1 : 1;
            sortState.index = index;

            rows.sort(function (rowA, rowB) {
                const valueA = normalizeCellValue($(rowA).children().eq(index).text());
                const valueB = normalizeCellValue($(rowB).children().eq(index).text());

                return compareValues(valueA, valueB, sortState.direction);
            });

            $tbody.empty().append(rows);

            $table.find("thead th").removeClass("sorted-asc sorted-desc");
            $header.addClass(sortState.direction === 1 ? "sorted-asc" : "sorted-desc");
        });
    });
}

function initVerticalTable() {
    const $table = $("#vertical-table");
    if (!$table.length) return;

    let sortDirection = 1;

    $table.find("tr td:first-child")
        .attr("title", "Click pentru sortarea coloanelor")
        .addClass("vertical-sort-header")
        .on("click", function () {
            const $clickedCell = $(this);
            const rowIndex = $clickedCell.closest("tr").index();
            const $rows = $table.find("tr");
            const columns = [];

            $rows.first().children("td:gt(0)").each(function (columnIndex) {
                const values = [];

                $rows.each(function () {
                    values.push($(this).children().eq(columnIndex + 1).text());
                });

                columns.push(values);
            });

            columns.sort(function (columnA, columnB) {
                return compareValues(
                    normalizeCellValue(columnA[rowIndex]),
                    normalizeCellValue(columnB[rowIndex]),
                    sortDirection
                );
            });

            $rows.each(function (rIndex) {
                const $cells = $(this).children("td:gt(0)");

                $.each(columns, function (cIndex, column) {
                    $cells.eq(cIndex).text(column[rIndex]);
                });
            });

            $table.find("tr td:first-child").removeClass("active-sort sorted-asc sorted-desc");
            $clickedCell.addClass("active-sort " + (sortDirection === 1 ? "sorted-asc" : "sorted-desc"));

            sortDirection *= -1;
        });
}