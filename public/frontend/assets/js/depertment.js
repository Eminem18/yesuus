var depertmentModule = (function () {

    var depertmentTable = "";

    // 1. Load DataTable
    function tableDepertment() {
        depertmentTable = $('#depertmentTable').DataTable({
            "processing": true,
            "serverSide": false,
            "responsive": true,
            "ajax": {
                url: base_url + "/depertment-list",
                type: "GET",
            },
            "language": {
                "paginate": {
                    "previous": "Prev",
                    "next": "Next",
                    "first": "First",
                    "last": "Last"
                }
            },

            "columns": [
                { data: 'id', orderable: false },
                { data: 'depertment', orderable: false },
                { data: 'action', orderable: false },
            ]
        });
    }

    // 2. Add Department
    function addDepertment() {
        $("#saveDepertment").on("click", function () {
            saveDepartment();
        });
    }

    // 3. Save Department
    function saveDepartment() {

        var depertment = $("#depertment").val();

        if (depertment.trim() === "") {
            swal("Warning!", "Depertment field is required!", "warning");
            return;
        }

        let formData = new FormData();
        formData.append("depertment", depertment);
        formData.append("_token", $('meta[name="csrf-token"]').attr('content'));

        $.ajax({
            url: base_url + "/depertment-save",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "json",

            success: function (res) {
                if (res.status === 1) {

                    swal("Success!", res.msg, "success").then(() => {
                        $("#depertmentForm")[0].reset();
                        $("#addDepertmentModal").modal('hide');
                        depertmentTable.ajax.reload();
                    });

                } else {
                    swal("Error!", res.msg, "error");
                }
            },

            error: function () {
                swal("Error!", "Something went wrong!", "error");
            }
        });
    }

    // 4. Edit Department
    function editDepertment() {
        $("body").on("click", ".edit-depertment", function () {

            var id = $(this).data("id");

            $.ajax({
                url: base_url + "/depertment-edit",
                type: "POST",
                data: {
                    id: id,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                dataType: "json",

                success: function (res) {

                    if (res.status === 1) {

                        $("#addDepertmentModal").modal("show");
                        $("#depertment").val(res.data.depertment);

                        $("#saveDepertment").off("click").on("click", function () {
                            updateDepertment(id);
                        });

                    } else {
                        swal("Error!", res.msg, "error");
                    }
                }
            });

        });
    }

    // 5. Update Department
    function updateDepertment(id) {

        var depertment = $("#depertment").val();

        if (depertment.trim() === "") {
            swal("Warning!", "Depertment field is required!", "warning");
            return;
        }

        $.ajax({
            url: base_url + "/depertment-update",
            type: "POST",
            data: {
                id: id,
                depertment: depertment,
                _token: $('meta[name="csrf-token"]').attr('content'),
            },
            dataType: "json",

            success: function (res) {
                if (res.status === 1) {

                    swal("Updated!", res.msg, "success").then(() => {
                        $("#depertmentForm")[0].reset();
                        $("#addDepertmentModal").modal("hide");
                        depertmentTable.ajax.reload();
                    });

                } else {
                    swal("Error!", res.msg, "error");
                }
            }
        });
    }

    // return init
    return {
        init: function () {
            tableDepertment();
            addDepertment();
            editDepertment();
        }
    };

}());

$(document).ready(function () {
    depertmentModule.init();
});
