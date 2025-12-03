$("#dateFilterCanvat").datepicker({
    dateFormat: "dd-mm-yy",
});
$("#dateFilterCanvat").datepicker("setDate", new Date());

let tableCanvat = new DataTable("#canvatTable", {
    ajax: {
        url: "/get-canvat-data",
        type: "GET",
        data: function (d) {
            d.date = $("#dateFilterCanvat").val();
            d.status = $("#statusFilterCanvat").val();
            d.area = $("#areaFilterCanvat").val();
        },
    },
    createdRow: function (row, data, dataIndex) {
        $(row).attr("id", data.id);
        $(row).attr("data-status", data.status);
    },
    select: {
        style: "multi",
    },

    language: {
        sProcessing: "Đang xử lý...",
        sLengthMenu: "Hiển thị _MENU_ mục trên mỗi trang",
        sZeroRecords: "Không tìm thấy kết quả",
        sEmptyTable: "Không có dữ liệu trong bảng",
        sInfo: "Hiển thị từ _START_ đến _END_ của _TOTAL_ mục",
        sInfoEmpty: "Hiển thị từ 0 đến 0 của 0 mục",
        sInfoFiltered: "(lọc từ _MAX_ mục)",
        sSearch: "Tìm kiếm:",
        sUrl: "",
        oPaginate: {
            sFirst: "Đầu tiên",
            sPrevious: "Trước",
            sNext: "Tiếp theo",
            sLast: "Cuối cùng",
        },
    },
    processing: true,
    serverSide: true,
    order: [],
    columns: [
        { data: "date", name: "date" },
        { data: "code", name: "code" },
        {
            data: "status",
            name: "status",
            render: function (data, type, row) {
                if (data === 0) {
                    return row.remaining > 0
                        ? "<span class='text-warning'>Gia công 1 phần</span>"
                        : "<span class='text-danger'>Chờ gia công</span>";
                } else {
                    return "<span class='text-success'>Đã gia công</span>";
                }
            },
        },
        { data: "time", name: "time" },
        { data: "area_code", name: "curing_area_id" },
        { data: "house_code", name: "curing_house_id" },
        { data: "weight_to_roll", name: "weight_to_roll" },
        { data: "remaining", name: "remaining" },
        { data: "date_curing", name: "date_curing" },
        { data: "timeRoll", name: "timeRoll" },
    ],
    scrollX: true,
    autoWidth: false,
});

//filter date

$("#btnCanvatFilter").on("click", function () {
    tableCanvat.ajax.reload();
});

$("#receivingPlaceSelect").on("change", function () {
    var selectedHouse = $("#receivingPlaceSelect option:selected").text();
    console.log(selectedHouse);

    var locationOptions = $("#location option");

    locationOptions.each(function () {
        if ($(this).data("house") === selectedHouse) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });

    $("#location").val(null);
});

$("#canvatTable tbody").on("click", "tr", function () {
    $(this).toggleClass("selected");
    updateButtonsCanVat();
});

function updateButtonsCanVat() {
    let allRows = tableCanvat.rows().nodes();

    let selectedRows = Array.from(allRows).filter(
        (row) => $(row).hasClass("selected") && !$(row).hasClass("no-select")
    );

    let values = selectedRows.map((row) => row.id);

    $("#selected-drums").val(values.join(","));

    if (values.length > 0) {
        $(".form-delete-items").removeClass("d-none");
    } else {
        $(".form-delete-items").addClass("d-none");
    }
}

$(document).ready(function () {
    $("#canvatTable tbody").on("dblclick", "td:nth-child(8)", function () {
        let cell = $(this);
        let row = cell.closest("tr");
        let rowId = row.attr("id");
        let rowFrom = row.data("from");

        console.log(rowFrom);

        if (!cell.hasClass("editing")) {
            let originalValue = cell.text().trim();
            cell.addClass("editing");
            cell.html(
                `<input type="text" class="edit-input" value="${originalValue}" style="width:100%;">`
            );
            cell.find(".edit-input").focus();

            cell.find(".edit-input").on("blur keydown", function (e) {
                if (
                    e.type === "blur" ||
                    (e.type === "keydown" && e.key === "Enter")
                ) {
                    let newValue = $(this).val().trim();
                    cell.removeClass("editing");
                    cell.html(newValue);

                    updateCellValue(rowId, newValue);
                }
            });
        }
    });

    function updateCellValue(rowId, value) {
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        $.ajax({
            url: "/update-cell",
            method: "POST",
            data: {
                id: rowId,
                column: "Còn lại",
                value: value,
            },
            success: function (response) {
                alert("Cập nhật thành công:", response);
            },
            error: function (error) {
                alert("Lỗi khi cập nhật:", error);
            },
        });
    }
});

$(document).ready(function () {
    $(".area-item").on("dblclick", function () {
        let div = $(this);
        let id = div.data("id");
        let numberSpan = div.find(".number");
        let originalValue = parseFloat(numberSpan.text().replace(/,/g, ""));

        let place_to_save = div.data("place");

        if (!div.hasClass("editing")) {
            div.addClass("editing");
            numberSpan.html(
                `<input type="text" class="edit-input" value="${originalValue}" style="width: 80px;">`
            );
            let input = numberSpan.find(".edit-input");
            input.focus();

            input.on("blur keydown", function (e) {
                if (
                    e.type === "blur" ||
                    (e.type === "keydown" && e.key === "Enter")
                ) {
                    let newValue = $(this).val();
                    div.removeClass("editing");
                    numberSpan.text(newValue.toLocaleString());

                    updateNumber(id, newValue, place_to_save);
                }
            });
        }
    });

    function updateNumber(id, value, place) {
        $.ajax({
            url: "/update-number",
            method: "POST",
            data: {
                id: id,
                value: value,
                place: place,
            },
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (response) {
                alert("Cập nhật thành công:", response);
            },
            error: function (error) {
                alert("Lỗi khi cập nhật:", error);
            },
        });
    }
});
